<?php
/**
 * Registro de bloques propios del core.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'llao_register_blocks' );
add_action( 'init', 'llao_register_block_strings' );

function llao_register_blocks() {
	register_block_type( LLAO_CORE_DIR . 'blocks/breadcrumbs' );
	register_block_type( LLAO_CORE_DIR . 'blocks/carta' );
	register_block_type( LLAO_CORE_DIR . 'blocks/vista-producto' );
	register_block_type( LLAO_CORE_DIR . 'blocks/vista-producto-simple' );
	register_block_type( LLAO_CORE_DIR . 'blocks/image-slider' );
	register_block_type( LLAO_CORE_DIR . 'blocks/image-slider-item' );
	register_block_type( LLAO_CORE_DIR . 'blocks/faqs' );
	register_block_type( LLAO_CORE_DIR . 'blocks/grid-links' );
	register_block_type( LLAO_CORE_DIR . 'blocks/landing' );
	register_block_type( LLAO_CORE_DIR . 'blocks/locales' );
}

/**
 * Etiquetas fijas de bloques que no viven como contenido editable, así que
 * Polylang no las ve (ni las manda a DeepL) por el flujo normal de bloques:
 * se registran como cadena para traducir a mano en Ajustes > Idiomas >
 * Traducción de cadenas.
 *
 * "Alérgenos" es el default del atributo alergenosLabel en vista-producto y
 * vista-producto-simple. Como casi nadie lo cambia, Gutenberg no llega a
 * guardar el atributo en el bloque (coincide con el default y lo omite al
 * serializar), así que no hay nada en el post que DeepL pueda traducir aunque
 * esté declarado en wpml-config.xml. Si alguien sí lo personaliza, ese valor
 * propio queda guardado en el bloque y sigue el camino normal de traducción.
 */
function llao_register_block_strings() {
	if ( function_exists( 'pll_register_string' ) ) {
		pll_register_string( 'vista-producto-alergenos-label', 'Alérgenos', 'llaollao-core' );
	}
}
