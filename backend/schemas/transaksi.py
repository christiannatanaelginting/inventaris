from datetime import datetime
from typing import Optional

from pydantic import BaseModel


class TransaksiCreate(BaseModel):
    jenis: str
    barang_id: int
    jumlah: int
    keterangan: Optional[str] = None


class TransaksiResponse(BaseModel):
    id: int
    jenis: str
    barang_id: int
    jumlah: int
    keterangan: Optional[str]
    created_at: Optional[datetime] = None

    class Config:
        from_attributes = True
