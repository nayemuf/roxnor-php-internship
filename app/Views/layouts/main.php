<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roxnor App</title>
    <link rel="stylesheet" href="/css/style.css">
    <!-- Add some basic styling for better UX -->

</head>

<body>
    <div class="container">
        <div class="nav">
            <?php if (isset($_SESSION['user_id'])): ?>
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="/">Submission Form</a>
                <a href="/reports">Reports</a>
                <a href="/logout">Logout</a>
            <?php else: ?>
                <a href="/login">Login</a>
                <a href="/register">Register</a>
            <?php endif; ?>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php echo $content; ?>
    </div>
    <script src="/js/main.js"></script>
</body>

</html>