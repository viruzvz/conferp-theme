<?php
/** Mapa HTML institucional. @package Conferp_Theme */
defined( 'ABSPATH' ) || exit;

function conferp_sitemap_shortcode() {
    $locations = get_nav_menu_locations();
    $seen = array();
    $groups = array();
    $current = get_queried_object_id();
    foreach ( array( 'primary' => 'Navegação principal', 'footer' => 'Links complementares' ) as $location => $label ) {
        if ( empty( $locations[ $location ] ) ) { continue; }
        $items = wp_get_nav_menu_items( $locations[ $location ] );
        if ( ! $items || is_wp_error( $items ) ) { continue; }
        $children = array();
        foreach ( $items as $item ) {
            if ( ! empty( $item->_invalid ) ) { continue; }
            if ( 'post_type' === $item->type && ( 'publish' !== get_post_status( $item->object_id ) || post_password_required( $item->object_id ) ) ) { continue; }
            $children[ (int) $item->menu_item_parent ][] = $item;
        }
        $render = function ( $item, $path = array() ) use ( &$render, &$seen, $children, $current ) {
            $id = (int) $item->ID;
            if ( isset( $path[ $id ] ) ) { return ''; }
            $path[ $id ] = true;
            $url = esc_url( $item->url );
            $key = untrailingslashit( $url );
            $link = '';
            if ( $url && '#' !== $url && ! isset( $seen[ $key ] ) && ! ( 'post_type' === $item->type && (int) $item->object_id === $current ) ) {
                $seen[ $key ] = true;
                $link = '<a href="' . $url . '">' . esc_html( $item->title ) . '</a>';
            }
            $nested = '';
            foreach ( $children[ $id ] ?? array() as $child ) { $nested .= $render( $child, $path ); }
            if ( ! $link && ! $nested ) { return ''; }
            return '<li>' . ( $link ?: '<span>' . esc_html( $item->title ) . '</span>' ) . ( $nested ? '<ul>' . $nested . '</ul>' : '' ) . '</li>';
        };
        $standalone = '';
        foreach ( $children[0] ?? array() as $root ) {
            $id = (int) $root->ID;
            if ( empty( $children[ $id ] ) ) { $standalone .= $render( $root ); continue; }
            $content = $render( $root );
            if ( $content ) { $groups[] = array( $root->title, $content ); }
        }
        if ( $standalone ) { $groups[] = array( $label, $standalone ); }
    }
    if ( ! $groups ) { return '<p>' . esc_html__( 'Nenhum link disponível no momento.', 'conferp' ) . '</p>'; }
    $html = '<nav class="conferp-sitemap" aria-label="' . esc_attr__( 'Mapa do site', 'conferp' ) . '"><div class="conferp-sitemap__grid">';
    foreach ( $groups as $group ) {
        $html .= '<section class="conferp-sitemap__card"><h2 class="conferp-sitemap__heading">' . esc_html( $group[0] ) . '</h2><ul class="conferp-sitemap__list">' . $group[1] . '</ul></section>';
    }
    return $html . '</div></nav>';
}
add_shortcode( 'conferp_sitemap', 'conferp_sitemap_shortcode' );
