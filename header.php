<?php
/**
 * The header template — Tropical AgriFoods Ltd
 * Glassmorphism nav bar with dropdown support (hybrid: PHP + wp_nav_menu).
 *
 * @package Tropical_Agrifoods
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Scroll Progress Bar -->
<div id="scroll-progress-bar" aria-hidden="true"></div>

<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'tropical-agrifoods' ); ?></a>

	<!-- Announcement Bar -->
	<div class="announce-bar" id="announce-bar">
		<span class="announce-dot"></span>
		<span>Now operating across 4 West African countries: Ghana · Burkina Faso · Togo · Côte d’Ivoire</span>
		<a href="<?php echo esc_url( home_url( '/for-business/distributors/' ) ); ?>">Become a Partner &rarr;</a>
	</div>

	<!-- ================================================================
	     SITE HEADER — Glassmorphism + Dropdown Navigation
	     ================================================================ -->
	<header id="masthead" class="site-header" role="banner">
		<div class="container header-container">

			<!-- Brand Logo -->
			<div class="site-branding">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo-text" rel="home" aria-label="Tropical AgriFoods — Home">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/agrifoods_logo_small-155.png' ); ?>"
						     alt="Tropical AgriFoods Ltd"
						     class="header-logo-img logo-dark"
						     width="140" height="auto">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/agrifoods_logo_small-155_light.png' ); ?>"
						     alt="Tropical AgriFoods Ltd"
						     class="header-logo-img logo-light"
						     width="140" height="auto">
					</a>
				<?php endif; ?>
			</div>

			<!-- Primary Navigation (Hybrid: PHP dropdowns + WP menu fallback) -->
			<nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'tropical-agrifoods' ); ?>">

				<!-- Mobile hamburger toggle -->
				<button class="menu-toggle" id="menu-toggle" aria-controls="primary-menu" aria-expanded="false" aria-label="Toggle navigation">
					<span class="hamburger-bar"></span>
					<span class="hamburger-bar"></span>
					<span class="hamburger-bar"></span>
				</button>

				<ul class="nav-menu" id="primary-menu" role="menubar">
					<li class="nav-item" role="none">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-link" role="menuitem">Home</a>
					</li>
					<li class="nav-item" role="none">
						<a href="<?php echo esc_url( home_url( '/our-story/' ) ); ?>" class="nav-link" role="menuitem">Our Story</a>
					</li>
					<li class="nav-item" role="none">
						<a href="<?php echo esc_url( home_url( '/our-impact/' ) ); ?>" class="nav-link" role="menuitem">Our Impact</a>
					</li>

					<!-- Our Products Dropdown -->
					<li class="nav-item has-dropdown" role="none">
						<a href="<?php echo esc_url( home_url( '/our-products/' ) ); ?>" class="nav-link nav-link--dropdown" role="menuitem" aria-haspopup="true" aria-expanded="false">
							Our Products
							<svg class="dropdown-chevron" width="12" height="12" viewBox="0 0 12 12" fill="none" aria-hidden="true">
								<path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</a>
						<ul class="dropdown-menu" role="menu" aria-label="Our Products submenu">
							<li role="none">
								<a href="<?php echo esc_url( home_url( '/our-products/fortified-value-added-foods/' ) ); ?>" class="dropdown-link" role="menuitem">
									<span class="dropdown-item-label">Fortified &amp; Value-Added Foods</span>
									<span class="dropdown-item-sub">Nutrition-focused everyday foods</span>
								</a>
								<ul class="dropdown-sub" role="menu">
									<li role="none">
										<a href="<?php echo esc_url( home_url( '/our-products/fortified-value-added-foods/c-real/' ) ); ?>" class="dropdown-link" role="menuitem">C-REAL® Fortified Cereal</a>
									</li>
								</ul>
							</li>
							<li role="none">
								<a href="<?php echo esc_url( home_url( '/our-products/nuts-kernels/' ) ); ?>" class="dropdown-link" role="menuitem">
									<span class="dropdown-item-label">Nuts &amp; Kernels</span>
									<span class="dropdown-item-sub">Cashew &amp; shea, organised sourcing</span>
								</a>
							</li>
							<li role="none">
								<a href="<?php echo esc_url( home_url( '/our-products/grains-seeds/' ) ); ?>" class="dropdown-link" role="menuitem">
									<span class="dropdown-item-label">Grains &amp; Seeds</span>
									<span class="dropdown-item-sub">Staple crops for households &amp; institutions</span>
								</a>
							</li>
						</ul>
					</li>

					<!-- For Business Dropdown -->
					<li class="nav-item has-dropdown" role="none">
						<a href="#" class="nav-link nav-link--dropdown" role="menuitem" aria-haspopup="true" aria-expanded="false">
							For Business
							<svg class="dropdown-chevron" width="12" height="12" viewBox="0 0 12 12" fill="none" aria-hidden="true">
								<path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</a>
						<ul class="dropdown-menu" role="menu" aria-label="For Business submenu">
							<li role="none">
								<a href="<?php echo esc_url( home_url( '/for-business/distributors/' ) ); ?>" class="dropdown-link" role="menuitem">
									<span class="dropdown-item-label">For Distributors</span>
									<span class="dropdown-item-sub">Authorised distribution partnerships</span>
								</a>
							</li>
							<li role="none">
								<a href="<?php echo esc_url( home_url( '/for-business/institutions-programmes/' ) ); ?>" class="dropdown-link" role="menuitem">
									<span class="dropdown-item-label">For Institutions &amp; Programmes</span>
									<span class="dropdown-item-sub">Schools, NGOs &amp; bulk supply</span>
								</a>
							</li>
						</ul>
					</li>

					<li class="nav-item" role="none">
						<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="nav-link" role="menuitem">Contact</a>
					</li>
				</ul>

				<!-- WP Admin menu (fallback — hidden by CSS, used for admin management) -->
				<div class="wp-admin-nav sr-only" aria-hidden="true">
					<?php
					wp_nav_menu( array(
						'theme_location' => 'menu-primary',
						'menu_id'        => 'wp-primary-menu',
						'container'      => false,
						'fallback_cb'    => '__return_false',
					) );
					?>
				</div>
			</nav>
			<!-- Header CTA & Lang Toggle Group -->
			<div class="header-cta-group">
				<div class="lang-selector">
					<a href="#" class="lang-link active">EN</a>
					<span class="lang-separator">|</span>
					<a href="#" class="lang-link">FR</a>
				</div>
				<a href="<?php echo esc_url( home_url( '/for-business/distributors/' ) ); ?>" class="btn btn-primary btn-sm" id="header-cta-distributor">
					Find a Distributor
				</a>
			</div>

		</div><!-- .header-container -->
	</header><!-- #masthead -->

	<!-- Mobile Drawer Menu (Nestle premium full screen overlay) -->
	<div class="mobile-drawer" id="mobile-drawer" aria-label="Mobile navigation drawer">
		<ul class="mobile-nav-list">
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mobile-nav-link">Home</a></li>
			<li><a href="<?php echo esc_url( home_url( '/our-story/' ) ); ?>" class="mobile-nav-link">Our Story</a></li>
			<li><a href="<?php echo esc_url( home_url( '/our-impact/' ) ); ?>" class="mobile-nav-link">Our Impact</a></li>
			<li>
				<a href="<?php echo esc_url( home_url( '/our-products/' ) ); ?>" class="mobile-nav-link">Our Products</a>
				<ul class="mobile-sub-list">
					<li><a href="<?php echo esc_url( home_url( '/our-products/fortified-value-added-foods/' ) ); ?>" class="mobile-sub-link">Fortified &amp; Value-Added Foods</a></li>
					<li><a href="<?php echo esc_url( home_url( '/our-products/nuts-kernels/' ) ); ?>" class="mobile-sub-link">Nuts &amp; Kernels</a></li>
					<li><a href="<?php echo esc_url( home_url( '/our-products/grains-seeds/' ) ); ?>" class="mobile-sub-link">Grains &amp; Seeds</a></li>
				</ul>
			</li>
			<li>
				<a href="#" class="mobile-nav-link">For Business</a>
				<ul class="mobile-sub-list">
					<li><a href="<?php echo esc_url( home_url( '/for-business/distributors/' ) ); ?>" class="mobile-sub-link">For Distributors</a></li>
					<li><a href="<?php echo esc_url( home_url( '/for-business/institutions-programmes/' ) ); ?>" class="mobile-sub-link">For Institutions</a></li>
				</ul>
			</li>
			<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="mobile-nav-link">Contact</a></li>
		</ul>
		<div class="mobile-drawer-cta">
			<a href="<?php echo esc_url( home_url( '/for-business/distributors/' ) ); ?>" class="btn btn-gold btn-sm" style="margin-bottom: 1.5rem;">Find a Distributor</a>
			<div class="mobile-lang-selector" style="display: flex; justify-content: center; gap: 0.5rem; font-family: var(--font-body); font-size: 0.9rem; font-weight: 600; color: #fff;">
				<a href="#" class="lang-link active" style="color: var(--color-brand-gold); text-decoration: none;">EN</a>
				<span class="lang-separator" style="color: rgba(255,255,255,0.3);">|</span>
				<a href="#" class="lang-link" style="color: rgba(255,255,255,0.6); text-decoration: none;">FR</a>
			</div>
		</div>
	</div>
