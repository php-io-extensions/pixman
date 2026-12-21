# Agent guidance — php-io-extensions/pixman

1. **Read the design spec first:** [`docs/superpowers/specs/2026-11-13-pixman-design.md`](docs/superpowers/specs/2026-11-13-pixman-design.md). Its "Names and translations" lists every translation; there are no others.
2. **Bindings are 1:1 to pixman 0.46.4's API**: every `PIXMAN_API` function in `pixman.h` but `pixman_region_set_static_pointers`. Function, struct, enum and constant names are the C names (classes drop `_t`). No defaults, no composites.
3. **The system pixman is linked, never a copy.** `config.m4` finds `pixman-1 >= 0.42.2` (gamingpc's) through pkg-config. What pixman added in 0.46 is guarded by `PX_PIXMAN_0_46` and is absent below it. A newer pixman: diff its `pixman.h`, bind what it adds under a new guard, update the tests.
4. **The stub is the declaration.** Every `ZEND_FUNCTION` is written out by hand, never made by a macro; shared parsing goes through static helpers.
5. **Pixel memory crosses as strings**, copied in and out. pixman never sees PHP string memory it could keep.
6. **Build.** `./install-macos.sh` into Homebrew `php@8.4` and `php@8.4-zts` (`zhp`). Pest: `php -d memory_limit=128M vendor/bin/pest` on both builds. Gate a commit on the suite's exit code.
7. **Version** is `PHP_PIXMAN_VERSION` in `php_pixman.h`: 0.12.0, venusian/framework's 0.x line. `os-families`: linux, darwin.
