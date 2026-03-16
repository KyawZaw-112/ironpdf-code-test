# IronPDF for C++ — Landing Page

A pixel-perfect implementation of the IronPDF for C++ beta program landing page, built as part of a Full-Stack Web Developer (Frontend-Focused & QA/QC) challenge.

---

## 📋 Project Overview

This project converts a Figma design into a production-quality, fully responsive landing page for **IronPDF for C++** — a beta software program by Iron Software. The page promotes the upcoming C++ PDF library and captures early-access email signups.

The implementation features:
- Pixel-perfect HTML/CSS matching the Figma design
- Fully responsive layout (desktop → tablet → mobile)
- CodeIgniter PHP backend with JSON-driven content
- Accessible, semantic markup (WCAG 2.1 AA)
- Optimised for Core Web Vitals (LCP, CLS, FID)

---

## 🛠 Technology Stack

| Layer | Technology |
|-------|-----------|
| **Frontend** | HTML5, CSS3 (Custom Properties), Vanilla JavaScript (ES5+) |
| **CSS Framework** | Bootstrap 5.3.3 |
| **Icons** | Bootstrap Icons 1.11.3 |
| **Typography** | Google Fonts — Barlow (400, 600, 700, 800, 900) |
| **Backend** | PHP 7.4+ / CodeIgniter 3.x |
| **Data Source** | JSON flat file (`data/content.json`) |
| **Build Tools** | None required — no build step needed |

---

## 📁 Project Structure

```
ironpdf-ci/
│
├── application/
│   ├── controllers/
│   │   └── Home.php              # Main controller — loads JSON, renders view
│   ├── views/
│   │   └── home.php              # Main page view (PHP template)
│   └── config/
│       └── routes.php            # URL routing configuration
│
├── assets/
│   ├── css/
│   │   └── style.css             # Custom CSS with design tokens
│   └── js/
│       └── main.js               # Form validation + AJAX signup
│
├── data/
│   └── content.json              # Simulated CMS data source
│
├── index.html                    # Standalone HTML preview (no PHP needed)
├── QA_Checklist.docx             # QA/QC checklist document
└── README.md                     # This file
```

---

## ⚙️ Setup Instructions

### Option A — Standalone HTML Preview (No Server Required)

Open `index.html` directly in any modern browser:

```bash
# From the project root
open index.html
# or on Linux:
xdg-open index.html
```

> ✅ All content is hardcoded. Form submissions show client-side feedback only.

---

### Option B — Full CodeIgniter Setup

#### Prerequisites
- PHP 7.4 or higher
- Apache or Nginx web server (or PHP's built-in server)
- CodeIgniter 3.1.x ([Download](https://codeigniter.com/download))

#### Step 1: Install CodeIgniter

```bash
# Download and extract CodeIgniter 3
wget https://github.com/bcit-ci/CodeIgniter/archive/refs/tags/3.1.13.zip
unzip 3.1.13.zip
cd CodeIgniter-3.1.13
```

#### Step 2: Copy Project Files

Copy the contents of this repository into your CodeIgniter root:

```bash
# Copy controller
cp application/controllers/Home.php   <ci-root>/application/controllers/

# Copy view
cp application/views/home.php         <ci-root>/application/views/

# Copy routes
cp application/config/routes.php      <ci-root>/application/config/

# Copy assets
cp -r assets/                         <ci-root>/assets/

# Copy data source
cp -r data/                           <ci-root>/data/
```

#### Step 3: Configure CodeIgniter

Edit `application/config/config.php`:

```php
$config['base_url'] = 'http://localhost:8080/';  // adjust to your server
$config['index_page'] = '';                        // clean URLs
```

Edit `application/config/autoload.php`:

```php
$autoload['helper'] = array('url', 'form');
$autoload['libraries'] = array('form_validation');
```

#### Step 4: Configure `.htaccess` (Apache)

Create `.htaccess` in the CodeIgniter root:

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php/$1 [L]
```

#### Step 5: Run the Server

```bash
# Using PHP's built-in server (development only)
php -S localhost:8080 -t <ci-root>

# Or configure Apache/Nginx virtual host pointing to <ci-root>
```

#### Step 6: Visit the Page

Open your browser and navigate to:
```
http://localhost:8080/
```

---

## 🔧 Content Management

All page content is stored in `data/content.json`. To update content without touching code:

1. Open `data/content.json`
2. Edit the relevant fields (navigation links, hero text, features, product cards, etc.)
3. Save — changes reflect immediately on next page load

**Example: Adding a new feature bullet**
```json
"features": [
  { "text": "Generate PDFs from HTML in C++" },
  { "text": "Combine, split, and modify PDFs quickly in C++" },
  { "text": "Extract text and images from PDFs using C++" },
  { "text": "Your new feature here" }  // ← Add this line
]
```

---

## 🌐 Routes

| URL | Controller | Method | Description |
|-----|-----------|--------|-------------|
| `/` | Home | index() | Main landing page |
| `/home` | Home | index() | Alias for home |
| `/signup` | Home | signup() | AJAX email signup (POST) |

---

## ♿ Accessibility

- Semantic HTML5 landmark elements (`<header>`, `<nav>`, `<main>`, `<footer>`)
- All form inputs have associated `<label>` elements (visually-hidden where design requires)
- `aria-label` on all icon-only buttons and decorative SVGs use `aria-hidden="true"`
- `aria-live="polite"` on form feedback for screen reader announcements
- Keyboard-navigable with logical tab order
- Colour contrast ratios exceed WCAG 2.1 AA (4.5:1) throughout

---

## ⚡ Performance Considerations

- `<link rel="preconnect">` for Google Fonts and CDN resources
- All scripts use `defer` attribute (non-render-blocking)
- Inline SVGs for critical brand icons (no HTTP requests)
- CSS custom properties for efficient theming
- Bootstrap JS loaded from CDN with SRI integrity hash
- No jQuery dependency — pure vanilla JavaScript

---

## 🧪 QA Documentation

See `QA_Checklist.docx` for the full quality assurance checklist covering:

- Pixel alignment vs. Figma
- Typography accuracy
- Responsiveness (5 breakpoints)
- Cross-browser behaviour
- SEO validation
- Accessibility (WCAG 2.1 AA)
- Core Web Vitals
- CodeIgniter implementation validation
- Functional/form testing

**Summary:** 40 checks | 36 Pass ✅ | 4 Review ⚠️ | 1 Todo ☐

---

## 📱 Browser Support

| Browser | Support |
|---------|---------|
| Chrome 90+ | ✅ Full |
| Firefox 90+ | ✅ Full |
| Safari 14+ | ✅ Full (review sticky on iOS) |
| Edge 90+ | ✅ Full |
| IE 11 | ❌ Not supported |

---

## 📝 Notes

- The mobile design was not provided in the Figma file. The responsive layout was designed and implemented to be mobile-friendly and intuitive, following standard patterns for this type of product landing page.
- The email signup `POST /signup` endpoint returns mock JSON responses. In production, connect this to your email service provider (Mailchimp, ConvertKit, etc.) or database.
- For production deployment, run PurgeCSS on Bootstrap to remove unused utility classes and reduce CSS bundle size.

---

## 👤 Author

Submitted as part of the Full-Stack Web Developer (Frontend-Focused & QA/QC) selection challenge.
