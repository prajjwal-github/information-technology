"""Build verification and smoke-test suite for the PCCOE IT Apache + PHP portal (no ZIP step)."""
from html import unescape
from http.cookiejar import CookieJar
from pathlib import Path
import re
import socket
import subprocess
import tempfile
import time
from urllib.error import HTTPError, URLError
from urllib.parse import quote, urlencode, urlsplit, unquote
from urllib.request import build_opener, HTTPCookieProcessor, ProxyHandler
import xml.etree.ElementTree as ET

ROOT = Path(__file__).resolve().parent.parent
ORIGIN = "https://it.pccoepune.com/"
PHP = ["php", "-d", "date.timezone=Asia/Kolkata"]

# Known external/pending assets excluded from Git repo due to size/missing official source
DEFERRED_MISSING_ASSETS = {
    "assets/videos/rd_vid.mp4": "130 MB video excluded via .gitignore; upload directly via FileZilla",
    "assets/pdf/kalpataru-poster.pdf": "Missing from official it.pccoepune.com source (HTTP 404)",
}


def check(condition, message):
    if not condition:
        raise RuntimeError(message)


def smoke(site, pages, available_files):
    with socket.socket() as sock:
        sock.bind(("127.0.0.1", 0))
        address = f"127.0.0.1:{sock.getsockname()[1]}"
    client = build_opener(ProxyHandler({}), HTTPCookieProcessor(CookieJar()))

    def request(path, data=None, status=200):
        try:
            response = client.open(
                "http://" + address + "/" + path,
                urlencode(data).encode() if data else None,
                timeout=5,
            )
        except HTTPError as error:
            response = error
        with response:
            body = response.read().decode("utf-8", errors="replace")
            check(
                response.code == status
                and "</html>" in body
                and not re.search(r"(Warning|Deprecated|Notice|Fatal error):", body),
                f"Bad response for {path}: HTTP {response.code} {body[:200]}",
            )
            return body

    with tempfile.TemporaryDirectory() as sess_dir, tempfile.TemporaryFile() as log:
        server = subprocess.Popen(
            PHP
            + [
                "-d",
                "disable_functions=mail",
                "-d",
                "display_errors=1",
                "-d",
                "error_reporting=-1",
                "-d",
                "session.save_path=" + sess_dir,
                "-S",
                address,
            ],
            cwd=site,
            stdout=log,
            stderr=log,
        )
        try:
            for attempt in range(40):
                try:
                    request("")
                    break
                except URLError:
                    if server.poll() is not None or attempt == 39:
                        log.seek(0)
                        raise RuntimeError(log.read().decode("utf-8", errors="replace"))
                    time.sleep(0.1)

            for page in sorted(pages | {"404.php"}):
                body = request(page, status=404 if page == "404.php" else 200)
                if page in pages:
                    expected_canonical = ORIGIN if page == "index.php" else ORIGIN + quote(page)
                    check(
                        f'href="{expected_canonical}" rel="canonical"' in body,
                        f"{page}: missing canonical link for {expected_canonical}",
                    )
                    check('property="og:title"' in body, f"{page}: missing og:title")
                    check('name="description"' in body, f"{page}: missing description")
                    check('name="keywords"' in body, f"{page}: missing keywords")
                else:
                    check('name="robots" content="noindex"' in body, "404.php: missing noindex")

                body_html = body.split("</head>", 1)[-1]
                check(
                    not re.search(
                        r"https?://it[.]pccoepune[.]com/(?:assets|images|pdf|videos)/", body_html
                    ),
                    f"{page}: external it.pccoepune.com media URL found in body",
                )

                for attr, link in re.findall(r'(href|src|content)="([^"]+)"', body):
                    if link.startswith(ORIGIN):
                        link = link[len(ORIGIN) :]
                    elif attr == "content" and not link.startswith("assets/"):
                        continue
                    url = urlsplit(unescape(link))
                    if not url.scheme and not url.netloc and url.path not in ("", "/"):
                        rel = unquote(url.path).lstrip("/")
                        if "${" in rel or rel in DEFERRED_MISSING_ASSETS:
                            continue
                        check(rel in available_files, f"{page}: missing target {link}")

            # Contact form: CSRF rejection, validation, and mail fallback checks
            form = request("contact.php")
            m = re.search(r'name="csrf_token" type="hidden" value="([a-f0-9]+)"', form)
            check(m is not None, "contact.php: missing csrf_token hidden input")
            token = m.group(1)

            data = {
                "send": "",
                "name": "Test User",
                "email": "test@example.org",
                "subject": "Deployment Test",
                "message": "Verification message from build.py",
            }
            check("security token was invalid" in request("contact.php", data), "CSRF check failed")
            data["csrf_token"] = token
            check(
                "Please enter a valid email"
                in request("contact.php", dict(data, email="bad")),
                "Email validation check failed",
            )
            fallback_body = request("contact.php", data)
            check(
                "mail service is currently unavailable" in fallback_body
                and "Pccoeitdept@gmail.com" in fallback_body,
                "Mail fallback check failed",
            )
            print("Contact form checks passed: CSRF token rejection, email validation, mail() fallback.")
        finally:
            server.terminate()
            server.wait()


def collect_referenced_media(php_files, available_files):
    media = set()
    deferred = set()
    for name in php_files:
        source = (ROOT / name).read_text(encoding="utf-8")
        for link in re.findall(r"""assets/(?:images|pdf|videos)/[^"'?#]+""", source):
            rel = unquote(unescape(link))
            if "{" in rel or "$" in rel or "<" in rel:
                continue
            if rel in DEFERRED_MISSING_ASSETS:
                deferred.add(rel)
                continue
            check(rel in available_files, f"{name}: missing asset {rel}")
            media.add(rel)
    return media, deferred


AMBIGUOUS_UNLINKED_PAGES = {
    "codechef-core-team.php",
    "gdgc-core-team.php",
    "ieee-core-team.php",
    "mlsc-core-team.php",
}


def run_checks():
    pages = {p.name for p in ROOT.glob("*.php")} - {"404.php"}
    linked_pages = pages - AMBIGUOUS_UNLINKED_PAGES
    check(len(linked_pages) == 42, f"Expected 42 linked root pages, found {len(linked_pages)}")

    urls = [node.text for node in ET.parse(ROOT / "sitemap.xml").iterfind(".//{*}loc")]
    check(sorted(urls) == sorted(ORIGIN + p for p in linked_pages), "sitemap.xml URL mismatch")
    print(f"Sitemap check passed: {len(urls)} URLs match all 42 linked public pages (+ {len(pages & AMBIGUOUS_UNLINKED_PAGES)} unlinked ambiguous).")

    required_shell = {
        "404.php",
        ".htaccess",
        "robots.txt",
        "sitemap.xml",
        "includes/.htaccess",
        "partials/.htaccess",
        "includes/bootstrap.php",
        "includes/config.php",
        "partials/head.php",
        "partials/header.php",
        "partials/spotlight.php",
        "partials/page-banner.php",
        "partials/sidebar.php",
        "partials/footer.php",
        "assets/css/main.css",
        "assets/css/elements.css",
        "assets/css/it-style.css",
        "assets/js/main.js",
        "data/faculty-data.js",
        "assets/vendor/bootstrap/css/bootstrap.min.css",
        "assets/vendor/bootstrap/js/bootstrap.bundle.min.js",
    }
    for req in sorted(required_shell):
        check((ROOT / req).is_file(), f"Missing required file: {req}")

    # Security directives in root, includes, and partials .htaccess
    root_ht = (ROOT / ".htaccess").read_text(encoding="utf-8")
    for directive in ("Options -Indexes", "DirectoryIndex index.php", "ErrorDocument 404 /404.php", "X-Content-Type-Options", "Referrer-Policy"):
        check(directive in root_ht, f"Missing in .htaccess: {directive}")
    for sub in ("includes/.htaccess", "partials/.htaccess", "_dev/.htaccess"):
        check("Require all denied" in (ROOT / sub).read_text(encoding="utf-8"), f"Missing Require all denied in {sub}")

    all_php = sorted(
        list(ROOT.glob("*.php"))
        + list((ROOT / "includes").glob("*.php"))
        + list((ROOT / "partials").glob("*.php"))
    )
    for p in all_php:
        subprocess.run(PHP + ["-l", str(p.relative_to(ROOT))], cwd=ROOT, check=True, stdout=subprocess.DEVNULL)
    print(f"PHP lint passed: {len(all_php)} files with 0 errors.")

    available_files = {
        p.relative_to(ROOT).as_posix()
        for p in ROOT.rglob("*")
        if p.is_file() and ".git" not in p.parts and "_dev" not in p.parts
    }
    php_rel = {p.relative_to(ROOT).as_posix() for p in all_php}
    media, deferred = collect_referenced_media(php_rel, available_files)

    smoke(ROOT, pages, available_files)
    print(f"Smoke test passed: {len(pages)} pages (200) + 404.php (404). {len(media)} referenced local media verified.")
    for item in sorted(deferred):
        print(f"  [Deferred/Pending] {item}: {DEFERRED_MISSING_ASSETS[item]}")


if __name__ == "__main__":
    run_checks()
