from fastapi import APIRouter, Depends
from sqlalchemy.orm import Session
from reportlab.lib.pagesizes import letter
from reportlab.pdfgen import canvas
from io import BytesIO
from fastapi.responses import Response
from datetime import datetime

from database import SessionLocal
from models.barang import Barang
from models.transaksi import Transaksi

router = APIRouter(prefix="/laporan", tags=["Laporan"])


def get_db():
    db = SessionLocal()
    try:
        yield db
    finally:
        db.close()


@router.get("/pdf")
def export_pdf(db: Session = Depends(get_db)):
    buffer = BytesIO()
    p = canvas.Canvas(buffer, pagesize=letter)
    p.setTitle("Receipt Inventaris")
    p.setFont("Helvetica-Bold", 16)
    p.drawString(40, 770, "RECEIPT INVENTARIS ELEKTRONIK")
    p.setFont("Helvetica", 10)
    p.drawString(40, 750, f"Tanggal: {datetime.now().strftime('%d/%m/%Y %H:%M')}")
    p.drawString(40, 735, "========================")

    barang_list = db.query(Barang).all()
    y = 715
    for barang in barang_list:
        p.drawString(40, y, f"{barang.nama_barang} | Kode: {barang.kode_barang}")
        p.drawString(40, y - 12, f"Stok: {barang.stok} | Beli: Rp {int(barang.harga_beli or 0):,} | Jual: Rp {int(barang.harga_jual or 0):,}")
        y -= 28
        if y < 60:
            p.showPage()
            y = 770

    p.drawString(40, y - 20, "========================")
    p.drawString(40, y - 40, "Riwayat Pergerakan")

    transaksi_list = db.query(Transaksi).order_by(Transaksi.created_at.desc()).limit(10).all()
    y -= 60
    for transaksi in transaksi_list:
        ts = transaksi.created_at.strftime('%d/%m/%Y %H:%M') if transaksi.created_at else '-'
        p.drawString(40, y, f"{ts} | {transaksi.jenis.upper()} | {transaksi.jumlah} unit")
        y -= 12
        if y < 60:
            p.showPage()
            y = 770

    p.save()
    buffer.seek(0)
    return Response(buffer.getvalue(), media_type="application/pdf", headers={"Content-Disposition": "attachment; filename=receipt-inventaris.pdf"})
