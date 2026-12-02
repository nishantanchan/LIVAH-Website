<h1 class="auth__title">Sign in</h1>
<form action="<?= e(url('admin/login')) ?>" method="post" class="stack">
    <?= csrf_field() ?>
    <?php component('field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true, 'attrs' => ['autocomplete' => 'username', 'autofocus' => 'autofocus']]); ?>
    <?php component('field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'required' => true, 'attrs' => ['autocomplete' => 'current-password']]); ?>
    <button class="btn btn--primary btn--block" type="submit">Sign in</button>
</form>
