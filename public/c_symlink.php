<?php

$dir = __DIR__;

echo "<pre>";
echo "starting...<br>";

echo $dir;

$targetDDir =  '/data01/virt153798/domeenid/www.vaimuvalgus.ee/htdocs/storage/app/public';

if (is_dir($targetDDir)) {
    echo $targetDDir;
    echo '<br>targetDDir is dir';
} else {
    echo "Not target Directory";
}

$linkDir = $dir.'/storage';

if (is_dir($linkDir)) {
    echo $linkDir;
    echo '<br>linkDir is dir';
}

// var_dump( $resourceDir );

if (is_link($linkDir)) {
    unlink($linkDir);
}

symlink($targetDDir, $linkDir);

echo readlink($linkDir);

echo "</pre>";

// $souce = public_path('storage');
// $target = storage_path('app/public');
//
// dump($souce);
// dump($target);

// symlink($target, $link);

// echo readlink($link);
