from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware

from database import Base, engine
from models import barang, kategori
from routers.kategori import router as kategori_router
from routers.barang import router as barang_router
from routers.transaksi import router as transaksi_router
from routers.penjualan import router as penjualan_router
from routers.laporan import router as laporan_router

app = FastAPI(title="Inventaris API")

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

Base.metadata.create_all(bind=engine)

app.include_router(kategori_router)
app.include_router(barang_router)
app.include_router(transaksi_router)
app.include_router(penjualan_router)
app.include_router(laporan_router)

@app.get("/")
def home():
    return {"message": "Inventaris API Berjalan"}