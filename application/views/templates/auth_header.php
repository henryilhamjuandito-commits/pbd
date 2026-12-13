<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= html_escape(isset($title) ? $title : 'Masuk'); ?> &middot; Student Management</title>
	<link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css'); ?>">
	<link rel="stylesheet" href="<?= base_url('assets/bootstrap-icons/bootstrap-icons.min.css'); ?>">
	<link rel="stylesheet" href="<?= base_url('assets/css/custom.css'); ?>">
</head>
<body class="auth-body">
<main class="auth-shell">
	<div class="auth-card card shadow-sm">
		<div class="card-body p-4 p-md-5">
			<a href="<?= site_url('login'); ?>" class="auth-brand d-flex align-items-center gap-2 text-decoration-none mb-4">
				<span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span>
				<span class="fw-semibold text-body">Student Management</span>
			</a>
			<?php $this->load->view('templates/flash_alert'); ?>
