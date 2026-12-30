<?php
/**
 * Title: Home picture
 * Slug: ojo/hero
 * Inserter: no
 */
?>
<!-- wp:html -->
<div class="ojo-hero alignfull">
	<picture>
		<source media="(min-width: 48rem)" srcset="<?php echo esc_url( get_theme_file_uri( 'assets/family-wide.webp' ) ); ?>">
		<img src="<?php echo esc_url( get_theme_file_uri( 'assets/family-tall.webp' ) ); ?>" alt="Òjò perfumes and body sprays standing on wet ground" fetchpriority="high">
	</picture>
	<div class="ojo-hero__words">
		<h1>Perfume that smells like Lagos rain</h1>
	</div>
</div>
<!-- /wp:html -->
