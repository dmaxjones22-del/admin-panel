(function () {
  'use strict';

  function normHex(v) {
    var s = (v || '').trim();
    if (!s) return '';
    if (s[0] !== '#') s = '#' + s;
    if (/^#[0-9A-Fa-f]{6}$/.test(s)) return s.toUpperCase();
    return null;
  }

  document.addEventListener('DOMContentLoaded', function () {
    var color = document.getElementById('artColor');
    var hexIn = document.getElementById('artColorHex');
    var nameIn = document.getElementById('artName');
    var roomsIn = document.getElementById('artRooms');
    var submit = document.getElementById('artSubmitBtn');
    var toast = typeof window.showToast === 'function' ? window.showToast : function (m, t) { window.alert(m); };

    if (color && hexIn) {
      color.addEventListener('input', function () {
        hexIn.value = color.value.toUpperCase();
      });
      hexIn.addEventListener('change', function () {
        var h = normHex(hexIn.value);
        if (h) {
          hexIn.value = h;
          color.value = h.toLowerCase();
        }
      });
      hexIn.addEventListener('blur', function () {
        var h = normHex(hexIn.value);
        if (h) {
          hexIn.value = h;
          color.value = h.toLowerCase();
        }
      });
    }

    if (submit) {
      submit.addEventListener('click', function () {
        if (!nameIn || !nameIn.value.trim()) {
          toast('Enter a room type name.', 'error');
          if (nameIn) nameIn.focus();
          return;
        }
        if (!roomsIn || !roomsIn.value.trim() || parseInt(roomsIn.value, 10) < 1) {
          toast('Enter the number of rooms per dorm (at least 1).', 'error');
          if (roomsIn) roomsIn.focus();
          return;
        }
        var h = hexIn ? normHex(hexIn.value) : null;
        if (hexIn && !h) {
          toast('Enter a valid hex color (e.g. #9E1717).', 'error');
          hexIn.focus();
          return;
        }
        toast('Room type saved (connect to backend).', 'info');
        window.location.href = 'room-types.php';
      });
    }
  });
})();
