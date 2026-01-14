<?= $this->extend('layouts/front') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="mb-4">Collection de monstres</h1>

    <div class="row g-4">
        <?php foreach ($monsters as $monsterData): ?>
            <div class="col-12 col-sm-6 col-md-4 mb-4">
                <?= view('/front/card/partials/monster-card', $monsterData) ?>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if (isset($pager)): ?>
        <div class="mt-5">
            <?= $pager->links() ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>