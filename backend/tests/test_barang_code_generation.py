import sys
import unittest
from pathlib import Path
from types import SimpleNamespace

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))

from routers.barang import resolve_kode_barang


class DummyQuery:
    def __init__(self, values):
        self._values = values

    def all(self):
        return [(value,) for value in self._values]


class DummySession:
    def __init__(self, values):
        self._values = values

    def query(self, _model):
        return DummyQuery(self._values)


class BarangCodeGeneratorTests(unittest.TestCase):
    def test_reuses_existing_code_when_duplicate(self):
        db = DummySession(["1234", "1235"])
        self.assertEqual(resolve_kode_barang(db, "1234"), "1236")

    def test_returns_next_code_when_no_preference_given(self):
        db = DummySession(["1234", "1235"])
        self.assertEqual(resolve_kode_barang(db), "1236")


if __name__ == "__main__":
    unittest.main()
