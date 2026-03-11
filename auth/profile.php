<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once __DIR__ . '/../config/db.php';

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Profile | PharmaCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/dashboard.css">
    <style>
        body {
            background-color: #f1f5f9;
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 2rem 1rem;
            display: flex;
            justify-content: center;
        }

        .profile-wrapper {
            max-width: 900px;
            width: 100%;
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
            overflow: hidden;
            position: relative;
        }

        /* Banner */
        .profile-banner {
            height: 180px;
            background: linear-gradient(135deg, var(--primary-color) 0%, #044b27 100%);
            position: relative;
            overflow: hidden;
        }
        
        /* Premium Background Pattern */
        .profile-banner::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.05"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');
        }

        .profile-header {
            padding: 0 3rem 2rem 3rem;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: -60px;
            border-bottom: 1px solid #e2e8f0;
            position: relative;
            z-index: 2;
        }

        .profile-avatar-container {
            display: flex;
            align-items: flex-end;
            gap: 1.5rem;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 6px solid white;
            background: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            object-fit: cover;
        }

        .profile-title h2 {
            margin: 0 0 0.25rem 0;
            font-size: 1.8rem;
            color: var(--text-main);
            font-weight: 700;
        }

        .profile-role-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: #dcfce7;
            color: #166534;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .profile-actions {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .profile-body {
            padding: 3rem;
        }

        .section-title {
            font-size: 1.25rem;
            color: var(--text-main);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .section-title i {
            color: var(--primary-color);
            background: #f0fdf4;
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #475569;
        }

        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-group i {
            position: absolute;
            left: 1rem;
            color: #94a3b8;
            transition: color 0.3s;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 2.8rem;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.95rem;
            color: var(--text-main);
            background-color: #f8fafc;
            transition: all 0.3s;
            outline: none;
            box-sizing: border-box;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            background-color: white;
            box-shadow: 0 0 0 4px rgba(11, 122, 66, 0.1);
        }

        .form-control:focus + i, .input-group:focus-within i {
            color: var(--primary-color);
        }

        .form-control:disabled {
            background-color: #f1f5f9;
            color: #64748b;
            cursor: not-allowed;
            border-color: #e2e8f0;
        }

        /* Toggles */
        .toggle-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background: #f8fafc;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            margin-bottom: 1rem;
        }

        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 28px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #cbd5e1;
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        input:checked + .slider {
            background-color: var(--primary-color);
        }

        input:checked + .slider:before {
            transform: translateX(22px);
        }
        
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            .profile-header {
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 1.5rem;
                padding: 0 1.5rem 2rem 1.5rem;
            }
            .profile-avatar-container {
                flex-direction: column;
                align-items: center;
                gap: 1rem;
            }
        }
    </style>
</head>

<body>

    <form class="profile-wrapper" method="GET" action="<?= BASE_URL ?>/index.php">
        
        <!-- Banner -->
        <div class="profile-banner"></div>

        <!-- Header -->
        <div class="profile-header">
            <div class="profile-avatar-container">
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['name']) ?>&background=0b7a42&color=fff&size=200&rounded=true" class="profile-avatar" alt="Profile">
                <div class="profile-title">
                    <h2><?= htmlspecialchars($user['name']) ?></h2>
                    <div class="profile-role-badge">
                        <i class="fas fa-shield-alt"></i> <?= ucfirst($user['role']) ?> Account
                    </div>
                </div>
            </div>
            <div class="profile-actions">
                <a href="<?= BASE_URL ?>/index.php" class="btn btn-secondary" style="border: 2px solid #e2e8f0; background: white; color: #475569; font-weight: 600; padding: 0.6rem 1.25rem; text-decoration: none; border-radius: 8px;"><i class="fas fa-arrow-left"></i> Back</a>
                <button type="submit" class="btn btn-primary" style="font-weight: 600; padding: 0.6rem 1.5rem; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(11, 122, 66, 0.2);"><i class="fas fa-save"></i> Save Changes</button>
            </div>
        </div>

        <!-- Main Body -->
        <div class="profile-body">
            
            <h3 class="section-title"><i class="fas fa-user-circle"></i> Personal Information</h3>
            
            <div class="form-grid" style="margin-bottom: 3rem;">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <div class="input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($user['name']) ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <div class="input-group">
                        <i class="fas fa-envelope"></i>
                        <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <div class="input-group">
                        <i class="fas fa-phone-alt"></i>
                        <input type="tel" class="form-control" placeholder="+1 (555) 000-0000">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Employee / User ID</label>
                    <div class="input-group">
                        <i class="fas fa-id-badge"></i>
                        <input type="text" class="form-control" value="USR-<?= str_pad($user['id'], 6, '0', STR_PAD_LEFT) ?>" disabled>
                    </div>
                </div>
            </div>

            <h3 class="section-title"><i class="fas fa-cog"></i> Account Settings</h3>
            
            <div class="form-grid">
                
                <!-- Security Preferences -->
                <div>
                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label class="form-label">System Role</label>
                        <div class="input-group">
                            <i class="fas fa-user-shield"></i>
                            <input type="text" class="form-control" value="<?= ucfirst($user['role']) ?> Access Level" disabled>
                        </div>
                        <span style="font-size: 0.8rem; color: #64748b; margin-top: 0.25rem;"><i class="fas fa-info-circle"></i> Contact Super Admin to change role.</span>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Joined Date</label>
                        <div class="input-group">
                            <i class="fas fa-calendar-alt"></i>
                            <input type="text" class="form-control" value="<?= date('F j, Y', strtotime($user['created_at'])) ?>" disabled>
                        </div>
                    </div>
                </div>

                <!-- Notification Toggles -->
                <div>
                    <label class="form-label" style="display: block; margin-bottom: 0.5rem;">Preferences</label>
                    
                    <div class="toggle-row">
                        <div>
                            <strong style="color: var(--text-main); font-size: 0.95rem; display: block;">Email Notifications</strong>
                            <span style="color: #64748b; font-size: 0.85rem;">Receive alerts for new orders</span>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="slider"></span>
                        </label>
                    </div>

                    <div class="toggle-row">
                        <div>
                            <strong style="color: var(--text-main); font-size: 0.95rem; display: block;">Low Stock Alerts</strong>
                            <span style="color: #64748b; font-size: 0.85rem;">Notify when inventory is low</span>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>

            </div>

        </div>
    </form>

</body>
</html>