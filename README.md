# Flavor Starter — Custom WordPress Theme

A custom WordPress theme built from scratch demonstrating modern WordPress development practices: custom post types, Advanced Custom Fields (ACF) integration, PHP template hierarchy, responsive SCSS styling compiled via Webpack, and accessible, user-centered design.

## Live Demo

> _Screenshot or URL here once deployed._

## Skills Demonstrated

| Skill | Implementation |
|---|---|
| **WordPress (themes, pages, content management)** | Full template hierarchy: `front-page.php`, `single-project.php`, `archive-project.php`, `page.php`, `index.php`, `404.php` with reusable template parts |
| **PHP in WordPress context** | `functions.php` with theme support, asset enqueue, CPT/taxonomy registration; `WP_Query` loops; PHP template tags throughout |
| **Advanced Custom Fields (ACF)** | 3 field groups registered via PHP (`inc/acf-fields.php`): Homepage Hero, Flexible Content sections (Features, Testimonials, CTA), Project metadata (gallery, tech stack, status, URLs) |
| **Build processes (npm, Webpack)** | `webpack.config.js` compiling SCSS → CSS and bundling JS with `MiniCssExtractPlugin` and `CssMinimizerPlugin`; `npm run dev` (watch) and `npm run build` (production) |
| **GitHub workflow** | Incremental commits, feature branches, `.gitignore`, and ACF JSON sync for version-controlled field configs |
| **UX / User-centered design** | Mobile-first responsive grid, accessible skip link, `aria` attributes, `focus-visible` outlines, semantic HTML5 landmarks, BEM CSS methodology |

## Project Structure

```
flavor-starter/
├── acf-json/                  # ACF field group JSON (auto-synced)
├── inc/
│   ├── acf-fields.php         # ACF field groups registered via PHP
│   └── template-helpers.php   # Reusable rendering functions
├── src/
│   ├── js/main.js             # Mobile nav, smooth scroll, lazy fade
│   └── scss/main.scss         # Full responsive stylesheet (BEM)
├── template-parts/
│   ├── hero.php               # ACF hero section
│   ├── section-features.php   # ACF repeater → feature cards
│   ├── section-testimonials.php
│   ├── section-cta.php        # CTA banner
│   └── card-project.php       # Project card for grids
├── 404.php
├── archive-project.php        # Project archive with pagination
├── footer.php
├── front-page.php             # ACF flexible content + WP_Query
├── functions.php              # Theme setup, enqueue, CPT, ACF config
├── header.php                 # Sticky header, accessible nav
├── index.php                  # Blog fallback
├── page.php
├── single-project.php         # Project detail with ACF fields
├── style.css                  # Theme declaration
├── package.json               # npm scripts + Webpack deps
└── webpack.config.js          # SCSS + JS build pipeline
```

## Getting Started

### Prerequisites

- [LocalWP](https://localwp.com/) (or any local WordPress environment)
- Node.js 18+
- [Advanced Custom Fields](https://www.advancedcustomfields.com/) plugin (free version works)

### Installation

1. **Clone into your themes directory:**
   ```bash
   cd /path/to/wordpress/wp-content/themes/
   git clone https://github.com/YOUR_USERNAME/flavor-starter.git
   ```

2. **Install dependencies and build assets:**
   ```bash
   cd flavor-starter
   npm install
   npm run build
   ```

3. **Activate the theme** in WordPress Admin → Appearance → Themes.

4. **Install & activate ACF** plugin — field groups will auto-register from `inc/acf-fields.php`.

5. **Set up the front page:**
   - Create a page (e.g., "Home")
   - Go to Settings → Reading → set "A static page" → select "Home"
   - Edit the page to populate the ACF hero and flexible content fields

6. **Add projects:**
   - Go to Projects → Add New in the dashboard
   - Fill in content + ACF fields (tech stack, status, URLs, gallery)

### Development

```bash
npm run dev     # Webpack watch mode — auto-recompiles on save
npm run build   # Production build with minification
```

## Custom Post Types

### Project (`project`)
- **Archive:** `/projects/`
- **Single:** `/projects/{slug}/`
- **ACF fields:** Live URL, Repository URL, Technologies (comma-separated), Status (select), Screenshot Gallery

### Project Category (taxonomy)
- Hierarchical taxonomy attached to the Project CPT for filtering/categorization.

## ACF Field Groups

| Group | Location | Fields |
|---|---|---|
| Homepage Hero | Front Page | Heading, Subheading, Background Image, CTA Text, CTA URL |
| Homepage Sections | Front Page | Flexible Content: Features (repeater cards), Testimonials (repeater), CTA Banner |
| Project Details | Project CPT | Live URL, Repo URL, Technologies, Status, Gallery |

## Accessibility

- Skip-to-content link
- `aria-expanded` on mobile nav toggle
- `aria-label` on all navigation landmarks
- `focus-visible` outline styling
- Semantic HTML5 elements (`<header>`, `<main>`, `<footer>`, `<nav>`, `<article>`)
- `loading="lazy"` on images with IntersectionObserver fade-in

## License

GPL-2.0-or-later — consistent with WordPress licensing.
