<?php
/**
 * Template Name: Privacy Notice
 * Page template for the Privacy Notice — Tropical AgriFoods Ltd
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
			<h1 class="page-hero-heading">Privacy <span class="highlight-brand-yellow">Notice</span></h1>
			<p class="page-hero-sub">
				Tropical AgriFoods Ltd respects your privacy and is committed to protecting any personal information you share with us.
			</p>
		</div>
	</div>

	<!-- ==========================================
	     LEGAL CONTENT SECTION
	     ========================================== -->
	<section class="section section--white" id="privacy-content" aria-labelledby="privacy-heading">
		<div class="container" style="max-width: var(--container-tight);">
			<div class="scroll-reveal">
				<h2 class="screen-reader-text" id="privacy-heading">Privacy Notice Details</h2>
				
				<h3 class="legal-subtitle">Our commitment to privacy</h3>
				<p class="legal-paragraph">
					This Privacy Notice explains how we collect, use and protect personal data when you visit our website or engage with us.
				</p>

				<h3 class="legal-subtitle" style="margin-top: var(--space-lg);">Information we collect</h3>
				<p class="legal-paragraph">
					We may collect personal information including:
				</p>
				<ul class="legal-list">
					<li>Name</li>
					<li>Email address</li>
					<li>Phone number</li>
					<li>Organisation name (where applicable)</li>
					<li>Any information you submit through our contact or enquiry forms</li>
				</ul>
				<p class="legal-paragraph">
					We do not knowingly collect personal data from children.
				</p>

				<h3 class="legal-subtitle" style="margin-top: var(--space-lg);">How we use your information</h3>
				<p class="legal-paragraph">
					We use your information solely to:
				</p>
				<ul class="legal-list">
					<li>Respond to enquiries and requests</li>
					<li>Engage distributors, institutions and partners</li>
					<li>Provide requested information or documentation</li>
					<li>Improve our communications and services</li>
				</ul>
				<p class="legal-paragraph">
					We do not sell or trade personal information.
				</p>

				<h3 class="legal-subtitle" style="margin-top: var(--space-lg);">Data protection &amp; security</h3>
				<p class="legal-paragraph">
					We apply reasonable technical and organisational measures to protect your personal data from unauthorised access, misuse or disclosure. Access to personal information is limited to authorised personnel only.
				</p>

				<h3 class="legal-subtitle" style="margin-top: var(--space-lg);">Third-party services</h3>
				<p class="legal-paragraph">
					Our website may use secure third-party services for hosting, analytics or email communication. These providers are required to safeguard data in line with applicable laws.
				</p>

				<h3 class="legal-subtitle" style="margin-top: var(--space-lg);">Your rights</h3>
				<p class="legal-paragraph">
					You have the right to:
				</p>
				<ul class="legal-list">
					<li>Request access to your personal data</li>
					<li>Request correction or deletion</li>
					<li>Withdraw consent where applicable</li>
				</ul>
				<p class="legal-paragraph">
					Requests may be sent to: <a href="mailto:info@tropicalagrifoods.com">info@tropicalagrifoods.com</a>
				</p>

				<h3 class="legal-subtitle" style="margin-top: var(--space-lg);">Changes to this notice</h3>
				<p class="legal-paragraph">
					We may update this Privacy Notice periodically to reflect changes in legal or operational requirements. Updates will be published on this page.
				</p>

				<h3 class="legal-subtitle" style="margin-top: var(--space-lg);">Contact details</h3>
				<p class="legal-paragraph" style="line-height: var(--lh-loose);">
					<strong>Tropical AgriFoods LTD</strong><br>
					SU441 Jisonayili Road<br>
					GPS: NS-159-6998<br>
					P.O. Box TL 3035, Tamale, Ghana<br>
					Tel: +233(0)372 099 338<br>
					Email: <a href="mailto:info@tropicalagrifoods.com">info@tropicalagrifoods.com</a>
				</p>
			</div>
		</div>
	</section>

</main>

<style>
/* CSS Styles for Legal / Privacy Pages */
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

.legal-list {
	list-style: disc;
	margin-left: var(--space-md);
	margin-bottom: var(--space-md);
	color: var(--color-charcoal);
	line-height: var(--lh-loose);
}
</style>

<?php get_footer(); ?>
