# Mouaad Portfolio – WordPress + Docker

## Structure

- `mouaad-portfolio/` – WordPress site (core + wp-content)
  - `wp-content/themes/mouaad-portfolio/` – custom portfolio theme

## Quick Start

```bash
cd /home/mouaad/Portfolio
docker compose up -d
```

Then open: **http://localhost:8080**

## First-Time Setup

1. On first visit, run the WordPress install (site title, admin user, password).
2. For **Site URL** and **Home URL**, use: `http://localhost:8080`
3. After install: **Appearance → Themes** → activate **Mouaad Portfolio**
4. **Settings → Reading** → set **A static page** as homepage (create a "Home" page first)
5. **Appearance → Customize → Portfolio Settings** → add Resume PDF URL

## Stop

```bash
docker compose down
```

Data is stored in the `portfolio_db_data` volume.
