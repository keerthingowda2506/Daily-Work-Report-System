<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | Daily Work Report</title>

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

    <?php if (!empty($_SESSION['signup_error'])): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($_SESSION['signup_error'], ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php unset($_SESSION['signup_error']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['signup_success'])): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($_SESSION['signup_success'], ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php unset($_SESSION['signup_success']); ?>
    <?php endif; ?>

    <h2>Create Account</h2>
            <p class="auth-subtitle">Register to start managing your daily work.</p>

            <form action="/daily-work-report/public/signup" method="POST">
                <input
    type="hidden"
    name="csrf_token"
    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username"
                           placeholder="Choose a username" required>
                </div>

                <div class="form-group">
                    <label for="display_name">Display Name</label>
                    <input type="text" id="display_name" name="display_name"
                           placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email"
                           placeholder="you@example.com" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                           placeholder="Create a password" required>
                </div>

                <button type="submit">Create My Account</button>

            </form>

            <p class="auth-footer">
                Already have an account?
                <a href="/daily-work-report/public/login">Sign In</a>
            </p>

            <p class="back-home">
                <a href="/daily-work-report/public/">← Back to Home</a>
            </p>

        </section>

        <footer class="auth-bottom">
            New registrations require administrator approval.
        </footer>

    </main>

</body>
</html>
