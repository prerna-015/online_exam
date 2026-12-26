
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Online Examination System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            color: #444;
            background:
                radial-gradient(circle at 10% 20%, rgba(186,167,255,.22), transparent 30%),
                radial-gradient(circle at 90% 80%, rgba(163,208,255,.22), transparent 35%),
                linear-gradient(135deg, #faf9fc, #eef3fa);
        }

        a {
            text-decoration: none;
        }

        .navbar {
            max-width: 1200px;
            margin: auto;
            padding: 22px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #55506f;
            font-size: 21px;
            font-weight: 800;
        }

        .logo-icon {
            width: 45px;
            height: 45px;
            background: #7770a8;
            color: white;
            display: grid;
            place-items: center;
            border-radius: 13px;
            font-size: 23px;
        }

        .nav-text {
            color: #7770a8;
            font-size: 14px;
            font-weight: 600;
        }

        .hero {
            max-width: 1200px;
            margin: 35px auto 65px;
            padding: 30px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 45px;
        }

        .tag {
            display: inline-block;
            background: #e9e5f7;
            color: #625b91;
            padding: 10px 17px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 23px;
        }

        .hero h1 {
            font-size: clamp(36px, 5vw, 55px);
            line-height: 1.18;
            color: #3e4565;
            margin-bottom: 22px;
        }

        .hero h1 span {
            color: #7770a8;
        }

        .description {
            color: #747b91;
            font-size: 16px;
            line-height: 1.9;
            max-width: 520px;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 14px 25px;
            border-radius: 11px;
            font-size: 14px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            transition: .3s;
        }

        .primary-btn {
            background: #7770a8;
            color: white;
            box-shadow: 0 8px 20px rgba(119,112,168,.22);
        }

        .secondary-btn {
            background: white;
            color: #625b91;
            border: 1px solid #e5e1f0;
        }

        .btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(80,80,120,.15);
        }

        .illustration {
            min-height: 390px;
            background: rgba(255,255,255,.72);
            border: 1px solid white;
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(77,92,132,.10);
        }

        .illustration::before {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            top: -55px;
            right: -45px;
            border-radius: 50%;
            background: #e9e5f7;
        }

        .illustration::after {
            content: "";
            position: absolute;
            width: 140px;
            height: 140px;
            bottom: -50px;
            left: -35px;
            border-radius: 50%;
            background: #e2efff;
        }

        .art {
            width: 90%;
            max-width: 440px;
            position: relative;
            z-index: 1;
        }

        .section {
            max-width: 1100px;
            margin: 0 auto 65px;
            padding: 0 30px;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 32px;
        }

        .section-heading h2 {
            color: #454765;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .section-heading p {
            color: #85899b;
            font-size: 14px;
        }

        .portal-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .portal-card {
            background: white;
            padding: 32px;
            border-radius: 20px;
            border: 1px solid #eeebf5;
            box-shadow: 0 12px 35px rgba(80,80,120,.07);
            transition: .3s;
        }

        .portal-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 40px rgba(80,80,120,.13);
        }

        .portal-icon {
            width: 58px;
            height: 58px;
            border-radius: 17px;
            display: grid;
            place-items: center;
            font-size: 27px;
            margin-bottom: 20px;
        }

        .student-icon {
            background: #eeeafd;
        }

        .admin-icon {
            background: #e6f1ff;
        }

        .portal-card h3 {
            color: #4e4c70;
            font-size: 21px;
            margin-bottom: 11px;
        }

        .portal-card p {
            color: #85899b;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 23px;
        }

        .card-link {
            color: #7770a8;
            font-weight: 700;
            font-size: 14px;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .feature-card {
            background: rgba(255,255,255,.8);
            border: 1px solid white;
            border-radius: 18px;
            padding: 27px 18px;
            text-align: center;
            transition: .3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(80,80,120,.09);
        }

        .feature-icon {
            font-size: 32px;
            margin-bottom: 13px;
        }

        .feature-card h4 {
            color: #55506f;
            margin-bottom: 9px;
        }

        .feature-card p {
            color: #85899b;
            font-size: 13px;
            line-height: 1.7;
        }

        footer {
            text-align: center;
            padding: 25px 15px;
            color: #85899b;
            font-size: 13px;
            border-top: 1px solid rgba(119,112,168,.10);
        }

        @media(max-width: 800px) {
            .hero {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 30px;
                margin-top: 10px;
            }

            .description {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-buttons {
                justify-content: center;
            }

            .illustration {
                min-height: 310px;
            }
        }

        @media(max-width: 600px) {
            .navbar {
                padding: 18px;
            }

            .logo {
                font-size: 17px;
            }

            .nav-text {
                display: none;
            }

            .hero {
                padding: 18px;
            }

            .hero h1 {
                font-size: 36px;
            }

            .portal-grid,
            .features {
                grid-template-columns: 1fr;
            }

            .section {
                padding: 0 18px;
            }

            .section-heading h2 {
                font-size: 25px;
            }

            .portal-card {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="logo">
            <div class="logo-icon">✎</div>
            <span>Online Examination System</span>
        </div>

        <div class="nav-text">
            Learn • Practice • Achieve
        </div>
    </nav>

    <section class="hero">

        <div class="hero-content">

            <div class="tag">
                ✦ SMART ONLINE EXAMINATION PLATFORM
            </div>

            <h1>
                Your Success<br>
                Starts With <span>Knowledge.</span>
            </h1>

            <p class="description">
                Welcome to Online Examination System. A simple and
                convenient platform to attend examinations, practice
                your knowledge and check your results instantly.
            </p>

            <div class="hero-buttons">

                <a href="student/login.php" class="btn primary-btn">
                    Student Login →
                </a>

                <a href="admin/login.php" class="btn secondary-btn">
                    Admin Login ↗
                </a>

            </div>

        </div>

        <div class="illustration">

            <svg class="art" viewBox="0 0 460 360"
                 xmlns="http://www.w3.org/2000/svg">

                <circle cx="225" cy="170" r="135" fill="#eeeafd"/>

                <rect x="105" y="65" width="245" height="190"
                      rx="17" fill="#7770a8"/>

                <rect x="116" y="77" width="223" height="165"
                      rx="10" fill="#ffffff"/>

                <rect x="135" y="98" width="100" height="10"
                      rx="5" fill="#dcd6f2"/>

                <rect x="135" y="122" width="180" height="8"
                      rx="4" fill="#eeeaf7"/>

                <rect x="135" y="145" width="180" height="8"
                      rx="4" fill="#eeeaf7"/>

                <rect x="135" y="168" width="180" height="8"
                      rx="4" fill="#eeeaf7"/>

                <circle cx="143" cy="204" r="7" fill="#8c80c2"/>

                <path d="M139 204 L142 207 L148 200"
                      stroke="white" stroke-width="2"
                      fill="none"/>

                <rect x="155" y="200" width="105" height="8"
                      rx="4" fill="#dcd6f2"/>

                <path d="M85 255 H370 L340 275 H115 Z"
                      fill="#625b91"/>

                <path d="M190 255 H270 L257 268 H203 Z"
                      fill="#eeeafd"/>

                <rect x="275" y="165" width="105" height="115"
                      rx="15" fill="#e2efff"/>

                <rect x="289" y="181" width="77" height="84"
                      rx="8" fill="#ffffff"/>

                <circle cx="327" cy="208" r="18"
                        fill="#8e83c4"/>

                <path d="M318 208 L325 215 L338 201"
                      stroke="white" stroke-width="4"
                      stroke-linecap="round"
                      stroke-linejoin="round" fill="none"/>

                <rect x="304" y="237" width="46" height="5"
                      rx="3" fill="#c9c3e7"/>

                <circle cx="90" cy="100" r="13" fill="#b8aef0"/>
                <circle cx="365" cy="85" r="9" fill="#9fc9f5"/>
                <circle cx="75" cy="220" r="8" fill="#9fc9f5"/>

                <path d="M70 135 L78 143 L70 151 L62 143 Z"
                      fill="#c9c1ed"/>

                <path d="M390 125 L398 133 L390 141 L382 133 Z"
                      fill="#b8d8f8"/>

                <path d="M120 295 Q230 315 340 295"
                      stroke="#c9c1ed" stroke-width="4"
                      stroke-linecap="round" fill="none"/>

            </svg>

        </div>

    </section>

    <section class="section">

        <div class="section-heading">
            <h2>Choose Your Portal</h2>
            <p>Access your account and get started.</p>
        </div>

        <div class="portal-grid">

            <div class="portal-card">

                <div class="portal-icon student-icon">🎓</div>

                <h3>Student Portal</h3>

                <p>
                    Login to explore available examinations,
                    attend MCQ tests and view your examination results.
                </p>

                <a href="student/login.php" class="card-link">
                    Student Login →
                </a>

            </div>

            <div class="portal-card">

                <div class="portal-icon admin-icon">🛡️</div>

                <h3>Admin Portal</h3>

                <p>
                    Manage examinations, add questions, view registered
                    students and monitor examination results.
                </p>

                <a href="admin/login.php" class="card-link">
                    Admin Login →
                </a>

            </div>

        </div>

    </section>

    <section class="section">

        <div class="section-heading">
            <h2>Our Features</h2>
            <p>Everything you need for a smooth examination experience.</p>
        </div>

        <div class="features">

            <div class="feature-card">
                <div class="feature-icon">📝</div>
                <h4>Online Exams</h4>
                <p>Attend examinations online from your account.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">⏱️</div>
                <h4>Time Management</h4>
                <p>Complete your examination within the given time.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🏆</div>
                <h4>Instant Results</h4>
                <p>View your examination score after submission.</p>
            </div>

        </div>

    </section>

    <footer>
        © 2026 Online Examination System. All Rights Reserved.
    </footer>

</body>
</html>
