/**
 * Client-side search and filter apply for .table-panel list pages (demo behavior).
 */
(function () {
  'use strict';

  function rowMatchesFilters(tr, terms) {
    if (!terms.length) return true;
    var text = (tr.textContent || '').toLowerCase();
    for (var i = 0; i < terms.length; i++) {
      if (text.indexOf(terms[i]) === -1) return false;
    }
    return true;
  }

  function getFilterTerms(panel) {
    var terms = [];
    var selects = panel.querySelectorAll('.table-filters select.filter-select');
    selects.forEach(function (sel) {
      var opt = sel.options[sel.selectedIndex];
      if (!opt) return;
      var t = (opt.textContent || '').trim();
      if (!t || /^any\b/i.test(t)) return;
      terms.push(t.toLowerCase());
    });
    return terms;
  }

  function applyFilters(panel) {
    var tbody = panel.querySelector('tbody');
    if (!tbody) return;
    var terms = getFilterTerms(panel);
    tbody.querySelectorAll('tr').forEach(function (tr) {
      tr.style.display = rowMatchesFilters(tr, terms) ? '' : 'none';
    });
  }

  function filterBySearch(panel, query) {
    var q = (query || '').trim().toLowerCase();
    var tbody = panel.querySelector('tbody');
    if (!tbody) return;
    tbody.querySelectorAll('tr').forEach(function (tr) {
      if (!q) {
        tr.style.display = '';
        return;
      }
      var text = (tr.textContent || '').toLowerCase();
      tr.style.display = text.indexOf(q) !== -1 ? '' : 'none';
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.table-panel').forEach(function (panel) {
      var searchInput = panel.querySelector('.search-box input');
      if (searchInput) {
        searchInput.addEventListener('input', function () {
          filterBySearch(panel, searchInput.value);
        });
      }

      var toolbar = panel.querySelector('.table-toolbar');
      if (!toolbar) return;

      var applyBtn = toolbar.querySelector('.table-filters .btn-primary.btn-sm');
      if (applyBtn && /apply/i.test(applyBtn.textContent || '')) {
        applyBtn.addEventListener('click', function (e) {
          e.preventDefault();
          applyFilters(panel);
        });
      }
    });
  });
})();
