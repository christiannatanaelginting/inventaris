import os

folders = [
    "routers",
    "models",
    "schemas",
    "services"
]

files = [
    "database.py",
    "models.py",
    "schemas.py",
    "auth.py",
    "main.py",
    "requirements.txt"
]

for folder in folders:
    os.makedirs(folder, exist_ok=True)

for file in files:
    if not os.path.exists(file):
        open(file, "w").close()

print("Backend berhasil dibuat!")