<?php
$files = [
    'store/order.php',
    'store/browse.php',
    'inventory/edit_drug.php',
    'index.php',
    'includes/sidebar.php',
    'includes/header.php',
    'includes/footer.php',
    'includes/auth.php',
    'auth/register.php',
    'auth/profile.php',
    'auth/logout.php',
    'auth/login.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        
        // PHP headers
        $content = preg_replace('/header\(\s*[\'"]Location:\s*\/pharmacy-system\/(.*?)[\'"]\s*\);/', 'header("Location: " . BASE_URL . "/$1");', $content);
        
        // HTML links/src/href/action
        $content = str_replace('="/pharmacy-system/', '="<?= BASE_URL ?>/', $content);
        $content = str_replace("='/pharmacy-system/", "='<?= BASE_URL ?>/", $content);
        
        // fetch call in JS
        $content = str_replace('fetch(\'/pharmacy-system/', 'fetch(\'<?= BASE_URL ?>/', $content);
        
        // window.location in JS
        $content = str_replace('location.href=\'/pharmacy-system/', 'location.href=\'<?= BASE_URL ?>/', $content);
        
        // Inline conditional in PHP
        $content = str_replace(' : "/pharmacy-system/"', ' : BASE_URL . "/"', $content);
        $content = str_replace(" : '/pharmacy-system/'", " : BASE_URL . '/'", $content);

        file_put_contents($file, $content);
    }
}
echo "Paths replaced.\n";
