<?php
spl_autoload_register(function ($class) {
    // Memetakan namespace 'App\' ke folder 'app/'
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/app/'; 

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    
    // Mengubah \ menjadi / agar cocok dengan path Linux
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});