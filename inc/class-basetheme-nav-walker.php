<?php
/**
 * Outputs wp_nav_menu() as Bootstrap 5 navbar markup (with one level of dropdowns).
 *
 * @package basetheme
 */

defined( 'ABSPATH' ) || exit;

class Basetheme_Nav_Walker extends Walker_Nav_Menu {

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<ul class="dropdown-menu">';
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item         = $data_object;
		$has_children = in_array( 'menu-item-has-children', (array) $item->classes, true );
		$is_current   = in_array( 'current-menu-item', (array) $item->classes, true );

		$li_classes = $depth === 0 ? 'nav-item' : '';
		if ( $has_children && $depth === 0 ) {
			$li_classes .= ' dropdown';
		}

		$link_class = $depth === 0 ? 'nav-link' : 'dropdown-item';
		if ( $is_current ) {
			$link_class .= ' active';
		}

		$attrs = [
			'href'         => $item->url ?: '#',
			'class'        => $link_class,
			'target'       => $item->target ?: null,
			'rel'          => $item->xfn ?: null,
			'aria-current' => $is_current ? 'page' : null,
		];

		if ( $has_children && $depth === 0 ) {
			$attrs['class']         .= ' dropdown-toggle';
			$attrs['role']           = 'button';
			$attrs['data-bs-toggle'] = 'dropdown';
			$attrs['aria-expanded']  = 'false';
		}

		$attr_html = '';
		foreach ( array_filter( $attrs, fn( $v ) => $v !== null ) as $name => $value ) {
			$value      = $name === 'href' ? esc_url( $value ) : esc_attr( $value );
			$attr_html .= " {$name}=\"{$value}\"";
		}

		$output .= '<li class="' . esc_attr( trim( $li_classes ) ) . '"><a' . $attr_html . '>' . esc_html( $item->title ) . '</a>';
	}

	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}
