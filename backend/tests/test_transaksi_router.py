import sys
import unittest
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))

from routers.transaksi import router


class TransaksiRouterTests(unittest.TestCase):
    def test_router_is_available(self):
        self.assertTrue(router)


if __name__ == "__main__":
    unittest.main()
