<?php
/**
 * Template Name: Contact
 * Page template for the Contact Us page.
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
	     HERO SECTION
	     ========================================== -->
	<div class="page-hero" style="text-align: center; padding-bottom: 2rem;">
		<div class="container">
			<span class="page-hero-eyebrow" style="margin-left: auto; margin-right: auto;">Contact Us</span>
			<h1 class="page-hero-heading">Let's <span class="highlight-brand-yellow">Connect</span></h1>
			<p class="page-hero-sub" style="margin-left: auto; margin-right: auto;">
				We look forward to learning about your sourcing needs and business goals.
			</p>
		</div>
	</div>

	<!-- ==========================================
	     INFO STRIP
	     ========================================== -->
	<section class="section" style="padding-top: 0; padding-bottom: 3rem;">
		<div class="container">
			<div class="contact-info-strip scroll-reveal">
				
				<!-- Location -->
				<div class="contact-info-item">
					<div class="contact-info-icon">
						<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
							<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
						</svg>
					</div>
					<div class="contact-info-text">
						<span class="contact-info-label">Tamale, Ghana</span>
						<span class="contact-info-value">Plot No. 14, Industrial Area TL 3035</span>
					</div>
				</div>

				<!-- Phone -->
				<div class="contact-info-item">
					<div class="contact-info-icon">
						<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.896-1.596-5.496-4.196-7.092-7.092l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
						</svg>
					</div>
					<div class="contact-info-text">
						<span class="contact-info-label">Our Phone</span>
						<a href="tel:+233372099338" class="contact-info-value" style="text-decoration: none; color: inherit;">+233 (0) 372 099 338</a>
					</div>
				</div>

				<!-- Email -->
				<div class="contact-info-item">
					<div class="contact-info-icon">
						<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
						</svg>
					</div>
					<div class="contact-info-text">
						<span class="contact-info-label">Our Email</span>
						<a href="mailto:info@tropicalagrifoods.com" class="contact-info-value" style="text-decoration: none; color: inherit;">info@tropicalagrifoods.com</a>
					</div>
				</div>

			</div>
		</div>
	</section>

	<!-- ==========================================
	     SPLIT HERO (Replaces Form)
	     ========================================== -->
	<section class="section section--white" style="padding-top: 0;">
		<div class="container">
			<div class="contact-split-wrapper scroll-reveal">
				
				<!-- Left: Contact Details -->
				<div class="contact-split-content">
					<span class="office-eyebrow" style="border-color: var(--color-brand-gold); color: var(--color-brand-green-deep);">Contact Us</span>
					<h2 class="office-title" style="color: var(--color-brand-green-deep); margin-bottom: 1rem;">Get in Touch</h2>
					<p style="font-family: var(--font-body); font-size: 1.05rem; color: var(--color-charcoal); line-height: 1.6; max-width: 450px;">
						Have a question about our supply capabilities or looking to partner? Reach out directly to the relevant department below and our team will respond within one business day.
					</p>

					<div class="contact-dept-list">
						<!-- Commercial -->
						<div class="contact-dept-item">
							<h3 class="contact-dept-title">Commercial &amp; Wholesale Supply</h3>
							<p class="contact-dept-desc">For distributors, wholesalers, and bulk sourcing of grains, seeds, nuts, and kernels.</p>
							<a href="mailto:commercial@tropicalagrifoods.com" class="btn btn-outline-dark" style="border-radius: 99px; font-size: 0.85rem; padding: 0.6rem 1.2rem;">Email Commercial Team</a>
						</div>
						<!-- Institutional -->
						<div class="contact-dept-item">
							<h3 class="contact-dept-title">Institutional Partnerships</h3>
							<p class="contact-dept-desc">For NGOs, school feeding programmes, and government supply contracts of fortified foods.</p>
							<a href="mailto:partnerships@tropicalagrifoods.com" class="btn btn-outline-dark" style="border-radius: 99px; font-size: 0.85rem; padding: 0.6rem 1.2rem;">Email Institutional Team</a>
						</div>
					</div>
				</div>

				<!-- Right: Image -->
				<div class="contact-split-image" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/hero-family-morning.jpg' ); ?>');">
					<div class="contact-pill-float">
						<div class="contact-pill-icon">
							<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
								<path fill-rule="evenodd" d="M1.5 4.5a3 3 0 013-3h1.372c.86 0 1.61.586 1.819 1.42l1.105 4.423a1.875 1.875 0 01-.694 1.955l-1.293.97c-.135.101-.164.249-.126.352a11.285 11.285 0 006.697 6.697c.103.038.25.009.352-.126l.97-1.293a1.875 1.875 0 011.955-.694l4.423 1.105c.834.209 1.42.959 1.42 1.82V19.5a3 3 0 01-3 3h-2.25C8.552 22.5 1.5 15.448 1.5 6.75V4.5z" clip-rule="evenodd" />
							</svg>
						</div>
						<div class="contact-pill-text">
							Call us at +233 (0) 372 099 338 for urgent enquiries. We are open Monday to Friday, 8am to 5pm.
						</div>
					</div>
				</div>

			</div>
		</div>
	</section>

	<!-- ==========================================
	     OFFICE LOCATIONS
	     ========================================== -->
	<section class="section section--white">
		<div class="container">
			<h2 style="font-family: var(--font-headings); font-size: 2rem; font-weight: 800; color: var(--color-brand-green-deep); margin-bottom: 2rem;" class="scroll-reveal">Office Locations</h2>
			
			<div class="office-locations-grid">
				
				<!-- HQ -->
				<div class="office-card office-card--hq scroll-reveal-stagger">
					<span class="office-eyebrow">Headquarters</span>
					<h3 class="office-title">Tropical AgriFoods Ltd</h3>
					
					<div class="office-address">
						Plot No. 14, Industrial Area<br>
						TL 3035, Tamale, Ghana
					</div>
					
					<a href="https://maps.app.goo.gl/Q7iSPNwYzc9MCoga6" target="_blank" rel="noopener noreferrer" class="office-link">
						Get direction
						<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
						</svg>
					</a>

					<!-- Decorative Arrow -->
					<svg class="office-arrow-bg" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
						<path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
					</svg>
				</div>

				<!-- Branch -->
				<div class="office-card office-card--branch scroll-reveal-stagger">
					<span class="office-eyebrow">Office</span>
					<h3 class="office-title">Accra</h3>
					
					<div class="office-address">
						Greater Accra<br>
						94QP+J25, pasara Road
					</div>
					<div class="office-phone">
						<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;color:var(--color-brand-green-deep);">
							<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.896-1.596-5.496-4.196-7.092-7.092l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
						</svg>
						+233 (0) 372 099 338
					</div>
					
					<a href="https://maps.google.com/?q=Accra,Ghana" target="_blank" rel="noopener noreferrer" class="office-link">
						Get direction
						<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
						</svg>
					</a>
				</div>

			</div>

			<!-- Bottom Grid -->
			<div class="partner-grid scroll-reveal">
				<div class="partner-image-card" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/hero-nuts-sorting.jpg' ); ?>');" role="img" aria-label="Workers sorting grain">
				</div>

				<div class="partner-cta-card">
					<span class="office-eyebrow">Partner Today</span>
					<h3 class="partner-cta-title">Schedule a Free Call at Your Preferred Time</h3>
					<a href="mailto:info@tropicalagrifoods.com?subject=Schedule%20a%20Call" class="btn">
						Call Us Today
						<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
						</svg>
					</a>
				</div>
			</div>

		</div>
	</section>

</main>

<?php get_footer(); ?>
