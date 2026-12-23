<?php
/**
 * Title: ReparaYa - Portada (hero)
 * Slug: reparaya-grupo-4/hero
 * Categories: featured
 * Description: Bloque de bienvenida con título, texto y dos botones.
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"dark","textColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-color has-dark-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:heading {"textAlign":"center","level":1,"textColor":"surface","fontSize":"xx-large"} -->
	<h1 class="wp-block-heading has-text-align-center has-surface-color has-text-color has-xx-large-font-size">Reparaciones del hogar, sin complicaciones</h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
	<p class="has-text-align-center has-large-font-size">ReparaYa conecta a gestoras de edificios con técnicos de confianza. Una incidencia, un técnico y un seguimiento claro hasta que está resuelta.</p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/servicios/' ) ); ?>">Ver servicios</a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>">Contactar</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
