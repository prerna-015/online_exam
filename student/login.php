
<?php
session_start();

include "../config/database.php";

$error = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please enter your email and password.";
    } else {

        $stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE email = ?");

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {

            $student = mysqli_fetch_assoc($result);

            if (password_verify($password, $student['password'])) {

                $_SESSION['student_id'] = $student['id'];
                $_SESSION['student_name'] = $student['name'];
                $_SESSION['student_email'] = $student['email'];

                header("Location: dashboard.php");
                exit();

            } else {
                $error = "Incorrect password. Please try again.";
            }

        } else {
            $error = "Student account not found. Please register first.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Login | Online Examination System</title>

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
    background: rgba(255,255,255,0.95);
    padding: 20px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 20px rgba(50,40,90,0.07);
}

.logo {
    font-size: 25px;
    font-weight: 750;
    color: #625b91;
}

.home-btn {
    text-decoration: none;
    background: #7770a8;
    color: white;
    padding: 11px 23px;
    border-radius: 9px;
    font-weight: 600;
    transition: 0.3s;
}

.home-btn:hover {
    background: #625b91;
    transform: translateY(-2px);
}

/* Main Section */

.main {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 45px 20px;
}

.login-container {
    width: 100%;
    max-width: 1000px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    background: white;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 15px 50px rgba(65,55,100,0.10);
}

/* Left Illustration Section */

.left-panel {
    background: linear-gradient(145deg, #eae6f8, #f2f4fb);
    padding: 55px 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
}

.illustration {
    width: 100%;
    max-width: 300px;
    margin-bottom: 25px;
}

.left-panel h2 {
    color: #625b91;
    font-size: 27px;
    margin-bottom: 13px;
}

.left-panel p {
    color: #77738b;
    line-height: 1.7;
    font-size: 15px;
    max-width: 340px;
}

/* Right Login Section */

.right-panel {
    padding: 55px 50px;
}

.login-icon {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    background: #eeeafa;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    margin: 0 auto 18px;
}

h1 {
    text-align: center;
    color: #625b91;
    font-size: 30px;
    margin-bottom: 8px;
}

.subtitle {
    text-align: center;
    color: #88849a;
    font-size: 14px;
    margin-bottom: 32px;
}

/* Form */

.form-group {
    margin-bottom: 21px;
}

label {
    display: block;
    color: #55506f;
    font-weight: 650;
    margin-bottom: 9px;
    font-size: 14px;
}

.input-box {
    position: relative;
}

input {
    width: 100%;
    padding: 14px 15px;
    border: 1px solid #e2dfed;
    background: #fafaff;
    border-radius: 10px;
    outline: none;
    font-size: 15px;
    color: #444;
    transition: 0.3s;
}

input:focus {
    border-color: #7770a8;
    box-shadow: 0 0 0 3px rgba(119,112,168,0.12);
    background: white;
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
    font-size: 19px;
    color: #7770a8;
    user-select: none;
}

.login-btn {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #8179b4, #625b91);
    color: white;
    font-size: 16px;
    font-weight: 650;
    cursor: pointer;
    margin-top: 8px;
    transition: 0.3s;
}

.login-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 7px 18px rgba(98,91,145,0.25);
}

.error {
    background: #fff0f0;
    color: #c0392b;
    border: 1px solid #f4cccc;
    padding: 12px;
    border-radius: 9px;
    font-size: 14px;
    margin-bottom: 20px;
    text-align: center;
}

.register-text {
    text-align: center;
    margin-top: 25px;
    font-size: 14px;
    color: #777;
}

.register-text a {
    color: #625b91;
    font-weight: 700;
    text-decoration: none;
}

.register-text a:hover {
    text-decoration: underline;
}

footer {
    text-align: center;
    padding: 18px;
    color: #88849a;
    font-size: 13px;
}

/* Responsive Design */

@media (max-width: 750px) {

    header {
        padding: 17px 5%;
    }

    .logo {
        font-size: 19px;
    }

    .home-btn {
        padding: 9px 14px;
        font-size: 13px;
    }

    .login-container {
        grid-template-columns: 1fr;
        max-width: 480px;
    }

    .left-panel {
        padding: 30px 25px;
    }

    .illustration {
        max-width: 190px;
        margin-bottom: 15px;
    }

    .left-panel h2 {
        font-size: 22px;
    }

    .right-panel {
        padding: 35px 28px;
    }
}

@media (max-width: 400px) {
    .logo {
        font-size: 16px;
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

    <a href="../index.php" class="home-btn">
        ← Back to Home
    </a>
</header>

<main class="main">

<div class="login-container">

    <!-- Left Side Illustration -->

    <div class="left-panel">

        <svg class="illustration" viewBox="0 0 340 280" xmlns="http://www.w3.org/2000/svg">

            <circle cx="170" cy="135" r="112" fill="#ded8f2"/>

            <rect x="72" y="65" width="195" height="145"
                  rx="15" fill="#ffffff"/>

            <rect x="91" y="84" width="157" height="105"
                  rx="8" fill="#f1effa"/>

            <rect x="111" y="104" width="95" height="9"
                  rx="4" fill="#aaa2ce"/>

            <rect x="111" y="125" width="115" height="7"
                  rx="3" fill="#d0cbe3"/>

            <rect x="111" y="144" width="75" height="7"
                  rx="3" fill="#d0cbe3"/>

            <circle cx="230" cy="155" r="24" fill="#8179b4"/>

            <path d="M219 155 L227 163 L242 145"
                  fill="none" stroke="white"
                  stroke-width="5" stroke-linecap="round"
                  stroke-linejoin="round"/>

            <rect x="145" y="210" width="50" height="10"
                  rx="5" fill="#aaa2ce"/>

            <path d="M115 220 H225 L245 235 H95 Z"
                  fill="#7770a8"/>

            <circle cx="68" cy="85" r="10" fill="#aaa2ce"/>
            <circle cx="274" cy="190" r="8" fill="#aaa2ce"/>

            <path d="M55 165 L63 173 L78 155"
                  fill="none" stroke="#8179b4"
                  stroke-width="5" stroke-linecap="round"
                  stroke-linejoin="round"/>

        </svg>

        <h2>Welcome Student!</h2>

        <p>
            Access your examinations, attend online tests
            and check your results easily through our
            Online Examination System.
        </p>

    </div>

    <!-- Right Side Login Form -->

    <div class="right-panel">

        <div class="login-icon">🎓</div>

        <h1>Student Login</h1>

        <p class="subtitle">
            Login to access your student account
        </p>

        <?php if (!empty($error)) { ?>
            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <form method="POST" action="">

            <div class="form-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your registered email"
                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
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
                        placeholder="Enter your password"
                        required
                    >

                    <span
                        class="toggle-password"
                        onclick="togglePassword()"
                        id="eyeIcon"
                        title="Show Password"
                    >👁</span>

                </div>

            </div>

            <button type="submit" name="login" class="login-btn">
                Login to Account →
            </button>

        </form>

        <div class="register-text">
            Don't have an account?
            <a href="register.php">Register Now</a>
        </div>

    </div>

</div>

</main>

<footer>
    © 2026 Online Examination System. All Rights Reserved.
</footer>

<script>
function togglePassword() {

    const password = document.getElementById("password");
    const eyeIcon = document.getElementById("eyeIcon");

    if (password.type === "password") {
        password.type = "text";
        eyeIcon.textContent = "🙈";
        eyeIcon.title = "Hide Password";
    } else {
        password.type = "password";
        eyeIcon.textContent = "👁";
        eyeIcon.title = "Show Password";
    }
}
</script>

</body>
</html>
