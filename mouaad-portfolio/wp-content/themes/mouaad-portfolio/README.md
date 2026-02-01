# Mouaad Portfolio Theme

A retro neon WordPress portfolio theme for web developers. Dark/light mode, EN/FR language toggle, custom Projects CPT, and AJAX contact form.

**Domain target:** mouaad-ait-ahmed-ouhamou.com

---

## Installation

1. Copy the `mouaad-portfolio` folder into `wp-content/themes/`
2. (Optional) Add a `screenshot.png` (1200×900) for theme preview in Appearance
3. In **Appearance → Themes**, activate **Mouaad Portfolio**
4. In **Settings → Reading**, create a new page (e.g. "Home") and set it as **Your homepage** (static page)
5. In **Appearance → Customize → Portfolio Settings**, add your **Resume PDF URL**

---

## Where to Customize

### 1. Social Links & Resume

Edit `include/configs/site-config.php`:

```php
'resume_url' => 'https://your-site.com/resume.pdf',  // Fallback if not set in Customizer
'social_links' => [
    'github'   => 'https://github.com/yourusername',
    'linkedin' => 'https://linkedin.com/in/yourusername',
    'email'    => 'contact@mouaad-ait-ahmed-ouhamou.com',
],
'call_url' => '#contact',  // or external link for "Book a Call"
```

**Resume URL** can also be set in **Appearance → Customize → Portfolio Settings** (recommended).

### 2. i18n Texts (EN/FR)

Edit `assets/js/i18n.js` – the `translations` object contains all keys. Add or change entries in `en` and `fr`.

### 3. Skills

Edit `include/configs/skills-config.php` to add/remove skills and groups.

### 4. Adding Projects

- Go to **Projects → Add New** in WP Admin
- Fill in title, excerpt, featured image
- Add **Tech Stack** terms (e.g. PHP, WordPress, JS, Docker) – create them if needed
- In the meta box: Demo URL, Repo URL, and "Featured project" checkbox

---

## Theme Structure (rw-wp style)

- `include/classes/` – Autoloader, Bootstrap, CPT, DataProviders, AjaxHandler
- `include/configs/` – site-config, boot-config, skills-config
- `template-parts/` – hero, about, skills, projects, contact
- `assets/` – CSS, JS (main, i18n, toggles, contact)

---

## Features

- **Dark / Light theme** – Toggle in header, persists in localStorage, respects `prefers-color-scheme`
- **Language toggle** – EN/FR, client-side, no reload
- **Projects CPT** – Title, excerpt, featured image, tech taxonomy, demo/repo URLs, featured flag
- **Projects section** – Featured first, filter by tech (client-side), empty state when no projects
- **Contact form** – AJAX, nonce, honeypot, validation, `wp_mail()` to admin email

---

## Commands

None required. No build step. All assets are plain CSS/JS.

---

## Accessibility

- Semantic HTML, ARIA on toggles and burger
- Keyboard navigation, focus rings
- `prefers-reduced-motion` – reduces glow and disables scanlines
