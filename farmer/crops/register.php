<?php
/**
 * Farmer Crop Registration Page for Krishi Sangam
 * 
 * After farmer verification, allows the farmer to register a crop.
 * Generates a unique Crop ID: CROP-KS-YYYY-XXXXX
 */
// Authentication check - farmer must be verified
require_auth();
require_role(["farmer"]);
// Check farmer verification status
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$fStmt = $conn->prepare("SELECT verification_status FROM farmers WHERE user_id = ?");
$fStmt->bind_param("i", $user["id"]);
$fStmt->execute();
$fResult = $fStmt->get_result();
$fUser = $fResult->fetch_assoc();
if ($fUser["verification_status"] !== "VERIFIED") {
    set_flash("error", "You cannot register a crop until your profile is verified by admin.");
    header("Location: /krishi-sangam/farmer/dashboard.php");
    exit;
}
$pageTitle = "Register Crop - Krishi Sangam";
?>
<?php include __DIR__ . "/../../includes/header.php"; ?>
<main class="py-8">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">
                <div class="card p-4 p-md-5">
                    <h3 class="text-center mb-4">
                        <i class="fas fa-seedling text-primary mb-2"></i>Register Crop
                    </h3>
                    <?php
                    $flash = get_flash();
                    if (!empty($flash)): ?>
                        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                            <?php echo $flash["error"]; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    <form action="/krishi-sangam/api/farmers/crops.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="farmer_user_id" value="<?php echo $user["id"]; ?>">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="crop_name" class="form-label">Crop Name</label>
                                <input type="text" class="form-control" id="crop_name" name="crop_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="crop_variety" class="form-label">Crop Variety</label>
                                <input type="text" class="form-control" id="crop_variety" name="crop_variety">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="land_area_acres" class="form-label">Land Area (Acres)</label>
                                <input type="number" class="form-control" id="land_area_acres" name="land_area_acres" step="0.01" min="0.1" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="sowing_date" class="form-label">Sowing Date</label>
                                <input type="date" class="form-control" id="sowing_date" name="sowing_date" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="expected_harvest" class="form-label">Expected Harvest Date</label>
                                <input type="date" class="form-control" id="expected_harvest" name="expected_harvest" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="estimated_quantity" class="form-label">Estimated Quantity (kg)</label>
                                <input type="number" class="form-control" id="estimated_quantity" name="estimated_quantity" step="1" min="0" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="farm_location" class="form-label">Farm Location</label>
                                <input type="text" class="form-control" id="farm_location" name="farm_location" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="irrigation_type" class="form-label">Irrigation Type</label>
                                <select class="form-select" id="irrigation_type" name="irrigation_type" required>
                                    <option value="Rainfed">Rainfed</option>
                                    <option value="Drip">Drip Irrigation</option>
                                    <option value="Sprinkler">Sprinkler Irrigation</option>
                                    <option value="Canal">Canal/Well Water</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="crop_description" class="form-label">Crop Description</label>
                            <textarea class="form-control" id="crop_description" name="crop_description" rows="3" placeholder="Enter details about the crop, growth stage, etc."></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="crop_photos" class="form-label mt-2">Crop Photos (optional)</label>
                            <input type="file" class="form-control" id="crop_photos" name="crop_photos[]" multiple accept="image/*">
                            <small class="opacity-75">Supported: JPG, PNG. Add photos of the crop field.</small>
                        </div>
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Register Crop
                            </button>
                        </div>
                        <hr class="my-4">
                        <p class="text-center small opacity-75">
                            <strong>Crop ID will be generated automatically</strong> upon successful registration.
                        </p>
                        <hr class="my-4">
                        <p class="text-center small opacity-75">
            You must complete land information submission first. <a href="/krishi-sangam/farmer/land.php">Submit land details</a> if not done.
        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

