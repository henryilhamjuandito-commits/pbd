<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* Menampilkan flashdata: success, error, dan reset_link (hanya tampil sekali). */
$flash_success = $this->session->flashdata('success');
$flash_error   = $this->session->flashdata('error');
$flash_link    = $this->session->flashdata('reset_link');
?>
<?php if ($flash_success): ?>
	<div class="alert alert-success alert-dismissible fade show d-flex align-items-start gap-2" role="alert">
		<i class="bi bi-check-circle-fill mt-1"></i>
		<div><?= html_escape($flash_success); ?></div>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
	</div>
<?php endif; ?>
<?php if ($flash_error): ?>
	<div class="alert alert-danger alert-dismissible fade show d-flex align-items-start gap-2" role="alert">
		<i class="bi bi-exclamation-triangle-fill mt-1"></i>
		<div><?= html_escape($flash_error); ?></div>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
	</div>
<?php endif; ?>
<?php if ($flash_link): ?>
	<div class="alert alert-info" role="alert">
		<div class="fw-semibold mb-1"><i class="bi bi-link-45deg"></i> Link reset password (berlaku 1 jam)</div>
		<div class="small text-break mb-0">
			<a href="<?= html_escape($flash_link); ?>"><?= html_escape($flash_link); ?></a>
		</div>
		<div class="small text-secondary mt-2">Mode praktikum: link ditampilkan di sini sebagai pengganti email.</div>
	</div>
<?php endif; ?>
