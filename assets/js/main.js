/**
 * Fusion Admin Panel - Full Interactive JS
 */

(function () {
  'use strict';

  function escapeHtml(s) {
    if (s == null) return '';
    return String(s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  // =============================================
  // Toast Notifications
  // =============================================

  function getToastContainer() {
    var c = document.querySelector('.toast-container');
    if (!c) {
      c = document.createElement('div');
      c.className = 'toast-container';
      document.body.appendChild(c);
    }
    return c;
  }

  function showToast(message, type) {
    type = type || 'success';
    var container = getToastContainer();
    var icons = {
      success: '<svg class="toast-icon" viewBox="0 0 24 24" fill="#4CAF50"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>',
      error: '<svg class="toast-icon" viewBox="0 0 24 24" fill="#F44336"><path d="M12 2C6.47 2 2 6.47 2 12s4.47 10 10 10 10-4.47 10-10S17.53 2 12 2zm5 13.59L15.59 17 12 13.41 8.41 17 7 15.59 10.59 12 7 8.41 8.41 7 12 10.59 15.59 7 17 8.41 13.41 12 17 15.59z"/></svg>',
      info: '<svg class="toast-icon" viewBox="0 0 24 24" fill="#1565C0"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>'
    };
    var toast = document.createElement('div');
    toast.className = 'toast' + (type !== 'success' ? ' ' + type : '');
    toast.innerHTML = icons[type] || icons.success;
    var span = document.createElement('span');
    span.textContent = message;
    toast.appendChild(span);
    container.appendChild(toast);

    setTimeout(function () {
      toast.style.animation = 'toastOut 0.3s ease forwards';
      setTimeout(function () { toast.remove(); }, 300);
    }, 3000);
  }

  // =============================================
  // Modal System
  // =============================================

  function openModal(title, bodyHtml, onSave) {
    closeAllModals();

    var titleId = 'modal-title-' + Date.now();
    var overlay = document.createElement('div');
    overlay.className = 'modal-overlay open';
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-labelledby', titleId);
    overlay.innerHTML =
      '<div class="modal">' +
        '<div class="modal-header">' +
          '<h3 id="' + titleId + '">' + escapeHtml(title) + '</h3>' +
          '<button class="modal-close" type="button" aria-label="Close">&times;</button>' +
        '</div>' +
        '<div class="modal-body">' + bodyHtml + '</div>' +
        '<div class="modal-footer">' +
          '<button class="btn-cancel" type="button">Cancel</button>' +
          '<button class="btn btn-primary modal-save" type="button">Save</button>' +
        '</div>' +
      '</div>';

    document.body.appendChild(overlay);

    overlay.querySelector('.modal-close').addEventListener('click', function () { closeAllModals(); });
    overlay.querySelector('.btn-cancel').addEventListener('click', function () { closeAllModals(); });
    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) closeAllModals();
    });

    overlay.querySelector('.modal-save').addEventListener('click', function () {
      if (typeof onSave === 'function') onSave(overlay);
    });

    var firstInput = overlay.querySelector('input, select, textarea');
    if (firstInput) firstInput.focus();

    return overlay;
  }

  function openConfirmModal(title, message, onConfirm) {
    closeAllModals();

    var titleId = 'confirm-title-' + Date.now();
    var overlay = document.createElement('div');
    overlay.className = 'modal-overlay open';
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-labelledby', titleId);
    overlay.innerHTML =
      '<div class="modal" style="max-width:420px;">' +
        '<div class="modal-header">' +
          '<h3 id="' + titleId + '">' + escapeHtml(title) + '</h3>' +
          '<button class="modal-close" type="button" aria-label="Close">&times;</button>' +
        '</div>' +
        '<div class="modal-body">' +
          '<div class="confirm-body">' +
            '<div class="warn-icon"><svg viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg></div>' +
            '<h4>' + escapeHtml(title) + '</h4>' +
            '<p>' + escapeHtml(message) + '</p>' +
          '</div>' +
        '</div>' +
        '<div class="modal-footer">' +
          '<button class="btn-cancel" type="button">Cancel</button>' +
          '<button class="btn btn-danger modal-confirm" type="button">Delete</button>' +
        '</div>' +
      '</div>';

    document.body.appendChild(overlay);

    overlay.querySelector('.modal-close').addEventListener('click', function () { closeAllModals(); });
    overlay.querySelector('.btn-cancel').addEventListener('click', function () { closeAllModals(); });
    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) closeAllModals();
    });

    overlay.querySelector('.modal-confirm').addEventListener('click', function () {
      if (typeof onConfirm === 'function') onConfirm();
      closeAllModals();
    });
  }

  /**
   * Add New Reservation Manager — single field + Submit (design mockup)
   */
  function openAddReservationManagerModal(onSubmit) {
    closeAllModals();
    var overlay = document.createElement('div');
    overlay.className = 'modal-overlay open';
    overlay.innerHTML =
      '<div class="modal modal--design" style="max-width:440px;">' +
        '<div class="modal-header modal-header--centered">' +
          '<button type="button" class="modal-close" aria-label="Close">&times;</button>' +
          '<h3>Add New Reservation Manager</h3>' +
        '</div>' +
        '<div class="modal-body">' +
          '<div class="form-group">' +
            '<label for="arm-name">Enter Reservation Manager Name</label>' +
            '<input type="text" id="arm-name" class="form-control form-control--muted" placeholder="Enter here...">' +
          '</div>' +
        '</div>' +
        '<div class="modal-footer modal-footer--full">' +
          '<button type="button" class="btn btn-primary modal-arm-submit">Submit</button>' +
        '</div>' +
      '</div>';
    document.body.appendChild(overlay);

    function bindClose() {
      overlay.querySelector('.modal-close').addEventListener('click', closeAllModals);
      overlay.addEventListener('click', function (e) { if (e.target === overlay) closeAllModals(); });
    }
    bindClose();

    overlay.querySelector('.modal-arm-submit').addEventListener('click', function () {
      var name = overlay.querySelector('#arm-name').value.trim();
      if (!name) {
        showToast('Please enter a reservation manager name.', 'error');
        return;
      }
      if (typeof onSubmit === 'function') onSubmit(name);
      closeAllModals();
      showToast('Reservation Manager added.');
    });

    var inp = overlay.querySelector('#arm-name');
    if (inp) inp.focus();
  }

  /**
   * Add New Amenity — Title, Icon upload, Details, Submit (right)
   */
  function openAddAmenityModal(onSubmit) {
    closeAllModals();
    var overlay = document.createElement('div');
    overlay.className = 'modal-overlay open';
    var uploadGlyph =
      '<svg class="amenity-icon-upload__glyph" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16h6v-6h4l-7-7-7 7h4zm-4 2h14v2H5z"/></svg>';
    overlay.innerHTML =
      '<div class="modal modal--design modal--amenity" style="max-width:440px;">' +
        '<div class="modal-header modal-header--centered">' +
          '<button type="button" class="modal-close" aria-label="Close">&times;</button>' +
          '<h3>Add New Amenity</h3>' +
        '</div>' +
        '<div class="modal-body">' +
          '<div class="form-group">' +
            '<label for="an-amenity-title">Title</label>' +
            '<input type="text" id="an-amenity-title" class="form-control form-control--muted" placeholder="">' +
          '</div>' +
          '<div class="form-group">' +
            '<label>Icon</label>' +
            '<label class="amenity-icon-upload">' +
              '<span class="amenity-icon-upload__text" id="anAmenityIconLabel">Upload here</span>' +
              uploadGlyph +
              '<input type="file" id="an-amenity-icon-input" accept="image/*" tabindex="-1">' +
            '</label>' +
          '</div>' +
          '<div class="form-group">' +
            '<label for="an-amenity-details">Details</label>' +
            '<textarea id="an-amenity-details" class="form-control form-control--muted" rows="4" placeholder="Enter here..."></textarea>' +
          '</div>' +
        '</div>' +
        '<div class="modal-footer modal-footer--amenity">' +
          '<button type="button" class="btn btn-primary an-amenity-submit">Submit</button>' +
        '</div>' +
      '</div>';
    document.body.appendChild(overlay);

    overlay.querySelector('.modal-close').addEventListener('click', closeAllModals);
    overlay.addEventListener('click', function (e) { if (e.target === overlay) closeAllModals(); });

    var fileInput = overlay.querySelector('#an-amenity-icon-input');
    var iconLabel = overlay.querySelector('#anAmenityIconLabel');
    fileInput.addEventListener('change', function () {
      if (fileInput.files && fileInput.files[0]) {
        iconLabel.textContent = fileInput.files[0].name;
      } else {
        iconLabel.textContent = 'Upload here';
      }
    });

    overlay.querySelector('.an-amenity-submit').addEventListener('click', function () {
      var title = overlay.querySelector('#an-amenity-title').value.trim();
      var details = overlay.querySelector('#an-amenity-details').value.trim();
      if (!title) {
        showToast('Please enter a title.', 'error');
        return;
      }
      if (typeof onSubmit === 'function') {
        onSubmit({
          title: title,
          details: details,
          file: fileInput.files && fileInput.files[0] ? fileInput.files[0] : null
        });
      }
      closeAllModals();
      showToast('Amenity saved.');
    });

    overlay.querySelector('#an-amenity-title').focus();
  }

  /**
   * Edit Reservation Manager — multi-field + listbox role + Submit
   */
  function openEditReservationManagerModal(row, onSave) {
    closeAllModals();
    var cells = row.querySelectorAll('td');
    var fn = cells[1] ? cells[1].textContent.trim() : '';
    var ln = cells[2] ? cells[2].textContent.trim() : '';
    var email = cells[3] ? cells[3].textContent.trim() : '';
    var phone = cells[4] ? cells[4].textContent.trim() : '';
    var role = cells[5] ? cells[5].textContent.trim() : 'Prime Reservation Manager';

    var overlay = document.createElement('div');
    overlay.className = 'modal-overlay open';
    overlay.innerHTML =
      '<div class="modal modal--design" style="max-width:520px;">' +
        '<div class="modal-header modal-header--centered">' +
          '<button type="button" class="modal-close" aria-label="Close">&times;</button>' +
          '<h3>Edit Reservation Manager</h3>' +
        '</div>' +
        '<div class="modal-body">' +
          '<div class="modal-form-grid-2">' +
            '<div class="form-group"><label for="erm-fn">First Name</label>' +
              '<input type="text" id="erm-fn" class="form-control form-control--muted" placeholder="Enter here..."></div>' +
            '<div class="form-group"><label for="erm-ln">Last Name</label>' +
              '<input type="text" id="erm-ln" class="form-control form-control--muted" placeholder="Enter here..."></div>' +
            '<div class="form-group"><label for="erm-email">Email</label>' +
              '<input type="email" id="erm-email" class="form-control form-control--muted" placeholder="Enter here..."></div>' +
            '<div class="form-group"><label for="erm-phone">Phone Number</label>' +
              '<input type="text" id="erm-phone" class="form-control form-control--muted" placeholder="Enter here..."></div>' +
          '</div>' +
          '<div class="form-group">' +
            '<label>Assign Accommodations</label>' +
            '<div class="modal-field-row">' +
              '<select id="erm-accom" class="form-control form-control--muted">' +
                '<option value="">Select here...</option>' +
                '<option>Mt. Bracey Lodge</option><option>DVN 1</option><option>DVN 2</option><option>ANC OH</option><option>WR No</option>' +
              '</select>' +
              '<button type="button" class="btn btn-primary btn-sm erm-add-tag">Add</button>' +
            '</div>' +
            '<div class="tag-list erm-tag-list" style="margin-top:8px;"></div>' +
          '</div>' +
          '<div class="modal-edit-rm-bottom">' +
            '<div class="form-group" style="margin-bottom:0;">' +
              '<label for="erm-role">Reservation Manager Role</label>' +
              '<select id="erm-role" class="form-control modal-listbox" size="4">' +
                '<option>Prime Reservation Manager</option>' +
                '<option>Client Reservation Manager</option>' +
                '<option>LNG Canada Reservation Manager</option>' +
              '</select>' +
            '</div>' +
            '<div class="modal-edit-rm-submit">' +
              '<button type="button" class="btn btn-primary erm-submit">Submit</button>' +
            '</div>' +
          '</div>' +
        '</div>' +
      '</div>';
    document.body.appendChild(overlay);

    overlay.querySelector('#erm-fn').value = fn;
    overlay.querySelector('#erm-ln').value = ln;
    overlay.querySelector('#erm-email').value = email;
    overlay.querySelector('#erm-phone').value = phone;

    var roleSel = overlay.querySelector('#erm-role');
    var opts = roleSel.querySelectorAll('option');
    for (var i = 0; i < opts.length; i++) {
      if (opts[i].textContent.trim() === role) {
        roleSel.selectedIndex = i;
        break;
      }
    }

    if (cells[6]) {
      var parts = cells[6].innerText.trim().split(/\n+/);
      var tagList = overlay.querySelector('.erm-tag-list');
      parts.forEach(function (p) {
        p = p.trim();
        if (!p) return;
        var span = document.createElement('span');
        span.className = 'tag';
        span.innerHTML = p + ' <button type="button" class="tag-remove">&times;</button>';
        tagList.appendChild(span);
      });
    }

    overlay.querySelector('.modal-close').addEventListener('click', closeAllModals);
    overlay.addEventListener('click', function (e) { if (e.target === overlay) closeAllModals(); });

    overlay.querySelector('.erm-add-tag').addEventListener('click', function () {
      var sel = overlay.querySelector('#erm-accom');
      var v = sel.value;
      if (!v) return;
      var list = overlay.querySelector('.erm-tag-list');
      var span = document.createElement('span');
      span.className = 'tag';
      span.innerHTML = v + ' <button type="button" class="tag-remove">&times;</button>';
      list.appendChild(span);
      sel.selectedIndex = 0;
    });

    overlay.querySelector('.erm-tag-list').addEventListener('click', function (e) {
      if (e.target.classList.contains('tag-remove')) {
        e.target.closest('.tag').remove();
      }
    });

    overlay.querySelector('.erm-submit').addEventListener('click', function () {
      var data = {
        firstName: overlay.querySelector('#erm-fn').value.trim(),
        lastName: overlay.querySelector('#erm-ln').value.trim(),
        email: overlay.querySelector('#erm-email').value.trim(),
        phone: overlay.querySelector('#erm-phone').value.trim(),
        role: roleSel.value,
        accommodations: []
      };
      overlay.querySelectorAll('.erm-tag-list .tag').forEach(function (t) {
        data.accommodations.push(t.textContent.replace(/\u00d7|×/g, '').trim());
      });
      if (typeof onSave === 'function') onSave(data, overlay);
      closeAllModals();
      showToast('Reservation Manager updated.');
    });
  }

  /**
   * Delete Project? — choice toggles + closing date + LodgeX password
   */
  function openDeleteProjectModal(projectName, onConfirmDelete) {
    closeAllModals();
    var overlay = document.createElement('div');
    overlay.className = 'modal-overlay open';
    overlay.innerHTML =
      '<div class="modal modal--design" style="max-width:460px;">' +
        '<div class="modal-header modal-header--centered">' +
          '<button type="button" class="modal-close" aria-label="Close">&times;</button>' +
          '<h3>Delete Project?</h3>' +
        '</div>' +
        '<p class="modal-subtitle">Are you sure you want to delete this project?</p>' +
        '<div class="modal-body" style="padding-top:0;">' +
          '<div class="choice-toggle" role="group" aria-label="Keep or delete">' +
            '<button type="button" class="choice-toggle__btn choice-toggle__keep is-selected" data-choice="keep">' +
              '<span class="choice-toggle__icon"></span> No, Keep' +
            '</button>' +
            '<button type="button" class="choice-toggle__btn choice-toggle__delete" data-choice="delete">' +
              '<span class="choice-toggle__icon"></span> Yes, Delete Project' +
            '</button>' +
          '</div>' +
          '<div class="form-group">' +
            '<label>What was the official day the project closed?</label>' +
            '<div class="date-input-wrap">' +
              '<input type="date" id="dpm-closing" class="form-control form-control--muted">' +
              '<span class="date-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/></svg></span>' +
            '</div>' +
          '</div>' +
          '<div class="form-group">' +
            '<label for="dpm-pw">Enter your LodgeX password</label>' +
            '<input type="password" id="dpm-pw" class="form-control form-control--muted" placeholder="Enter here..." autocomplete="current-password">' +
          '</div>' +
        '</div>' +
        '<div class="modal-footer modal-footer--full">' +
          '<button type="button" class="btn btn-primary dpm-submit">Submit</button>' +
        '</div>' +
      '</div>';
    document.body.appendChild(overlay);

    var deleteChoice = false;
    var keepBtn = overlay.querySelector('.choice-toggle__keep');
    var delBtn = overlay.querySelector('.choice-toggle__delete');

    function setChoice(isDelete) {
      deleteChoice = isDelete;
      keepBtn.classList.toggle('is-selected', !isDelete);
      delBtn.classList.toggle('is-selected', isDelete);
    }

    keepBtn.addEventListener('click', function () { setChoice(false); });
    delBtn.addEventListener('click', function () { setChoice(true); });

    overlay.querySelector('.modal-close').addEventListener('click', closeAllModals);
    overlay.addEventListener('click', function (e) { if (e.target === overlay) closeAllModals(); });

    overlay.querySelector('.dpm-submit').addEventListener('click', function () {
      if (!deleteChoice) {
        showToast('Project kept.', 'info');
        closeAllModals();
        return;
      }
      var d = overlay.querySelector('#dpm-closing').value;
      var pw = overlay.querySelector('#dpm-pw').value.trim();
      if (!d || !pw) {
        showToast('Enter closing date and password to delete.', 'error');
        return;
      }
      if (typeof onConfirmDelete === 'function') onConfirmDelete();
      closeAllModals();
      showToast('Project "' + projectName + '" deleted.');
    });
  }

  /**
   * Leaving This Page — draft / stay / discard
   */
  function openLeavingPageModal(pendingHref) {
    closeAllModals();
    var overlay = document.createElement('div');
    overlay.className = 'modal-overlay open';
    overlay.innerHTML =
      '<div class="modal modal--design modal--leaving" style="max-width:480px;">' +
        '<div class="modal-header modal-header--centered">' +
          '<button type="button" class="modal-close leaving-modal-close" aria-label="Close">&times;</button>' +
          '<h3>Leaving This Page</h3>' +
        '</div>' +
        '<div class="modal-body">' +
          '<p class="leaving-modal-text">You\'re in the middle of creating a new project / accommodation. Switching to another page will cancel that process. However you can save it to drafts. Do you still want to switch?</p>' +
        '</div>' +
        '<div class="modal-footer modal-footer--leaving">' +
          '<button type="button" class="btn btn-outline btn-leaving-save">Save To Drafts &amp; Switch</button>' +
          '<button type="button" class="btn btn-primary btn-leaving-stay">Stay On Page</button>' +
          '<button type="button" class="btn btn-danger btn-leaving-lodge">Discard draft</button>' +
        '</div>' +
      '</div>';
    document.body.appendChild(overlay);

    overlay.querySelector('.leaving-modal-close').addEventListener('click', closeAllModals);
    overlay.addEventListener('click', function (e) { if (e.target === overlay) closeAllModals(); });

    overlay.querySelector('.btn-leaving-save').addEventListener('click', function () {
      showToast('Saved to drafts.');
      closeAllModals();
      if (pendingHref) window.location.href = pendingHref;
    });
    overlay.querySelector('.btn-leaving-stay').addEventListener('click', closeAllModals);
    overlay.querySelector('.btn-leaving-lodge').addEventListener('click', function () {
      closeAllModals();
      showToast('Draft discarded.');
    });
  }

  function closeAllModals() {
    document.querySelectorAll('.modal-overlay').forEach(function (m) {
      if (m.classList.contains('modal-overlay--persist')) {
        m.classList.remove('open');
        m.setAttribute('aria-hidden', 'true');
      } else {
        m.remove();
      }
    });
    var accOv = document.getElementById('accommodationWidgetOverlay');
    if (!accOv || !accOv.classList.contains('open')) {
      document.body.style.overflow = '';
    }
  }

  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    var inlineRow = document.querySelector('tr.tr--inline-editing');
    if (inlineRow && inlineRow._inlineBackup) {
      restoreInlineBackup(inlineRow);
      return;
    }
    closeAllModals();
  });

  // =============================================
  // Page Config - defines fields per page
  // =============================================

  function getPageConfig() {
    var path = window.location.pathname;
    var projectOptions = [
      'NorthStar Phase 2',
      'Bracey Lodge Expansion',
      'Emerson Creek Build',
      'Mt. Bracey Cedar Project',
      'Wind Farm Housing',
      'Eagle Creek Camp',
      'Coastal Pipeline North',
      'Highland Timber Works'
    ];

    if (path.indexOf('clients') !== -1) {
      return {
        name: 'Client',
        fields: [
          { key: 'client', label: 'Client', type: 'text', col: 1 },
          { key: 'contact', label: 'Contact Person Name', type: 'text', col: 2 },
          { key: 'email', label: 'Contact Person Email', type: 'email', col: 3 },
          { key: 'phone', label: 'Contact Person Phone', type: 'text', col: 4 },
          { key: 'address', label: 'Client Address', type: 'text', col: 5 },
          { key: 'status', label: 'Status', type: 'select', options: ['Active', 'Inactive'], col: 6 }
        ]
      };
    }
    // Use projects.php so /projects/.../ in the URL path (htdocs folder) does not match here.
    if (path.indexOf('projects.php') !== -1 && path.indexOf('project-modules') === -1) {
      return {
        name: 'Project',
        fields: [
          { key: 'name', label: 'Project Name', type: 'text', col: 1 },
          { key: 'client', label: 'Client', type: 'text', col: 2 },
          { key: 'location', label: 'Location', type: 'text', col: 3 },
          { key: 'start', label: 'Start Date', type: 'date', col: 4 },
          { key: 'end', label: 'End Date', type: 'date', col: 5 },
          { key: 'status', label: 'Status', type: 'select', options: ['Active', 'Completed', 'On Hold'], col: 6 }
        ]
      };
    }
    if (path.indexOf('accommodations') !== -1 && path.indexOf('create-accommodation') === -1) {
      var accomRmOpts = [
        'CGL Reservation Manager',
        'Northstar RM',
        'Site Coordinator',
        'Front Desk RM',
        'Scheduling Coordinator'
      ];
      var accomExecOpts = [
        'Dorm A - 30',
        'Dorm B - (8/30 Booked)',
        'Block 1 - 24',
        'Block 2 - (22/24 Booked)',
        'East Wing - 40',
        'West Annex - 18'
      ];
      var accomSrOpts = [
        'Sr. Exec Wing - 12',
        'Annex - (4/12 Booked)',
        'Sr. Suites - 6 (Full)',
        'Executive Block A',
        'Executive Block B'
      ];
      var accomWsOpts = [
        'Wellsite Z (1/2 Booked)',
        'Wellsite 4 (0/3 Booked)',
        'Wellsite 1',
        'Wellsite 2',
        'Wellsite North',
        'Wellsite South'
      ];
      return {
        name: 'Accommodation',
        fields: [
          { key: 'name', label: 'Accommodation', type: 'text', col: 0 },
          {
            key: 'project',
            label: 'Project',
            type: 'select',
            placeholder: 'Select project\u2026',
            options: projectOptions,
            col: 1
          },
          { key: 'rm', label: 'Reservation Managers', type: 'bubbleMulti', options: accomRmOpts, col: 2 },
          { key: 'exec', label: 'Executive Dorms', type: 'bubbleMulti', options: accomExecOpts, col: 3 },
          { key: 'srExec', label: 'Sr. Exec Dorms', type: 'bubbleMulti', options: accomSrOpts, col: 4 },
          { key: 'wellsites', label: 'Wellsites', type: 'bubbleMulti', options: accomWsOpts, col: 5 },
          { key: 'status', label: 'Status', type: 'select', options: ['Active', 'Inactive', 'On Hold', 'Maintenance'], col: 6 },
          { key: 'assigned', label: 'Assigned Rooms', type: 'number', col: 7 },
          { key: 'unassigned', label: 'Unassigned Rooms', type: 'number', col: 8 }
        ]
      };
    }
    if (path.indexOf('users') !== -1) {
      return {
        name: 'User',
        fields: [
          { key: 'name', label: 'Full Name', type: 'text', col: 1 },
          { key: 'phone', label: 'Phone', type: 'text', col: 2 },
          { key: 'role', label: 'Role', type: 'select', options: ['Camp field liaison', 'Admin', 'Manager'], col: 3 },
          {
            key: 'project',
            label: 'Project',
            type: 'select',
            placeholder: 'Select project\u2026',
            options: projectOptions,
            col: 4
          },
          { key: 'accommodation', label: 'Accommodations', type: 'textarea', col: 5 },
          { key: 'status', label: 'App Active', type: 'select', options: ['Active', 'Inactive'], col: 6 },
          { key: 'rooms', label: 'Assigned Rooms', type: 'text', col: 7 }
        ]
      };
    }
    if (path.indexOf('roles') !== -1 && path.indexOf('project-modules') === -1) {
      return {
        name: 'Role',
        fields: [
          { key: 'title', label: 'Title', type: 'text', col: 1 }
        ]
      };
    }
    if (path.indexOf('channels') !== -1) {
      return {
        name: 'Channel',
        fields: [
          { key: 'name', label: 'Channel Name', type: 'text', col: 1 },
          { key: 'category', label: 'Category', type: 'select', options: ['Infotainment', 'News & Headlines', 'Sports', 'Movies'], col: 2 },
          { key: 'code', label: 'Channel Code', type: 'text', col: 3 },
          { key: 'number', label: 'Channel #', type: 'number', col: 4 }
        ]
      };
    }
    if (path.indexOf('allowed-ips') !== -1) {
      return {
        name: 'Allowed IP',
        fields: [
          { key: 'camp', label: 'Camp', type: 'text', col: 1 },
          { key: 'ips', label: 'IP addresses (comma-separated)', type: 'textarea', col: 2 },
          { key: 'timing', label: 'Timing', type: 'text', col: 3 }
        ]
      };
    }
    if (path.indexOf('dorms') !== -1) {
      return {
        name: 'Dorm / Wellsite',
        fields: [
          { key: 'name', label: 'Name', type: 'text', col: 1 },
          { key: 'type', label: 'Type', type: 'select', options: ['Dorm', 'Hotel', 'Wellsite'], col: 2 },
          { key: 'capacity', label: 'Capacity', type: 'number', col: 3 },
          { key: 'floor', label: 'Floor', type: 'number', col: 4 },
          { key: 'accommodation', label: 'Accommodation', type: 'text', col: 5 }
        ]
      };
    }
    if (path.indexOf('room-types') !== -1) {
      return {
        name: 'Room Type',
        fields: [
          { key: 'name', label: 'Room Type', type: 'text', col: 1 },
          { key: 'roomsPerDorm', label: 'Total rooms per dorm', type: 'number', col: 2 }
        ]
      };
    }
    if (path.indexOf('polling') !== -1) {
      return {
        name: 'Poll',
        fields: [
          { key: 'title', label: 'Question', type: 'text', col: 1 },
          { key: 'status', label: 'Status', type: 'select', options: ['Active', 'Inactive'], col: 2 }
        ]
      };
    }
    if (path.indexOf('training-videos') !== -1) {
      return {
        name: 'Training Video',
        fields: [
          { key: 'title', label: 'Video Title', type: 'text', col: 0 },
          { key: 'category', label: 'Category', type: 'select', options: ['Modifications & Drafts', 'Onboarding', 'Safety', 'Operations', 'Software'], col: 1 },
          { key: 'assignTo', label: 'Assign To', type: 'text', col: 2 },
          { key: 'version', label: 'Version', type: 'text', col: 4 }
        ]
      };
    }
    if (path.indexOf('project-modules') !== -1) {
      var pmOpts =
        typeof window !== 'undefined' && window.__PROJECT_MODULE_OPTIONS && window.__PROJECT_MODULE_OPTIONS.length
          ? window.__PROJECT_MODULE_OPTIONS
          : [
              'LMS (learning management system)',
              'Journey management',
              'Accommodation management',
              'AI integration',
              'Scheduling management',
              'App integration',
              'Time sheets'
            ];
      return {
        name: 'Module',
        fields: [
          { key: 'project', label: 'Project', type: 'text', col: 1 },
          { key: 'userType', label: 'User Type', type: 'text', col: 2 },
          { key: 'module', label: 'Module', type: 'bubbleMulti', options: pmOpts, col: 3 },
          { key: 'scheduling', label: 'Scheduling Mode Status', type: 'select', options: ['Active', 'Inactive'], col: 4 },
          { key: 'reservation', label: 'Reservation Mode Status', type: 'select', options: ['Active', 'Inactive'], col: 5 }
        ]
      };
    }

    return null;
  }

  // =============================================
  // Build form HTML from config
  // =============================================

  function buildFormHtml(fields, values) {
    values = values || {};
    var html = '';
    for (var i = 0; i < fields.length; i++) {
      var f = fields[i];
      var val = values[f.key] || '';
      html += '<div class="form-group">';
      html += '<label for="field-' + f.key + '">' + f.label + '</label>';

      if (f.type === 'select') {
        html += '<select class="form-control" id="field-' + f.key + '" data-key="' + f.key + '">';
        for (var j = 0; j < f.options.length; j++) {
          var sel = (f.options[j] === val) ? ' selected' : '';
          html += '<option' + sel + '>' + f.options[j] + '</option>';
        }
        html += '</select>';
      } else if (f.type === 'textarea') {
        html += '<textarea class="form-control" id="field-' + f.key + '" data-key="' + f.key + '" rows="3">' + val + '</textarea>';
      } else {
        html += '<input class="form-control" type="' + f.type + '" id="field-' + f.key + '" data-key="' + f.key + '" value="' + val + '">';
      }
      html += '</div>';
    }
    return html;
  }

  // =============================================
  // Read row data into key-value map
  // =============================================

  function readAccomStackCellText(cell) {
    if (!cell) return '';
    var stack = cell.querySelector('.accom-stack');
    if (!stack) return cell.textContent.trim();
    var direct = stack.querySelectorAll(':scope > span');
    if (direct.length) {
      return Array.prototype.map
        .call(direct, function (s) {
          return s.textContent.trim();
        })
        .filter(Boolean)
        .join('\n');
    }
    return stack.textContent.trim();
  }

  /** Comma/newline-separated project names → Users table tag cells */
  function formatUserProjectTagsHtml(val) {
    var parts = String(val || '')
      .split(/[,\n]+/)
      .map(function (s) {
        return s.trim();
      })
      .filter(function (s) {
        return s.length;
      });
    if (!parts.length) {
      return '<div class="user-cell-tags"><span class="user-cell-tag">\u2014</span></div>';
    }
    return (
      '<div class="user-cell-tags">' +
      parts
        .map(function (p) {
          return '<span class="user-cell-tag">' + escapeHtml(p) + '</span>';
        })
        .join('') +
      '</div>'
    );
  }

  /** Project Modules: newline-stored value → comma-separated display in table cells. */
  function formatProjectModulesCellHtml(val) {
    var lines = String(val || '')
      .split(/\n+/)
      .map(function (s) {
        return s.trim();
      })
      .filter(Boolean);
    if (!lines.length) {
      return '<span class="pm-module-display pm-module-display--empty">\u2014</span>';
    }
    return '<span class="pm-module-display">' + lines.map(escapeHtml).join(', ') + '</span>';
  }

  /** Reverse table display (commas or newlines) into newline-separated raw for bubbleMulti. */
  function parseProjectModulesDisplayToRaw(text) {
    var t = String(text || '').trim();
    if (!t || t === '\u2014') return '';
    if (/\n/.test(t)) {
      return t
        .split(/\n+/)
        .map(function (s) {
          return s.trim();
        })
        .filter(Boolean)
        .join('\n');
    }
    return t
      .split(/\s*,\s*/)
      .filter(Boolean)
      .join('\n');
  }

  function formatAccomStackHtml(val, wide) {
    var lines = String(val || '')
      .split(/\n+/)
      .map(function (s) {
        return s.trim();
      })
      .filter(Boolean);
    var inner = !lines.length ? '<span>\u2014</span>' : lines
      .map(function (line) {
        return '<span>' + escapeHtml(line) + '</span>';
      })
      .join('');
    var cls = wide ? 'accom-stack accom-stack--wide' : 'accom-stack';
    return '<span class="' + cls + '">' + inner + '</span>';
  }

  function readRowData(row, config) {
    var data = {};
    var cells = row.querySelectorAll('td');
    var path = window.location.pathname || '';
    var isAccomList = path.indexOf('accommodations') !== -1 && path.indexOf('create-accommodation') === -1;

    for (var i = 0; i < config.fields.length; i++) {
      var f = config.fields[i];
      var cell = cells[f.col];
        if (cell) {
        if (path.indexOf('project-modules') !== -1 && f.key === 'module') {
          var pmHidRead = cell.querySelector('input.table-inline-bubble-value[data-inline-key="module"]');
          var pmDispRead = cell.querySelector('.pm-module-display');
          if (pmHidRead) {
            data[f.key] = pmHidRead.value;
          } else if (pmDispRead) {
            data[f.key] = parseProjectModulesDisplayToRaw(pmDispRead.textContent);
          } else {
            data[f.key] = cell.textContent.trim().split('\n')[0].trim();
          }
          continue;
        }
        if (isAccomList && (f.key === 'rm' || f.key === 'exec' || f.key === 'srExec' || f.key === 'wellsites')) {
          data[f.key] = readAccomStackCellText(cell);
          continue;
        }
        var userProjTags = cell.querySelectorAll('.user-cell-tag');
        if (path.indexOf('users') !== -1 && f.key === 'project' && userProjTags.length) {
          var pt = Array.prototype.map
            .call(userProjTags, function (p) {
              return p.textContent.trim();
            })
            .filter(function (s) {
              return s.length && s !== '\u2014';
            });
          data[f.key] = pt.length ? pt[0] : '';
          continue;
        }
        if (path.indexOf('users') !== -1 && f.key === 'accommodation') {
          var acTags = cell.querySelectorAll('.user-cell-tag');
          if (acTags.length) {
            data[f.key] = Array.prototype.map
              .call(acTags, function (p) {
                return p.textContent.trim();
              })
              .filter(function (s) {
                return s.length && s !== '\u2014';
              })
              .join(', ');
          } else {
            data[f.key] = cell.textContent.trim();
          }
          continue;
        }
        var ipPills = cell.querySelectorAll('.ip-pill');
        var strong = cell.querySelector('strong');
        var badge = cell.querySelector('.badge');
        if (f.key === 'ips' && ipPills.length) {
          data[f.key] = Array.prototype.map.call(ipPills, function (p) {
            return p.textContent.trim();
          }).join(', ');
        } else if (strong) {
          data[f.key] = strong.textContent.trim();
        } else if (badge) {
          data[f.key] = badge.textContent.trim();
        } else {
          data[f.key] = cell.textContent.trim().split('\n')[0].trim();
        }
      }
    }
    return data;
  }

  // =============================================
  // Write field values back to row cells (modal or inline)
  // =============================================

  function applyValuesToRowCells(row, config, valuesMap) {
    var cells = row.querySelectorAll('td');
    for (var i = 0; i < config.fields.length; i++) {
      var f = config.fields[i];
      if (!cells[f.col]) continue;
      if (valuesMap[f.key] === undefined) continue;

      var val = String(valuesMap[f.key] != null ? valuesMap[f.key] : '').trim();
      var cell = cells[f.col];
      var pathApply = window.location.pathname || '';
      var isAccomListApply = pathApply.indexOf('accommodations') !== -1 && pathApply.indexOf('create-accommodation') === -1;

      if (pathApply.indexOf('users') !== -1 && f.key === 'project') {
        cell.innerHTML = formatUserProjectTagsHtml(val);
        continue;
      }
      if (pathApply.indexOf('users') !== -1 && f.key === 'accommodation') {
        cell.innerHTML = formatUserProjectTagsHtml(val);
        continue;
      }

      if (isAccomListApply && (f.key === 'rm' || f.key === 'exec' || f.key === 'srExec' || f.key === 'wellsites')) {
        cell.innerHTML = formatAccomStackHtml(val, f.key === 'rm');
        continue;
      }

      if (pathApply.indexOf('project-modules') !== -1 && f.key === 'module') {
        cell.innerHTML = formatProjectModulesCellHtml(val);
        continue;
      }

      if (f.key === 'status' || f.key === 'name' || f.key === 'title' || f.key === 'company' || f.key === 'scheduling' || f.key === 'reservation') {
        var badge = cell.querySelector('.badge');
        var strong = cell.querySelector('strong');
        if (badge) {
          badge.textContent = val;
          badge.className = 'badge ' + getBadgeClass(val);
        } else if (strong) {
          strong.textContent = val;
          if (f.key === 'name') {
            var thumb = cell.querySelector('.table-cell-media__thumb');
            if (thumb) {
              var p = val.split(/\s+/).filter(function (w) { return w.length; });
              var ini2 = p.map(function (w) { return w.charAt(0); }).join('').substring(0, 2).toUpperCase();
              thumb.textContent = ini2 || '?';
            }
          }
        } else {
          cell.textContent = val;
        }
      } else {
        var existingBadge = cell.querySelector('.badge');
        if (existingBadge) {
          existingBadge.textContent = val;
          existingBadge.className = 'badge ' + getBadgeClass(val);
        } else if (f.key === 'ips') {
          var ipsParts = val.split(/[,\n]+/).map(function (s) { return s.trim(); }).filter(function (s) { return s.length; });
          cell.className = 'ip-cell';
          cell.innerHTML = ipsParts.map(function (ip) {
            var safe = ip.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/"/g, '&quot;');
            return '<span class="ip-pill">' + safe + '</span>';
          }).join('');
        } else {
          cell.textContent = val;
        }
      }
    }
  }

  function writeRowData(row, config, overlay) {
    var valuesMap = {};
    for (var j = 0; j < config.fields.length; j++) {
      var fj = config.fields[j];
      var input = overlay.querySelector('[data-key="' + fj.key + '"]');
      if (input) valuesMap[fj.key] = input.value;
    }
    applyValuesToRowCells(row, config, valuesMap);
  }

  // =============================================
  // Inline edit (same tables as getPageConfig — no modal)
  // =============================================

  function restoreInlineBackup(row) {
    if (row.classList.contains('tr--inline-add')) {
      row.remove();
      return;
    }
    var b = row._inlineBackup;
    if (!b || !b.cells) return;
    var cells = row.querySelectorAll('td');
    for (var i = 0; i < b.cells.length; i++) {
      var item = b.cells[i];
      var cell = cells[item.col];
      if (cell) cell.innerHTML = item.html;
    }
    var actions = row.querySelector('td.actions');
    if (actions && b.actionsHtml != null) actions.innerHTML = b.actionsHtml;
    row.classList.remove('tr--inline-editing');
    delete row._inlineBackup;
  }

  function cancelAnyInlineEdit() {
    var open = document.querySelector('tr.tr--inline-editing');
    if (open) restoreInlineBackup(open);
  }

  function buildBubbleOptionList(f, rawVal) {
    var base = f.options && f.options.slice ? f.options.slice() : [];
    var seen = {};
    var out = [];
    function addLine(s) {
      s = String(s || '').trim();
      if (!s || seen[s]) return;
      seen[s] = true;
      out.push(s);
    }
    for (var b = 0; b < base.length; b++) addLine(base[b]);
    String(rawVal || '')
      .split(/\n+/)
      .forEach(function (line) {
        addLine(line);
      });
    return out;
  }

  /** Newline-separated value in hidden input, from checked boxes (option list order). */
  function syncBubbleValueFromCheckboxes(wrap) {
    var merged = wrap._mergedOpts || [];
    var hid = wrap.querySelector('input.table-inline-bubble-value');
    var selected = [];
    for (var i = 0; i < merged.length; i++) {
      var cb = wrap.querySelector('input.table-inline-bubble-cb[data-opt-index="' + i + '"]');
      if (cb && cb.checked) selected.push(merged[i]);
    }
    if (hid) hid.value = selected.join('\n');
  }

  /** Scrollable checkbox list — select many at once without an Add button. */
  function mountInlineBubbleMulti(cell, f, rawVal) {
    cell.innerHTML = '';
    var wrap = document.createElement('div');
    wrap.className = 'table-inline-field-wrap table-inline-bubble-wrap';
    var mergedOpts = buildBubbleOptionList(f, rawVal);
    wrap._mergedOpts = mergedOpts;

    var initLines = String(rawVal || '')
      .split(/\n+/)
      .map(function (s) {
        return s.trim();
      })
      .filter(function (s) {
        return s.length;
      });
    var initSet = {};
    for (var k = 0; k < initLines.length; k++) initSet[initLines[k]] = true;

    var hint = document.createElement('p');
    hint.className = 'table-inline-bubble-hint';
    hint.textContent = 'Select all that apply.';

    var checksWrap = document.createElement('div');
    checksWrap.className = 'table-inline-bubble-checks';
    checksWrap.setAttribute('role', 'group');

    for (var i = 0; i < mergedOpts.length; i++) {
      var label = document.createElement('label');
      label.className = 'table-inline-bubble-pick';
      var cb = document.createElement('input');
      cb.type = 'checkbox';
      cb.className = 'table-inline-bubble-cb';
      cb.setAttribute('data-opt-index', String(i));
      cb.checked = !!initSet[mergedOpts[i]];
      var span = document.createElement('span');
      span.className = 'table-inline-bubble-pick-text';
      span.textContent = mergedOpts[i];
      label.appendChild(cb);
      label.appendChild(span);
      checksWrap.appendChild(label);
    }

    var hidden = document.createElement('input');
    hidden.type = 'hidden';
    hidden.className = 'table-inline-bubble-value';
    hidden.setAttribute('data-inline-key', f.key);
    hidden.setAttribute('data-inline-allow-empty', 'true');

    wrap.appendChild(hint);
    wrap.appendChild(checksWrap);
    wrap.appendChild(hidden);

    checksWrap.addEventListener('change', function () {
      syncBubbleValueFromCheckboxes(wrap);
    });

    syncBubbleValueFromCheckboxes(wrap);

    cell.appendChild(wrap);
  }

  /** Reused by startInlineEdit and startInlineAddRow */
  function mountInlineInputInCell(cell, f, rawVal) {
    rawVal = rawVal != null ? String(rawVal) : '';
    if (f.type === 'bubbleMulti') {
      mountInlineBubbleMulti(cell, f, rawVal);
      return;
    }

    cell.innerHTML = '';
    var wrap = document.createElement('div');
    wrap.className = 'table-inline-field-wrap';

    if (f.type === 'select') {
      var sel = document.createElement('select');
      sel.className = 'form-control form-control--inline';
      sel.setAttribute('data-inline-key', f.key);
      if (f.placeholder) {
        var phOpt = document.createElement('option');
        phOpt.value = '';
        phOpt.textContent = f.placeholder;
        sel.appendChild(phOpt);
      }
      for (var j = 0; j < f.options.length; j++) {
        var opt = f.options[j];
        var o = document.createElement('option');
        o.value = opt;
        o.textContent = opt;
        if (opt === rawVal) o.selected = true;
        sel.appendChild(o);
      }
      wrap.appendChild(sel);
    } else if (f.type === 'textarea') {
      var ta = document.createElement('textarea');
      ta.className = 'form-control form-control--inline';
      ta.rows = 2;
      ta.setAttribute('data-inline-key', f.key);
      ta.value = rawVal;
      wrap.appendChild(ta);
    } else {
      var inp = document.createElement('input');
      inp.className = 'form-control form-control--inline';
      if (f.type === 'number') inp.type = 'number';
      else if (f.type === 'date') inp.type = 'date';
      else if (f.type === 'email') inp.type = 'email';
      else inp.type = 'text';
      inp.setAttribute('data-inline-key', f.key);
      inp.value = rawVal;
      wrap.appendChild(inp);
    }
    cell.appendChild(wrap);
  }

  function validateInlineRow(row) {
    var valid = true;
    row.querySelectorAll('[data-inline-key]').forEach(function (inp) {
      inp.style.borderColor = '';
      if (inp.getAttribute('data-inline-allow-empty') === 'true') return;
      if (inp.tagName === 'SELECT') return;
      if (!String(inp.value || '').trim()) {
        inp.style.borderColor = '#F44336';
        valid = false;
      }
    });
    return valid;
  }

  function collectInlineValues(row, config) {
    var out = {};
    for (var i = 0; i < config.fields.length; i++) {
      var f = config.fields[i];
      var inp = row.querySelector('[data-inline-key="' + f.key + '"]');
      if (inp) out[f.key] = inp.value;
    }
    return out;
  }

  function startInlineEdit(row, config) {
    cancelAnyInlineEdit();
    var data = readRowData(row, config);
    var cells = row.querySelectorAll('td');
    row._inlineBackup = { cells: [], actionsHtml: null };

    for (var i = 0; i < config.fields.length; i++) {
      var f = config.fields[i];
      var cell = cells[f.col];
      if (!cell) continue;
      row._inlineBackup.cells.push({ col: f.col, html: cell.innerHTML });
      var rawVal = data[f.key] != null ? String(data[f.key]) : '';
      mountInlineInputInCell(cell, f, rawVal);
    }

    var actions = row.querySelector('td.actions');
    if (actions) {
      row._inlineBackup.actionsHtml = actions.innerHTML;
      actions.innerHTML =
        '<button type="button" class="btn btn-primary btn-sm btn-inline-save">Save</button> ' +
        '<button type="button" class="btn btn-outline btn-sm btn-inline-cancel">Cancel</button>';
    }

    row.classList.add('tr--inline-editing');
    var firstField =
      row.querySelector('.table-inline-bubble-wrap input.table-inline-bubble-cb') ||
      row.querySelector('[data-inline-key]:not(input[type="hidden"])') ||
      row.querySelector('[data-inline-key]');
    if (firstField && firstField.focus) firstField.focus();
  }

  /** New row: draft line on the table (no Add modal). */
  function startInlineAddRow(config) {
    cancelAnyInlineEdit();
    var table = document.querySelector('.data-table');
    if (!table || !config) return;
    var tbody = table.querySelector('tbody');
    if (!tbody) return;

    var headers = table.querySelectorAll('thead th');
    var colCount = headers.length;
    var draftNum = tbody.querySelectorAll('tr').length + 1;

    var tr = document.createElement('tr');
    tr.className = 'tr--inline-editing tr--inline-add';

    for (var c = 0; c < colCount; c++) {
      var td = document.createElement('td');
      var headerText = headers[c].textContent.trim().toLowerCase();

      if (headerText === '#') {
        td.textContent = String(draftNum);
      } else if (headerText === 'actions' || headerText === 'action') {
        td.className = 'actions tv-actions';
        td.innerHTML =
          '<button type="button" class="btn btn-primary btn-sm btn-inline-save">Save</button> ' +
          '<button type="button" class="btn btn-outline btn-sm btn-inline-cancel">Cancel</button>';
      } else if (
        headerText === 'added' ||
        headerText === 'created' ||
        headerText === 'uploaded' ||
        headerText === 'last updated' ||
        headerText === 'last accessed'
      ) {
        td.textContent = '—';
      } else {
        var matched = false;
        for (var fi = 0; fi < config.fields.length; fi++) {
          var f = config.fields[fi];
          if (f.col !== c) continue;
          matched = true;
          mountInlineInputInCell(td, f, '');
          break;
        }
        if (!matched) {
          td.textContent = '—';
        }
      }
      tr.appendChild(td);
    }

    tbody.appendChild(tr);
    var firstField = tr.querySelector('[data-inline-key]');
    if (firstField && firstField.focus) firstField.focus();
  }

  function getBadgeClass(val) {
    var v = val.toLowerCase();
    var path = typeof window !== 'undefined' ? (window.location.pathname || '') : '';
    if (v === 'active' || v === 'enabled' || v === 'view') return 'badge-success';
    if (v === 'inactive' || v === 'disabled' || v === "can't view") {
      if (path.indexOf('project-modules') !== -1) return 'badge-inactive';
      if (path.indexOf('clients') !== -1) return 'badge-inactive';
      if (path.indexOf('polling') !== -1) {
        return 'badge-danger';
      }
      return 'badge-gray';
    }
    if (v === 'blocked' || v === 'closed') return 'badge-danger';
    if (v === 'on hold' || v === 'maintenance' || v === 'draft') return 'badge-warning';
    if (v === 'completed') return 'badge-gray';
    return 'badge-info';
  }

  // =============================================
  // Add new row to table
  // =============================================

  function appendRowFromValues(config, valuesMap) {
    var table = document.querySelector('.data-table');
    if (!table) return;
    var tbody = table.querySelector('tbody');
    var rows = tbody.querySelectorAll('tr');
    var newNum = rows.length + 1;

    var headers = table.querySelectorAll('th');
    var colCount = headers.length;
    var pathAppend = window.location.pathname || '';
    var isAccomAppend = pathAppend.indexOf('accommodations') !== -1 && pathAppend.indexOf('create-accommodation') === -1;

    var tr = document.createElement('tr');

    for (var c = 0; c < colCount; c++) {
      var td = document.createElement('td');
      var headerText = headers[c].textContent.trim().toLowerCase();

      if (headerText === '#') {
        td.textContent = newNum;
      } else if (headerText === 'actions' || headerText === 'action') {
        td.className = 'actions tv-actions';
        if ((window.location.pathname || '').indexOf('training-videos') !== -1) {
          td.innerHTML = '<button type="button" class="btn btn-primary btn-sm btn-tv-play">' +
            '<svg class="tv-icon-play" width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M8 5v14l11-7z"/></svg> Play</button> ' +
            '<button type="button" class="btn btn-outline btn-sm btn-tv-upload-version">' +
            '<svg class="tv-icon-upload" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg> Upload New Version</button>';
        } else {
          td.innerHTML = '<button class="btn btn-edit btn-sm">Edit</button> <button class="btn btn-danger btn-sm">Delete</button>';
        }
      } else if (headerText === 'added' || headerText === 'created' || headerText === 'uploaded' || headerText === 'last updated' || headerText === 'last accessed') {
        var now = new Date();
        var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        if ((window.location.pathname || '').indexOf('training-videos') !== -1 && headerText === 'added') {
          var am = now.getHours() >= 12 ? 'PM' : 'AM';
          var hr = now.getHours() % 12;
          if (hr === 0) hr = 12;
          var min = now.getMinutes();
          var minStr = min < 10 ? '0' + min : String(min);
          td.textContent = months[now.getMonth()] + ' ' + now.getDate() + ', ' + now.getFullYear() + ' at ' + hr + ':' + minStr + ' ' + am;
        } else {
          td.textContent = months[now.getMonth()] + ' ' + now.getDate() + ', ' + now.getFullYear();
        }
      } else {
        var matched = false;
        for (var fi = 0; fi < config.fields.length; fi++) {
          if (config.fields[fi].col === c) {
            var key = config.fields[fi].key;
            var val = valuesMap[key] != null ? String(valuesMap[key]).trim() : '';

            if (config.fields[fi].key === 'status' || headerText.indexOf('status') !== -1 || headerText === 'app active' || headerText === 'app schematics') {
              td.innerHTML = '<span class="badge ' + getBadgeClass(val) + '">' + val + '</span>';
            } else if (config.fields[fi].key === 'name' && (window.location.pathname || '').indexOf('channels') !== -1) {
              var parts = val.split(/\s+/).filter(function (w) { return w.length; });
              var ini = parts.map(function (w) { return w.charAt(0); }).join('').substring(0, 2).toUpperCase();
              if (!ini) ini = '?';
              td.innerHTML = '<div class="table-cell-media"><span class="table-cell-media__thumb" aria-hidden="true">' + ini + '</span><strong>' + val + '</strong></div>';
            } else if (config.fields[fi].key === 'name' || config.fields[fi].key === 'title' || config.fields[fi].key === 'company') {
              if ((window.location.pathname || '').indexOf('roles') !== -1 && config.fields[fi].key === 'title') {
                td.className = 'role-title-cell';
                var mm = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                var d = new Date();
                var h24 = d.getHours();
                var am = h24 >= 12 ? 'PM' : 'AM';
                var hr = h24 % 12;
                if (hr === 0) hr = 12;
                var min = d.getMinutes();
                var minStr = min < 10 ? '0' + min : String(min);
                var createdLine = 'Created ' + mm[d.getMonth()] + ' ' + d.getDate() + ', ' + d.getFullYear() + ' at ' + hr + ':' + minStr + ' ' + am;
                td.innerHTML = '<strong>' + val + '</strong><div class="role-created">' + createdLine + '</div>';
              } else if ((window.location.pathname || '').indexOf('training-videos') !== -1 && config.fields[fi].key === 'title') {
                var escTv = val.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/"/g, '&quot;');
                td.innerHTML = '<div class="tv-video-cell"><span class="tv-thumb" aria-hidden="true"></span><strong class="tv-video-title">' + escTv + '</strong></div>';
              } else if (isAccomAppend && config.fields[fi].key === 'name') {
                td.textContent = val;
              } else {
                td.innerHTML = '<strong>' + val + '</strong>';
              }
            } else if (config.fields[fi].key === 'ips') {
              var ipList = val.split(/[,\n]+/).map(function (s) { return s.trim(); }).filter(function (s) { return s.length; });
              td.className = 'ip-cell';
              td.innerHTML = ipList.map(function (ip) {
                return '<span class="ip-pill">' + ip.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/"/g, '&quot;') + '</span>';
              }).join('');
            } else if (config.fields[fi].key === 'ip') {
              td.innerHTML = '<code style="background:#f5f5f5;padding:2px 6px;border-radius:3px;">' + val + '</code>';
            } else if (pathAppend.indexOf('users') !== -1 && key === 'project') {
              td.innerHTML = formatUserProjectTagsHtml(val);
            } else if (pathAppend.indexOf('users') !== -1 && key === 'accommodation') {
              td.innerHTML = formatUserProjectTagsHtml(val);
            } else if (
              isAccomAppend &&
              (key === 'rm' || key === 'exec' || key === 'srExec' || key === 'wellsites')
            ) {
              td.innerHTML = formatAccomStackHtml(val, key === 'rm');
            } else if (pathAppend.indexOf('project-modules') !== -1 && key === 'module') {
              td.innerHTML = formatProjectModulesCellHtml(val);
            } else if (isAccomAppend && (key === 'assigned' || key === 'unassigned')) {
              td.className = 'col-num';
              td.textContent = val;
            } else {
              td.textContent = val;
            }
            matched = true;
            break;
          }
        }
        if (!matched) {
          if (headerText === 'permissions' && (window.location.pathname || '').indexOf('roles') !== -1) {
            td.className = 'role-permissions-cell';
            td.innerHTML = '<div class="role-perm-rows"><div class="role-perm-row">' +
              '<span class="role-perm-pill">Permission Title</span><span class="role-perm-pill">Permission Title</span><span class="role-perm-pill">Permission Title</span>' +
              '</div></div>';
          } else if (headerText === 'app schematics' && (window.location.pathname || '').indexOf('dorms') !== -1) {
            td.innerHTML = '<button type="button" class="btn btn-outline btn-sm btn-schematic-view">View</button>';
          } else {
            td.textContent = '---';
          }
        }
      }
      tr.appendChild(td);
    }

    tbody.appendChild(tr);
  }

  // =============================================
  // Validate form
  // =============================================

  function validateForm(overlay) {
    var inputs = overlay.querySelectorAll('.form-control');
    var valid = true;
    inputs.forEach(function (inp) {
      inp.style.borderColor = '';
      if (inp.tagName === 'SELECT') return;
      if (!inp.value.trim()) {
        inp.style.borderColor = '#F44336';
        valid = false;
      }
    });
    return valid;
  }

  // =============================================
  // Table pagination (25 data rows per page)
  // =============================================

  var TABLE_PAGE_SIZE = 25;

  function updatePaginationSubtitle(total, pageIndex1Based, pageSize) {
    pageSize = pageSize || TABLE_PAGE_SIZE;
    var sub = document.querySelector('.page-header .subtitle');
    if (!sub) return;
    if (total === 0) {
      sub.textContent = 'Showing 0 of 0 entries';
      return;
    }
    var start = (pageIndex1Based - 1) * pageSize + 1;
    var end = Math.min(pageIndex1Based * pageSize, total);
    sub.textContent = 'Showing ' + start + ' - ' + end + ' of ' + total + ' entries';
  }

  function rebuildPaginationUi(paginationUl, totalPages, currentPage) {
    paginationUl.innerHTML = '';
    var prevLi = document.createElement('li');
    if (currentPage <= 1) {
      prevLi.innerHTML = '<span class="prev pagination-nav--disabled" aria-hidden="true">&laquo;</span>';
    } else {
      prevLi.innerHTML = '<a href="#" class="prev" aria-label="Previous page">&laquo;</a>';
    }
    paginationUl.appendChild(prevLi);
    for (var p = 1; p <= totalPages; p++) {
      var li = document.createElement('li');
      if (p === currentPage) {
        li.innerHTML = '<span class="active">' + p + '</span>';
      } else {
        li.innerHTML = '<a href="#">' + p + '</a>';
      }
      paginationUl.appendChild(li);
    }
    var nextLi = document.createElement('li');
    if (currentPage >= totalPages) {
      nextLi.innerHTML = '<span class="next pagination-nav--disabled" aria-hidden="true">&raquo;</span>';
    } else {
      nextLi.innerHTML = '<a href="#" class="next" aria-label="Next page">&raquo;</a>';
    }
    paginationUl.appendChild(nextLi);
  }

  function applyPaginationToPanel(panel, pageIndex1Based) {
    var table = panel.querySelector('.data-table');
    var tbody = table && table.querySelector('tbody');
    var paginationUl = panel.querySelector('.pagination');
    if (!tbody || !paginationUl) return;

    var allRows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
    var eligible = allRows.filter(function (r) {
      return (
        !r.classList.contains('table-row--search-hidden') &&
        !r.classList.contains('table-row--filter-hidden')
      );
    });
    var total = eligible.length;
    var totalPages = Math.max(1, Math.ceil(total / TABLE_PAGE_SIZE) || 1);
    if (pageIndex1Based > totalPages) pageIndex1Based = totalPages;
    if (pageIndex1Based < 1) pageIndex1Based = 1;

    allRows.forEach(function (r) {
      r.classList.remove('table-row--page-hidden');
    });

    eligible.forEach(function (r, idx) {
      var pageStart = (pageIndex1Based - 1) * TABLE_PAGE_SIZE;
      var pageEnd = pageStart + TABLE_PAGE_SIZE;
      if (idx < pageStart || idx >= pageEnd) {
        r.classList.add('table-row--page-hidden');
      }
    });

    rebuildPaginationUi(paginationUl, totalPages, pageIndex1Based);
    updatePaginationSubtitle(total, pageIndex1Based, TABLE_PAGE_SIZE);
    panel._paginationPage = pageIndex1Based;
  }

  function initTablePaginationForPage() {
    document.querySelectorAll('.table-panel').forEach(function (panel) {
      if (!panel.querySelector('.data-table tbody tr') || !panel.querySelector('.pagination')) return;
      applyPaginationToPanel(panel, 1);
    });
  }

  function refreshTablePagination() {
    document.querySelectorAll('.table-panel').forEach(function (panel) {
      if (!panel.querySelector('.data-table tbody tr') || !panel.querySelector('.pagination')) return;
      var p = panel._paginationPage || 1;
      applyPaginationToPanel(panel, p);
    });
  }

  function refreshTablePaginationAfterAdd() {
    document.querySelectorAll('.table-panel').forEach(function (panel) {
      var table = panel.querySelector('.data-table');
      var pag = panel.querySelector('.pagination');
      if (!table || !pag) return;
      var tbody = table.querySelector('tbody');
      var allRows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
      var eligible = allRows.filter(function (r) {
        return (
          !r.classList.contains('table-row--search-hidden') &&
          !r.classList.contains('table-row--filter-hidden')
        );
      });
      var total = eligible.length;
      var totalPages = Math.max(1, Math.ceil(total / TABLE_PAGE_SIZE) || 1);
      applyPaginationToPanel(panel, totalPages);
    });
  }

  // =============================================
  // Main Init
  // =============================================

  document.addEventListener('DOMContentLoaded', function () {
    var config = getPageConfig();
    var isAddProject = window.location.pathname.indexOf('add-project') !== -1;

    // ---- "Add New" button (page header) ----
    // Skip when the control is a real link (e.g. Projects → Add New Project → add-project.php)
    var pathForAdd = window.location.pathname || '';
    var addBtn = document.getElementById('projectModulesAddBtn');
    if (!addBtn && pathForAdd.indexOf('training-videos') !== -1) {
      addBtn = document.querySelector('.table-toolbar .btn-primary');
    }
    if (!addBtn) {
      addBtn = document.querySelector('.page-header .btn-primary');
    }
    if (addBtn && config) {
      addBtn.addEventListener('click', function (e) {
        if (addBtn.tagName === 'A') {
          var h = addBtn.getAttribute('href');
          if (h && h !== '#' && h !== '') {
            return;
          }
        }
        e.preventDefault();
        startInlineAddRow(config);
      });
    }

    // ---- Edit buttons (inline row edit — no modal) ----
    document.addEventListener('click', function (e) {
      var saveBtn = e.target.closest('.btn-inline-save');
      if (saveBtn && config) {
        var srow = saveBtn.closest('tr');
        if (!srow || !srow.classList.contains('tr--inline-editing')) return;
        e.preventDefault();
        if (!validateInlineRow(srow)) {
          showToast('Please fill in all required fields.', 'error');
          return;
        }
        var vals = collectInlineValues(srow, config);

        if (srow.classList.contains('tr--inline-add')) {
          srow.remove();
          appendRowFromValues(config, vals);
          renumberTable();
          refreshTablePaginationAfterAdd();
          showToast(config.name + ' added successfully!');
          return;
        }

        applyValuesToRowCells(srow, config, vals);
        var act = srow.querySelector('td.actions');
        if (act && srow._inlineBackup && srow._inlineBackup.actionsHtml != null) {
          act.innerHTML = srow._inlineBackup.actionsHtml;
        }
        srow.classList.remove('tr--inline-editing');
        delete srow._inlineBackup;
        showToast(config.name + ' updated successfully!');
        return;
      }

      var cancelBtn = e.target.closest('.btn-inline-cancel');
      if (cancelBtn && config) {
        var crow = cancelBtn.closest('tr');
        if (!crow || !crow.classList.contains('tr--inline-editing')) return;
        e.preventDefault();
        restoreInlineBackup(crow);
        return;
      }

      var editBtn = e.target.closest('.btn-edit');
      if (!editBtn || !config) return;
      e.preventDefault();

      var row = editBtn.closest('tr');
      if (!row) return;

      startInlineEdit(row, config);
    });

    // ---- Delete buttons (non add-project pages) ----
    document.addEventListener('click', function (e) {
      if (isAddProject) return;
      var deleteBtn = e.target.closest('.btn-danger');
      if (!deleteBtn) return;
      if (deleteBtn.textContent.trim() !== 'Delete') return;
      e.preventDefault();

      var row = deleteBtn.closest('tr');
      if (!row) return;

      var itemName = '';
      var strong = row.querySelector('strong');
      if (strong) {
        itemName = strong.textContent.trim();
      } else {
        var cells = row.querySelectorAll('td');
        itemName = cells[1] ? cells[1].textContent.trim().split('\n')[0] : 'this item';
      }

      var path = window.location.pathname || '';
      var isProjectsList = path.indexOf('projects.php') !== -1 && path.indexOf('project-modules.php') === -1;

      if (isProjectsList) {
        openDeleteProjectModal(itemName, function () {
          row.classList.add('row-removing');
          setTimeout(function () {
            row.remove();
            renumberTable();
            refreshTablePagination();
          }, 300);
        });
        return;
      }

      openConfirmModal(
        'Delete ' + (config ? config.name : 'Item'),
        'Are you sure you want to delete "' + itemName + '"? This action cannot be undone.',
        function () {
          row.classList.add('row-removing');
          setTimeout(function () {
            row.remove();
            renumberTable();
            refreshTablePagination();
            showToast((config ? config.name : 'Item') + ' deleted successfully!');
          }, 300);
        }
      );
    });

    // ---- Renumber the # column after delete ----
    function renumberTable() {
      var table = document.querySelector('.data-table');
      if (!table) return;
      var firstTh = table.querySelector('thead th');
      if (!firstTh || firstTh.textContent.trim().toLowerCase() !== '#') {
        return;
      }
      var rows = table.querySelectorAll('tbody tr');
      rows.forEach(function (r, i) {
        var first = r.querySelector('td');
        if (first) first.textContent = i + 1;
      });
      var pathRen = window.location.pathname || '';
      if (pathRen.indexOf('project-modules') !== -1) {
        var subPm = document.querySelector('.page-header .subtitle');
        var n = rows.length;
        if (subPm) {
          if (n === 0) {
            subPm.textContent = 'Showing 0 of 0 entries';
          } else {
            subPm.textContent = 'Showing 1 - ' + n + ' of ' + n + ' entries';
          }
        }
      }
    }

    // ---- Table search ----
    var searchInputs = document.querySelectorAll('.search-box input');
    searchInputs.forEach(function (input) {
      input.addEventListener('input', function () {
        var query = this.value.toLowerCase();
        var panel = this.closest('.table-panel');
        var table = panel && panel.querySelector('.data-table');
        if (!table) return;
        var rows = table.querySelectorAll('tbody tr');
        rows.forEach(function (row) {
          var match = row.textContent.toLowerCase().includes(query);
          row.classList.toggle('table-row--search-hidden', !match);
        });
        if (panel && panel.querySelector('.pagination')) {
          applyPaginationToPanel(panel, 1);
        }
      });
    });

    // ---- Filter apply ----
    var applyButtons = document.querySelectorAll('.table-filters .btn-primary');
    applyButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var filters = this.closest('.table-filters');
        var selects = filters.querySelectorAll('.filter-select');
        var table = this.closest('.table-panel').querySelector('.data-table');
        if (!table) return;

        var rows = table.querySelectorAll('tbody tr');
        var anyFiltered = false;
        var panel = table.closest('.table-panel');

        rows.forEach(function (row) {
          row.classList.remove('table-row--filter-hidden');
        });

        selects.forEach(function (select) {
          if (select.selectedIndex === 0) return;
          anyFiltered = true;
          var filterValue = select.value.toLowerCase();
          rows.forEach(function (row) {
            if (row.classList.contains('table-row--filter-hidden')) return;
            if (!row.textContent.toLowerCase().includes(filterValue)) {
              row.classList.add('table-row--filter-hidden');
            }
          });
        });

        var visibleCount = 0;
        rows.forEach(function (r) {
          if (!r.classList.contains('table-row--filter-hidden')) visibleCount++;
        });
        if (panel && panel.querySelector('.pagination')) {
          applyPaginationToPanel(panel, 1);
        }
        showToast(anyFiltered ? 'Filters applied — ' + visibleCount + ' results shown.' : 'All filters cleared.', 'info');
      });
    });

    // ---- Pagination (25 rows per page; see TABLE_PAGE_SIZE) ----
    document.addEventListener('click', function (e) {
      var link = e.target.closest('.pagination a');
      if (!link) return;
      e.preventDefault();

      var pagination = link.closest('.pagination');
      var panel = pagination && pagination.closest('.table-panel');
      if (!panel) return;

      if (link.classList.contains('prev')) {
        applyPaginationToPanel(panel, (panel._paginationPage || 1) - 1);
        return;
      }
      if (link.classList.contains('next')) {
        applyPaginationToPanel(panel, (panel._paginationPage || 1) + 1);
        return;
      }

      var num = parseInt(link.textContent, 10);
      if (!isNaN(num)) {
        applyPaginationToPanel(panel, num);
      }
    });

    // ---- Mobile sidebar toggle ----
    if (window.innerWidth <= 768) {
      var header = document.querySelector('.top-header');
      if (header) {
        var toggle = document.createElement('button');
        toggle.innerHTML = '<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/></svg>';
        toggle.style.cssText = 'background:none;border:none;cursor:pointer;padding:4px;margin-right:12px;';
        toggle.addEventListener('click', function () {
          document.getElementById('sidebar').classList.toggle('open');
        });
        header.querySelector('.header-left').prepend(toggle);

        document.querySelector('.content-area').addEventListener('click', function () {
          document.getElementById('sidebar').classList.remove('open');
        });
      }
    }

    // ---- "View" badge click on Dorms page ----
    document.addEventListener('click', function (e) {
      var badge = e.target.closest('.badge-success');
      if (!badge || badge.textContent.trim() !== 'View') return;
      e.preventDefault();

      var row = badge.closest('tr');
      var name = row ? row.querySelectorAll('td')[1].textContent.trim() : 'Dorm';
      showToast('Opening schematics for "' + name + '"...', 'info');
    });

    // =============================================
    // Add Project Page Interactivity
    // =============================================

    if (isAddProject) {
      // Radio pill toggles
      document.addEventListener('click', function (e) {
        var pill = e.target.closest('.radio-pill');
        if (!pill) return;
        var group = pill.closest('.radio-group');
        if (!group) return;
        group.querySelectorAll('.radio-pill').forEach(function (p) { p.classList.remove('active'); });
        pill.classList.add('active');
      });

      // Remove image thumbnails
      document.addEventListener('click', function (e) {
        if (e.target.classList.contains('img-remove')) {
          e.target.closest('.img-thumb').remove();
        }
      });

      // Remove file items
      document.addEventListener('click', function (e) {
        if (e.target.classList.contains('file-remove')) {
          e.target.closest('.file-item').remove();
        }
      });

      // Helper: add row to a mini-table
      function miniTableAddRow(tableId, cells) {
        var table = document.getElementById(tableId);
        if (!table) return;
        var tbody = table.querySelector('tbody');
        var num = tbody.querySelectorAll('tr').length + 1;
        var tr = document.createElement('tr');
        var html = '<td>' + num + '</td>';
        for (var i = 0; i < cells.length; i++) html += '<td>' + cells[i] + '</td>';
        html += '<td class="actions"><button class="btn btn-edit btn-sm">Edit</button><button class="btn btn-danger btn-sm">Delete</button></td>';
        tr.innerHTML = html;
        tbody.appendChild(tr);
      }

      // Create Role & Company
      var createRoleBtn = document.getElementById('createRoleBtn');
      if (createRoleBtn) {
        createRoleBtn.addEventListener('click', function () {
          var role = document.getElementById('roleSelect').value;
          var company = document.getElementById('roleCompany').value.trim();
          if (!company) { showToast('Enter a company name.', 'error'); return; }
          miniTableAddRow('rolesTable', [role, company]);
          document.getElementById('roleCompany').value = '';
          showToast('Role added.');
        });
      }

      // Accommodation full-form widget (slide-over, 2-step wizard)
      var accOverlay = document.getElementById('accommodationWidgetOverlay');
      function setAccommodationWizardStep(step) {
        var s1 = document.getElementById('accommodationStep1');
        var s2 = document.getElementById('accommodationStep2');
        var f1 = document.getElementById('acwFooterStep1');
        var f2 = document.getElementById('acwFooterStep2');
        var label = document.getElementById('accommodationStepLabel');
        if (!s1 || !s2) return;
        if (step === 1) {
          s1.hidden = false;
          s2.hidden = true;
          s1.classList.add('accommodation-step--active');
          s2.classList.remove('accommodation-step--active');
          if (f1) f1.hidden = false;
          if (f2) f2.hidden = true;
          if (label) label.textContent = 'Step 1 of 2 — Directions & parking';
        } else {
          s1.hidden = true;
          s2.hidden = false;
          s1.classList.remove('accommodation-step--active');
          s2.classList.add('accommodation-step--active');
          if (f1) f1.hidden = true;
          if (f2) f2.hidden = false;
          if (label) label.textContent = 'Step 2 of 2 — Rules, details & modules';
        }
      }
      function openAccommodationWidget() {
        if (!accOverlay) return;
        setAccommodationWizardStep(1);
        accOverlay.classList.add('open');
        accOverlay.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
      }
      function closeAccommodationWidget() {
        if (!accOverlay) return;
        accOverlay.classList.remove('open');
        accOverlay.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        setAccommodationWizardStep(1);
      }

      var openAccBtn = document.getElementById('openAccommodationWidgetBtn');
      if (openAccBtn) {
        openAccBtn.addEventListener('click', function () {
          openAccommodationWidget();
        });
      }
      var accClose = document.getElementById('accommodationWidgetClose');
      if (accClose) accClose.addEventListener('click', closeAccommodationWidget);
      var accNextStep = document.getElementById('acwStepNextBtn');
      if (accNextStep) accNextStep.addEventListener('click', function () { setAccommodationWizardStep(2); });
      var accBackStep1 = document.getElementById('acwBackStep1');
      if (accBackStep1) accBackStep1.addEventListener('click', closeAccommodationWidget);
      var accBackToStep1 = document.getElementById('acwBackToStep1Btn');
      if (accBackToStep1) accBackToStep1.addEventListener('click', function () { setAccommodationWizardStep(1); });
      if (accOverlay) {
        accOverlay.addEventListener('click', function (e) {
          if (e.target === accOverlay) closeAccommodationWidget();
        });
      }
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && accOverlay && accOverlay.classList.contains('open')) {
          closeAccommodationWidget();
        }
      });

      var accAddBtn = document.getElementById('accommodationWidgetAddBtn');
      if (accAddBtn) {
        accAddBtn.addEventListener('click', function () {
          var providerEl = document.getElementById('acw-accomProvider');
          var nameEl = document.getElementById('acw-accomName');
          var provider = providerEl ? providerEl.value : '';
          var name = nameEl ? nameEl.value.trim() : '';
          if (!name || !provider) {
            showToast('Select provider and enter accommodation name.', 'error');
            return;
          }
          var statusPill = document.querySelector('#accommodationWidget [name="acw_accom_status"]:checked');
          var statusVal = statusPill ? statusPill.value : 'Active';
          var badgeClass = statusVal === 'Active' ? 'badge-success' : 'badge-warning';
          var qrSvg = '<svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M3 11h8V3H3v8zm2-6h4v4H5V5zm8-2v8h8V3h-8zm6 6h-4V5h4v4zM3 21h8v-8H3v8zm2-6h4v4H5v-4zm13-2h-2v3h-3v2h3v3h2v-3h3v-2h-3v-3z"/></svg>';
          miniTableAddRow('accomTable', [
            provider,
            name,
            '<span class="badge ' + badgeClass + '">' + statusVal + '</span>',
            '<div style="text-align:center;">' + qrSvg + '</div>',
            ''
          ]);
          closeAccommodationWidget();
          showToast('Accommodation added to project.');
        });
      }

      var projectWizardNextBtn = document.getElementById('projectWizardNextBtn');
      if (projectWizardNextBtn) {
        projectWizardNextBtn.addEventListener('click', function () {
          showToast('Next step — connect to your backend when ready.', 'info');
        });
      }

      // Join accommodation tag
      var rmJoinBtn = document.getElementById('rmJoinBtn');
      if (rmJoinBtn) {
        rmJoinBtn.addEventListener('click', function () {
          var sel = document.getElementById('rmAccomSelect');
          var val = sel.value;
          if (!val || val === 'Select here...') return;
          var tags = document.getElementById('rmAccomTags');
          var existing = tags.querySelectorAll('.tag');
          for (var i = 0; i < existing.length; i++) {
            if (existing[i].textContent.replace('×', '').trim() === val) {
              showToast('Already added.', 'info');
              return;
            }
          }
          var span = document.createElement('span');
          span.className = 'tag';
          span.innerHTML = val + ' <button class="tag-remove">&times;</button>';
          tags.appendChild(span);
        });
      }

      // Remove tags
      document.addEventListener('click', function (e) {
        if (e.target.classList.contains('tag-remove')) {
          e.target.closest('.tag').remove();
        }
      });

      // Create Reservation Manager — opens design popup (single name field)
      var createRmBtn = document.getElementById('createRmBtn');
      if (createRmBtn) {
        createRmBtn.addEventListener('click', function (e) {
          e.preventDefault();
          openAddReservationManagerModal(function (name) {
            var parts = name.split(/\s+/);
            var fn = parts[0] || '';
            var ln = parts.slice(1).join(' ') || '—';
            miniTableAddRow('rmTable', [fn, ln, '', '', 'Prime Reservation Manager', '']);
          });
        });
      }

      // Edit Reservation Manager — design popup on table Edit
      document.addEventListener('click', function (e) {
        var editBtn = e.target.closest('#rmTable .btn-edit');
        if (!editBtn) return;
        e.preventDefault();
        e.stopPropagation();
        var row = editBtn.closest('tr');
        if (!row) return;
        openEditReservationManagerModal(row, function (data) {
          var tds = row.querySelectorAll('td');
          tds[1].textContent = data.firstName;
          tds[2].textContent = data.lastName;
          tds[3].textContent = data.email;
          tds[4].textContent = data.phone;
          tds[5].textContent = data.role;
          if (data.accommodations && data.accommodations.length) {
            tds[6].innerHTML = data.accommodations.map(function (a) { return a; }).join('<br>');
          }
        });
      });

      // Save Draft / Next
      var saveDraftBtn = document.getElementById('saveDraftBtn');
      if (saveDraftBtn) {
        saveDraftBtn.addEventListener('click', function () {
          if (typeof window.__saveAddProjectDraft === 'function') {
            window.__saveAddProjectDraft();
          }
          showToast('Draft saved successfully!');
        });
      }


      // Delete rows inside mini-tables on add-project page
      document.addEventListener('click', function (e) {
        var btn = e.target.closest('.btn-danger');
        if (!btn || btn.textContent.trim() !== 'Delete') return;
        var row = btn.closest('tr');
        if (!row) return;
        var miniTable = btn.closest('.mini-table');
        if (!miniTable) return;

        e.stopPropagation();
        row.classList.add('row-removing');
        setTimeout(function () {
          var tbody = row.closest('tbody');
          row.remove();
          if (tbody) {
            tbody.querySelectorAll('tr').forEach(function (r, i) {
              r.querySelector('td').textContent = i + 1;
            });
          }
          showToast('Item deleted.');
        }, 300);
      });
    }

    // =============================================
    // Create New Accommodations (widget + standalone page)
    // =============================================

    function bindAccommodationFormBehaviors(scope) {
      if (!scope) return;
      scope.querySelectorAll('.amenity-card').forEach(function (card) {
        card.addEventListener('click', function () {
          this.classList.toggle('selected');
        });
      });

      scope.querySelectorAll('.module-link-card').forEach(function (card) {
        card.addEventListener('click', function () {
          this.classList.toggle('is-on');
        });
        card.addEventListener('keydown', function (e) {
          if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            card.click();
          }
        });
      });

      scope.querySelectorAll('.fd-24h').forEach(function (cb) {
        function sync() {
          var row = cb.closest('.front-desk-row');
          if (!row) return;
          var from = row.querySelector('.fd-from');
          var to = row.querySelector('.fd-to');
          var dis = cb.checked;
          if (from) { from.disabled = dis; from.style.opacity = dis ? '0.5' : '1'; }
          if (to) { to.disabled = dis; to.style.opacity = dis ? '0.5' : '1'; }
        }
        cb.addEventListener('change', sync);
        sync();
      });

      scope.querySelectorAll('.meal-include').forEach(function (cb) {
        function syncMeal() {
          var block = cb.closest('.meal-block');
          if (!block) return;
          var times = block.querySelector('.meal-times');
          var radios = block.querySelector('.radio-inline');
          var on = cb.checked;
          if (times) {
            times.querySelectorAll('input').forEach(function (inp) {
              inp.disabled = !on;
            });
            times.style.opacity = on ? '1' : '0.45';
          }
          if (radios) {
            radios.querySelectorAll('input').forEach(function (inp) { inp.disabled = !on; });
            radios.style.opacity = on ? '1' : '0.45';
          }
        }
        cb.addEventListener('change', syncMeal);
        syncMeal();
      });

      var bag24 = scope.querySelector('[id$="-bag24"]');
      if (bag24) {
        bag24.addEventListener('change', function () {
          var block = bag24.closest('.meal-block');
          if (!block) return;
          var times = block.querySelector('.meal-times');
          var dis = bag24.checked;
          if (times) {
            times.querySelectorAll('input').forEach(function (inp) {
              inp.disabled = dis;
            });
            times.style.opacity = dis ? '0.45' : '1';
          }
        });
      }

      scope.querySelectorAll('.link-action').forEach(function (link) {
        if (link.textContent.indexOf('Add New Amenity') === -1) return;
        link.addEventListener('click', function (e) {
          e.preventDefault();
          openAddAmenityModal();
        });
      });

      scope.querySelectorAll('.orientation-preview .img-remove').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var prev = btn.closest('.orientation-preview');
          if (prev) prev.style.display = 'none';
          showToast('Preview removed.', 'info');
        });
      });
    }

    var accomWidgetEl = document.getElementById('accommodationWidget');
    if (accomWidgetEl) {
      bindAccommodationFormBehaviors(accomWidgetEl);
      accomWidgetEl.querySelectorAll('.acw-save-draft-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          showToast('Draft saved.');
        });
      });
    }

    if (window.location.pathname.indexOf('create-accommodation') !== -1) {
      var caScope = document.querySelector('.content-area');
      if (caScope) bindAccommodationFormBehaviors(caScope);
      var pageSave = document.getElementById('pageAccSaveDraftBtn');
      if (pageSave) {
        pageSave.addEventListener('click', function () {
          showToast('Draft saved.');
        });
      }
      var pageSubmit = document.getElementById('pageAccSubmitBtn');
      if (pageSubmit) {
        pageSubmit.addEventListener('click', function () {
          showToast('Accommodation submitted — connect this flow to your backend when ready.', 'info');
        });
      }
    }

    function isUnsavedFlowPage() {
      var p = window.location.pathname;
      return p.indexOf('add-project') !== -1 || p.indexOf('create-accommodation') !== -1 || p.indexOf('add-user-manager') !== -1 || p.indexOf('add-role') !== -1;
    }

    document.addEventListener('click', function (e) {
      if (!isUnsavedFlowPage()) return;
      var a = e.target.closest('a');
      if (!a) return;
      var href = a.getAttribute('href');
      if (href === null) return;

      if (a.closest('.sidebar-nav')) {
        e.preventDefault();
        openLeavingPageModal(a.href);
        return;
      }

      if (a.classList.contains('back-link') && a.closest('.page-back-header')) {
        e.preventDefault();
        openLeavingPageModal(a.href);
        return;
      }

      if (a.classList.contains('page-back-add-project')) {
        e.preventDefault();
        openLeavingPageModal(a.href);
        return;
      }
    });

    if (window.location.pathname.indexOf('add-user-manager') !== -1) {
      var aumScope = document.querySelector('.content-area');
      if (aumScope) {
        aumScope.addEventListener('click', function (e) {
          if (e.target.classList.contains('tag-remove')) {
            var tag = e.target.closest('.tag');
            if (tag && aumScope.contains(tag)) tag.remove();
          }
        });

        var aumRole = document.getElementById('aumRole');
        var aumSchedSection = document.getElementById('aumSchedulingViewsSection');
        var aumResView = document.getElementById('aumReservationView');
        var aumResHint = document.getElementById('aumReservationViewScheduleOnly');
        var AUM_SCHEDULING_ROLES = ['Manager'];
        function aumSchedulingRoleSelected() {
          if (!aumRole) return false;
          var label = aumRole.options[aumRole.selectedIndex];
          var t = label ? label.textContent.replace(/\s+/g, ' ').trim() : '';
          return AUM_SCHEDULING_ROLES.indexOf(t) !== -1;
        }
        function syncAumSchedulingViewsSection() {
          if (!aumSchedSection) return;
          if (aumSchedulingRoleSelected()) {
            aumSchedSection.hidden = false;
          } else {
            aumSchedSection.hidden = true;
          }
        }
        function syncAumReservationHint() {
          if (!aumResHint || !aumResView) return;
          aumResHint.hidden = aumResView.checked;
        }
        if (aumRole) {
          aumRole.addEventListener('change', syncAumSchedulingViewsSection);
          syncAumSchedulingViewsSection();
        }
        if (aumResView) {
          aumResView.addEventListener('change', syncAumReservationHint);
          syncAumReservationHint();
        }

        var enRooms = document.getElementById('aumEnableAssignRooms');
        var blkRooms = document.getElementById('aumAssignRoomsBlock');
        if (enRooms && blkRooms) {
          function syncAumRooms() {
            blkRooms.style.display = enRooms.checked ? '' : 'none';
          }
          enRooms.addEventListener('change', syncAumRooms);
          syncAumRooms();
        }

        var enDorms = document.getElementById('aumEnableAssignDorms');
        var blkDorms = document.getElementById('aumAssignDormsBlock');
        if (enDorms && blkDorms) {
          function syncAumDorms() {
            blkDorms.style.display = enDorms.checked ? '' : 'none';
          }
          enDorms.addEventListener('change', syncAumDorms);
          syncAumDorms();
        }

        var addAccomBtn = document.getElementById('aumAddProjectTagBtn');
        var selAccom = document.getElementById('aumAssignProjectSelect');
        var listAccom = document.getElementById('aumProjectTags');
        if (addAccomBtn && selAccom && listAccom) {
          addAccomBtn.addEventListener('click', function () {
            var opt = selAccom.options[selAccom.selectedIndex];
            if (!opt || !opt.value) {
              showToast('Select a project.', 'info');
              return;
            }
            var text = opt.textContent.trim();
            var spans = listAccom.querySelectorAll('.tag-text');
            for (var a = 0; a < spans.length; a++) {
              if (spans[a].textContent.trim() === text) return;
            }
            var span = document.createElement('span');
            span.className = 'tag';
            var t = document.createElement('span');
            t.className = 'tag-text';
            t.textContent = text;
            var rm = document.createElement('button');
            rm.type = 'button';
            rm.className = 'tag-remove';
            rm.setAttribute('aria-label', 'Remove');
            rm.innerHTML = '\u00d7';
            span.appendChild(t);
            span.appendChild(rm);
            listAccom.appendChild(span);
          });
        }

        var aumRp = document.getElementById('aumResetPwBtn');
        if (aumRp) {
          aumRp.addEventListener('click', function () {
            showToast('Password reset flow (connect to backend).', 'info');
          });
        }

        var aumAllRooms = document.getElementById('aumAssignAllRooms');
        if (aumAllRooms) {
          aumAllRooms.addEventListener('change', function () {
            document.querySelectorAll('#aumRoomPicker .aum-room-item input[type="checkbox"]').forEach(function (cb) {
              cb.checked = aumAllRooms.checked;
            });
          });
        }

        var aumPickAdd = document.getElementById('aumAddPickedRooms');
        if (aumPickAdd) {
          aumPickAdd.addEventListener('click', function () {
            showToast('Room selection applied (demo).', 'info');
          });
        }

        var aumSub = document.getElementById('aumSubmitBtn');
        if (aumSub) {
          aumSub.addEventListener('click', function () {
            showToast('User / Manager saved (connect to backend).', 'info');
          });
        }

        aumScope.querySelectorAll('.radio-group input[type="radio"]').forEach(function (inp) {
          inp.addEventListener('change', function () {
            var g = inp.closest('.radio-group');
            if (!g) return;
            g.querySelectorAll('.radio-pill').forEach(function (p) {
              p.classList.remove('active');
            });
            var pill = inp.closest('.radio-pill');
            if (pill) pill.classList.add('active');
          });
        });
      }
    }

    if (window.location.pathname.indexOf('add-channel') !== -1) {
      var acLogoInput = document.getElementById('acLogoInput');
      var acLogoPreview = document.getElementById('acLogoPreview');
      var acLogoPreviewImg = document.getElementById('acLogoPreviewImg');
      var acLogoFileLabel = document.getElementById('acLogoFileLabel');
      var acLogoRemove = document.getElementById('acLogoRemove');
      var acLogoObjectUrl = null;

      function acClearLogoPreview() {
        if (acLogoObjectUrl) {
          URL.revokeObjectURL(acLogoObjectUrl);
          acLogoObjectUrl = null;
        }
        if (acLogoPreviewImg) {
          acLogoPreviewImg.src = '';
          acLogoPreviewImg.alt = '';
        }
        if (acLogoPreview) acLogoPreview.classList.remove('is-visible');
        if (acLogoFileLabel) acLogoFileLabel.textContent = 'Upload here';
        if (acLogoInput) acLogoInput.value = '';
      }

      if (acLogoInput && acLogoPreview && acLogoPreviewImg) {
        acLogoInput.addEventListener('change', function () {
          var f = acLogoInput.files && acLogoInput.files[0];
          if (!f) {
            acClearLogoPreview();
            return;
          }
          if (acLogoObjectUrl) URL.revokeObjectURL(acLogoObjectUrl);
          acLogoObjectUrl = URL.createObjectURL(f);
          acLogoPreviewImg.src = acLogoObjectUrl;
          acLogoPreviewImg.alt = f.name || 'Logo preview';
          acLogoPreview.classList.add('is-visible');
          if (acLogoFileLabel) acLogoFileLabel.textContent = f.name;
        });
      }
      if (acLogoRemove) {
        acLogoRemove.addEventListener('click', function (e) {
          e.preventDefault();
          acClearLogoPreview();
        });
      }

      var acSub = document.getElementById('acSubmitBtn');
      if (acSub) {
        acSub.addEventListener('click', function () {
          var nameInp = document.getElementById('acChannelName');
          if (!nameInp || !nameInp.value.trim()) {
            showToast('Enter a channel name.', 'error');
            if (nameInp) nameInp.focus();
            return;
          }
          showToast('Channel saved (connect to backend).', 'info');
          window.location.href = 'channels.php';
        });
      }
    }

    if (window.location.pathname.indexOf('add-ip.php') !== -1) {
      var aiIpTags = document.getElementById('aiIpTags');
      var aiIpInput = document.getElementById('aiIpInput');

      function aiIsValidIPv4(s) {
        var parts = s.split('.');
        if (parts.length !== 4) return false;
        for (var i = 0; i < 4; i++) {
          var n = parseInt(parts[i], 10);
          if (parts[i] !== String(n) || n < 0 || n > 255) return false;
        }
        return true;
      }

      function aiAppendTag(ip) {
        if (!aiIpTags) return;
        var span = document.createElement('span');
        span.className = 'add-ip-tag';
        var text = document.createElement('span');
        text.className = 'add-ip-tag-text';
        text.textContent = ip;
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'add-ip-tag-remove';
        btn.setAttribute('aria-label', 'Remove IP');
        btn.innerHTML = '&times;';
        span.appendChild(text);
        span.appendChild(btn);
        aiIpTags.appendChild(span);
      }

      function aiTryAddFromInput() {
        if (!aiIpInput) return;
        var raw = aiIpInput.value.trim();
        if (!raw) return;
        if (!aiIsValidIPv4(raw)) {
          showToast('Enter a valid IPv4 address.', 'error');
          return;
        }
        var existing = [];
        if (aiIpTags) {
          aiIpTags.querySelectorAll('.add-ip-tag-text').forEach(function (el) {
            existing.push(el.textContent.trim());
          });
        }
        if (existing.indexOf(raw) !== -1) {
          showToast('That IP is already in the list.', 'error');
          return;
        }
        aiAppendTag(raw);
        aiIpInput.value = '';
      }

      if (aiIpInput) {
        aiIpInput.addEventListener('keydown', function (e) {
          if (e.key === 'Enter') {
            e.preventDefault();
            aiTryAddFromInput();
          }
        });
      }

      if (aiIpTags) {
        aiIpTags.addEventListener('click', function (e) {
          var rm = e.target.closest('.add-ip-tag-remove');
          if (!rm) return;
          e.preventDefault();
          var tag = rm.closest('.add-ip-tag');
          if (tag) tag.remove();
        });
      }

      var aiSub = document.getElementById('aiSubmitBtn');
      if (aiSub) {
        aiSub.addEventListener('click', function () {
          var camp = document.getElementById('aiCamp');
          var timing = document.getElementById('aiTiming');
          if (!camp || !camp.value.trim()) {
            showToast('Select a camp.', 'error');
            if (camp) camp.focus();
            return;
          }
          if (!timing || !timing.value.trim()) {
            showToast('Enter timing.', 'error');
            if (timing) timing.focus();
            return;
          }
          if (!aiIpTags || !aiIpTags.querySelector('.add-ip-tag')) {
            showToast('Add at least one IP address.', 'error');
            if (aiIpInput) aiIpInput.focus();
            return;
          }
          showToast('Allowed IPs saved (connect to backend).', 'info');
          window.location.href = 'allowed-ips.php';
        });
      }
    }

    if (window.location.pathname.indexOf('add-role') !== -1) {
      var selAllPerms = document.getElementById('addRoleSelectAllPerms');
      if (selAllPerms) {
        selAllPerms.addEventListener('change', function () {
          document.querySelectorAll('.add-role-perm-cb').forEach(function (cb) {
            cb.checked = selAllPerms.checked;
          });
        });
      }
      var addRoleSub = document.getElementById('addRoleSubmitBtn');
      if (addRoleSub) {
        addRoleSub.addEventListener('click', function () {
          var titleInp = document.getElementById('addRoleTitle');
          if (!titleInp || !titleInp.value.trim()) {
            showToast('Enter a role title.', 'error');
            if (titleInp) titleInp.focus();
            return;
          }
          showToast('Role saved (connect to backend).', 'info');
        });
      }
    }

    if (window.location.pathname.indexOf('training-videos') !== -1) {
      var tvScope = document.querySelector('.content-area');
      if (tvScope) {
        tvScope.addEventListener('click', function (e) {
          if (e.target.closest('.btn-tv-play')) {
            e.preventDefault();
            showToast('Play video (connect to player).', 'info');
            return;
          }
          if (e.target.closest('.btn-tv-upload-version')) {
            e.preventDefault();
            showToast('Upload new version (connect to upload).', 'info');
          }
        });
      }
    }

    initTablePaginationForPage();

  }); // end DOMContentLoaded

  window.showToast = showToast;
})();
