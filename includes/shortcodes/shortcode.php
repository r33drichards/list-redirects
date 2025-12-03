<?php

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WP_Plugin_Template_Redirects_Shortcode' ) ) :

	class WP_Plugin_Template_Redirects_Shortcode {

		public static function process_shortcode( $atts, $content = '' ) {
			global $wpdb;

			$table_name = $wpdb->prefix . 'redirects';

			// Query all redirects from the table
			$redirects = $wpdb->get_results( "SELECT * FROM {$table_name} ORDER BY id ASC" );

			if ( empty( $redirects ) ) {
				return '<p>No redirects found.</p>';
			}

			$markup = '<div class="redirects-list">';
			$markup .= '<ul style="list-style: none; padding: 0;">';

			foreach ( $redirects as $redirect ) {
				$short_url = home_url( '/' . esc_attr( $redirect->url_from ) );
				$markup .= '<li style="margin-bottom: 10px;">';
				$markup .= '<a href="' . esc_url( $short_url ) . '" target="_blank">';
				$markup .= esc_html( $redirect->url_from );
				$markup .= '</a>';
				$markup .= ' &rarr; ';
				$markup .= '<span style="color: #666; font-size: 0.9em;">' . esc_html( $redirect->url_to ) . '</span>';
				$markup .= '</li>';
			}

			$markup .= '</ul>';
			$markup .= '</div>';

			return $markup;
		}

	}

	add_shortcode( 'list_redirects', array( 'WP_Plugin_Template_Redirects_Shortcode', 'process_shortcode' ) );
endif;
