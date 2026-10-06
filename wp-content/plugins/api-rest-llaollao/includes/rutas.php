<?php
/**
 * Rutas de la API: /rest/productos-rest/ y /rest/franquicias-rest/, y las
 * mismas rutas con prefijo de idioma de Polylang (/es/, /en/, /pt/…). Cada
 * ruta devuelve solo el contenido de su idioma; sin prefijo se usa el idioma
 * por defecto. La app pide, por ejemplo,
 * https://www.llaollaoweb.com/es/rest/franquicias-rest/.
 *
 * No usan el prefijo /wp-json/ de la REST API de WordPress: son URLs propias
 * resueltas con una regla de reescritura y un query var, que en
 * template_redirect se responden a mano con el JSON y un exit. Así se
 * mantiene la URL exacta que ya conoce la app que consume esta API.
 *
 * En producción hay que excluir las rutas con /es/ de la regla de
 * Redirection que quita ese prefijo (^/es/(.*) → .../$1); si no, esa
 * redirección se las come antes de que lleguen aquí.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'llao_rest_registrar_reglas' );

function llao_rest_registrar_reglas() {

	$defecto = function_exists( 'pll_default_language' ) ? pll_default_language() : 'es';
	$idiomas = function_exists( 'pll_languages_list' ) ? pll_languages_list() : array( $defecto );
	$rutas   = array(
		'rest/productos-rest' => 'productos',
		'rest/franquicias-rest' => 'locales',
	);

	foreach ( $rutas as $ruta => $tipo ) {
		// Sin prefijo: idioma por defecto.
		add_rewrite_rule( '^' . $ruta . '/?$', 'index.php?llao_rest=' . $tipo . '&llao_rest_lang=' . $defecto, 'top' );

		// Con prefijo de idioma: /es/, /en/, /pt/…
		foreach ( $idiomas as $slug ) {
			add_rewrite_rule( '^' . $slug . '/' . $ruta . '/?$', 'index.php?llao_rest=' . $tipo . '&llao_rest_lang=' . $slug, 'top' );
		}
	}
}

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'llao_rest';
	$vars[] = 'llao_rest_lang';
	return $vars;
} );

add_action( 'template_redirect', 'llao_rest_responder' );

function llao_rest_responder() {

	$ruta = get_query_var( 'llao_rest' );
	if ( '' === $ruta ) {
		return;
	}

	$idioma = (string) get_query_var( 'llao_rest_lang' );

	if ( 'productos' === $ruta ) {
		$datos = llao_rest_productos( $idioma );
	} elseif ( 'locales' === $ruta ) {
		$datos = llao_rest_locales( $idioma );
	} else {
		return;
	}

	status_header( 200 );
	header( 'Content-Type: application/json; charset=utf-8' );
	header( 'Access-Control-Allow-Origin: *' );
	echo wp_json_encode( $datos );
	exit;
}
