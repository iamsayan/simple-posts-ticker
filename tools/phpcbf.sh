#!/usr/bin/env bash
# Run phpcbf (composer fix). It exits with 1 when it fixed everything it
# found; report that as success.
cd "$(dirname "$0")/.." || exit 1

tools/vendor/bin/phpcbf "$@"
status=$?
[ "$status" -eq 1 ] && exit 0
exit "$status"
