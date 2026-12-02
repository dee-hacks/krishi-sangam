<?php
/**
 * Inspection Requests API Endpoint for Krishi Sangam
 * Handles farmer inspection requests and admin assignment
 */

// Include database config
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../../includes/functions.php";

// Set base URL
$base = (isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] === "on" ? "https" : "http") .
        "://" . $_SERVER["HTTP_HOST"] . "/krishi-sangam";

// Start session
session_start();

// Check authentication
if (!isset($_SESSION["user_role"])) {
    http_response_code(403);
    echo json_encode(["success" => false, "message" => "Access denied."]);
    exit;
}

// Handle GET - get pending inspection requests (admin only)
if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "admin") {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Get pending inspection requests with crop and farmer details
    $stmt = $conn->query("
        SELECT sr.id, sr.crop_id, sr.farmer_id, sr.surveyor_id, sr.survey_verification_id,
               sr.status, sr.farmer_verification_status,
               c.crop_name, c.crop_variety, f.farmer_id, f.name as farmer_name,
               f.farmer_id as farmer_farmer_id,
               u.email as farmer_email
        FROM survey_requests sr
        JOIN crops c ON sr.crop_id = c.crop_id
        JOIN farmers f ON sr.farmer_id = f.user_id
        JOIN users u ON f.user_id = u.id
        WHERE sr.status = 'PENDING'
        ORDER BY sr.requested_at DESC
    ");
    
    $requests = [];
    while ($row = $stmt->fetch_assoc()) {
        $requests[] = $row;
    }
    
    echo json_encode(["success" => true, "requests" => $requests]);
    $stmt->close();
    $conn->close();
    exit;
}

// Handle POST - farmer requests inspection
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "farmer") {
    $cropId = $_POST["crop_id"] ?? '';
    
    if (empty($cropId)) {
        echo json_encode(["success" => false, "message" => "Crop ID is required"]);
        exit;
    }
    
    // Check if request already exists
    $stmt = query("SELECT id FROM survey_requests WHERE crop_id = ? AND farmer_id IN (SELECT farmer_id FROM farmers WHERE user_id = ?)", [$cropId, $_SESSION["user_id"]]);
    
    if (num_rows($stmt) > 0) {
        free_result($stmt);
        closeStmt($stmt);
        echo json_encode(["success" => false, "message" => "Inspection request already exists for this crop"]);
    } else {
        // Get farmer_id
        $fStmt = query("SELECT farmer_id FROM farmers WHERE user_id = ?", [$user["id"] ?? $_SESSION["user_id"]]);
        $fUser = fetch_assoc($fStmt);
        free_result($fStmt);
        closeStmt($fStmt);
        
        $farmerId = $fUser["farmer_id"] ?? '';
        
        // Create inspection request
        $surveyVerId = "SURV-KS-" . sprintf("%06d", rand(1, 999999));
        
        $insertStmt = query(
            "INSERT INTO survey_requests (crop_id, farmer_id, surveyor_id, survey_verification_id, status, farmer_verification_status)
             VALUES (?, ?, NULL, ?, 'PENDING', 'NONE')",
            [$cropId, $farmerId, $surveyVerId]
        );
        
        if ($insertStmt) {
            // Create notification for admin
            $nStmt = query(
                "INSERT INTO notifications (user_id, recipient_role, title, message, type, related_id)
                 VALUES (?, 'admin', 'New Inspection Request', ?, 'inspection', ?)",
                [$user["id"] ?? $_SESSION["user_id"], 
                 "Farmer requested inspection for crop: " . $cropId,
                 $surveyVerId]
            );
            if ($nStmt) {
                free_result($nStmt);
                closeStmt($nStmt);
            }
            
            echo json_encode(["success" => true, "message" => "Inspection request created", "survey_verification_id": $surveyVerId]);
        } else {
            echo json_encode(["success" => false, "message" => "Failed to create inspection request"]);
        }
    }
    
    free_result($stmt);
    closeStmt($stmt);
}

// Handle PUT - admin assigns survey person
if ($_SERVER["REQUEST_METHOD"] === "PUT" && isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "admin") {
    $requestId = $_POST["request_id"] ?? '';
    $surveyorId = $_POST["surveyor_id"] ?? '';
    
    if (empty($requestId) || empty($surveyorId)) {
        echo json_encode(["success" => false, "message" => "Missing required parameters"]);
        exit;
    }
    
    // Update survey request with assigned surveyor
    $updateStmt = query(
        "UPDATE survey_requests SET surveyor_id = ?, status = 'ASSIGNED', assigned_at = NOW() WHERE id = ?",
        [$surveyorId, $requestId]
    );
    
    if ($updateStmt && num_rows($updateStmt) > 0) {
        // Create notification for survey person
        $nStmt = query(
            "INSERT INTO notifications (user_id, recipient_role, title, message, type, related_id)
             VALUES (?, 'survey_person', 'New Inspection Assignment', ?, 'inspection', ?)",
            [$surveyorId, 
             "You have been assigned a new crop inspection request",
             $requestId]
        );
        if ($nStmt) {
            free_result($nStmt);
            closeStmt($nStmt);
        }
        
        echo json_encode(["success" => true, "message" => "Survey person assigned successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to assign survey person or request not found"]);
    }
}

$conn->close();
?>