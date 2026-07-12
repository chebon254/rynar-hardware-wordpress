<?php
/**
 * Title: Featured Products Row
 * Slug: rynar/deal-week
 * Categories: rynar
 * Description: "Deal of the week" style row of featured products.
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"2.5rem","bottom":"2.5rem"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group" style="padding-top:2.5rem;padding-bottom:2.5rem">
	<!-- wp:paragraph {"align":"center","className":"rynar-kicker"} -->
	<p class="has-text-align-center rynar-kicker">Special Products</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center">Deals Of The Week</h2>
	<!-- /wp:heading -->

	<!-- wp:shortcode -->
	[products limit="4" columns="4" visibility="featured"]
	<!-- /wp:shortcode -->
</div>
<!-- /wp:group -->
