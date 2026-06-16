<?php
/**
 * Template Name: Nutrition & Product Information
 * Page template for Nutrition & Product Info — Tropical AgriFoods Ltd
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
	<div class="page-hero" style="text-align: center;">
		<div class="container">
			<span class="page-hero-eyebrow" style="margin-left: auto; margin-right: auto;">Trust &amp; Governance</span>
			<h1 class="page-hero-heading" style="max-width: 800px; margin-left: auto; margin-right: auto;">
				Nutrition &amp; Product <span class="highlight-brand-yellow">Information</span>
			</h1>
			<p class="page-hero-sub" style="margin-left: auto; margin-right: auto; max-width: 640px;">
				At Tropical AgriFoods, we believe trust in food begins with clarity. This section provides factual, accessible information about our products, nutrition approach, and standards.
			</p>
		</div>
	</div>

	<!-- ==========================================
	     NUTRITION APPROACH — 3 Pillar Cards
	     ========================================== -->
	<section class="section section--white" style="padding-top: 0;">
		<div class="container">
			<div class="text-center scroll-reveal" style="text-align: center;">
				<span class="section-eyebrow" style="margin-left: auto; margin-right: auto;">Approach</span>
				<h2 class="section-heading">Our nutrition approach</h2>
				<p style="max-width: 640px; margin: 0 auto; color: var(--color-charcoal);">Our nutrition-focused products are designed to respond to everyday dietary needs while remaining affordable, practical and locally appropriate.</p>
			</div>

			<div class="nutrition-pillars-grid">

				<div class="nutrition-pillar-card scroll-reveal-stagger">
					<div class="nutrition-pillar-num">01</div>
					<h3>National Frameworks</h3>
					<p>Developed in line with Ghana's recognised nutritional guidelines, OBASIMA standards, and the national food fortification programme to ensure products meet local population needs.</p>
				</div>

				<div class="nutrition-pillar-card scroll-reveal-stagger">
					<div class="nutrition-pillar-num">02</div>
					<h3>Research-Informed</h3>
					<p>Informed by collaboration with research and public health institutions to ensure fortification levels are evidence-based and correctly target prevalent micronutrient deficiencies in our region.</p>
				</div>

				<div class="nutrition-pillar-card scroll-reveal-stagger">
					<div class="nutrition-pillar-num">03</div>
					<h3>Locally Suited</h3>
					<p>Designed around local preparation methods, consumption habits, and taste preferences so that nutritional benefits reach people through food they already enjoy every day.</p>
				</div>

			</div>

			<div style="text-align: center; margin-top: 2rem;" class="scroll-reveal">
				<div class="nutrition-disclaimer-chip">
					<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
						<path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
					</svg>
					Our products are food products and are not intended to diagnose, treat, or prevent any disease.
				</div>
			</div>
		</div>
	</section>

	<!-- ==========================================
	     PRODUCT SPEC CARDS + DOWNLOADS
	     ========================================== -->
	<section class="section section--sage">
		<div class="container">
			<div class="text-center scroll-reveal" style="text-align: center; margin-bottom: 1rem;">
				<span class="section-eyebrow" style="margin-left: auto; margin-right: auto;">Downloads</span>
				<h2 class="section-heading">Product sheets &amp; specifications</h2>
				<p style="max-width: 600px; margin: 0 auto; color: var(--color-charcoal);">We provide detailed information to support distribution, institutional sourcing and programme planning.</p>
			</div>

			<div class="nutrition-spec-grid">

				<!-- C-REAL -->
				<div class="nutrition-spec-card scroll-reveal-stagger">
					<div class="nutrition-spec-card-header">
						<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" d="M12 3v17.25m0 0c-1.472 0-2.882.265-4.185.75M12 20.25c1.472 0 2.882.265 4.185.75M18.75 4.97A48.416 48.416 0 0012 4.5c-2.291 0-4.545.16-6.75.47m13.5 0c1.01.143 2.01.317 3 .52m-3-.52l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.988 5.988 0 01-2.031.352 5.988 5.988 0 01-2.031-.352c-.483-.174-.711-.703-.59-1.202L18.75 4.97zm-16.5.52c.99-.203 1.99-.377 3-.52m0 0l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.989 5.989 0 01-2.031.352 5.989 5.989 0 01-2.031-.352c-.483-.174-.711-.703-.59-1.202L5.25 5.49z" />
						</svg>
						<h3>C-REAL® Porridge</h3>
					</div>
					<div class="nutrition-spec-card-body">
						<p>Complete composition, mixing instructions, fortification levels, micronutrient profiles, and recommended serving guidelines for households, schools and institutions.</p>
						<div class="nutrition-spec-tags">
							<span class="nutrition-spec-tag">Fortified Cereal</span>
							<span class="nutrition-spec-tag">Micronutrients</span>
							<span class="nutrition-spec-tag">OBASIMA-Aligned</span>
						</div>
						<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="nutrition-spec-btn">
							Request Spec Sheet
							<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
								<path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
							</svg>
						</a>
					</div>
				</div>

				<!-- Fortified Overview -->
				<div class="nutrition-spec-card scroll-reveal-stagger">
					<div class="nutrition-spec-card-header">
						<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
						</svg>
						<h3>Fortified Foods Overview</h3>
					</div>
					<div class="nutrition-spec-card-body">
						<p>A general overview of our value-added and fortified product portfolio, including collaborative frameworks, governance, and how our products align with nutrition programmes.</p>
						<div class="nutrition-spec-tags">
							<span class="nutrition-spec-tag">Value-Added</span>
							<span class="nutrition-spec-tag">Portfolio</span>
							<span class="nutrition-spec-tag">Frameworks</span>
						</div>
						<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="nutrition-spec-btn">
							Request Overview
							<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
								<path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
							</svg>
						</a>
					</div>
				</div>

				<!-- Staple Raw Materials -->
				<div class="nutrition-spec-card scroll-reveal-stagger">
					<div class="nutrition-spec-card-header">
						<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" d="M6.429 9.75L2.25 12l4.179 2.25m0-4.5l5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0l4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0l-5.571 3-5.571-3" />
						</svg>
						<h3>Staple Raw Materials</h3>
					</div>
					<div class="nutrition-spec-card-body">
						<p>Volume, sourcing coordinates, moisture specifications, aflatoxin testing protocols, and handling logs for our Grains, Seeds, Nuts &amp; Kernels product lines.</p>
						<div class="nutrition-spec-tags">
							<span class="nutrition-spec-tag">Grains</span>
							<span class="nutrition-spec-tag">Nuts &amp; Seeds</span>
							<span class="nutrition-spec-tag">Moisture Specs</span>
						</div>
						<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="nutrition-spec-btn">
							Request Specifications
							<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
								<path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
							</svg>
						</a>
					</div>
				</div>

			</div>
		</div>
	</section>

	<!-- ==========================================
	     INSTITUTIONAL GUIDANCE
	     ========================================== -->
	<section class="section section--white">
		<div class="container split-layout split-layout--reverse">

			<div class="split-visual scroll-reveal">
				<div class="split-image-frame" style="height: 100%;">
					<div class="split-image-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/hero-farmland-savannah.jpg' ); ?>'); border-radius: 16px; min-height: 480px;" role="img" aria-label="Agricultural storage context"></div>
				</div>
			</div>

			<div class="split-text scroll-reveal scroll-reveal--delay">
				<span class="section-eyebrow">Institutional Use</span>
				<h2 class="section-heading">Guidance for institutions &amp; programmes</h2>
				<p style="margin-bottom: 1.5rem;">For schools, NGOs, public institutions and bulk buyers, we provide tailored guidance that supports transparent procurement and responsible programme design.</p>

				<div class="nutrition-guidance-list">

					<div class="nutrition-guidance-row">
						<div class="nutrition-guidance-icon">
							<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
								<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
							</svg>
						</div>
						<div class="nutrition-guidance-text">
							<h4>Product Suitability Notes</h4>
							<p>Guidance on which product formats and volumes are most suitable for your programme's beneficiary profile and meal requirements.</p>
						</div>
					</div>

					<div class="nutrition-guidance-row">
						<div class="nutrition-guidance-icon">
							<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
								<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
							</svg>
						</div>
						<div class="nutrition-guidance-text">
							<h4>Preparation &amp; Storage Guidance</h4>
							<p>Clear, practical instructions for bulk preparation in institutional kitchens and correct storage conditions to maintain nutritional integrity.</p>
						</div>
					</div>

					<div class="nutrition-guidance-row">
						<div class="nutrition-guidance-icon">
							<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
								<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
							</svg>
						</div>
						<div class="nutrition-guidance-text">
							<h4>Supply &amp; Engagement Documentation</h4>
							<p>Full procurement documentation including delivery notes, compliance certificates, and programme supply records available on request.</p>
						</div>
					</div>

				</div>
			</div>

		</div>
	</section>

	<!-- ==========================================
	     USING THIS INFORMATION
	     ========================================== -->
	<section class="section section--sage" style="padding-bottom: 5rem;">
		<div class="container">
			<div class="nutrition-usage-block scroll-reveal">
				<div class="nutrition-usage-icon">
					<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
						<path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
					</svg>
				</div>
				<div class="nutrition-usage-text">
					<h3>Using this information</h3>
					<p>All documents are provided for reference and planning purposes. Availability may vary by market and product. For tailored documentation, specific batch records, or clarification on any specification, please contact our commercial team directly — we aim to respond within one business day.</p>
				</div>
				<div style="flex-shrink: 0;">
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn" style="border-radius: 99px; padding: 1rem 2rem; white-space: nowrap;">
						Contact Our Team
					</a>
				</div>
			</div>
		</div>
	</section>

</main>

<?php get_footer(); ?>
