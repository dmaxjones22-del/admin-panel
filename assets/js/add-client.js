/**
 * Standalone Add Client page — demo save (no backend).
 */
(function () {
  'use strict';

  function init() {
    var btn = document.getElementById('addClientStubSave');
    if (!btn) return;
    btn.addEventListener('click', function () {
      var nameEl = document.getElementById('acStubName');
      if (!nameEl || !String(nameEl.value).trim()) {
        if (typeof window.showToast === 'function') {
          window.showToast('Please enter a company name.', 'error');
        }
        return;
      }
      if (typeof window.showToast === 'function') {
        window.showToast('Client saved (demo — connect your API to persist).');
      }
      setTimeout(function () {
        window.location.href = 'clients.php';
      }, 500);
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
