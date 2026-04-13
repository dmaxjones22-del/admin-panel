</div><!-- .main-wrapper -->
</div><!-- .app-layout -->
<?php
// Relative path works when the folder name contains spaces (absolute /projects/admin panel/... often fails in browsers)
$__asset_prefix = basename(dirname($_SERVER['SCRIPT_NAME'])) === 'pages' ? '../' : '';
?>
<script src="<?= $__asset_prefix ?>assets/js/main.js" defer></script>
<script src="<?= $__asset_prefix ?>assets/js/table-panel-enhancements.js" defer></script>
<?php
if (!empty($footer_extra_js) && is_string($footer_extra_js)) {
  $ext = preg_replace('/[^a-zA-Z0-9._-]/', '', $footer_extra_js);
  if ($ext !== '') {
    echo '<script defer src="' . htmlspecialchars($__asset_prefix . 'assets/js/' . $ext, ENT_QUOTES, 'UTF-8') . '"></script>' . "\n";
  }
}
?>
</body>
</html>
