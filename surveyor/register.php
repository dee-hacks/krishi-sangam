<?php
/**
 * Survey Person Registration Page for Krishi Sangam
 * 
 * Collects survey person details and creates a surveyor account
 * Generates a unique Surveyor ID
 */
$pageTitle = "Krishi Sangam - Survey Person Registration";
?>
<?php include __DIR__ . "/../../includes/header.php"; ?>
<main class="py-8">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card p-4 p-md-5">
                    <h3 class="text-center mb-4">
                        <i class="fas fa-user-tie text-primary mb-2"></i>Survey Person Registration
                    </h3>
                    <?php
                    $flash = get_flash();
                    if (!empty($flash)): ?>
                        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                            <?php echo $flash["error"]; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    <form action="/krishi-sangam/api/auth/register.php" method="POST" id="surveyorRegisterForm">
                        <input type="hidden" name="role" value="survey_person">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="survey_name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="survey_name" name="survey_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="survey_age" class="form-label">Age</label>
                                <input type="number" class="form-control" id="survey_age" name="survey_age" min="18" max="100" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="survey_gender" class="form-label">Gender</label>
                                <select class="form-select" id="survey_gender" name="survey_gender" required>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="survey_mobile" class="form-label">Mobile Number</label>
                                <input type="text" class="form-control" id="survey_mobile" name="survey_mobile" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="survey_district" class="form-label">District/Area</label>
                                <input type="text" class="form-control" id="survey_district" name="survey_district" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label for="survey_experience" class="form-label">Experience</label>
                                <input type="text" class="form-control" id="survey_experience" name="survey_experience" placeholder="e.g., 3 Years" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="survey_assigned_area" class="form-label">Assigned Area</label>
                                <input type="text" class="form-control" id="survey_assigned_area" name="survey_assigned_area" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label for="survey_profile_photo" class="form-label mt-2">Profile Photo (optional)</label>
                                <input type="file" class="form-control" id="survey_profile_photo" name="survey_profile_photo" accept="image/*">
                                <small class="opacity-75">Supported: JPG, PNG</small>
                            </div>
                        </div>
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-user-tie me-2"></i>Register Survey Person
                            </button>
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

