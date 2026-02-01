/**
 * Mouaad Portfolio - AJAX Contact Form
 */
(function () {
  'use strict';

  const form = document.getElementById('mp-contact-form');
  const resultEl = document.getElementById('mp-contact-result');

  if (!form || !resultEl) return;

  form.addEventListener('submit', function (e) {
    e.preventDefault();

    const submitBtn = form.querySelector('[type="submit"]');
    const originalText = submitBtn ? submitBtn.textContent : '';

    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = 'Sending…';
    }

    const formData = new FormData(form);
    formData.append('nonce', typeof mpContact !== 'undefined' ? mpContact.nonce : '');
    formData.append('action', typeof mpContact !== 'undefined' ? mpContact.action : 'portfolio_contact');

    const url = typeof mpContact !== 'undefined' ? mpContact.ajaxUrl : '';
    if (!url) {
      showResult('error', 'Configuration error.');
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
      }
      return;
    }

    fetch(url, {
      method: 'POST',
      body: formData,
      credentials: 'same-origin',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
      },
    })
      .then(function (res) {
        return res.json();
      })
      .then(function (data) {
        if (data.success) {
          showResult('success', data.data && data.data.message ? data.data.message : 'Thank you!');
          form.reset();
        } else {
          showResult('error', data.data && data.data.message ? data.data.message : 'Something went wrong.');
        }
      })
      .catch(function () {
        showResult('error', 'Network error. Please try again.');
      })
      .finally(function () {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = originalText;
        }
      });
  });

  function showResult(type, message) {
    resultEl.hidden = false;
    resultEl.className = 'mp-contact-form__result mp-' + type;
    resultEl.textContent = message;
    resultEl.setAttribute('role', 'status');
  }
})();
