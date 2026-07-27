<?php
session_start();
require_once '../includes/db.php';

/* =======================
   HANDLE LOGIN
======================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $_SESSION['error'] = "Please enter both username and password.";
        header("Location: login.php");
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id']  = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];

        $pdo->prepare("UPDATE users SET last_login = NOW() WHERE user_id = ?")
            ->execute([$user['user_id']]);

        $_SESSION['success'] = "Welcome, {$user['username']}!";
        header("Location: ../includes/about.php");
        exit;

    } else {
        $_SESSION['error'] = "Invalid username or password.";
        header("Location: login.php");
        exit;
    }
}
?>

<?php require_once '../includes/header.php'; ?>
<?php require_once '../includes/alerts.php'; ?>

<!------------------ CSS ------------------>
<style>
html, body {
    height: 100%;
}

/* Body & Background */
body {
    margin: 0;
    display: flex;
    flex-direction: column;
    font-family: 'Poppins', sans-serif;
    background:
        linear-gradient(rgba(0,0,0,.65), rgba(0,0,0,.65)),
        url("../assets/img/birds1 - Copy.jpg") center/cover no-repeat fixed;
}

/* Page Wrapper (important for footer) */
.page-wrapper {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Glass Card */
.card {
    background: rgba(255,255,255,.12);
    backdrop-filter: blur(18px);
    border-radius: 18px;
    border: 1px solid rgba(255,255,255,.25);
    box-shadow: 0 15px 45px rgba(0,0,0,.5);
}

/* Header */
.card-header {
    background: rgba(0,0,0,.6) !important;
    text-align: center;
    padding: 18px;
    border-radius: 18px 18px 0 0;
}
.card-header h4 {
    margin: 0;
    color: #ffd369;
    font-weight: 700;
    letter-spacing: 1px;
}

/* Form */
.card-body {
    padding: 30px;
}
label {
    color: #f1f1f1;
    font-size: 14px;
}
.form-control {
    background: rgba(0,0,0,.55);
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 10px;
    color: #fff;
    padding: 10px 14px;
    margin-bottom: 18px;
}
.form-control:focus {
    background: rgba(0,0,0,.75);
    color: #fff;
    border-color: #ffd369;
    box-shadow: none;
}

/* Buttons */
.btn-primary {
    background: linear-gradient(135deg, #ffd369, #ffb703);
    border: none;
    color: #111;
    font-weight: 600;
    border-radius: 10px;
    padding: 10px;
    transition: .3s;
}
.btn-primary:hover {
    transform: translateY(-2px);
}
.btn-secondary {
    background: transparent;
    border: 1px solid #ffd369;
    color: #ffd369;
    font-weight: 600;
    border-radius: 10px;
    padding: 10px;
    margin-top: 10px;
}
.btn-secondary:hover {
    background: #ffd369;
    color: #111;
}

/* Alerts */
.alert {
    background: rgba(0,0,0,.65);
    border-left: 4px solid #ffd369;
    color: #fff;
}

/* Footer fix */
footer {
    margin-top: auto;
}
</style>
<!---------------- END CSS ---------------->

<!-- ===== PAGE CONTENT ===== -->
<main class="page-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card">
                    <div class="card-header">
                        <h4>BREEDX Login</h4>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="login.php">

                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" name="username" class="form-control" required autofocus>
                            </div>

                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block">Login</button>
                           
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>

<?php require_once '../includes/footer.php'; ?>
