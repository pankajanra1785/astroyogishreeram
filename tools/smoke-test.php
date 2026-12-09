<?php
/**
 * Quick smoke test for key pages (isolated processes via include reset)
 */
$root = str_replace('\\', '/', dirname(__DIR__));
$pages = [
    'index.php',
    'about.php',
    'contact.php',
    'services/index.php',
    'kundli/janam-kundli.php',
    'pooja/ganesh-pooja.php',
    'horoscope/daily.php',
    'horoscope/zodiac/aries.php',
    'blogs/index.php',
    'blogs/understanding-janam-kundli.php',
    'gallery.php',
    'testimonials.php',
    'faq.php',
    'search.php',
    'sitemap.php',
    'privacy/index.php',
    'terms/index.php',
    'thank-you.php',
    '404.php',
    'videos.php',
];

$php = 'C:\\MAMP\\bin\\php\\php8.3.1\\php.exe';
$failed = 0;
foreach ($pages as $rel) {
    $page = $root . '/' . $rel;
    $code = <<<'PHP'
<?php
$_SERVER['SCRIPT_FILENAME'] = $argv[1];
$_SERVER['SCRIPT_NAME'] = $argv[2];
$_SERVER['REQUEST_URI'] = $argv[2];
ob_start();
include $argv[1];
$html = ob_get_clean();
echo strlen($html);
PHP;
    $scriptName = '/yogi/' . $rel;
    $cmd = escapeshellarg($php) . ' -r ' . escapeshellarg($code) . ' ' . escapeshellarg($page) . ' ' . escapeshellarg($scriptName) . ' 2>&1';
    // Use a temp runner instead for Windows reliability
    $runner = sys_get_temp_dir() . '/aysr_smoke_' . md5($rel) . '.php';
    file_put_contents($runner, "<?php\n\$_SERVER['SCRIPT_FILENAME']=" . var_export($page, true) . ";\n\$_SERVER['SCRIPT_NAME']=" . var_export($scriptName, true) . ";\n\$_SERVER['REQUEST_URI']=" . var_export($scriptName, true) . ";\nob_start();\ninclude " . var_export($page, true) . ";\n\$h=ob_get_clean();\nif(strlen(\$h)<400){fwrite(STDERR,'SHORT');\nexit(1);} echo 'OK '.strlen(\$h);\n");
    $out = [];
    $codeExit = 0;
    exec(escapeshellarg($php) . ' ' . escapeshellarg($runner) . ' 2>&1', $out, $codeExit);
    @unlink($runner);
    $line = implode(' ', $out);
    echo ($codeExit === 0 ? 'OK  ' : 'BAD ') . $rel . ' — ' . $line . "\n";
    if ($codeExit !== 0) $failed++;
}
echo $failed ? "\nFailed: $failed\n" : "\nAll pages rendered OK\n";
exit($failed ? 1 : 0);
