<?php
session_start();
if(isset($_SESSION['user'])) header('location: dashboard.php');

$error_message = '';

if ($_POST) {
    include('database/connection.php');

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $query = "SELECT * FROM users WHERE email = ? AND password = ? LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->execute([$username, $password]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['user'] = $stmt->fetch(PDO::FETCH_ASSOC);
        header('Location: dashboard.php');
        exit();
    } else {
        $error_message = "Please make sure that username and password are correct.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>IMS Login - Inventory Management System</title>
    <link rel="stylesheet" type="text/css" href="css/login.css">
</head>
<body id="loginBody">
    <div class="container">
        <div class="loginHeader">
            <h1>GALAXY ENGINEERING WORKS</h1>
            <p>Inventory And Financial Management System</p>
        </div>
        <div class="loginBody">
            <form action="login.php" method="POST">
                <div class="loginInputsContainer">
                    <label for="username">Username</label>
                    <input placeholder="username" name="username" type="text" required />
                </div>
                <div class="loginInputsContainer">
                    <label for="password">Password</label>
                    <input placeholder="password" name="password" type="password" required />
                </div>
                <div class="loginButtonContainer">
                    <button type="submit">Login</button>
                </div>
                <?php if (!empty($error_message)) { ?>
                    <div id="errorMessage">
                        <strong>Error:</strong> <?= htmlspecialchars($error_message) ?>
                    </div>
                <?php } ?>
            </form>
        </div>
    </div>
</body>
</html>
