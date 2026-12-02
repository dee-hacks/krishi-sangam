<?php
// Navigation module - role-aware navigation
// This is included from header.php within the navbar collapse div
$user = current_user();
$role = $user["role"] ?? "";
?>
<ul class="navbar-nav ms-auto">
    <!-- Auth navigation (shown when not logged in) -->
    <?php if (!$user || !$is_logged_in()): ?>
        <li class="nav-item">
            <a class="nav-link" href="/krishi-sangam/login.php">Login</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/krishi-sangam/register.php">Register</a>
        </li>
    <?php else: ?>
        <!-- Role-specific dashboard links -->
        <?php if in_array($role, ["farmer", "admin"]): ?>
            <li class="nav-item">
                <a class="nav-link" href="/krishi-sangam/farmer/dashboard.php">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a>
            </li>
        <?php endif; ?>
        <?php if in_array($role, ["survey_person", "admin"]): ?>
            <li class="nav-item">
                <a class="nav-link" href="/krishi-sangam/surveyor/dashboard.php">
                    <i class="fas fa-chart-bar me-2"></i>Dashboard
                </a>
            </li>
        <?php endif; ?>
        <?php if $role === "admin": ?>
            <li class="nav-item">
                <a class="nav-link" href="/krishi-sangam/admin/dashboard.php">
                    <i class="fas fa-tasks me-2"></i>Admin Dashboard
                </a>
            </li>
        <?php endif; ?>
        <li class="nav-item">
            <a class="nav-link" href="/krishi-sangam/marketplace.php">
                <i class="fas fa-shopping-basket me-2"></i>Marketplace
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/krishi-sangam/logout.php">
                <i class="fas fa-sign-out-alt me-2"></i>Logout
            </a>
        </li>
    <?php endif; ?>
</ul>

