<?php
/**
 * Title: Twin Promo Banners
 * Slug: rynar/promo-banners
 * Categories: rynar
 * Description: Two side-by-side promotional banners with shop buttons.
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"2rem","bottom":"2rem"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group" style="padding-top:2rem;padding-bottom:2rem">
	<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"1.5rem"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/img/promo-1.jpg' ) ); ?>","dimRatio":40,"overlayColor":"base","minHeight":260,"className":"rynar-tile","contentPosition":"center left","style":{"spacing":{"padding":{"left":"2rem"}}}} -->
			<div class="wp-block-cover has-custom-content-position is-position-center-left rynar-tile" style="padding-left:2rem;min-height:260px">
				<span aria-hidden="true" class="wp-block-cover__background has-base-background-color has-background-dim-40 has-background-dim"></span>
				<img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/promo-1.jpg' ) ); ?>" data-object-fit="cover"/>
				<div class="wp-block-cover__inner-container">
					<!-- wp:paragraph {"className":"rynar-kicker"} -->
					<p class="rynar-kicker">Roofing &amp; Rainwater</p>
					<!-- /wp:paragraph -->

					<!-- wp:heading {"level":3,"textColor":"contrast"} -->
					<h3 class="wp-block-heading has-contrast-color has-text-color">Gutters &amp;<br>Roofing Accessories</h3>
					<!-- /wp:heading -->

					<!-- wp:buttons -->
					<div class="wp-block-buttons">
						<!-- wp:button {"fontSize":"small"} -->
						<div class="wp-block-button has-custom-font-size has-small-font-size"><a class="wp-block-button__link wp-element-button" href="/product-category/gutters/">Shop Now</a></div>
						<!-- /wp:button -->
					</div>
					<!-- /wp:buttons -->
				</div>
			</div>
			<!-- /wp:cover -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/img/promo-2.jpg' ) ); ?>","dimRatio":40,"overlayColor":"base","minHeight":260,"className":"rynar-tile","contentPosition":"center left","style":{"spacing":{"padding":{"left":"2rem"}}}} -->
			<div class="wp-block-cover has-custom-content-position is-position-center-left rynar-tile" style="padding-left:2rem;min-height:260px">
				<span aria-hidden="true" class="wp-block-cover__background has-base-background-color has-background-dim-40 has-background-dim"></span>
				<img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/promo-2.jpg' ) ); ?>" data-object-fit="cover"/>
				<div class="wp-block-cover__inner-container">
					<!-- wp:paragraph {"className":"rynar-kicker"} -->
					<p class="rynar-kicker">Power Your Site</p>
					<!-- /wp:paragraph -->

					<!-- wp:heading {"level":3,"textColor":"contrast"} -->
					<h3 class="wp-block-heading has-contrast-color has-text-color">Cables, Switches<br>&amp; Distribution Boards</h3>
					<!-- /wp:heading -->

					<!-- wp:buttons -->
					<div class="wp-block-buttons">
						<!-- wp:button {"fontSize":"small"} -->
						<div class="wp-block-button has-custom-font-size has-small-font-size"><a class="wp-block-button__link wp-element-button" href="/product-category/electrical/">Shop Now</a></div>
						<!-- /wp:button -->
					</div>
					<!-- /wp:buttons -->
				</div>
			</div>
			<!-- /wp:cover -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
