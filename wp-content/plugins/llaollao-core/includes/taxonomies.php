<?php
/**
 * Registro de taxonomías del proyecto.
 *
 * Las taxonomías se gestionan desde el admin, pero no se exponen en el front:
 * sin archivo (archive) ni consultas públicas.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'llao_register_taxonomies' );

function llao_register_taxonomies() {

	// Tipo (de producto).
	register_taxonomy( 'tipo', 'producto', array(
		'labels'             => array(
			'name'          => __( 'Tipos', 'llaollao-core' ),
			'singular_name' => __( 'Tipo', 'llaollao-core' ),
			'menu_name'     => __( 'Tipo', 'llaollao-core' ),
			'all_items'     => __( 'Todos los tipos', 'llaollao-core' ),
			'edit_item'     => __( 'Editar tipo', 'llaollao-core' ),
			'update_item'   => __( 'Actualizar tipo', 'llaollao-core' ),
			'add_new_item'  => __( 'Añadir nuevo tipo', 'llaollao-core' ),
			'new_item_name' => __( 'Nombre del nuevo tipo', 'llaollao-core' ),
			'search_items'  => __( 'Buscar tipos', 'llaollao-core' ),
		),
		'public'             => false,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_admin_column'  => true,
		'show_in_rest'       => true,
		'hierarchical'       => true,
		'rewrite'            => false,
		'query_var'          => false,
	) );

	// País (del local).
	register_taxonomy( 'pais', 'local', array(
		'labels'             => array(
			'name'          => __( 'Países', 'llaollao-core' ),
			'singular_name' => __( 'País', 'llaollao-core' ),
			'menu_name'     => __( 'País', 'llaollao-core' ),
			'all_items'     => __( 'Todos los países', 'llaollao-core' ),
			'edit_item'     => __( 'Editar país', 'llaollao-core' ),
			'update_item'   => __( 'Actualizar país', 'llaollao-core' ),
			'add_new_item'  => __( 'Añadir nuevo país', 'llaollao-core' ),
			'new_item_name' => __( 'Nombre del nuevo país', 'llaollao-core' ),
			'search_items'  => __( 'Buscar países', 'llaollao-core' ),
		),
		'public'             => false,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_admin_column'  => true,
		'show_in_rest'       => true,
		'hierarchical'       => true,
		'rewrite'            => false,
		'query_var'          => false,
	) );
}

/**
 * "Tipo" y "país" tienen public => false (sin archivo ni consultas en el
 * front), así que Polylang no las lista en Ajustes > Idiomas > Tipos de
 * contenido personalizados y taxonomías (esa pantalla solo escanea taxonomías
 * públicas). Se añaden a mano para que aparezcan ahí.
 *
 * Solo se añaden cuando $is_settings es true (la llamada que arma esa
 * pantalla de ajustes): si se añadieran siempre, Polylang las trataría como
 * "activas permanentemente" en vez de mirar la casilla guardada, y saldrían
 * marcadas y bloqueadas sin poder desactivarlas (mismo fallo que tuvo "local"
 * en post-types.php).
 */
add_filter( 'pll_get_taxonomies', function( $taxonomies, $is_settings ) {
	if ( $is_settings ) {
		$taxonomies['tipo'] = 'tipo';
		$taxonomies['pais'] = 'pais';
	}
	return $taxonomies;
}, 10, 2 );

/**
 * Campo "Orden API" del tipo (term meta `llao_orden_api`).
 *
 * Cuando un producto tiene varios tipos, /rest/productos-rest/ devuelve como
 * "categoria" el de menor número (1 antes que 2, 2 antes que 3…). Los tipos
 * sin número van después de los que lo tienen.
 */
add_action( 'init', function() {
	register_term_meta( 'tipo', 'llao_orden_api', array(
		'type'              => 'integer',
		'single'            => true,
		'show_in_rest'      => true,
		'sanitize_callback' => 'absint',
	) );
} );

add_action( 'tipo_add_form_fields', function() {
	?>
	<div class="form-field">
		<label for="llao_orden_api"><?php esc_html_e( 'Orden API', 'llaollao-core' ); ?></label>
		<input type="number" min="1" step="1" name="llao_orden_api" id="llao_orden_api" value="">
		<p><?php esc_html_e( 'Si un producto tiene varios tipos, la API devuelve primero el de número menor (1 antes que 2). Vacío = al final.', 'llaollao-core' ); ?></p>
	</div>
	<?php
} );

add_action( 'tipo_edit_form_fields', function( $term ) {
	$valor = get_term_meta( $term->term_id, 'llao_orden_api', true );
	?>
	<tr class="form-field">
		<th scope="row"><label for="llao_orden_api"><?php esc_html_e( 'Orden API', 'llaollao-core' ); ?></label></th>
		<td>
			<input type="number" min="1" step="1" name="llao_orden_api" id="llao_orden_api" value="<?php echo esc_attr( $valor ); ?>">
			<p class="description"><?php esc_html_e( 'Si un producto tiene varios tipos, la API devuelve primero el de número menor (1 antes que 2). Vacío = al final.', 'llaollao-core' ); ?></p>
		</td>
	</tr>
	<?php
} );

function llao_save_tipo_orden_api( $term_id ) {
	if ( ! isset( $_POST['llao_orden_api'] ) || ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	$orden = absint( $_POST['llao_orden_api'] );
	if ( $orden ) {
		update_term_meta( $term_id, 'llao_orden_api', $orden );
	} else {
		delete_term_meta( $term_id, 'llao_orden_api' );
	}
}
add_action( 'created_tipo', 'llao_save_tipo_orden_api' );
add_action( 'edited_tipo', 'llao_save_tipo_orden_api' );

add_filter( 'manage_edit-tipo_columns', function( $columns ) {
	$columns['llao_orden_api'] = __( 'Orden API', 'llaollao-core' );
	return $columns;
} );

add_filter( 'manage_tipo_custom_column', function( $content, $column, $term_id ) {
	if ( 'llao_orden_api' === $column ) {
		$orden = get_term_meta( $term_id, 'llao_orden_api', true );
		return $orden ? (string) (int) $orden : '—';
	}
	return $content;
}, 10, 3 );
