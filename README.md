[README (2).md](https://github.com/user-attachments/files/36026938/README.2.md)
# MedAI (e_hospital)

A Docker-based hospital platform built with Laravel and Python. It connects patients, doctors and hospitals in one web app, with an AI symptom checker that suggests which specialist to see.

> MedAI gives preliminary guidance only. It is not a substitute for professional medical advice.

## Features

- **Admin:** create and delete verified doctor accounts.
- **Doctor:** register patients with a unique ID, add and edit prescriptions and lab reports, and view each patient's full history in one place. Records can be edited but never deleted.
- **Patient:** describe symptoms to get a risk level and a recommended specialist, search for nearby doctors and hospitals, and send an emergency SOS to doctors who are available.
- **Security:** role-based access, hashed passwords, and OTP verification with Twilio.

## Tech stack

| Part | Technology |
| --- | --- |
| Web app | PHP (Laravel), HTML, JavaScript |
| AI service | Python, Flask, scikit-learn (Random Forest), pandas, NumPy, networkx |
| Chatbot | Groq API |
| Database | PostgreSQL |
| OTP | Twilio |
| Packaging | Docker, Docker Compose |

## How it works

1. The browser talks to the Laravel app (login, roles, records, nearby search, SOS).
2. For self-diagnosis, Laravel sends the symptoms to the Flask AI service.
3. The AI service returns a risk level and a recommended specialist type.
4. Records, users and locations are stored in PostgreSQL.

## Folders

- `laravel/` – the Laravel web app
- `python/` – the Flask AI service
- `e_clinic/` – project configuration (including `.env.example`)
- `docker-compose.yml` – runs all services together

## Run it locally

You need [Docker](https://www.docker.com/) installed.

```bash
git clone https://github.com/Sandipan9892/e_hospital.git
cd e_hospital
cp e_clinic/.env.example e_clinic/.env
docker compose up --build
```

Before the last step, open `e_clinic/.env` and fill in your own values (for example the database settings, Twilio details and Groq API key, as listed in `.env.example`). Never commit your real `.env` file or share your API keys.

When the containers are running, open the app in your browser at `http://127.0.0.1:8000`.

## Contributors

MedAI was built by a team of five:

| Name | Role |
| --- | --- |
| Sandipan Belel ([@Sandipan9892](https://github.com/Sandipan9892)) | Lead Developer / Backend / ML Engineer |
| Ripan Bhattacharya | Data Scientist |
| Sayan Ghorai | UI/UX Designer / Frontend |
| Durba Khusari | Cybersecurity / Database Admin |
| Devlina Saha ([@devlinasaha](https://github.com/devlinasaha)) | Front-end web page design / OTP verification with Twilio / and parts of the database system |
