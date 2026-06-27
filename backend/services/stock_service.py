def apply_stock_change(barang, quantity, movement_type):
    if movement_type not in {"in", "out"}:
        raise ValueError("Tipe pergerakan tidak valid")

    if movement_type == "out" and barang.stok < quantity:
        raise ValueError("Stok tidak mencukupi")

    if movement_type == "in":
        barang.stok += quantity
    else:
        barang.stok -= quantity

    return barang.stok
