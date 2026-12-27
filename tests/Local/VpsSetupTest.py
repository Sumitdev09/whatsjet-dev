"""Offline checks for the VPS installer. Run python3 tests/Local/VpsSetupTest.py."""
import os
from pathlib import Path
import sys
import tempfile
import unittest
from unittest.mock import patch

sys.path.insert(0, str(Path(__file__).resolve().parents[2]))
import vps


class VpsSetupTest(unittest.TestCase):
    def test_domain(self):
        self.assertEqual(vps.hostname(" https://WhatsJet.Example.com/ "), "whatsjet.example.com")
        for value in ("https://example.com/app", "example.org:80", "127.0.0.1", "example.org\nX=1"):
            with self.assertRaises(ValueError):
                vps.hostname(value)

    def test_pooler_drops_embedded_secret(self):
        uri = "postgresql://postgres.exampleproject@[HOST]:5432/postgres".replace(
            "[HOST]", "aws-0-eu-west-1.pooler.supabase.com")
        self.assertEqual(vps.pooler(uri.replace("@", ":[YOUR-PASSWORD]@") + "?sslmode=require"), uri)
        for invalid in (uri.replace("5432", "6543"), uri.replace(".com", ".com.example"),
                        "https://supabase.com/dashboard/project/exampleproject"):
            with self.assertRaises(ValueError):
                vps.pooler(invalid)

    def test_avoid_replacing_configured_install(self):
        with tempfile.TemporaryDirectory() as folder, patch.object(vps, "CONFIG", Path(folder)/".env.vps"):
            cfg = dict(WJ_DOMAIN="example.com", WJ_DATABASE="local", WJ_PG_ROOT="1"*64, WJ_READY="yes")
            vps.save(cfg)
            with patch.object(vps.subprocess, "run"), patch.object(vps, "compose") as compose:
                for args in ([], ["--supabase"]):
                    with patch.object(sys, "argv", ["vps.py", "install", *args]):
                        with self.assertRaises(ValueError):
                            vps.main()
                compose.assert_not_called()
            self.assertEqual(vps.read_settings(), cfg)

    def test_avoid_replacing_existing_volumes(self):
        with tempfile.TemporaryDirectory() as folder, patch.object(vps, "CONFIG", Path(folder)/".env.vps"):
            with patch.object(vps.subprocess, "run"), patch.object(sys, "argv", ["vps.py", "install"]):
                with patch.object(vps.subprocess, "check_output", return_value=vps.PROJECT + "_state\n"):
                    with self.assertRaisesRegex(ValueError, "existing VPS data"):
                        vps.main()
                    self.assertFalse(vps.CONFIG.exists())

    def test_database_selection(self):
        with patch.dict(os.environ, {"WJ_DOMAIN": "wrong.org", "COMPOSE_FILE": "other.yml"}):
            for database in ("local", "supabase"):
                with patch.object(vps.subprocess, "run") as run:
                    vps.compose({"WJ_DATABASE": database}, "ps")
                    self.assertEqual("compose.postgres.yaml" in run.call_args.args[0], database == "local")
                    self.assertNotIn("WJ_DOMAIN", run.call_args.kwargs["env"])
                    self.assertNotIn("COMPOSE_FILE", run.call_args.kwargs["env"])


if __name__ == "__main__":
    unittest.main()
