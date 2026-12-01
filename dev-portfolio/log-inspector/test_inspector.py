import unittest
from pathlib import Path
from inspector import analyze
class InspectorTests(unittest.TestCase):
    def test_sample(self):
        with Path(__file__).with_name('sample.log').open() as f: r=analyze(f)
        self.assertEqual(r['requests'],4); self.assertEqual(r['bytes'],650); self.assertEqual(r['error_rate_pct'],50);self.assertIn(('/docs',1),r['top_paths'])
    def test_invalid(self):
        self.assertEqual(analyze(['broken'])['invalid_lines'],1)
        self.assertEqual(analyze([])['error_rate_pct'],0)
if __name__=='__main__': unittest.main()
