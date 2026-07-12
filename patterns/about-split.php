<?php
/**
 * Title: About Split Section
 * Slug: rynar/about-split
 * Categories: rynar
 * Description: Two images beside an about/trust text block with a button.
 */
?>
<!-- wp:group {"backgroundColor":"surface","align":"full","style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:4rem;padding-bottom:4rem">
	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"3rem"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
			<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"1.25rem"}}}} -->
			<div class="wp-block-columns">
				<!-- wp:column -->
				<div class="wp-block-column">
					<!-- wp:image {"aspectRatio":"3/4","scale":"cover","sizeSlug":"large"} -->
					<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/about-1.jpg' ) ); ?>" alt="Water heaters and plumbing stock" style="aspect-ratio:3/4;object-fit:cover"/></figure>
					<!-- /wp:image -->
				</div>
				<!-- /wp:column -->

				<!-- wp:column {"style":{"spacing":{"padding":{"top":"2.5rem"}}}} -->
				<div class="wp-block-column" style="padding-top:2.5rem">
					<!-- wp:image {"aspectRatio":"3/4","scale":"cover","sizeSlug":"large"} -->
					<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/about-2.jpg' ) ); ?>" alt="Sinks and sanitary ware" style="aspect-ratio:3/4;object-fit:cover"/></figure>
					<!-- /wp:image -->
				</div>
				<!-- /wp:column -->
			</div>
			<!-- /wp:columns -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:paragraph {"className":"rynar-kicker"} -->
			<p class="rynar-kicker">Every Project Solution</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading">Hardware &amp; Building Materials You Can Trust</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p>Rynar Hardware is the retail and wholesale division of Rynar Holding Limited — a trusted supplier of general building, construction, electrical and plumbing materials. We serve contractors, developers, institutions and individual clients with certified products, reliable stock and honest advice.</p>
			<!-- /wp:paragraph -->

			<!-- wp:list -->
			<ul class="wp-block-list">
				<!-- wp:list-item --><li>Comprehensive supply — everything under one roof</li><!-- /wp:list-item -->
				<!-- wp:list-item --><li>Flexible wholesale and retail pricing</li><!-- /wp:list-item -->
				<!-- wp:list-item --><li>Timely and efficient delivery logistics</li><!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/about/">Read More</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
