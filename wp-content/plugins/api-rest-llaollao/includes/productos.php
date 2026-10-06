<?php
/**
 * JSON de /rest/productos-rest/: un objeto por cada producto publicado (CPT
 * "producto"), con el formato de la API antigua.
 *
 * Mapeo con los campos actuales (ver llaollao-core/includes/meta-fields.php):
 * - categoria/tid: nombre e id del término de la taxonomía "tipo" con menor
 *   "Orden API" (term meta llao_orden_api); los que no lo tienen van después.
 * - imagen: imagen destacada.
 * - imagen_secondary: URLs de los adjuntos en llao_recursos.
 * - orden: menu_order (el CPT tiene soporte de "page-attributes").
 *
 * 'lang' => $idioma limita los productos al idioma de la ruta (/en/, /pt/…);
 * sin prefijo se usa el idioma por defecto de Polylang.
 */

defined( 'ABSPATH' ) || exit;

function llao_rest_productos( $idioma = '' ) {

	$posts = get_posts( array(
		'post_type'      => 'producto',
		'post_status'    => 'publish',
		'numberposts'    => -1,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'lang'           => $idioma,
	) );

	$items = array();

	foreach ( $posts as $post ) {

		$terminos = get_the_terms( $post->ID, 'tipo' );
		$termino  = null;
		if ( $terminos && ! is_wp_error( $terminos ) ) {
			$mejor = PHP_INT_MAX;
			foreach ( $terminos as $t ) {
				$orden = (int) get_term_meta( $t->term_id, 'llao_orden_api', true );
				$orden = $orden > 0 ? $orden : PHP_INT_MAX - 1;
				if ( null === $termino || $orden < $mejor ) {
					$termino = $t;
					$mejor   = $orden;
				}
			}
		}

		$recursos          = get_post_meta( $post->ID, 'llao_recursos', true );
		$recursos          = is_array( $recursos ) ? $recursos : array();
		$imagen_secondary  = array();
		foreach ( $recursos as $adjunto_id ) {
			$url = wp_get_attachment_url( $adjunto_id );
			if ( $url ) {
				$imagen_secondary[] = $url;
			}
		}

		$imagen = get_the_post_thumbnail_url( $post, 'full' );

		$items[] = array(
			'categoria'        => $termino ? $termino->name : '',
			'nid'              => (string) $post->ID,
			'nombre'           => get_the_title( $post ),
			'descripcion'      => (string) get_post_meta( $post->ID, 'llao_descripcion', true ),
			'imagen'           => $imagen ? $imagen : '',
			'orden'            => $post->menu_order ? (string) $post->menu_order : '',
			'imagen_secondary' => $imagen_secondary,
			'tid'              => $termino ? (string) $termino->term_id : '',
		);
	}

	return $items;
}
