from flask import Flask, request, jsonify
from processor import MedAIBrain

app = Flask(__name__)

# Initialize the brain (ensure data files are in the /data folder)
brain = MedAIBrain(
    'data/Processed_Training_Data.csv', 
    'data/Disease_Specialist_Map (1).csv', 
    'data/medication_side_effects.csv', 
    'data/inherited_diseases.csv'
)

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

if __name__ == '__main__':
    # host 0.0.0.0 allows communication between Docker containers
    app.run(host='0.0.0.0', port=8000)