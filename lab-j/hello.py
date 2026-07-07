import sys

imie = "Kacper"
album = "57932"

python_version = f"{sys.version_info.major}.{sys.version_info.minor}.{sys.version_info.micro}"
python_path = sys.executable

wiadomosc = f"Hello {imie} ({album}). This environment is using Python version {python_version} at location {python_path}."

print(wiadomosc)