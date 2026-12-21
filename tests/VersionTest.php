<?php

declare(strict_types=1);

it('reports the system pixman, 0.42.2 or newer, as one version in both forms', function (): void {
    [$major, $minor, $micro] = array_map('intval', explode('.', pixman_version_string()));

    expect(pixman_version())->toBe($major * 10000 + $minor * 100 + $micro)
        ->and(pixman_version())->toBeGreaterThanOrEqual(4202);
});

it('registers the region functions supported by the build headers', function (): void {
    $has64f = PIXMAN_VERSION >= 4600;

    expect(function_exists('pixman_region64f_init'))->toBe($has64f)
        ->and(class_exists('pixman_region64f'))->toBe($has64f)
        ->and(class_exists('pixman_box64f'))->toBe($has64f)
        ->and(function_exists('pixman_image_composite64f'))->toBe($has64f)
        ->and(function_exists('pixman_region32_empty'))->toBe(PIXMAN_VERSION >= 4400)
        ->and(function_exists('pixman_region_empty'))->toBe(PIXMAN_VERSION >= 4400);
});

it('prints the extension version and the pixman version', function (): void {
    ob_start();
    phpinfo(INFO_MODULES);
    $info = ob_get_clean();

    expect(phpversion('pixman'))->toBe('0.12.0')
        ->and($info)->toContain('0.12.0')
        ->and($info)->toContain(pixman_version_string());
});
