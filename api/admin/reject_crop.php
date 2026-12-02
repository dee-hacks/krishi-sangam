<?php
/**
 * Admin Reject Crop API Endpoint for Krishi Sangam
 * Admin rejects a crop from marketplace
 */

// Include database config
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../../includes/functions.php";

// Set base URL
$base = (isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] === "on" ? "https" : "http") .
        "://" . $_SERVER["HTTP_HOST"] . "/krishi-sangam";

// Start session
session_start();

// Check admin authentication
if (!isset($_SESSION["user_role"]) || $_SESSION["user_role"] !== "admin") {
    http_response_code(403);
    echo json_encode(["success" => false, "message" => "Access denied. Admin only."]);
    exit;
}

// Handle POST - reject crop
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cropId = $_POST["crop_id"] ?? '';
    
    if (empty($cropId)) {
        echo json_encode(["success" => false, "message" => "Crop ID is required"]);
        exit;
    }
    
    // Update crop status to REJECTED
    $updateStmt = query(
        "UPDATE crops SET status = 'REJECTED', updated_at = NOW() WHERE crop_id = ?",
        [$cropId]
    );
    
    if ($updateStmt && num_rows($updateStmt) > 0) {
        // Create notification for farmer
        $nStmt = query(
            "INSERT INTO notifications (user_id, recipient_role, title, message, type, related_id)
             VALUES (?, 'farmer', 'Crop Rejected', ?, 'approval', ?)",
            [$_SESSION["user_id"] ?? 0,
             "Your crop has been rejected by admin. Please review and re-register if needed.",
             $cropId]
        );
        if ($nStmt) {
            free_result($nStmt);
            closeStmt($nStmt);
        }
        
        echo json_encode(["success" => true, "message" => "Crop rejected successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Crop not found or already rejected"]);
    }
    
    free_result($updateStmt ?? null);
    closeStmt($updateStmt ?? null);
} else {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method not allowed"]);
}

$conn->close();
?>