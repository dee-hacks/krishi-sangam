<?php
/**
 * Home Page for Krishi Sangam
 * 
 * Hero section with how-it-works, and call-to-action buttons
 */
$pageTitle = "Krishi Sangam - Connecting Farmers, Verified Crops and the Market";
?>
<?php include __DIR__ . "/includes/header.php"; ?>
<!-- Hero Section -->
<section class="hero-section bg-primary-gradient text-white py-8">
    <div class="container">
        <div class="row align-items-center min-vh-60">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h1 class="display-4 mb-3">
                    <i class="fas fa-leaf me-3 fw-normal"></i>Krishi Sangam
                </h1>
                <p class="lead mb-4">
                    Connecting Farmers, Verified Crops and the Market.
                </p>
                <p class="opacity-75 mb-5">
                    A platform that bridges the gap between farmers, verified survey persons,
                    and the agricultural marketplace for better crop pricing and verification.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="/krishi-sangam/farmer/register.php" class="btn btn-light btn-lg px-4 py-3">
                        <i class="fas fa-user-plus me-2"></i>Register as Farmer
                    </a>
                    <a href="/krishi-sangam/surveyor/register.php" class="btn btn-outline-light btn-lg px-4 py-3">
                        <i class="fas fa-user-tie me-2"></i>Register as Survey Person
                    </a>
                    <a href="/krishi-sangam/marketplace.php" class="btn btn-primary btn-lg px-4 py-3">
                        <i class="fas fa-shopping-basket me-2"></i>View Marketplace
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-lg-end d-none d-lg-block">
                <div class="hero-image-wrapper">
                    <img src="/krishi-sangam/assets/img/farmer-field.jpg" alt="Farmer with crops" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- How It Works Section -->
<section class="py-8">
    <div class="container">
        <div class="text-center mb-8">
            <h2 class="section-title fw-bold mb-3">How It Works</h2>
            <p class="opacity-75 max-w-75 mx-auto">A simple 5-step process from registration to marketplace</p>
        </div>
        <div class="row">
            <div class="col-md-4 text-center">
                <div class="work-step bg-white rounded py-5 px-3 mb-4">
                    <div class="step-number bg-primary-gradient text-white rounded-circle w-20 h-20 mx-auto mb-3">
                        <i class="fas fa-user-friends fs-1"></i>
                    </div>
                    <h5>Register</h5>
                    <p class="small opacity-75">Create your farmer or surveyor profile</p>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="work-step bg-white rounded py-5 px-3 mb-4">
                    <div class="step-number bg-primary-gradient text-white rounded-circle w-20 h-20 mx-auto mb-3">
                        <i class="fas fa-poll-measuring fs-1"></i>
                    </div>
                    <h5>Register Crop</h5>
                    <p class="small opacity-75">Submit your crop details and photos</p>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="work-step bg-white rounded py-5 px-3 mb-4">
                    <div class="step-number bg-primary-gradient text-white rounded-circle w-20 h-20 mx-auto mb-3">
                        <i class="fas fa-search-dollar fs-1"></i>
                    </div>
                    <h5>Physical Inspection</h5>
                    <p class="small opacity-75">Survey person verifies and inspects</p>
                </div>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-md-4 text-center">
                <div class="work-step bg-white rounded py-5 px-3">
                    <div class="step-number bg-primary-gradient text-white rounded-circle w-20 h-20 mx-auto mb-3">
                        <i class="fas fa-gavel fs-1"></i>
                    </div>
                    <h5>Admin Approval</h5>
                    <p class="small opacity-75">Admin reviews and approves</p>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="work-step bg-white rounded py-5 px-3">
                    <div class="step-number bg-primary-gradient text-white rounded-circle w-20 h-20 mx-auto mb-3">
                        <i class="fas fa-dollar-sign fs-1"></i>
                    </div>
                    <h5>Market Price</h5>
                    <p class="small opacity-75">Admin sets market price</p>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="work-step bg-white rounded py-5 px-3">
                    <div class="step-number bg-primary-gradient text-white rounded-circle w-20 h-20 mx-auto mb-3">
                        <i class="fas fa-share me-2"></i>
                    </div>
                    <h5>Marketplace</h5>
                    <p class="small opacity-75">Crop appears in marketplace</p>
                </div>
            </div>
        </div>
    </div>
</section>

