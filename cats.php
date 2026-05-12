<?php
require_once 'php/db.php';
$pageTitle = 'Cats for Adoption - Purrfect Pals';
$cats = getAllCats();
include 'partials/header.php';
?>

<div class="hero text-white py-4">
    <div class="container text-center">
        <h1 class="fw-bold">🐾 Cats Available for Adoption 🐾</h1>
        <p class="mb-0">Meet our adorable cats waiting for their forever homes 💕</p>
    </div>
</div>

<div class="container my-5">
    <?php if (empty($cats)): ?>
        <div class="text-center py-5">
            <h3>🐱 No cats available right now</h3>
            <p>Check back later!</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($cats as $cat): ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <img src="images/<?= htmlspecialchars($cat['image']) ?>" class="card-img-top" style="height:260px;object-fit:cover;" alt="<?= htmlspecialchars($cat['name']) ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($cat['name']) ?></h5>
                            <p class="text-muted small mb-2">
                                🐾 <?= htmlspecialchars($cat['age']) ?> &nbsp;|&nbsp;
                                <?= $cat['gender'] === 'Male' ? '♂' : '♀' ?> <?= htmlspecialchars($cat['gender']) ?>
                            </p>
                            <p class="card-text small flex-grow-1"><?= htmlspecialchars($cat['description']) ?></p>
                            <a href="adopt.php?cat_id=<?= $cat['id'] ?>" class="btn btn-pink text-white">Adopt Me ❤️</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'partials/footer.php'; ?>
