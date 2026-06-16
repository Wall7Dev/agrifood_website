<?php
/**
 * Template Name: C-REAL Fortified Cereal
 * Page template for C-REAL® Fortified Cereal — Tropical AgriFoods Ltd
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
	<section class="hero-section hero-section--product" id="creal-hero" style="padding: 7rem 0 5rem; background: linear-gradient(135deg, var(--color-brand-green) 0%, var(--color-brand-green-deep) 100%); position: relative; overflow: hidden;">
		<div style="position: absolute; inset: 0; background-image: linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px); background-size: 40px 40px; opacity: 0.15; pointer-events: none;"></div>
		<div class="container">
			<div class="split-layout" style="gap: 4rem; align-items: center;">
				<!-- Left: Copy -->
				<div class="hero-content scroll-reveal" style="flex: 1.2; text-align: left;">
					<span class="page-hero-eyebrow" style="background: rgba(255,255,255,0.12); color: var(--color-brand-gold); border-color: rgba(255,255,255,0.25);">Featured Product</span>
					<h1 class="page-hero-heading" style="color: #ffffff; text-align: left; margin: 1rem 0; font-size: clamp(2.5rem, 5vw, 3.75rem); max-width: 100%;">
						C-REAL® <span class="highlight-brand-yellow">Fortified Cereal</span>
					</h1>
					<p style="color: rgba(255,255,255,0.9); font-size: 1.15rem; line-height: 1.7; margin-bottom: 2.5rem;">
						<strong>Nutritious. Affordable. Proudly Ghanaian.</strong><br><br>
						Developed to support everyday family nutrition, combining locally sourced West African cereals and legumes with responsible fortification and applied food science.
					</p>
					<div class="hero-ctas" style="display: flex; gap: 1rem; flex-wrap: wrap;">
						<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-gold" style="border-radius: 99px; padding: 0.8rem 2rem;">Inquire bulk supply</a>
						<a href="#creal-nutrition" class="btn btn-outline-white" style="border-radius: 99px; padding: 0.8rem 2rem;">Nutrition Specifications</a>
					</div>
				</div>
				<!-- Right: Flat Product Mockup -->
				<div class="scroll-reveal scroll-reveal--delay" style="flex: 0.8; text-align: center; position: relative;">
					<div style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: 32px; padding: 1.5rem; backdrop-filter: blur(12px); box-shadow: 0 32px 64px rgba(0,0,0,0.2);">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/CREALMOCKUPwhitefla.jpeg' ); ?>" 
							 alt="C-REAL Fortified Cereal Packaging Mockup" 
							 style="width: 100%; height: auto; border-radius: 20px; display: block; filter: drop-shadow(0 12px 24px rgba(0,0,0,0.15));">
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ==========================================
	     SECTION 1: NUTRITION & ALLIANCE (OBASIMA)
	     ========================================== -->
	<section class="section section--white" id="creal-nutrition" aria-labelledby="nutrition-heading" style="padding: 6.5rem 0;">
		<div class="container">
			<div class="split-layout" style="gap: 4.5rem; align-items: center;">
				<!-- Left: Alliance Image / Logo -->
				<div class="split-visual scroll-reveal" style="flex: 0.8; text-align: center;">
					<div style="background: var(--color-bg-sage); border-radius: 28px; padding: 3rem 2rem; border: 1px solid var(--color-border); box-shadow: var(--shadow-card); display: flex; flex-direction: column; align-items: center; gap: 1.5rem;">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/small-obasimaa.png' ); ?>" 
							 alt="Obasima Fortification Alliance Stamp Logo" 
							 style="width: 130px; height: auto; display: block;">
						<div>
							<h4 style="font-family: var(--font-headings); font-weight: 700; color: var(--color-near-black); margin-bottom: 0.25rem;">OBASIMA Standard</h4>
							<p style="font-size: 0.875rem; color: var(--color-mid-grey); line-height: 1.5; margin: 0; max-width: 280px;">Formulated under strict guidelines for public health nutrition and essential daily micro-nutrient fortification.</p>
						</div>
					</div>
				</div>

				<!-- Right: Narrative -->
				<div class="split-text scroll-reveal scroll-reveal--delay" style="flex: 1.2;">
					<span class="capsule-eyebrow" style="background: var(--color-brand-green-light); color: var(--color-brand-green); margin-bottom: 1rem;">Responsible Fortification</span>
					<h2 class="team-large-title" id="nutrition-heading" style="margin-top: 0.5rem; font-size: clamp(2rem, 3.5vw, 2.75rem);">
						Formulated to support <span class="highlight-brand-yellow">vitality</span>
					</h2>
					<p style="margin-top: 1.25rem; font-size: 1.05rem; line-height: 1.7; color: var(--color-charcoal);">
						C-REAL® is fortified with a carefully balanced blend of essential vitamins and minerals appropriate to everyday dietary needs, supporting normal growth, sustained energy, and overall wellbeing.
					</p>
					<p style="font-size: 1.05rem; line-height: 1.7; color: var(--color-charcoal); margin-bottom: 2rem;">
						Our formulation processes align with recognized national nutrition frameworks and are designed to complement standard daily meals without altering household habits.
					</p>
					
					<!-- Nutrient Highlights Grid -->
					<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; border-top: 1px solid var(--color-border); padding-top: 1.75rem;">
						<div style="text-align: center; padding: 0.75rem; background: var(--color-bg-sage); border-radius: 12px;">
							<span style="font-family: var(--font-headings); font-weight: 800; font-size: 1.25rem; color: var(--color-brand-green); display: block;">Iron</span>
							<span style="font-size: 0.775rem; color: var(--color-mid-grey);">Growth &amp; Dev</span>
						</div>
						<div style="text-align: center; padding: 0.75rem; background: var(--color-bg-sage); border-radius: 12px;">
							<span style="font-family: var(--font-headings); font-weight: 800; font-size: 1.25rem; color: var(--color-brand-green); display: block;">Zinc</span>
							<span style="font-size: 0.775rem; color: var(--color-mid-grey);">Immunity</span>
						</div>
						<div style="text-align: center; padding: 0.75rem; background: var(--color-bg-sage); border-radius: 12px;">
							<span style="font-family: var(--font-headings); font-weight: 800; font-size: 1.25rem; color: var(--color-brand-green); display: block;">Calcium</span>
							<span style="font-size: 0.775rem; color: var(--color-mid-grey);">Strong Bones</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ==========================================
	     SECTION 2: INGREDIENTS & LOCAL SOURCING
	     ========================================== -->
	<section class="section section--sage" id="creal-ingredients" aria-labelledby="ingredients-heading" style="padding: 6.5rem 0;">
		<div class="container">
			<div class="split-layout split-layout--reverse" style="gap: 4.5rem; align-items: center;">
				<!-- Left: Image -->
				<div class="split-visual scroll-reveal">
					<div class="split-image-frame" style="border-radius: 28px; overflow: hidden; box-shadow: 0 24px 56px rgba(26,92,42,0.12);">
						<div class="split-image-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/hero-farmland-savannah.jpg' ); ?>'); aspect-ratio: 4/3; background-size: cover; background-position: center;" role="img" aria-label="Grains and legumes sourced from local farmers"></div>
					</div>
				</div>

				<!-- Right: copy & details -->
				<div class="split-text scroll-reveal scroll-reveal--delay">
					<span class="capsule-eyebrow" style="background: rgba(26,92,42,0.06); color: var(--color-brand-green); margin-bottom: 1rem;">Sourcing Sincerity</span>
					<h2 class="team-large-title" id="ingredients-heading" style="margin-top: 0.5rem; font-size: clamp(2rem, 3.5vw, 2.75rem);">
						Grown locally, <span class="highlight-brand-yellow">processed locally</span>
					</h2>
					<p style="margin-top: 1.25rem; font-size: 1.05rem; line-height: 1.7; color: var(--color-charcoal); margin-bottom: 2rem;">
						C-REAL® is produced using quality cereals and legumes—including maize, soybeans, and rice—sourced from structured smallholder grower networks across Northern Ghana.
					</p>

					<!-- Core Ingredients Pills -->
					<div style="display: flex; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 2.25rem;">
						<span style="background: #ffffff; border: 1px solid var(--color-border); padding: 0.5rem 1.25rem; border-radius: 99px; font-weight: 700; font-size: 0.85rem; color: var(--color-near-black);">✔ Soybeans</span>
						<span style="background: #ffffff; border: 1px solid var(--color-border); padding: 0.5rem 1.25rem; border-radius: 99px; font-weight: 700; font-size: 0.85rem; color: var(--color-near-black);">✔ Yellow Maize</span>
						<span style="background: #ffffff; border: 1px solid var(--color-border); padding: 0.5rem 1.25rem; border-radius: 99px; font-weight: 700; font-size: 0.85rem; color: var(--color-near-black);">✔ Local Rice</span>
					</div>

					<a href="<?php echo esc_url( home_url( '/our-story/' ) ); ?>" class="btn btn-outline-green" style="border-radius: 99px; padding: 0.8rem 2rem;">Read Sourcing Model</a>
				</div>
			</div>
		</div>
	</section>

	<!-- ==========================================
	     SECTION 3: THREE-STEP PREPARATION
	     ========================================== -->
	<section class="section section--white" id="creal-prep" aria-labelledby="prep-heading" style="padding: 6.5rem 0;">
		<div class="container">
			<div class="section-intro section-intro--centered scroll-reveal" style="margin-bottom: 4rem;">
				<span class="capsule-eyebrow" style="background: var(--color-brand-green-light); color: var(--color-brand-green);">Easy Sourcing</span>
				<h2 class="team-large-title" id="prep-heading" style="margin-top: 0.75rem;">
					Simple Three-Step <span class="highlight-brand-yellow">Preparation</span>
				</h2>
			</div>

			<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem;">
				<!-- Step 1 -->
				<div class="scroll-reveal-stagger" style="background: var(--color-bg-sage); border: 1px solid var(--color-border); border-radius: 20px; padding: 2.5rem 2rem; position: relative; transition: var(--ease-smooth);">
					<span style="font-family: var(--font-headings); font-weight: 900; font-size: 3rem; color: rgba(26, 92, 42, 0.12); position: absolute; top: 1rem; right: 1.5rem; line-height: 1;">01</span>
					<h3 style="font-family: var(--font-headings); font-size: 1.15rem; font-weight: 800; color: var(--color-near-black); margin-bottom: 0.75rem;">Measure &amp; Mix</h3>
					<p style="font-size: 0.9rem; color: var(--color-charcoal); line-height: 1.6; margin: 0;">Blend C-REAL® powder with clean cold water in a pot until forming a perfectly smooth, lump-free paste.</p>
				</div>

				<!-- Step 2 -->
				<div class="scroll-reveal-stagger" style="background: var(--color-bg-sage); border: 1px solid var(--color-border); border-radius: 20px; padding: 2.5rem 2rem; position: relative; transition: var(--ease-smooth);">
					<span style="font-family: var(--font-headings); font-weight: 900; font-size: 3rem; color: rgba(26, 92, 42, 0.12); position: absolute; top: 1rem; right: 1.5rem; line-height: 1;">02</span>
					<h3 style="font-family: var(--font-headings); font-size: 1.15rem; font-weight: 800; color: var(--color-near-black); margin-bottom: 0.75rem;">Gentle Cooking</h3>
					<p style="font-size: 0.9rem; color: var(--color-charcoal); line-height: 1.6; margin: 0;">Bring mixture to a boil over medium heat, stirring continuously for 5–8 minutes as it thickens to porridge consistency.</p>
				</div>

				<!-- Step 3 -->
				<div class="scroll-reveal-stagger" style="background: var(--color-bg-sage); border: 1px solid var(--color-border); border-radius: 20px; padding: 2.5rem 2rem; position: relative; transition: var(--ease-smooth);">
					<span style="font-family: var(--font-headings); font-weight: 900; font-size: 3rem; color: rgba(26, 92, 42, 0.12); position: absolute; top: 1rem; right: 1.5rem; line-height: 1;">03</span>
					<h3 style="font-family: var(--font-headings); font-size: 1.15rem; font-weight: 800; color: var(--color-near-black); margin-bottom: 0.75rem;">Enrich &amp; Serve</h3>
					<p style="font-size: 0.9rem; color: var(--color-charcoal); line-height: 1.6; margin: 0;">Remove from heat. Serve warm, optionally sweetening or enriching with fruit, milk or honey to personal taste.</p>
				</div>
			</div>
		</div>
	</section>

	<!-- ==========================================
	     SECTION 4: WHO C-REAL SERVES
	     ========================================== -->
	<section class="section section--sage" id="creal-audiences" aria-labelledby="audiences-heading" style="padding: 6.5rem 0;">
		<div class="container">
			<div class="section-intro section-intro--centered scroll-reveal" style="margin-bottom: 4rem;">
				<span class="capsule-eyebrow" style="background: rgba(26,92,42,0.06); color: var(--color-brand-green);">Target Segments</span>
				<h2 class="team-large-title" id="audiences-heading" style="margin-top: 0.75rem;">
					Who This Product <span class="highlight-brand-yellow">Serves</span>
				</h2>
			</div>

			<div class="product-cards-grid" style="gap: 2rem;">
				<div class="product-card scroll-reveal-stagger" style="border-radius: 20px; background: var(--color-bg-white); border: 1px solid var(--color-border); display: flex; flex-direction: column;">
					<div class="product-card-body" style="padding: 2.5rem; flex: 1; display: flex; flex-direction: column; gap: 0.75rem;">
						<h3 class="product-card-title" style="font-size: 1.25rem; font-weight: 800; color: var(--color-near-black); margin: 0;">Households &amp; Families</h3>
						<p class="product-card-desc" style="font-size: 0.925rem; color: var(--color-charcoal); line-height: 1.6; margin: 0;">Supplying daily nutrition that integrates into morning meal habits across Ghanaian families seamlessly.</p>
					</div>
				</div>
				<div class="product-card scroll-reveal-stagger" style="border-radius: 20px; background: var(--color-bg-white); border: 1px solid var(--color-border); display: flex; flex-direction: column;">
					<div class="product-card-body" style="padding: 2.5rem; flex: 1; display: flex; flex-direction: column; gap: 0.75rem;">
						<h3 class="product-card-title" style="font-size: 1.25rem; font-weight: 800; color: var(--color-near-black); margin: 0;">School Feeding Programmes</h3>
						<p class="product-card-desc" style="font-size: 0.925rem; color: var(--color-charcoal); line-height: 1.6; margin: 0;">Meeting regulatory nutrition, volume, and storage requirements for schools reliably at institutional scale.</p>
					</div>
				</div>
				<div class="product-card scroll-reveal-stagger" style="border-radius: 20px; background: var(--color-bg-white); border: 1px solid var(--color-border); display: flex; flex-direction: column;">
					<div class="product-card-body" style="padding: 2.5rem; flex: 1; display: flex; flex-direction: column; gap: 0.75rem;">
						<h3 class="product-card-title" style="font-size: 1.25rem; font-weight: 800; color: var(--color-near-black); margin: 0;">NGOs &amp; Institutions</h3>
						<p class="product-card-desc" style="font-size: 0.925rem; color: var(--color-charcoal); line-height: 1.6; margin: 0;">Supplying NGOs, feeding initiatives, and public institutions through structured, accountable delivery models.</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ==========================================
	     SECTION 5: PACKAGING & SPECIFICATIONS
	     ========================================== -->
	<section class="section section--white" id="creal-packaging" aria-labelledby="packaging-heading" style="padding: 6.5rem 0;">
		<div class="container split-layout" style="gap: 4rem;">
			<div class="split-text scroll-reveal">
				<span class="capsule-eyebrow" style="background: var(--color-brand-green-light); color: var(--color-brand-green); margin-bottom: 1rem;">Availability</span>
				<h2 class="team-large-title" id="packaging-heading" style="margin-top: 0.5rem; font-size: clamp(2rem, 3.5vw, 2.75rem);">
					Packaging and <span class="highlight-brand-yellow">bulk supply</span>
				</h2>
				<p style="margin-top: 1.25rem; font-size: 1.05rem; line-height: 1.7; color: var(--color-charcoal); margin-bottom: 1.5rem;">
					C-REAL® is packaged to support multiple distribution channels, ensuring appropriate sizing and freshness preservation:
				</p>
				
				<ul style="list-style: none; padding: 0; margin: 0 0 2rem; display: flex; flex-direction: column; gap: 0.75rem;">
					<li style="display: flex; align-items: center; gap: 0.75rem; font-family: var(--font-body); font-weight: 700; color: var(--color-near-black);">
						<span style="color: var(--color-brand-green); font-size: 1rem;">✔</span> Household Retail Packs (50g sachets and bulk bags)
					</li>
					<li style="display: flex; align-items: center; gap: 0.75rem; font-family: var(--font-body); font-weight: 700; color: var(--color-near-black);">
						<span style="color: var(--color-brand-green); font-size: 1rem;">✔</span> Institutional 25kg Bulk Sacks for feeding schemes
					</li>
				</ul>

				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-outline-green" style="border-radius: 99px; padding: 0.8rem 2rem;">Request spec sheet</a>
			</div>
			<div class="split-visual scroll-reveal scroll-reveal--delay">
				<div class="split-image-frame" style="border-radius: 28px; overflow: hidden; box-shadow: 0 28px 64px rgba(26,92,42,0.12);">
					<div class="split-image-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/hero-nuts-sorting.jpg' ); ?>'); aspect-ratio: 4/3; background-size: cover; background-position: center;" role="img" aria-label="Loading and distribution preparation representing bulk packaging availability"></div>
				</div>
			</div>
		</div>
	</section>

	<!-- ==========================================
	     FINAL CTA STRIP
	     ========================================== -->
	<section class="cta-strip section--dark" aria-label="Final action">
		<div class="container cta-strip-inner scroll-reveal">
			<h2 class="cta-strip-heading">Partner with us to distribute C-REAL®</h2>
			<div class="cta-strip-buttons">
				<a href="<?php echo esc_url( home_url( '/for-business/distributors/' ) ); ?>" class="btn btn-gold" style="border-radius: 99px; padding: 0.8rem 2rem;">Become a Distributor</a>
				<a href="<?php echo esc_url( home_url( '/our-products/' ) ); ?>" class="btn btn-outline-white" style="border-radius: 99px; padding: 0.8rem 2rem;">See Other Products</a>
			</div>
		</div>
	</section>

</main>

<?php get_footer(); ?>
