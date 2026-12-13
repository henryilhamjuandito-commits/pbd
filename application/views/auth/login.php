<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<h1 class="h4 fw-bold mb-1">Masuk</h1>
<p class="text-secondary mb-4">Gunakan email dan password akun Anda.</p>

<?= form_open('login', array('class' => 'needs-validation', 'novalidate' => 'novalidate')); ?>
	<div class="mb-3">
		<label for="email" class="form-label">Email</label>
		<input type="email" id="email" name="email" value="<?= set_value('email'); ?>"
			class="form-control <?= form_error('email') ? 'is-invalid' : ''; ?>" autocomplete="email" required>
		<div class="invalid-feedback"><?= form_error('email') ? strip_tags(form_error('email')) : 'Masukkan email yang valid.'; ?></div>
	</div>
	<div class="mb-2">
		<label for="password" class="form-label">Password</label>
		<input type="password" id="password" name="password"
			class="form-control <?= form_error('password') ? 'is-invalid' : ''; ?>" autocomplete="current-password" required>
		<div class="invalid-feedback"><?= form_error('password') ? strip_tags(form_error('password')) : 'Password wajib diisi.'; ?></div>
	</div>
	<div class="text-end mb-3">
		<a href="<?= site_url('forgot-password'); ?>" class="small">Lupa password?</a>
	</div>
	<button type="submit" class="btn btn-primary w-100">Masuk</button>
<?= form_close(); ?>

<p class="text-center small mt-4 mb-0">Belum punya akun? <a href="<?= site_url('register'); ?>">Daftar</a></p>
