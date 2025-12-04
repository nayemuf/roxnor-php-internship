<?php ob_start(); ?>

<div class="card" style="max-width: 400px; margin: 0 auto;">
    <h2>Register</h2>
    <form action="/register" method="POST" id="registerForm">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" required placeholder="Your full name">
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required placeholder="Your email address">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required placeholder="Choose a password">
        </div>
        <button type="submit">Register</button>
    </form>
</div>

<script>
    document.getElementById('registerForm').addEventListener('submit', function (e) {
        const name = this.name.value;
        const email = this.email.value;
        const password = this.password.value;

        if (!name || !email || !password) {
            e.preventDefault();
            alert('All fields are required');
        }
    });
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>