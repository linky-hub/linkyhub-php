#!/usr/bin/env bash
# Regenerates the low-level client from openapi.json. Hand-written code is never touched.
# Usage: scripts/regenerate.sh [--offline]   (--offline reuses the committed openapi.json)
set -euo pipefail
cd "$(dirname "$0")/.."
GEN_VERSION=v7.17.0
if [ "${1:-}" != "--offline" ]; then
  curl -fsSL https://raw.githubusercontent.com/linky-hub/linkyhub-openapi/main/openapi.json -o openapi.json.new \
    || curl -fsSL https://linkyhub.net/api/v3/openapi.json -o openapi.json.new
  mv openapi.json.new openapi.json
fi
tmp=$(mktemp -d); trap 'rm -rf "$tmp"' EXIT; mkdir "$tmp/out"
# Spec in and code out over stdin/stdout, so no volume mount is needed (works with colima/remote docker).
tar c openapi.json | docker run --rm -i --entrypoint sh openapitools/openapi-generator-cli:$GEN_VERSION -c \
  'mkdir /w && tar x -C /w && java -jar /opt/openapi-generator/modules/openapi-generator-cli/target/openapi-generator-cli.jar generate -i /w/openapi.json -g php -o /w/out --skip-validate-spec --additional-properties=invokerPackage=LinkyHub\\Api,packageName=linkyhub-php,srcBasePath=lib >&2 && tar c -C /w/out .' | tar x -C "$tmp/out"
rm -rf lib && mkdir -p docs
cp -R "$tmp/out/lib" lib && rm -rf docs/api && cp -R "$tmp/out/docs" docs/api
