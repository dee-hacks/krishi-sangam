# Krishi Sangam

## Connecting Farmers, Verified Crops and the Market

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)](https://getbootstrap.com/)


## Table of Contents

1. [Project Overview](#project-overview)
2. [Key Features](#key-features)
3. [User Roles & Workflow](#user-roles--workflow)
4. [Tech Stack](#tech-stack)
5. [Project Structure](#project-structure)
6. [Installation & Setup](#installation--setup)
7. [Database Setup](#database-setup)
8. [API Endpoints Reference](#api-endpoints-reference)
9. [Test Credentials](#test-credentials)
10. [Contributing Guidelines](#contributing-guidelines)
11. [License](#license)


## Project Overview

## Key Features

## Tech Stack

## Project Structure

## Installation & Setup

## Database Setup

## API Endpoints Reference

## Test Credentials

## Contributing Guidelines

## License

## Additional Notes

## Screenshots

*(Add screenshots of key pages here)*

| Page | Description |
|------|-------------|
| Homepage | Hero section with how-it-works steps |
| Farmer Dashboard | Overview of registered crops and actions |
| Marketplace | Crop listings with search and filters |
| Admin Dashboard | Crop approval and price setting interface |
| Survey Person Pending | Pending inspection requests list |

### System Requirements

- **PHP:** 8.1+ with mysqli extension
- **MySQL:** 8.0+ with utf8mb4 support
- **Disk Space:** Minimum 100MB (with uploads)
- **RAM:** 256MB+ recommended for Apache/MySQL
- **Browser Support:** Chrome 80+, Firefox 78+, Safari 14+, Edge 80+

### Known Issues / Limitations

1. **Session-based auth** - Stateless API requires re-login per session
2. **No rate limiting** - API endpoints don't have request throttling
3. **File upload validation** - Basic extension/size check only
4. **No email notifications** - Notification system uses database only
5. **Single admin** - No admin hierarchy or delegation

### Future Enhancements

- [ ] Email notification system (SMTP integration)
- [ ] Role-based dashboard customization
- [ ] Mobile application (React Native / Flutter)
- [ ] Advanced search with geolocation
- [ ] Farmer/survey person ratings and reviews
- [ ] Payment integration for marketplace transactions
- [ ] Multi-language support interface
- [ ] CSV/Excel export for reports

This project is licensed under the **MIT License**.

```
MIT License

Copyright (c) 2024 Krishi Sangam

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

### How to Contribute

1. **Fork the Repository**
   ```bash
   git fork https://github.com/your-org/krishi-sangam
   ```

2. **Create a Feature Branch**
   ```bash
   git checkout -b feature/amazing-feature
   ```

3. **Commit Your Changes**
   ```bash
   git commit -m 'Add: some amazing feature'
   # Follow conventional commit format: type(scope): description
   ```

4. **Push to Branch**
   ```bash
   git push origin feature/amazing-feature
   ```

5. **Open a Pull Request**
   - Describe the feature/fix
   - Explain the problem it solves
   - Include screenshots if applicable
   - Reference any related issues

### Development Guidelines

- **Code Style:** Follow PSR-12 (PHP) / Google JavaScript Style
- **Database:** Use prepared statements (already implemented throughout)
- **Security:** Never expose raw SQL; always validate inputs
- **Documentation:** Update README.md for any new features
- **Testing:** Test all user roles after changes
- **Backward Compatibility:** Maintain API endpoint formats

### Branch Naming Conventions

- `feature/...` - New features
- `bugfix/...` - Bug fixes
- `hotfix/...` - Critical production fixes
- `docs/...` - Documentation updates

### Commit Message Format

```
type(scope): description

[optional body]

[optional footer(s)]
```

Types:
- `feat:` New feature
- `fix:` Bug fix
- `docs:` Documentation
- `style:` Formatting, missing semicolons
- `refactor:` Code refactoring
- `test:` Adding missing tests
- `chore:` Maintenance tasks

Use these credentials to test the full workflow after setup:

| Role | Email | Password | Notes |
|------|-------|----------|-------|
| **Admin** | admin@krishi.gov.in | test123 | Full access to all admin functions |
| **Farmer** | farmer1@example.com | test123 | Can register crops after admin verification |
| **Farmer (Rejected)** | farmer2@example.com | test123 | Has REJECTED status - cannot register crops |
| **Survey Person** | surveyor1@example.com | test123 | Can accept inspections and submit reports |

### Workflow Test Steps

1. **Login as Admin** → Access admin dashboard
2. **Approve farmer1's profile** (if needed)
3. **Login as farmer1** → Register a crop
4. **Login as Admin** → Approve the registered crop
5. **Login as farmer1** → Request inspection for the crop
6. **Login as surveyor1** → View pending surveys → Accept a request
7. **Surveyor conducts inspection** → Submit inspection report
8. **Login as Admin** → Set market price
9. **Login as anyone** → View marketplace

### Authentication APIs

| Endpoint | Method | Role | Description |
|----------|--------|------|-------------|
| `/api/auth/register.php` | POST | All | Register new user (farmer/surveyor/admin) |
| `/api/auth/login.php` | POST | All | Login and set session role/user_id |

### Farmer APIs

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/api/farmers/crops.php` | POST | Register a new crop (requires VERIFIED status) |
| `/api/farmers/land.php` | POST | Submit land details |
| `/api/farmers/verify_surveyor.php` | POST | Mark survey person as verified/failed |

### Admin APIs

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/api/admin/approve_crop.php` | POST | Approve a crop for marketplace |
| `/api/admin/reject_crop.php` | POST | Reject a crop |
| `/api/admin/set_price.php` | POST | Set market price (₹/KG) |

### Inspection APIs

| Endpoint | Method | Role | Description |
|----------|--------|------|-------------|
| `/api/inspections/requests.php` | GET | Admin | List pending inspection requests |
| `/api/inspections/requests.php` | POST | Farmer | Request inspection for a crop |
| `/api/inspections/requests.php` | PUT | Admin | Assign survey person to request |
| `/api/inspections/accept.php` | POST | Survey Person | Accept inspection request |
| `/api/inspections/report.php` | POST | Survey Person | Submit inspection report |

### Marketplace APIs

| Endpoint | Method | Role | Description |
|----------|--------|------|-------------|
| `/api/marketplace/list.php` | GET | Public | List all approved, published crops |

### API Response Format

**Success Response:**
```json
{
    "success": true,
    "message": "Operation completed successfully",
    "data": { ... }
}
```

**Error Response:**
```json
{
    "success": false,
    "message": "Error description here"
}
```

**Status Codes:**
- `200` - Success
- `403` - Access denied (wrong role)
- `405` - Method not allowed
- `500` - Server error

### Tables Created by `seed_data.sql`

| Table | Purpose |
|-------|---------|
| `users` | User accounts with roles (email, password hash, role, status) |
| `farmers` | Farmer profiles with verification status and land info |
| `survey_persons` | Survey person profiles with experience and assigned areas |
| `crops` | Registered crops with Crop IDs and status tracking |
| `survey_requests` | Inspection request linking farmers and survey persons |
| `inspections` | Completed inspection reports |
| `marketplace` | Published crops with market prices |
| `crop_images` | Images associated with crops (cover photos) |
| `notifications` | System notifications for all role changes |

### Entity Relationship Summary

```
users (1) → (m) farmers
users (1) → (m) survey_persons
farmers (1) → (m) crops
farmers (1) → (m) survey_requests
survey_requests (1) → (1) inspections
survey_requests (1) → (1) survey_persons (assigned)
crops (1) → (m) crop_images
crops (1) → (1) marketplace (price)
```

### Key Table Structures

**users table:**
- id (INT, AI, PK)
- email (VARCHAR, unique)
- password (VARCHAR, hashed - bcrypt)
- role (ENUM: 'farmer', 'survey_person', 'admin')
- status (ENUM: 'active', 'pending', 'rejected')
- created_at (DATETIME)

**farmers table:**
- id (INT, AI, PK)
- user_id (INT, FK → users.id)
- farmer_id (VARCHAR, e.g., 'FARM-KS-00001')
- name, age, gender, mobile
- address, village, district, state
- verification_status (ENUM: 'PENDING', 'VERIFIED', 'REJECTED')
- created_at (DATETIME)

**crops table:**
- id (INT, AI, PK)
- farmer_id (VARCHAR, FK → farmers.farmer_id)
- crop_id (VARCHAR, e.g., 'CROP-KS-2024-00123')
- crop_name, crop_variety
- land_area_acres, sowing_date, expected_harvest_date
- estimated_quantity, farm_location
- irrigation_type, crop_description, status
- market_price, is_published
- created_at, updated_at

### Prerequisites

- **XAMPP** (Apache + MySQL + PHP) v8.2+ recommended
- **Code Editor** (VS Code, PhpStorm, etc.)
- **Web Browser** (Chrome, Firefox, Edge)

### Step-by-Step Installation

1. **Clone/Download the Project**
   ```bash
   git clone <repository-url>
   # Or download and extract the ZIP file
   ```

2. **Move to Web Server Directory**
   ```bash
   # For XAMPP
   cd d:\xampp\htdocs
   # Or your preferred web root
   mv krishi-sangam/ ./
   ```

3. **Start Services**
   ```bash
   # Start Apache and MySQL from XAMPP Control Panel
   # Or via command line:
   net start Apache2.4
   net start MySQL
   ```

4. **Create Database**
   ```sql
   CREATE DATABASE krishi_sangam CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   USE krishi_sangam;
   ```

5. **Import Seed Data** (Optional - for testing)
   ```bash
   mysql -u root krishi_sangam < d:\krishi-sangam\seed_data.sql
   ```

6. **Configure Database Connection**
   Edit `config/db.php`:
   ```php
   define('DB_HOST', 'localhost');       # Your MySQL host
   define('DB_NAME', 'krishi_sangam');   # Your database name
   define('DB_USER', 'root');            # Your MySQL username
   define('DB_PASS', '');                # Your MySQL password (empty for XAMPP default)
   ```

7. **Verify PHP Configuration**
   - Ensure `extension=mysqli` is enabled in `php.ini`
   - Set `upload_max_filesize` to at least `5M`
   - Set `post_max_size` accordingly

8. **Access the Application**
   Open your web browser and navigate to:
   ```
   http://localhost/krishi-sangam/
   ```

9. **Test Login Credentials**
   Use the seed data credentials (see Test Credentials section below).

```
krishi-sangam/
├── index.php                      # Home page with hero & how-it-works
├── login.php                      # User authentication
├── register.php                   # Public registration page
├── marketplace.php                # Public marketplace listing
├── seed_data.sql                  # Test database data
├── config/
│   └── db.php                     # Database credentials & connection
├── api/
│   ├── auth/
│   │   ├── login.php              # Authentication login API
│   │   └── register.php           # User registration API
│   ├── admin/
│   │   ├── approve_crop.php       # Approve/reject crops
│   │   ├── reject_crop.php        # Crop rejection API
│   │   └── set_price.php          # Set market price
│   ├── farmers/
│   │   ├── crops.php              # Farmer crop registration
│   │   ├── land.php               # Farmer land details
│   │   └── verify_surveyor.php    # Farmer surveyor verification
│   ├── inspections/
│   │   ├── requests.php           # Inspection request CRUD
│   │   ├── accept.php             # Survey accept inspection
│   │   └── report.php             # Submit inspection report
│   └── marketplace/
│       └── list.php               # Public crop listing API
├── admin/
│   ├── dashboard.php              # Admin dashboard
│   └── farmers.php                # Admin farmer management
├── farmer/
│   ├── dashboard.php              # Farmer dashboard
│   ├── land.php                   # Land details page
│   ├── crops/
│   │   └── register.php           # Crop registration page
│   └── request-inspection/
│       └── request.php            # Request inspection page
├── surveyor/
│   ├── dashboard.php              # Surveyor dashboard
│   ├── register.php               # Surveyor registration
│   ├── pending_surveys.php        # Pending inspections
│   └── completed_surveys.php      # Completed reports
├── includes/
│   ├── auth_check.php             # Authentication middleware
│   ├── functions.php              # Utility functions
│   ├── header.php                 # Page header template
│   ├── footer.php                 # Page footer template
│   └── navbar.php                 # Role-aware navigation
├── assets/
│   ├── css/
│   │   └── style.css              # Custom styles (farm-themed)
│   └── js/
│       └── main.js                # Custom JavaScript
└── uploads/
    ├── crops/                     # Uploaded crop images
    ├── farmers/                   # Farmer profile photos
    ├── inspections/               # Inspection report documents
    ├── land-documents/            # Farmer land documents
    └── survey-persons/            # Survey person photos
```

| Layer | Technology |
|-------|------------|
| **Backend** | PHP 8.1+ (native, no framework) |
| **Database** | MySQL 8.0+ |
| **Charset** | utf8mb4 (full Unicode support) |
| **Web Server** | Apache (XAMPP) / Nginx |
| **Frontend** | Bootstrap 5.3, Font Awesome 6 |
| **JavaScript** | Vanilla JS (no libraries beyond Bootstrap) |
| **Authentication** | PHP Sessions with role-based access |
| **API** | RESTful JSON endpoints |
| **File Uploads** | PHP native handling with validation |

---

| Feature | Description |
|---------|-------------|
| **Farmer Registration** | Complete profile registration with land details and verification status |
| **Crop Registration** | Register crops with variety, land area, sowing/harvest dates, and photos |
| **Inspection System** | Farmers request physical inspections; survey persons accept and submit reports |
| **Admin Approval** | Admin approves/rejects crops and sets market prices |
| **Marketplace** | Public-facing platform to browse approved crops with search and filtering |
| **Notification System** | Email/SMS-compatible notifications for all role changes |
| **Role-Based Access** | Three distinct roles: Farmer, Survey Person, Admin |
| **Responsive Design** | Fully responsive UI working on mobile, tablet, and desktop |
| **Indian Language Support** | utf8mb4 charset support for emoji and regional languages |

---

**Krishi Sangam** is a comprehensive PHP-based agricultural platform designed to bridge the gap between farmers, verified survey persons, and the agricultural marketplace. The platform enables end-to-end crop verification, inspection, and marketplace listing with transparent pricing.

Built with simplicity and functionality in mind, Krishi Sangam provides a complete workflow from farmer registration through crop verification to marketplace publishing, all while maintaining clear role-based access and notification systems.

---
---
---
