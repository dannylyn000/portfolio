<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <h1 class="mb-4"><?= esc($member->getNickname()) ?>’s projects</h1>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($member->getProjects() as $project): ?>
            <div class="col"><div class="card h-100 overflow-hidden">
                <?php if ($project->getImage()): ?>
                    <img class="card-img-top object-fit-cover" style="aspect-ratio: 4 / 3" src="<?= base_url($project->getImage()) ?>" alt="<?= esc($project->getTitle(), 'attr') ?>">
                <?php endif ?>
                <div class="card-body p-4">
                <h2 class="h5"><?= esc($project->getTitle()) ?></h2>
                <p class="m-0"><?= esc($project->getDescription()) ?></p>
            </div></div></div>
        <?php endforeach ?>
    </div>
</div>
<?= $this->endSection() ?>
