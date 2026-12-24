#!/bin/sh -
set -x

dir="$(cd "$(dirname "$0")" || exit 1; pwd)"
php_executable="${php_executable:-php}"

if [ "${SANITIZER:-none}" = "asan" ]; then
    # run-tests.php spawns parallel workers as plain `php` (without -n), which would load the
    # ASAN-built eio.so from conf.d without the ASAN runtime preloaded. Workers do not need it
    # (tests run via test-php.sh), so keep conf.d out of their reach.
    export PHP_INI_SCAN_DIR=/nonexistent
fi

TEST_PHP_EXECUTABLE="${dir}/test-php.sh" "${php_executable}" -n "${dir}/run-tests.php" "$@"
