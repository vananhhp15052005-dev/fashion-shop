<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Trang chủ<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $errors = session('errors') ?? []; ?>

<div>
    <h1>Hello my homepage</h1>
</div>

<?= $this->endSection() ?>