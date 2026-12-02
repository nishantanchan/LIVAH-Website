<section class="section">
    <div class="container narrow center">
        <p class="error-code"><?= (int) $code ?></p>
        <h1 class="page-header__title"><?= $code === 404 ? 'Page not found' : 'Something went wrong' ?></h1>
        <p class="lead"><?= e($message) ?></p>
        <div class="btn-row btn-row--center">
            <a class="btn btn--primary" href="<?= e(url('/')) ?>">Back to home</a>
            <a class="btn btn--ghost" href="<?= e(url('collections')) ?>">Browse collections</a>
        </div>
    </div>
</section>
