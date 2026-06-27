import unittest
from types import SimpleNamespace

from services.stock_service import apply_stock_change


class StockLogicTests(unittest.TestCase):
    def test_increase_stock(self):
        barang = SimpleNamespace(stok=10)
        apply_stock_change(barang, 5, "in")
        self.assertEqual(barang.stok, 15)

    def test_decrease_stock(self):
        barang = SimpleNamespace(stok=10)
        apply_stock_change(barang, 3, "out")
        self.assertEqual(barang.stok, 7)

    def test_rejects_insufficient_stock(self):
        barang = SimpleNamespace(stok=2)
        with self.assertRaises(ValueError):
            apply_stock_change(barang, 3, "out")


if __name__ == "__main__":
    unittest.main()
