<?php
/**
 * Template Name: Terms of Use
 * Page template for the Terms of Use — Tropical AgriFoods Ltd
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
			<span class="page-hero-eyebrow">Trust &amp; Legal</span>
			<h1 class="page-hero-heading">Terms of <span class="highlight-brand-yellow">Use</span></h1>
			<p class="page-hero-sub">
				Please read these Terms of Use carefully before accessing or using the website of Tropical AgriFoods Ltd.
			</p>
		</div>
	</div>

	<!-- ==========================================
	     LEGAL CONTENT SECTION
	     ========================================== -->
	<section class="section section--white" id="terms-content" aria-labelledby="terms-heading">
		<div class="container" style="max-width: var(--container-tight);">
			<div class="scroll-reveal">
				<h2 class="screen-reader-text" id="terms-heading">Terms of Use Details</h2>
				
				<h3 class="legal-subtitle">Website use</h3>
				<p class="legal-paragraph">
					By accessing or using this website, you agree to these Terms of Use. If you do not agree, please discontinue use of the site.
				</p>

				<h3 class="legal-subtitle" style="margin-top: var(--space-lg);">Content ownership</h3>
				<p class="legal-paragraph">
					All content on this website, including text, images, logos and branding, is the property of Tropical AgriFoods LTD unless otherwise stated. Content may not be reproduced or used for commercial purposes without written permission.
				</p>

				<h3 class="legal-subtitle" style="margin-top: var(--space-lg);">Information disclaimer</h3>
				<p class="legal-paragraph">
					Information provided on this website is for general informational purposes only. While we endeavour to keep content accurate and up to date, we make no warranties regarding completeness or suitability for a specific purpose.
				</p>

				<h3 class="legal-subtitle" style="margin-top: var(--space-lg);">Product information</h3>
				<p class="legal-paragraph">
					All product descriptions, nutrition information and usage guidance relate to food products and do not constitute medical, therapeutic or nutritional advice. Products are not intended to diagnose, treat or prevent disease.
				</p>

				<h3 class="legal-subtitle" style="margin-top: var(--space-lg);">Limitation of liability</h3>
				<p class="legal-paragraph">
					Tropical AgriFoods LTD shall not be liable for any loss or damage arising from reliance on information contained on this website.
				</p>

				<h3 class="legal-subtitle" style="margin-top: var(--space-lg);">External links</h3>
				<p class="legal-paragraph">
					This website may include links to third-party websites for convenience. Tropical AgriFoods LTD is not responsible for the content or privacy practices of external sites.
				</p>

				<h3 class="legal-subtitle" style="margin-top: var(--space-lg);">Governing law</h3>
				<p class="legal-paragraph">
					These Terms of Use are governed by the laws of the Republic of Ghana.
				</p>

				<h3 class="legal-subtitle" style="margin-top: var(--space-lg);">Contact</h3>
				<p class="legal-paragraph">
					For questions related to these Terms: <a href="mailto:info@tropicalagrifoods.com">info@tropicalagrifoods.com</a>
				</p>
			</div>
		</div>
	</section>

</main>

<style>
/* CSS Styles for Legal / Terms Pages */
.legal-subtitle {
	font-family: var(--font-headings);
	font-size: var(--type-h3);
	color: var(--color-near-black);
	margin-bottom: var(--space-xs);
}

.legal-paragraph {
	color: var(--color-charcoal);
	line-height: var(--lh-loose);
	margin-bottom: var(--space-md);
}
</style>

<?php get_footer(); ?>
