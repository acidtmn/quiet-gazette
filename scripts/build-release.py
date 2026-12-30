"""Build an installable Quiet Gazette archive with Python 3.10+ and no third-party modules."""
from hashlib import sha256
import json
from pathlib import Path
import re
from zipfile import ZipFile, ZipInfo, ZIP_DEFLATED

ROOT = Path(__file__).resolve().parents[1]
SLUG = "quiet-gazette"
OUTPUT = ROOT / "dist"
ASSETS = {"inc": {".php"}, "template-parts": {".php"}, "assets": {".css", ".js"},
          "languages": {".mo", ".po", ".pot"}}


def header(text, field):
    match = re.search(r"^" + re.escape(field) + r":\s*(.+)$", text, re.M)
    if not match:
        raise ValueError("Missing field " + field)
    return match[1].strip()


def build():
    style = (ROOT / "style.css").read_text(encoding="utf-8")
    readme = (ROOT / "readme.txt").read_text(encoding="utf-8")
    version = header(style, "Version")
    if (not re.fullmatch(r"\d+\.\d+\.\d+", version) or header(readme, "Stable tag") != version
            or header(style, "Text Domain") != SLUG or header(style, "Theme Name") != "Quiet Gazette"):
        raise ValueError("Check the version, theme name and text domain")
    files = [ROOT / n for n in ("LICENSE", "screenshot.jpg", "style.css", "theme.json", "readme.txt")]
    files.extend(ROOT.glob("*.php"))
    for folder, suffixes in ASSETS.items():
        for file in (ROOT / folder).rglob("*"):
            if file.is_dir() and not file.is_symlink():
                continue
            if file.suffix not in suffixes or file.is_symlink():
                raise ValueError("Unexpected asset " + file.name)
            files.append(file)
    names = {f.relative_to(ROOT).as_posix() for f in files}
    if not {"index.php", "functions.php", "languages/quiet-gazette.pot", "languages/ru_RU.po",
            "languages/ru_RU.mo", "assets/css/main.css", "assets/css/blocks.css",
            "assets/css/editor-style.css", "inc/blocks.php"}.issubset(names):
        raise ValueError("Missing theme files")
    OUTPUT.mkdir(exist_ok=True)
    archive = OUTPUT / f"{SLUG}-{version}.zip"
    with ZipFile(archive, "w") as package:
        for name in sorted(names):
            f = ROOT / name
            if f.is_symlink() or not f.resolve().is_relative_to(ROOT) or not f.stat().st_size:
                raise ValueError("Invalid theme file " + name)
            member = ZipInfo(f"{SLUG}/{name}", (2026, 1, 1, 0, 0, 0))
            member.create_system = 3
            member.external_attr = 0o100644 << 16
            package.writestr(member, f.read_bytes(), compress_type=ZIP_DEFLATED, compresslevel=9)
    with ZipFile(archive) as package:
        if package.testzip() or len(package.namelist()) != len(names):
            raise ValueError("Archive validation failed")
    digest = sha256(archive.read_bytes()).hexdigest()
    archive.with_suffix(".zip.sha256").write_bytes(f"{digest}  {archive.name}\n".encode())
    manifest = dict(name="Quiet Gazette", slug=SLUG, version=version, author=header(style, "Author"),
                    authorUrl=header(style, "Author URI"), license="GPL-2.0-or-later", priceRub=0,
                    wordpressMinimum=header(style, "Requires at least"), phpMinimum=header(style, "Requires PHP"),
                    archive=archive.name, bytes=archive.stat().st_size, sha256=digest, files=len(names))
    (OUTPUT / "release-manifest.json").write_text(json.dumps(manifest, indent=2) + "\n", encoding="utf-8")
    print(json.dumps(manifest))


if __name__ == "__main__":
    build()
