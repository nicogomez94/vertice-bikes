<?php
/**
 * Funciones del tema Fardella S.A.
 *
 * @package Fardella
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FARDELLA_THEME_VERSION', '1.15.0' );
define( 'FARDELLA_FORMS_DEBUG', true );

function fardella_store_mode() {
	$mode = defined( 'FARDELLA_STORE_MODE' ) ? FARDELLA_STORE_MODE : 'wholesale';
	return in_array( $mode, array( 'retail', 'wholesale' ), true ) ? $mode : 'wholesale';
}

function fardella_is_retail_store() {
	return 'retail' === fardella_store_mode();
}

function fardella_retail_brand_copy( $content ) {
	if ( ! fardella_is_retail_store() || is_admin() || ! is_string( $content ) ) {
		return $content;
	}
	return str_replace(
		array( 'Fardella S.A.', 'Fardella', 'FARDELLA' ),
		array( 'Sprint Coffee', 'Sprint Coffee', 'SPRINT COFFEE' ),
		$content
	);
}
add_filter( 'the_content', 'fardella_retail_brand_copy', 20 );
add_filter( 'woocommerce_short_description', 'fardella_retail_brand_copy', 20 );

/**
 * Fardella is a live store. Keep WooCommerce's onboarding wizard from
 * intercepting product, cart or checkout routes with its coming-soon screen.
 */
function fardella_force_live_store() {
	return 'no';
}
add_filter( 'pre_option_woocommerce_coming_soon', 'fardella_force_live_store' );
add_filter( 'pre_option_woocommerce_store_pages_only', 'fardella_force_live_store' );

function fardella_theme_setup() {
	load_theme_textdomain( 'fardella', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
}
add_action( 'after_setup_theme', 'fardella_theme_setup' );

function fardella_enqueue_assets() {
	wp_enqueue_style(
		'fardella-fonts',
		'https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800&family=Manrope:wght@400;500;600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'fardella-font-awesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
		array(),
		'6.5.2'
	);
	wp_enqueue_style(
		'fardella-site',
		get_template_directory_uri() . '/assets/css/site.css',
		array( 'fardella-fonts', 'fardella-font-awesome' ),
		FARDELLA_THEME_VERSION
	);
	wp_enqueue_script(
		'fardella-site',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		FARDELLA_THEME_VERSION,
		true
	);
	wp_localize_script(
		'fardella-site',
		'fardellaForms',
		array(
			'debug' => FARDELLA_FORMS_DEBUG,
			'contactEmail' => fardella_is_retail_store() ? 'info@sprintcoffee.com.ar' : 'info@fardella.com.ar',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'fardella_enqueue_assets' );

function fardella_register_wholesale_roles() {
	$customer      = get_role( 'customer' );
	$customer_caps = $customer ? $customer->capabilities : array( 'read' => true );

	if ( ! get_role( 'fardella_wholesale_pending' ) ) {
		add_role(
			'fardella_wholesale_pending',
			'Solicitud mayorista pendiente',
			array( 'read' => true )
		);
	}

	if ( ! get_role( 'fardella_wholesale_customer' ) ) {
		add_role(
			'fardella_wholesale_customer',
			'Cliente mayorista aprobado',
			$customer_caps
		);
	}
}
add_action( 'init', 'fardella_register_wholesale_roles' );

function fardella_is_wholesale_customer( $user_id = 0 ) {
	$user = $user_id ? get_userdata( $user_id ) : wp_get_current_user();
	return $user && in_array( 'fardella_wholesale_customer', (array) $user->roles, true );
}

function fardella_can_shop_wholesale() {
	return fardella_is_wholesale_customer() || current_user_can( 'manage_woocommerce' );
}

function fardella_public_markup() {
	$value = get_option( 'fardella_public_markup', 100 );
	return is_numeric( $value ) && (float) $value >= 0 ? (float) $value : 100.0;
}

function fardella_apply_role_price( $price, $product ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $price;
	}

	$wholesale = $product->get_meta( '_fardella_wholesale_price', true );

	if ( fardella_is_retail_store() ) {
		$base = ( '' !== $wholesale && is_numeric( $wholesale ) ) ? (float) $wholesale : (float) $price;
		return (string) wc_format_decimal( $base * ( 1 + ( fardella_public_markup() / 100 ) ) );
	}

	if ( ! fardella_can_shop_wholesale() ) {
		return '';
	}

	return ( '' !== $wholesale && is_numeric( $wholesale ) ) ? (string) wc_format_decimal( $wholesale ) : $price;
}
add_filter( 'woocommerce_product_get_price', 'fardella_apply_role_price', 20, 2 );
add_filter( 'woocommerce_product_get_regular_price', 'fardella_apply_role_price', 20, 2 );
add_filter( 'woocommerce_product_variation_get_price', 'fardella_apply_role_price', 20, 2 );
add_filter( 'woocommerce_product_variation_get_regular_price', 'fardella_apply_role_price', 20, 2 );

/**
 * Use the original catalog image in product grids.
 * WooCommerce's square thumbnail files are hard-cropped and can cut bicycles.
 */
function fardella_archive_image_size() {
	return 'full';
}
add_filter( 'single_product_archive_thumbnail_size', 'fardella_archive_image_size' );

function fardella_price_html( $html, $product ) {
	if ( fardella_is_retail_store() ) {
		return $html . '<small class="fardella-price-label">Precio minorista</small>';
	}

	if ( ! fardella_can_shop_wholesale() ) {
		return '<a class="price-login-required" href="' . esc_url( home_url( '/mayoristas/' ) ) . '">Ingresá para ver precios mayoristas</a>';
	}

	$wholesale = $product->get_meta( '_fardella_wholesale_price', true );
	if ( '' === $wholesale ) {
		return $html;
	}

	return $html . '<small class="fardella-price-label">Precio mayorista + IVA</small>';
}
add_filter( 'woocommerce_get_price_html', 'fardella_price_html', 30, 2 );

function fardella_wholesale_is_purchasable( $purchasable, $product ) {
	if ( fardella_is_retail_store() ) {
		return $purchasable;
	}
	return fardella_can_shop_wholesale() ? $purchasable : false;
}
add_filter( 'woocommerce_is_purchasable', 'fardella_wholesale_is_purchasable', 20, 2 );
add_filter( 'woocommerce_variation_is_purchasable', 'fardella_wholesale_is_purchasable', 20, 2 );

function fardella_wholesale_add_to_cart_validation( $passed ) {
	if ( fardella_is_retail_store() ) {
		return $passed;
	}

	if ( ! fardella_can_shop_wholesale() ) {
		wc_add_notice( 'Ingresá con una cuenta mayorista aprobada para comprar.', 'error' );
		return false;
	}
	return $passed;
}
add_filter( 'woocommerce_add_to_cart_validation', 'fardella_wholesale_add_to_cart_validation', 20 );

function fardella_wholesale_gate_commerce_pages() {
	if ( fardella_is_retail_store() ) {
		if ( function_exists( 'is_page' ) && is_page( 'mayoristas' ) ) {
			wp_safe_redirect( home_url( '/' ) );
			exit;
		}
		return;
	}

	if ( is_admin() || wp_doing_ajax() || fardella_can_shop_wholesale() ) {
		return;
	}

	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() ) ) {
		wp_safe_redirect( add_query_arg( 'acceso', 'mayorista', home_url( '/mayoristas/' ) ) );
		exit;
	}
}
add_action( 'template_redirect', 'fardella_wholesale_gate_commerce_pages', 20 );

function fardella_add_to_cart_label() {
	return ( fardella_is_retail_store() || fardella_can_shop_wholesale() ) ? 'Añadir al carrito' : 'Ver producto';
}
add_filter( 'woocommerce_product_single_add_to_cart_text', 'fardella_add_to_cart_label' );
add_filter( 'woocommerce_product_add_to_cart_text', 'fardella_add_to_cart_label' );

add_filter( 'woocommerce_show_page_title', '__return_false' );

function fardella_wholesale_product_field() {
	woocommerce_wp_text_input(
		array(
			'id'                => '_fardella_wholesale_price',
			'label'             => 'Precio mayorista',
			'description'       => 'Precio base del catálogo mayorista. Ingresar sin símbolo de moneda.',
			'desc_tip'          => true,
			'type'              => 'number',
			'custom_attributes' => array(
				'step' => '0.01',
				'min'  => '0',
			),
		)
	);
}
add_action( 'woocommerce_product_options_pricing', 'fardella_wholesale_product_field' );

function fardella_save_wholesale_product_field( $product ) {
	if ( isset( $_POST['_fardella_wholesale_price'] ) ) {
		$product->update_meta_data(
			'_fardella_wholesale_price',
			wc_format_decimal( wp_unslash( $_POST['_fardella_wholesale_price'] ) )
		);
	}
}
add_action( 'woocommerce_admin_process_product_object', 'fardella_save_wholesale_product_field' );

function fardella_registration_notice_email() {
	$email = sanitize_email( get_option( 'fardella_wholesale_email', 'info@fardella.com.ar' ) );
	return $email ?: get_option( 'admin_email' );
}

function fardella_handle_wholesale_registration() {
	if ( empty( $_POST['fardella_wholesale_register'] ) ) {
		return;
	}

	if ( ! isset( $_POST['fardella_wholesale_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fardella_wholesale_nonce'] ) ), 'fardella_wholesale_register' ) ) {
		wp_die( esc_html__( 'La sesión venció. Volvé a intentar.', 'fardella' ) );
	}

	$reason   = sanitize_text_field( wp_unslash( $_POST['business_name'] ?? '' ) );
	$cuit     = preg_replace( '/\D+/', '', wp_unslash( $_POST['cuit'] ?? '' ) );
	$email    = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$phone    = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$password = (string) wp_unslash( $_POST['password'] ?? '' );
	$errors   = array();

	if ( '' === $reason ) {
		$errors[] = 'Ingresá la razón social.';
	}
	if ( 11 !== strlen( $cuit ) ) {
		$errors[] = 'Ingresá un CUIT válido de 11 dígitos.';
	}
	if ( ! is_email( $email ) ) {
		$errors[] = 'Ingresá un email válido.';
	} elseif ( email_exists( $email ) ) {
		$errors[] = 'Ya existe una cuenta con ese email.';
	}
	if ( '' === $phone ) {
		$errors[] = 'Ingresá un teléfono.';
	}
	if ( strlen( $password ) < 8 ) {
		$errors[] = 'La contraseña debe tener al menos 8 caracteres.';
	}

	if ( $errors ) {
		set_transient( 'fardella_registration_' . wp_get_session_token(), $errors, MINUTE_IN_SECONDS );
		wp_safe_redirect( add_query_arg( 'solicitud', 'error', wp_get_referer() ?: home_url( '/mayoristas/' ) ) );
		exit;
	}

	$user_id = wp_insert_user(
		array(
			'user_login'   => $email,
			'user_email'   => $email,
			'user_pass'    => $password,
			'display_name' => $reason,
			'role'         => 'fardella_wholesale_pending',
		)
	);

	if ( is_wp_error( $user_id ) ) {
		set_transient( 'fardella_registration_' . wp_get_session_token(), array( $user_id->get_error_message() ), MINUTE_IN_SECONDS );
		wp_safe_redirect( add_query_arg( 'solicitud', 'error', home_url( '/mayoristas/' ) ) );
		exit;
	}

	update_user_meta( $user_id, 'billing_company', $reason );
	update_user_meta( $user_id, 'fardella_cuit', $cuit );
	update_user_meta( $user_id, 'billing_phone', $phone );
	update_user_meta( $user_id, 'fardella_wholesale_status', 'pending' );

	$subject = sprintf( 'Nueva solicitud mayorista: %s', $reason );
	$message = "Se recibió una nueva solicitud mayorista.\n\n";
	$message .= "Razón social: {$reason}\nCUIT: {$cuit}\nEmail: {$email}\nTeléfono: {$phone}\n\n";
	$message .= 'Revisar y aprobar: ' . admin_url( 'user-edit.php?user_id=' . $user_id );
	wp_mail( fardella_registration_notice_email(), $subject, $message );

	wp_safe_redirect( add_query_arg( 'solicitud', 'enviada', home_url( '/mayoristas/' ) ) );
	exit;
}
add_action( 'init', 'fardella_handle_wholesale_registration' );

function fardella_registration_messages() {
	if ( 'enviada' === ( $_GET['solicitud'] ?? '' ) ) {
		return array( 'success' => 'Recibimos tu solicitud. Te avisaremos por email cuando la cuenta esté aprobada.' );
	}

	if ( 'error' === ( $_GET['solicitud'] ?? '' ) ) {
		$errors = get_transient( 'fardella_registration_' . wp_get_session_token() );
		delete_transient( 'fardella_registration_' . wp_get_session_token() );
		return array( 'errors' => $errors ?: array( 'No pudimos procesar la solicitud.' ) );
	}

	return array();
}

function fardella_user_wholesale_fields( $user ) {
	if ( ! current_user_can( 'edit_users' ) || user_can( $user, 'manage_options' ) ) {
		return;
	}
	$status = get_user_meta( $user->ID, 'fardella_wholesale_status', true );
	?>
	<h2>Cuenta mayorista Fardella</h2>
	<table class="form-table" role="presentation">
		<tr><th><label for="fardella_cuit">CUIT</label></th><td><input type="text" class="regular-text" id="fardella_cuit" name="fardella_cuit" value="<?php echo esc_attr( get_user_meta( $user->ID, 'fardella_cuit', true ) ); ?>"></td></tr>
		<tr>
			<th><label for="fardella_wholesale_status">Estado mayorista</label></th>
			<td>
				<select id="fardella_wholesale_status" name="fardella_wholesale_status">
					<option value="none" <?php selected( $status, 'none' ); ?>>No mayorista</option>
					<option value="pending" <?php selected( $status, 'pending' ); ?>>Pendiente</option>
					<option value="approved" <?php selected( $status, 'approved' ); ?>>Aprobado</option>
					<option value="rejected" <?php selected( $status, 'rejected' ); ?>>Rechazado</option>
				</select>
				<p class="description">Al aprobar, el usuario podrá ver precios mayoristas y comprar con su cuenta.</p>
			</td>
		</tr>
	</table>
	<?php
}
add_action( 'show_user_profile', 'fardella_user_wholesale_fields' );
add_action( 'edit_user_profile', 'fardella_user_wholesale_fields' );

function fardella_set_wholesale_status( $user_id, $status ) {
	$allowed = array( 'none', 'pending', 'approved', 'rejected' );
	$user    = get_userdata( $user_id );

	if ( ! $user || user_can( $user, 'manage_options' ) || ! in_array( $status, $allowed, true ) ) {
		return false;
	}

	$old = get_user_meta( $user_id, 'fardella_wholesale_status', true );
	update_user_meta( $user_id, 'fardella_wholesale_status', $status );

	if ( 'approved' === $status ) {
		$user->set_role( 'fardella_wholesale_customer' );
		if ( 'approved' !== $old ) {
			wp_mail(
				$user->user_email,
				'Tu cuenta mayorista Fardella fue aprobada',
				'Tu cuenta ya está habilitada. Ingresá en ' . home_url( '/mi-cuenta/' ) . ' para ver precios mayoristas y armar pedidos.'
			);
		}
	} elseif ( 'pending' === $status ) {
		$user->set_role( 'fardella_wholesale_pending' );
	} else {
		$user->set_role( 'customer' );
	}

	return true;
}

function fardella_save_user_wholesale_fields( $user_id ) {
	if ( ! current_user_can( 'edit_user', $user_id ) || user_can( $user_id, 'manage_options' ) || ! isset( $_POST['fardella_wholesale_status'] ) ) {
		return;
	}

	$status = sanitize_key( wp_unslash( $_POST['fardella_wholesale_status'] ?? 'none' ) );
	$cuit   = preg_replace( '/\D+/', '', wp_unslash( $_POST['fardella_cuit'] ?? '' ) );

	update_user_meta( $user_id, 'fardella_cuit', $cuit );
	fardella_set_wholesale_status( $user_id, $status );
}
add_action( 'personal_options_update', 'fardella_save_user_wholesale_fields' );
add_action( 'edit_user_profile_update', 'fardella_save_user_wholesale_fields' );

function fardella_handle_wholesale_admin_action() {
	if ( empty( $_POST['fardella_wholesale_admin_action'] ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_users' ) ) {
		wp_die( esc_html__( 'No tenés permisos para gestionar mayoristas.', 'fardella' ) );
	}

	$user_id = absint( $_POST['fardella_wholesale_user_id'] ?? 0 );
	$status  = sanitize_key( wp_unslash( $_POST['fardella_wholesale_admin_action'] ) );
	check_admin_referer( 'fardella_wholesale_admin_' . $user_id );

	if ( ! in_array( $status, array( 'approved', 'rejected' ), true ) || ! fardella_set_wholesale_status( $user_id, $status ) ) {
		wp_die( esc_html__( 'No pudimos actualizar esta solicitud.', 'fardella' ) );
	}

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'                  => 'fardella-wholesale',
				'mayorista_actualizada' => $status,
			),
			admin_url( 'admin.php' )
		)
	);
	exit;
}
add_action( 'admin_init', 'fardella_handle_wholesale_admin_action' );

function fardella_wholesale_settings_menu() {
	if ( fardella_is_retail_store() ) {
		return;
	}

	add_submenu_page(
		'woocommerce',
		'Solicitudes mayoristas',
		'Solicitudes mayoristas',
		'manage_woocommerce',
		'fardella-wholesale',
		'fardella_wholesale_settings_page'
	);
}
add_action( 'admin_menu', 'fardella_wholesale_settings_menu', 40 );

function fardella_register_settings() {
	register_setting( 'fardella_wholesale', 'fardella_wholesale_email', array( 'sanitize_callback' => 'sanitize_email' ) );
}
add_action( 'admin_init', 'fardella_register_settings' );

function fardella_wholesale_settings_page() {
	$pending_users = get_users(
		array(
			'meta_key'   => 'fardella_wholesale_status',
			'meta_value' => 'pending',
			'orderby'    => 'registered',
			'order'      => 'DESC',
		)
	);
	?>
	<div class="wrap">
		<h1>Solicitudes mayoristas</h1>
		<?php if ( isset( $_GET['mayorista_actualizada'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p>La solicitud fue actualizada correctamente.</p></div>
		<?php endif; ?>

		<p>Las personas que completan el formulario público aparecen acá como pendientes. Al aprobar una cuenta, el usuario podrá iniciar sesión y verá automáticamente los precios mayoristas.</p>
		<?php if ( $pending_users ) : ?>
			<table class="widefat striped" style="margin: 20px 0 34px;">
				<thead><tr><th>Comercio</th><th>Contacto</th><th>CUIT</th><th>Fecha</th><th>Acciones</th></tr></thead>
				<tbody>
				<?php foreach ( $pending_users as $pending_user ) : ?>
					<tr>
						<td><strong><?php echo esc_html( $pending_user->display_name ); ?></strong></td>
						<td><a href="mailto:<?php echo esc_attr( $pending_user->user_email ); ?>"><?php echo esc_html( $pending_user->user_email ); ?></a><br><?php echo esc_html( get_user_meta( $pending_user->ID, 'billing_phone', true ) ); ?></td>
						<td><?php echo esc_html( get_user_meta( $pending_user->ID, 'fardella_cuit', true ) ); ?></td>
						<td><?php echo esc_html( mysql2date( 'd/m/Y H:i', $pending_user->user_registered ) ); ?></td>
						<td>
							<form method="post" style="display:flex;gap:8px;align-items:center;">
								<?php wp_nonce_field( 'fardella_wholesale_admin_' . $pending_user->ID ); ?>
								<input type="hidden" name="fardella_wholesale_user_id" value="<?php echo esc_attr( $pending_user->ID ); ?>">
								<button class="button button-primary" type="submit" name="fardella_wholesale_admin_action" value="approved">Aprobar</button>
								<button class="button" type="submit" name="fardella_wholesale_admin_action" value="rejected">Rechazar</button>
								<a class="button-link" href="<?php echo esc_url( get_edit_user_link( $pending_user->ID ) ); ?>">Ver datos</a>
							</form>
						</td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		<?php else : ?>
			<div class="notice notice-info inline"><p>No hay solicitudes pendientes en este momento.</p></div>
		<?php endif; ?>

		<h2>Configuración</h2>
		<p>Configurá el email que recibe las nuevas solicitudes. Los precios mayoristas se cargan en cada producto y solo son visibles para cuentas aprobadas.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'fardella_wholesale' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th><label for="fardella_wholesale_email">Email de aprobaciones</label></th>
					<td><input type="email" class="regular-text" id="fardella_wholesale_email" name="fardella_wholesale_email" value="<?php echo esc_attr( get_option( 'fardella_wholesale_email', 'info@fardella.com.ar' ) ); ?>"></td>
				</tr>
			</table>
			<?php submit_button( 'Guardar configuración' ); ?>
		</form>
	</div>
	<?php
}

function fardella_cart_count_fragment( $fragments ) {
	$fragments['span.cart-count'] = '<span class="cart-count" data-cart-count>' . esc_html( WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ) . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'fardella_cart_count_fragment' );

function fardella_woocommerce_layout() {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
}
add_action( 'wp', 'fardella_woocommerce_layout' );

require_once get_template_directory() . '/inc/catalog.php';

