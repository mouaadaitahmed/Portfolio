/**
 * Mouaad Portfolio - Theme toggle (dark/light)
 * No page reload. Uses data-theme and localStorage.
 */
(function () {
  'use strict';

  const STORAGE_KEY = 'mp_theme';

  function getStoredTheme() {
    try {
      return localStorage.getItem(STORAGE_KEY);
    } catch (_) {
      return null;
    }
  }

  function setStoredTheme(theme) {
    try {
      localStorage.setItem(STORAGE_KEY, theme);
    } catch (_) {}
  }

  function getPreferredTheme() {
    if (typeof window.matchMedia !== 'function') return 'dark';
    return window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
  }

  function getInitialTheme() {
    const stored = getStoredTheme();
    if (stored === 'dark' || stored === 'light') return stored;
    return getPreferredTheme();
  }

  let currentTheme = getInitialTheme();

  function applyTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
  }

  function toggleTheme() {
    currentTheme = currentTheme === 'dark' ? 'light' : 'dark';
    setStoredTheme(currentTheme);
    applyTheme(currentTheme);
  }

  document.querySelectorAll('#mp-theme-toggle, #mp-theme-toggle-mobile').forEach(function (btn) {
    if (btn) btn.addEventListener('click', toggleTheme);
  });

  applyTheme(currentTheme);
})();
