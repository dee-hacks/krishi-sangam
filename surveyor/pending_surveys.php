<?php
/**
 * Survey Person Pending Surveys Page for Krishi Sangam
 * 
 * Shows pending inspection requests awaiting survey person acceptance
 */

// Authentication check - survey person only
require_auth();
require_role(["survey_person"]);

// Get pending inspection requests
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$stmt = $conn->prepare("
    SELECT sr.id, sr.crop_id, sr.farmer_id, sr.survey_verification_id, sr.status,
           c.crop_name, f.farmer_id, f.name as farmer_name,
           f.village, f.district, f.state
    FROM survey_requests sr
    JOIN crops c ON sr.crop_id = c.crop_id
    JOIN farmers f ON sr.farmer_id = f.user_id
    WHERE sr.surveyor_id IS NULL AND sr.status = 'PENDING'
    ORDER BY sr.requested_at DESC
");
$stmt->execute();
$result = $stmt->get_result();

$pageTitle = "Pending Surveys - Krishi Sangam";
?>
<?php include __DIR__ . "/../../includes/header.php"; ?>

<main class="py-8">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">
                <div class="card p-4 p-md-5">
                    <h3 class="text-center mb-4">
                        <i class="fas fa-clock text-primary mb-2"></i>Pending Surveys
                    </h3>
                    <p class="opacity-75 mb-4">Inspection requests awaiting your acceptance</p>
                    
                    <?php if (empty($result) || $result->num_rows === 0): ?>
                        <div class="alert alert-info mb-4">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>No pending surveys.</strong> All requests have been assigned or completed.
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
                                        <th>Location</th>
                                        <th>Requested Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['crop_id']); ?></td>
                                        <td><?php echo htmlspecialchars($row['crop_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['farmer_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['village'] . ", " . $row['district'] . ", " . $row['state']); ?></td>
                                        <td><?php echo date('d M Y', strtotime($row['requested_at'])); ?></td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-success" onclick="acceptSurvey(<?php echo $row['id']; ?>, '<?php echo $row['survey_verification_id']; ?>')">
                                                    <i class="fas fa-check me-1"></i>Accept
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; $stmt->close(); $conn->close(); ?>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function acceptSurvey(requestId, surveyVerificationId) {
    if (confirm('Accept this inspection request?')) {
        fetch('/krishi-sangam/api/inspections/accept.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ request_id: requestId, survey_verification_id: surveyVerificationId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Survey accepted successfully!');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => console.error('Error:', error));
    }
}
</script>