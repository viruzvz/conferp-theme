<?php
/** VLibras — integração sob demanda, compartilhada pelos portais. */
defined( 'ABSPATH' ) || exit;
function conferp_enqueue_vlibras() {
    $path = get_template_directory() . '/assets/js/vlibras.js';
    wp_enqueue_script( 'conferp-vlibras', get_template_directory_uri() . '/assets/js/vlibras.js', array(), filemtime( $path ), true );
}
add_action( 'wp_enqueue_scripts', 'conferp_enqueue_vlibras' );
