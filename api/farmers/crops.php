<?php
/**
 * Farmer Crops API Endpoint for Krishi Sangam
 * Handles crop registration with Crop ID generation
 */

// Include database config
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../../includes/functions.php";

// Set base URL
$base = (isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] === "on" ? "https" : "http") .
        "://" . $_SERVER["HTTP_HOST"] . "/krishi-sangam";

// Start session
session_start();

// Check farmer authentication and verification
if (!isset($_SESSION["user_role"]) || $_SESSION["user_role"] !== "farmer") {
    http_response_code(403);
    echo json_encode(["success" => false, "message" => "Access denied. Farmer only."]);
    exit;
}

// Check verification status
$userId = $_SESSION["user_id"] ?? 0;
$fStmt = query("SELECT verification_status FROM farmers WHERE user_id = ?", [$userId]);
$fUser = fetch_assoc($fStmt);
free_result($fStmt);
closeStmt($fStmt);

if ($fUser["verification_status"] !== "VERIFIED") {
    echo json_encode(["success" => false, "message" => "Your profile must be VERIFIED by admin before registering crops."]);
    exit;
}

// Handle POST request - register crop
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cropName = trim($_POST["crop_name"] ?? "");
    $cropVariety = trim($_POST["crop_variety"] ?? "");
    $landArea = floatval($_POST["land_area_acres"] ?? 0);
    $sowingDate = trim($_POST["sowing_date"] ?? "");
    $expectedHarvest = trim($_POST["expected_harvest"] ?? "");
    $estimatedQuantity = floatval($_POST["estimated_quantity"] ?? 0);
    $farmLocation = trim($_POST["farm_location"] ?? "");
    $irrigationType = trim($_POST["irrigation_type"] ?? "");
    $cropDescription = trim($_POST["crop_description"] ?? "");
    
    // Validation
    if (empty($cropName)) {
        echo json_encode(["success" => false, "message" => "Crop name is required"]);
        exit;
    }
    
    if (empty($sowingDate) || empty($expectedHarvest)) {
        echo json_encode(["success" => false, "message" => "Sowing and harvest dates are required"]);
        exit;
    }
    
    // Generate Crop ID: CROP-KS-YYYY-XXXXX
    $year = date('Y');
    $cropId = generateCropId($conn, $year);
    
    // Get farmer_id
    $fIdStmt = query("SELECT farmer_id FROM farmers WHERE user_id = ?", [$userId]);
    $fIdUser = fetch_assoc($fIdStmt);
    free_result($fIdStmt);
    closeStmt($fIdStmt);
    
    $farmerId = $fIdUser["farmer_id"] ?? "";
    
    // Insert into crops table
    $finalStmt = query(
        "INSERT INTO crops (farmer_id, crop_id, crop_name, crop_variety, land_area_acres, sowing_date, 
            expected_harvest_date, estimated_quantity, farm_location, irrigation_type, crop_description, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'REGISTERED')",
        [$farmerId, $cropId, $cropName, $cropVariety, $landArea, $sowingDate, 
         $expectedHarvest, $estimatedQuantity, $farmLocation, $irrigationType, $cropDescription]
    );
    
    if ($finalStmt) {
        // Create notification for admin
        $nStmt = query(
            "INSERT INTO notifications (user_id, recipient_role, title, message, type, related_id)
             VALUES (?, 'admin', 'New Crop Registration', ?, 'crop', ?)",
            [$userId, 
             "New crop registered by farmer: " . $cropName,
             $cropId]
        );
        if ($nStmt) {
            free_result($nStmt);
            closeStmt($nStmt);
        }
        
        echo json_encode(["success" => true, "message" => "Crop registered successfully", "crop_id" => $cropId]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to register crop."]);
    }
    
    free_result($fStmt);
    closeStmt($fStmt);
} else {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method not allowed"]);
}

$conn->close();