from pydantic import BaseModel
from typing import Optional


class PenjualanCreate(BaseModel):
    barang_id: int
    jumlah: int
    total: float
    pelanggan: Optional[str] = None


class PenjualanResponse(BaseModel):
    id: int
    barang_id: int
    jumlah: int
    total: float
    pelanggan: Optional[str]

    class Config:
        from_attributes = True
