# mouaad-portfolio Theme – Proposed File Structure

```
mouaad-portfolio/
├── style.css                      # Theme header + base imports
├── functions.php                  # Entry point, Autoloader, Bootstrap
├── front-page.php                 # One-page layout
├── index.php                      # Fallback
├── header.php
├── footer.php
├── screenshot.png                 # Theme preview (generate)
├── README.md
│
├── include/
│   ├── classes/
│   │   ├── Autoloader.php
│   │   ├── Bootstrap.php
│   │   ├── Trait/
│   │   │   ├── UseSingleton.php
│   │   │   └── UseConfig.php
│   │   ├── Project/
│   │   │   ├── ProjectPostType.php
│   │   │   ├── ProjectMetaBox.php
│   │   │   └── TechTaxonomy.php
│   │   ├── DataProvider/
│   │   │   ├── HeroDataProvider.php
│   │   │   ├── AboutDataProvider.php
│   │   │   ├── SkillsDataProvider.php
│   │   │   ├── ProjectsDataProvider.php
│   │   │   └── ContactDataProvider.php
│   │   └── Contact/
│   │       └── AjaxHandler.php
│   ├── configs/
│   │   ├── boot-config.php
│   │   ├── site-config.php
│   │   └── skills-config.php
│   └── functions/
│       └── helpers.php
│
├── template-parts/
│   ├── hero.php
│   ├── about.php
│   ├── skills.php
│   ├── projects.php
│   ├── contact.php
│   └── project-card.php
│
└── assets/
    ├── css/
    │   └── main.css
    ├── js/
    │   ├── main.js
    │   ├── i18n.js
    │   ├── toggles.js
    │   └── contact.js
    └── img/
        └── logo.svg
```
