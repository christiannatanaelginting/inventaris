from database import engine

try:
    conn = engine.connect()
    print("Koneksi Berhasil")
    conn.close()
except Exception as e:
    print(e)