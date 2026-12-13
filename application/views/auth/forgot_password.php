<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<h1 class="h4 fw-bold mb-1">Lupa password</h1>
<p class="text-secondary mb-4">Masukkan email akun Anda untuk membuat link reset password.</p>

<?= form_open('forgot-password', array('class' => 'needs-validation', 'novalidate' => 'novalidate')); ?>
	<div class="mb-3">
		<label for="email" class="form-label">Email</label>
		<input type="email" id="email" name="email" value="<?= set_value('email'); ?>"
			class="form-control <?= form_error('email') ? 'is-invalid' : ''; ?>" autocomplete="email" required>
		<div class="invalid-feedback"><?= form_error('email') ? strip_tags(form_error('email')) : 'Masukkan email yang valid.'; ?></div>
	</div>
	<button type="submit" class="btn btn-primary w-100">Buat link reset</button>
<?= form_close(); ?>

<p class="text-center small mt-4 mb-0"><a href="<?= site_url('login'); ?>">Kembali ke halaman masuk</a></p>
