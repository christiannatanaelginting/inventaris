from fastapi import APIRouter, Depends, HTTPException
from sqlalchemy.orm import Session

from database import SessionLocal
from models.barang import Barang
from models.transaksi import Transaksi
from schemas.transaksi import TransaksiCreate, TransaksiResponse
from services.stock_service import apply_stock_change

router = APIRouter(prefix="/transaksi", tags=["Transaksi"])


def get_db():
    db = SessionLocal()
    try:
        yield db
    finally:
        db.close()


@router.get("/", response_model=list[TransaksiResponse])
def get_all(db: Session = Depends(get_db)):
    return db.query(Transaksi).order_by(Transaksi.created_at.desc()).all()


@router.post("/", response_model=TransaksiResponse)
def create(data: TransaksiCreate, db: Session = Depends(get_db)):
    barang = db.query(Barang).filter(Barang.id == data.barang_id).first()
    if not barang:
        raise HTTPException(404, "Barang tidak ditemukan")

    try:
        apply_stock_change(barang, data.jumlah, data.jenis)
    except ValueError as exc:
        raise HTTPException(400, str(exc)) from exc

    transaksi = Transaksi(**data.model_dump())
    db.add(transaksi)
    db.commit()
    db.refresh(transaksi)
    return transaksi
