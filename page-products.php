<?php
/**
 * Template Name: Our Products Overview
 * @package Tropical_Agrifoods
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>

<main id="primary" class="site-main" role="main">

<!-- PAGE HERO -->
<div class="page-hero">
	<div class="container">
		<span class="page-hero-eyebrow">Our Portfolio</span>
		<h1 class="page-hero-heading">Nutritious food solutions for <span class="highlight-brand-yellow">everyday needs</span></h1>
		<p class="page-hero-sub">Our product portfolio reflects our commitment to practical nutrition, responsible sourcing, and reliable supply chains across the region.</p>
	</div>
</div>

<!-- INTRO & PHILOSOPHY -->
<section class="section section--white" id="products-intro" aria-labelledby="products-intro-heading" style="padding: 6rem 0 4rem;">
	<div class="container">
		<div class="split-layout" style="gap: 3.5rem; align-items: flex-start;">
			<div class="split-text scroll-reveal" style="flex: 1;">
				<span class="capsule-eyebrow" style="background: var(--color-brand-green-light); color: var(--color-brand-green); margin-bottom: 1rem;">Core Purpose</span>
				<h2 class="team-large-title" id="products-intro-heading" style="margin-top: 0.5rem; font-size: clamp(2rem, 3.5vw, 2.75rem); line-height: 1.15;">
					Food designed with <span class="highlight-brand-yellow">integrity</span> and care
				</h2>
			</div>
			<div class="split-text scroll-reveal scroll-reveal--delay" style="flex: 1.2;">
				<p style="font-size: 1.125rem; line-height: 1.75; color: var(--color-charcoal); margin-bottom: 2rem;">
					We develop and supply food products that respond directly to household needs while meeting institutional requirements for quality, consistency, and safety. Across all categories, we prioritize locally relevant ingredients, appropriate processing, and clarity in product use.
				</p>
				<!-- Icon Sourcing Highlights -->
				<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; margin-top: 2rem;">
					<div>
						<h4 style="font-family: var(--font-headings); font-weight: 700; color: var(--color-near-black); margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
							<span style="color: var(--color-brand-green); font-size: 1.2rem;">✔</span> Traceable Sourcing
						</h4>
						<p style="font-size: 0.9rem; color: var(--color-mid-grey); line-height: 1.5; margin: 0;">Direct connections with structured grower networks in West Africa.</p>
					</div>
					<div>
						<h4 style="font-family: var(--font-headings); font-weight: 700; color: var(--color-near-black); margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
							<span style="color: var(--color-brand-green); font-size: 1.2rem;">✔</span> Verified Quality
						</h4>
						<p style="font-size: 0.9rem; color: var(--color-mid-grey); line-height: 1.5; margin: 0;">Rigorously tested to ensure strict safety and nutrient guidelines.</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- PRODUCT CATEGORY CARDS -->
<section class="section section--sage" id="product-categories" aria-labelledby="product-categories-heading" style="padding: 6rem 0;">
	<div class="container">
		<div class="section-intro section-intro--centered scroll-reveal" style="margin-bottom: 4rem;">
			<span class="capsule-eyebrow" style="background: rgba(26,92,42,0.06); color: var(--color-brand-green);">Product Categories</span>
			<h2 class="team-large-title" id="product-categories-heading" style="margin-top: 0.75rem;">
				Three Focused <span class="highlight-brand-yellow">Specialties</span>
			</h2>
		</div>

		<div class="product-cards-grid" style="gap: 2rem;">
			<!-- Category 1 -->
			<a href="<?php echo esc_url( home_url( '/our-products/fortified-value-added-foods/' ) ); ?>" class="product-card scroll-reveal-stagger" id="cat-card-fortified" style="border-radius: 20px; overflow: hidden; box-shadow: var(--shadow-card); background: var(--color-bg-white); border: 1px solid var(--color-border); display: flex; flex-direction: column;">
				<div class="product-card-image" style="aspect-ratio: 16/10; overflow: hidden; position: relative;">
					<div class="product-card-img-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/hero-creal-porridge.jpg' ); ?>'); background-size: cover; background-position: center; height: 100%; transition: transform 0.5s ease;"></div>
					<div style="position: absolute; bottom: 12px; left: 12px; background: rgba(17, 52, 28, 0.95); color: var(--color-brand-gold); font-size: 0.725rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; padding: 0.35rem 0.75rem; border-radius: 99px; backdrop-filter: blur(4px);">Nutritious Staples</div>
				</div>
				<div class="product-card-body" style="padding: 2.25rem; flex: 1; display: flex; flex-direction: column; gap: 0.75rem;">
					<h3 class="product-card-title" style="font-size: 1.25rem; font-weight: 800; color: var(--color-near-black); margin: 0;">Fortified &amp; Value-Added Foods</h3>
					<p class="product-card-desc" style="font-size: 0.925rem; color: var(--color-charcoal); line-height: 1.6; margin: 0; flex: 1;">Nutrition-focused food products developed to address dietary gaps through affordable, locally appropriate solutions. This category includes fortified staples designed for households and institutional feeding programmes.</p>
					<div class="partner-framework-btn" style="margin-top: 1.25rem;">
						<span class="btn-pill-label" style="font-size: 0.85rem; padding: 0.65rem 1.5rem;">Explore Category</span>
						<span class="btn-circle-arrow" style="width: 38px; height: 38px;">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width: 14px; height: 14px;">
								<line x1="7" y1="17" x2="17" y2="7"></line>
								<polyline points="7 7 17 7 17 17"></polyline>
							</svg>
						</span>
					</div>
				</div>
			</a>

			<!-- Category 2 -->
			<a href="<?php echo esc_url( home_url( '/our-products/nuts-kernels/' ) ); ?>" class="product-card scroll-reveal-stagger" id="cat-card-nuts" style="border-radius: 20px; overflow: hidden; box-shadow: var(--shadow-card); background: var(--color-bg-white); border: 1px solid var(--color-border); display: flex; flex-direction: column;">
				<div class="product-card-image" style="aspect-ratio: 16/10; overflow: hidden; position: relative;">
					<div class="product-card-img-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/hero-nuts-sorting.jpg' ); ?>'); background-size: cover; background-position: center; height: 100%; transition: transform 0.5s ease;"></div>
					<div style="position: absolute; bottom: 12px; left: 12px; background: rgba(17, 52, 28, 0.95); color: var(--color-brand-gold); font-size: 0.725rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; padding: 0.35rem 0.75rem; border-radius: 99px; backdrop-filter: blur(4px);">High Quality Export</div>
				</div>
				<div class="product-card-body" style="padding: 2.25rem; flex: 1; display: flex; flex-direction: column; gap: 0.75rem;">
					<h3 class="product-card-title" style="font-size: 1.25rem; font-weight: 800; color: var(--color-near-black); margin: 0;">Nuts &amp; Kernels</h3>
					<p class="product-card-desc" style="font-size: 0.925rem; color: var(--color-charcoal); line-height: 1.6; margin: 0; flex: 1;">Cashew nuts and shea nuts sourced through organised smallholder networks across Ghana and neighbouring West African countries. Our approach emphasises traceability, quality requirements, and farmer participation.</p>
					<div class="partner-framework-btn" style="margin-top: 1.25rem;">
						<span class="btn-pill-label" style="font-size: 0.85rem; padding: 0.65rem 1.5rem;">Explore Category</span>
						<span class="btn-circle-arrow" style="width: 38px; height: 38px;">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width: 14px; height: 14px;">
								<line x1="7" y1="17" x2="17" y2="7"></line>
								<polyline points="7 7 17 7 17 17"></polyline>
							</svg>
						</span>
					</div>
				</div>
			</a>

			<!-- Category 3 -->
			<a href="<?php echo esc_url( home_url( '/our-products/grains-seeds/' ) ); ?>" class="product-card scroll-reveal-stagger" id="cat-card-grains" style="border-radius: 20px; overflow: hidden; box-shadow: var(--shadow-card); background: var(--color-bg-white); border: 1px solid var(--color-border); display: flex; flex-direction: column;">
				<div class="product-card-image" style="aspect-ratio: 16/10; overflow: hidden; position: relative;">
					<div class="product-card-img-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/hero-farmland-savannah.jpg' ); ?>'); background-size: cover; background-position: center; height: 100%; transition: transform 0.5s ease;"></div>
					<div style="position: absolute; bottom: 12px; left: 12px; background: rgba(17, 52, 28, 0.95); color: var(--color-brand-gold); font-size: 0.725rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; padding: 0.35rem 0.75rem; border-radius: 99px; backdrop-filter: blur(4px);">Bulk Aggregation</div>
				</div>
				<div class="product-card-body" style="padding: 2.25rem; flex: 1; display: flex; flex-direction: column; gap: 0.75rem;">
					<h3 class="product-card-title" style="font-size: 1.25rem; font-weight: 800; color: var(--color-near-black); margin: 0;">Grains &amp; Seeds</h3>
					<p class="product-card-desc" style="font-size: 0.925rem; color: var(--color-charcoal); line-height: 1.6; margin: 0; flex: 1;">Staple grains supplied for household consumption, institutional use, and food processing. Products are aggregated locally and selected to meet volume, quality, and rigorous handling standards.</p>
					<div class="partner-framework-btn" style="margin-top: 1.25rem;">
						<span class="btn-pill-label" style="font-size: 0.85rem; padding: 0.65rem 1.5rem;">Explore Category</span>
						<span class="btn-circle-arrow" style="width: 38px; height: 38px;">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width: 14px; height: 14px;">
								<line x1="7" y1="17" x2="17" y2="7"></line>
								<polyline points="7 7 17 7 17 17"></polyline>
							</svg>
						</span>
					</div>
				</div>
			</a>
		</div>
	</div>
</section>

<!-- QUALITY SIGNAL -->
<section class="section section--white" id="products-quality" aria-labelledby="products-quality-heading" style="padding: 6rem 0;">
	<div class="container split-layout" style="gap: 4rem;">
		<div class="split-text scroll-reveal">
			<span class="capsule-eyebrow" style="background: var(--color-brand-green-light); color: var(--color-brand-green); margin-bottom: 1rem;">Quality Standards</span>
			<h2 class="team-large-title" id="products-quality-heading" style="margin-top: 0.5rem; font-size: clamp(2rem, 3.5vw, 2.75rem);">
				Quality across <span class="highlight-brand-yellow">every category</span>
			</h2>
			<p style="margin-top: 1.25rem; font-size: 1.05rem; line-height: 1.7; color: var(--color-charcoal);">Across all product categories, Tropical AgriFoods applies defined sourcing, handling, and processing standards designed to ensure food safety, consistency, and reliability.</p>
			<p style="font-size: 1.05rem; line-height: 1.7; color: var(--color-charcoal); margin-bottom: 2.5rem;">Our quality processes are informed by recognized food standards and adapted to local production realities, supporting confidence among households, distributors, and institutional partners.</p>
			<a href="<?php echo esc_url( home_url( '/quality-safety/' ) ); ?>" class="btn btn-outline-green" style="border-radius: 99px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 0.875rem 2rem;">Quality &amp; Safety</a>
		</div>
		<div class="split-visual scroll-reveal scroll-reveal--delay">
			<div class="split-image-frame" style="border-radius: 28px; overflow: hidden; box-shadow: 0 28px 64px rgba(26,92,42,0.12);">
				<div class="split-image-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/hero-nuts-sorting.jpg' ); ?>'); aspect-ratio: 4/3; background-size: cover; background-position: center;" role="img" aria-label="Handling and inspection of food products"></div>
			</div>
		</div>
	</div>
</section>

<!-- LINK TO BUSINESS -->
<section class="cta-strip section--dark" aria-label="Business links">
	<div class="container cta-strip-inner scroll-reveal">
		<p class="cta-strip-heading" style="font-size: 1.125rem; font-weight: 400; max-width: 640px;">
			For distributors, institutions, and bulk buyers seeking product specifications or structured supply arrangements, further information is available in our business sections.
		</p>
		<div class="cta-strip-buttons">
			<a href="<?php echo esc_url( home_url( '/for-business/distributors/' ) ); ?>" class="btn btn-gold" style="border-radius: 99px; padding: 0.8rem 2rem;">For Distributors</a>
			<a href="<?php echo esc_url( home_url( '/for-business/institutions-programmes/' ) ); ?>" class="btn btn-outline-white" style="border-radius: 99px; padding: 0.8rem 2rem;">For Institutions</a>
		</div>
	</div>
</section>

</main>
<?php get_footer(); ?>
