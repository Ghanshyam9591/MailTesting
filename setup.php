<?php
/**
 * Setup Script for PHPMailer
 * 
 * This script downloads and sets up PHPMailer manually
 */

echo "PHPMailer Setup Script\n";
echo "======================\n\n";

$vendorDir = __DIR__ . '/vendor';
$phpmailerDir = $vendorDir . '/phpmailer/phpmailer';
$phpmailerSrcDir = $phpmailerDir . '/src';

// Create directories
if (!is_dir($vendorDir)) {
    mkdir($vendorDir, 0755, true);
    echo "✓ Created vendor directory\n";
}

if (!is_dir($phpmailerDir)) {
    mkdir($phpmailerDir, 0755, true);
    echo "✓ Created phpmailer directory\n";
}

if (!is_dir($phpmailerSrcDir)) {
    mkdir($phpmailerSrcDir, 0755, true);
    echo "✓ Created src directory\n";
}

// PHPMailer GitHub repository files (raw content URLs)
$files = [
    'Exception.php' => 'https://raw.githubusercontent.com/PHPMailer/PHPMailer/master/src/Exception.php',
    'PHPMailer.php' => 'https://raw.githubusercontent.com/PHPMailer/PHPMailer/master/src/PHPMailer.php',
    'SMTP.php' => 'https://raw.githubusercontent.com/PHPMailer/PHPMailer/master/src/SMTP.php',
    'OAuth.php' => 'https://raw.githubusercontent.com/PHPMailer/PHPMailer/master/src/OAuth.php',
    'POP3.php' => 'https://raw.githubusercontent.com/PHPMailer/PHPMailer/master/src/POP3.php',
];

echo "\nDownloading PHPMailer files...\n";

foreach ($files as $filename => $url) {
    $filepath = $phpmailerSrcDir . '/' . $filename;
    
    if (file_exists($filepath)) {
        echo "⊘ {$filename} already exists, skipping...\n";
        continue;
    }
    
    echo "Downloading {$filename}... ";
    
    $content = @file_get_contents($url);
    
    if ($content === false) {
        echo "FAILED\n";
        echo "  Error: Could not download {$filename}\n";
        echo "  Please download manually from: https://github.com/PHPMailer/PHPMailer\n";
        continue;
    }
    
    file_put_contents($filepath, $content);
    echo "✓ Done\n";
}

// Create autoload.php
$autoloadPath = $vendorDir . '/autoload.php';
if (!file_exists($autoloadPath)) {
    $autoloadContent = <<<'PHP'
<?php
/**
 * Simple autoloader for PHPMailer
 */
spl_autoload_register(function ($class) {
    $prefix = 'PHPMailer\\PHPMailer\\';
    $base_dir = __DIR__ . '/phpmailer/phpmailer/src/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});
PHP;
    
    file_put_contents($autoloadPath, $autoloadContent);
    echo "\n✓ Created autoload.php\n";
}

echo "\n================================\n";
echo "Setup completed!\n";
echo "You can now use send_mail.php\n";
echo "================================\n";

