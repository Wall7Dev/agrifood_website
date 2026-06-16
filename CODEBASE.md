# Codebase Overview: Tropical AgriFoods WordPress Theme

This document provides a comprehensive overview of the `tropicalagrifoods-theme` codebase, intended to guide other agents in understanding, maintaining, and extending the project.

## 1. Project Purpose & Vision

The `tropicalagrifoods-theme` is a premium, custom-built WordPress theme for Tropical AgriFoods Ltd. Its primary goal is to present the company's brand, products, and impact with a visually appealing, editorial-style layout inspired by design principles seen in major global brands like Nestlé. The theme emphasizes:

*   **Brand Identity:** Strict adherence to the Tropical AgriFoods brand guidelines (colors, typography).
*   **User Experience:** Clean, intuitive navigation and engaging content presentation.
*   **Performance:** Optimized asset loading and efficient code.
*   **Accessibility:** Built with accessibility best practices in mind.
*   **Dynamic Content:** Automated page and menu creation for consistent site structure.
*   **Engaging Motion:** Subtle and impactful animations using modern JavaScript libraries.

## 2. Technology Stack

The theme is built upon a modern web development stack, leveraging WordPress as the core CMS:

*   **WordPress:** The underlying content management system.
*   **PHP:** Utilized for all WordPress theme functions, template logic, and server-side operations (e.g., `functions.php`, `header.php`, `footer.php`, `page-*.php`).
*   **HTML5:** Semantic and structured markup for all page components.
*   **CSS3:**
    *   **CSS Custom Properties (Design Tokens):** A robust system for managing brand colors, typography, spacing, and other design variables, primarily defined in `style.css` and extended in `assets/css/main.css`.
    *   **Flexbox & CSS Grid:** Modern layout modules used for flexible and responsive component arrangements.
    *   **Mobile-First Design:** Responsive styles are implemented with a mobile-first approach using media queries.
*   **JavaScript:**
    *   **Vanilla JavaScript:** Powers core interactive elements such as header scroll effects, mobile navigation toggles, scroll-reveal animations using `IntersectionObserver`, and numerical stat counters. Found primarily in `assets/js/main.js`.
    *   **Splide.js:** A lightweight, flexible, and accessible slider/carousel library used for the hero section.
    *   **GSAP (GreenSock Animation Platform):** A professional-grade JavaScript animation library used for creating high-performance, complex, and scroll-triggered animations. Integrated with its `ScrollTrigger` plugin. Custom animations are defined in `assets/js/animations.js`.
*   **Google Fonts:** The theme enqueues "Work Sans" for headings and "Inter" for body text to maintain a consistent typographic identity.

## 3. Key Directories and Files

The theme follows a standard WordPress theme structure with dedicated asset and rule directories:

*   **`/` (Theme Root):**
    *   `style.css`: Contains theme metadata, global CSS resets, and defines core CSS Custom Properties (Design Tokens).
    *   `functions.php`: Central file for theme setup, enqueuing scripts/styles, registering navigation menus, adding theme support, and includes logic for automatic page and menu creation on theme activation.
    *   `header.php`: Contains the site's header, navigation, and opening `<body>` and `<html>` tags.
    *   `footer.php`: Contains the site's footer, closing `<body>` and `<html>` tags, and enqueued JavaScript.
    *   `front-page.php`: The template for the static homepage.
    *   `index.php`: The main fallback template for posts and archives.
    *   `sidebar.php`: Template for displaying the sidebar.
    *   `page-*.php`: Specific templates for various static pages (e.g., `page-our-story.php`, `page-products.php`, `page-privacy.php`). These are automatically assigned during theme activation.
    *   `screenshot.png`: Theme screenshot displayed in the WordPress admin.
    *   `tasks.md`: A markdown file for tracking tasks related to theme development.
    *   `clean_content.py`, `extracted_content.md`, `Web Content-Tropical AgriFoods --anti.htm`, `Web Content-Tropical AgriFoods --anti.docx`: These files appear to be related to content extraction or processing, likely for initial content population or analysis.
*   **`assets/`:**
    *   `css/main.css`: Contains the primary, custom CSS rules for layout, components, and specific UI elements, building upon the variables defined in `style.css`.
    *   `js/main.js`: Core JavaScript for interactive elements, event listeners, and general client-side logic.
    *   `js/animations.js`: Dedicated JavaScript file for GSAP-driven animations and motion effects.
    *   `img/` (implied, based on `hero-*.jpg`, `agrifoods_logo_*.png`, `favicon.png`): Contains various image assets for the theme, including logos and hero section backgrounds.
*   **`.agents/rules/`:**
    *   `wordpress-standards.md`: Critical document outlining coding standards, security guidelines, and development best practices specifically for this WordPress theme (detailed below).
*   **`_reference_envato/`:** Contains a reference theme (`themeforest-finovate`) which likely serves as a source of inspiration or base structure. This directory should generally not be modified directly within the `tropicalagrifoods-theme` development process.

## 4. Coding Standards and Best Practices

All agents contributing to this codebase **must** adhere to the following standards, as detailed in `.agents/rules/wordpress-standards.md`:

*   **WordPress Coding Standards (WPCS):**
    *   Strict adherence to official WordPress PHP, HTML, CSS, and JavaScript coding standards for formatting and structure.
    *   **Naming Conventions:**
        *   **Classes:** Capitalized words separated by underscores (e.g., `class Tropical_Agrifoods_Header {}`).
        *   **Functions, Variables, Hooks:** Lowercase words separated by underscores (e.g., `tropical_agrifoods_setup()`).
        *   **File Names:** Descriptive, lowercase, separated by hyphens (e.g., `template-parts.php`).
    *   **Prefixing:** All custom WordPress hooks (actions, filters), functions, classes, global variables, and constants **must** be prefixed with `tropical_agrifoods_` or `TROPICAL_AGRIFOODS_` to prevent conflicts.

*   **Security & Sanitization:**
    *   **Output Escaping:** All output must be properly escaped using context-aware WordPress functions: `esc_html()`, `esc_attr()`, `esc_url()`, `esc_textarea()`, `wp_kses()`.
    *   **Input Sanitization:** All input must be sanitized before processing or saving: `sanitize_text_field()`, `sanitize_textarea_field()`, `sanitize_email()`.
    *   **Nonces:** All AJAX actions and form submissions **must** be verified using WordPress Nonces (`wp_create_nonce()`, `check_admin_referer()`, `wp_verify_nonce()`).

*   **Modern Styling & Layout:**
    *   **CSS Custom Properties:** Utilize the defined `:root` custom properties for consistent styling.
    *   **CSS Grid & Flexbox:** Prefer modern layout techniques over legacy methods.
    *   **Responsive Design:** Maintain a mobile-first approach for all responsive adjustments.
    *   **Gutenberg Support:** Ensure full compatibility with Gutenberg block editor alignments and features.

*   **Asset Enqueueing & Performance:**
    *   All stylesheets and JavaScript files **must** be enqueued using `wp_enqueue_style()` and `wp_enqueue_script()`, hooked into `wp_enqueue_scripts`.
    *   Libraries should be registered and enqueued only when and where they are needed to optimize loading performance.

*   **Motion Design & Animation Integration:**
    *   **GSAP:** Enqueue GSAP core and plugins (like ScrollTrigger) via `functions.php`. Ensure proper dependencies.
    *   Implement subtle and purposeful micro-animations and scroll-triggered reveals, avoiding gratuitous motion.
    *   Custom GSAP scripts and timelines should be prefixed to avoid global scope pollution.

## 5. Development Workflow

*   **Local Development:** Standard WordPress local development environment.
*   **Testing:** (Further details on testing procedures and frameworks are needed, but general WordPress best practices for theme development apply.)
*   **Version Control:** The project is likely managed using Git. Commit messages should be clear and concise.
*   **Deployment:** (Specific deployment procedures are not outlined in the codebase but should follow standard WordPress deployment practices.)

## 6. Future Considerations

*   **Internationalization:** The theme uses `esc_html__()` and other `__()` functions, indicating readiness for translation.
*   **Plugin Compatibility:** While not explicitly detailed, standard WordPress theme development encourages compatibility with common plugins.
*   **Performance Optimization:** Ongoing attention to asset sizes, image optimization, and efficient script execution.

This `CODEBASE.md` should be kept updated to reflect any significant changes or additions to the theme's architecture, technologies, or development practices.
