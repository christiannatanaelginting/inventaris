from pydantic import BaseModel

class KategoriCreate(BaseModel):
    nama_kategori: str

class KategoriResponse(BaseModel):
    id: int
    nama_kategori: str

    class Config:
        from_attributes = True