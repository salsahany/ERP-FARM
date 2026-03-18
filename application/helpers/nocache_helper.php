<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * No Cache Helper
 * Mencegah browser caching halaman
 */

if (!function_exists('set_no_cache_headers')) {
    /**
     * Set HTTP headers untuk mencegah caching
     */
    function set_no_cache_headers() {
        $CI =& get_instance();
        
        // Set headers untuk mencegah caching
        $CI->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $CI->output->set_header('Pragma: no-cache');
        $CI->output->set_header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
        $CI->output->set_header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
    }
}

if (!function_exists('redirect_with_refresh')) {
    /**
     * Redirect dengan memaksa refresh
     * 
     * @param string $uri URI tujuan redirect
     * @param string $method Method redirect (location/refresh)
     * @param int $code HTTP status code
     */
    function redirect_with_refresh($uri = '', $method = 'refresh', $code = NULL) {
        $CI =& get_instance();
        
        // Set no-cache headers sebelum redirect
        set_no_cache_headers();
        
        // Redirect dengan method refresh untuk memaksa reload
        redirect($uri, $method, $code);
    }
}
