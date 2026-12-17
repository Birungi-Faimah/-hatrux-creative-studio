<?php
$files = [
    'app/views/pages/home.php',
    'app/views/pages/about.php',
    'app/views/pages/book.php',
    'app/views/pages/contact.php',
    'app/views/pages/gallery.php',
    'app/views/pages/packages.php',
    'app/views/pages/services.php',
];
foreach ($files as $f) {
    $c = file_get_contents($f);
    $c = str_replace("dirname(__DIR__) . '/../partials/marquee.php'", "dirname(__DIR__) . '/partials/marquee.php'", $c);
    file_put_contents($f, $c);
    echo "Fixed: $f\n";
}
echo "All done.\n";
