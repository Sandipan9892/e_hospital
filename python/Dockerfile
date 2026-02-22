FROM python:3.9-slim
WORKDIR /app

# Install dependencies from the ml folder
COPY e_clinic/ml/requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

# Copy everything from the ml folder into the container's /app
COPY e_clinic/ml/ .

EXPOSE 8000
CMD ["python", "main.py"]