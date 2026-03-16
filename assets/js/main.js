/**
 * IronPDF for C++ — Main JS
 * Handles signup form submissions and minor UI interactions.
 */

(function () {
  'use strict';

  /* ------------------------------------------------------------------
     Helper: Validate email
  ------------------------------------------------------------------ */
  function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.trim());
  }

  /* ------------------------------------------------------------------
     Helper: Show feedback message
  ------------------------------------------------------------------ */
  function showFeedback(feedbackEl, message, type) {
    feedbackEl.textContent = message;
    feedbackEl.className = 'form-feedback ' + type;
    feedbackEl.style.display = 'block';

    setTimeout(function () {
      feedbackEl.style.display = 'none';
    }, 5000);
  }

  /* ------------------------------------------------------------------
     Handle a signup form submit
  ------------------------------------------------------------------ */
  function handleSignup(formEl, inputEl, feedbackEl) {
    var email = inputEl.value.trim();

    if (!email) {
      showFeedback(feedbackEl, 'Please enter your email address.', 'error');
      inputEl.focus();
      return;
    }

    if (!isValidEmail(email)) {
      showFeedback(feedbackEl, 'Please enter a valid email address.', 'error');
      inputEl.focus();
      return;
    }

    /* AJAX submission to CodeIgniter signup endpoint */
    var xhr = new XMLHttpRequest();
    xhr.open('POST', '/signup', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

    xhr.onload = function () {
      if (xhr.status === 200) {
        try {
          var res = JSON.parse(xhr.responseText);
          if (res.success) {
            showFeedback(feedbackEl, res.message || 'You\'re on the list! We\'ll be in touch.', 'success');
            inputEl.value = '';
          } else {
            showFeedback(feedbackEl, res.message || 'Something went wrong. Please try again.', 'error');
          }
        } catch (e) {
          showFeedback(feedbackEl, 'Unexpected error. Please try again.', 'error');
        }
      } else {
        showFeedback(feedbackEl, 'Server error. Please try again later.', 'error');
      }
    };

    xhr.onerror = function () {
      showFeedback(feedbackEl, 'Network error. Please check your connection.', 'error');
    };

    xhr.send('email=' + encodeURIComponent(email));
  }

  /* ------------------------------------------------------------------
     Bind signup forms on DOMContentLoaded
  ------------------------------------------------------------------ */
  document.addEventListener('DOMContentLoaded', function () {

    /* Hero signup form */
    var heroForm     = document.getElementById('heroSignupForm');
    var heroInput    = document.getElementById('heroEmailInput');
    var heroFeedback = document.getElementById('heroFeedback');

    if (heroForm) {
      heroForm.addEventListener('submit', function (e) {
        e.preventDefault();
        handleSignup(heroForm, heroInput, heroFeedback);
      });
    }

    /* Bottom signup form */
    var bottomForm     = document.getElementById('bottomSignupForm');
    var bottomInput    = document.getElementById('bottomEmailInput');
    var bottomFeedback = document.getElementById('bottomFeedback');

    if (bottomForm) {
      bottomForm.addEventListener('submit', function (e) {
        e.preventDefault();
        handleSignup(bottomForm, bottomInput, bottomFeedback);
      });
    }

    /* ------------------------------------------------------------------
       Smooth scroll for any anchor links
    ------------------------------------------------------------------ */
    document.querySelectorAll('a[href^="#"]').forEach(function (link) {
      link.addEventListener('click', function (e) {
        var target = document.querySelector(link.getAttribute('href'));
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    });

  });

})();
