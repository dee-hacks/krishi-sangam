<?php
/**
 * Public Marketplace Page for Krishi Sangam
 * 
 * Shows only approved and published crops
 */

// No authentication required - public page
$pageTitle = "Krishi Sangam - Marketplace";
?>
<?php include __DIR__ . "/includes/header.php"; ?>

<main class="py-8">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-between align-items-center mb-4">
                    <h2>Krishi Sangam Marketplace</h2>
                    <a href="/krishi-sangam/admin/dashboard.php" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-2"></i>Admin
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Search/Filter Area -->
        <div class="row mb-4">
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search me-2"></i></span>
                    <input type="text" class="form-control" id="cropSearch" placeholder="Search crops...">
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-3">
                <select class="form-select" id="qualityFilter">
                    <option value="">All Qualities</option>
                    <option value="Excellent">Excellent</option>
                    <option value="Very Good">Very Good</option>
                    <option value="Good">Good</option>
                    <option value="Fair">Fair</option>
                    <option value="Poor">Poor</option>
                </select>
            </div>
            <div class="col-md-6 col-lg-3 mb-3">
                <select class="form-select" id="priceFilter">
                    <option value="">All Prices</option>
                    <option value="under100">Under ₹100/KG</option>
                    <option value="100-500">₹100-500/KG</option>
                    <option value="above500">Above ₹500/KG</option>
                </select>
            </div>
        </div>
        
        <!-- Crops Grid -->
        <div class="row" id="cropsGrid">
            <!-- Crops will be loaded by JavaScript -->
            <div class="col-12 text-center small opacity-75">
                <p>Loading crops...</p>
            </div>
        </div>
    </div>
</main>

<script>
// Fetch and display marketplace crops
document.addEventListener('DOMContentLoaded', function() {
    fetch('/krishi-sangam/api/marketplace/list.php')
        .then(response => response.json())
        .then(data => {
            const grid = document.getElementById('cropsGrid');
            if (data.success && data.crops.length > 0) {
                grid.innerHTML = '';
                data.crops.forEach(crop => {
                    const card = document.createElement('div');
                    card.className = 'col-md-6 col-lg-4 mb-4';
                    card.innerHTML = `
                        <div class="card h-100">
                            <!-- Crop Image -->
                            <div class="card-img-wrapper" style="height: 200px; background: #f8f9fa;">
                                <img src="/krishi-sangam/uploads/crops/${crop.is_cover ? crop.image_path : 'default.jpg'}" 
                                     class="card-img-top" style="height: 180px; object-fit: cover; width: 100%;">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">${crop.crop_name} ${crop.crop_variety ? '(' + crop.crop_variety + ')' : ''}</h5>
                                <p class="card-text small opacity-75">${crop.farmer_name}</p>
                                <p class="card-text">
                                    <strong>Price:</strong> ₹${crop.price_per_kg.toFixed(2)} / KG
                                </p>
                                <p class="card-text">
                                    <strong>Quantity:</strong> ${crop.estimated_quantity.toFixed(0)} kg
                                </p>
                                <p class="card-text">
                                    <strong>Location:</strong> ${crop.village}, ${crop.district}
                                </p>
                                <small class="text-muted">Harvest: ${crop.expected_harvest_date ? new Date(crop.expected_harvest_date).toLocaleDateString() : 'N/A'}</small>
                            </div>
                            <div class="card-footer bg-transparent">
                                <small class="text-muted">Crop ID: ${crop.crop_id}</small>
                            </div>
                        </div>
                    `;
                    grid.appendChild(card);
                });
            } else {
                grid.innerHTML = `<div class="col-12 text-center small opacity-75">No crops available in marketplace yet.</div>`;
            }
        })
        .catch(error => {
            console.error('Error fetching crops:', error);
            document.getElementById('cropsGrid').innerHTML = '<div class="col-12 text-center text-danger">Error loading crops.</div>';
        });
});

// Live search
document.getElementById('cropSearch').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        const title = card.querySelector('.card-title')?.innerText.toLowerCase() || '';
        card.style.display = title.includes(searchTerm) ? '' : 'none';
    });
});
</script>