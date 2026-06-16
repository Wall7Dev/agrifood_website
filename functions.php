<?php
/**
 * Tropical Agrifoods Theme functions and definitions.
 *
 * @package Tropical_Agrifoods
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'tropical_agrifoods_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 */
	function tropical_agrifoods_setup() {
		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and WordPress will
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

		// Register navigation menus.
		register_nav_menus(
			array(
				'menu-primary' => esc_html__( 'Primary Menu', 'tropical-agrifoods' ),
				'menu-footer'  => esc_html__( 'Footer Menu', 'tropical-agrifoods' ),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		// Add support for core custom logo.
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 250,
				'width'       => 250,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);

		// Add support for wide and full alignment layouts in blocks.
		add_theme_support( 'align-wide' );
	}
endif;
add_action( 'after_setup_theme', 'tropical_agrifoods_setup' );

/**
 * Enqueue scripts and styles.
 */
function tropical_agrifoods_scripts() {
	// 1. Google Fonts: Work Sans (headings/accents) & Inter (body)
	wp_enqueue_style(
		'tropical-agrifoods-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Work+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		'1.1.0'
	);

	// 2. Main style.css (holds theme metadata and CSS variables)
	wp_enqueue_style( 'tropical-agrifoods-style', get_stylesheet_uri(), array( 'tropical-agrifoods-fonts' ), '1.1.0' );

	// Splide.js CSS for the Hero Carousel
	wp_enqueue_style(
		'splide-css',
		'https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css',
		array(),
		'4.1.4'
	);

	// 3. Custom layout/components style.css
	wp_enqueue_style(
		'tropical-agrifoods-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'tropical-agrifoods-style', 'splide-css' ),
		'1.1.0'
	);

	// 4. GSAP Core library from CDN
	wp_enqueue_script(
		'gsap-core',
		'https://unpkg.com/gsap@3.12.5/dist/gsap.min.js',
		array(),
		'3.12.5',
		true
	);

	// 5. GSAP ScrollTrigger plugin from CDN
	wp_enqueue_script(
		'gsap-scroll-trigger',
		'https://unpkg.com/gsap@3.12.5/dist/ScrollTrigger.min.js',
		array( 'gsap-core' ),
		'3.12.5',
		true
	);

	// 6. Custom animation/motion scripts
	wp_enqueue_script(
		'tropical-agrifoods-animations',
		get_template_directory_uri() . '/assets/js/animations.js',
		array( 'gsap-core', 'gsap-scroll-trigger' ),
		'1.1.0',
		true
	);

	// Splide.js library for the Hero Carousel
	wp_enqueue_script(
		'splide-js',
		'https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js',
		array(),
		'4.1.4',
		true
	);

	// 7. Core interactive script
	wp_enqueue_script(
		'tropical-agrifoods-main-js',
		get_template_directory_uri() . '/assets/js/main.js',
		array( 'splide-js' ),
		'1.1.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'tropical_agrifoods_scripts' );

/**
 * Automatically create pages, menus, and locations upon theme activation.
 */
function tropical_agrifoods_theme_activation() {
	// 1. Define pages schema
	$pages_to_create = array(
		'our-story' => array(
			'title'    => 'Our Story',
			'template' => 'page-our-story.php',
		),
		'our-impact' => array(
			'title'    => 'Our Impact',
			'template' => 'page-our-impact.php',
		),
		'our-products' => array(
			'title'    => 'Our Products',
			'template' => 'page-products.php',
		),
		'fortified-value-added-foods' => array(
			'title'    => 'Fortified & Value-Added Foods',
			'template' => 'page-fortified-foods.php',
			'parent'   => 'our-products',
		),
		'c-real' => array(
			'title'    => 'C-REAL® Fortified Cereal',
			'template' => 'page-creal.php',
			'parent'   => 'fortified-value-added-foods',
		),
		'nuts-kernels' => array(
			'title'    => 'Nuts & Kernels',
			'template' => 'page-nuts-kernels.php',
			'parent'   => 'our-products',
		),
		'grains-seeds' => array(
			'title'    => 'Grains & Seeds',
			'template' => 'page-grains-seeds.php',
			'parent'   => 'our-products',
		),
		'for-business' => array(
			'title'    => 'For Business',
			'template' => '',
		),
		'distributors' => array(
			'title'    => 'For Distributors',
			'template' => 'page-distributors.php',
			'parent'   => 'for-business',
		),
		'institutions-programmes' => array(
			'title'    => 'For Institutions & Programmes',
			'template' => 'page-institutions.php',
			'parent'   => 'for-business',
		),
		'quality-safety' => array(
			'title'    => 'Quality & Safety',
			'template' => 'page-quality-safety.php',
		),
		'nutrition-product-information' => array(
			'title'    => 'Nutrition & Product Information',
			'template' => 'page-nutrition-info.php',
		),
		'faq' => array(
			'title'    => 'FAQ',
			'template' => 'page-faq.php',
		),
		'privacy-notice' => array(
			'title'    => 'Privacy Notice',
			'template' => 'page-privacy.php',
		),
		'terms-of-use' => array(
			'title'    => 'Terms of Use',
			'template' => 'page-terms-of-use.php',
		),
		'contact' => array(
			'title'    => 'Contact',
			'template' => '',
		),
		'news-updates' => array(
			'title'    => 'News & Updates',
			'template' => '',
		),
	);

	$created_pages = array();

	// Order keys to create parents before children
	$order = array(
		'our-story',
		'our-impact',
		'our-products',
		'fortified-value-added-foods',
		'c-real',
		'nuts-kernels',
		'grains-seeds',
		'for-business',
		'distributors',
		'institutions-programmes',
		'quality-safety',
		'nutrition-product-information',
		'faq',
		'privacy-notice',
		'terms-of-use',
		'contact',
		'news-updates',
	);

	foreach ( $order as $slug ) {
		$data = $pages_to_create[ $slug ];
		
		$existing_page = get_page_by_path( $slug );
		if ( ! $existing_page ) {
			$parent_id = 0;
			if ( isset( $data['parent'] ) && isset( $created_pages[ $data['parent'] ] ) ) {
				$parent_id = $created_pages[ $data['parent'] ];
			}

			$page_id = wp_insert_post( array(
				'post_title'     => $data['title'],
				'post_content'   => '',
				'post_status'    => 'publish',
				'post_type'      => 'page',
				'post_name'      => $slug,
				'post_parent'    => $parent_id,
				'comment_status' => 'closed',
			) );

			if ( $page_id && ! is_wp_error( $page_id ) ) {
				$created_pages[ $slug ] = $page_id;
				if ( ! empty( $data['template'] ) ) {
					update_post_meta( $page_id, '_wp_page_template', $data['template'] );
				}
			}
		} else {
			$created_pages[ $slug ] = $existing_page->ID;
			if ( ! empty( $data['template'] ) ) {
				update_post_meta( $existing_page->ID, '_wp_page_template', $data['template'] );
			}
		}
	}

	// Set News & Updates as the posts page
	if ( isset( $created_pages['news-updates'] ) ) {
		update_option( 'page_for_posts', $created_pages['news-updates'] );
		update_option( 'show_on_front', 'page' );
	}

	// 3. Create Navigation Menu
	$menu_name = 'Primary Menu';
	$menu_exists = wp_get_nav_menu_object( $menu_name );

	if ( ! $menu_exists ) {
		$menu_id = wp_create_nav_menu( $menu_name );

		if ( ! is_wp_error( $menu_id ) ) {
			// Home (custom link)
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'   => 'Home',
				'menu-item-url'     => home_url( '/' ),
				'menu-item-status'  => 'publish',
				'menu-item-type'    => 'custom',
			) );

			// Our Story
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'     => 'Our Story',
				'menu-item-object-id' => $created_pages['our-story'],
				'menu-item-object'    => 'page',
				'menu-item-status'    => 'publish',
				'menu-item-type'      => 'post_type',
			) );

			// Our Impact
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'     => 'Our Impact',
				'menu-item-object-id' => $created_pages['our-impact'],
				'menu-item-object'    => 'page',
				'menu-item-status'    => 'publish',
				'menu-item-type'      => 'post_type',
			) );

			// Our Products (Dropdown parent)
			$products_item_id = wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'     => 'Our Products',
				'menu-item-object-id' => $created_pages['our-products'],
				'menu-item-object'    => 'page',
				'menu-item-status'    => 'publish',
				'menu-item-type'      => 'post_type',
			) );

			if ( ! is_wp_error( $products_item_id ) ) {
				// Sub: Fortified & Value-Added Foods
				$fortified_item_id = wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'     => 'Fortified & Value-Added Foods',
					'menu-item-object-id' => $created_pages['fortified-value-added-foods'],
					'menu-item-object'    => 'page',
					'menu-item-status'    => 'publish',
					'menu-item-type'      => 'post_type',
					'menu-item-parent-id' => $products_item_id,
				) );

				if ( ! is_wp_error( $fortified_item_id ) ) {
					// Sub-sub: C-REAL® Fortified Cereal
					wp_update_nav_menu_item( $menu_id, 0, array(
						'menu-item-title'     => 'C-REAL® Fortified Cereal',
						'menu-item-object-id' => $created_pages['c-real'],
						'menu-item-object'    => 'page',
						'menu-item-status'    => 'publish',
						'menu-item-type'      => 'post_type',
						'menu-item-parent-id' => $fortified_item_id,
					) );
				}

				// Sub: Nuts & Kernels
				wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'     => 'Nuts & Kernels',
					'menu-item-object-id' => $created_pages['nuts-kernels'],
					'menu-item-object'    => 'page',
					'menu-item-status'    => 'publish',
					'menu-item-type'      => 'post_type',
					'menu-item-parent-id' => $products_item_id,
				) );

				// Sub: Grains & Seeds
				wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'     => 'Grains & Seeds',
					'menu-item-object-id' => $created_pages['grains-seeds'],
					'menu-item-object'    => 'page',
					'menu-item-status'    => 'publish',
					'menu-item-type'      => 'post_type',
					'menu-item-parent-id' => $products_item_id,
				) );
			}

			// For Business (Dropdown parent)
			$business_item_id = wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'     => 'For Business',
				'menu-item-object-id' => $created_pages['for-business'],
				'menu-item-object'    => 'page',
				'menu-item-status'    => 'publish',
				'menu-item-type'      => 'post_type',
			) );

			if ( ! is_wp_error( $business_item_id ) ) {
				// Sub: For Distributors
				wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'     => 'For Distributors',
					'menu-item-object-id' => $created_pages['distributors'],
					'menu-item-object'    => 'page',
					'menu-item-status'    => 'publish',
					'menu-item-type'      => 'post_type',
					'menu-item-parent-id' => $business_item_id,
				) );

				// Sub: For Institutions & Programmes
				wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'     => 'For Institutions & Programmes',
					'menu-item-object-id' => $created_pages['institutions-programmes'],
					'menu-item-object'    => 'page',
					'menu-item-status'    => 'publish',
					'menu-item-type'      => 'post_type',
					'menu-item-parent-id' => $business_item_id,
				) );
			}

			// Contact
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'     => 'Contact',
				'menu-item-object-id' => $created_pages['contact'],
				'menu-item-object'    => 'page',
				'menu-item-status'    => 'publish',
				'menu-item-type'      => 'post_type',
			) );

			// Assign Primary Menu location
			$locations = get_theme_mod( 'nav_menu_locations' );
			if ( ! is_array( $locations ) ) {
				$locations = array();
			}
			$locations['menu-primary'] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}
}
add_action( 'after_switch_theme', 'tropical_agrifoods_theme_activation' );

/**
 * Manual setup trigger via URL parameter: /wp-admin/?setup_theme=1
 */
function tropical_agrifoods_manual_setup_trigger() {
	if ( is_admin() && current_user_can( 'manage_options' ) && isset( $_GET['setup_theme'] ) ) {
		tropical_agrifoods_theme_activation();
		wp_safe_redirect( admin_url( 'edit.php?post_type=page&setup_success=1' ) );
		exit;
	}
}
add_action( 'admin_init', 'tropical_agrifoods_manual_setup_trigger' );

/**
 * Programmatically create the "team" page and assign its template if it doesn't exist.
 */
function tropical_agrifoods_ensure_team_page() {
	if ( ! get_page_by_path( 'team' ) ) {
		$page_id = wp_insert_post( array(
			'post_title'     => 'Our Team',
			'post_content'   => '',
			'post_status'    => 'publish',
			'post_type'      => 'page',
			'post_name'      => 'team',
			'comment_status' => 'closed',
		) );
		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'page-team.php' );
		}
	}
}
add_action( 'init', 'tropical_agrifoods_ensure_team_page' );

