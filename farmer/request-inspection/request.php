<?php
/**
 * Farmer Request Inspection Page for Krishi Sangam
 */

$pageTitle = "Request Crop Inspection - Krishi Sangam";
?>
<?php include __DIR__ . "/../../includes/header.php"; ?>

<main class="py-8">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">
                <div class="card p-4 p-md-5">
                    <h3 class="text-center mb-4">
                        <i class="fas fa-poll-measuring text-primary mb-2"></i>Request Crop Inspection
                    </h3>
                    <p class="opacity-75 mb-4">Select a registered crop to request inspection:</p>
                    <?php
                    // DB check for crops
                    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
                    $crops = $conn->query("SELECT crop_id, crop_name FROM crops WHERE farmer_id IN (SELECT farmer_id FROM farmers WHERE user_id = {$_SESSION['user_id']})");
                    if (empty($crops)): ?>
                        <div class="alert alert-info mb-4">
                            <i class="fas fa-info-circle me-2"></i>
                            No crops registered yet. Register a crop first.
                        </div>
                        <a href="/krishi-sangam/farmer/crops/register.php" class="btn btn-primary mt-2">Register Crop First</a>
                    <?php else: ?>
                    <form action="/krishi-sangam/api/inspections/requests.php" method="POST">
                        <div class="mb-3">
                            <label for="crop_select" class="form-label">Select Crop</label>
                            <select class="form-select" id="crop_select" name="crop_select" required>
                                <option value="">-- Select a crop --</option>
                                <?php while ($row = $crops->fetch_assoc()): ?>
                                    <option value="<?php echo $row['crop_id']; ?>">
                                        <?php echo htmlspecialchars($row['crop_name'] . " (" . $row['crop_id'] . ")"); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-search-dollar me-2"></i>Request Inspection
                            </button>
                        </div>
                        <hr class="my-4">
                        <p class="text-center small opacity-75">
                            Inspection request will be pending until admin assigns a survey person.
                        </p>
                    </form>
                    <?php endif; $conn->close(); ?>
                </div>
            </div>
        </div>
    </div>
</main>