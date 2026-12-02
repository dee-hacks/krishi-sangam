<?php
/**
 * Admin Set Market Price API Endpoint for Krishi Sangam
 * Admin sets the market price in ₹ per KG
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

// Handle POST - set market price
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cropId = $_POST["crop_id"] ?? '';
    $pricePerKg = floatval($_POST["price_per_kg"] ?? 0);
    
    if (empty($cropId)) {
        echo json_encode(["success" => false, "message" => "Crop ID is required"]);
        exit;
    }
    
    if ($pricePerKg <= 0) {
        echo json_encode(["success" => false, "message" => "Price must be greater than zero"]);
        exit;
    }
    
    // Update crop with market price
    $updateStmt = query(
        "UPDATE crops SET market_price = ? WHERE crop_id = ?",
        [$pricePerKg, $cropId]
    );
    
    if ($updateStmt && num_rows($updateStmt) > 0) {
        // Create notification for farmer
        $nStmt = query(
            "INSERT INTO notifications (user_id, recipient_role, title, message, type, related_id)
             VALUES (?, 'farmer', 'Market Price Set', ?, 'price', ?)",
            [$_SESSION["user_id"] ?? 0,
             "Market price of ₹" . number_format($pricePerKg, 2) . " per KG has been set for your crop: " . $cropId,
             $cropId]
        );
        if ($nStmt) {
            free_result($nStmt);
            closeStmt($nStmt);
        }
        
        // Also update marketplace table if exists
        $mStmt = query(
            "INSERT INTO marketplace (crop_id, farmer_id, price_per_kg, is_active, published_at)
             VALUES (?, ?, ?, 1, NOW())
             ON DUPLICATE KEY UPDATE price_per_kg = ?, updated_at = NOW()",
            [$cropId, $_SESSION["user_id"] ?? 0, $pricePerKg, $pricePerKg]
        );
        
        if ($mStmt) {
            free_result($mStmt);
            closeStmt($mStmt);
        }
        
        echo json_encode(["success" => true, "message" => "Market price set successfully", "price": $pricePerKg]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to set market price"]);
    }
    
    free_result($updateStmt ?? null);
    closeStmt($updateStmt ?? null);
} else {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method not allowed"]);
}

$conn->close();
?>