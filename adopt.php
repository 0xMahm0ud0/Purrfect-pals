<?php
/* ================================================================
 * adopt.php — adoption application page
 * ----------------------------------------------------------------
 * Visitors must log in to apply. The form collects everything we
 * need to assess a household: contact details, other pets,
 * children, home ownership, and the reason for adopting.
 *
 * Conditional sub-fields (pet details / children ages / landlord
 * info) are toggled by js/script.js based on radio selection.
 * A live preview of the chosen cat is rendered with `catsData`
 * exposed as a JSON blob below.
 * ================================================================ */

require_once 'php/db.php';
$pageTitle       = 'Adopt - Purrfect Pals';
$selected_cat_id = isset($_GET['cat_id']) ? intval($_GET['cat_id']) : 0;
$cats            = getAllCats();
$user            = getCurrentUser();
include 'partials/header.php';
?>

<?php if (!isLoggedIn()): ?>

    <section class="hero py-5">
        <div class="container text-center">
            <h1 class="fw-bold">💖 Please Login to Adopt</h1>
            <p>You need an account to submit an adoption application.</p>
            <a href="login.php"    class="btn btn-light rounded-pill px-4">Login</a>
            <a href="register.php" class="btn btn-outline-light rounded-pill px-4 ms-2">Register</a>
        </div>
    </section>

<?php else: ?>

    <section class="hero py-4">
        <div class="container text-center">
            <h1 class="fw-bold">💕 Adoption Application 💕</h1>
            <p class="mb-0">Tell us about yourself and your home</p>
        </div>
    </section>

    <div class="container my-5">
        <div class="card shadow-sm mx-auto" style="max-width: 720px;">
            <div class="card-body p-4 p-md-5">
                <h3 class="text-center mb-4">📝 Application Form</h3>

                <form action="php/adopt-request.php" method="POST" id="adoptionForm">

                    <!-- 1. Cat selector + live preview -->
                    <div class="mb-3">
                        <label class="form-label">🐱 Select Cat to Adopt *</label>
                        <select name="cat_id" id="cat_select" class="form-select" required>
                            <option value="">-- Select a cat --</option>
                            <?php foreach ($cats as $cat): ?>
                                <option value="<?= $cat['id'] ?>"
                                    <?= ($selected_cat_id == $cat['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                    &mdash; <?= htmlspecialchars($cat['age']) ?>
                                    &mdash; <?= htmlspecialchars($cat['gender']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- 2. Contact details -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="fullname" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= htmlspecialchars(isset($user['email']) ? $user['email'] : '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone *</label>
                            <input type="tel" name="phone" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Address *</label>
                            <textarea name="address" class="form-control" rows="1" required></textarea>
                        </div>
                    </div>

                    <!-- 3. Other pets -->
                    <div class="mt-4">
                        <label class="form-label">Do you have other pets? *</label>
                        <div class="radio-group">
                            <label><input type="radio" name="other_pets" value="yes" id="other_pets_yes" required> Yes</label>
                            <label><input type="radio" name="other_pets" value="no"  id="other_pets_no"  required> No</label>
                        </div>
                        <div id="pet_details_field" class="conditional-field">
                            <label class="form-label">Describe (type, age, temperament)</label>
                            <textarea name="pet_details" class="form-control" rows="2"></textarea>
                        </div>
                    </div>

                    <!-- 4. Children -->
                    <div class="mt-4">
                        <label class="form-label">Do you have children? *</label>
                        <div class="radio-group">
                            <label><input type="radio" name="has_children" value="yes" id="children_yes" required> Yes</label>
                            <label><input type="radio" name="has_children" value="no"  id="children_no"  required> No</label>
                        </div>
                        <div id="children_ages_field" class="conditional-field">
                            <label class="form-label">Children's ages</label>
                            <input type="text" name="children_ages" class="form-control">
                        </div>
                    </div>

                    <!-- 5. Home ownership -->
                    <div class="mt-4">
                        <label class="form-label">Do you own or rent your home? *</label>
                        <div class="radio-group">
                            <label><input type="radio" name="home_type" value="own"  id="home_type_own"  required> Own</label>
                            <label><input type="radio" name="home_type" value="rent" id="home_type_rent" required> Rent</label>
                        </div>
                        <div id="landlord_info_field" class="conditional-field">
                            <label class="form-label">Landlord's name and phone</label>
                            <input type="text" name="landlord_info" class="form-control">
                        </div>
                    </div>

                    <!-- 6. Reason -->
                    <div class="mt-4">
                        <label class="form-label">Why do you want to adopt? *</label>
                        <textarea name="reason" class="form-control" rows="3" required></textarea>
                    </div>

                    <!-- 7. Agreement -->
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" id="agree" required>
                        <label class="form-check-label" for="agree">
                            I understand this is an application and does not guarantee adoption.
                            A home visit may be required. *
                        </label>
                    </div>

                    <button type="submit" class="btn btn-pink w-100 py-2 mt-4">
                        Submit Application 💖
                    </button>
                </form>
            </div>
        </div>
    </div>

<?php endif; ?>

<?php include 'partials/footer.php'; ?>
