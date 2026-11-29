#!/bin/sh
set -eu

if [ -e demo/couch/cms.php ]; then
    echo "CouchCMS already exists in demo/couch; no files were changed." >&2
    exit 1
fi

tmp_dir=$(mktemp -d)
trap 'rm -rf "$tmp_dir"' EXIT
git clone https://github.com/CouchCMS/CouchCMS.git "$tmp_dir/CouchCMS"
mkdir -p demo/couch/uploads/image
cp -Rn "$tmp_dir/CouchCMS/couch/." demo/couch/
cp -n api.php demo/api.php
# Includes the settings logo and favicon as well as post images.
cp -Rn demo/sample-data/images/. demo/couch/uploads/image/

echo "Configure demo/couch/config.php and complete the CouchCMS installer."
echo "Sample JSON records must be imported separately."
