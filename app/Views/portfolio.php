<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Our Portfolios</title>
    <meta name="description" content="Portfolios of Dannylyn C. Soberano and Gilbert A. Panganiban">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('favicon.ico') ?>">

    <!-- STYLES -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style {csp-style-nonce}>
        body { background: #eef5ff; color: #0a1f44; }
        .menu { background: #061434; }
        .heroe { background: linear-gradient(160deg, #061434, #123a7a 60%, #2563c9); color: #fff; }
        .nav-pills .nav-link { color: #fff; border-radius: 50rem; }
        .nav-pills .nav-link.active { background: #bbddff; color: #0a1f44; }
        .card { border: 0; border-radius: 1.25rem; box-shadow: 0 1rem 2rem -1.5rem rgba(10, 31, 68, .6); }
        footer { background: #061434; color: #bbddff; }
    </style>
</head>
<body>

<!-- HEADER: MENU + HERO SECTION -->
<header>
    <nav class="menu py-3">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span class="h5 text-white m-0">Our portfolios</span>
            <ul class="nav nav-pills" role="tablist">
                <?php foreach ($people as $id => $person): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link<?= $id === array_key_first($people) ? ' active' : '' ?>" data-bs-toggle="pill"
                                data-bs-target="#<?= esc($id, 'attr') ?>" type="button" role="tab"><?= esc($person['short']) ?></button>
                    </li>
                <?php endforeach ?>
            </ul>
        </div>
    </nav>
</header>

<!-- CONTENT -->
<main class="tab-content">
<?php foreach ($people as $id => $person): ?>
    <div class="tab-pane fade<?= $id === array_key_first($people) ? ' show active' : '' ?>" id="<?= esc($id, 'attr') ?>" role="tabpanel">

        <div class="heroe py-5">
            <div class="container">
                <h1 class="display-5 fw-bold"><?= esc($person['name']) ?></h1>
                <p class="lead m-0"><?= esc($person['intro']) ?></p>
            </div>
        </div>

        <section class="container py-5">
            <h2 class="mb-4">Personal details</h2>
            <div class="card"><div class="card-body p-4">
                <dl class="row m-0">
                    <?php foreach ($person['details'] as $label => $value): ?>
                        <dt class="col-sm-3"><?= esc($label) ?></dt>
                        <dd class="col-sm-9"><?= esc($value) ?></dd>
                    <?php endforeach ?>
                </dl>
            </div></div>
        </section>

        <?php foreach (['Projects' => 'projects', 'Experience and education' => 'background'] as $heading => $key): ?>
            <section class="container pb-5">
                <h2 class="mb-4"><?= esc($heading) ?></h2>
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <?php foreach ($person[$key] as $title => $text): ?>
                        <div class="col">
                            <div class="card h-100"><div class="card-body p-4">
                                <h3 class="h5"><?= esc($title) ?></h3>
                                <p class="m-0"><?= esc($text) ?></p>
                            </div></div>
                        </div>
                    <?php endforeach ?>
                </div>
            </section>
        <?php endforeach ?>

        <section class="container pb-5">
            <h2 class="mb-4">Contact</h2>
            <p class="mb-1"><strong>Email:</strong> <?= esc($person['email']) ?></p>
            <p class="m-0"><strong>Links:</strong> <?= esc($person['links']) ?></p>
        </section>
    </div>
<?php endforeach ?>
</main>

<!-- FOOTER -->
<footer class="py-4 text-center">
    &copy; <?= date('Y') ?> Dannylyn &amp; Gilbert
</footer>

<!-- SCRIPTS -->
<script {csp-script-nonce} src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
