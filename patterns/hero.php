<?php
/**
 * Title: Hero Banner
 * Slug: rynar/hero
 * Categories: rynar
 * Description: Full-width hero with headline and call-to-action buttons.
 */
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/img/hero.jpg' ) ); ?>","dimRatio":60,"overlayColor":"contrast","minHeight":540,"align":"full","style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-cover alignfull" style="padding-top:4rem;padding-bottom:4rem;min-height:540px">
	<span aria-hidden="true" class="wp-block-cover__background has-contrast-background-color has-background-dim-60 has-background-dim"></span>
	<img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/hero.jpg' ) ); ?>" data-object-fit="cover"/>
	<div class="wp-block-cover__inner-container">
		<!-- wp:group {"style":{"spacing":{"blockGap":"1.25rem"}},"layout":{"type":"constrained","contentSize":"720px","justifyContent":"left"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"rynar-kicker","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"color":{"text":"#8adfeb"}}} -->
			<p class="rynar-kicker has-text-color" style="color:#8adfeb">Wholesale &amp; Retail — Eldoret, Kenya</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1,"textColor":"base","fontSize":"hero"} -->
			<h1 class="wp-block-heading has-base-color has-text-color has-hero-font-size">Quality Building &amp; Construction Materials Under One Roof</h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"base","fontSize":"medium"} -->
			<p class="has-base-color has-text-color has-medium-font-size">Plumbing, electrical, solar, pipes and hardware — trusted by contractors, fundis, developers and homeowners across the region.</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"style":{"spacing":{"blockGap":"0.75rem"}}} -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/shop/">Shop Now</a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"rynar-btn-whatsapp"} -->
				<div class="wp-block-button rynar-btn-whatsapp"><a class="wp-block-button__link wp-element-button" href="https://wa.me/254794256660"><span class="rynar-i rynar-i-whatsapp"></span> Get a Quote</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
</div>
<!-- /wp:cover -->
