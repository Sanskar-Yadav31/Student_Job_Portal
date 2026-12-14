<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (isset($_SESSION['user_id'], $_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        $dest = 'admin/evaluate_projects.php';
    } elseif ($_SESSION['role'] === 'company') {
        $dest = 'company/dashboard.php';
    } else {
        $dest = 'student/dashboard.php';
    }
    header("Location: $dest");
    exit();
}

$error = '';
$email_value = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $email_value = $email;

    if (!empty($email) && !empty($password)) {
        try {
            $stmt = $pdo->prepare("SELECT id, password, role FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user) {
                if (password_verify($password, $user['password'])) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['role'] = $user['role'];

                    if ($user['role'] === 'admin') {
                        $redirect = 'admin/evaluate_projects.php';
                    } elseif ($user['role'] === 'company') {
                        $redirect = 'company/dashboard.php';
                    } else {
                        $redirect = 'student/dashboard.php';
                    }
                    header("Location: $redirect");
                    exit();
                } else {
                    $error = "Incorrect password. Please try again.";
                }
            } else {
                $error = "No account found with this email address.";
            }
        } catch (PDOException $e) {
            $error = "Something went wrong. Please try again.";
        }
    } else {
        $error = "Please enter your email and password.";
    }
}

$page_title = 'Sign In | JobPortal';
$head_only = true;
include 'includes/header.php';
?>

<div class="auth-wrapper">
    <!-- Left Panel -->
    <div class="auth-brand-panel col-lg-5 d-none d-lg-flex">
        <div class="position-relative z-1">
            <a href="index.php" class="brand-logo text-white mb-5">
                <span class="brand-logo-icon"><i class="bi bi-briefcase-fill"></i></span>
                <span>Job<span class="accent">Portal</span></span>
            </a>

            <h2 class="text-white fw-bold display-6 mb-3">Welcome back.</h2>
            <p class="mb-5" style="color: #CBD5E1; max-width: 400px;">
                Log in to manage your applications, update your profile, or review job postings.
            </p>

            <div class="mb-4">
                <h6 class="text-white fw-semibold mb-1">For Students</h6>
                <p class="small mb-0" style="color: #94A3B8;">Browse active openings, upload your resume, and track application status.</p>
            </div>

            <div>
                <h6 class="text-white fw-semibold mb-1">For Companies</h6>
                <p class="small mb-0" style="color: #94A3B8;">Post job openings, review student profiles, and shortlist candidates.</p>
            </div>
        </div>

        <div class="position-relative z-1 small" style="color: #94A3B8;">
            &copy; <?= date('Y') ?> JobPortal
        </div>
    </div>

    <!-- Right Form Panel -->
    <div class="auth-form-panel">
        <div class="auth-form-card fade-up">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="index.php" class="brand-logo d-lg-none">
                    <span class="brand-logo-icon"><i class="bi bi-briefcase-fill"></i></span>
                    <span>Job<span class="accent">Portal</span></span>
                </a>
                <a href="index.php" class="btn btn-soft-navy btn-sm ms-auto">
                    Home
                </a>
            </div>

            <h3 class="fw-bold mb-1">Sign In</h3>
            <p class="text-muted small mb-4">Enter your email and password to continue</p>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2 small" role="alert">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="loginEmail" class="form-label">Email Address</label>
                    <div class="input-icon-group">
                        <i class="bi bi-envelope input-icon"></i>
                        <input type="email" id="loginEmail" name="email" class="form-control" placeholder="you@example.com" value="<?= e($email_value) ?>" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="loginPassword" class="form-label">Password</label>
                    <div class="input-icon-group">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" id="loginPassword" name="password" class="form-control pe-5" placeholder="Enter your password" required>
                        <button type="button" class="password-toggle" data-toggle-password="loginPassword" aria-label="Toggle password visibility">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-navy w-100 py-2.5 mb-3">
                    Sign In
                </button>
            </form>

            <div class="text-center pt-3 border-top">
                <p class="text-muted small mb-0">
                    Don't have an account yet?
                    <a href="register.php" class="fw-semibold text-decoration-none" style="color: var(--teal-600);">Create Account</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>