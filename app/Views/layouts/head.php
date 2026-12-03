<?php
/** Shared <head> contents. Props: title (opt), description (opt), ogImage (opt), css, robots (opt). */
$siteName = (string) config('app.name');
$pageTitle = !empty($title) ? $title . ' | LIVAH' : $siteName . ' | FF&E & OS&E';
$metaDescription = !empty($description) ? $description : content('seo_description');
?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($metaDescription) ?>">
<?php if (!empty($robots)): ?><meta name="robots" content="<?= e($robots) ?>"><?php endif; ?>
<meta name="theme-color" content="#1E3250">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e($siteName) ?>">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($metaDescription) ?>">
<meta property="og:url" content="<?= e(absolute_url(current_path())) ?>">
<meta property="og:image" content="<?= e($ogImage ?? absolute_url('assets/img/logo.webp')) ?>">
<link rel="canonical" href="<?= e(absolute_url(current_path())) ?>">
<link rel="icon" type="image/png" href="<?= e(asset('img/favicon.png')) ?>">
<?php if (!empty($heroImages[0])): ?><link rel="preload" as="image" href="<?= e(upload_url($heroImages[0])) ?>" fetchpriority="high"><?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..600;1,6..96,400..500&family=Jost:wght@300;400;500;600&display=swap">
<link rel="stylesheet" href="<?= e(asset('css/base.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/' . $css)) ?>">
