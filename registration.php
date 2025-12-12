<?php

$success = "";
$errors = [];   

$name = "";
$email = "";
$password = "";
$confirm_password = "";

// Run when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collect form data
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Validation
    if ($name === "") {
        $errors["name"] = "Name is required";
    }

    if ($email === "") {
        $errors["email"] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format";
    }

    if ($password === "") {
        $errors["password"] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors["password"] = "Password must be at least 6 characters";
    }

    if ($confirm_password === "") {
        $errors["confirm_password"] = "Please confirm your password";
    } elseif ($password !== $confirm_password) {
        $errors["confirm_password"] = "Passwords do not match";
    }

    if (empty($errors)) {

        $file = "users.json";

        // Create file if not exists
        if (!file_exists($file)) {
            file_put_contents($file, "[]");
        }

        $jsonData = file_get_contents($file);
        $users = json_decode($jsonData, true);

        if (!is_array($users)) {
            $users = [];
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Add new user
        $users[] = [
            "name" => $name,
            "email" => $email,
            "password" => $hashedPassword
        ];

        // Save to file
        file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));

        $success = "Registration successful!";

        // Reset fields
        $name = "";
        $email = "";
        $password = "";
        $confirm_password = "";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>User Registration</h2>

    <?php if ($success): ?>
        <div class="success"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if (!empty($errors["file"])): ?>
        <div class="error"><?php echo $errors["file"]; ?></div>
    <?php endif; ?>

    <form method="post">

        <label>Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
        <span class="error"><?php echo $errors["name"] ?? ""; ?></span>

        <label>Email</label>
        <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>">
        <span class="error"><?php echo $errors["email"] ?? ""; ?></span>

        <label>Password</label>
        <input type="password" name="password">
        <span class="error"><?php echo $errors["password"] ?? ""; ?></span>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password">
        <span class="error"><?php echo $errors["confirm_password"] ?? ""; ?></span>

        <button type="submit">Register</button>

    </form>
</div>

</body>
</html>
