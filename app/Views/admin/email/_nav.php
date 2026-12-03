<?php
/** Tabs across the Email section. Uses $tab. */
$emailTabs = [
    'campaigns' => ['admin/email/campaigns', 'Messages'],
    'contacts'  => ['admin/email/contacts', 'Contacts'],
    'templates' => ['admin/email/templates', 'Templates'],
    'automatic' => ['admin/email/automatic', 'Automatic emails'],
    'setup'     => ['admin/email/setup', 'Sending setup'],
];
?>
<nav class="tabs" aria-label="Email sections">
    <?php foreach ($emailTabs as $key => [$href, $label]): ?>
        <a class="tabs__link<?= $key === $tab ? ' is-active' : '' ?>" href="<?= e(url($href)) ?>"<?= $key === $tab ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
</nav>
