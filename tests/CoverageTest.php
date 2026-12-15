<?php

declare(strict_types=1);

it('binds every PIXMAN_API function in the system pixman.h but the one the spec excludes', function (): void {
    $includedir = trim((string) shell_exec('pkg-config --variable=includedir pixman-1'));
    $header = file_get_contents($includedir.'/pixman-1/pixman.h');
    preg_match_all('/PIXMAN_API\s+[^;(]*?\b(pixman_\w+)\s*\(/s', $header, $m);
    $declared = array_unique($m[1]);
    $excluded = ['pixman_region_set_static_pointers'];

    expect($declared)->not->toBe([])
        ->and(array_values(array_diff($declared, $excluded, get_extension_funcs('pixman'))))->toBe([])
        ->and(array_values(array_diff(get_extension_funcs('pixman'), $declared)))->toBe([]);
});
