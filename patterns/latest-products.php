<?php
/**
 * Title: Latest Products Grid
 * Slug: rynar/latest-products
 * Categories: rynar
 * Description: Centered section heading with a grid of the newest products.
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"2rem","bottom":"2.5rem"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group" style="padding-top:2rem;padding-bottom:2.5rem">
	<!-- wp:paragraph {"align":"center","className":"rynar-kicker"} -->
	<p class="has-text-align-center rynar-kicker">Fresh In Stock</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center">Latest Products</h2>
	<!-- /wp:heading -->

	<!-- wp:shortcode -->
	[products limit="8" columns="4" orderby="date" order="DESC"]
	<!-- /wp:shortcode -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"2rem"}}}} -->
	<div class="wp-block-buttons" style="margin-top:2rem">
		<!-- wp:button {"className":"is-style-outline","textColor":"contrast","style":{"color":{"background":"#ffffff00"}}} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-contrast-color has-text-color has-background wp-element-button" href="/shop/" style="background-color:#ffffff00">View All Products</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
