from sqlalchemy import Column, Integer, String, Float, ForeignKey
from sqlalchemy.orm import relationship
from database import Base


class Barang(Base):
    __tablename__ = "barang"

    id = Column(Integer, primary_key=True, index=True)
    kode_barang = Column(String(30), unique=True, nullable=True)
    nama_barang = Column(String(150), nullable=True)
    kategori_id = Column(Integer, ForeignKey("kategori.id"), nullable=True)
    supplier_id = Column(Integer, nullable=True)
    stok = Column(Integer, nullable=True, default=0)
    harga_beli = Column(Float, nullable=True, default=0)
    harga_jual = Column(Float, nullable=True, default=0)

    kategori = relationship("Kategori")
