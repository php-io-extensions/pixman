# Log

* **2026-12-13**: the vendored copy is gone; `config.m4` links the system pixman, `pixman-1 >= 0.42.2` (gamingpc's) through pkg-config. The 0.46 functions and the two 0.46 formats sit under `PX_PIXMAN_0_46`. The symbol-export limit and `PHP_PIXMAN_UPSTREAM_COMMIT` went with the copy. Pest: 48 passed on the Mac (0.46.4), 46 passed and 2 skipped on gamingpc (0.42.2).

## 2026-11-13

* **Built**: pixman 0.46.4 vendored (SSE2 / A64 NEON), 178 functions + `pixman_image_get_data_address`. Suite green on Homebrew PHP 8.4.27 NTS and ZTS.
* **Found by tests**: system libpixman interposing (exports now `get_module` only); `pixman_rasterize_edges` unbounded loop off the sample grid; edge stepping division by zero.

* **2026-11-14**: pointer returns default to the address. `pixman_image_get_data($image, bool $copy = false)` returns the address, or a string copy with `copy: true`; `pixman_image_get_data_address()` removed. `pixman_image_create_bits(_no_clear)` take `string|int|null`: an int is a trusted address pixman draws in, never freed by the binding.

* **2026-11-19**: the trap, trapezoid and triangle arrays of `pixman_add_traps`, `pixman_add_trapezoids`, `pixman_add_triangles`, `pixman_composite_trapezoids` and `pixman_composite_triangles` take `array|string`: a string of the C structs is read in place, so geometry made in C (ext-comrec's lowering) reaches pixman without a PHP object a piece. Building those objects was 7.8 ms of a 1280x840 particle frame whose pixman call was 1.8 ms. One test in `tests/TrapTest.php`, worked by hand for each of the five against the object form; it fails when the string is read one int32 off. 46 passed on Homebrew PHP 8.4.27 NTS and ZTS.
