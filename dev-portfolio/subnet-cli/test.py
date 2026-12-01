import subprocess, unittest, pathlib
class Tests(unittest.TestCase):
    def run_cli(self, value): return subprocess.run([str(pathlib.Path(__file__).with_name('subnet').resolve()),value],capture_output=True,text=True)
    def test_network(self):
        r=self.run_cli('192.168.1.37/26');self.assertEqual(r.returncode,0);self.assertIn('Network: 192.168.1.0',r.stdout);self.assertIn('Broadcast: 192.168.1.63',r.stdout);self.assertIn('Usable hosts: 62',r.stdout)
    def test_edges(self):
        for value, count in [('0.0.0.0/0',4294967294),('10.0.0.1/31',2),('10.0.0.1/32',1)]:self.assertIn(f'Usable hosts: {count}',self.run_cli(value).stdout)
    def test_bad(self):
        for value in ['256.0.0.1/24','1.2.3.4/33','1.2.3.4/24x','1.2.3/24']:self.assertNotEqual(self.run_cli(value).returncode,0)
if __name__=='__main__': unittest.main()
