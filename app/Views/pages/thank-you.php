<section class="section">
    <div class="container narrow center">
        <div class="thanks__icon"><?php component('icon', ['name' => 'check']); ?></div>
        <h1 class="page-header__title"><?= e(content('thanks_title')) ?></h1>
        <p class="lead"><?= e(content('thanks_text')) ?></p>
        <div class="btn-row btn-row--center">
            <a class="btn btn--primary" href="<?= e(url('collections')) ?>">Continue browsing</a>
            <a class="btn btn--ghost" href="<?= e(url('/')) ?>">Back to home</a>
        </div>
    </div>
</section>
