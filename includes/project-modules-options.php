<?php
/**
 * Module dropdown options for the Project Modules list (each row uses the same set).
 */
require_once __DIR__ . '/data.php';
$project_modules_options = array_column(fusion_project_module_option_labels(), 'label');
