/**
 * Add Project — slug from name; repeatable Define Management rows (role + manager name);
 * optional reporting hierarchy (branch fields only; no Define Management link).
 */
(function () {
  'use strict';

  var LS_SAVED_PEOPLE = 'adminPanel_savedPeople_v1';
  var LS_ADD_PROJECT_DRAFT = 'adminPanel_addProject_draft_v1';
  var LS_DRAFT_DISMISSED = 'adminPanel_addProject_draftDismissed_v1';

  function newManagerRowId() {
    return 'dm-' + Date.now().toString(36) + '-' + Math.random().toString(36).slice(2, 10);
  }

  function newSavedPersonId() {
    return 'sp-' + Date.now().toString(36) + '-' + Math.random().toString(36).slice(2, 10);
  }

  function newHierarchyNodeId() {
    if (typeof crypto !== 'undefined' && crypto.randomUUID) {
      return 'mh-n-' + crypto.randomUUID();
    }
    return 'mh-n-' + Date.now().toString(36) + '-' + Math.random().toString(36).slice(2, 12);
  }

  function createHierarchyNode() {
    return {
      id: newHierarchyNodeId(),
      name: '',
      position: 'New branch',
      company: '',
      email: '',
      phone: '',
      photo: '',
      children: []
    };
  }

  /** Wraps all top-level org-chart nodes so the project lead can have siblings (same JSON v:2). */
  function createVirtualRoot() {
    return {
      id: newHierarchyNodeId(),
      _virtualRoot: true,
      name: '',
      position: '',
      company: '',
      email: '',
      phone: '',
      children: []
    };
  }

  function escapeAttr(s) {
    return String(s)
      .replace(/&/g, '&amp;')
      .replace(/"/g, '&quot;')
      .replace(/</g, '&lt;');
  }

  function escapeHtmlText(s) {
    var div = document.createElement('div');
    div.textContent = s;
    return div.innerHTML;
  }

  function valById(id) {
    var el = document.getElementById(id);
    return el ? String(el.value) : '';
  }

  function setValById(id, v) {
    var el = document.getElementById(id);
    if (el) el.value = v || '';
  }

  function gatherDraftSnapshot() {
    if (typeof window.__flushHierarchyTree === 'function') {
      window.__flushHierarchyTree();
    }
    var statusEl = document.querySelector('input[name="status"]:checked');
    return {
      v: 1,
      ts: Date.now(),
      project_name: valById('ap-project-name'),
      project_slug: valById('ap-project-slug'),
      status: statusEl ? statusEl.value : 'active',
      project_start_date: valById('ap-project-start'),
      project_end_date: valById('ap-project-end'),
      define_management:
        typeof window.__gatherDefineManagementRows === 'function' ? window.__gatherDefineManagementRows() : [],
      management_hierarchy_enabled: !!(document.getElementById('managementHierarchyEnabled') || {}).checked,
      management_hierarchy_json: valById('managementHierarchyJson') || ''
    };
  }

  function applyDraftSnapshot(d) {
    if (!d || d.v !== 1) return;
    setValById('ap-project-name', d.project_name || '');
    setValById('ap-project-slug', d.project_slug || '');
    document.querySelectorAll('input[name="status"]').forEach(function (r) {
      r.checked = r.value === (d.status || 'active');
    });
    setValById('ap-project-start', d.project_start_date || '');
    setValById('ap-project-end', d.project_end_date || '');
    if (typeof window.__applyDefineManagementDraft === 'function' && d.define_management) {
      window.__applyDefineManagementDraft(d.define_management);
    }
    if (typeof window.__applyHierarchyDraft === 'function') {
      window.__applyHierarchyDraft(d.management_hierarchy_json || '', !!d.management_hierarchy_enabled);
    }
  }

  function loadSavedPeople() {
    try {
      var raw = localStorage.getItem(LS_SAVED_PEOPLE);
      if (!raw) return [];
      var arr = JSON.parse(raw);
      return Array.isArray(arr) ? arr : [];
    } catch (e) {
      return [];
    }
  }

  function persistSavedPeople(arr) {
    try {
      localStorage.setItem(LS_SAVED_PEOPLE, JSON.stringify(arr));
    } catch (e) {}
  }

  function initSavedPeopleDirectory() {
    var saveBtn = document.getElementById('savedPersonSaveBtn');
    var listEl = document.getElementById('savedPeopleList');
    var emptyEl = document.getElementById('savedPeopleEmpty');
    var fn = document.getElementById('sp-fullname');
    var email = document.getElementById('sp-email');
    var phone = document.getElementById('sp-phone');
    var addSelect = document.getElementById('savedPeopleAddSelect');
    var addBtn = document.getElementById('savedPeopleAddBtn');
    if (!saveBtn || !listEl) return;

    function addSavedPersonToProjectById(id) {
      if (!id || !window.__addDefineManagementRow) return;
      var people = loadSavedPeople();
      var p = null;
      for (var i = 0; i < people.length; i++) {
        if (people[i].id === id) {
          p = people[i];
          break;
        }
      }
      if (!p) return;
      var dmList = document.getElementById('defineManagementList');
      var dmRows = dmList ? dmList.querySelectorAll('.define-management-row') : [];
      if (dmRows.length === 1) {
        var only = dmRows[0];
        var rn = only.querySelector('input[name="define_management_name[]"]');
        var rr = only.querySelector('input[name="define_management_role[]"]');
        if (rn && rr && !String(rn.value).trim() && !String(rr.value).trim()) {
          rr.value = '';
          rn.value = p.name || '';
          if (typeof showToast === 'function') showToast('Added to project.');
          return;
        }
      }
      window.__addDefineManagementRow({ role: '', name: p.name || '' });
      if (typeof showToast === 'function') showToast('Added to project.');
    }

    function populateAddDropdown() {
      if (!addSelect) return;
      var people = loadSavedPeople();
      var cur = addSelect.value;
      addSelect.innerHTML = '<option value="">Select a saved person…</option>';
      people.forEach(function (p) {
        var opt = document.createElement('option');
        opt.value = p.id;
        opt.textContent = p.name || '(unnamed)';
        addSelect.appendChild(opt);
      });
      if (cur && people.some(function (x) { return x.id === cur; })) {
        addSelect.value = cur;
      }
    }

    function render() {
      var people = loadSavedPeople();
      listEl.innerHTML = '';
      people.forEach(function (p) {
        var card = document.createElement('div');
        card.className = 'saved-people-card';
        card.setAttribute('role', 'listitem');
        card.innerHTML =
          '<div class="saved-people-card-main">' +
          '<span class="saved-people-card-name">' +
          escapeHtmlText(p.name || '') +
          '</span>' +
          (p.email ? '<span class="saved-people-card-meta">' + escapeHtmlText(p.email) + '</span>' : '') +
          (p.phone ? '<span class="saved-people-card-meta">' + escapeHtmlText(p.phone) + '</span>' : '') +
          '</div>' +
          '<div class="saved-people-card-actions">' +
          '<button type="button" class="btn btn-outline btn-sm saved-people-remove" data-id="' +
          escapeAttr(p.id) +
          '">Remove</button>' +
          '</div>';
        listEl.appendChild(card);
      });
      if (emptyEl) {
        emptyEl.hidden = people.length > 0;
        emptyEl.setAttribute('aria-hidden', people.length > 0 ? 'true' : 'false');
      }
      populateAddDropdown();
    }

    saveBtn.addEventListener('click', function () {
      var name = fn && String(fn.value).trim();
      if (!name) {
        if (typeof showToast === 'function') showToast('Enter a full name to save.', 'info');
        return;
      }
      var people = loadSavedPeople();
      people.push({
        id: newSavedPersonId(),
        name: name,
        email: email && String(email.value).trim() ? String(email.value).trim() : '',
        phone: phone && String(phone.value).trim() ? String(phone.value).trim() : ''
      });
      persistSavedPeople(people);
      if (fn) fn.value = '';
      if (email) email.value = '';
      if (phone) phone.value = '';
      render();
      if (typeof showToast === 'function') showToast('Person saved to directory.');
    });

    if (addBtn && addSelect) {
      addBtn.addEventListener('click', function () {
        var id = String(addSelect.value || '').trim();
        if (!id) {
          if (typeof showToast === 'function') showToast('Select a person from the dropdown.', 'info');
          return;
        }
        addSavedPersonToProjectById(id);
      });
    }

    listEl.addEventListener('click', function (e) {
      var rmBtn = e.target.closest('.saved-people-remove');
      if (rmBtn) {
        e.preventDefault();
        var rid = rmBtn.getAttribute('data-id');
        persistSavedPeople(loadSavedPeople().filter(function (x) {
          return x.id !== rid;
        }));
        render();
      }
    });

    render();
  }

  function initAddProjectDraft() {
    var banner = document.getElementById('draftRestoreBanner');
    var restoreBtn = document.getElementById('draftRestoreBtn');
    var dismissBtn = document.getElementById('draftDismissBtn');
    if (!banner || !restoreBtn || !dismissBtn) return;

    function hasDraft() {
      try {
        return !!localStorage.getItem(LS_ADD_PROJECT_DRAFT);
      } catch (e) {
        return false;
      }
    }

    function isDismissed() {
      try {
        return localStorage.getItem(LS_DRAFT_DISMISSED) === '1';
      } catch (e) {
        return false;
      }
    }

    if (hasDraft() && !isDismissed()) {
      banner.hidden = false;
    }

    restoreBtn.addEventListener('click', function () {
      try {
        var raw = localStorage.getItem(LS_ADD_PROJECT_DRAFT);
        if (!raw) return;
        var d = JSON.parse(raw);
        applyDraftSnapshot(d);
        banner.hidden = true;
        if (typeof showToast === 'function') showToast('Draft restored.', 'info');
      } catch (err) {}
    });

    dismissBtn.addEventListener('click', function () {
      banner.hidden = true;
      try {
        localStorage.setItem(LS_DRAFT_DISMISSED, '1');
      } catch (e) {}
    });

    window.__saveAddProjectDraft = function () {
      try {
        var snap = gatherDraftSnapshot();
        localStorage.setItem(LS_ADD_PROJECT_DRAFT, JSON.stringify(snap));
        localStorage.removeItem(LS_DRAFT_DISMISSED);
      } catch (e) {}
    };
  }

  function slugify(str) {
    if (!str) return '';
    try {
      return String(str)
        .normalize('NFKD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
    } catch (e) {
      return String(str)
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
    }
  }

  function initDefineManagement() {
    var list = document.getElementById('defineManagementList');
    var addBtn = document.getElementById('defineManagementAdd');
    if (!list || !addBtn) return;

    var rowIndex = list.querySelectorAll('.define-management-row').length;

    function updateRemoveButtons() {
      var rows = list.querySelectorAll('.define-management-row');
      var allowRemove = rows.length > 1;
      rows.forEach(function (row) {
        var btn = row.querySelector('.define-management-remove');
        if (btn) btn.disabled = !allowRemove;
      });
    }

    function bindRow(row) {
      var rm = row.querySelector('.define-management-remove');
      if (!rm) return;
      rm.addEventListener('click', function () {
        if (list.querySelectorAll('.define-management-row').length <= 1) return;
        var rid = row.getAttribute('data-manager-row-id');
        row.remove();
        updateRemoveButtons();
        renumberRowLabels();
      });
    }

    function renumberRowLabels() {
      var rows = list.querySelectorAll('.define-management-row');
      rows.forEach(function (row, i) {
        row.setAttribute('data-row-index', String(i));
        var roleInp = row.querySelector('input[name="define_management_role[]"]');
        var nameInp = row.querySelector('input[name="define_management_name[]"]');
        var fields = row.querySelectorAll('.define-management-field');
        var roleLbl = fields[0] ? fields[0].querySelector('.define-management-field-label') : null;
        var nameLbl = fields[1] ? fields[1].querySelector('.define-management-field-label') : null;
        if (roleInp) roleInp.id = 'dm-role-' + i;
        if (nameInp) nameInp.id = 'dm-name-' + i;
        if (roleLbl && roleInp) roleLbl.setAttribute('for', roleInp.id);
        if (nameLbl && nameInp) nameLbl.setAttribute('for', nameInp.id);
      });
    }

    function gatherDefineManagementRows() {
      var out = [];
      list.querySelectorAll('.define-management-row').forEach(function (row) {
        var roleInp = row.querySelector('input[name="define_management_role[]"]');
        var nameInp = row.querySelector('input[name="define_management_name[]"]');
        out.push({
          id: row.getAttribute('data-manager-row-id') || '',
          role: roleInp ? String(roleInp.value) : '',
          name: nameInp ? String(nameInp.value) : ''
        });
      });
      return out;
    }

    function applyDefineManagementDraft(rows) {
      if (!rows || !rows.length) return;
      while (list.querySelectorAll('.define-management-row').length > 1) {
        list.removeChild(list.lastElementChild);
      }
      var first = list.querySelector('.define-management-row');
      if (!first) return;
      var hid = first.querySelector('input[name="define_management_row_id[]"]');
      var r0 = rows[0];
      var id0 = (r0 && r0.id) ? r0.id : 'dm-seed-1';
      first.setAttribute('data-manager-row-id', id0);
      if (hid) hid.value = id0;
      var ri = first.querySelector('input[name="define_management_role[]"]');
      var ni = first.querySelector('input[name="define_management_name[]"]');
      if (ri) ri.value = r0 && r0.role != null ? r0.role : '';
      if (ni) ni.value = r0 && r0.name != null ? r0.name : '';
      updateRemoveButtons();
      renumberRowLabels();
      var i;
      for (i = 1; i < rows.length; i++) {
        addRow(false, {
          role: rows[i].role,
          name: rows[i].name,
          rowId: rows[i].id
        });
      }
    }

    function addRow(focusInput, preset) {
      preset = preset || {};
      var rid = preset.rowId || newManagerRowId();
      var row = document.createElement('div');
      row.className = 'define-management-row';
      row.setAttribute('role', 'listitem');
      row.setAttribute('data-row-index', String(rowIndex));
      row.setAttribute('data-manager-row-id', rid);
      row.innerHTML =
        '<input type="hidden" name="define_management_row_id[]" value="' + escapeAttr(rid) + '">' +
        '<div class="define-management-row-fields">' +
        '<div class="define-management-field">' +
        '<label class="define-management-field-label" for="dm-role-' + rowIndex + '">Role</label>' +
        '<input type="text" class="form-control" id="dm-role-' + rowIndex + '" name="define_management_role[]" placeholder="e.g. Construction Manager" maxlength="120" autocomplete="organization">' +
        '</div>' +
        '<div class="define-management-field">' +
        '<label class="define-management-field-label" for="dm-name-' + rowIndex + '">Manager name</label>' +
        '<input type="text" class="form-control" id="dm-name-' + rowIndex + '" name="define_management_name[]" placeholder="Full name" maxlength="120" autocomplete="name">' +
        '</div>' +
        '</div>' +
        '<button type="button" class="btn btn-outline btn-sm define-management-remove" aria-label="Remove this management role">&times;</button>';
      rowIndex += 1;
      list.appendChild(row);
      bindRow(row);
      updateRemoveButtons();
      renumberRowLabels();
      var roleInput = row.querySelector('input[name="define_management_role[]"]');
      var nameInput = row.querySelector('input[name="define_management_name[]"]');
      if (preset.role != null && roleInput) roleInput.value = preset.role;
      if (preset.name != null && nameInput) nameInput.value = preset.name;
      if (focusInput) {
        if (roleInput) roleInput.focus();
      }
    }

    window.__addDefineManagementRow = function (preset) {
      addRow(false, preset || {});
    };
    window.__gatherDefineManagementRows = gatherDefineManagementRows;
    window.__applyDefineManagementDraft = applyDefineManagementDraft;

    list.querySelectorAll('.define-management-row').forEach(bindRow);
    addBtn.addEventListener('click', function () {
      addRow(true);
    });
    updateRemoveButtons();
  }

  function initManagementHierarchy() {
    var enabled = document.getElementById('managementHierarchyEnabled');
    var panel = document.getElementById('managementHierarchyPanel');
    var jsonField = document.getElementById('managementHierarchyJson');
    var chartEl = document.getElementById('managementHierarchyChart');
    if (!enabled || !panel || !jsonField || !chartEl) return;

    var treeRoot = createVirtualRoot();
    var firstLead = createHierarchyNode();
    firstLead.position = 'Project lead';
    treeRoot.children.push(firstLead);

    function ensureVirtualRootShape() {
      if (!treeRoot || !treeRoot._virtualRoot) {
        var legacy = treeRoot;
        treeRoot = createVirtualRoot();
        if (legacy && typeof legacy === 'object') {
          treeRoot.children.push(legacy);
        } else {
          var pl = createHierarchyNode();
          pl.position = 'Project lead';
          treeRoot.children.push(pl);
        }
      }
      if (!treeRoot.children.length) {
        var n = createHierarchyNode();
        n.position = 'Project lead';
        treeRoot.children.push(n);
      }
      normalizeTreeNode(treeRoot);
    }

    function normalizeTreeNode(node) {
      if (!node || typeof node !== 'object') return;
      if (!node.id) node.id = newHierarchyNodeId();
      if (Object.prototype.hasOwnProperty.call(node, 'rowId')) {
        delete node.rowId;
      }
      if (!Array.isArray(node.children)) node.children = [];
      if (node.name == null) node.name = '';
      if (node.position == null) {
        node.position = typeof node.label === 'string' && node.label ? node.label : '';
      }
      if (node.company == null) node.company = '';
      if (node.email == null) node.email = '';
      if (node.phone == null) node.phone = '';
      if (node.photo == null) node.photo = '';
      if (Object.prototype.hasOwnProperty.call(node, 'label')) {
        delete node.label;
      }
      node.children.forEach(normalizeTreeNode);
    }

    function findNodeById(node, id) {
      if (!node) return null;
      if (node.id === id) return node;
      for (var i = 0; i < node.children.length; i++) {
        var f = findNodeById(node.children[i], id);
        if (f) return f;
      }
      return null;
    }

    function removeNodeFromTree(targetId) {
      if (treeRoot.id === targetId) return;
      if (treeRoot._virtualRoot) {
        var prTop = findParentRef(targetId);
        if (prTop && prTop.parent === treeRoot && treeRoot.children.length <= 1) return;
      }
      function walk(node) {
        for (var i = 0; i < node.children.length; i++) {
          if (node.children[i].id === targetId) {
            node.children.splice(i, 1);
            return true;
          }
          if (walk(node.children[i])) return true;
        }
        return false;
      }
      walk(treeRoot);
    }

    function findParentRef(nodeId) {
      function walk(node) {
        for (var i = 0; i < node.children.length; i++) {
          if (node.children[i].id === nodeId) {
            return { parent: node, index: i };
          }
          var sub = walk(node.children[i]);
          if (sub) return sub;
        }
        return null;
      }
      return walk(treeRoot);
    }

    function writeSerializedJson() {
      ensureVirtualRootShape();
      normalizeTreeNode(treeRoot);
      jsonField.value = JSON.stringify({ v: 2, root: treeRoot });
    }

    function migrateLegacyFlatToTree() {
      var vr = createVirtualRoot();
      var lead = createHierarchyNode();
      lead.position = 'Project lead';
      vr.children.push(lead);
      return vr;
    }

    function loadTreeFromJsonString(str) {
      if (!str || !String(str).trim()) {
        treeRoot = createVirtualRoot();
        var leadEmpty = createHierarchyNode();
        leadEmpty.position = 'Project lead';
        treeRoot.children.push(leadEmpty);
        return;
      }
      try {
        var data = typeof str === 'string' ? JSON.parse(str) : str;
        if (data && data.v === 2 && data.root && typeof data.root === 'object') {
          treeRoot = data.root;
          normalizeTreeNode(treeRoot);
          ensureVirtualRootShape();
          return;
        }
        if (data && typeof data === 'object' && data.v === undefined && typeof data.root === 'string') {
          treeRoot = migrateLegacyFlatToTree();
          normalizeTreeNode(treeRoot);
          ensureVirtualRootShape();
          return;
        }
      } catch (e) {}
      treeRoot = createVirtualRoot();
      var leadFallback = createHierarchyNode();
      leadFallback.position = 'Project lead';
      treeRoot.children.push(leadFallback);
    }

    function hierarchyInitials(n) {
      var s = ((n.name || '').trim() || (n.position || '').trim() || '?').trim();
      var parts = s.split(/\s+/).filter(Boolean);
      if (parts.length >= 2) {
        return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase().slice(0, 2);
      }
      return s.slice(0, 2).toUpperCase() || '?';
    }

    function fillNodeSummaryEl(summaryEl, n) {
      if (!summaryEl || !n) return;
      summaryEl.innerHTML = '';

      var photoWrap = document.createElement('div');
      photoWrap.className = 'mh-node-photo-wrap';
      photoWrap.setAttribute('aria-hidden', 'true');

      function addPlaceholder() {
        var ph = document.createElement('div');
        ph.className = 'mh-node-photo-placeholder';
        ph.textContent = hierarchyInitials(n);
        photoWrap.appendChild(ph);
      }

      var url = String(n.photo || '').trim();
      var looksLikeImg =
        url &&
        (/^https?:\/\//i.test(url) ||
          url.indexOf('data:image/') === 0 ||
          url.indexOf('blob:') === 0);
      if (looksLikeImg) {
        var img = document.createElement('img');
        img.className = 'mh-node-photo-img';
        img.alt = '';
        img.loading = 'lazy';
        img.decoding = 'async';
        img.src = url;
        img.onerror = function () {
          img.remove();
          addPlaceholder();
        };
        photoWrap.appendChild(img);
      } else {
        addPlaceholder();
      }

      var textCol = document.createElement('div');
      textCol.className = 'mh-node-summary-text';

      var title = document.createElement('div');
      title.className = 'mh-node-summary-title';
      title.textContent = (n.position || '').trim() || 'Untitled role';
      textCol.appendChild(title);
      var sub = document.createElement('div');
      sub.className = 'mh-node-summary-sub';
      sub.textContent = (n.name || '').trim() ? String(n.name).trim() : 'No name';
      textCol.appendChild(sub);
      var lines = [];
      if ((n.company || '').trim()) lines.push(String(n.company).trim());
      if ((n.email || '').trim()) lines.push(String(n.email).trim());
      if ((n.phone || '').trim()) lines.push(String(n.phone).trim());
      lines.forEach(function (line) {
        var row = document.createElement('div');
        row.className = 'mh-node-summary-meta';
        row.textContent = line;
        textCol.appendChild(row);
      });

      summaryEl.appendChild(photoWrap);
      summaryEl.appendChild(textCol);
    }

    function updateNodeSummaryDom(wrap) {
      if (!wrap) return;
      var nid = wrap.getAttribute('data-node-id');
      var n = findNodeById(treeRoot, nid);
      var sum = wrap.querySelector('.mh-node-summary');
      if (n && sum) fillNodeSummaryEl(sum, n);
    }

    function createRemoveNodeButton(nodeId) {
      var rm = document.createElement('button');
      rm.type = 'button';
      rm.className = 'btn btn-outline btn-sm mh-remove-node mh-node-text-btn mh-node-text-btn--danger';
      rm.setAttribute('data-node-id', nodeId);
      rm.textContent = 'Remove';
      return rm;
    }

    /** Filled rects with overlapping joints; crispEdges + integer coords reduce hairline seams at 14px. */
    function svgIconBranchVertical() {
      var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
      svg.setAttribute('viewBox', '0 0 24 24');
      svg.setAttribute('width', '14');
      svg.setAttribute('height', '14');
      svg.setAttribute('aria-hidden', 'true');
      /* Snap edges to the pixel grid at small sizes (avoids aa gaps between same-color fills). */
      svg.setAttribute('shape-rendering', 'crispEdges');
      var c = 'currentColor';
      function box(x, y, w, h, rx) {
        var r = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
        r.setAttribute('x', x);
        r.setAttribute('y', y);
        r.setAttribute('width', w);
        r.setAttribute('height', h);
        if (rx != null) r.setAttribute('rx', rx);
        r.setAttribute('fill', c);
        svg.appendChild(r);
      }
      box(6, 2, 12, 7, '1');
      /* Bar overlaps each box by ~1 unit so there is no seam when scaled. */
      box(11, 8, 2, 8);
      box(6, 15, 12, 7, '1');
      return svg;
    }

    function svgIconSiblingHorizontal() {
      var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
      svg.setAttribute('viewBox', '0 0 24 24');
      svg.setAttribute('width', '14');
      svg.setAttribute('height', '14');
      svg.setAttribute('aria-hidden', 'true');
      svg.setAttribute('shape-rendering', 'crispEdges');
      var c = 'currentColor';
      function box(x, y, w, h, rx) {
        var r = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
        r.setAttribute('x', x);
        r.setAttribute('y', y);
        r.setAttribute('width', w);
        r.setAttribute('height', h);
        if (rx != null) r.setAttribute('rx', rx);
        r.setAttribute('fill', c);
        svg.appendChild(r);
      }
      box(2, 7, 7, 10, '1');
      box(8, 11, 8, 2);
      box(15, 7, 7, 10, '1');
      return svg;
    }

    /** Icon-only cubes: add branch (vertical two-box link), add sibling (horizontal two-box link). */
    function cloneTreeActionButtons(nodeId, isRoot) {
      var frag = document.createDocumentFragment();
      var group = document.createElement('span');
      group.className = 'mh-node-action-cubes';
      group.setAttribute('role', 'group');
      group.setAttribute('aria-label', 'Tree actions');

      var addBr = document.createElement('button');
      addBr.type = 'button';
      addBr.className = 'mh-action-cube mh-add-branch';
      addBr.setAttribute('data-node-id', nodeId);
      addBr.setAttribute('title', 'Add branch');
      addBr.setAttribute('aria-label', 'Add branch');
      addBr.appendChild(svgIconBranchVertical());
      group.appendChild(addBr);

      if (!isRoot) {
        var addSib = document.createElement('button');
        addSib.type = 'button';
        addSib.className = 'mh-action-cube mh-add-sibling';
        addSib.setAttribute('data-node-id', nodeId);
        addSib.setAttribute('title', 'Add sibling');
        addSib.setAttribute('aria-label', 'Add sibling');
        addSib.appendChild(svgIconSiblingHorizontal());
        group.appendChild(addSib);
      }

      frag.appendChild(group);
      return frag;
    }

    function buildNodeElement(node, isRoot, nodeDepth, opts) {
      opts = opts || {};
      var topLevelPeer = !!opts.topLevelPeer;
      var topLevelSiblingCount = opts.topLevelSiblingCount != null ? opts.topLevelSiblingCount : 0;
      var hideSiblingBtn = isRoot && !topLevelPeer;
      var showRemoveBtn = (!isRoot && !topLevelPeer) || (topLevelPeer && topLevelSiblingCount > 1);

      if (nodeDepth == null) nodeDepth = 0;
      var wrap = document.createElement('div');
      wrap.className = 'mh-node';
      if (topLevelPeer) {
        wrap.classList.add('mh-node--top-peer');
      } else if (isRoot) {
        wrap.classList.add('mh-node--root');
      }
      wrap.setAttribute('data-node-id', node.id);

      var row = document.createElement('div');
      row.className = 'mh-node-row';

      var viewPanel = document.createElement('div');
      viewPanel.className = 'mh-node-view';
      var summary = document.createElement('div');
      summary.className = 'mh-node-summary';
      fillNodeSummaryEl(summary, node);
      viewPanel.appendChild(summary);

      var viewActions = document.createElement('div');
      viewActions.className = 'mh-node-actions mh-node-actions--compact';
      var editBtn = document.createElement('button');
      editBtn.type = 'button';
      editBtn.className = 'btn btn-outline btn-sm mh-toggle-edit mh-node-text-btn';
      editBtn.setAttribute('data-node-id', node.id);
      editBtn.textContent = 'Edit';
      viewActions.appendChild(editBtn);
      if (showRemoveBtn) viewActions.appendChild(createRemoveNodeButton(node.id));
      viewActions.appendChild(cloneTreeActionButtons(node.id, hideSiblingBtn));
      viewPanel.appendChild(viewActions);

      var editPanel = document.createElement('div');
      editPanel.className = 'mh-node-edit';

      function appendField(fieldKey, labelText, options) {
        options = options || {};
        var lab = document.createElement('label');
        lab.className = 'mh-branch-field-label';
        lab.textContent = labelText;
        var fid = 'mh-' + fieldKey + '-' + String(node.id).replace(/[^a-zA-Z0-9_-]/g, '-');
        lab.setAttribute('for', fid);
        var inp = document.createElement('input');
        inp.type = options.type || 'text';
        inp.className = 'form-control mh-node-field';
        inp.id = fid;
        inp.setAttribute('data-node-id', node.id);
        inp.setAttribute('data-field', fieldKey);
        inp.value = node[fieldKey] != null ? String(node[fieldKey]) : '';
        inp.maxLength = options.maxLength != null ? options.maxLength : 200;
        inp.autocomplete = options.autocomplete || 'off';
        if (options.inputMode) inp.inputMode = options.inputMode;
        editPanel.appendChild(lab);
        editPanel.appendChild(inp);
      }

      appendField('name', 'Name', {});
      appendField('position', 'Position', {});
      appendField('photo', 'Photo URL', { type: 'url', maxLength: 2000 });
      appendField('company', 'Company', {});
      appendField('email', 'Email', { type: 'email', maxLength: 200, autocomplete: 'email' });
      appendField('phone', 'Phone', { type: 'tel', maxLength: 40, autocomplete: 'tel', inputMode: 'tel' });

      var editActions = document.createElement('div');
      editActions.className = 'mh-node-actions mh-node-actions--edit-footer';
      var doneBtn = document.createElement('button');
      doneBtn.type = 'button';
      doneBtn.className = 'btn btn-primary btn-sm mh-toggle-done mh-node-text-btn';
      doneBtn.setAttribute('data-node-id', node.id);
      doneBtn.textContent = 'Done';
      editActions.appendChild(doneBtn);
      if (showRemoveBtn) editActions.appendChild(createRemoveNodeButton(node.id));
      editActions.appendChild(cloneTreeActionButtons(node.id, hideSiblingBtn));
      editPanel.appendChild(editActions);

      row.appendChild(viewPanel);
      row.appendChild(editPanel);
      wrap.appendChild(row);

      var kids = document.createElement('div');
      var n = node.children.length;
      if (n === 0) {
        kids.className = 'mh-node-children mh-node-children--empty';
        wrap.appendChild(kids);
        return wrap;
      }

      /* Depth of each child in this row = nodeDepth + 1. Lines 1–2 (depth ≤2): even spacing; line 3+ : compact under parent */
      var childDepth = nodeDepth + 1;
      var evenSiblingRow = childDepth <= 2;

      kids.className = 'mh-node-children mh-node-children--siblings-row';
      if (!evenSiblingRow) {
        /* Row must not stretch to a narrow branch-wrap (.mh-node-branch-wrap uses align-items:stretch) */
        kids.style.alignSelf = 'center';
        kids.style.width = 'max-content';
        kids.style.maxWidth = 'none';
        kids.style.flexWrap = 'nowrap';
        kids.style.overflowX = 'visible';
      }

      wrap.classList.add('mh-node--has-children');
      if (evenSiblingRow && nodeDepth === 1) {
        wrap.classList.add('mh-node--even-branch-parent');
      }
      if (!evenSiblingRow && nodeDepth >= 2) {
        wrap.classList.add('mh-node--nested-branch-parent');
        wrap.style.alignItems = 'center';
        wrap.style.width = 'max-content';
        wrap.style.maxWidth = 'none';
      }

      var branchWrap = document.createElement('div');
      branchWrap.className =
        'mh-node-branch-wrap' +
        (evenSiblingRow ? ' mh-node-branch-wrap--even' : ' mh-node-branch-wrap--nested-centered');
      if (!evenSiblingRow) {
        /* Without this, connector width:100% + stretch forces the sibling row to match a too-narrow wrap */
        branchWrap.style.alignItems = 'center';
        branchWrap.style.maxWidth = 'none';
        branchWrap.style.width = 'max-content';
      }

      var connector = document.createElement('div');
      connector.className =
        'mh-node-connector-tree' +
        (n > 1 ? ' mh-node-connector-tree--has-siblings' : ' mh-node-connector-tree--single');
      connector.setAttribute('aria-hidden', 'true');

      var stem = document.createElement('span');
      stem.className = 'mh-node-connector-tree__stem';
      connector.appendChild(stem);

      if (n > 1) {
        var railWrap = document.createElement('div');
        railWrap.className = 'mh-node-connector-tree__rail-wrap';
        var rail = document.createElement('span');
        rail.className = 'mh-node-connector-tree__rail';
        railWrap.appendChild(rail);
        connector.appendChild(railWrap);
      }

      branchWrap.appendChild(connector);
      branchWrap.appendChild(kids);

      node.children.forEach(function (ch) {
        var slot = document.createElement('div');
        slot.className = 'mh-node-slot';
        slot.appendChild(buildNodeElement(ch, false, nodeDepth + 1));
        kids.appendChild(slot);
      });

      wrap.appendChild(branchWrap);
      return wrap;
    }

    /** Renders top-level roles (project lead + optional peers); tree data uses a non-displayed virtual parent. */
    function buildVirtualRootElement(vRoot) {
      var wrap = document.createElement('div');
      wrap.className = 'mh-node mh-node--virtual-root';
      wrap.setAttribute('data-node-id', vRoot.id);

      var n = vRoot.children.length;
      var kids = document.createElement('div');
      kids.className = 'mh-node-children mh-node-children--siblings-row';

      var branchWrap = document.createElement('div');
      branchWrap.className = 'mh-node-branch-wrap mh-node-branch-wrap--even';

      /* Top of chart: no upward stem (nothing above). With 2+ peers, keep horizontal rail only. */
      if (n > 1) {
        var connector = document.createElement('div');
        connector.className =
          'mh-node-connector-tree mh-node-connector-tree--has-siblings mh-node-connector-tree--top-hierarchy';
        connector.setAttribute('aria-hidden', 'true');
        var railWrap = document.createElement('div');
        railWrap.className = 'mh-node-connector-tree__rail-wrap';
        var rail = document.createElement('span');
        rail.className = 'mh-node-connector-tree__rail';
        railWrap.appendChild(rail);
        connector.appendChild(railWrap);
        branchWrap.appendChild(connector);
      }

      branchWrap.appendChild(kids);

      vRoot.children.forEach(function (ch) {
        var slot = document.createElement('div');
        slot.className = 'mh-node-slot';
        slot.appendChild(
          buildNodeElement(ch, false, 0, { topLevelPeer: true, topLevelSiblingCount: n })
        );
        kids.appendChild(slot);
      });

      wrap.appendChild(branchWrap);
      return wrap;
    }

    /** Horizontal rail spans slot centers only (slots can be wider than cards due to subtrees). */
    function layoutBranchConnectors(scopeEl) {
      if (!scopeEl || !scopeEl.querySelectorAll) return;
      scopeEl.querySelectorAll('.mh-node-row[data-mh-card-nudge="1"]').forEach(function (row) {
        row.style.transform = '';
        row.removeAttribute('data-mh-card-nudge');
      });
      var wraps = scopeEl.querySelectorAll('.mh-node-branch-wrap');
      for (var i = 0; i < wraps.length; i++) {
        var branchWrap = wraps[i];
        var kids = branchWrap.querySelector('.mh-node-children--siblings-row');
        var connector = branchWrap.querySelector('.mh-node-connector-tree');
        if (!kids || !connector) continue;

        var railWrap = branchWrap.querySelector('.mh-node-connector-tree__rail-wrap');
        var rail = branchWrap.querySelector('.mh-node-connector-tree__rail');
        var stem = branchWrap.querySelector('.mh-node-connector-tree__stem');
        var wrap = branchWrap.parentElement;
        var cardRow = wrap && wrap.querySelector(':scope > .mh-node-row');
        if (!cardRow && wrap && wrap.classList.contains('mh-node--virtual-root')) {
          var firstSlot = kids.querySelector(':scope > .mh-node-slot');
          cardRow = firstSlot ? firstSlot.querySelector('.mh-node > .mh-node-row') : null;
        }

        if (stem) {
          stem.style.marginLeft = '';
          stem.style.alignSelf = '';
        }

        var slots = kids.querySelectorAll(':scope > .mh-node-slot');
        var connRect = connector.getBoundingClientRect();
        var stemW = stem ? stem.offsetWidth || 3 : 0;

        if (!railWrap || !rail) {
          if (stem && cardRow) {
            var cr1 = cardRow.getBoundingClientRect();
            var cardCenterX = cr1.left + cr1.width / 2;
            stem.style.alignSelf = 'flex-start';
            stem.style.marginLeft = Math.round(cardCenterX - connRect.left - stemW / 2) + 'px';
          }
          continue;
        }

        if (slots.length < 2) {
          rail.style.left = '';
          rail.style.width = '';
          rail.style.right = '';
          if (stem && cardRow) {
            var cr0 = cardRow.getBoundingClientRect();
            var cc = cr0.left + cr0.width / 2;
            stem.style.alignSelf = 'flex-start';
            stem.style.marginLeft = Math.round(cc - connRect.left - stemW / 2) + 'px';
          }
          continue;
        }

        var rw = railWrap.getBoundingClientRect();
        var r0 = slots[0].getBoundingClientRect();
        var rLast = slots[slots.length - 1].getBoundingClientRect();
        var c0 = r0.left + r0.width / 2;
        var cLast = rLast.left + rLast.width / 2;
        var left = c0 - rw.left;
        var width = Math.max(0, cLast - c0);
        rail.style.left = Math.round(left) + 'px';
        rail.style.width = Math.round(width) + 'px';
        rail.style.right = 'auto';

        /*
         * Anchor stem to the midpoint of the rail (outer slot centers), not the parent card.
         * Card center can sit left/right of the child row when slots differ in width or the node
         * is still shrink-wrapped — then the vertical would miss the horizontal bar.
         * Top-hierarchy connectors omit the stem (no parent above).
         */
        var midX = (c0 + cLast) / 2;
        if (stem) {
          stem.style.alignSelf = 'flex-start';
          /* Same horizontal origin as rail.style.left (c0 - rw.left); connector rect can differ when flex centers children */
          stem.style.marginLeft = Math.round(midX - rw.left - stemW / 2) + 'px';
        }

        /*
         * Center the parent card on the child row midpoint (midX). Without this, --even slots
         * stay left-aligned while a wide subtree stretches the slot, so the card hugs the
         * left edge instead of sitting above the connector. Legacy single-root cards and the
         * virtual top wrapper are excluded.
         */
        if (
          cardRow &&
          wrap &&
          !wrap.classList.contains('mh-node--virtual-root') &&
          !wrap.classList.contains('mh-node--root') &&
          (branchWrap.classList.contains('mh-node-branch-wrap--nested-centered') ||
            branchWrap.classList.contains('mh-node-branch-wrap--even'))
        ) {
          var crCard = cardRow.getBoundingClientRect();
          var cardCenterX = crCard.left + crCard.width / 2;
          var delta = Math.round(midX - cardCenterX);
          if (delta !== 0) {
            cardRow.style.transform = 'translateX(' + delta + 'px)';
            cardRow.setAttribute('data-mh-card-nudge', '1');
          }
        }
      }
    }

    var layoutConnectorsRaf = null;
    function scheduleLayoutBranchConnectors() {
      if (layoutConnectorsRaf) cancelAnimationFrame(layoutConnectorsRaf);
      layoutConnectorsRaf = requestAnimationFrame(function () {
        layoutConnectorsRaf = null;
        layoutBranchConnectors(chartEl);
      });
    }

    /**
     * Flex reflow (e.g. space-evenly) often moves boxes without changing chartEl's outer size,
     * so ResizeObserver on the chart may not run. Re-measure stems/rails after paint settles.
     */
    function scheduleLayoutBranchConnectorsAfterReflow() {
      var step = 0;
      function rafChain() {
        layoutBranchConnectors(chartEl);
        step += 1;
        if (step < 6) {
          requestAnimationFrame(rafChain);
        }
      }
      requestAnimationFrame(rafChain);
      [0, 32, 96, 200].forEach(function (ms) {
        setTimeout(function () {
          layoutBranchConnectors(chartEl);
        }, ms);
      });
    }

    /**
     * Scrollable viewport + zoom + element fullscreen for the hierarchy tree (large projects).
     */
    function initHierarchyChartViewport() {
      var viewport = document.getElementById('mhChartViewport');
      var zoomScroll = document.getElementById('mhChartScroll');
      var zoomInner = document.getElementById('mhChartZoomInner');
      var btnFs = document.getElementById('mhChartFullscreen');
      var btnIn = document.getElementById('mhChartZoomIn');
      var btnOut = document.getElementById('mhChartZoomOut');
      var btnReset = document.getElementById('mhChartZoomReset');
      var zoomPct = document.getElementById('mhChartZoomPct');
      if (!viewport || !zoomScroll || !zoomInner || !chartEl) return;

      var Z_MIN = 0.25;
      var Z_MAX = 2.5;
      var Z_STEP = 0.1;
      var z = 1;
      var useZoomCss = !!(window.CSS && window.CSS.supports && window.CSS.supports('zoom', '2'));

      function applyZoomMarginsForTransform() {
        if (useZoomCss) {
          zoomInner.style.marginBottom = '';
          zoomInner.style.marginRight = '';
          return;
        }
        var w = chartEl.offsetWidth;
        var h = chartEl.offsetHeight;
        zoomInner.style.marginBottom = Math.max(0, h * z - h) + 'px';
        zoomInner.style.marginRight = Math.max(0, w * z - w) + 'px';
      }

      function setZoom(next) {
        z = Math.max(Z_MIN, Math.min(Z_MAX, Math.round(next * 100) / 100));
        if (useZoomCss) {
          zoomInner.style.transform = '';
          zoomInner.style.transformOrigin = '';
          zoomInner.style.zoom = z;
        } else {
          zoomInner.style.zoom = '';
          zoomInner.style.transformOrigin = 'top left';
          zoomInner.style.transform = 'scale(' + z + ')';
        }
        applyZoomMarginsForTransform();
        if (zoomPct) zoomPct.textContent = Math.round(z * 100) + '%';
        if (btnIn) btnIn.disabled = z >= Z_MAX - 1e-6;
        if (btnOut) btnOut.disabled = z <= Z_MIN + 1e-6;
        scheduleLayoutBranchConnectorsAfterReflow();
      }

      function getFsEl() {
        return document.fullscreenElement || document.webkitFullscreenElement || document.msFullscreenElement;
      }

      function syncFsUi() {
        var on = getFsEl() === viewport;
        viewport.classList.toggle('is-chart-fullscreen', on);
        if (btnFs) {
          btnFs.setAttribute('aria-pressed', on ? 'true' : 'false');
          var t = btnFs.querySelector('.mh-chart-fs-text');
          if (t) t.textContent = on ? 'Exit full screen' : 'Full screen';
        }
      }

      function toggleFs() {
        if (getFsEl()) {
          var ex = document.exitFullscreen || document.webkitExitFullscreen || document.msExitFullscreen;
          if (ex) ex.call(document).catch(function () {});
        } else {
          var req = viewport.requestFullscreen || viewport.webkitRequestFullscreen || viewport.msRequestFullscreen;
          if (req) req.call(viewport).catch(function () {});
        }
      }

      if (btnIn) btnIn.addEventListener('click', function () { setZoom(z + Z_STEP); });
      if (btnOut) btnOut.addEventListener('click', function () { setZoom(z - Z_STEP); });
      if (btnReset) btnReset.addEventListener('click', function () { setZoom(1); });
      if (btnFs) btnFs.addEventListener('click', function () { toggleFs(); });
      document.addEventListener('fullscreenchange', syncFsUi);
      document.addEventListener('webkitfullscreenchange', syncFsUi);
      document.addEventListener('MSFullscreenChange', syncFsUi);
      syncFsUi();

      zoomScroll.addEventListener(
        'wheel',
        function (e) {
          if (!e.ctrlKey && !e.metaKey) return;
          e.preventDefault();
          setZoom(z + (e.deltaY > 0 ? -Z_STEP : Z_STEP));
        },
        { passive: false }
      );

      window.addEventListener('resize', function () {
        if (!useZoomCss) applyZoomMarginsForTransform();
      });

      if (typeof ResizeObserver !== 'undefined') {
        var roZoom = new ResizeObserver(function () {
          if (!useZoomCss) applyZoomMarginsForTransform();
        });
        roZoom.observe(chartEl);
      }

      setZoom(1);
    }

    initHierarchyChartViewport();

    var connectorResizeObservers = [];
    function disconnectConnectorResizeObservers() {
      connectorResizeObservers.forEach(function (o) {
        try {
          o.disconnect();
        } catch (e) {}
      });
      connectorResizeObservers = [];
    }

    function bindConnectorResizeObservers() {
      disconnectConnectorResizeObservers();
      if (typeof ResizeObserver === 'undefined') return;
      function observe(el) {
        if (!el) return;
        var ro = new ResizeObserver(function () {
          scheduleLayoutBranchConnectors();
        });
        ro.observe(el);
        connectorResizeObservers.push(ro);
      }
      observe(chartEl);
      if (panel) observe(panel);
      chartEl.querySelectorAll('.mh-node-branch-wrap').forEach(observe);
    }

    function renderTree() {
      var editingIds = {};
      chartEl.querySelectorAll('.mh-node.mh-node--editing').forEach(function (el) {
        var id = el.getAttribute('data-node-id');
        if (id) editingIds[id] = true;
      });
      chartEl.innerHTML = '';
      ensureVirtualRootShape();
      if (treeRoot._virtualRoot) {
        chartEl.appendChild(buildVirtualRootElement(treeRoot));
      } else {
        chartEl.appendChild(buildNodeElement(treeRoot, true, 0));
      }
      if (Object.keys(editingIds).length) {
        chartEl.querySelectorAll('.mh-node').forEach(function (el) {
          var nid = el.getAttribute('data-node-id');
          if (nid && editingIds[nid]) el.classList.add('mh-node--editing');
        });
      }
      writeSerializedJson();
      bindConnectorResizeObservers();
      scheduleLayoutBranchConnectorsAfterReflow();
    }

    window.__flushHierarchyTree = writeSerializedJson;

    window.__applyHierarchyDraft = function (jsonStr, enabledFlag) {
      if (!enabledFlag || !jsonStr) {
        enabled.checked = false;
        panel.hidden = true;
        jsonField.value = '';
        panel.setAttribute('aria-hidden', 'true');
        return;
      }
      enabled.checked = true;
      panel.hidden = false;
      panel.setAttribute('aria-hidden', 'false');
      loadTreeFromJsonString(typeof jsonStr === 'string' ? jsonStr : JSON.stringify(jsonStr));
      renderTree();
    };

    var MH_BRANCH_FIELDS = { name: 1, position: 1, photo: 1, company: 1, email: 1, phone: 1 };

    chartEl.addEventListener('input', function (e) {
      var t = e.target;
      if (!t.classList || !t.classList.contains('mh-node-field')) return;
      var nid = t.getAttribute('data-node-id');
      var field = t.getAttribute('data-field');
      if (!field || !MH_BRANCH_FIELDS[field]) return;
      var n = findNodeById(treeRoot, nid);
      if (!n) return;
      n[field] = String(t.value);
      writeSerializedJson();
      var wrap = t.closest('.mh-node');
      updateNodeSummaryDom(wrap);
    });

    chartEl.addEventListener('click', function (e) {
      var editToggle = e.target.closest('.mh-toggle-edit');
      if (editToggle) {
        e.preventDefault();
        var w = editToggle.closest('.mh-node');
        if (w) w.classList.add('mh-node--editing');
        return;
      }
      var doneToggle = e.target.closest('.mh-toggle-done');
      if (doneToggle) {
        e.preventDefault();
        var wDone = doneToggle.closest('.mh-node');
        if (wDone) {
          wDone.classList.remove('mh-node--editing');
          updateNodeSummaryDom(wDone);
        }
        return;
      }
      var addB = e.target.closest('.mh-add-branch');
      if (addB) {
        e.preventDefault();
        var nid = addB.getAttribute('data-node-id');
        var n = findNodeById(treeRoot, nid);
        if (n) {
          n.children.unshift(createHierarchyNode());
          renderTree();
        }
        return;
      }
      var addS = e.target.closest('.mh-add-sibling');
      if (addS && !addS.disabled) {
        e.preventDefault();
        var sid = addS.getAttribute('data-node-id');
        var pref = findParentRef(sid);
        if (pref) {
          pref.parent.children.splice(pref.index + 1, 0, createHierarchyNode());
          renderTree();
        }
        return;
      }
      var rm = e.target.closest('.mh-remove-node');
      if (rm && !rm.disabled) {
        e.preventDefault();
        var rid = rm.getAttribute('data-node-id');
        removeNodeFromTree(rid);
        renderTree();
      }
    });

    enabled.addEventListener('change', function () {
      var on = enabled.checked;
      panel.hidden = !on;
      panel.setAttribute('aria-hidden', on ? 'false' : 'true');
      if (!on) {
        jsonField.value = '';
      } else {
        renderTree();
      }
    });

    loadTreeFromJsonString(jsonField.value);
    renderTree();

    window.addEventListener('resize', scheduleLayoutBranchConnectors);
    var mhChartScroll = document.getElementById('mhChartScroll');
    if (mhChartScroll) {
      mhChartScroll.addEventListener(
        'scroll',
        function () {
          scheduleLayoutBranchConnectors();
        },
        { passive: true }
      );
    }
  }

  function initSlug() {
    var nameEl = document.getElementById('ap-project-name');
    var slugEl = document.getElementById('ap-project-slug');
    if (!nameEl || !slugEl) return;

    var slugManual = false;

    function autoSlugFromName() {
      if (slugManual) return;
      slugEl.value = slugify(nameEl.value);
    }

    nameEl.addEventListener('input', function () {
      if (!slugManual) {
        autoSlugFromName();
        return;
      }
      if (String(slugEl.value).trim() === '') {
        slugManual = false;
        autoSlugFromName();
      }
    });

    slugEl.addEventListener('input', function () {
      var auto = slugify(nameEl.value);
      var cur = String(slugEl.value).trim();
      slugManual = cur !== '' && cur !== auto;
    });

    slugEl.addEventListener('blur', function () {
      var cur = String(slugEl.value).trim();
      if (cur === '') {
        slugManual = false;
        slugEl.value = slugify(nameEl.value);
      }
    });

    if (String(nameEl.value).trim() && !String(slugEl.value).trim()) {
      autoSlugFromName();
    }
  }

  function init() {
    initDefineManagement();
    initManagementHierarchy();
    initSavedPeopleDirectory();
    initAddProjectDraft();
    initSlug();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
