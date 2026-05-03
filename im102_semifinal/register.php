<?php
session_start();

require_once 'config.php';
require_once 'validate.php';

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $errors = validateRegistration($_POST);

    if ($_POST['password'] !== $_POST['confirm_password']) {
        $errors[] = "Passwords do not match!";
    }

    if (empty($errors)) {

        // ✅ FIX: PROPER CONNECTION
        $conn = getDbConnection();

        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        // check existing user
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $errors[] = "Username or email already exists!";
        } else {

            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                INSERT INTO users (username, email, password_hash)
                VALUES (?, ?, ?)
            ");

            $stmt->bind_param("sss", $username, $email, $password_hash);

            if ($stmt->execute()) {
                header("Location: login.php?registered=success");
                exit();
            } else {
                $errors[] = "Registration failed!";
            }
        }

        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-container">

<h2>Register</h2>

<!-- Display errors -->
<?php if (!empty($errors)): ?>
    <div class="error">
        <ul>
            <?php foreach($errors as $err): ?>
                <li><?php echo htmlspecialchars($err); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Display success -->
<?php if (!empty($success)): ?>
    <div class="success">
        <?php echo htmlspecialchars($success); ?>
    </div>
<?php endif; ?>

<form method="post" action="register.php">
    <div class="form-group">
        <label for="username">Username:</label>
        <input type="text" name="username" id="username" placeholder="Choose a username" value="<?php echo htmlspecialchars($username ?? ''); ?>" required>
    </div>
    <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" placeholder="Enter your email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
    </div>
    <div class="form-group">
        <label for="password">Password:</label>
        <input type="password" name="password" id="password" placeholder="Enter password" required>
    </div>
    <div class="form-group">
        <label for="confirm_password">Confirm Password:</label>
        <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm password" required>
    </div>
    <button type="submit">Register</button>
    <div class="auth-footer">
        Already have an account? <a href="login.php">Login</a>
    </div>
</form>

</div>
</body>
</html>