<?php
/**
 * Marketplace API Endpoint for Krishi Sangam
 * Public endpoint - shows approved and published crops
 */

// Include database config
require_once __DIR__ . "/../../config/db.php";

// Set base URL (not really needed for this endpoint but kept for consistency)
$base = (isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] === "on" ? "https" : "http") .
        "://" . $_SERVER["HTTP_HOST"] . "/krishi-sangam";

// Start session (not required for public page, but keeping consistency)
session_start();

// Handle GET - get marketplace crops
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Get approved and published crops with full information
    $stmt = $conn->query("
        SELECT c.id, c.crop_id, c.crop_name, c.crop_variety, c.land_area_acres, c.estimated_quantity,
               c.sowing_date, c.expected_harvest_date, c.market_price, c.status,
               f.farmer_id, f.name as farmer_name, f.village, f.district, f.state,
               u.email as farmer_email,
               m.price_per_kg, m.is_active as marketplace_active,
               GROUP_CONCAT(DISTINCT i.image_path) as image_paths
        FROM crops c
        JOIN farmers f ON c.farmer_id = f.farmer_id
        JOIN users u ON f.user_id = u.id
        LEFT JOIN marketplace m ON c.crop_id = m.crop_id
        LEFT JOIN crop_images i ON c.id = i.crop_id AND i.is_cover = 1
        WHERE c.status = 'APPROVED' AND c.is_published = 1
        GROUP BY c.id
        ORDER BY c.market_price DESC
    ");
    
    $crops = [];
    while ($row = $stmt->fetch_assoc()) {
        // Get first image path
        $imagePaths = explode(',', $row['image_paths']);
        $coverImage = !empty($imagePaths[0]) ? $imagePaths[0] : 'default.jpg';
        
        $crops[] = [
            'id' => $row['id'],
            'crop_id' => $row['crop_id'],
            'crop_name' => $row['crop_name'],
            'crop_variety' => $row['crop_variety'] ?? '',
            'farmer_name' => $row['farmer_name'],
            'village' => $row['village'] ?? '',
            'district' => $row['district'] ?? '',
            'state' => $row['state'] ?? '',
            'land_area_acres' => $row['land_area_acres'],
            'estimated_quantity' => $row['estimated_quantity'] ?? 0,
            'sowing_date' => $row['sowing_date'] ?? '',
            'expected_harvest_date' => $row['expected_harvest_date'] ?? '',
            'market_price' => floatval($row['market_price'] ?? 0),
            'status' => $row['status'],
            'farmer_email' => $row['farmer_email'] ?? '',
            'price_per_kg' => floatval($row['price_per_kg'] ?? 0),
            'is_published' => $row['is_published'],
            'cover_image' => $coverImage,
        ];
    }
    
    echo json_encode(["success" => true, "crops" => $crops]);
    $stmt->close();
    $conn->close();
} else {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method not allowed"]);
}
?>