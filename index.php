<?php require_once __DIR__ . '/includes/header.php'; ?>

<div class="hero">
    <div class="hero-content">
        <h1>გემრიელი საკვები<br><span>თქვენს კართან</span></h1>
        <p>შეუკვეთეთ საყვარელი კერძები საუკეთესო რესტორნებიდან</p>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="user/restaurants.php" class="hero-btn">
                <i class="fas fa-arrow-right"></i> დაწყება
            </a>
        <?php else: ?>
            <a href="auth/register.php" class="hero-btn">
                <i class="fas fa-user-plus"></i> რეგისტრაცია
            </a>
            <a href="auth/login.php" class="hero-btn secondary">
                <i class="fas fa-sign-in-alt"></i> შესვლა
            </a>
        <?php endif; ?>
    </div>
    <div class="hero-image">
        <i class="fas fa-pizza-slice"></i>
        <i class="fas fa-hamburger"></i>
        <i class="fas fa-coffee"></i>
    </div>
</div>

<div class="features-section">
    <h2 class="section-title">როგორ მუშაობს</h2>
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-store"></i></div>
            <h3>აირჩიე რესტორანი</h3>
            <p>დაათვალიერე მენიუ სხვადასხვა რესტორნიდან</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-shopping-bag"></i></div>
            <h3>დაამატე კალათაში</h3>
            <p>შეარჩიე კერძები და დაამატე კალათაში</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-credit-card"></i></div>
            <h3>გადაიხადე</h3>
            <p>გააფორმე შეკვეთა უსაფრთხოდ</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-motorcycle"></i></div>
            <h3>მიიღე შეკვეთა</h3>
            <p>კურიერი მოგიტანს მითითებულ მისამართზე</p>
        </div>
    </div>
</div>

<div class="stats-section">
    <div class="stat-card">
        <span class="stat-number">15+</span>
        <span class="stat-label">რესტორანი</span>
    </div>
    <div class="stat-card">
        <span class="stat-number">100+</span>
        <span class="stat-label">კერძი</span>
    </div>
    <div class="stat-card">
        <span class="stat-number">1000+</span>
        <span class="stat-label">მომხმარებელი</span>
    </div>
    <div class="stat-card">
        <span class="stat-number">5000+</span>
        <span class="stat-label">შეკვეთა</span>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
