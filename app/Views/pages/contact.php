<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5" style="max-width: 640px">
    <h1 class="mb-4">Contact <?= esc($member->getNickname()) ?></h1>
    <div class="card mb-4"><div class="card-body p-4">
        <p class="mb-1"><strong>Facebook:</strong> <?= esc($member->getFacebook()) ?></p>
        <p class="mb-1"><strong>Email:</strong> <a href="mailto:<?= esc($member->getEmail(), 'attr') ?>"><?= esc($member->getEmail()) ?></a></p>
        <p class="m-0"><strong>GitHub:</strong> <a href="https://github.com/<?= esc($member->getGithub(), 'url') ?>" target="_blank" rel="noopener"><?= esc($member->getGithub()) ?></a></p>
    </div></div>
    <h2 class="h4 mb-3">Send a message</h2>
    <?php if (session('success')): ?>
        <div class="alert alert-success"><?= esc(session('success')) ?></div>
    <?php endif ?>
    <?php if (session('errors')): ?>
        <div class="alert alert-danger">
            <?php foreach (session('errors') as $error): ?>
                <div><?= esc($error) ?></div>
            <?php endforeach ?>
        </div>
    <?php endif ?>
    <form method="post" action="<?= site_url('portfolio/contact') ?>">
        <?= csrf_field() ?>
        <label class="form-label" for="name">Name</label>
        <input class="form-control mb-3" id="name" name="name" value="<?= old('name') ?>">
        <label class="form-label" for="email">Email</label>
        <input class="form-control mb-3" id="email" name="email" value="<?= old('email') ?>">
        <label class="form-label" for="message">Message</label>
        <textarea class="form-control mb-3" id="message" name="message" rows="5"><?= old('message') ?></textarea>
        <button class="btn btn-primary" type="submit">Send message</button>
    </form>
</div>
<?= $this->endSection() ?>
