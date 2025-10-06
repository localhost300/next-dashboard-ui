#!/usr/bin/env bash

set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
OUTPUT_NAME="greenlife-hospital-xampp.zip"
OUTPUT_PATH="${ROOT_DIR}/${OUTPUT_NAME}"

cd "${ROOT_DIR}"

echo "Creating ${OUTPUT_NAME}..."
rm -f "${OUTPUT_PATH}"

zip -r "${OUTPUT_PATH}" \
  admin \
  assets \
  config \
  lib \
  public \
  uploads/.gitkeep \
  index.php \
  login.php \
  logout.php \
  contact_submit.php \
  database.sql \
  README.md \
  -x "node_modules/*" \
     "uploads/*" \
     "uploads/.gitkeep" \
     ".git/*" \
     "*.log" \
     "vendor/*" \
     "dist/*"

echo "Package created at ${OUTPUT_PATH}"
