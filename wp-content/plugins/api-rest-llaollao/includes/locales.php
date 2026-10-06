<?php
/**
 * JSON de /rest/franquicias-rest/: un objeto por cada local publicado (CPT
 * "local"), con el formato de la API antigua.
 *
 * Mapeo con los campos actuales (ver llaollao-core/includes/meta-fields.php
 * e includes/locales-import.php):
 * - id_pos: llao_local_id_pos, el identificador que da llaollao para este
 *   JSON. No tiene relación con llao_local_codigo (el "Código de tienda" de
 *   Google que usa el importador del CSV como clave); se rellena a mano.
 * - pais: nombre del término de la taxonomía "pais".
 * - Mapa: se repite el valor de latitud, igual que en la API antigua.
 * - club_llaollao: "Si"/"No" a partir del booleano llao_local_club.
 *
 * telefono, proxima_apertura y delivery no se guardan hoy como campos
 * propios, así que salen con el valor por defecto del formato antiguo hasta
 * que se decida capturarlos.
 */

defined( 'ABSPATH' ) || exit;

function llao_rest_locales( $idioma = '' ) {

	$posts = get_posts( array(
		'post_type'   => 'local',
		'post_status' => 'publish',
		'numberposts' => -1,
		'lang'        => $idioma,
	) );

	$items = array();

	foreach ( $posts as $post ) {

		$terminos = get_the_terms( $post->ID, 'pais' );
		$pais     = ( $terminos && ! is_wp_error( $terminos ) ) ? $terminos[0]->name : '';

		$lat  = get_post_meta( $post->ID, 'llao_local_lat', true );
		$lng  = get_post_meta( $post->ID, 'llao_local_lng', true );
		$club = get_post_meta( $post->ID, 'llao_local_club', true );

		$imagen = get_the_post_thumbnail_url( $post, 'full' );

		$items[] = array(
			'nombre'           => get_the_title( $post ),
			'telefono'         => '',
			'cp'               => (string) get_post_meta( $post->ID, 'llao_local_cp', true ),
			'pais'             => $pais,
			'provincia'        => (string) get_post_meta( $post->ID, 'llao_local_provincia', true ),
			'latitud'          => '' !== $lat ? (string) $lat : '',
			'longitud'         => '' !== $lng ? (string) $lng : '',
			'imagen'           => $imagen ? $imagen : '',
			'proxima_apertura' => false,
			'id_pos'           => (string) get_post_meta( $post->ID, 'llao_local_id_pos', true ),
			'direccion'        => (string) get_post_meta( $post->ID, 'llao_local_direccion', true ),
			'club_llaollao'    => $club ? 'Si' : 'No',
			'Mapa'             => '' !== $lat ? (string) $lat : '',
			'nid'              => (string) $post->ID,
			'delivery'         => array(),
		);
	}

	return $items;
}
