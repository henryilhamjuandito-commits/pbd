<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<h1 class="h4 fw-bold mb-1">Registrasi akun</h1>
<p class="text-secondary mb-4">Buat akun untuk mengakses dashboard.</p>

<?= form_open('register', array('class' => 'needs-validation', 'novalidate' => 'novalidate')); ?>
	<div class="mb-3">
		<label for="name" class="form-label">Nama</label>
		<input type="text" id="name" name="name" value="<?= set_value('name'); ?>"
			class="form-control <?= form_error('name') ? 'is-invalid' : ''; ?>" autocomplete="name" minlength="3" required>
		<div class="invalid-feedback"><?= form_error('name') ? strip_tags(form_error('name')) : 'Nama minimal 3 karakter.'; ?></div>
	</div>
	<div class="mb-3">
		<label for="email" class="form-label">Email</label>
		<input type="email" id="email" name="email" value="<?= set_value('email'); ?>"
			class="form-control <?= form_error('email') ? 'is-invalid' : ''; ?>" autocomplete="email" required>
		<div class="invalid-feedback"><?= form_error('email') ? strip_tags(form_error('email')) : 'Masukkan email yang valid.'; ?></div>
	</div>
	<div class="mb-3">
		<label for="password" class="form-label">Password</label>
		<input type="password" id="password" name="password"
			class="form-control <?= form_error('password') ? 'is-invalid' : ''; ?>" autocomplete="new-password" minlength="6" required>
		<div class="invalid-feedback"><?= form_error('password') ? strip_tags(form_error('password')) : 'Password minimal 6 karakter.'; ?></div>
	</div>
	<div class="mb-3">
		<label for="passconf" class="form-label">Konfirmasi password</label>
		<input type="password" id="passconf" name="passconf"
			class="form-control <?= form_error('passconf') ? 'is-invalid' : ''; ?>" autocomplete="new-password" required>
		<div class="invalid-feedback"><?= form_error('passconf') ? strip_tags(form_error('passconf')) : 'Konfirmasi harus sama dengan password.'; ?></div>
	</div>
	<button type="submit" class="btn btn-primary w-100">Daftar</button>
<?= form_close(); ?>

<p class="text-center small mt-4 mb-0">Sudah punya akun? <a href="<?= site_url('login'); ?>">Masuk</a></p>
