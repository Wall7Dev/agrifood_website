# Tropical Agrifoods Theme - Project Blueprint & Tasks

Central roadmap for building the premium, custom WordPress theme template for `tropicalagrifoods.com`, redesigning the Envato inspiration with modern styles inspired by `nestle.com`.

## Phase 1: Workspace Initialization & Setup
- [x] Extract reference Envato theme archive to `_reference_envato/` <!-- Note: User's assistance requested due to terminal environment restrictions -->
- [x] Review reference theme code architecture (`style.css` header, `functions.php` enqueues, template parts)
- [x] Establish target theme file structure:
  - `style.css` (Theme metadata and root variable definitions)
  - `functions.php` (Theme setup, hooks, custom enqueues)
  - `header.php` and `footer.php`
  - `index.php` and template files (`front-page.php`, `single.php`, `page.php`, `archive.php`)
  - `template-parts/` subfolders (header, footer, content, components)
  - `assets/` subfolders (css, js, images, webfonts)

## Phase 2: Core Styling & Theme Foundation
- [x] Create `style.css` with standard WordPress metadata and CSS Custom Properties (Design Tokens):
  - Primary colors (warm greens, rich earths, tropical highlights)
  - Typography scales (Outfit/Inter headings, clean body copy, fluid sizing)
  - Spacing rules (fluid margins/paddings, organic layouts inspired by Nestle)
- [x] Implement `functions.php` core setup:
  - Theme supports (custom logo, HTML5 markup, wide alignments, post thumbnails)
  - Enqueue Google Fonts (Outfit, Inter) and custom stylesheet
  - Enqueue GSAP & ScrollTrigger animation libraries (registered and enqueued cleanly)
  - Register primary and footer navigation menus

## Phase 3: Premium Layout Development (Nestle-Inspired)
- [x] **Header Component**:
  - Semi-transparent glassmorphism bar with smooth scrolling logo shrink
  - Premium navigation drawer or full-screen menu overlay with GSAP transitions
- [x] **Footer Component**:
  - Multi-column editorial footer with clean layout, email sign-up, and copyright
- [x] **Hero Section (Front Page)**:
  - Immersive editorial layout featuring bold serif/sans-serif typography
  - GSAP reveal animation on load (slide-up, text opacity, image scale-down)
- [x] **About / Brand Values Section**:
  - Nestle-like asymmetrical layout highlighting organic and natural food sourcing
  - Split text animations on scroll
- [x] **Products / Categories Showcases**:
  - Responsive CSS Grid layouts for products card
  - Hover effects featuring smooth scales and detail reveals
- [x] **News & Sustainability Blog Grid**:
  - Editorial cards with organic tropical padding and elegant hover states

## Phase 4: Motion Design & Interactive Polish
- [x] GSAP ScrollTrigger element fades, staggered reveals, and parallax background images
- [x] Page scroll progress bar and micro-interactions for links/buttons
- [x] Ensure smooth scrolling compatibility (Lenis scroll or native smooth-scroll behavior)
- [x] Implement animations with fallbacks for systems with `prefers-reduced-motion`

## Phase 5: WPCS Compliance, Security & Verification
- [x] Review all custom PHP code to ensure prefixing (`tropical_agrifoods_`) and coding standards compliance
- [x] Implement sanitization and escaping for all user/database outputs
- [x] Manual responsive review across multiple viewports
- [x] Verification walkthrough and performance audit
