<?php
$name = "";
$email = "";
$password = "";
$confirm_password = "";

$nameErr = $emailErr = $passwordErr = $confirmPasswordErr = "";
$systemErr = "";
$successMessage = "";  

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$filePath = "users.json";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = test_input($_POST["name"]);
    if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
        $nameErr = "Only letters and white space allowed";
    }

    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = test_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }

    if (empty($_POST["password"])) {
        $passwordErr = "Password is required";
    } else {
        $password = $_POST["password"];
        if (strlen($password) < 8) {
            $passwordErr = "Password must be at least 8 characters long";
        } elseif (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
            $passwordErr = "Password must contain at least one special character";
        }
    }

    if (empty($_POST["confirm_password"])) {
        $confirmPasswordErr = "Please confirm your password";
    } else {
        $confirm_password = $_POST["confirm_password"];
        if ($password !== $confirm_password) {
            $confirmPasswordErr = "Passwords do not match";
        }
    }

    if (empty($nameErr) && empty($emailErr) && empty($passwordErr) && empty($confirmPasswordErr)) {

        if (!file_exists($filePath)) {
            $usersArray = [];
        } else {
            $jsonData = @file_get_contents($filePath);
            $usersArray = json_decode($jsonData, true);
            if ($usersArray === null || json_last_error() !== JSON_ERROR_NONE) {
                $usersArray = [];
            }
        }

        $emailExists = false;
        foreach ($usersArray as $user) {
            if ($user['email'] === $email) {
                $emailExists = true;
                break;
            }
        }

        if ($emailExists) {
            $emailErr = "This email is already registered";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $usersArray[] = [
                'name' => $name,
                'email' => $email,
                'password' => $hashedPassword
            ];

            if (@file_put_contents($filePath, json_encode($usersArray, JSON_PRETTY_PRINT)) === false) {
                $systemErr = "Error: Unable to write to users.json!";
            } else {
                header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
                exit();
            }
        }
    }
}

if (isset($_GET['success']) && $_GET['success'] == 1) {
    $successMessage = "<p style='color:green;'>Registration successful!</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
</head>
<body>

<div class="container">

    <h1>Registration Form</h1>

    <?php 
        if (!empty($successMessage)) { echo $successMessage; }
        if (!empty($systemErr)) { echo "<p class='system-error'>$systemErr</p>"; }
    ?>

    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" value="<?php echo $name; ?>">
        <span class="error"><?php echo $nameErr; ?></span>

        <label>Email:</label>
        <input type="text" name="email" value="<?php echo $email; ?>">
        <span class="error"><?php echo $emailErr; ?></span>

        <label>Password:</label>
        <input type="password" name="password">
        <span class="error"><?php echo $passwordErr; ?></span>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password">
        <span class="error"><?php echo $confirmPasswordErr; ?></span>

        <button type="submit">Register</button>
    </form>

</div>

</body>

</html>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f5f5f5;
        margin: 0;
        padding: 40px;
        display: flex;
        justify-content: center;
    }
    .container {
        background: #fff;
        padding: 25px 30px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        width: 350px;
    }

    h1 {
        text-align: center;
        margin-bottom: 20px;
        font-size: 22px;
        color: #333;
    }

    label {
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
        color: #444;
    }

    input[type="text"],
    input[type="password"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 12px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 14px;
        outline: none;
        transition: 0.2s;
    }

    input[type="text"]:focus,
    input[type="password"]:focus {
        border-color: #007bff;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #007bff;
        color: white;
        font-size: 16px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
        transition: 0.2s;
    }

    button:hover {
        background: #0056b3;
    }

    .error {
        color: red;
        font-size: 13px;
        margin-bottom: 10px;
        display: block;
    }

    .success {
        color: green;
        text-align: center;
        font-weight: bold;
        margin-bottom: 15px;
    }

    .system-error {
        color: red;
        font-weight: bold;
        text-align: center;
        margin-bottom: 15px;
    }
</style>

