# Tropical AgriFoods WordPress Theme

A premium, custom-coded WordPress theme built for **Tropical AgriFoods Ltd**. Designed to deliver a Nestle-level editorial experience, it integrates modern design tokens, fluid typography, dark mode capability, and interactive GSAP animations.

---

## 🌟 Key Features

- **Custom Page Templates**: Premium editorial layouts for Our Story, Our Impact, Team, Quality & Safety, Products, Distributors, Institutions, Nutrition Info, and more.
- **Interactive Accordion System**: Fully styled, lightweight, Vanilla JS accordions on the FAQ page with rotating chevron indicators and sticky category sidebar.
- **Glassmorphic Navigation Bar**: Responsive navigation with dropdown menus, mobile menu drawer, and language selector.
- **Cinematic Dark Mode**: Sitewide dark mode support, toggled via a smooth checkbox slider on the brand-bar, persisting settings to `localStorage`.
- **Fluid Typography**: Responsive typography and spacing systems powered by CSS custom properties and clamp scaling.
- **Performance-Focused Animations**: Clean entrances and animations utilizing GSAP, ScrollTrigger, and Splide.js loaded via CDN.

---

## 🛠️ Prerequisites

To run and host this theme locally or in production, you will need:

1. **WordPress**: A local or production installation of WordPress (v5.8+ recommended).
2. **PHP**: Version 7.4 or higher.
3. **Database**: MySQL 5.7+ or MariaDB 10.3+.
4. **Local Server Environment** (Optional for local testing): [LocalWP](https://localwp.com/), XAMPP, MAMP, or Docker.

---

## 🚀 Installation & Local Setup

### 1. Place the Theme Folder
Download or clone this theme repository and place the folder into your WordPress themes directory:
```bash
/wp-content/themes/tropicalagrifoods-theme/
```

### 2. Activate the Theme
1. Log in to your WordPress dashboard (`/wp-admin`).
2. Navigate to **Appearance > Themes**.
3. Locate **Tropical AgriFoods** and click **Activate**.

### 3. Initialize Pages and Menus (Automatic Setup)
The theme includes an automatic activation script that creates all the required pages (Our Story, Our Impact, Products, Distributors, FAQ, etc.), assigns their templates, and configures the main primary navigation menu.

To trigger this setup:
1. Ensure you are logged in as an Administrator.
2. Navigate to the following URL in your browser:
   ```text
   http://<your-local-site-url>/wp-admin/?setup_theme=1
   ```
3. Once completed, you will be redirected to the Pages screen. The main menus and page routes will now be fully configured.

---

## 📂 Codebase Architecture

- **`style.css`**: Core theme metadata and CSS variables defining the brand color palette, font declarations, spacing tokens, and borders.
- **`assets/css/main.css`**: Component-specific and layout-specific styling for the entire website.
- **`assets/js/main.js`**: Main interactive script handling mobile drawer menus, dropdown states, dark mode toggle, Splide carousel initialization, and FAQ accordions.
- **`assets/js/animations.js`**: Motion effects and scroll reveals powered by GSAP and ScrollTrigger.
- **`header.php` / `footer.php`**: Global site headers and footers (incorporates announcement bar, navigation drawer, and bilingual links).
- **`page-*.php`**: Custom templates containing structured, accessible semantic markup for page routes.

---

## 💻 Local Development

When editing the theme stylesheet or javascript files:
- All core styling changes should be made to [main.css](file:///c:/Users/Ghost/Desktop/Github%20Desktop/tropicalagrifoods-theme/assets/css/main.css).
- Standard WordPress page structure is defined in [header.php](file:///c:/Users/Ghost/Desktop/Github%20Desktop/tropicalagrifoods-theme/header.php), [footer.php](file:///c:/Users/Ghost/Desktop/Github%20Desktop/tropicalagrifoods-theme/footer.php), and individual template files.
- Assets like logos and icons are served from the `/assets/` directory.

---

## 🌐 Self-Hosting & Deployment

1. **Production Assets**: Verify that image URLs mapped inside the custom page templates (pointing to `/assets/...`) resolve properly on the production domain.
2. **Export Database / Setup**: If deploying to production, you can either run the `?setup_theme=1` trigger link on production to set up the page architecture instantly, or migrate your local database using tools like *WP Migrate DB* or *All-in-One WP Migration*.
