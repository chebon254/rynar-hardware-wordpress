<?php
/**
 * Title: Supply / Tender Banner
 * Slug: rynar/supply-banner
 * Categories: rynar
 * Description: Wide dark banner for project supply and tender enquiries.
 */
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/img/banner-supply.jpg' ) ); ?>","dimRatio":70,"overlayColor":"contrast","minHeight":340,"align":"full","style":{"spacing":{"padding":{"top":"3rem","bottom":"3rem"}}},"layout":{"type":"constrained","contentSize":"860px"}} -->
<div class="wp-block-cover alignfull" style="padding-top:3rem;padding-bottom:3rem;min-height:340px">
	<span aria-hidden="true" class="wp-block-cover__background has-contrast-background-color has-background-dim-70 has-background-dim"></span>
	<img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/banner-supply.jpg' ) ); ?>" data-object-fit="cover"/>
	<div class="wp-block-cover__inner-container">
		<!-- wp:paragraph {"align":"center","className":"rynar-kicker","style":{"color":{"text":"#8adfeb"}}} -->
		<p class="has-text-align-center rynar-kicker has-text-color" style="color:#8adfeb">Projects · Tenders · Institutions</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"textAlign":"center","level":2,"textColor":"base"} -->
		<h2 class="wp-block-heading has-text-align-center has-base-color has-text-color">We Supply Residential, Commercial &amp; Government Projects</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center","textColor":"base"} -->
		<p class="has-text-align-center has-base-color has-text-color">From single renovations to large-scale developments — competitive pricing, timely fulfilment and full compliance with quality standards.</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"rynar-btn-whatsapp"} -->
			<div class="wp-block-button rynar-btn-whatsapp"><a class="wp-block-button__link wp-element-button" href="https://wa.me/254794256660"><span class="rynar-i rynar-i-whatsapp"></span> Talk To Our Team</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
</div>
<!-- /wp:cover -->
