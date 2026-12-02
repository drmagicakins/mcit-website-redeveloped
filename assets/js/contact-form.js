(function () {
  'use strict';

  var form = document.getElementById('contact-form');
  if (!form) return;

  var submitBtn = form.querySelector('[type="submit"]');
  var statusBox = document.getElementById('form-status');
  var originalBtnText = submitBtn ? submitBtn.textContent : 'Send Project Request';

  function clearFieldErrors() {
    form.querySelectorAll('.field-error').forEach(function (el) { el.remove(); });
    form.querySelectorAll('[aria-invalid="true"]').forEach(function (el) {
      el.removeAttribute('aria-invalid');
    });
  }

  function showFieldErrors(errors) {
    Object.keys(errors).forEach(function (key) {
      var field = form.querySelector('[name="' + key + '"]');
      if (!field) return;
      field.setAttribute('aria-invalid', 'true');
      var msg = document.createElement('p');
      msg.className = 'field-error';
      msg.textContent = errors[key];
      msg.style.color = 'var(--error)';
      msg.style.fontSize = '0.85rem';
      msg.style.marginTop = '0.35rem';
      field.insertAdjacentElement('afterend', msg);
    });
  }

  function setStatus(type, message) {
    if (!statusBox) return;
    statusBox.textContent = message;
    statusBox.setAttribute('role', 'status');
    statusBox.style.display = message ? 'block' : 'none';
    statusBox.style.color = type === 'error' ? 'var(--error)' : 'var(--success)';
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    clearFieldErrors();
    setStatus(null, '');

    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = 'Sending...';
    }

    var formData = new FormData(form);

    fetch('/api/contact.php', {
      method: 'POST',
      body: formData,
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
      .then(function (res) { return res.json().then(function (data) { return { status: res.status, data: data }; }); })
      .then(function (result) {
        if (result.data.success) {
          setStatus('success', result.data.message);
          form.reset();
        } else {
          setStatus('error', result.data.message || 'Something went wrong. Please try again.');
          if (result.data.errors) showFieldErrors(result.data.errors);
        }
      })
      .catch(function () {
        setStatus('error', 'We could not send your message. Please try again or contact us directly through WhatsApp.');
      })
      .finally(function () {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = originalBtnText;
        }
      });
  });
})();
