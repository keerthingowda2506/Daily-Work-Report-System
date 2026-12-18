<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Daily Work Report</title>

    <link rel="stylesheet" href="/daily-work-report/public/assets/css/style.css">
</head>
<body>

    <main class="auth-container">

        <header class="auth-header">
            <div class="brand-icon">DW</div>
            <h1>Daily Work Report</h1>
            <p>Your workspace. Your progress. One place.</p>
        </header>

        <section class="auth-card">

    <?php if (!empty($_SESSION['signup_success'])): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($_SESSION['signup_success'], ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php unset($_SESSION['signup_success']); ?>
    <?php endif; ?>

    <h2>Welcome Back</h2>
            <p class="auth-subtitle">Sign in to access your workspace.</p>

            <form action="/daily-work-report/public/login" method="POST">
                <input
    type="hidden"
    name="csrf_token"
    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email"
                           placeholder="you@example.com" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                           placeholder="Enter your password" required>
                </div>

                <button type="submit">Sign In to Your Account</button>

            </form>

            <div class="auth-divider">
                <span>NEW TO DAILY WORK REPORT?</span>
            </div>

            <p class="auth-footer">
                Don't have an account?
                <a href="/daily-work-report/public/signup">Create an account</a>
            </p>

            <p class="back-home">
                <a href="/daily-work-report/public/">← Back to Home</a>
            </p>
        </section>

        <footer class="auth-bottom">
            Secure Employee Workspace
        </footer>

    </main>

</body>
</html>
