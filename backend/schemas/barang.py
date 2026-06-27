from pydantic import BaseModel
from typing import Optional


class BarangCreate(BaseModel):
    kode_barang: str
    nama_barang: str
    harga_beli: float = 0
    harga_jual: float = 0
    stok: int = 0
    kategori_id: Optional[int] = None


class BarangResponse(BaseModel):
    id: int
    kode_barang: str
    nama_barang: str
    harga_beli: float
    harga_jual: float
    stok: int
    kategori_id: Optional[int]

    class Config:
        from_attributes = True
