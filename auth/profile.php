<?php
require_once '../includes/db.php';
require_once 'auth_check.php';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/alerts.php';

// Get user data
$stmt = $pdo->prepare("SELECT username, role, last_login FROM users WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">My Profile</h4>
        </div>
        <div class="card-body">
            <p><strong>Username:</strong> <?= htmlspecialchars($user['username']) ?></p>
            <p><strong>Role:</strong> <?= htmlspecialchars($user['role']) ?></p>
            <p><strong>Last Login:</strong> <?= $user['last_login'] ? $user['last_login'] : 'No login record' ?></p>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
