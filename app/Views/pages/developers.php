<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <h1>Developer Info</h1>
    <p>BSIS students of City College of Calapan. Built with CodeIgniter 4, PHP and Bootstrap 5.</p>
    <div class="card"><div class="card-body p-4">
        <h2 class="h5"><?= esc($member->getName()) ?></h2>
        <p class="m-0"><?= esc($member->getRole()) ?><br><?= esc($member->getEmail()) ?></p>
    </div></div>
</div>
<?= $this->endSection() ?>
