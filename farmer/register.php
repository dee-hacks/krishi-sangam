<?php
/**
 * Farmer Registration Page for Krishi Sangam
 */
$pageTitle = "Krishi Sangam - Farmer Registration";
?>
<?php include __DIR__ . "/../../includes/header.php"; ?>
<main class="py-8">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card p-4 p-md-5">
                    <h3 class="text-center mb-4">
                        <i class="fas fa-user-plus text-primary mb-2"></i>Farmer Registration
                    </h3>
                    <?php
                    $flash = get_flash();
                    if (!empty($flash)): ?>
                        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                            <?php echo $flash["error"]; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    <div class="alert alert-info mb-4">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Note:</strong> Profile must be verified by admin before registering crops.
                    </div>
                    <form action="/krishi-sangam/api/auth/register.php" method="POST" id="farmerRegisterForm">
                        <input type="hidden" name="role" value="farmer">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="farmer_name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="farmer_name" name="farmer_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="farmer_age" class="form-label">Age</label>
                                <input type="number" class="form-control" id="farmer_age" name="farmer_age" min="15" max="100" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="farmer_gender" class="form-label">Gender</label>
                                <select class="form-select" id="farmer_gender" name="farmer_gender" required>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="farmer_mobile" class="form-label">Mobile Number</label>
                                <input type="text" class="form-control" id="farmer_mobile" name="farmer_mobile" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="farmer_village" class="form-label">Village</label>
                                <input type="text" class="form-control" id="farmer_village" name="farmer_village" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="farmer_district" class="form-label">District</label>
                                <input type="text" class="form-control" id="farmer_district" name="farmer_district" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="farmer_state" class="form-label">State</label>
                                <input type="text" class="form-control" id="farmer_state" name="farmer_state" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label for="farmer_address" class="form-label">Address</label>
                                <textarea class="form-control" id="farmer_address" name="farmer_address" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <label for="farmer_profile_photo" class="form-label mt-2">Profile Photo (optional)</label>
                                <input type="file" class="form-control" id="farmer_profile_photo" name="farmer_profile_photo" accept="image/*">
                                <small class="opacity-75">Supported: JPG, PNG</small>
                            </div>
                        </div>
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Register Farmer</button>
                        </div>
                        <hr class="my-4">
                        <p class="text-center small opacity-75">
                            Already have an account? <a href="/krishi-sangam/login.php">Login here</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

