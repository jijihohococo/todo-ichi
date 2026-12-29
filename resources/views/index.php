<?php
$styles = !$isDevelopment
    ? '<link rel="stylesheet" href="/vue/main.css">'
    : '';
$styles = $styles . "\n";

$scripts = $isDevelopment
    ? implode("\n    ", [
        '<script type="module" src="' . e($viteBaseUrl) . '/@vite/client"></script>',
        '<script type="module" src="' . e($viteBaseUrl) . '/src/vue/main.js"></script>',
    ])
    : '<script type="module" src="/vue/app.js"></script>';
$scripts = $scripts . "\n";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo Ichi</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <?= $styles ?>
  </head>
  <body>
    <div id="vue-app"></div>
    <?= $scripts ?>
  </body>
</html>