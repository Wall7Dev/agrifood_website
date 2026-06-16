# WordPress Theme Coding & Animation Standards

Strict development guidelines for the `tropicalagrifoods-theme` WordPress theme.

## 1. WordPress Coding Standards (WPCS)
- **Formatting**: Adhere to the official WordPress PHP, HTML, CSS, and JavaScript coding standards.
- **Naming Conventions**:
  - Class names must be capitalized words separated by underscores (e.g., `class Tropical_Agrifoods_Header {}`).
  - Functions, variables, and hooks must be lowercase words separated by underscores (e.g., `tropical_agrifoods_setup()`).
  - File names must be descriptive and lowercase, separated by hyphens (e.g., `template-tags.php`).
- **PHP Hook & Function Prefixes**:
  - Prefix ALL custom hooks (actions and filters), functions, classes, globals, variables, and constants with `tropical_agrifoods_` or `TROPICAL_AGRIFOODS_`.
  - Example: `add_action( 'wp_enqueue_scripts', 'tropical_agrifoods_enqueue_assets' );`

## 2. Security & Sanitization
- All outputs must be properly escaped using context-aware WordPress escaping functions:
  - Text: `esc_html()`, `esc_html_e()`, `esc_html__()`
  - Attributes: `esc_attr()`, `esc_attr_e()`, `esc_attr__()`
  - URLs: `esc_url()`
  - Textareas: `esc_textarea()`
  - Safe HTML: `wp_kses()` or `wp_kses_post()`
- All inputs must be sanitized before processing or saving:
  - Text fields: `sanitize_text_field()`
  - Textareas: `sanitize_textarea_field()`
  - Emails: `sanitize_email()`
- All AJAX actions and form submissions must be verified using Nonces (`wp_create_nonce()`, `check_admin_referer()`, `wp_verify_nonce()`).

## 3. Modern Styling & Layout Paradigm
- **CSS Custom Properties**: Define a centralized theme color palette, typography scales, and spacing scales as custom properties inside `:root` (e.g., `--color-primary-green`, `--font-scale-h1`, `--spacing-lg`).
- **Layouts**: Use modern layout engines (CSS Grid and Flexbox) for structural page layout. Avoid legacy floats or clearfixes.
- **Responsive Design**: Mobile-first media queries using relative units (`em`/`rem`) for fluid responsiveness across all device viewports.
- **Theme Support**: Implement full Gutenberg block editor alignment support (`align-wide`, `editor-color-palette`, etc.).

## 4. Asset Enqueueing & Performance
- All stylesheets and scripts must be enqueued via `wp_enqueue_script()` and `wp_enqueue_style()` hooked into `wp_enqueue_scripts`.
- Register libraries separately and enqueue them only where needed to optimize page load speeds.

## 5. Motion Design & Animation Integration
- **GSAP (GreenSock Animation Platform)**:
  - Enqueue the core GSAP library and standard plugins (like ScrollTrigger) cleanly via `functions.php`.
  - Ensure GSAP scripts depend on `jquery` if WordPress jquery is required, or load as standard ES6 modules/deferred scripts.
  - Implement subtle micro-animations for page transitions, interactive states, hovers, and scroll-triggered element reveals.
  - Prefix GSAP custom scripts and animation timelines to prevent scope pollution.
