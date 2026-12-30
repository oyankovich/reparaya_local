=== ReparaYa Grupo 4 ===

Contributors: BackEnders
Requires at least: 7.1
Tested up to: 7.1
Requires PHP: 8.3
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Tema de bloques propio para la web corporativa de ReparaYa.


== Description ==

Tema de bloques propio para la web corporativa de ReparaYa (UOC FP.064, Producto 4). Incluye paleta e identidad visual, plantillas de portada, página, blog y entrada, tres patrones propios (hero, servicios y llamada a la acción), cabecera y pie, fuente Montserrat incluida en el tema y el bloque dinámico «Estadística por zona».


== Installation ==

1. En Apariencia > Temas > Añadir nuevo > Subir tema, elige reparaya-grupo-4.zip, instálalo y actívalo.
2. Instala y activa el plugin Genesis Custom Blocks (https://wordpress.org/plugins/genesis-custom-blocks/). Sin él, el bloque «Estadística por zona», definido en blocks/blocks.json, no aparece.
3. Fuera del Docker del proyecto, define en wp-config.php la dirección del servicio REST de Laravel:
   define( 'REPARAYA_API_URL', 'https://servidor/producto3/api/servicios/zonas' );
4. Inserta el bloque «Estadística por zona» en la página Cobertura.


== Changelog ==

= 1.1.0 =
* Plantillas front-page, page, home y single.
* Patrones hero, servicios y llamada-accion.
* Cabecera y pie propios; Montserrat local.
* Paleta: slugs text y border renombrados a body y line (evitaban colores de bloques).
* Bloque dinámico «Estadística por zona» (carpeta blocks), con el plugin Genesis Custom Blocks.
* Tamaños de letra y de espaciado del tema: se desactivan los de WordPress (defaultFontSizes y defaultSpacingSizes).
* Las palabras muy largas ya no ensanchan las tarjetas en el móvil.

= 1.0.0 =
* Initial release


== Copyright ==

ReparaYa Grupo 4 WordPress Theme, (C) 2026 BackEnders
ReparaYa Grupo 4 is distributed under the terms of the GNU GPL.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.


== Resources ==

* Montserrat (assets/fonts/montserrat-latin.woff2), Copyright 2024 The Montserrat.Git Project Authors, SIL Open Font License 1.1, https://github.com/JulietaUla/Montserrat.git

