from sqlalchemy import Column, Integer, String, Float, DateTime, ForeignKey
from sqlalchemy.sql import func
from database import Base


class Penjualan(Base):
    __tablename__ = "penjualan"

    id = Column(Integer, primary_key=True, index=True)
    barang_id = Column(Integer, ForeignKey("barang.id"), nullable=False)
    jumlah = Column(Integer, nullable=False)
    total = Column(Float, nullable=False)
    pelanggan = Column(String(100), nullable=True)
    created_at = Column(DateTime(timezone=True), server_default=func.now())
