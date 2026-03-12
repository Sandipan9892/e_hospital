from flask import Flask, request, jsonify
from flask_cors import CORS  # Import CORS
from processor import MedAIBrain
from assistant import HospitalAssistant
import os
from dotenv import load_dotenv

load_dotenv(os.path.join(os.path.dirname(__file__), '.env'))

app = Flask(__name__)
CORS(app)  # Enable CORS for all routes

# Initialize the brain (ensure data files are in the /data folder)
brain = MedAIBrain(
    'data/Processed_Training_Data.csv', 
    'data/Disease_Specialist_Map (1).csv', 
    'data/medication_side_effects.csv', 
    'data/inherited_diseases.csv'
)

# --- 2. INITIALIZE THE ASSISTANT ---
# This builds the navigation graph once when the server starts
assistant = HospitalAssistant()

# Your API Key (Ideally move this to an environment variable later)
GROQ_API_KEY = os.getenv("GROQ_API_KEY")

@app.route('/predict', methods=['POST'])
def predict():
    data = request.json
    symptoms = data.get('symptoms', [])
    patient_data = data.get('patient_data', None)
    
    result = brain.predict_hybrid(symptoms, patient_data)
    return jsonify(result)

@app.route('/next-question', methods=['POST'])
def next_question():
    data = request.json
    symptoms = data.get('symptoms', [])
    answered_no = data.get('answered_no', [])
    
    question = brain.get_next_question(symptoms, answered_no)
    return jsonify({"next_question": question})

# --- 3. THE NEW CHAT ENDPOINT ---
@app.route('/api/chat', methods=['POST'])
def chat():
    try:
        data = request.json
        user_query = data.get('query')
        current_url = data.get('url', 'http://localhost:8000/')
        doctor_name = data.get('doctor_name', 'MedAI Assistant')

        if not user_query:
            return jsonify({"response": "Please type something."}), 400

        # Get the personalized response from assistant.py
        response_text = assistant.get_response(
            query=user_query, 
            current_url=current_url, 
            doctor_name=doctor_name, 
            api_key=GROQ_API_KEY
        )

        return jsonify({"response": response_text})

    except Exception as e:
        print(f"❌ Chat Error: {e}")
        return jsonify({"response": "I'm having a little trouble connecting. Can you try again?"})

if __name__ == '__main__':
    # host 0.0.0.0 allows communication between Docker containers
    app.run(host='0.0.0.0', port=8000)