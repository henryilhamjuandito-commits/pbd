<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<h1 class="h4 fw-bold mb-1">Buat password baru</h1>
<p class="text-secondary mb-4">Password baru minimal 6 karakter.</p>

<?= form_open('reset-password/'.$token, array('class' => 'needs-validation', 'novalidate' => 'novalidate')); ?>
	<div class="mb-3">
		<label for="password" class="form-label">Password baru</label>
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
	<button type="submit" class="btn btn-primary w-100">Simpan password</button>
<?= form_close(); ?>
