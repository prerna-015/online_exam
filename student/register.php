
<?php
include "../config/database.php";

$message = "";
$messageType = "";

$name = "";
$email = "";

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {

        $message = "Please fill in all fields.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $messageType = "error";

    } elseif (strlen($password) < 6) {

        $message = "Password must contain at least 6 characters.";
        $messageType = "error";

    } elseif ($password !== $confirm_password) {

        $message = "Password and Confirm Password do not match.";
        $messageType = "error";

    } else {

        $check = mysqli_prepare($conn, "SELECT id FROM students WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);

        $checkResult = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($checkResult) > 0) {

            $message = "This email is already registered. Please login.";
            $messageType = "error";

        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO students (name, email, password) VALUES (?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $name,
                $email,
                $hashedPassword
            );

            if (mysqli_stmt_execute($stmt)) {

                $message = "Registration successful! You can now login.";
                $messageType = "success";

                $name = "";
                $email = "";

            } else {

                $message = "Registration failed. Please try again.";
                $messageType = "error";
            }

            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($check);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Registration | Online Examination System</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Arial, sans-serif;
}

body {
    min-height: 100vh;
    background: linear-gradient(135deg, #faf9fc, #eef3fa);
    display: flex;
    flex-direction: column;
    color: #444;
}

/* Header */

header {
    width: 100%;
    padding: 20px 5%;
    background: rgba(255,255,255,0.95);
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 20px rgba(50,40,90,0.07);
}

.logo {
    font-size: 24px;
    font-weight: 750;
    color: #625b91;
}

.back-btn {
    text-decoration: none;
    color: white;
    background: #7770a8;
    padding: 11px 20px;
    border-radius: 9px;
    font-weight: 600;
    transition: 0.3s;
}

.back-btn:hover {
    background: #625b91;
    transform: translateY(-2px);
}

/* Main */

.main {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 20px;
}

.container {
    width: 100%;
    max-width: 1000px;
    background: white;
    display: grid;
    grid-template-columns: 1fr 1fr;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 15px 50px rgba(65,55,100,0.10);
}

/* Left Panel */

.left-panel {
    background: linear-gradient(145deg, #eae6f8, #f2f4fb);
    padding: 45px 35px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
}

.illustration {
    width: 100%;
    max-width: 290px;
    margin-bottom: 20px;
}

.left-panel h2 {
    color: #625b91;
    font-size: 27px;
    margin-bottom: 12px;
}

.left-panel p {
    color: #77738b;
    line-height: 1.7;
    font-size: 15px;
    max-width: 340px;
}

/* Right Panel */

.right-panel {
    padding: 40px 48px;
}

.icon-circle {
    width: 62px;
    height: 62px;
    background: #eeeafa;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 29px;
    margin: 0 auto 15px;
}

h1 {
    text-align: center;
    color: #625b91;
    font-size: 29px;
    margin-bottom: 8px;
}

.subtitle {
    text-align: center;
    color: #88849a;
    font-size: 14px;
    margin-bottom: 25px;
}

/* Form */

.form-group {
    margin-bottom: 16px;
}

label {
    display: block;
    color: #55506f;
    font-size: 14px;
    font-weight: 650;
    margin-bottom: 8px;
}

.input-box {
    position: relative;
}

input {
    width: 100%;
    padding: 13px 15px;
    border: 1px solid #e2dfed;
    background: #fafaff;
    border-radius: 10px;
    outline: none;
    font-size: 14px;
    color: #444;
    transition: 0.3s;
}

input:focus {
    border-color: #7770a8;
    background: white;
    box-shadow: 0 0 0 3px rgba(119,112,168,0.12);
}

.password-input {
    padding-right: 48px;
}

.toggle-password {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #7770a8;
    font-size: 19px;
    user-select: none;
}

.register-btn {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #8179b4, #625b91);
    border: none;
    border-radius: 10px;
    color: white;
    font-size: 16px;
    font-weight: 650;
    cursor: pointer;
    margin-top: 8px;
    transition: 0.3s;
}

.register-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 7px 18px rgba(98,91,145,0.25);
}

/* Messages */

.message {
    padding: 12px;
    border-radius: 9px;
    font-size: 13px;
    text-align: center;
    margin-bottom: 18px;
}

.success {
    background: #eaf8ef;
    color: #267342;
    border: 1px solid #c8ead2;
}

.error {
    background: #fff0f0;
    color: #c0392b;
    border: 1px solid #f4cccc;
}

.login-text {
    text-align: center;
    margin-top: 21px;
    color: #777;
    font-size: 14px;
}

.login-text a {
    color: #625b91;
    font-weight: 700;
    text-decoration: none;
}

.login-text a:hover {
    text-decoration: underline;
}

footer {
    text-align: center;
    padding: 18px;
    color: #88849a;
    font-size: 13px;
}

/* Responsive */

@media(max-width: 750px) {

    header {
        padding: 17px 5%;
    }

    .logo {
        font-size: 18px;
    }

    .back-btn {
        padding: 9px 13px;
        font-size: 13px;
    }

    .container {
        grid-template-columns: 1fr;
        max-width: 480px;
    }

    .left-panel {
        padding: 28px 25px;
    }

    .illustration {
        max-width: 180px;
        margin-bottom: 12px;
    }

    .left-panel h2 {
        font-size: 22px;
    }

    .right-panel {
        padding: 35px 28px;
    }
}

@media(max-width: 400px) {

    .logo {
        font-size: 15px;
    }

    .right-panel {
        padding: 30px 20px;
    }
}

</style>

</head>

<body>

<header>

    <div class="logo">Online Examination System</div>

    <a href="login.php" class="back-btn">
        ← Back to Login
    </a>

</header>

<main class="main">

<div class="container">

    <!-- Left Illustration -->

    <div class="left-panel">

        <svg class="illustration" viewBox="0 0 340 280"
             xmlns="http://www.w3.org/2000/svg">

            <circle cx="170" cy="135" r="112" fill="#ded8f2"/>

            <rect x="75" y="55" width="190" height="170"
                  rx="18" fill="white"/>

            <circle cx="170" cy="100" r="27" fill="#aaa2ce"/>

            <path d="M157 100 L166 109 L184 89"
                  fill="none" stroke="white"
                  stroke-width="5" stroke-linecap="round"
                  stroke-linejoin="round"/>

            <rect x="111" y="143" width="118" height="9"
                  rx="4" fill="#aaa2ce"/>

            <rect x="125" y="164" width="90" height="8"
                  rx="4" fill="#d0cbe3"/>

            <rect x="125" y="183" width="90" height="8"
                  rx="4" fill="#d0cbe3"/>

            <circle cx="65" cy="82" r="10" fill="#aaa2ce"/>
            <circle cx="277" cy="190" r="9" fill="#aaa2ce"/>

            <path d="M52 160 L60 168 L75 150"
                  fill="none" stroke="#8179b4"
                  stroke-width="5" stroke-linecap="round"
                  stroke-linejoin="round"/>

        </svg>

        <h2>Create Your Account</h2>

        <p>
            Join the Online Examination System.
            Register your account to attend online
            examinations and check your results.
        </p>

    </div>

    <!-- Registration Form -->

    <div class="right-panel">

        <div class="icon-circle">📝</div>

        <h1>Student Registration</h1>

        <p class="subtitle">
            Create your student account
        </p>

        <?php if (!empty($message)) { ?>

            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>

        <form method="POST" action="">

            <div class="form-group">

                <label for="name">Full Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your full name"
                    value="<?php echo htmlspecialchars($name); ?>"
                    maxlength="100"
                    required
                >

            </div>

            <div class="form-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email address"
                    value="<?php echo htmlspecialchars($email); ?>"
                    maxlength="150"
                    required
                >

            </div>

            <div class="form-group">

                <label for="password">Password</label>

                <div class="input-box">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="password-input"
                        placeholder="Create a password"
                        minlength="6"
                        required
                    >

                    <span class="toggle-password"
                          onclick="togglePassword('password','eye1')"
                          id="eye1">👁</span>

                </div>

            </div>

            <div class="form-group">

                <label for="confirm_password">Confirm Password</label>

                <div class="input-box">

                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        class="password-input"
                        placeholder="Enter password again"
                        minlength="6"
                        required
                    >

                    <span class="toggle-password"
                          onclick="togglePassword('confirm_password','eye2')"
                          id="eye2">👁</span>

                </div>

            </div>

            <button type="submit" name="register" class="register-btn">
                Create Account →
            </button>

        </form>

        <div class="login-text">

            Already have an account?
            <a href="login.php">Login Now</a>

        </div>

    </div>

</div>

</main>

<footer>
    © 2026 Online Examination System. All Rights Reserved.
</footer>

<script>

function togglePassword(inputId, iconId) {

    const password = document.getElementById(inputId);
    const icon = document.getElementById(iconId);

    if (password.type === "password") {

        password.type = "text";
        icon.textContent = "🙈";

    } else {

        password.type = "password";
        icon.textContent = "👁";

    }
}

</script>

</body>
</html>
