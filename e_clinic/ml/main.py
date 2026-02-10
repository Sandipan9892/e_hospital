from fastapi import FastAPI
import pickle
import pandas as pd

app = FastAPI()

# Load your model once when the server starts
model = pickle.load(open("models/disease_predictor.pkl", "rb"))

@app.post("/predict")
async def predict(data: dict):
    # Convert incoming JSON to DataFrame for the model
    df = pd.DataFrame([data])
    prediction = model.predict(df)
    probability = model.predict_proba(df).max()
    
    return {
        "prediction": str(prediction[0]),
        "confidence": float(probability)
    }