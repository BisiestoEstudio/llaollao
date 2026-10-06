<?php
/**
 * Plugin Name: API Rest llaollao
 * Plugin URI:  https://bisiesto.es
 * Description: Expone /rest/productos-rest/ y /rest/franquicias-rest/ con el JSON de productos y locales, en el formato de la API antigua.
 * Version:     1.0.0
 * Author:      Bisiesto Estudio
 * Author URI:  https://bisiesto.es
 * Text Domain: api-rest-llaollao
 */

defined( 'ABSPATH' ) || exit;

define( 'LLAO_REST_DIR', plugin_dir_path( __FILE__ ) );

require_once LLAO_REST_DIR . 'includes/rutas.php';
require_once LLAO_REST_DIR . 'includes/productos.php';
require_once LLAO_REST_DIR . 'includes/locales.php';

/**
 * Al activar: registra las reglas de reescritura y las regenera, para que las
 * rutas funcionen sin tener que reguardar los enlaces permanentes a mano.
 */
register_activation_hook( __FILE__, function () {
	llao_rest_registrar_reglas();
	flush_rewrite_rules();
} );

/**
 * Al desactivar: limpia las reglas de reescritura de este plugin.
 */
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
