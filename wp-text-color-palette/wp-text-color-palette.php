<?php
/**
 * Plugin Name:       WP Text Color Palette
 * Plugin URI:        https://example.com/wp-text-color-palette
 * Description:       Permite cambiar los colores del texto del sitio web mediante una paleta de colores desde el dashboard.
 * Version:           1.0.0
 * Author:            Jules
 * Author URI:        https://example.com
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       wp-text-color-palette
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Constants
 */
define( 'WPTCP_VERSION', '1.0.0' );
define( 'WPTCP_PATH', plugin_dir_path( __FILE__ ) );
define( 'WPTCP_URL', plugin_dir_url( __FILE__ ) );
define( 'WPTCP_SETTINGS_GROUP', 'wptcp_settings_group' );
define( 'WPTCP_OPTION_NAME', 'wptcp_settings' );

/**
 * Default colors
 */
function wptcp_get_defaults() {
	return array(
		'titles'      => '#000000',
		'paragraphs'  => '#333333',
		'links'       => '#0073aa',
		'links_hover' => '#005177',
		'buttons'     => '#2271b1',
		'menu'        => '#1d2327',
	);
}

/**
 * Register settings
 */
function wptcp_register_settings() {
	register_setting( WPTCP_SETTINGS_GROUP, WPTCP_OPTION_NAME, array(
		'type'              => 'array',
		'sanitize_callback' => 'wptcp_sanitize_settings',
		'default'           => wptcp_get_defaults(),
	) );

	add_settings_section(
		'wptcp_main_section',
		__( 'Configuración de Colores de Texto', 'wp-text-color-palette' ),
		'wptcp_section_callback',
		'wp-text-color-palette'
	);

	$fields = array(
		'titles'      => __( 'Títulos (h1-h6)', 'wp-text-color-palette' ),
		'paragraphs'  => __( 'Párrafos', 'wp-text-color-palette' ),
		'links'       => __( 'Enlaces', 'wp-text-color-palette' ),
		'links_hover' => __( 'Hover de Enlaces', 'wp-text-color-palette' ),
		'buttons'     => __( 'Botones', 'wp-text-color-palette' ),
		'menu'        => __( 'Menú de Navegación', 'wp-text-color-palette' ),
	);

	foreach ( $fields as $id => $title ) {
		add_settings_field(
			$id,
			$title,
			'wptcp_render_field',
			'wp-text-color-palette',
			'wptcp_main_section',
			array( 'label_for' => $id )
		);
	}
}
add_action( 'admin_init', 'wptcp_register_settings' );

/**
 * Sanitize settings
 */
function wptcp_sanitize_settings( $input ) {
	$defaults = wptcp_get_defaults();
	$output   = array();

	foreach ( $defaults as $key => $default ) {
		$output[ $key ] = isset( $input[ $key ] ) ? sanitize_hex_color( $input[ $key ] ) : $default;

		// If sanitization fails (e.g. invalid hex), use default
		if ( empty( $output[ $key ] ) ) {
			$output[ $key ] = $default;
		}
	}

	return $output;
}

/**
 * Section callback
 */
function wptcp_section_callback() {
	echo '<p>' . esc_html__( 'Selecciona los colores para los diferentes elementos de texto de tu sitio.', 'wp-text-color-palette' ) . '</p>';
}

/**
 * Render field
 */
function wptcp_render_field( $args ) {
	$options = get_option( WPTCP_OPTION_NAME, wptcp_get_defaults() );
	$id      = $args['label_for'];
	$value   = isset( $options[ $id ] ) ? $options[ $id ] : '';

	printf(
		'<input type="text" id="%s" name="%s[%s]" value="%s" class="wptcp-color-picker" data-default-color="%s" />',
		esc_attr( $id ),
		esc_attr( WPTCP_OPTION_NAME ),
		esc_attr( $id ),
		esc_attr( $value ),
		esc_attr( wptcp_get_defaults()[ $id ] )
	);
}

/**
 * Add admin menu
 */
function wptcp_add_admin_menu() {
	add_options_page(
		__( 'WP Text Color Palette', 'wp-text-color-palette' ),
		__( 'Text Color Palette', 'wp-text-color-palette' ),
		'manage_options',
		'wp-text-color-palette',
		'wptcp_settings_page'
	);
}
add_action( 'admin_menu', 'wptcp_add_admin_menu' );

/**
 * Settings page callback
 */
function wptcp_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( isset( $_GET['settings-updated'] ) ) {
		add_settings_error( 'wptcp_messages', 'wptcp_message', __( 'Configuración guardada.', 'wp-text-color-palette' ), 'updated' );
	}

	settings_errors( 'wptcp_messages' );
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

		<div class="wptcp-settings-container">
			<div class="wptcp-settings-form">
				<form action="options.php" method="post">
					<?php
					settings_fields( WPTCP_SETTINGS_GROUP );
					do_settings_sections( 'wp-text-color-palette' );
					submit_button( __( 'Guardar Cambios', 'wp-text-color-palette' ) );
					?>
				</form>

				<form method="post" action="" class="wptcp-restore-form">
					<?php wp_nonce_field( 'wptcp_restore_nonce', 'wptcp_restore_nonce_field' ); ?>
					<input type="submit" name="wptcp_restore_defaults" class="button button-secondary" value="<?php esc_attr_e( 'Restaurar Valores por Defecto', 'wp-text-color-palette' ); ?>" onclick="return confirm('<?php esc_attr_e( '¿Estás seguro de que quieres restaurar los colores por defecto?', 'wp-text-color-palette' ); ?>');" />
				</form>
			</div>

			<div class="wptcp-preview-container">
				<h2><?php esc_html_e( 'Vista Previa', 'wp-text-color-palette' ); ?></h2>
				<div id="wptcp-preview-box">
					<div class="preview-menu">
						<nav>
							<ul>
								<li><a href="#"><?php esc_html_e( 'Inicio', 'wp-text-color-palette' ); ?></a></li>
								<li><a href="#"><?php esc_html_e( 'Blog', 'wp-text-color-palette' ); ?></a></li>
								<li><a href="#"><?php esc_html_e( 'Contacto', 'wp-text-color-palette' ); ?></a></li>
							</ul>
						</nav>
					</div>
					<div class="preview-content">
						<h3 class="preview-title"><?php esc_html_e( 'Título de Ejemplo', 'wp-text-color-palette' ); ?></h3>
						<p class="preview-text">
							<?php esc_html_e( 'Este es un párrafo de ejemplo para visualizar cómo se ven los colores seleccionados.', 'wp-text-color-palette' ); ?>
							<a href="#" class="preview-link"><?php esc_html_e( 'Esto es un enlace.', 'wp-text-color-palette' ); ?></a>
						</p>
						<button class="preview-button"><?php esc_html_e( 'Botón de Ejemplo', 'wp-text-color-palette' ); ?></button>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Handle restore defaults
 */
function wptcp_handle_restore_defaults() {
	if ( isset( $_POST['wptcp_restore_defaults'] ) ) {
		if ( ! isset( $_POST['wptcp_restore_nonce_field'] ) || ! wp_verify_nonce( $_POST['wptcp_restore_nonce_field'], 'wptcp_restore_nonce' ) ) {
			wp_die( __( 'Error de seguridad al intentar restaurar los valores por defecto.', 'wp-text-color-palette' ) );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( __( 'No tienes permisos suficientes para realizar esta acción.', 'wp-text-color-palette' ) );
		}

		update_option( WPTCP_OPTION_NAME, wptcp_get_defaults() );

		wp_redirect( admin_url( 'options-general.php?page=wp-text-color-palette&settings-updated=true' ) );
		exit;
	}
}
add_action( 'admin_init', 'wptcp_handle_restore_defaults' );

/**
 * Enqueue admin scripts and styles
 */
function wptcp_admin_enqueue_scripts( $hook ) {
	if ( 'settings_page_wp-text-color-palette' !== $hook ) {
		return;
	}

	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_script( 'wptcp-admin-script', WPTCP_URL . 'assets/js/admin-script.js', array( 'wp-color-picker', 'jquery' ), WPTCP_VERSION, true );
	wp_enqueue_style( 'wptcp-admin-style', WPTCP_URL . 'assets/css/admin-style.css', array(), WPTCP_VERSION );
}
add_action( 'admin_enqueue_scripts', 'wptcp_admin_enqueue_scripts' );

/**
 * Enqueue frontend styles and inject dynamic CSS
 */
function wptcp_enqueue_styles() {
	$options = get_option( WPTCP_OPTION_NAME, wptcp_get_defaults() );

	$titles      = $options['titles'];
	$paragraphs  = $options['paragraphs'];
	$links       = $options['links'];
	$links_hover = $options['links_hover'];
	$buttons     = $options['buttons'];
	$menu        = $options['menu'];

	$custom_css = "
		h1, h2, h3, h4, h5, h6 { color: {$titles} !important; }
		p { color: {$paragraphs} !important; }
		a { color: {$links} !important; }
		a:hover { color: {$links_hover} !important; }
		button, .button, input[type='button'], input[type='reset'], input[type='submit'] { background-color: {$buttons} !important; }
		.main-navigation a, .menu-item a { color: {$menu} !important; }
	";

	wp_register_style( 'wptcp-frontend-style', false );
	wp_enqueue_style( 'wptcp-frontend-style' );
	wp_add_inline_style( 'wptcp-frontend-style', $custom_css );
}
add_action( 'wp_enqueue_scripts', 'wptcp_enqueue_styles' );
