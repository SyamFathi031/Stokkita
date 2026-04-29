<?php
$file = __DIR__ . '/../resources/views/dashboard.blade.php';
$content = file_get_contents($file);

// Remove the HTML blocks
$patternHtml = '/\{\{-- ============================================================ --\}\}\s*\{\{-- HALAMAN: PENGGUNA --\}\}.*?\{\{-- MODAL EDIT ROLE --\}\}.*?<\/form>\s*<\/div>\s*<\/div>/s';
$content = preg_replace($patternHtml, '', $content);

// Remove the JS blocks
$patternJs = '/function filterPengguna\(\).*?document\.getElementById\(\'modalEditRole\'\)\.classList\.remove\(\'hidden\'\);\s*\}/s';
$content = preg_replace($patternJs, '', $content);

// Restore the messed up </main> comments if any
$content = str_replace('</main> --}}', '</main> --}}', $content); // just in case

file_put_contents($file, $content);
echo "Cleanup completed. Current file size: " . filesize($file) . " bytes\n";
