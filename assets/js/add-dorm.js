/**
 * Add Dorm / Wellsite — tabs, schematic palette, drag-drop with drop-zone feedback.
 */
(function () {
  'use strict';

  var roomSeq = 1;

  function getMainToast() {
    if (typeof window.showToast === 'function') {
      return window.showToast;
    }
    return function (msg) {
      window.alert(msg);
    };
  }

  function setDragActive(canvas, on) {
    if (!canvas) return;
    if (on) canvas.classList.add('is-drag-active');
    else canvas.classList.remove('is-drag-active');
  }

  function createTile(kind) {
    var el = document.createElement('div');
    el.className = 'schematic-tile';
    el.dataset.kind = kind;

    if (kind === 'room') {
      el.classList.add('schematic-tile--room');
      var n = roomSeq++;
      el.innerHTML =
        '<span class="schematic-tile__free">Free</span>' +
        '<span class="schematic-tile__num">' + n + '</span>' +
        '<span class="schematic-tile__label">Room</span>';
    } else if (kind === 'laundry') {
      el.classList.add('schematic-tile--laundry');
      el.innerHTML = '<span class="schematic-tile__label">Laundry</span>';
    } else if (kind === 'storage') {
      el.classList.add('schematic-tile--storage');
      el.innerHTML = '<span class="schematic-tile__label">Storage</span>';
    } else if (kind === 'exit-red') {
      el.classList.add('schematic-tile--exit-red');
      el.innerHTML = '<span class="schematic-tile__label">Exit</span>';
    } else if (kind === 'exit-green') {
      el.classList.add('schematic-tile--exit-green');
      el.innerHTML = '<span class="schematic-tile__label">Exit</span>';
    } else if (kind === 'elevator') {
      el.classList.add('schematic-tile--elevator');
      el.innerHTML = '<span class="schematic-tile__label">Elevator</span>';
    }

    return el;
  }

  function pickRow(clientY, rowTop, rowBottom) {
    if (!rowTop || !rowBottom) return rowTop;
    var a = rowTop.getBoundingClientRect();
    var b = rowBottom.getBoundingClientRect();
    var mid = (a.bottom + b.top) / 2;
    return clientY < mid ? rowTop : rowBottom;
  }

  function seedDemoLayout(rowTop, rowBottom) {
    if (!rowTop || !rowBottom) return;
    rowTop.appendChild(createTile('room'));
    rowTop.appendChild(createTile('laundry'));
    var t = createTile('room');
    rowTop.appendChild(t);
  }

  function schematicZoomSupported() {
    return !!(window.CSS && window.CSS.supports && window.CSS.supports('zoom', '2'));
  }

  /**
   * Full screen + zoom for the schematic canvas (CSS zoom when supported, else transform).
   */
  function initSchematicViewport(canvas) {
    var wrap = document.getElementById('schematicCanvasWrap');
    var zoomInner = document.getElementById('schematicZoomInner');
    var zoomScroll = document.getElementById('schematicZoomScroll');
    var zoomPct = document.getElementById('adSchematicZoomPct');
    var btnIn = document.getElementById('adSchematicZoomIn');
    var btnOut = document.getElementById('adSchematicZoomOut');
    var btnReset = document.getElementById('adSchematicZoomReset');
    var btnFs = document.getElementById('adSchematicFullscreen');
    if (!wrap || !zoomInner || !canvas) return;

    var Z_MIN = 0.25;
    var Z_MAX = 3;
    var Z_STEP = 0.1;
    var z = 1;
    var useZoomCss = schematicZoomSupported();

    function applyZoomMarginsForTransform() {
      if (useZoomCss) {
        zoomInner.style.marginBottom = '';
        zoomInner.style.marginRight = '';
        return;
      }
      var w = canvas.offsetWidth;
      var h = canvas.offsetHeight;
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
    }

    function isDocFullscreen() {
      return !!(document.fullscreenElement || document.webkitFullscreenElement || document.msFullscreenElement);
    }

    function syncFullscreenUi() {
      var fsEl = document.fullscreenElement || document.webkitFullscreenElement || document.msFullscreenElement;
      var on = fsEl === wrap;
      wrap.classList.toggle('is-schematic-fullscreen', on);
      if (btnFs) {
        btnFs.classList.toggle('is-fullscreen', on);
        btnFs.setAttribute('aria-pressed', on ? 'true' : 'false');
        var t = btnFs.querySelector('.schematic-fs-btn__text');
        if (t) t.textContent = on ? 'Exit full screen' : 'Full screen';
      }
    }

    function requestFs() {
      var req = wrap.requestFullscreen || wrap.webkitRequestFullscreen || wrap.msRequestFullscreen;
      if (req) {
        req.call(wrap).catch(function () {});
      }
    }

    function exitFs() {
      var ex = document.exitFullscreen || document.webkitExitFullscreen || document.msExitFullscreen;
      if (ex) ex.call(document).catch(function () {});
    }

    function toggleFs() {
      if (isDocFullscreen()) exitFs();
      else requestFs();
    }

    if (btnIn) btnIn.addEventListener('click', function () { setZoom(z + Z_STEP); });
    if (btnOut) btnOut.addEventListener('click', function () { setZoom(z - Z_STEP); });
    if (btnReset) btnReset.addEventListener('click', function () { setZoom(1); });
    if (btnFs) btnFs.addEventListener('click', function () { toggleFs(); });

    document.addEventListener('fullscreenchange', syncFullscreenUi);
    document.addEventListener('webkitfullscreenchange', syncFullscreenUi);
    document.addEventListener('MSFullscreenChange', syncFullscreenUi);
    syncFullscreenUi();

    if (zoomScroll) {
      zoomScroll.addEventListener(
        'wheel',
        function (e) {
          if (!e.ctrlKey && !e.metaKey) return;
          e.preventDefault();
          setZoom(z + (e.deltaY > 0 ? -Z_STEP : Z_STEP));
        },
        { passive: false }
      );
    }

    window.addEventListener('resize', function () {
      if (!useZoomCss) applyZoomMarginsForTransform();
    });

    setZoom(1);
  }

  document.addEventListener('DOMContentLoaded', function () {
    var tabs = document.querySelectorAll('.add-dorm-tab');
    var panelSelect = document.getElementById('panel-select-dorm');
    var panelCreate = document.getElementById('panel-create-dorm');
    var canvas = document.getElementById('schematicCanvas');
    var dropSurface = document.getElementById('schematicDropSurface');
    var rowTop = document.getElementById('schematicRowTop');
    var rowBottom = document.getElementById('schematicRowBottom');
    var palette = document.getElementById('schematicPalette');
    var toast = getMainToast();

    if (tabs.length && panelSelect && panelCreate) {
      tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          var panel = tab.getAttribute('data-panel');
          tabs.forEach(function (t) {
            var act = t === tab;
            t.classList.toggle('is-active', act);
            t.setAttribute('aria-selected', act ? 'true' : 'false');
          });
          var showSelect = panel === 'select';
          panelSelect.classList.toggle('is-hidden', !showSelect);
          panelCreate.classList.toggle('is-hidden', showSelect);
          panelSelect.setAttribute('aria-hidden', showSelect ? 'false' : 'true');
          panelCreate.setAttribute('aria-hidden', showSelect ? 'true' : 'false');
          window.dispatchEvent(new Event('resize'));
        });
      });
      panelSelect.setAttribute('aria-hidden', 'false');
    }

    if (rowTop && rowBottom && document.getElementById('adDormName')) {
      seedDemoLayout(rowTop, rowBottom);
    }

    initSchematicViewport(canvas);

    var dragKind = '';

    if (palette) {
      palette.addEventListener('dragstart', function (e) {
        var item = e.target.closest('.schematic-palette-item');
        if (!item || !canvas) return;
        dragKind = item.getAttribute('data-kind') || '';
        if (!dragKind) return;
        e.dataTransfer.setData('text/plain', dragKind);
        e.dataTransfer.effectAllowed = 'copy';
        setDragActive(canvas, true);
      });

      palette.addEventListener('dragend', function () {
        dragKind = '';
        setDragActive(canvas, false);
      });
    }

    document.addEventListener('dragend', function () {
      dragKind = '';
      setDragActive(canvas, false);
    });

    if (dropSurface && canvas && rowTop && rowBottom) {
      function allowDrop(e) {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'copy';
        setDragActive(canvas, true);
      }
      canvas.addEventListener('dragover', allowDrop);
      dropSurface.addEventListener('dragover', allowDrop);
      rowTop.addEventListener('dragover', allowDrop);
      rowBottom.addEventListener('dragover', allowDrop);

      dropSurface.addEventListener('drop', function (e) {
        e.preventDefault();
        var kind = e.dataTransfer.getData('text/plain') || dragKind;
        setDragActive(canvas, false);
        dragKind = '';
        if (!kind) return;
        var row = pickRow(e.clientY, rowTop, rowBottom);
        row.appendChild(createTile(kind));
      });
    }

    var selectAdd = document.getElementById('adSelectAddBtn');
    if (selectAdd) {
      selectAdd.addEventListener('click', function () {
        toast('Selection applied (connect to backend).', 'info');
      });
    }

    var selSch = document.getElementById('adSelectCreateSchematics');
    if (selSch) {
      selSch.addEventListener('click', function () {
        toast('Open schematics builder (demo).', 'info');
      });
    }

    var createDorm = document.getElementById('adCreateDormBtn');
    if (createDorm) {
      createDorm.addEventListener('click', function () {
        var name = document.getElementById('adDormName');
        if (!name || !name.value.trim()) {
          toast('Enter a dorm name.', 'error');
          return;
        }
        toast('Dorm created (connect to backend).', 'info');
      });
    }

    var assignSch = document.getElementById('adAssignCreateSchematics');
    if (assignSch) {
      assignSch.addEventListener('click', function () {
        toast('Schematics workflow started (demo).', 'info');
      });
    }

    var saveDraft = document.getElementById('adSaveDraftBtn');
    if (saveDraft) {
      saveDraft.addEventListener('click', function () {
        toast('Draft saved (demo).', 'info');
      });
    }

    var addSchem = document.getElementById('adAddSchematicsBtn');
    if (addSchem) {
      addSchem.addEventListener('click', function () {
        toast('Schematics added to dorm (connect to backend).', 'info');
      });
    }
  });
})();
