<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

include __DIR__ . '/includes/header.php';
?>

<div style="padding: 1rem;">
    <!-- About Us Section -->
    <div id="about-us" style="background: white; border-radius: 16px; padding: 3rem; margin-bottom: 2rem; display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid var(--border-color);">
        <div>
            <h2 style="font-size: 2rem; color: var(--primary-color); margin-bottom: 1rem; font-weight: 700;">Who We Are</h2>
            <p style="color: var(--text-muted); line-height: 1.7; margin-bottom: 1.5rem; font-size: 1.05rem;">
                At PharmaCare, we are dedicated to providing accessible, high-quality healthcare solutions. Started by a group of passionate medical professionals, we believe that everyone deserves reliable and fast access to their essential medicines.
            </p>
            <p style="color: var(--text-muted); line-height: 1.7; margin-bottom: 1.5rem; font-size: 1.05rem;">
                With over a decade of experience in the pharmaceutical industry, we've built a robust network ensuring authentic products directly from manufacturers to your doorstep, within 24 hours.
            </p>
            <div style="display: flex; gap: 2rem; margin-top: 2rem;">
                <div>
                    <h3 style="color: var(--primary-color); font-size: 1.8rem; margin-bottom: 0.2rem;">1M+</h3>
                    <div style="color: var(--text-muted); font-size: 0.9rem; font-weight: 600;">Happy Customers</div>
                </div>
                <div>
                    <h3 style="color: var(--primary-color); font-size: 1.8rem; margin-bottom: 0.2rem;">500+</h3>
                    <div style="color: var(--text-muted); font-size: 0.9rem; font-weight: 600;">Partner Doctors</div>
                </div>
                <div>
                    <h3 style="color: var(--primary-color); font-size: 1.8rem; margin-bottom: 0.2rem;">100%</h3>
                    <div style="color: var(--text-muted); font-size: 0.9rem; font-weight: 600;">Genuine Meds</div>
                </div>
            </div>
        </div>
        <div style="position: relative;">
            <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&q=80&w=800" alt="Pharmacy Care" style="width: 100%; border-radius: 16px; box-shadow: 0 15px 30px rgba(0,0,0,0.1);">
            <div style="position: absolute; bottom: -20px; left: -20px; background: var(--accent-yellow); padding: 1.5rem; border-radius: 16px; box-shadow: 0 10px 20px rgba(0,0,0,0.1);">
                <i class="fas fa-heartbeat" style="font-size: 2rem; color: var(--primary-color); margin-bottom: 0.5rem;"></i>
                <div style="font-weight: 700; color: var(--text-main);">Trusted Care</div>
                <div style="font-size: 0.85rem; color: var(--text-main); opacity: 0.8;">Since 2012</div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
