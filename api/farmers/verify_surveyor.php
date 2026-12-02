<?php
/**
 * Farmer Verify Surveyor API Endpoint for Krishi Sangam
 * Farmer marks survey person as verified or failed
 */

// Include database config
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../../includes/functions.php";

// Start session
session_start();

// Check farmer authentication
if (!isset($_SESSION["user_role"]) || $_SESSION["user_role"] !== "farmer") {
    http_response_code(403);
    echo json_encode(["success" => false, "message" => "Access denied. Farmer only."]);
    exit;
}

// Handle POST - farmer marks survey person verification
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $requestId = $_POST["request_id"] ?? 0;
    $verificationStatus = $_POST["verification_status"] ?? '';
    
    if (empty($requestId) || empty($verificationStatus)) {
        echo json_encode(["success" => false, "message" => "Missing required parameters"]);
        exit;
    }
    
    // Update survey request farmer verification status
    $updateStmt = query(
        "UPDATE survey_requests SET farmer_verification_status = ? WHERE id = ?",
        [$verificationStatus, $requestId]
    );
    
    if ($updateStmt && num_rows($updateStmt) > 0) {
        // Create notification
        $nStmt = query(
            "INSERT INTO notifications (user_id, recipient_role, title, message, type, related_id)
             VALUES (?, 'survey_person', 'Farmer Verification', ?, 'inspection', ?)",
            [$user["id"] ?? $_SESSION["user_id"], 
             "Farmer " . ($verificationStatus === "VERIFIED" ? "verified" : "failed to verify") . " you for inspection request: " . $requestId,
             $requestId]
        );
        if ($nStmt) {
            free_result($nStmt);
            closeStmt($nStmt);
        }
        
        echo json_encode(["success" => true, "message" => "Farmer verification " . ($verificationStatus === "VERIFIED" ? "recorded" : "marked as failed")]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to update verification status"]);
    }
    
    free_result($updateStmt ?? null);
    closeStmt($updateStmt ?? null);
} else {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method not allowed"]);
}

$conn->close();
?>