PHP_ARG_ENABLE([pixman],
  [whether to enable pixman support],
  [AS_HELP_STRING([--enable-pixman], [Enable the pixman bindings])],
  [no])

if test "$PHP_PIXMAN" != "no"; then
  dnl The system's pixman, the one its cairo links. 0.42.2 (Ubuntu 24.04) is the floor; the
  dnl region and region32 empty checks arrived in 0.44. The region64f functions,
  dnl pixman_image_composite64f and pixman_image_set_clip_region64f came in 0.46.0 and are
  dnl registered only when the pixman built against has them.
  PKG_CHECK_MODULES([PIXMAN], [pixman-1 >= 0.42.2])
  PHP_EVAL_INCLINE([$PIXMAN_CFLAGS])
  PHP_EVAL_LIBLINE([$PIXMAN_LIBS], [PIXMAN_SHARED_LIBADD])
  PHP_SUBST([PIXMAN_SHARED_LIBADD])

  PHP_NEW_EXTENSION([pixman],
    [src/pixman.c src/runtime.c src/transform.c src/region16.c src/region32.c src/region64f.c src/image.c src/glyph.c src/trap.c],
    [$ext_shared],,
    [-std=gnu17 -DZEND_ENABLE_STATIC_TSRMLS_CACHE=1])
  PHP_ADD_BUILD_DIR([$ext_builddir/src])
fi
