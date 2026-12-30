<?php
/**
 * Portada Fardella.
 *
 * @package Fardella
 */

get_header();
$u      = get_template_directory_uri();
$retail = fardella_is_retail_store();
?>
<main>
	<section class="hero hero-cinematic" aria-labelledby="hero-title">
		<div class="hero-slides" aria-hidden="true">
			<img class="hero-media hero-slide active" src="<?php echo esc_url( $u . '/assets/images/fardella/hero-mtb-cinematic.jpg' ); ?>" alt="" data-hero-slide>
			<img class="hero-media hero-slide" src="<?php echo esc_url( $u . '/assets/images/fardella/hero-drivetrain.jpg' ); ?>" alt="" data-hero-slide>
			<img class="hero-media hero-slide" src="<?php echo esc_url( $u . '/assets/images/fardella/hero-accessories.jpg' ); ?>" alt="" data-hero-slide>
		</div>
		<div class="hero-shade" aria-hidden="true"></div>
		<div class="hero-copy">
			<div class="hero-kicker"><span aria-hidden="true"></span><p class="eyebrow"><?php echo esc_html( $retail ? 'Sprint Coffee · Cyclist coffee shop' : 'Fardella · Distribuidor mayorista' ); ?></p></div>
			<h1 id="hero-title">Todo para tu<br><em><?php echo esc_html( $retail ? 'bicicleta.' : 'bicicletería.' ); ?></em></h1>
			<p class="hero-description"><?php echo esc_html( $retail ? 'Bicicletas, repuestos y accesorios para disfrutar cada salida a tu manera.' : 'Bicicletas, repuestos y accesorios para acompañar el crecimiento de tu negocio.' ); ?></p>
			<div class="hero-actions">
				<a class="button button-accent" href="#productos"><?php echo esc_html( $retail ? 'Comprar online' : 'Ingresar al catálogo' ); ?> <i class="fa-solid fa-arrow-right"></i></a>
				<?php if ( ! $retail ) : ?><a class="button button-outline" href="<?php echo esc_url( home_url( '/mayoristas/' ) ); ?>">Acceso mayorista</a><?php endif; ?>
			</div>
			<div class="hero-footnote"><span><?php echo esc_html( $retail ? 'COMPRA ONLINE Y ENVÍOS A TODO EL PAÍS' : 'PRECIOS EXCLUSIVOS PARA CLIENTES AUTORIZADOS' ); ?></span><?php if ( ! $retail ) : ?><span>DESDE 1939</span><?php endif; ?></div>
		</div>
		<div class="hero-pagination" aria-label="Cambiar imagen destacada">
			<button class="active" type="button" data-hero-go="0" aria-label="Ver bicicleta" aria-pressed="true"></button>
			<button type="button" data-hero-go="1" aria-label="Ver transmisión" aria-pressed="false"></button>
			<button type="button" data-hero-go="2" aria-label="Ver accesorios" aria-pressed="false"></button>
		</div>
	</section>

	<section class="trust-strip" aria-label="<?php echo esc_attr( $retail ? 'Beneficios de comprar en Sprint Coffee' : 'Servicios para comercios' ); ?>">
		<article><i class="fa-solid <?php echo esc_attr( $retail ? 'fa-bicycle' : 'fa-store' ); ?>"></i><div><strong><?php echo esc_html( $retail ? 'Todo para tu bicicleta' : 'Un portal para tu comercio' ); ?></strong><span><?php echo esc_html( $retail ? 'Bicicletas, repuestos y accesorios' : 'Precios exclusivos con aprobación' ); ?></span></div></article>
		<article><i class="fa-solid fa-cart-shopping"></i><div><strong>Armá tu pedido online</strong><span>Elegí productos y cantidades</span></div></article>
		<article><i class="fa-solid <?php echo esc_attr( $retail ? 'fa-truck-fast' : 'fa-headset' ); ?>"></i><div><strong><?php echo esc_html( $retail ? 'Envíos a todo el país' : 'Atención directa' ); ?></strong><span><?php echo esc_html( $retail ? 'Recibí tu compra donde estés' : 'Coordinamos pago y entrega' ); ?></span></div></article>
	</section>

	<section class="categories section-pad" id="categorias">
		<div class="section-heading fade-in"><div><p class="eyebrow dark"><?php echo esc_html( $retail ? 'Explorá Sprint Coffee' : 'Explorá Fardella' ); ?></p><h2><?php echo esc_html( $retail ? 'Más que' : 'Todo para' ); ?><br><em><?php echo esc_html( $retail ? 'bicicletas.' : 'tu comercio.' ); ?></em></h2></div><p><?php echo esc_html( $retail ? 'Una selección para equipar cada salida, desde la bicicleta completa hasta los detalles que hacen la diferencia.' : 'Un catálogo integral para abastecer tu bicicletería con bicicletas, repuestos, componentes y accesorios.' ); ?></p></div>
		<div class="category-grid">
			<a class="category-card" href="<?php echo esc_url( home_url( '/product-category/bicicletas/' ) ); ?>"><i class="fa-solid fa-bicycle"></i><h3>Bicicletas</h3><p>Opciones urbanas y MTB.</p><span>Ver productos <i class="fa-solid fa-arrow-right"></i></span></a>
			<a class="category-card" href="<?php echo esc_url( home_url( '/product-category/repuestos/' ) ); ?>"><i class="fa-solid fa-gears"></i><h3>Repuestos</h3><p>Cámaras, cubiertas y transmisión.</p><span>Ver productos <i class="fa-solid fa-arrow-right"></i></span></a>
			<a class="category-card" href="<?php echo esc_url( home_url( '/product-category/accesorios/' ) ); ?>"><i class="fa-solid fa-glasses"></i><h3>Accesorios</h3><p>Guantes, gafas y más.</p><span>Ver productos <i class="fa-solid fa-arrow-right"></i></span></a>
		</div>
	</section>

	<section class="catalog section-pad" id="productos" aria-labelledby="catalog-title">
		<div class="section-heading fade-in"><div><p class="eyebrow dark"><?php echo esc_html( $retail ? 'Tienda online' : 'Catálogo mayorista' ); ?></p><h2 id="catalog-title">Elegí lo que<br><em>necesitás.</em></h2></div><p><?php echo esc_html( $retail ? 'Consultá precios, elegí cantidades y agregá tus productos al carrito para completar la compra.' : 'Explorá los productos. Para ver precios y armar pedidos, ingresá con una cuenta mayorista aprobada.' ); ?></p></div>
		<div class="filters fade-in" role="group" aria-label="Filtrar productos">
			<button class="filter active" data-filter="todos">Todos</button>
			<button class="filter" data-filter="bicicletas">Bicicletas</button>
			<button class="filter" data-filter="repuestos">Repuestos</button>
			<button class="filter" data-filter="accesorios">Accesorios</button>
		</div>
		<div class="product-grid">
			<?php
			$catalog = new WP_Query(
				array(
					'post_type'      => 'product',
					'post_status'    => 'publish',
					'posts_per_page' => 12,
					'orderby'        => 'menu_order date',
					'order'          => 'ASC',
				)
			);
			while ( $catalog->have_posts() ) :
				$catalog->the_post();
				$product  = wc_get_product( get_the_ID() );
				$terms    = wp_get_post_terms( get_the_ID(), 'product_cat' );
				$category = $product->get_meta( '_fardella_group', true ) ?: 'otros';
				$type     = $product->get_meta( '_fardella_type', true ) ?: 'Producto';
				$brand    = $product->get_meta( '_fardella_brand', true ) ?: ( $retail ? 'Sprint Coffee' : 'Fardella' );
				if ( $retail && false !== stripos( $brand, 'Fardella' ) ) {
					$brand = 'Producto';
				}
				?>
				<article class="product-card" data-product-card data-category="<?php echo esc_attr( $category ); ?>">
					<a class="product-image-wrap" href="<?php the_permalink(); ?>" aria-label="Ver <?php the_title_attribute(); ?>">
						<?php echo wp_kses_post( $product->get_image( 'full', array( 'loading' => 'lazy' ) ) ); ?>
						<span class="product-tag"><?php echo esc_html( $type ); ?></span>
					</a>
					<div class="product-card-content">
						<div class="product-card-meta"><span><?php echo esc_html( $brand ); ?></span><span><?php echo esc_html( $product->get_sku() ); ?></span></div>
						<a href="<?php the_permalink(); ?>"><h3><?php the_title(); ?></h3></a>
						<div class="product-card-bottom">
							<div class="product-card-price"><strong><?php echo wp_kses_post( $product->get_price_html() ); ?></strong></div>
							<?php if ( ( $retail || fardella_can_shop_wholesale() ) && $product->is_purchasable() ) : ?>
								<a class="quick-add add_to_cart_button ajax_add_to_cart" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $product->get_id() ); ?>" aria-label="Agregar <?php the_title_attribute(); ?> al carrito"><i class="fa-solid fa-plus"></i></a>
							<?php else : ?>
								<a class="quick-add" href="<?php the_permalink(); ?>" aria-label="Consultar <?php the_title_attribute(); ?>"><i class="fa-solid fa-arrow-right"></i></a>
							<?php endif; ?>
						</div>
					</div>
				</article>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
		<p class="catalog-note"><?php echo esc_html( $retail ? 'Precios finales y disponibilidad sujetos a actualización. Envíos calculados al finalizar la compra.' : 'Precios mayoristas visibles exclusivamente para cuentas aprobadas. Disponibilidad y condiciones comerciales sujetas a confirmación.' ); ?></p>
	</section>

	<section class="split-story" id="nosotros">
		<div class="story-image"><img src="<?php echo esc_url( $u . '/assets/images/fardella/toscana-azul.jpg' ); ?>" alt="Bicicleta urbana Toscana azul" loading="lazy"><span class="image-index"><?php echo esc_html( $retail ? 'SPRINT COFFEE / CICLISMO' : 'FARDELLA / CICLISMO' ); ?></span></div>
		<div class="story-copy">
			<p class="eyebrow">Quiénes somos</p><h2>Una historia<br>que sigue rodando.</h2>
			<p><?php if ( $retail ) : ?>En Sprint Coffee compartimos la pasión por el ciclismo y elegimos bicicletas, componentes y accesorios para acompañarte en cada salida. Encontrá lo que necesitás para rodar a tu manera.<?php else : ?>Desde 1939, Fardella S.A. fabrica, importa y distribuye productos para el mundo de la bicicleta. Como empresa familiar, acompañamos a comercios de todo el país con variedad, experiencia y atención cercana.<?php endif; ?></p>
			<ul><li><i class="fa-solid fa-circle-check"></i> <?php echo esc_html( $retail ? 'Bicicletas para ciudad y montaña' : 'Surtido integral para bicicleterías' ); ?></li><li><i class="fa-solid fa-circle-check"></i> Componentes y repuestos</li><li><i class="fa-solid fa-circle-check"></i> <?php echo esc_html( $retail ? 'Accesorios para cada salida' : 'Atención comercial personalizada' ); ?></li></ul>
			<a class="text-link" href="mailto:<?php echo esc_attr( $retail ? 'brumma.arg@gmail.com' : 'info@fardella.com.ar' ); ?>">Hablemos <i class="fa-solid fa-arrow-right"></i></a>
		</div>
	</section>

	<section class="brands section-pad" id="marcas" aria-labelledby="brands-title">
		<div class="brands-heading fade-in"><div><p class="eyebrow dark">Marcas que trabajamos</p><h2 id="brands-title">Respaldo en<br><em>cada elección.</em></h2></div><p><?php echo esc_html( $retail ? 'Seleccionamos marcas reconocidas por su calidad, durabilidad y rendimiento para que encuentres una opción confiable para tu bicicleta.' : 'Seleccionamos marcas reconocidas para ofrecer soluciones confiables y una propuesta completa para cada comercio.' ); ?></p></div>
		<div class="brand-grid">
			<article class="brand-card fade-in"><div class="brand-logo"><img src="<?php echo esc_url( $u . '/assets/images/brands/hutchinson.png' ); ?>" alt="Hutchinson" loading="lazy"></div><span class="brand-name">Hutchinson</span><p>Cubiertas de tecnología francesa para ciudad, ruta y terrenos exigentes.</p></article>
			<article class="brand-card fade-in"><div class="brand-logo"><img src="<?php echo esc_url( $u . '/assets/images/brands/shimano.svg' ); ?>" alt="Shimano" loading="lazy"></div><span class="brand-name">Shimano</span><p>Transmisiones y componentes de precisión para un andar confiable.</p></article>
			<article class="brand-card fade-in"><div class="brand-logo"><img src="<?php echo esc_url( $u . '/assets/images/brands/audax.png' ); ?>" alt="Audax" loading="lazy"></div><span class="brand-name">Audax</span><p>Bicicletas de alto rendimiento con una fuerte presencia en Sudamérica.</p></article>
			<article class="brand-card fade-in"><div class="brand-logo"><img src="<?php echo esc_url( $u . '/assets/images/brands/named-sport.png' ); ?>" alt="Named Sport" loading="lazy"></div><span class="brand-name">Named Sport</span><p>Nutrición deportiva pensada para acompañar el rendimiento sobre la bici.</p></article>
			<article class="brand-card fade-in"><div class="brand-logo"><img src="<?php echo esc_url( $u . '/assets/images/brands/battle.jpg' ); ?>" alt="Battle" loading="lazy"></div><span class="brand-name">Battle</span><p>Bicicletas versátiles para movilidad urbana, montaña y uso recreativo.</p></article>
			<article class="brand-card fade-in"><div class="brand-logo"><img src="<?php echo esc_url( $u . '/assets/images/brands/skin-red.jpg' ); ?>" alt="Skin Red Native Bikes" loading="lazy"></div><span class="brand-name">Skin Red</span><p>Bicicletas y componentes para descubrir nuevas rutas y disfrutar cada trayecto.</p></article>
		</div>
		<p class="brands-more">También trabajamos líneas de <strong>Philco</strong> y <strong>SKD Components</strong>.</p>
	</section>

	<section class="why-us section-pad" id="elegirnos" aria-labelledby="why-title">
		<div class="why-intro fade-in"><p class="eyebrow">Por qué elegirnos</p><h2 id="why-title"><?php echo esc_html( $retail ? 'Todo lo que necesitás para empezar y disfrutar del ciclismo.' : 'Todo lo que necesitás para hacer crecer tu bicicletería.' ); ?></h2><p><?php echo esc_html( $retail ? 'Desde Buenos Aires, reunimos bicicletas, repuestos y accesorios para distintos estilos de uso, con atención cercana y logística para todo el país.' : 'Desde Buenos Aires, reunimos bicicletas, repuestos y accesorios con atención comercial cercana y logística para todo el país.' ); ?></p><a class="text-link light-link" href="#productos">Explorar el catálogo <i class="fa-solid fa-arrow-right"></i></a></div>
		<div class="why-grid">
			<article class="why-card fade-in"><i class="fa-solid fa-bicycle"></i><div><h3>Amplio catálogo</h3><p>Modelos urbanos, de montaña y opciones para distintos perfiles de cliente.</p></div></article>
			<article class="why-card fade-in"><i class="fa-solid fa-gears"></i><div><h3>Repuestos originales</h3><p>Componentes, cámaras, cubiertas y transmisión para mantener cada bici a punto.</p></div></article>
			<article class="why-card fade-in"><i class="fa-solid fa-helmet-safety"></i><div><h3>Accesorios esenciales</h3><p>Equipamiento para mejorar la seguridad, el confort y el rendimiento al rodar.</p></div></article>
			<article class="why-card fade-in"><i class="fa-solid fa-shield-halved"></i><div><h3>Pedidos simples y seguros</h3><p>Armá tu selección online y coordiná las condiciones comerciales con el equipo.</p></div></article>
			<article class="why-card fade-in"><i class="fa-solid fa-headset"></i><div><h3>Atención personalizada</h3><p>Asesoramiento directo para encontrar productos, disponibilidad y alternativas.</p></div></article>
			<article class="why-card fade-in"><i class="fa-solid fa-truck-fast"></i><div><h3>Envíos a toda Argentina</h3><p>Logística desde Buenos Aires para <?php echo esc_html( $retail ? 'ciclistas' : 'comercios' ); ?> de cualquier provincia.</p></div></article>
		</div>
	</section>

	<section class="inquiry section-pad" id="consulta" aria-labelledby="inquiry-title">
		<div class="inquiry-intro fade-in"><p class="eyebrow dark"><?php echo esc_html( $retail ? 'Armá tu consulta' : 'Atención mayorista' ); ?></p><h2 id="inquiry-title">Contanos qué<br><em>necesitás.</em></h2><p><?php echo esc_html( $retail ? 'Dejanos tus datos y contanos qué producto estás buscando. En Sprint Coffee te ayudamos con disponibilidad, alternativas y asesoramiento personalizado.' : 'Dejanos los datos de tu comercio y contanos qué productos estás buscando. El equipo de Fardella te acompaña con disponibilidad, alternativas y asesoramiento personalizado.' ); ?></p><div class="inquiry-notes"><span><i class="fa-solid fa-check"></i> Respuesta personalizada</span><span><i class="fa-solid fa-check"></i> <?php echo esc_html( $retail ? 'Asesoramiento directo' : 'Asesoramiento comercial' ); ?></span><span><i class="fa-solid fa-check"></i> Envíos a todo el país</span></div></div>
		<form class="inquiry-form fade-in" data-inquiry-form>
			<div class="form-grid"><label><span>Nombre y apellido *</span><input type="text" name="nombre" autocomplete="name" required placeholder="Tu nombre"></label><?php if ( $retail ) : ?><label><span>Tu bicicleta</span><input type="text" name="bicicleta" autocomplete="off" placeholder="Marca o modelo, si lo sabés"></label><?php else : ?><label><span>Comercio *</span><input type="text" name="comercio" autocomplete="organization" required placeholder="Nombre de tu bicicletería"></label><?php endif; ?><label><span>Email *</span><input type="email" name="email" autocomplete="email" required placeholder="tuemail@ejemplo.com"></label><label><span>Teléfono</span><input type="tel" name="telefono" autocomplete="tel" placeholder="11 0000 0000"></label><label class="form-wide"><span>¿Qué estás buscando? *</span><select name="interes" required><option value="">Elegí una opción</option><?php if ( ! $retail ) : ?><option>Cuenta mayorista</option><?php endif; ?><option>Bicicletas</option><option>Cámaras, cubiertas o transmisión</option><option>Accesorios</option><option>Consulta sobre un pedido</option><option>Otro producto</option></select></label><label class="form-wide"><span>Tu consulta *</span><textarea name="mensaje" rows="4" required placeholder="Contanos los productos, cantidades o cualquier detalle que nos ayude a orientarte."></textarea></label></div>
			<div class="form-submit"><button class="button button-accent" type="submit">Preparar consulta <i class="fa-solid fa-arrow-right"></i></button><p data-form-status aria-live="polite">La consulta se prepara en tu correo para que puedas revisarla antes de enviarla.</p></div>
		</form>
	</section>

	<section class="feature-banner section-pad" id="contacto">
		<div class="feature-copy"><p class="eyebrow"><?php echo esc_html( $retail ? 'Atención directa' : 'Atención a comercios' ); ?></p><h2>¿Buscás<br><em>algo más?</em></h2><p><?php echo esc_html( $retail ? 'Consultanos por bicicletas, repuestos, accesorios o cualquier duda sobre tu compra.' : 'Consultanos por productos, disponibilidad, condiciones comerciales o asistencia con tu cuenta mayorista.' ); ?></p><div class="contact-actions"><a class="button button-light" href="mailto:<?php echo esc_attr( $retail ? 'brumma.arg@gmail.com' : 'info@fardella.com.ar' ); ?>">Escribinos <i class="fa-solid fa-envelope"></i></a><a class="contact-phone" href="tel:<?php echo esc_attr( $retail ? '+5491164443812' : '+541160204963' ); ?>"><?php echo esc_html( $retail ? '11-6444-3812' : '11-6020-4963' ); ?> <i class="fa-solid fa-phone"></i></a></div></div>
		<div class="feature-mark" aria-hidden="true"><?php echo esc_html( $retail ? 'SPRINT COFFEE' : 'FARDELLA' ); ?></div>
	</section>
</main>
<?php get_footer(); ?>

