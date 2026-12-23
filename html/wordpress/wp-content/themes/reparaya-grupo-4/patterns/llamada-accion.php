<?php
/**
 * Title: ReparaYa - Llamada a la acción
 * Slug: reparaya-grupo-4/llamada-accion
 * Categories: call-to-action
 * Description: Franja azul con un mensaje y un botón de contacto.
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"primary","textColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-color has-primary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:heading {"textAlign":"center","textColor":"surface"} -->
	<h2 class="wp-block-heading has-text-align-center has-surface-color has-text-color">¿Tienes una incidencia que resolver?</h2>
	<!-- /wp:heading -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button {"backgroundColor":"surface","textColor":"dark"} -->
		<div class="wp-block-button"><a class="wp-block-button__link has-dark-color has-surface-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>">Escríbenos</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
