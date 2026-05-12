<?php
require_once 'php/auth-check.php';
$pageTitle = 'Dashboard - Purrfect Pals';
$user = getCurrentUser();
$adoptions = getUserAdoptions($_SESSION['user_id']);
$cats = getAllCats();
include 'partials/header.php';
?>

<div class="container my-5">
    <div class="hero text-white p-4 rounded mb-4 text-center">
        <h2>👋 Welcome back, <?= htmlspecialchars($user['username']) ?>!</h2>
        <p class="mb-0">Manage your adoption applications</p>
    </div>

    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <div class="card text-center shadow-sm p-3">
                <h2 class="text-pink fw-bold mb-0"><?= count($cats) ?></h2>
                <p class="text-muted mb-0">Cats Available</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center shadow-sm p-3">
                <h2 class="text-pink fw-bold mb-0"><?= count($adoptions) ?></h2>
                <p class="text-muted mb-0">My Applications</p>
            </div>
        </div>
    </div>

    <?php if (count($adoptions) > 0): ?>
        <h3 class="mb-3">📋 My Applications</h3>
        <div class="row g-4">
            <?php foreach ($adoptions as $adoption): ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <img src="images/<?= htmlspecialchars($adoption['image']) ?>" class="card-img-top" style="height:200px;object-fit:cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($adoption['cat_name']) ?></h5>
                            <p class="text-muted small mb-1">📅 <?= date('M d, Y', strtotime($adoption['application_date'])) ?></p>
                            <p class="mb-1">Age: <?= htmlspecialchars($adoption['age']) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <h3>📭 No applications yet</h3>
            <p>Browse our cats and submit an application!</p>
            <a href="cats.php" class="btn btn-pink text-white">View Cats →</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'partials/footer.php'; ?>
