<?php
/**
 * Title: Category Promo Tiles
 * Slug: rynar/category-tiles
 * Categories: rynar
 * Description: Three promotional category tiles with discount chips.
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"2.5rem","bottom":"1rem"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group" style="padding-top:2.5rem;padding-bottom:1rem">
	<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"1.5rem"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/img/tile-plumbing.jpg' ) ); ?>","dimRatio":10,"overlayColor":"base","minHeight":300,"className":"rynar-tile","contentPosition":"top center"} -->
			<div class="wp-block-cover has-custom-content-position is-position-top-center rynar-tile" style="min-height:300px">
				<span aria-hidden="true" class="wp-block-cover__background has-base-background-color has-background-dim-10 has-background-dim"></span>
				<img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/tile-plumbing.jpg' ) ); ?>" data-object-fit="cover"/>
				<div class="wp-block-cover__inner-container">
					<!-- wp:paragraph {"align":"center"} -->
					<p class="has-text-align-center"><span class="rynar-chip">Wholesale Prices</span></p>
					<!-- /wp:paragraph -->

					<!-- wp:heading {"textAlign":"center","level":3,"textColor":"contrast"} -->
					<h3 class="wp-block-heading has-text-align-center has-contrast-color has-text-color"><a href="/product-category/plumbing/">Plumbing Supplies</a></h3>
					<!-- /wp:heading -->
				</div>
			</div>
			<!-- /wp:cover -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/img/tile-solar.jpg' ) ); ?>","dimRatio":10,"overlayColor":"base","minHeight":300,"className":"rynar-tile","contentPosition":"top center"} -->
			<div class="wp-block-cover has-custom-content-position is-position-top-center rynar-tile" style="min-height:300px">
				<span aria-hidden="true" class="wp-block-cover__background has-base-background-color has-background-dim-10 has-background-dim"></span>
				<img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/tile-solar.jpg' ) ); ?>" data-object-fit="cover"/>
				<div class="wp-block-cover__inner-container">
					<!-- wp:paragraph {"align":"center"} -->
					<p class="has-text-align-center"><span class="rynar-chip">Go Off-Grid</span></p>
					<!-- /wp:paragraph -->

					<!-- wp:heading {"textAlign":"center","level":3,"textColor":"contrast"} -->
					<h3 class="wp-block-heading has-text-align-center has-contrast-color has-text-color"><a href="/product-category/solar-power/">Solar &amp; Power</a></h3>
					<!-- /wp:heading -->
				</div>
			</div>
			<!-- /wp:cover -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/img/tile-pumps.jpg' ) ); ?>","dimRatio":10,"overlayColor":"base","minHeight":300,"className":"rynar-tile","contentPosition":"top center"} -->
			<div class="wp-block-cover has-custom-content-position is-position-top-center rynar-tile" style="min-height:300px">
				<span aria-hidden="true" class="wp-block-cover__background has-base-background-color has-background-dim-10 has-background-dim"></span>
				<img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/tile-pumps.jpg' ) ); ?>" data-object-fit="cover"/>
				<div class="wp-block-cover__inner-container">
					<!-- wp:paragraph {"align":"center"} -->
					<p class="has-text-align-center"><span class="rynar-chip">Project Ready</span></p>
					<!-- /wp:paragraph -->

					<!-- wp:heading {"textAlign":"center","level":3,"textColor":"contrast"} -->
					<h3 class="wp-block-heading has-text-align-center has-contrast-color has-text-color"><a href="/product-category/water-pumps/">Water Pumps</a></h3>
					<!-- /wp:heading -->
				</div>
			</div>
			<!-- /wp:cover -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
