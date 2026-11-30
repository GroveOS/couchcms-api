#!/usr/bin/env bash
set -euo pipefail

# Load only the trusted, local development configuration.
ROOT=$(cd "$(dirname "$0")/.." && pwd)
if [ -f "$ROOT/.env" ]; then
    set -a
    # shellcheck source=/dev/null
    source "$ROOT/.env"
    set +a
fi

if [ "$#" -lt 1 ] || [ "$#" -gt 2 ]; then
    printf 'Usage: %s LOCAL_IMAGE [REMOTE_PATH]\n' "$0" >&2
    exit 2
fi

python3 - "$@" <<'PY'
import datetime
import hashlib
import hmac
import mimetypes
import os
from pathlib import Path
import re
import sys
import urllib.error
import urllib.parse
import urllib.request

def fail(message):
    print(message, file=sys.stderr)
    sys.exit(1)

key = os.environ.get("DO_SPACES_KEY", "")
secret = os.environ.get("DO_SPACES_SECRET", "")
base = os.environ.get("DO_SPACES_URL", "")
if not key or not secret or not base:
    fail("Set DO_SPACES_KEY, DO_SPACES_SECRET, and DO_SPACES_URL in the trusted .env.")
parsed = urllib.parse.urlsplit(base)
host = parsed.hostname or ""
parts = host.split(".")
if (parsed.scheme != "https" or parsed.username or parsed.password or parsed.port
        or parsed.query or parsed.fragment or len(parts) < 4
        or parts[-2:] != ["digitaloceanspaces", "com"]
        or parts[-3] == "cdn" or not re.fullmatch(r"[a-z0-9-]+", parts[-3])):
    fail("DO_SPACES_URL must be a virtual-hosted HTTPS Spaces origin URL, not a CDN URL.")
region = parts[-3]
local = Path(sys.argv[1])
if not local.is_file():
    fail("The local image file does not exist.")
content_type = mimetypes.guess_type(local.name)[0]
if not content_type or not content_type.startswith("image/"):
    fail("The local file must have a recognized image filename extension.")
try:
    with local.open("rb") as image:
        data = image.read(20 * 1024 * 1024 + 1)
except OSError:
    fail("Unable to read the local image.")
if not data or len(data) > 20 * 1024 * 1024:
    fail("The image must be nonempty and at most 20 MiB.")
remote = sys.argv[2] if len(sys.argv) > 2 else local.name
if remote.endswith("/"):
    remote += local.name
segments = remote.split("/")
if (not remote or remote.startswith("/") or "\\" in remote
        or any(not part or part in (".", "..") for part in segments)
        or any(ord(c) < 32 or ord(c) == 127 for c in remote)):
    fail("REMOTE_PATH must be a relative object path without empty, dot, or parent segments.")
prefix = parsed.path.strip("/")
object_path = "/".join(filter(None, [prefix, remote]))
uri = "/" + urllib.parse.quote(object_path, safe="/-_.~")
url = "https://" + host + uri

class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        return None

opener = urllib.request.build_opener(NoRedirect)
def sign(method, payload, extra):
    now = datetime.datetime.now(datetime.timezone.utc)
    stamp = now.strftime("%Y%m%dT%H%M%SZ")
    day = now.strftime("%Y%m%d")
    digest = hashlib.sha256(payload).hexdigest()
    headers = {"host": host, "x-amz-content-sha256": digest, "x-amz-date": stamp}
    headers.update(extra)
    signed = ";".join(sorted(headers))
    canonical_headers = "".join(k + ":" + headers[k].strip() + "\n" for k in sorted(headers))
    canonical = "\n".join([method, uri, "", canonical_headers, signed, digest])
    scope = day + "/" + region + "/s3/aws4_request"
    string_to_sign = "\n".join(["AWS4-HMAC-SHA256", stamp, scope, hashlib.sha256(canonical.encode()).hexdigest()])
    def mac(k, value):
        return hmac.new(k, value.encode(), hashlib.sha256).digest()
    signing = mac(mac(mac(mac(("AWS4" + secret).encode(), day), region), "s3"), "aws4_request")
    signature = hmac.new(signing, string_to_sign.encode(), hashlib.sha256).hexdigest()
    headers["authorization"] = "AWS4-HMAC-SHA256 Credential=" + key + "/" + scope + ", SignedHeaders=" + signed + ", Signature=" + signature
    return headers

# Check the exact object using authenticated HEAD. Concurrent writers can still race.
request = urllib.request.Request(url, method="HEAD", headers=sign("HEAD", b"", {}))
try:
    with opener.open(request, timeout=30):
        fail("The destination object already exists; refusing to overwrite it.")
except urllib.error.HTTPError as error:
    if error.code != 404:
        fail("Unable to check the destination object (HTTP %d)." % error.code)
except urllib.error.URLError:
    fail("Unable to reach the Spaces endpoint.")

headers = sign("PUT", data, {"content-type": content_type, "if-none-match": "*", "x-amz-acl": "public-read"})
request = urllib.request.Request(url, data=data, method="PUT", headers=headers)
try:
    with opener.open(request, timeout=60) as response:
        if response.status not in (200, 201):
            fail("Upload returned an unexpected HTTP status.")
except urllib.error.HTTPError as error:
    fail("Upload failed (HTTP %d)." % error.code)
except urllib.error.URLError:
    fail("Unable to reach the Spaces endpoint.")
print(url)
PY
