<?php
/**
 * Survey Person Completed Surveys Page for Krishi Sangam
 * 
 * Shows completed inspection reports with details
 */

// Authentication check - survey person only
require_auth();
require_role(["survey_person"]);

// Get completed inspections
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$stmt = $conn->prepare("
    SELECT i.id, i.inspection_date, i.crop_type, i.crop_condition, i.crop_quality,
           i.land_area, i.estimated_quantity, i.crop_maturity, i.suitable_for_sale,
           i.inspection_date as report_date, i.remarks,
           sr.survey_verification_id, c.crop_name, c.crop_id,
           f.name as farmer_name, f.farmer_id
    FROM inspections i
    JOIN survey_requests sr ON i.survey_request_id = sr.id
    JOIN crops c ON sr.crop_id = c.crop_id
    JOIN farmers f ON sr.farmer_id = f.user_id
    WHERE sr.surveyor_id = ? AND i.status = 'INSPECTION_COMPLETED'
    ORDER BY i.inspection_date DESC
");
$stmt->bind_param("s", $_SESSION["user_id"]);
$stmt->execute();
$result = $stmt->get_result();

$pageTitle = "Completed Surveys - Krishi Sangam";
?>
<?php include __DIR__ . "/../../includes/header.php"; ?>

<main class="py-8">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">
                <div class="card p-4 p-md-5">
                    <h3 class="text-center mb-4">
                        <i class="fas fa-clipboard-check text-primary mb-2"></i>Completed Surveys
                    </h3>
                    <p class="opacity-75 mb-4">Your completed inspection reports</p>
                    
                    <?php if (empty($result) || $result->num_rows === 0): ?>
                        <div class="alert alert-info mb-4">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>No completed surveys.</strong> 
                            Inspection reports have not been submitted yet.
                        </div>
                        <a href="/krishi-sangam/surveyor/dashboard.php" class="btn btn-primary mt-2">Back to Dashboard</a>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Crop ID</th>
                                        <th>Crop Name</th>
                                        <th>Farmer</th>
                                        <th>Land Area</th>
                                        <th>Suitable for Sale</th>
                                        <th>Inspection Date</th>
                                        <th>Report Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row["crop_id"]); ?></td>
                                        <td><?php echo htmlspecialchars($row["crop_name"]); ?></td>
                                        <td><?php echo htmlspecialchars($row["farmer_name"]); ?></td>
                                        <td><?php echo number_format($row["land_area"], 2); ?> acres</td>
                                        <td>
                                            <span class="badge bg-<?= $row["suitable_for_sale"] === 'YES' ? 'success' : 'danger'; ?>">
                                                <?= $row["suitable_for_sale"]; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d M Y', strtotime($row["report_date"])); ?></td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary btn-sm" onclick="viewReport(<?php echo $row["id"]; })">
                                                    <i class="fas fa-eye me-1"></i>View
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; $stmt->close(); $conn->close(); ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function viewReport(inspectionId) {
    // Could open a modal or redirect to detail page
    alert('Inspection Report ID: ' + inspectionId);
}
</script>