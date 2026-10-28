<?php
/**
 * Ayuda contextual de la página de ajustes: la pestaña «Ayuda» nativa de WordPress, con un panel
 * por cada bloque de la pantalla y una entrada por cada ajuste. La versión completa vive en la web
 * y se enlaza desde el lateral.
 *
 * @package WC_APG_City
 */

defined( 'ABSPATH' ) || exit;

/**
 * Añade los paneles de ayuda a la pantalla de ajustes.
 */
class APG_City_Help {

	/**
	 * Dirección de la documentación completa, en español.
	 */
	const DOCS_URL = 'https://artprojectgroup.es/documentacion/wc-apg-poblacion';

	/**
	 * Dirección de la documentación completa, en inglés.
	 */
	const DOCS_URL_EN = 'https://artprojectgroup.com/documentation/wc-apg-poblacion';

	/**
	 * Sustituye la ayuda de la pantalla de ajustes por los paneles del plugin.
	 *
	 * La pantalla no tiene pestañas: es una página única con varios bloques, así que se añaden
	 * todos los paneles de una vez, uno por bloque y en el orden en que aparecen. Se engancha en
	 * load-{hook de la página de ajustes}.
	 *
	 * @return void
	 */
	public static function add_tabs() {
		$screen = get_current_screen();
		if ( ! $screen ) {
			return;
		}

		// La pantalla cuelga del menú de WooCommerce y WooCommerce ya ha añadido sus propios
		// paneles y su lateral (en current_screen, antes que este load-): sólo queda la ayuda de
		// este plugin.
		$screen->remove_help_tabs();

		foreach ( self::get_panels() as $id => $panel ) {
			$screen->add_help_tab(
				array(
					'id'      => 'apg_city_help_' . $id,
					'title'   => $panel['title'],
					'content' => self::render( $panel['items'] ),
				)
			);
		}

		$screen->set_help_sidebar(
			'<p><strong>' . esc_html__( 'More help', 'wc-apg-city' ) . '</strong></p>' .
			'<p><a href="' . esc_url( self::documentacion() ) . '" target="_blank">' . esc_html__( 'Full documentation', 'wc-apg-city' ) . '</a></p>'
		);
	}

	/**
	 * Dirección de la documentación en el idioma de quien lee la pantalla.
	 *
	 * @return string
	 */
	private static function documentacion() {
		return ( 0 === strpos( get_user_locale(), 'es' ) ) ? self::DOCS_URL : self::DOCS_URL_EN;
	}

	/**
	 * Pinta un panel: un párrafo de entrada y una lista de término => explicación.
	 *
	 * @param array $items Primer elemento: texto de entrada (cadena). Después, término => explicación.
	 * @return string
	 */
	private static function render( array $items ) {
		$html = '';
		$list = '';

		foreach ( $items as $term => $text ) {
			if ( is_int( $term ) ) {
				$html .= '<p>' . esc_html( $text ) . '</p>';
			} else {
				$list .= '<li><strong>' . esc_html( $term ) . '</strong>: ' . esc_html( $text ) . '</li>';
			}
		}

		return $html . ( '' !== $list ? '<ul>' . $list . '</ul>' : '' );
	}

	/**
	 * Paneles de la pantalla de ajustes, en el orden de sus bloques.
	 *
	 * @return array ID del panel => array( title, items ).
	 */
	private static function get_panels() {
		return array(
			'service' => array(
				'title' => __( 'The lookup service', 'wc-apg-city' ),
				'items' => array(
					__( 'When the customer types their postcode, the plugin asks a public service which towns it belongs to and turns the city field into a list to pick from. It works on the classic checkout and on the checkout block, and it needs an account with one of the two services: both are free to start with and both ask you to register.', 'wc-apg-city' ),
					__( 'Select a public API', 'wc-apg-city' )   => __( 'which service answers: GeoNames or Google Maps. Each one asks for its own credential, and the screen only shows the one belonging to your choice.', 'wc-apg-city' ),
					__( 'GeoNames username', 'wc-apg-city' )     => __( 'the user you registered at geonames.org. Remember to enable the free web services in your GeoNames account, because the account alone does not answer queries.', 'wc-apg-city' ),
					__( 'Google Maps API Key', 'wc-apg-city' )   => __( 'your key from the Google Cloud console, with the Geocoding API switched on. Google bills by the number of lookups, so it is worth restricting the key to your own domain.', 'wc-apg-city' ),
					__( 'Fewer lookups', 'wc-apg-city' )         => __( 'the plugin keeps its own copy of the GeoNames postcodes and refreshes it once a month, so the usual postcodes are answered from your own database without going out to the internet, and the service is only asked for what is missing.', 'wc-apg-city' ),
				),
			),

			'field'   => array(
				'title' => __( 'The field', 'wc-apg-city' ),
				'items' => array(
					__( 'What the customer reads in the city field while it is being filled in for them.', 'wc-apg-city' ),
					__( 'Default option', 'wc-apg-city' )   => __( 'the first line of the list, the one shown before choosing, such as Select your town.', 'wc-apg-city' ),
					__( 'Option to switch', 'wc-apg-city' ) => __( 'the last line of the list, the one that turns it back into a normal box so the customer can type. It is the way out for a town the service does not know, and leaving it is asking for abandoned orders.', 'wc-apg-city' ),
				),
			),

			'locking' => array(
				'title' => __( 'Locking', 'wc-apg-city' ),
				'items' => array(
					__( 'Whether the customer can correct what the lookup wrote. Locking is for shops that invoice or ship by exact address and cannot afford a town typed by hand.', 'wc-apg-city' ),
					__( 'Block fields', 'wc-apg-city' )             => __( 'leaves the city and the state as read-only once the postcode has filled them, so they can only be changed by changing the postcode.', 'wc-apg-city' ),
					__( 'Locked fields background', 'wc-apg-city' ) => __( 'the colour those two fields take while they are locked, so it is clear they are not broken but filled in. Pick it from the palette or write the HEX value, such as #eeeeee.', 'wc-apg-city' ),
				),
			),
		);
	}
}
