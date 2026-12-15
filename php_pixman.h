#ifndef PHP_PIXMAN_H
#define PHP_PIXMAN_H

extern zend_module_entry pixman_module_entry;
#define phpext_pixman_ptr &pixman_module_entry

#define PHP_PIXMAN_VERSION "0.11.0"


#if defined(ZTS) && defined(COMPILE_DL_PIXMAN)
ZEND_TSRMLS_CACHE_EXTERN()
#endif

#endif
