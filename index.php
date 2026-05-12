<?php
require_once 'php/db.php';
$pageTitle = 'Purrfect Pals - Find Your Furry Friend';
$cats = array_slice(getAllCats(), 0, 3);
include 'partials/header.php';
?>

<section class="hero text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h1 class="display-4 fw-bold">🐾 Find Your Purrfect Companion 🐾</h1>
                <p class="lead">Every cat deserves a loving home. Browse our adorable cats waiting for their forever families.</p>
                <a href="cats.php" class="btn btn-light btn-lg rounded-pill px-4">Meet Our Cats →</a>
            </div>
            <div class="col-md-5 text-center">
                <img src="images/hero-cat.png" alt="Happy cat" class="img-fluid rounded-circle shadow" style="max-height:300px;">
            </div>
        </div>
    </div>
</section>

<div class="container my-5">
    <h2 class="text-center mb-4">🌟 Featured Cats 🌟</h2>
    <div class="row g-4">
        <?php if (empty($cats)): ?>
            <p class="text-center text-muted">No cats available right now.</p>
        <?php else: foreach ($cats as $cat): ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <img src="images/<?= htmlspecialchars($cat['image']) ?>" class="card-img-top" style="height:260px;object-fit:cover;" alt="<?= htmlspecialchars($cat['name']) ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($cat['name']) ?></h5>
                        <p class="text-muted small mb-2">
                            🐾 <?= htmlspecialchars($cat['age']) ?> &nbsp;|&nbsp;
                            <?= $cat['gender'] === 'Male' ? '♂' : '♀' ?> <?= htmlspecialchars($cat['gender']) ?>
                        </p>
                        <p class="card-text small flex-grow-1"><?= htmlspecialchars(substr($cat['description'], 0, 100)) ?>...</p>
                        <a href="adopt.php?cat_id=<?= $cat['id'] ?>" class="btn btn-pink text-white">Adopt Me ❤️</a>
                    </div>
                </div>
            </div>
        <?php endforeach; endif; ?>
    </div>
</div>

<?php include 'partials/footer.php'; ?>
