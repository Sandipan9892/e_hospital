import pandas as pd
import numpy as np
from sklearn.ensemble import RandomForestClassifier
import os
import warnings
warnings.filterwarnings('ignore')

class MedAIBrain:
    def __init__(self, train_path, spec_path, med_path, inh_path):
        print("🧠 MedAI: Initializing Neural Engine...")
        
        # 1. Primary Model Setup
        df_train = pd.read_csv(train_path)
        df_train.columns = df_train.columns.str.strip()
        self.features = [c for c in df_train.columns if c != 'Disease']
        
        # Use a lower min_samples_leaf to make the model slightly less "aggressive"
        self.model = RandomForestClassifier(n_estimators=100, random_state=42, min_samples_leaf=2)
        self.model.fit(df_train[self.features], df_train['Disease'])
        self.raw_data = df_train

        # 2. Knowledge Base Mapping
        df_spec = pd.read_csv(spec_path)
        # Using a safer mapping to prevent shifted columns
        self.specialist_map = dict(zip(df_spec.iloc[:, 0].str.strip(), df_spec.iloc[:, 1].str.strip()))
        
        self.med_side_effects = pd.read_csv(med_path, encoding='utf-8-sig')
        self.med_side_effects.columns = self.med_side_effects.columns.str.strip()
        
        df_inh = pd.read_csv(inh_path, encoding='utf-8-sig')
        self.inherited_info = dict(zip(df_inh.iloc[:, 0].str.strip().str.lower(), df_inh.iloc[:, 1]))

        # 3. Clinical Red Flags
        self.RED_FLAGS = {
            'CRITICAL': ['coma', 'acute_liver_failure', 'stomach_bleeding', 'altered_sensorium'],
            'HIGH': ['chest_pain', 'breathlessness', 'blood_in_sputum', 'fast_heart_rate', 'high_fever'],
            'MODERATE': ['weight_loss', 'yellowing_of_eyes', 'dark_urine', 'blurred_and_distorted_vision']
        }

    def predict_hybrid(self, symptoms, patient_data=None):
        vec = pd.DataFrame(np.zeros((1, len(self.features))), columns=self.features)
        for s in symptoms:
            if s in vec.columns: vec[s] = 1
        
        probs = self.model.predict_proba(vec)[0]
        top_indices = np.argsort(probs)[-3:][::-1] 
        top_disease = str(self.model.classes_[top_indices[0]])
        base_conf = float(probs[top_indices[0]] * 100)
        
        # Specialist Lookup
        specialist = str(self.specialist_map.get(top_disease, "General Physician")).strip()
        
        final_conf = base_conf
        logic_logs = []

        # Patient Data Adjustments
        if patient_data and patient_data.get('is_logged_in'):
            meds = [m.lower().strip() for m in patient_data.get('medications', [])]
            fam_hx = [f.lower().strip() for f in patient_data.get('family_history', [])]
            spec_lower = specialist.lower()
            
            if spec_lower in fam_hx:
                boost = float(self.inherited_info.get(spec_lower, 1.2))
                final_conf *= boost
                logic_logs.append(f"Genetic Boost applied for {specialist} history.")

            for med in meds:
                matches = self.med_side_effects[(self.med_side_effects['Medication'].str.lower() == med) & (self.med_side_effects['Symptom'].isin(symptoms))]
                for _, row in matches.iterrows():
                    penalty = float(row['Impact_Weight'])
                    final_conf *= penalty
                    logic_logs.append(f"Side effect penalty for {med}.")

        # Risk Scoring
        risk_score = 0
        risk_alerts = []
        for level, flags in self.RED_FLAGS.items():
            found = [s for s in symptoms if s in flags]
            if found:
                risk_score += {'CRITICAL': 50, 'HIGH': 30, 'MODERATE': 15}[level]
                risk_alerts.append(f"! {level} Risk symptom: {', '.join(found)}.")

        status = "🔴 CRITICAL" if risk_score >= 50 else "🟠 HIGH" if risk_score >= 30 else "🟡 MODERATE" if risk_score >= 15 else "🟢 LOW"

        return {
            "disease": top_disease, 
            "specialist": specialist, 
            "confidence": f"{min(float(final_conf), 100.0):.2f}%",
            "risk": status, 
            "alerts": risk_alerts, 
            "logs": logic_logs, 
            "probs": probs.tolist()
        }

    def get_next_question(self, symptoms, answered_no):
        res = self.predict_hybrid(symptoms)
        probs = np.array(res['probs'])
        
        # Sort indices to get the top two probabilities
        top_indices = np.argsort(probs)[-2:]
        p1 = probs[top_indices[1]] # Highest prob
        p2 = probs[top_indices[0]] # Second highest
        
        # --- FIX 1: The "Curiosity" Threshold ---
        # If the user has provided fewer than 3 symptoms, FORCE a question
        # even if the model is confident. This ensures the demo looks interactive.
        if len(symptoms) < 3:
            pass # Continue to differentiate logic
        elif (p1 - p2) > 0.98: # Increase from 0.95 to 0.98
            return None
            
        d1, d2 = self.model.classes_[top_indices[1]], self.model.classes_[top_indices[0]]
        
        # Get mean symptom values for the top two competing diseases
        stats = self.raw_data[self.raw_data['Disease'].isin([d1, d2])].groupby('Disease').mean()
        
        # --- FIX 2: Better Feature Filtering ---
        # Explicitly remove already asked symptoms from the search space
        asked = set(symptoms) | set(answered_no)
        available = [f for f in self.features if f not in asked]
        
        if not available:
            return None

        # Calculate the absolute difference between d1 and d2 symptoms
        # We want the symptom that one has and the other doesn't (the tie-breaker)
        diff = (stats.loc[d1, available] - stats.loc[d2, available]).abs()
        
        # --- FIX 3: Lower Difference Sensitivity ---
        # Return the best tie-breaker symptom even if the difference is small (0.01)
        if not diff.empty and diff.max() > 0.01:
            return str(diff.idxmax())
            
        return None