<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <div class="d-flex align-items-center gap-3 mb-4">
        <img class="rounded-circle flex-shrink-0" src="<?= base_url('images/ccc-logo.png') ?>" alt="City College of Calapan seal" width="96" height="96">
        <h1 class="m-0">City College of Calapan</h1>
    </div>
    <?php foreach ($statements as $title => $paragraphs): ?>
        <div class="card mb-4"><div class="card-body p-4">
            <h2 class="h4"><?= esc($title) ?></h2>
            <?php foreach ($paragraphs as $text): ?>
                <p><?= esc($text) ?></p>
            <?php endforeach ?>
        </div></div>
    <?php endforeach ?>
</div>
<?= $this->endSection() ?>
