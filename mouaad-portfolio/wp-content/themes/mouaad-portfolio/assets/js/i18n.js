/**
 * Mouaad Portfolio - Client-side i18n (EN/FR)
 * No page reload. Uses data-i18n="key" and localStorage.
 */
(function () {
  'use strict';

  const STORAGE_KEY = 'mp_lang';

  const translations = {
    en: {
      nav_about: 'About',
      nav_skills: 'Skills',
      nav_projects: 'Projects',
      nav_contact: 'Contact',
      nav_resume: 'Resume',
      hero_name: 'Mouaad Ait Ahmed Ouhamou',
      hero_subtitle: 'Web Developer • WordPress / PHP',
      hero_cta_book: 'Book a Call',
      hero_cta_resume: 'Download Resume',
      about_title: 'About',
      about_p1: 'Web developer specializing in WordPress and PHP. I build clean, performant websites and custom solutions. I also enjoy working with Laravel and Symfony when the project calls for it.',
      about_p2: 'This portfolio is built with WordPress so I can easily add and manage projects from the admin—no code deploy needed for new case studies.',
      skills_title: 'Skills',
      skills_frontend: 'Frontend',
      skills_backend: 'Backend',
      skills_tools: 'Tools',
      projects_title: 'Projects',
      projects_filter_all: 'All',
      projects_empty: 'Projects coming soon…',
      project_demo: 'Demo',
      project_repo: 'Repo',
      contact_title: 'Contact',
      contact_name: 'Name',
      contact_email: 'Email',
      contact_message: 'Message',
      contact_submit: 'Send Message',
      btn_theme: 'Theme',
    },
    fr: {
      nav_about: 'À propos',
      nav_skills: 'Compétences',
      nav_projects: 'Projets',
      nav_contact: 'Contact',
      nav_resume: 'CV',
      hero_name: 'Mouaad Ait Ahmed Ouhamou',
      hero_subtitle: 'Développeur Web • WordPress / PHP',
      hero_cta_book: 'Réserver un appel',
      hero_cta_resume: 'Télécharger le CV',
      about_title: 'À propos',
      about_p1: 'Développeur web spécialisé en WordPress et PHP. Je conçois des sites propres et performants ainsi que des solutions sur mesure. J\'aime aussi travailler avec Laravel et Symfony quand le projet le demande.',
      about_p2: 'Ce portfolio est construit avec WordPress pour pouvoir ajouter et gérer facilement des projets depuis l\'admin—pas besoin de redéployer le code pour de nouvelles études de cas.',
      skills_title: 'Compétences',
      skills_frontend: 'Frontend',
      skills_backend: 'Backend',
      skills_tools: 'Outils',
      projects_title: 'Projets',
      projects_filter_all: 'Tous',
      projects_empty: 'Projets à venir…',
      project_demo: 'Démo',
      project_repo: 'Repo',
      contact_title: 'Contact',
      contact_name: 'Nom',
      contact_email: 'Email',
      contact_message: 'Message',
      contact_submit: 'Envoyer',
      btn_theme: 'Thème',
    },
  };

  function getStoredLang() {
    try {
      return localStorage.getItem(STORAGE_KEY) || null;
    } catch (_) {
      return null;
    }
  }

  function setStoredLang(lang) {
    try {
      localStorage.setItem(STORAGE_KEY, lang);
    } catch (_) {}
  }

  function getInitialLang() {
    const stored = getStoredLang();
    if (stored && (stored === 'en' || stored === 'fr')) return stored;
    const nav = navigator.language || navigator.userLanguage || '';
    return nav.startsWith('fr') ? 'fr' : 'en';
  }

  let currentLang = getInitialLang();

  function updateAllElements() {
    const dict = translations[currentLang] || translations.en;
    document.querySelectorAll('[data-i18n]').forEach(function (el) {
      const key = el.getAttribute('data-i18n');
      if (dict[key] !== undefined) {
        if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
          if (el.placeholder !== undefined) el.placeholder = dict[key];
        } else {
          el.textContent = dict[key];
        }
      }
    });

    // Update lang toggle buttons
    document.querySelectorAll('#mp-lang-toggle, #mp-lang-toggle-mobile').forEach(function (btn) {
      btn.textContent = currentLang === 'en' ? 'FR' : 'EN';
    });

    document.documentElement.setAttribute('lang', currentLang);
  }

  function toggleLang() {
    currentLang = currentLang === 'en' ? 'fr' : 'en';
    setStoredLang(currentLang);
    var main = document.querySelector('.mp-main');
    if (main) {
      main.classList.add('mp-lang-switching');
      setTimeout(function () {
        updateAllElements();
        main.classList.remove('mp-lang-switching');
      }, 80);
    } else {
      updateAllElements();
    }
  }

  document.querySelectorAll('#mp-lang-toggle, #mp-lang-toggle-mobile').forEach(function (btn) {
    if (btn) btn.addEventListener('click', toggleLang);
  });

  // Initial load
  updateAllElements();
})();
