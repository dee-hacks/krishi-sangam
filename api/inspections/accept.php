<?php
/**
 * Accept Survey API Endpoint for Krishi Sangam
 * Survey person accepts an inspection request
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

// Handle POST - survey person accepts inspection request
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $requestId = $_POST["request_id"] ?? '';
    $surveyVerificationId = $_POST["survey_verification_id"] ?? '';
    
    if (empty($requestId) || empty($surveyVerificationId)) {
        echo json_encode(["success" => false, "message" => "Missing required parameters"]);
        exit;
    }
    
    // Update survey request status to ACCEPTED
    $updateStmt = query(
        "UPDATE survey_requests SET status = 'ACCEPTED', accepted_at = NOW() WHERE id = ? AND surveyor_id IS NULL",
        [$requestId]
    );
    
    if ($updateStmt && num_rows($updateStmt) > 0) {
        // Generate unique Survey Verification ID (already passed, but could regenerate if needed)
        // The survey verification ID is already generated when request was created
        
        // Create notifications
        // Get request details for notification
        $stmt = query("SELECT crop_id, farmer_id FROM survey_requests WHERE id = ?", [$requestId]);
        $request = fetch_assoc($stmt);
        free_result($stmt);
        closeStmt($stmt);
        
        // Notify farmer
        $nStmt1 = query(
            "INSERT INTO notifications (user_id, recipient_role, title, message, type, related_id)
             VALUES (?, 'farmer', 'Survey Person Assigned', ?, 'inspection', ?)",
            [$request["farmer_id"], 
             "Survey person has been assigned to inspect your crop: " . $request["crop_id"],
             $requestId]
        );
        
        // Notify admin
        $nStmt2 = query(
            "INSERT INTO notifications (user_id, recipient_role, title, message, type, related_id)
             VALUES (?, 'admin', 'Survey Accepted', ?, 'inspection', ?)",
            [$_SESSION["user_id"], 
             "Survey person accepted inspection request: " . $requestId,
             $requestId]
        );
        
        if ($nStmt1 && $nStmt2) {
            free_result($nStmt1);
            closeStmt($nStmt1);
            free_result($nStmt2);
            closeStmt($nStmt2);
        }
        
        echo json_encode(["success" => true, "message" => "Survey accepted", "survey_verification_id": $surveyVerificationId]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to accept survey or request already accepted"]);
    }
} else {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method not allowed"]);
}

$conn->close();
?>