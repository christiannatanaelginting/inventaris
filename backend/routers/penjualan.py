from fastapi import APIRouter, Depends, HTTPException
from sqlalchemy.orm import Session

from database import SessionLocal
from models.barang import Barang
from models.penjualan import Penjualan
from schemas.penjualan import PenjualanCreate, PenjualanResponse
from services.stock_service import apply_stock_change

router = APIRouter(prefix="/penjualan", tags=["Penjualan"])


def get_db():
    db = SessionLocal()
    try:
        yield db
    finally:
        db.close()


@router.get("/", response_model=list[PenjualanResponse])
def get_all(db: Session = Depends(get_db)):
    return db.query(Penjualan).all()


@router.post("/", response_model=PenjualanResponse)
def create(data: PenjualanCreate, db: Session = Depends(get_db)):
    barang = db.query(Barang).filter(Barang.id == data.barang_id).first()
    if not barang:
        raise HTTPException(404, "Barang tidak ditemukan")

    try:
        apply_stock_change(barang, data.jumlah, "out")
    except ValueError as exc:
        raise HTTPException(400, str(exc)) from exc

    penjualan = Penjualan(**data.model_dump())
    db.add(penjualan)
    db.commit()
    db.refresh(penjualan)
    return penjualan
