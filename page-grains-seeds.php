<?php
/**
 * Template Name: Grains & Seeds
 * Page template for Grains & Seeds category — Tropical AgriFoods Ltd
 *
 * @package Tropical_Agrifoods
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main" role="main">

	<!-- ==========================================
	     PAGE HERO
	     ========================================== -->
	<div class="page-hero">
		<div class="container">
			<span class="page-hero-eyebrow">Product Category</span>
			<h1 class="page-hero-heading">Staple crops that underpin <span class="highlight-brand-yellow">everyday food systems</span></h1>
			<p class="page-hero-sub">
				Tropical AgriFoods supports and coordinates supply chains for staple food systems that form the foundation of everyday diets across Ghana and the wider West African region.
			</p>
		</div>
	</div>

	<!-- ==========================================
	     SECTION 1: SOURCING & AGGREGATION
	     ========================================== -->
	<section class="section section--white" id="grains-sourcing" aria-labelledby="sourcing-heading">
		<div class="container split-layout">
			<div class="split-text scroll-reveal">
				<span class="section-eyebrow">Supply Operations</span>
				<h2 class="section-heading" id="sourcing-heading">Structured sourcing and aggregation</h2>
				<p>
					Products in this category are sourced through organised smallholder networks and centralised farmgate markets, aligned with defined aggregation and quality management practices.
				</p>
				<p>
					This approach supports consistency of supply, improved handling and clearer coordination between producers, aggregators and buyers.
				</p>

				<div class="grains-info-pill-grid">
					<div class="grains-info-pill">
						<h4>Smallholder Networks</h4>
						<p>Partnering with farmer groups across crop zones.</p>
					</div>
					<div class="grains-info-pill">
						<h4>Farmgate Markets</h4>
						<p>Centralized aggregation hubs for cleaner trade.</p>
					</div>
					<div class="grains-info-pill">
						<h4>Supply Consistency</h4>
						<p>Minimizing seasonal supply chain bottlenecks.</p>
					</div>
				</div>
			</div>
			<div class="split-visual scroll-reveal scroll-reveal--delay">
				<div class="split-image-frame">
					<div class="split-image-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/hero-farmland-savannah.jpg' ); ?>');" role="img" aria-label="Earthy tones showing grain sacks or storage context"></div>
				</div>
			</div>
		</div>
	</section>

	<!-- ==========================================
	     SECTION 2: KEY PRODUCTS
	     ========================================== -->
	<section class="section section--sage" id="grains-products" aria-labelledby="products-list-heading">
		<div class="container">
			<div class="section-intro section-intro--centered scroll-reveal">
				<span class="section-eyebrow">Our Portfolio</span>
				<h2 class="section-heading" id="products-list-heading">Key products in this category</h2>
				<p class="section-lead" style="max-width: 620px; margin-left: auto; margin-right: auto;">
					We supply quality-grade bulk grains and seeds suited for direct processing, institutional nutrition programs, and wholesale distribution channels.
				</p>
			</div>

			<div class="grains-grid">
				<!-- Maize -->
				<div class="grains-card scroll-reveal-stagger">
					<div class="grains-card-image-wrapper">
						<div class="grains-card-image" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/hero-farmland-savannah.jpg' ); ?>');" role="img" aria-label="Maize grains drying in natural light"></div>
						<div class="grains-card-image-overlay"></div>
						<span class="grains-card-badge">Staple Feed &amp; Food</span>
					</div>
					<div class="grains-card-content">
						<h3 class="grains-card-title">Maize</h3>
						<p class="grains-card-description">
							Maize is a core staple crop across Ghana and neighbouring countries. We supply maize suited to household consumption, institutional feeding programmes and processing applications, with attention to quality parameters, handling requirements and delivery reliability.
						</p>
					</div>
				</div>

				<!-- Rice -->
				<div class="grains-card scroll-reveal-stagger">
					<div class="grains-card-image-wrapper">
						<div class="grains-card-image" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/hero-family-morning.jpg' ); ?>');" role="img" aria-label="Rice grains in storage context"></div>
						<div class="grains-card-image-overlay"></div>
						<span class="grains-card-badge">Consumer Staple</span>
					</div>
					<div class="grains-card-content">
						<h3 class="grains-card-title">Rice</h3>
						<p class="grains-card-description">
							Rice plays an important role in household diets and organised feeding programmes. Our rice supply focuses on suitability for targeted end uses, supported by structured sourcing and quality-conscious handling practices.
						</p>
					</div>
				</div>

				<!-- Sorghum -->
				<div class="grains-card scroll-reveal-stagger">
					<div class="grains-card-image-wrapper">
						<div class="grains-card-image" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/hero-farmland-savannah.jpg' ); ?>');" role="img" aria-label="Sorghum crop in fields"></div>
						<div class="grains-card-image-overlay"></div>
						<span class="grains-card-badge">Resilient Savannah Grain</span>
					</div>
					<div class="grains-card-content">
						<h3 class="grains-card-title">Sorghum</h3>
						<p class="grains-card-description">
							Sorghum is a resilient crop with long-standing cultural and nutritional relevance across northern Ghana and the savannah belt. Products in this category are supplied with consideration for traditional food use and processing applications.
						</p>
					</div>
				</div>

				<!-- Soybeans -->
				<div class="grains-card scroll-reveal-stagger">
					<div class="grains-card-image-wrapper">
						<div class="grains-card-image" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/hero-nuts-sorting.jpg' ); ?>');" role="img" aria-label="Soybeans in sacks"></div>
						<div class="grains-card-image-overlay"></div>
						<span class="grains-card-badge">Protein Input</span>
					</div>
					<div class="grains-card-content">
						<h3 class="grains-card-title">Soybeans</h3>
						<p class="grains-card-description">
							Soybeans serve as an important protein source and input for value-added food products. Our soybean supply prioritises quality parameters relevant to processing, alongside predictable sourcing arrangements for institutions and industrial users.
						</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ==========================================
	     SECTION 3: QUALITY & HANDLING
	     ========================================== -->
	<section class="section section--white" id="grains-quality" aria-labelledby="quality-heading">
		<div class="container split-layout">
			<div class="split-text scroll-reveal">
				<span class="section-eyebrow">Handling Guidelines</span>
				<h2 class="section-heading" id="quality-heading">Quality &amp; handling considerations</h2>
				<p>
					Across the Grains &amp; Seeds category, we apply consistent handling and aggregation practices to support cleanliness, product integrity and supply reliability.
				</p>
				<p>
					Clear specifications and communication support appropriate storage, transportation and end use across different markets.
				</p>

				<div class="grains-info-pill-grid" style="grid-template-columns: 1fr;">
					<div class="grains-info-pill" style="border-left-color: var(--color-brand-gold);">
						<h4>Strict Quality Protocol</h4>
						<p>From moisture control levels to purity sorting, our teams monitor storage environments to preserve nutritional value and prevent spoilage.</p>
					</div>
				</div>
			</div>
			<div class="split-visual scroll-reveal scroll-reveal--delay">
				<div class="split-image-frame">
					<div class="split-image-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/hero-nuts-sorting.jpg' ); ?>');" role="img" aria-label="Warehouse or storage facility sorting"></div>
				</div>
			</div>
		</div>
	</section>

	<!-- ==========================================
	     SECTION 4: MARKETS SERVED
	     ========================================== -->
	<section class="section section--sage" id="grains-markets" aria-labelledby="markets-heading">
		<div class="container">
			<div class="section-intro section-intro--centered scroll-reveal">
				<span class="section-eyebrow">Distribution Reach</span>
				<h2 class="section-heading" id="markets-heading">Markets we serve</h2>
				<p class="section-lead" style="max-width: 620px; margin-left: auto; margin-right: auto;">
					Our supply network reaches diverse sectors, ensuring staple foods are distributed to where they are needed most.
				</p>
			</div>

			<div class="grains-market-grid">
				<div class="grains-market-card scroll-reveal-stagger">
					<div class="grains-market-icon">
						<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
						</svg>
					</div>
					<h3>Households</h3>
					<p>Supplying essential staples through trusted consumer retail and retail-aggregation networks.</p>
				</div>

				<div class="grains-market-card scroll-reveal-stagger">
					<div class="grains-market-icon">
						<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.57 50.57 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M22.25 9.315a60.36 60.36 0 0 1-.78 6.324M3.75 9.315a60.36 60.36 0 0 0 .78 6.324m17.72 0A60.257 60.257 0 0 0 22.25 12m-17.72 0A60.292 60.292 0 0 1 3.75 12" />
						</svg>
					</div>
					<h3>Schools &amp; Institutions</h3>
					<p>Meeting nutritional requirements for structured, accountable school feeding programs and NGO initiatives.</p>
				</div>

				<div class="grains-market-card scroll-reveal-stagger">
					<div class="grains-market-icon">
						<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75a.75.75 0 0 0 .75.75Z" />
						</svg>
					</div>
					<h3>Traders &amp; Processors</h3>
					<p>Providing bulk raw materials to regional millers, food manufacturers, and grain marketers.</p>
				</div>

				<div class="grains-market-card highlight scroll-reveal-stagger">
					<div class="grains-market-icon">
						<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9s2.015-9 4.5-9m0 0a9.003 9.003 0 0 1 8.716 5.253M12 3a9.003 9.003 0 0 0-8.716 5.253M12 11.25a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z" />
						</svg>
					</div>
					<h3>Regional Scope</h3>
					<p>Expanding throughout Ghana, Burkina Faso, Togo, and Côte d’Ivoire, supported by multilingual (EN/FR) supply teams.</p>
				</div>
			</div>
		</div>
	</section>

	<!-- ==========================================
	     SECTION 5: SYSTEM CONTRIBUTIONS
	     ========================================== -->
	<section class="section section--white" id="grains-systems">
		<div class="container">
			<div class="grains-quote-container scroll-reveal">
				<div class="grains-quote-watermark">“</div>
				<div class="grains-quote-text">
					Staple grains and seeds are central to food security. Through organised sourcing, defined quality practices and reliable supply arrangements, Tropical AgriFoods contributes to food systems that families and institutions can depend on over time.
				</div>
			</div>
		</div>
	</section>

	<!-- ==========================================
	     FINAL CTA STRIP
	     ========================================== -->
	<section class="cta-strip section--dark" aria-label="Final action">
		<div class="container cta-strip-inner scroll-reveal">
			<h2 class="cta-strip-heading">Seeking bulk grains or structured supply?</h2>
			<div class="cta-strip-buttons">
				<a href="<?php echo esc_url( home_url( '/for-business/institutions-programmes/' ) ); ?>" class="btn btn-gold">Institutional Supply</a>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-outline-white">Contact Our Team</a>
			</div>
		</div>
	</section>

</main>

<?php get_footer(); ?>
