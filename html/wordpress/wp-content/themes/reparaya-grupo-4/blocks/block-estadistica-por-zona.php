<?php
/**
 * Bloque "Estadística por zona" (Genesis Custom Blocks)
 * Lee el endpoint REST de Laravel (Producto 3) y clasifica las zonas
 * en actividad alta, media o baja.
 */

// URL del endpoint. En AWS se define REPARAYA_API_URL en wp-config.php.
// Si no existe, se usa la de Docker (dentro del contenedor Apache escucha en el puerto 80).
$url = defined( 'REPARAYA_API_URL' ) ? REPARAYA_API_URL : 'http://localhost/laravel/public/api/servicios/zonas';

$error = '';
$zonas = array();

// 1. Petición HTTP con un tiempo máximo de espera de 5 segundos
$respuesta = wp_remote_get( $url, array( 'timeout' => 5 ) );

if ( is_wp_error( $respuesta ) ) {
	// Error de conexión: servidor caído, tiempo agotado...
	$error = 'No se ha podido conectar con el servicio de estadísticas. Inténtalo más tarde.';
} elseif ( wp_remote_retrieve_response_code( $respuesta ) !== 200 ) {
	// El servidor responde, pero con un código distinto de 200 (404, 500...)
	$error = 'El servicio de estadísticas no está disponible en este momento.';
} else {
	// 2. Pasamos el JSON a un array y comprobamos que tiene la estructura esperada
	$json = json_decode( wp_remote_retrieve_body( $respuesta ), true );

	if ( ! is_array( $json ) || ! isset( $json['data'] ) || ! is_array( $json['data'] ) ) {
		$error = 'Los datos recibidos no tienen el formato esperado.';
	} else {
		// 3. Solo guardamos las zonas que traen los tres campos con el tipo correcto
		foreach ( $json['data'] as $item ) {
			if ( is_array( $item )
				&& isset( $item['zona'], $item['servicios_realizados'], $item['porcentaje_total'] )
				&& is_string( $item['zona'] )
				&& trim( $item['zona'] ) !== ''
				&& is_numeric( $item['servicios_realizados'] )
				&& is_numeric( $item['porcentaje_total'] )
				&& (int) $item['servicios_realizados'] >= 0
				&& (float) $item['porcentaje_total'] >= 0 ) {
				$zonas[] = array(
					'zona'       => $item['zona'],
					'servicios'  => (int) $item['servicios_realizados'],
					'porcentaje' => (float) $item['porcentaje_total'],
				);
			}
		}

		if ( empty( $json['data'] ) ) {
			$error = 'Todavía no hay servicios realizados para mostrar.';
		} elseif ( empty( $zonas ) ) {
			$error = 'Los datos recibidos no tienen el formato esperado.';
		}
	}
}

if ( $error === '' ) {
	// 4. Umbrales: cada zona se compara con el reparto equitativo (100 % entre el número de zonas)
	$equitativo  = 100 / count( $zonas );
	$limite_alta = $equitativo * 1.5; // 1,5 veces el reparto equitativo o más
	$limite_baja = $equitativo * 0.5; // menos de la mitad del reparto equitativo

	$niveles = array(
		'alta'  => array( 'nombre' => 'Actividad alta', 'total' => 0 ),
		'media' => array( 'nombre' => 'Actividad media', 'total' => 0 ),
		'baja'  => array( 'nombre' => 'Actividad baja', 'total' => 0 ),
	);

	$total_servicios = 0;

	// 5. Clasificamos cada zona y contamos cuántas hay en cada nivel
	foreach ( $zonas as $i => $zona ) {
		if ( $zona['porcentaje'] >= $limite_alta ) {
			$nivel = 'alta';
		} elseif ( $zona['porcentaje'] < $limite_baja ) {
			$nivel = 'baja';
		} else {
			$nivel = 'media';
		}

		$zonas[ $i ]['nivel'] = $nivel;
		$niveles[ $nivel ]['total']++;
		$total_servicios += $zona['servicios'];
	}

	// Ordenamos las tarjetas de mayor a menor porcentaje
	usort( $zonas, function ( $a, $b ) {
		return $b['porcentaje'] <=> $a['porcentaje'];
	} );
}
?>
<section class="rp-zonas">
	<h2 class="rp-zonas__titulo">Actividad por zona</h2>

	<?php if ( $error !== '' ) : ?>

		<p class="rp-zonas__error" role="alert"><?php echo esc_html( $error ); ?></p>

	<?php else : ?>

		<div class="rp-zonas__leyenda">
			<p>
				<strong>Criterio:</strong> cada zona se compara con el reparto equitativo
				(100 % entre <?php echo esc_html( count( $zonas ) ); ?> zonas =
				<?php echo esc_html( number_format_i18n( $equitativo, 1 ) ); ?> %).
			</p>
			<ul>
				<li class="rp-leyenda rp-leyenda--alta">
					<strong>Alta:</strong> <?php echo esc_html( number_format_i18n( $limite_alta, 1 ) ); ?> % o más
					· zonas en este nivel: <?php echo esc_html( $niveles['alta']['total'] ); ?>
				</li>
				<li class="rp-leyenda rp-leyenda--media">
					<strong>Media:</strong> de <?php echo esc_html( number_format_i18n( $limite_baja, 1 ) ); ?> %
					a menos de <?php echo esc_html( number_format_i18n( $limite_alta, 1 ) ); ?> %
					· zonas en este nivel: <?php echo esc_html( $niveles['media']['total'] ); ?>
				</li>
				<li class="rp-leyenda rp-leyenda--baja">
					<strong>Baja:</strong> menos de <?php echo esc_html( number_format_i18n( $limite_baja, 1 ) ); ?> %
					· zonas en este nivel: <?php echo esc_html( $niveles['baja']['total'] ); ?>
				</li>
			</ul>
		</div>

		<div class="rp-zonas__tarjetas">
			<?php foreach ( $zonas as $zona ) : ?>
				<article class="rp-tarjeta rp-tarjeta--<?php echo esc_attr( $zona['nivel'] ); ?>">
					<h3 class="rp-tarjeta__zona"><?php echo esc_html( $zona['zona'] ); ?></h3>
					<p class="rp-tarjeta__nivel"><?php echo esc_html( $niveles[ $zona['nivel'] ]['nombre'] ); ?></p>
					<p class="rp-tarjeta__dato">
						<?php echo esc_html( $zona['servicios'] ); ?>
						<?php echo $zona['servicios'] === 1 ? 'servicio' : 'servicios'; ?>
					</p>
					<p class="rp-tarjeta__dato">
						<?php echo esc_html( number_format_i18n( $zona['porcentaje'], 1 ) ); ?> % del total
					</p>
				</article>
			<?php endforeach; ?>
		</div>

		<p class="rp-zonas__total">
			Total: <?php echo esc_html( $total_servicios ); ?> servicios realizados.
		</p>

	<?php endif; ?>
</section>