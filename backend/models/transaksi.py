from sqlalchemy import Column, Integer, String, DateTime, ForeignKey, Text
from sqlalchemy.sql import func
from database import Base


class Transaksi(Base):
    __tablename__ = "transaksi"

    id = Column(Integer, primary_key=True, index=True)
    jenis = Column(String(20), nullable=False)  # masuk / keluar
    barang_id = Column(Integer, ForeignKey("barang.id"), nullable=False)
    jumlah = Column(Integer, nullable=False)
    keterangan = Column(Text, nullable=True)
    created_at = Column(DateTime(timezone=True), server_default=func.now())
