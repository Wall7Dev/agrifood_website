<?php
/**
 * Front Page Template — Tropical AgriFoods Ltd
 * All 8 sections with locked content from the brand document.
 *
 * @package Tropical_Agrifoods
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main" role="main">

<!-- ================================================================
     NESTLE-STYLE PRE-HERO BRANDING & SEARCH BAR SECTION
     ================================================================ -->
<section class="pre-hero-brand-bar" aria-label="Branding and Quick Links">
	<div class="container pre-hero-container">
		
		<!-- Row 1: Top Controls (Dark Mode, Dropdown, Contact Button) -->
		<div class="pre-hero-top-row">
			<div class="pre-hero-controls">
				<div class="dark-mode-toggle-wrapper">
					<span class="control-label">Dark mode <i class="info-icon" title="Toggle dark mode preview">i</i></span>
					<label class="theme-switch" for="theme-toggle-chk">
						<input type="checkbox" id="theme-toggle-chk" aria-label="Toggle dark mode">
						<span class="slider round"></span>
					</label>
				</div>
				
				<div class="site-dropdown-wrapper">
					<span class="globe-icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
					</span>
					<select class="site-select" aria-label="Select Region Site">
						<option value="wa">You are in our West Africa Site</option>
						<option value="gh">Ghana Sourcing Office</option>
						<option value="global">Global Partners Portal</option>
					</select>
					<svg class="dropdown-chevron-mini" width="8" height="8" viewBox="0 0 12 12" fill="none" aria-hidden="true">
						<path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="contact-btn-blue">Contact us</a>
			</div>
		</div>

		<!-- Row 2: Logo + Tagline & Search Field -->
		<div class="pre-hero-main-row">
			<!-- Logo & Tagline -->
			<div class="pre-hero-branding">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="pre-hero-logo-link">
					<strong class="pre-hero-text-logo">C-REAL®</strong>
				</a>
				<span class="pre-hero-separator"></span>
				<span class="pre-hero-tagline">Feeding Families, Strengthening Livelihoods</span>
			</div>
			
			<!-- Elegant Inline Underline Search -->
			<div class="pre-hero-search">
				<form role="search" method="get" class="pre-hero-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<div class="search-field-wrapper">
						<input type="search" class="search-field-input" placeholder="Ask or search anything..." value="<?php echo get_search_query(); ?>" name="s" required autocomplete="off" />
						<button type="submit" class="search-submit-btn" aria-label="Submit Search">
							<svg viewBox="0 0 24 24" class="search-sparkle-icon" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<circle cx="11" cy="11" r="8"></circle>
								<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
								<path d="M19 3l.5 1.5L21 5l-1.5.5L19 7l-.5-1.5L17 5l1.5-.5z"></path>
							</svg>
						</button>
					</div>
				</form>
			</div>
		</div>

		<!-- Row 3: Bottom Quick-Navigation Links -->
		<div class="pre-hero-bottom-row">
			<!-- Left Nav Quicklinks -->
			<ul class="pre-hero-sub-nav">
				<li class="pre-hero-nav-item">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="pre-hero-nav-link" aria-label="Home">
						<svg class="home-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
					</a>
				</li>
				<li class="pre-hero-nav-item"><a href="<?php echo esc_url( home_url( '/our-story/' ) ); ?>" class="pre-hero-nav-link">About us</a></li>
				<li class="pre-hero-nav-item"><a href="<?php echo esc_url( home_url( '/our-impact/' ) ); ?>" class="pre-hero-nav-link">Our stories</a></li>
				<li class="pre-hero-nav-item"><a href="<?php echo esc_url( home_url( '/our-products/' ) ); ?>" class="pre-hero-nav-link">Brands</a></li>
				<li class="pre-hero-nav-item"><a href="<?php echo esc_url( home_url( '/our-impact/' ) ); ?>" class="pre-hero-nav-link">Sustainability</a></li>
				<li class="pre-hero-nav-item"><a href="<?php echo esc_url( home_url( '/our-products/' ) ); ?>" class="pre-hero-nav-link">Nutrition</a></li>
				<li class="pre-hero-nav-item"><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>" class="pre-hero-nav-link">Ask AgriFoods</a></li>
			</ul>
			
			<!-- Right Nav Quicklinks -->
			<ul class="pre-hero-sub-nav-right">
				<li class="pre-hero-nav-item"><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="pre-hero-nav-link text-bold">Careers</a></li>
				<li class="pre-hero-nav-item"><a href="#" class="pre-hero-nav-link text-bold">Investors</a></li>
				<li class="pre-hero-nav-item"><a href="#" class="pre-hero-nav-link text-bold">Media</a></li>
			</ul>
		</div>

	</div>
</section>

<!-- ================================================================
     SECTION 1: HERO (Full-Screen Splide.js Carousel)
     ================================================================ -->
<section class="hero-section-new splide" id="hero-splide" aria-label="Hero Carousel">
	<div class="splide__track">
		<ul class="splide__list">
			<!-- Slide 1: C-REAL -->
			<li class="splide__slide hero-slide-new">
				<div class="hero-slide-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/hero-family-morning.jpg' ); ?>');"></div>
				<div class="hero-slide-overlay-new"></div>
				<div class="hero-content-new">
					<div class="container">
						<span class="hero-eyebrow-new">C-REAL® Fortified Cereal</span>
						<h1 class="hero-large-title">Food solutions that nourish families and strengthen livelihoods.</h1>
						<p class="hero-sub-new">Tropical AgriFoods is a Ghana-based food and agri-food company rooted in Northern Ghana.</p>
						<a href="<?php echo esc_url( home_url( '/our-products/fortified-value-added-foods/c-real/' ) ); ?>" class="hero-cta-link">READ MORE &rarr;</a>
					</div>
				</div>
			</li>
			<!-- Slide 2: Nuts & Kernels -->
			<li class="splide__slide hero-slide-new">
				<div class="hero-slide-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/hero-nuts-sorting.jpg' ); ?>');"></div>
				<div class="hero-slide-overlay-new"></div>
				<div class="hero-content-new">
					<div class="container">
						<span class="hero-eyebrow-new">Nuts &amp; Kernels</span>
						<h1 class="hero-large-title">Sourcing premium agricultural commodities at origin.</h1>
						<p class="hero-sub-new">We aggregate cashew and shea nuts through organized farmer networks supporting quality.</p>
						<a href="<?php echo esc_url( home_url( '/our-products/nuts-kernels/' ) ); ?>" class="hero-cta-link">READ MORE &rarr;</a>
					</div>
				</div>
			</li>
			<!-- Slide 3: Grains & Seeds -->
			<li class="splide__slide hero-slide-new">
				<div class="hero-slide-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/hero-farmland-savannah.jpg' ); ?>');"></div>
				<div class="hero-slide-overlay-new"></div>
				<div class="hero-content-new">
					<div class="container">
						<span class="hero-eyebrow-new">Grains &amp; Seeds</span>
						<h1 class="hero-large-title">Reliable staple crops supply for regional markets.</h1>
						<p class="hero-sub-new">Supplying bulk grains and seeds for households, school feeding programs, and bulk buyers.</p>
						<a href="<?php echo esc_url( home_url( '/our-products/grains-seeds/' ) ); ?>" class="hero-cta-link">READ MORE &rarr;</a>
					</div>
				</div>
			</li>
		</ul>
	</div>

	<!-- Custom Arrows Pinned to Left/Right Edges -->
	<div class="splide__arrows hero-arrows-new">
		<button class="splide__arrow splide__arrow--prev hero-arrow-new hero-arrow--prev" aria-label="Previous slide">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
		</button>
		<button class="splide__arrow splide__arrow--next hero-arrow-new hero-arrow--next" aria-label="Next slide">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
		</button>
	</div>
</section>


<!-- ================================================================
     SECTION 2: WHO WE ARE (Layout with Tabs)
     ================================================================ -->
<section class="section section--white" id="who-we-are" aria-labelledby="who-we-are-title">
	<div class="container">
		<div class="who-we-are-grid">
			<!-- Left Column: Copy & Actions -->
			<div class="scroll-reveal">
				<span class="capsule-eyebrow">Who We Are</span>
				<h2 class="two-tone-title" id="who-we-are-title">
					At Tropical AgriFoods, <span class="highlight">We bridge the gap</span> between agricultural potential and community nutrition
				</h2>
				<p style="color: var(--color-charcoal); line-height: 1.8; margin-bottom: 2rem; max-width: 620px;">
					Tropical AgriFoods is a Ghana-based food and agri-food company rooted in Northern Ghana and operating across the savannah and Sahel region of West Africa. We work across food and agricultural value chains to supply nutritious food for households and institutions, while strengthening local sourcing and empowering farmers through reliable and inclusive market systems.
				</p>
				<div class="who-we-are-actions">
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn-arrow-right">
						Partner With Us
						<span class="btn-arrow-badge">&rarr;</span>
					</a>
					<a href="<?php echo esc_url( home_url( '/our-story/' ) ); ?>" class="btn-outline-custom">
						Our Philosophy
					</a>
				</div>
			</div>

			<!-- Right Column: Tabs -->
			<div class="scroll-reveal scroll-reveal--delay">
				<ul class="tab-header-list" role="tablist">
					<li class="tab-header-item active" data-tab="01" role="tab" aria-selected="true" tabindex="0">01</li>
					<li class="tab-header-item" data-tab="02" role="tab" aria-selected="false" tabindex="-1">02</li>
					<li class="tab-header-item" data-tab="03" role="tab" aria-selected="false" tabindex="-1">03</li>
				</ul>
				
				<div class="tab-panel-container">
					<div class="tab-panel-content" id="tab-panel-text">
						<strong>For Households:</strong> Nutritious, fortified, and affordable food solutions—starting with <strong>C-REAL®</strong>, our flagship cereal designed for growing families.
					</div>
				</div>
			</div>
		</div>
	</div>
</section>


<!-- ================================================================
     SECTION 3: SERVICES (Dark Green Backdrop)
     ================================================================ -->
<section class="services-section-new" id="services" aria-labelledby="services-title">
	<div class="container">
		<div class="services-header-block scroll-reveal">
			<div>
				<span class="capsule-eyebrow">Services</span>
				<h2 class="two-tone-title" id="services-title">
					Scale Your Business with a<br><span class="highlight" style="color: var(--color-brand-gold);">Reliable Supply Chain</span> Services
				</h2>
			</div>
			<div>
				<a href="<?php echo esc_url( home_url( '/our-products/' ) ); ?>" class="btn-outline-custom" style="color: #ffffff; border-color: rgba(255,255,255,0.3);">
					Learn More
				</a>
			</div>
		</div>

		<div class="services-grid-new">
			<!-- Card 1 (Highlight Brand Gold) -->
			<a href="<?php echo esc_url( home_url( '/for-business/distributors/' ) ); ?>" class="service-card-new highlight-card scroll-reveal-stagger">
				<h3 class="service-card-title">For Distributors<br>(Wholesale)</h3>
				<div class="service-card-img-wrapper">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/hero-nuts-sorting.jpg' ); ?>" alt="Distributors" class="service-card-img">
				</div>
			</a>

			<!-- Card 2 -->
			<a href="<?php echo esc_url( home_url( '/for-business/institutions-programmes/' ) ); ?>" class="service-card-new scroll-reveal-stagger">
				<h3 class="service-card-title">For Institutions<br>(Programs)</h3>
				<div class="service-card-img-wrapper">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/hero-farmland-savannah.jpg' ); ?>" alt="Institutions" class="service-card-img">
				</div>
			</a>

			<!-- Card 3 -->
			<a href="<?php echo esc_url( home_url( '/our-products/fortified-value-added-foods/' ) ); ?>" class="service-card-new scroll-reveal-stagger">
				<h3 class="service-card-title">For Homes<br>Food and Drinks</h3>
				<div class="service-card-img-wrapper">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/hero-creal-porridge.jpg' ); ?>" alt="Homes" class="service-card-img">
				</div>
			</a>

			<!-- Card 4 -->
			<a href="<?php echo esc_url( home_url( '/our-products/grains-seeds/' ) ); ?>" class="service-card-new scroll-reveal-stagger">
				<h3 class="service-card-title">Bulk Supply<br>(Grains &amp; Seeds)</h3>
				<div class="service-card-img-wrapper">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/hero-family-morning.jpg' ); ?>" alt="Bulk Supply" class="service-card-img">
				</div>
			</a>
		</div>
	</div>
</section>


<!-- ================================================================
     SECTION 4: OUR VALUES
     ================================================================ -->
<section class="section section--white" id="values" aria-labelledby="values-title-new">
	<div class="container">
		<div style="text-align: center;" class="scroll-reveal">
			<span class="capsule-eyebrow">Our Values</span>
			<h2 class="two-tone-title" id="values-title-new" style="max-width: 800px; margin: 0 auto 3rem;">
				A Legacy of Nourishment, <span class="highlight">A Future of Resilience</span>. Manufacturing At Scale
			</h2>
		</div>

		<div class="values-grid-new">
			<!-- Value Card 1 -->
			<div class="value-card-new scroll-reveal-stagger">
				<div class="value-card-icon-new">🥣</div>
				<h3 class="pillar-title">Feeding Families</h3>
				<p class="pillar-desc">
					By producing high-quality, fortified food solutions like C-REAL®, we ensure that every household has access to the essential nutrients needed for a healthy, productive life.
				</p>
			</div>

			<!-- Value Card 2 -->
			<div class="value-card-new scroll-reveal-stagger">
				<div class="value-card-icon-new">🌱</div>
				<h3 class="pillar-title">Empowering Farmers</h3>
				<p class="pillar-desc">
					Our success is rooted in the success of our growers. We provide smallholder farmers with a reliable marketplace and technical support, transforming subsistence farming.
				</p>
			</div>

			<!-- Value Card 3 -->
			<div class="value-card-new scroll-reveal-stagger">
				<div class="value-card-icon-new">🏭</div>
				<h3 class="pillar-title">Industrial Excellence</h3>
				<p class="pillar-desc">
					From our high-capacity facility in Tamale, we manage large-scale production with precision and integrity. We combine advanced food technology with strict quality standards.
				</p>
			</div>

			<!-- Value Card 4 -->
			<div class="value-card-new scroll-reveal-stagger">
				<div class="value-card-icon-new">🛡️</div>
				<h3 class="pillar-title">Quality Assurance</h3>
				<p class="pillar-desc">
					Quality is the cornerstone of our operations. We adhere to rigorous food safety protocols and international manufacturing benchmarks at our Tamale hub.
				</p>
			</div>
		</div>
	</div>
</section>


<!-- ================================================================
     SECTION 5: DISTRIBUTORSHIP CALLOUT BANNER
     ================================================================ -->
<section class="distributor-banner-section" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/hero-nuts-sorting.jpg' ); ?>');" aria-labelledby="banner-card-title">
	<div class="container">
		<div class="banner-overlay-card scroll-reveal">
			<span class="capsule-eyebrow" style="margin-bottom: 0.75rem;">Why Tropical AgriFoods?</span>
			<h2 class="two-tone-title" id="banner-card-title" style="font-size: 2.2rem; line-height: 1.2; margin-bottom: 1rem;">
				Talk to Us About <span class="highlight-capsule">Distributorship</span>
			</h2>
			<p style="color: var(--color-charcoal); line-height: 1.6; margin-bottom: 1.5rem;">
				<strong>C-REAL®:</strong> Fortified Nutrition for Every Household. Learn how to become an authorised distributor in your region.
			</p>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn-arrow-right">
				Schedule a Call
				<span class="btn-arrow-badge">&rarr;</span>
			</a>
		</div>
	</div>
</section>


<!-- ================================================================
     SECTION 6: OUR TEAM
     ================================================================ -->
<section class="section section--white team-section-container" id="team" aria-labelledby="team-title">
	<div class="container">
		<div class="team-header-block scroll-reveal">
			<div class="team-header-left">
				<span class="capsule-eyebrow team-eyebrow">Our Team</span>
				<h2 class="team-large-title" id="team-title">
					Choosing <span class="highlight-brand-yellow">The Right</span><br>Technical Planning Team
				</h2>
			</div>
			<div class="team-header-right">
				<a href="<?php echo esc_url( home_url( '/team/' ) ); ?>" class="team-careers-link">
					Careers
					<span class="team-careers-arrow">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
							<line x1="7" y1="17" x2="17" y2="7"></line>
							<polyline points="7 7 17 7 17 17"></polyline>
						</svg>
					</span>
				</a>
				<a href="<?php echo esc_url( home_url( '/team/' ) ); ?>" class="team-view-all-btn">
					View All
				</a>
			</div>
		</div>

		<div class="team-grid-new">
			<!-- Team Member 1 -->
			<div class="team-card-new scroll-reveal-stagger">
				<div class="team-avatar-wrapper">
					<div class="team-avatar-placeholder">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
							<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke-linecap="round" stroke-linejoin="round"/>
							<circle cx="12" cy="7" r="4" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
				</div>
				<div class="team-card-info">
					<div class="team-card-text">
						<h3 class="team-name">John Smith</h3>
						<span class="team-role">Vice President</span>
					</div>
					<div class="team-card-arrow-circle">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<line x1="7" y1="17" x2="17" y2="7"></line>
							<polyline points="7 7 17 7 17 17"></polyline>
						</svg>
					</div>
				</div>
			</div>

			<!-- Team Member 2 -->
			<div class="team-card-new team-card-new--highlighted scroll-reveal-stagger">
				<div class="team-avatar-wrapper">
					<div class="team-avatar-placeholder">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
							<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke-linecap="round" stroke-linejoin="round"/>
							<circle cx="12" cy="7" r="4" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
				</div>
				<div class="team-card-info">
					<div class="team-card-text">
						<h3 class="team-name">Klara Berger</h3>
						<span class="team-role">Senior Advisor Associate</span>
					</div>
					<div class="team-card-arrow-circle">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<line x1="7" y1="17" x2="17" y2="7"></line>
							<polyline points="7 7 17 7 17 17"></polyline>
						</svg>
					</div>
				</div>
			</div>

			<!-- Team Member 3 -->
			<div class="team-card-new scroll-reveal-stagger">
				<div class="team-avatar-wrapper">
					<div class="team-avatar-placeholder">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
							<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke-linecap="round" stroke-linejoin="round"/>
							<circle cx="12" cy="7" r="4" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
				</div>
				<div class="team-card-info">
					<div class="team-card-text">
						<h3 class="team-name">Rebbeka Hof</h3>
						<span class="team-role">Vice President</span>
					</div>
					<div class="team-card-arrow-circle">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<line x1="7" y1="17" x2="17" y2="7"></line>
							<polyline points="7 7 17 7 17 17"></polyline>
						</svg>
					</div>
				</div>
			</div>

			<!-- Team Member 4 -->
			<div class="team-card-new scroll-reveal-stagger">
				<div class="team-avatar-wrapper">
					<div class="team-avatar-placeholder">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
							<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke-linecap="round" stroke-linejoin="round"/>
							<circle cx="12" cy="7" r="4" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
				</div>
				<div class="team-card-info">
					<div class="team-card-text">
						<h3 class="team-name">Donald Ferreira</h3>
						<span class="team-role">Managing Director</span>
					</div>
					<div class="team-card-arrow-circle">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<line x1="7" y1="17" x2="17" y2="7"></line>
							<polyline points="7 7 17 7 17 17"></polyline>
						</svg>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>


<!-- ================================================================
     SECTION 7: TRUSTED PARTNER (Obasima fortification framework)
     ================================================================ -->
<section class="section section--white" id="trusted-partner" aria-labelledby="partner-title" style="padding: 6rem 0;">
	<div class="container">
		<div class="trusted-partner-grid">
			<!-- Left: Product Spot/Package Visual -->
			<div class="scroll-reveal" style="text-align: center;">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/CREALMOCKUPwhitefla.jpeg' ); ?>" 
				     alt="C-REAL Fortified Cereal Legume Mix Product Mockup" 
				     class="partner-product-img"
				     style="border-radius: 24px; box-shadow: 0 12px 36px rgba(0,0,0,0.06); width: 100%; max-width: 580px; height: auto; display: block; margin: 0 auto;">
			</div>

			<!-- Right: Yellow Banner Card -->
			<div class="partner-card-yellow scroll-reveal scroll-reveal--delay">
				<span class="capsule-eyebrow">Trusted Partner</span>
				<h2 id="partner-title">
					OBASIMA fortification framework
				</h2>
				<p>
					Quality processes are informed by direct collaboration with <strong>public and research institutions</strong>, ensuring their food science is verified by external experts.
				</p>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="partner-framework-btn">
					<span class="btn-pill-label">Limited Seats</span>
					<span class="btn-circle-arrow">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
							<line x1="7" y1="17" x2="17" y2="7"></line>
							<polyline points="7 7 17 7 17 17"></polyline>
						</svg>
					</span>
				</a>
			</div>
		</div>
	</div>
</section>


<!-- ================================================================
     SECTION 8: TESTIMONIALS
     ================================================================ -->
<section class="section section--sage" id="testimonials" aria-labelledby="testimonials-title">
	<div class="container" style="text-align: center;">
		<span class="capsule-eyebrow">Testimonials</span>
		<h2 class="two-tone-title" id="testimonials-title" style="max-width: 800px; margin: 0 auto 2.5rem;">
			Client <span class="highlight">Experiences</span> That Speak for Themselves
		</h2>

		<div style="max-width: 800px; margin: 0 auto 3rem; background: #fff; border-radius: 24px; padding: 3rem; border: 1px solid var(--color-border);" class="scroll-reveal">
			<blockquote style="font-size: 1.4rem; font-family: var(--font-headings); font-weight: 700; color: var(--color-near-black); line-height: 1.5; border: none; margin: 0 0 1.5rem; padding: 0;">
				"For us, success means families can depend on nutritious food and farmers can depend on fair and reliable markets."
			</blockquote>
			<span style="font-weight: 700; color: var(--color-brand-green);">Tropical AgriFoods Leadership Team</span>
		</div>

		<div style="display: flex; justify-content: center; align-items: center; gap: 2rem; flex-wrap: wrap;" class="scroll-reveal">
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn-arrow-right">
				Read All Testimonials
			</a>
			<div style="display: flex; align-items: center; gap: 0.5rem;">
				<span style="color: var(--color-brand-gold); font-size: 1.25rem;">★★★★★</span>
				<strong style="color: var(--color-near-black); font-size: 1.1rem;">4.9</strong>
				<span style="color: var(--color-mid-grey); font-size: 0.9rem;">Google Reviews</span>
			</div>
		</div>
	</div>
</section>


<!-- ================================================================
     SECTION 9: INSIGHTS (Blog Grid)
     ================================================================ -->
<section class="section section--white" id="insights" aria-labelledby="insights-title">
	<div class="container">
		<div class="services-header-block scroll-reveal">
			<div>
				<span class="capsule-eyebrow">Insights</span>
				<h2 class="two-tone-title" id="insights-title" style="margin: 0;">
					Hear <span class="highlight">Directly</span> From Agrifoods Team
				</h2>
			</div>
			<div>
				<a href="<?php echo esc_url( home_url( '/news-updates/' ) ); ?>" class="btn-arrow-right">
					More Insights
				</a>
			</div>
		</div>

		<div class="insights-grid-new">
			<!-- Insight Card 1 -->
			<a href="<?php echo esc_url( home_url( '/our-products/' ) ); ?>" class="insight-card-new scroll-reveal-stagger">
				<div class="insight-img-wrapper">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/hero-creal-porridge.jpg' ); ?>" alt="Product Spotlight">
				</div>
				<div class="insight-card-body">
					<span class="insight-cat">Financing</span>
					<h3 class="insight-title">Product Spotlight</h3>
				</div>
			</a>

			<!-- Insight Card 2 -->
			<a href="<?php echo esc_url( home_url( '/our-impact/' ) ); ?>" class="insight-card-new scroll-reveal-stagger">
				<div class="insight-img-wrapper">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/hero-farmland-savannah.jpg' ); ?>" alt="Success Story">
				</div>
				<div class="insight-card-body">
					<span class="insight-cat">Sustainability &amp; Farming</span>
					<h3 class="insight-title">Success Story</h3>
				</div>
			</a>

			<!-- Insight Card 3 -->
			<a href="<?php echo esc_url( home_url( '/our-story/' ) ); ?>" class="insight-card-new scroll-reveal-stagger">
				<div class="insight-img-wrapper">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/hero-family-morning.jpg' ); ?>" alt="Operational Scale">
				</div>
				<div class="insight-card-body">
					<span class="insight-cat">Healthcare</span>
					<h3 class="insight-title">Operational Scale</h3>
				</div>
			</a>
		</div>
	</div>
</section>


<!-- ================================================================
     SECTION 10: FAQ ACCORDION
     ================================================================ -->
<section class="section section--sage" id="faq" aria-labelledby="faq-title">
	<div class="container">
		<div class="faq-grid-layout">
			<!-- Left Side -->
			<div class="scroll-reveal">
				<span class="capsule-eyebrow">FAQ</span>
				<h2 class="two-tone-title" id="faq-title">Products FAQ’s</h2>
				<p style="color: var(--color-charcoal); margin-bottom: 2rem;">Common questions about product lines and operations.</p>
				<a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>" class="btn-outline-custom">
					Learn More
				</a>
			</div>

			<!-- Right Side Accordions -->
			<div class="faq-accordion-group scroll-reveal scroll-reveal--delay">
				<div class="faq-item-new">
					<button class="faq-trigger-new">
						Are your products organic?
						<span>+</span>
					</button>
					<div class="faq-panel-new">
						Our products are sourced using regenerative agroforestry principles that minimize chemical dependencies, ensuring healthy, natural, and nutrient-rich grains, seeds, and processed foods.
					</div>
				</div>

				<div class="faq-item-new">
					<button class="faq-trigger-new">
						Does your cereal contain artificial preservatives?
						<span>+</span>
					</button>
					<div class="faq-panel-new">
						No. C-REAL® Fortified Cereal and our other value-added food solutions are developed naturally with no artificial preservatives, emphasizing health, food security, and local ingredient integrity.
					</div>
				</div>

				<div class="faq-item-new">
					<button class="faq-trigger-new">
						How do you work with smallholder farmers?
						<span>+</span>
					</button>
					<div class="faq-panel-new">
						We provide structured agricultural market aggregation, offering predictable pricing, technical farming assistance, and local value-added opportunities at origin.
					</div>
				</div>

				<div class="faq-item-new">
					<button class="faq-trigger-new">
						Can I buy raw grains and nuts in bulk?
						<span>+</span>
					</button>
					<div class="faq-panel-new">
						Yes. We supply wholesale buyers, schools, institutional nutrition programs, and bulk distributors. Get in touch with our partnerships team today.
					</div>
				</div>
			</div>
		</div>
	</div>
</section>


<!-- ================================================================
     SECTION 11: NEWS & RESOURCES BANNER
     ================================================================ -->
<section class="section section--white" id="news-resources">
	<div class="container">
		<div class="newsletter-block-new scroll-reveal">
			<div>
				<span class="capsule-eyebrow" style="background: rgba(255,255,255,0.08); color: rgba(255,255,255,0.8);">Insights</span>
				<h2 style="font-family: var(--font-headings); font-size: 2.2rem; font-weight: 800; color: #fff; margin: 0.5rem 0 1rem; line-height: 1.2;">
					Latest News &amp; Resources
				</h2>
				<p style="color: rgba(255,255,255,0.7); line-height: 1.6; margin-bottom: 2rem;">
					Receive occasional updates and newsletters about nutrition projects, crop yields, and agroforestry updates from Tamale.
				</p>
				<form class="newsletter-form-row" onsubmit="event.preventDefault(); alert('Subscribed!');">
					<input type="email" placeholder="your@email.com" required>
					<button type="submit" class="btn-subscribe">Subscribe</button>
				</form>
			</div>
			<div>
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/hero-family-morning.jpg' ); ?>" 
				     alt="News &amp; Resources banner" 
				     class="newsletter-right-img">
			</div>
		</div>
	</div>
</section>

</main><!-- #primary -->

<!-- Tab Script -->
<script>
document.addEventListener('DOMContentLoaded', () => {
	const tabItems = document.querySelectorAll('.tab-header-item');
	const tabText = document.getElementById('tab-panel-text');
	
	const tabContents = {
		'01': '<strong>For Households:</strong> Nutritious, fortified, and affordable food solutions—starting with <strong>C-REAL®</strong>, our flagship cereal designed for growing families.',
		'02': '<strong>For Distributors:</strong> Supporting a reliable and inclusive regional supply chain across West Africa with bilingual logistics and local hubs.',
		'03': '<strong>For Institutions:</strong> Reliable bulk supply models providing staple crops and fortified foods to schools, NGOs, and food assistance programs.'
	};

	tabItems.forEach(item => {
		item.addEventListener('click', () => {
			tabItems.forEach(t => {
				t.classList.remove('active');
				t.setAttribute('aria-selected', 'false');
			});
			item.classList.add('active');
			item.setAttribute('aria-selected', 'true');
			const tabId = item.getAttribute('data-tab');
			if (tabContents[tabId]) {
				tabText.innerHTML = tabContents[tabId];
			}
		});
	});

	// FAQ Accordions
	const faqTriggers = document.querySelectorAll('.faq-trigger-new');
	faqTriggers.forEach(trigger => {
		trigger.addEventListener('click', () => {
			const parent = trigger.parentElement;
			const isActive = parent.classList.contains('active');
			
			// Close all other FAQs
			document.querySelectorAll('.faq-item-new').forEach(item => {
				item.classList.remove('active');
				item.querySelector('span').innerText = '+';
			});

			if (!isActive) {
				parent.classList.add('active');
				trigger.querySelector('span').innerText = '-';
			}
		});
	});
});
</script>

<?php get_footer(); ?>
