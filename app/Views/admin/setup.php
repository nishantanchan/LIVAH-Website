<h1 class="auth__title">Create the admin account</h1>
<p class="muted">This page is available only until the first account is created.</p>
<form action="<?= e(url('admin/setup')) ?>" method="post" class="stack">
    <?= csrf_field() ?>
    <?php component('field', ['name' => 'name', 'label' => 'Your name', 'required' => true, 'attrs' => ['autocomplete' => 'name']]); ?>
    <?php component('field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true, 'attrs' => ['autocomplete' => 'username']]); ?>
    <?php component('field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'required' => true, 'hint' => 'At least 10 characters.', 'attrs' => ['autocomplete' => 'new-password', 'minlength' => 10]]); ?>
    <?php component('field', ['name' => 'password_confirmation', 'label' => 'Confirm password', 'type' => 'password', 'required' => true, 'attrs' => ['autocomplete' => 'new-password']]); ?>
    <button class="btn btn--primary btn--block" type="submit">Create account</button>
</form>
