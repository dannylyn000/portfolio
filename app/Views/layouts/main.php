<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Portfolios</title>
    <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style {csp-style-nonce}>
        body { background: #e3f4ff; color: #000; }
        a { color: #005a8d; }
        .menu { background: #000; border-bottom: 3px solid #8fd3ff; }
        .heroe { background: linear-gradient(160deg, #000 0%, #06131d 55%, #12425f 100%); color: #fff; }
        .menu .nav-link { color: #c6eaff; border-radius: 50rem; }
        .menu .nav-link:hover { color: #fff; background: #17364a; }
        .menu .nav-link.active { background: #8fd3ff; color: #000; }
        .menu .border { border-color: #8fd3ff !important; }
        .card { background: #fff; border: 0; border-top: 4px solid #8fd3ff; border-radius: 1.25rem; box-shadow: 0 1rem 2rem -1.5rem rgba(0, 0, 0, .55); }
        .photo { width: 100%; max-width: 280px; aspect-ratio: 3 / 4; object-fit: cover; object-position: center top; border-radius: 140px 140px 1.25rem 1.25rem; border: 4px solid #8fd3ff; }
        .btn-primary { background: #000; border-color: #000; color: #8fd3ff; }
        .btn-primary:hover, .btn-primary:focus-visible, .btn-primary:active { background: #8fd3ff !important; border-color: #000 !important; color: #000 !important; }
        .form-control:focus { border-color: #38aee8; box-shadow: 0 0 0 .25rem rgba(143, 211, 255, .5); }
        footer { background: #000; color: #8fd3ff; }
    </style>
</head>
<body>
<header>
    <nav class="menu py-3">
        <div class="container d-flex flex-wrap justify-content-between gap-2">
            <ul class="nav nav-pills">
                <?php foreach (['home' => ['portfolio', 'Home'], 'projects' => ['portfolio/projects', 'Projects'], 'contact' => ['portfolio/contact', 'Contact'], 'school' => ['portfolio/school', 'Our School'], 'developers' => ['portfolio/developers', 'Developer Info']] as $key => [$path, $label]): ?>
                    <li class="nav-item"><a class="nav-link px-2<?= $active === $key ? ' active' : '' ?>" href="<?= site_url(($key === 'home' ? 'portfolio/member' : $path) . '/' . $member->getId()) ?>"><?= $label ?></a></li>
                <?php endforeach ?>
            </ul>
            <ul class="nav nav-pills ms-auto">
                <?php foreach ($members as $item): ?>
                    <li class="nav-item"><a class="nav-link border<?= $member->getId() === $item->getId() ? ' active' : '' ?> ms-2" href="<?= site_url((in_array($active, ['projects', 'contact', 'developers', 'school'], true) ? 'portfolio/' . $active . '/' : 'portfolio/member/') . $item->getId()) ?>"><?= esc($item->getNickname()) ?></a></li>
                <?php endforeach ?>
            </ul>
        </div>
    </nav>
</header>
<main><?= $this->renderSection('content') ?></main>
<footer class="py-4 text-center">&copy; <?= date('Y') ?> Dannylyn &amp; Gilbert</footer>
</body>
</html>
