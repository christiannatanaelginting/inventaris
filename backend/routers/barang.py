from fastapi import APIRouter, Depends, HTTPException
from sqlalchemy.orm import Session

from database import SessionLocal
from models.barang import Barang
from schemas.barang import BarangCreate, BarangResponse


def resolve_kode_barang(db: Session, preferred_code: str | None = None) -> str:
    numeric_codes = []
    for item in db.query(Barang.kode_barang).all():
        code = item[0]
        if isinstance(code, str):
            value = code.strip()
            if value.isdigit():
                numeric_codes.append(int(value))

    existing_codes = set(numeric_codes)
    if preferred_code and str(preferred_code).strip().isdigit():
        preferred_value = int(str(preferred_code).strip())
        if preferred_value not in existing_codes:
            return str(preferred_value)

    candidate = max(existing_codes, default=122) + 1
    while candidate in existing_codes:
        candidate += 1
    return str(candidate)


def generate_kode_barang(db: Session) -> str:
    return resolve_kode_barang(db)

router = APIRouter(prefix="/barang", tags=["Barang"])


def get_db():
    db = SessionLocal()
    try:
        yield db
    finally:
        db.close()


@router.get("/", response_model=list[BarangResponse])
def get_all(db: Session = Depends(get_db)):
    return db.query(Barang).all()


@router.post("/", response_model=BarangResponse)
def create(data: BarangCreate, db: Session = Depends(get_db)):
    payload = data.model_dump()
    payload["kode_barang"] = resolve_kode_barang(db, payload.get("kode_barang"))
    barang = Barang(**payload)
    db.add(barang)
    db.commit()
    db.refresh(barang)
    return barang


@router.put("/{barang_id}", response_model=BarangResponse)
def update(barang_id: int, data: BarangCreate, db: Session = Depends(get_db)):
    barang = db.query(Barang).filter(Barang.id == barang_id).first()
    if not barang:
        raise HTTPException(404, "Barang tidak ditemukan")

    payload = data.model_dump()
    if not payload.get("kode_barang") or not str(payload["kode_barang"]).strip():
        payload["kode_barang"] = barang.kode_barang
    else:
        payload["kode_barang"] = resolve_kode_barang(db, payload.get("kode_barang"))

    for key, value in payload.items():
        setattr(barang, key, value)

    db.commit()
    db.refresh(barang)
    return barang


@router.delete("/{barang_id}")
def delete(barang_id: int, db: Session = Depends(get_db)):
    barang = db.query(Barang).filter(Barang.id == barang_id).first()
    if not barang:
        raise HTTPException(404, "Barang tidak ditemukan")

    db.delete(barang)
    db.commit()
    return {"message": "Barang berhasil dihapus"}
