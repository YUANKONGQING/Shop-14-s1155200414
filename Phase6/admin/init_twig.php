<?php
require_once '/home/yk/vendor/autoload.php';

$loader = new \Twig\Loader\FilesystemLoader('/var/www/html/admin/templates');
$twig = new \Twig\Environment($loader, [
    'cache' => '/var/www/html/admin/cache',
    'debug' => true, // Enable debug mode in development
]);

// Add this line if you want to use Twig's dump function
$twig->addExtension(new \Twig\Extension\DebugExtension());

return $twig;
?>
