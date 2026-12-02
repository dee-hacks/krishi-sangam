-- Krishi Sangam Seed Data for Testing
-- Contains sample users with hashed passwords
-- Password for all test accounts: test123

USE krishi_sangam;

-- ============================================================
-- Admin User
-- ============================================================
-- Admin is internally created, not via public registration
INSERT INTO users (email, password, role, status, created_at) VALUES
('admin@krishi.gov.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4K/VerRZ.YMJxRJ1a8W5D6JN6QW336', 'admin', 'active', NOW());

-- Get admin user ID (auto-incremented, assuming it's 1)
SET @admin_id = LAST_INSERT_ID();

-- Admin should have full access - no separate farmer/surveyor profile needed
-- (Admin can access all modules)

-- ==========================================================--
-- Sample Farmer User (for testing the full workflow)
-- ==========================================================--
INSERT INTO users (email, password, role, status, created_at) VALUES
('farmer1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4K/VerRZ.YMJxRJ1a8W5D6JN6QW336', 'farmer', 'active', NOW());

-- Get farmer user ID
SET @farmer_user_id = LAST_INSERT_ID();

-- Generate Farmer ID: FARM-KS-00001
SET @farmer_id = 'FARM-KS-00001';

-- Insert farmer profile (PENDING verification initially)
INSERT INTO farmers (user_id, farmer_id, name, age, gender, mobile, email,
                     address, village, district, state, verification_status, created_at) VALUES
(@farmer_user_id, @farmer_id, 'Rajesh Kumar', 35, 'Male', '9876543210', 'farmer1@example.com',
 '123 Main Street', 'Khanna', 'Ludhiana', 'Punjab', 'PENDING', NOW());

-- Get farmer ID for land insertion
SET @farmer_db_id = LAST_INSERT_ID();

-- Insert land details
INSERT INTO farmer_land (farmer_id, land_location, village, district, state, land_area, ownership_info, supporting_document, created_at) VALUES
(@farmer_db_id, 'Plot No. 15', 'Khanna', 'Ludhiana', 'Punjab', 2.5, 'Owner of the land', NULL, NOW());

-- ==========================================================--
-- Sample Survey Person User (for testing)
-- ==========================================================--
INSERT INTO users (email, password, role, status, created_at) VALUES
('surveyor1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4K/VerRZ.YMJxRJ1a8W5D6JN6QW336', 'survey_person', 'active', NOW());

-- Get survey person user ID
SET @survey_user_id = LAST_INSERT_ID();

-- Generate Surveyor ID: SURV-PER-00001
SET @surveyor_id = 'SURV-PER-00001';

-- Insert survey person profile (PENDING verification)
INSERT INTO survey_persons (user_id, surveyor_id, name, mobile, email,
                            address, district_area, experience, assigned_area, profile_photo, verification_status, created_at) VALUES
(@survey_user_id, @surveyor_id, 'Sunil Singh', '9876501234', 'surveyor1@example.com',
 '45 Station Road', 'Ludhiana', '6 Years', 'Ludhiana Rural', NULL, 'APPROVED', NOW());

-- ==========================================================--
-- Additional test farmer (unverified) for rejection testing
-- ==========================================================--
INSERT INTO users (email, password, role, status, created_at) VALUES
('farmer2@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4K/VerRZ.YMJxRJ1a8W5D6JN6QW336', 'farmer', 'active', NOW());

SET @farmer2_user = LAST_INSERT_ID();
SET @farmer2_id = 'FARM-KS-00002';

INSERT INTO farmers (user_id, farmer_id, name, age, gender, mobile, email,
                     address, village, district, state, verification_status, created_at) VALUES
(@farmer2_user, @farmer2_id, 'Sunita Devi', 28, 'Female', '8765432109', 'farmer2@example.com',
 '456 Farm Road', 'Village X', 'Amritsar', 'Punjab', 'REJECTED', NOW());

-- Insert land for rejected farmer
INSERT INTO farmer_land (farmer_id, land_location, village, district, state, land_area, ownership_info, supporting_document, created_at) VALUES
(@farmer2_id, 'Plot No. 8', 'Village X', 'Amritsar', 'Punjab', 1.2, 'Lease holder', NULL, NOW());