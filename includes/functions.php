<?php
/**
 * Common Functions for Krishi Sangam
 * 
 * @author Full-Stack Development
 * @version 1.0
 */
// Session start must be called before using session functions
// This file assumes session_start() has already been called
// Upload file helper
// Returns array with success, path, filename, message
function uploadFile($file, $targetDir, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'pdf'], $maxSize = 5 * 1024 * 1024) {
    $result = ['success' => false, 'path' => null, 'filename' => null, 'message' => ''];
    if (!$file['name']) {
        $result['message'] = 'No file uploaded';
        return $result;
    }
    // Validate file type
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedTypes)) {
        $result['message'] = "Invalid file type. Allowed: " . implode(', ', $allowedTypes);
        return $result;
    }
    // Validate file size
    if ($file['size'] > $maxSize) {
        $result['message'] = "File too large. Max size: " . number_format($maxSize / 1024 / 1024, 2) . "MB";
        return $result;
    }
    // Generate unique filename
    $filename = uniqid() . '.' . $ext;
    $targetPath = $targetDir . $filename;
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        $result['success'] = true;
        $result['path'] = $targetPath;
        $result['filename'] = $filename;
        return $result;
    } else {
        $result['message'] = 'Failed to move uploaded file';
        return $result;
    }
}
// Generate unique filename for images
function generateImageFilename($ext = 'jpg') {
    return uniqid() . '.' . $ext;
}
// Format Indian Rupees
function formatRupees($amount) {
    // Format as ₹XX.XX / KG
    return '₹' . number_format($amount, 2) . ' / KG';
}
// ID Generation Functions
// Generate Farmer ID: FARM-KS-XXXXX
function generateFarmerId($conn) {
    do {
        $num = sprintf("%05d", rand(1, 99999));
        $id = "FARM-KS-$num";
        // Check uniqueness (will be connected if $conn available)
        // This is a basic pattern - full check requires DB connection
        return $id;
    } while (true);
}
// Generate Surveyor ID: SURV-PER-XXXXX
function generateSurveyorId($conn) {
    do {
        $num = sprintf("%05d", rand(1, 99999));
        $id = "SURV-PER-$num";
        return $id;
    } while (true);
}
// Generate Crop ID: CROP-KS-YYYY-XXXXX
function generateCropId($conn, $year = null) {
    $year = $year ?: date('Y');
    do {
        $num = sprintf("%05d", rand(1, 99999));
        $id = "CROP-KS-$year-$num";
        return $id;
    } while (true);
}
// Generate Survey Verification ID: SURV-KS-XXXXX (6 random digits)
function generateSurveyVerificationId() {
    return "SURV-KS-" . sprintf("%06d", rand(1, 999999));
}
// Format date for display
function formatDate($dateStr, $format = 'd M, Y') {
    if (!$dateStr) return '';
    $date = strtotime($dateStr);
    return $date ? date($format, $date) : '';
}
// Truncate text
function truncateText($text, $length = 100) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}
