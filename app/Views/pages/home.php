<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="heroe py-5">
    <div class="container d-flex flex-column-reverse flex-md-row align-items-center justify-content-between gap-4">
        <div>
            <h1 class="display-5 fw-bold"><?= esc($member->getName()) ?></h1>
            <p class="lead m-0"><?= esc($member->getRole()) ?>. <?= esc($member->getBio()) ?></p>
        </div>
        <img class="photo" src="<?= base_url($member->getPhoto()) ?>" alt="Photo of <?= esc($member->getName(), 'attr') ?>">
    </div>
</div>
<section class="container py-5">
    <h2 class="mb-4">About me</h2>
    <div class="card"><div class="card-body p-4">
        <dl class="row">
            <?php foreach ($member->getDetails() as $label => $value): ?>
                <dt class="col-sm-3"><?= esc($label) ?></dt>
                <dd class="col-sm-9"><?= esc($value) ?></dd>
            <?php endforeach ?>
        </dl>
        <p><?= esc($member->getWork()) ?></p>
        <p>BSIS (Bachelor of Science in Information Systems)<br>National Certificate II (NC II), National Certificate III (NC III)</p>
        <a href="mailto:<?= esc($member->getEmail(), 'attr') ?>"><?= esc($member->getEmail()) ?></a>
    </div></div>
</section>
<?= $this->endSection() ?>
