<?php
/**
 * Inspection Report API Endpoint for Krishi Sangam
 * Survey person submits physical inspection report
 */

// Include database config
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../../includes/functions.php";

// Set base URL
$base = (isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] === "on" ? "https" : "http") .
        "://" . $_SERVER["HTTP_HOST"] . "/krishi-sangam";

// Start session
session_start();

// Check survey person authentication
if (!isset($_SESSION["user_role"]) || $_SESSION["user_role"] !== "survey_person") {
    http_response_code(403);
    echo json_encode(["success" => false, "message" => "Access denied. Survey person only."]);
    exit;
}

// Handle POST - submit inspection report
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $surveyRequestId = $_POST["survey_request_id"] ?? '';
    $cropId = $_POST["crop_id"] ?? '';
    $farmerId = $_POST["farmer_id"] ?? '';
    $surveyVerificationId = $_POST["survey_verification_id"] ?? '';
    $cropType = trim($_POST["crop_type"] ?? '');
    $cropCondition = trim($_POST["crop_condition"] ?? '');
    $growthStage = trim($_POST["growth_stage"] ?? '');
    $cropQuality = trim($_POST["crop_quality"] ?? '');
    $landArea = floatval($_POST["land_area"] ?? 0);
    $estimatedQuantity = floatval($_POST["estimated_quantity"] ?? 0);
    $cropMaturity = trim($_POST["crop_maturity"] ?? '');
    $expectedHarvest = trim($_POST["expected_harvest"] ?? '');
    $pestDisease = trim($_POST["pest_disease"] ?? '');
    $fieldCondition = trim($_POST["field_condition"] ?? '');
    $suitableForSale = $_POST["suitable_for_sale"] ?? '';
    
    // Validation
    if (empty($surveyRequestId) || empty($cropId) || empty($suitableForSale)) {
        echo json_encode(["success" => false, "message" => "Required fields are missing"]);
        exit;
    }
    
    if (!in_array($suitableForSale, ['YES', 'NO'])) {
        echo json_encode(["success" => false, "message" => "Suitable for sale must be YES or NO"]);
        exit;
    }
    
    // Insert inspection report
    $inspectionId = "INS-" . sprintf("%06d", rand(1, 999999));
    
    $insertStmt = query(
        "INSERT INTO inspections (survey_request_id, crop_id, surveyor_id, survey_verification_id,
            crop_type, crop_condition, growth_stage, crop_quality, land_area, estimated_quantity,
            crop_maturity, expected_harvest_date, pest_disease_observations, field_condition,
            suitable_for_sale, inspection_date, status, report_uploaded)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 'INSPECTION_COMPLETED')",
        [$surveyRequestId, $cropId, $_SESSION["user_id"] ?? 0, $surveyVerificationId,
         $cropType, $cropCondition, $growthStage, $cropQuality, $landArea, $estimatedQuantity,
         $cropMaturity, $expectedHarvest, $pestDisease, $fieldCondition, $suitableForSale]
    );
    
    if ($insertStmt) {
        // Update survey request status
        $updateStmt = query(
            "UPDATE survey_requests SET status = 'COMPLETED', completed_at = NOW() WHERE id = ?",
            [$surveyRequestId]
        );
        
        // Create notification for admin
        $nStmt = query(
            "INSERT INTO notifications (user_id, recipient_role, title, message, type, related_id)
             VALUES (?, 'admin', 'Inspection Report Submitted', ?, 'inspection', ?)",
            [$_SESSION["user_id"] ?? 0,
             "Survey person submitted inspection report for crop: " . $cropId,
             $surveyRequestId]
        );
        
        if ($nStmt) {
            free_result($nStmt);
            closeStmt($nStmt);
        }
        
        if ($updateStmt) {
            echo json_encode(["success" => true, "message" => "Inspection report submitted successfully", "inspection_id": $inspectionId]);
        } else {
            echo json_encode(["success" => false, "message" => "Report submitted but failed to update survey request"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Failed to submit inspection report. " . $conn->error]);
    }
    
    free_result($insertStmt ?? null);
    closeStmt($insertStmt ?? null);
    free_result($updateStmt ?? null);
    closeStmt($updateStmt ?? null);
} else {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method not allowed"]);
}

$conn->close();
?>