from fastapi import APIRouter, Depends, HTTPException
from sqlalchemy.orm import Session

from database import SessionLocal
from models.kategori import Kategori
from schemas.kategori import KategoriCreate, KategoriResponse

router = APIRouter(
    prefix="/kategori",
    tags=["Kategori"]
)


def get_db():
    db = SessionLocal()
    try:
        yield db
    finally:
        db.close()


# ===========================
# GET ALL
# ===========================
@router.get("/", response_model=list[KategoriResponse])
def get_all(db: Session = Depends(get_db)):
    return db.query(Kategori).all()


# ===========================
# GET BY ID
# ===========================
@router.get("/{id}", response_model=KategoriResponse)
def get_by_id(id: int, db: Session = Depends(get_db)):
    kategori = db.query(Kategori).filter(Kategori.id == id).first()

    if not kategori:
        raise HTTPException(404, "Kategori tidak ditemukan")

    return kategori


# ===========================
# CREATE
# ===========================
@router.post("/", response_model=KategoriResponse)
def create(data: KategoriCreate, db: Session = Depends(get_db)):
    kategori = Kategori(
        nama_kategori=data.nama_kategori
    )

    db.add(kategori)
    db.commit()
    db.refresh(kategori)

    return kategori


# ===========================
# UPDATE
# ===========================
@router.put("/{id}", response_model=KategoriResponse)
def update(id: int, data: KategoriCreate, db: Session = Depends(get_db)):

    kategori = db.query(Kategori).filter(Kategori.id == id).first()

    if not kategori:
        raise HTTPException(404, "Kategori tidak ditemukan")

    kategori.nama_kategori = data.nama_kategori

    db.commit()
    db.refresh(kategori)

    return kategori


# ===========================
# DELETE
# ===========================
@router.delete("/{id}")
def delete(id: int, db: Session = Depends(get_db)):

    kategori = db.query(Kategori).filter(Kategori.id == id).first()

    if not kategori:
        raise HTTPException(404, "Kategori tidak ditemukan")

    db.delete(kategori)
    db.commit()

    return {
        "message": "Kategori berhasil dihapus"
    }