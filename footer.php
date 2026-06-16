<?php
/**
 * The footer template — Tropical AgriFoods Ltd
 * Nestle-style multi-column editorial footer.
 *
 * @package Tropical_Agrifoods
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

	<!-- ================================================================
	     SITE FOOTER — Nestle-style editorial footer
	     ================================================================ -->
	<footer id="colophon" class="site-footer" role="contentinfo">

		<!-- Footer Brand Tagline Strip (Nestle pattern: brand anchor above columns) -->
		<div class="footer-tagline-strip">
			<div class="container">
				<div class="footer-tagline-inner">
					<span class="footer-tagline-brand">Tropical AgriFoods Ltd</span>
					<span class="footer-tagline-divider" aria-hidden="true">—</span>
					<span class="footer-tagline-motto">Feeding Families, Empowering Farmers</span>
				</div>
			</div>
		</div>

		<!-- Footer Main Columns -->
		<div class="footer-body">
			<div class="container footer-grid">

				<!-- Col 1: Brand & Mission -->
				<div class="footer-col footer-col--brand">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo-link" aria-label="Tropical AgriFoods — Home">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/agrifoods_logo_small-155_light.png' ); ?>"
						     alt="Tropical AgriFoods Ltd"
						     class="footer-logo-img"
						     width="130" height="auto"
						     loading="lazy">
					</a>
					<p class="footer-mission">
						A Ghana-based food and agri-food company rooted in Northern Ghana, working across food and agricultural value chains to supply nutritious food for families and institutions while strengthening local sourcing.
					</p>
					<p class="footer-hq">
						<strong>Headquarters:</strong> Tamale, Northern Ghana<br>
						<strong>Operations:</strong> Ghana · Burkina Faso · Togo · Côte d'Ivoire
					</p>

					<!-- Region Pills -->
					<div class="footer-regions">
						<span class="footer-region-pill">🇬🇭 Ghana</span>
						<span class="footer-region-pill">🇧🇫 Burkina Faso</span>
						<span class="footer-region-pill">🇹🇬 Togo</span>
						<span class="footer-region-pill">🇨🇮 Côte d'Ivoire</span>
					</div>

					<!-- Social Links -->
					<div class="footer-social">
						<a href="https://linkedin.com" target="_blank" rel="noopener" class="footer-social-link" aria-label="LinkedIn">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
						</a>
						<a href="https://twitter.com" target="_blank" rel="noopener" class="footer-social-link" aria-label="Twitter">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"></path></svg>
						</a>
						<a href="https://facebook.com" target="_blank" rel="noopener" class="footer-social-link" aria-label="Facebook">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
						</a>
					</div>
				</div>

				<!-- Col 2: Our Company Links -->
				<div class="footer-col">
					<h3 class="footer-col-title">Our Company</h3>
					<ul class="footer-links">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
						<li><a href="<?php echo esc_url( home_url( '/our-story/' ) ); ?>">Our Story</a></li>
						<li><a href="<?php echo esc_url( home_url( '/our-impact/' ) ); ?>">Our Impact</a></li>
						<li><a href="<?php echo esc_url( home_url( '/team/' ) ); ?>">Our Team</a></li>
						<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
					</ul>
				</div>

				<!-- Col 3: Our Products -->
				<div class="footer-col">
					<h3 class="footer-col-title">Our Products</h3>
					<ul class="footer-links">
						<li><a href="<?php echo esc_url( home_url( '/our-products/' ) ); ?>">Product Overview</a></li>
						<li><a href="<?php echo esc_url( home_url( '/our-products/fortified-value-added-foods/' ) ); ?>">Fortified &amp; Value-Added Foods</a></li>
						<li><a href="<?php echo esc_url( home_url( '/our-products/fortified-value-added-foods/c-real/' ) ); ?>">C-REAL® Fortified Cereal</a></li>
						<li><a href="<?php echo esc_url( home_url( '/our-products/nuts-kernels/' ) ); ?>">Nuts &amp; Kernels</a></li>
						<li><a href="<?php echo esc_url( home_url( '/our-products/grains-seeds/' ) ); ?>">Grains &amp; Seeds</a></li>
					</ul>
				</div>

				<!-- Col 4: For Business -->
				<div class="footer-col">
					<h3 class="footer-col-title">For Business</h3>
					<ul class="footer-links">
						<li><a href="<?php echo esc_url( home_url( '/for-business/distributors/' ) ); ?>">For Distributors</a></li>
						<li><a href="<?php echo esc_url( home_url( '/for-business/institutions-programmes/' ) ); ?>">For Institutions &amp; Programmes</a></li>
					</ul>

					<h3 class="footer-col-title footer-col-title--spaced">Stay Informed</h3>
					<p class="footer-newsletter-desc">Receive occasional updates from our team.</p>
					<form class="footer-newsletter-form" onsubmit="event.preventDefault(); this.querySelector('.footer-newsletter-thanks').style.display='block'; this.querySelector('.footer-newsletter-fields').style.display='none';">
						<div class="footer-newsletter-fields">
							<label for="footer-email" class="sr-only">Email address</label>
							<input type="email" id="footer-email" placeholder="your@email.com" aria-label="Email address" required>
							<button type="submit" class="footer-newsletter-btn" aria-label="Subscribe">
								<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
									<path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</button>
						</div>
						<p class="footer-newsletter-thanks" style="display:none;" aria-live="polite">Thank you. We'll be in touch.</p>
					</form>
				</div>

			</div><!-- .footer-grid -->
		</div><!-- .footer-body -->

		<!-- Footer Trust Links (Quality, FAQ, Legal) -->
		<div class="footer-trust-strip">
			<div class="container footer-trust-inner">
				<div class="footer-trust-badges">
					<div class="footer-trust-badge">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
						Quality Assured
					</div>
					<div class="footer-trust-badge">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
						Locally Sourced
					</div>
					<div class="footer-trust-badge">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
						Community First
					</div>
				</div>
				<nav class="footer-trust-links" aria-label="Trust and governance links">
					<a href="<?php echo esc_url( home_url( '/quality-safety/' ) ); ?>">Quality &amp; Safety</a>
					<a href="<?php echo esc_url( home_url( '/nutrition-product-information/' ) ); ?>">Nutrition &amp; Product Information</a>
					<a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">FAQ</a>
					<a href="<?php echo esc_url( home_url( '/privacy-notice/' ) ); ?>">Privacy Notice</a>
					<a href="<?php echo esc_url( home_url( '/terms-of-use/' ) ); ?>">Terms of Use</a>
					<a href="<?php echo esc_url( home_url( '/news-updates/' ) ); ?>">News &amp; Updates</a>
				</nav>
				<?php
				// WP admin footer menu (fallback management)
				wp_nav_menu( array(
					'theme_location' => 'menu-footer',
					'container'      => false,
					'menu_class'     => 'wp-footer-menu sr-only',
					'fallback_cb'    => '__return_false',
				) );
				?>
			</div>
		</div>

		<!-- Footer Bottom Bar -->
		<div class="footer-bottom">
			<div class="container footer-bottom-inner">
				<p class="footer-copyright">
					&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Tropical AgriFoods Ltd. All rights reserved.
				</p>
				<div class="footer-legal">
					<a href="<?php echo esc_url( home_url( '/privacy-notice/' ) ); ?>">Privacy Notice</a>
					<span class="footer-legal-sep" aria-hidden="true">|</span>
					<a href="<?php echo esc_url( home_url( '/terms-of-use/' ) ); ?>">Terms of Use</a>
				</div>
			</div>
		</div>

	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
