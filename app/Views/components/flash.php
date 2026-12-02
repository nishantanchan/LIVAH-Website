<?php
use App\Core\Session;

$messages = array_filter([
    'success' => Session::getFlash('success'),
    'error'   => Session::getFlash('errors')['form'] ?? Session::getFlash('error'),
]);
foreach ($messages as $type => $message): ?>
    <div class="alert alert--<?= e($type) ?>" role="<?= $type === 'error' ? 'alert' : 'status' ?>">
        <?php component('icon', ['name' => $type === 'error' ? 'close' : 'check']); ?>
        <span><?= e($message) ?></span>
    </div>
<?php endforeach; ?>
