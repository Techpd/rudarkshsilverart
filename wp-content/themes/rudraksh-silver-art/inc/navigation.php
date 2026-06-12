<?php
/**
 * Navigation walker — Bootstrap 5 dropdown-compatible.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class RSA_Walker_Nav_Menu extends Walker_Nav_Menu {

    public function start_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '<ul class="dropdown-menu">';
    }

    public function end_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '</ul>';
    }

    public function start_el( &$output, $data_object, $depth = 0, $args = null, $id = 0 ) {
        $item     = $data_object;
        $classes  = empty( $item->classes ) ? [] : (array) $item->classes;
        $has_children = in_array( 'menu-item-has-children', $classes, true );

        $li_classes   = [ 'nav-item' ];
        if ( $has_children ) $li_classes[] = 'dropdown';
        if ( in_array( 'current-menu-item', $classes, true ) ) $li_classes[] = 'active';

        $output .= '<li class="' . esc_attr( implode( ' ', $li_classes ) ) . '">';

        $atts = [];
        $atts['href']   = $item->url ?: '#';
        $atts['title']  = $item->attr_title;
        $atts['target'] = $item->target;
        $atts['rel']    = $item->xfn;
        $atts['class']  = $depth === 0 ? 'nav-link' : 'dropdown-item';

        if ( $has_children && $depth === 0 ) {
            $atts['class']          .= ' dropdown-toggle';
            $atts['data-bs-toggle']  = 'dropdown';
            $atts['aria-expanded']   = 'false';
            $atts['role']            = 'button';
        }

        $attr_str = '';
        foreach ( $atts as $attr => $val ) {
            if ( $val ) {
                $attr_str .= ' ' . esc_attr( $attr ) . '="' . esc_attr( $val ) . '"';
            }
        }

        $title   = apply_filters( 'the_title', $item->title, $item->ID );
        $output .= "<a{$attr_str}>{$title}</a>";
    }

    public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
        $output .= '</li>';
    }
}
