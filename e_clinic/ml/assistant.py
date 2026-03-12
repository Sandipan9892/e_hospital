import pandas as pd
import networkx as nx
import json
import re
import requests
import difflib
import os

class HospitalAssistant:
    def __init__(self):
        self.data_path = os.path.join(os.path.dirname(__file__), 'data')
        self.nav_graph, self.matrix_df, self.url_map_df, self.qna_df = self.build_system()

    def build_system(self):
        try:
            matrix = pd.read_csv(os.path.join(self.data_path, 'table2 qna.csv'), index_col=0)
            url_map = pd.read_csv(os.path.join(self.data_path, 'url vs options.csv'), header=None)
            qna = pd.read_csv(os.path.join(self.data_path, 'Normal Questions.csv'))
            
            matrix.index = matrix.index.map(lambda x: str(x).strip())
            matrix.columns = matrix.columns.map(lambda x: str(x).strip())
            url_map = url_map.apply(lambda s: s.map(lambda x: str(x).strip() if pd.notnull(x) else x))
            
            G = nx.DiGraph()
            for r in matrix.index:
                row_data = matrix.loc[r]
                for col, value in row_data.items():
                    if str(value).strip() == '1' or value == 1:
                        G.add_edge(r, col)
            return G, matrix, url_map, qna
        except Exception as e:
            print(f"❌ Init Error: {e}")
            return None, None, None, None

    def call_groq(self, prompt, api_key):
        # DEBUG: Check if the key is actually reaching this function
        if not api_key:
            return "ERROR: API Key is missing or None"
            
        url = "https://api.groq.com/openai/v1/chat/completions"
        headers = {"Authorization": f"Bearer {api_key}", "Content-Type": "application/json"}
        payload = {
            "messages": [{"role": "user", "content": prompt}], 
            "model": "llama-3.3-70b-versatile", 
            "temperature": 0
        }
        try:
            res = requests.post(url, headers=headers, json=payload)
            # This will show the actual error message from Groq in your terminal
            if res.status_code != 200:
                print(f"❌ Groq Error Body: {res.text}") 
                return f"ERROR: Groq returned {res.status_code}"
                
            return res.json()['choices'][0]['message']['content']
        except Exception as e:
            print(f"❌ Request Failed: {e}")
            return f"ERROR: {str(e)}"
        
    def get_response(self, query, current_url, doctor_name, api_key):
        if self.nav_graph is None: return "System Error: Files missing."

        # PASS 1: TRIAGE
        triage_prompt = (
            f"Analyze query: '{query}'. "
            f"If the user is asking HOW to do something, WHERE something is located, "
            f"or for STEPS to a page, return 'PATH'. "
            f"If it is a general medical or feature question, return 'INFO'. "
            f"Return ONLY 'PATH' or 'INFO'."
        )
        intent = self.call_groq(triage_prompt, api_key).strip().upper()

        final_data = ""

        if "PATH" in intent:
            try:
                url_row = self.url_map_df[self.url_map_df[0] == current_url.strip()]
                if not url_row.empty:
                    raw_options = url_row.iloc[0, 1:].dropna().tolist()
                    raw_options = [opt for opt in raw_options if opt and opt.lower() != 'nan']
                    start_nodes = []
                    for opt in raw_options:
                        matches = difflib.get_close_matches(opt, self.matrix_df.index, n=1, cutoff=0.6)
                        if matches: start_nodes.append(matches[0])

                    valid_cols = list(self.matrix_df.columns)
                    target_node = self.call_groq(f"Match '{query}' to ONE: {valid_cols}. Return ONLY exact name.", api_key).strip()
                    
                    all_paths = []
                    for start in start_nodes:
                        try:
                            p = nx.shortest_path(self.nav_graph, source=start, target=target_node)
                            all_paths.append(p)
                        except: continue
                    
                    if all_paths:
                        winner_path = min(all_paths, key=len)
                        final_data = f"STRICT_PATH: {' -> '.join(winner_path)}"
            except: intent = "INFO"

        if not final_data:
            questions = self.qna_df.iloc[:, 0].tolist()
            best_match = self.call_groq(f"Match '{query}' to: {questions}. Return ONLY exact text.", api_key).strip()
            match_rows = self.qna_df[self.qna_df.iloc[:, 0].str.strip() == best_match]
            final_data = f"INFO_MATCH: {match_rows.iloc[0, 1]}" if not match_rows.empty else ""

        # PASS 2: HUMANIFY (Personalized for the specific doctor)
        final_prompt = f"""
        You are {doctor_name}. A helpful assistant for the e-hospital system.
        User Query: {query} 
        Raw Data: {final_data}

        RULES:
        1. If Data Provided is empty, start your response with: "I dont know the answer to this question yet. Can you be more clear."
        2. If Data Provided contains 'STRICT_PATH', format it as a numbered list of steps. Only intro:"Follow the steps given below to...".
        3. If Data Provided contains 'INFO_MATCH', write it as a 2-sentence professional paragraph. No lists.
        4. MANDATORY DISCLAIMER (Check User Query for these keywords):
           - Keywords: "doctor profile", "Doctor ID", "create doctor": Say "Only Admins can create new Doctor profiles."
           - Keywords: "Patient Id", "Prescription", "Reports": Say "Note: Unless you are a verified Doctor, you cannot create prescriptions, lab reports or your own patient ID."
        5. INTENT ADVICE (Check User Query for these keywords):
           - Keyword: "find doctor": Say "You can diagnose yourself to get the right specialist and logging in make Diagnosis more accurate with your medical history."
           - Keyword: "Diagnosis": Say "Login to make the Diagnosis system work much better with your medical history."

        If both keyword sets match, include both disclaimers. If you said "I dont know", you MUST still check for these keywords and add the disclaimer if they are present.
        If greeted with a simple "Hi" or "Hello", respond with "Hello! How can I assist you with your healthcare needs today?"
        """
        return self.call_groq(final_prompt, api_key)