<?php

// Database connection
$host = "localhost";
$user = "root";
$pass = ""; // default for XAMPP
$db = "student_list"; // or "stude_list" if that's your actual DB name
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Refresh session user data from database if needed
if (isset($_SESSION['user']['id'])) {
    $id = $_SESSION['user']['id'];
    $stmt = $conn->prepare("SELECT id, fname, mname, lname, gradelevel, section FROM teacher WHERE id = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $stmt->bind_result($db_id, $db_fname, $db_mname, $db_lname, $db_grade, $db_section);
    if ($stmt->fetch()) {
        $_SESSION['user']['fname'] = $db_fname;
        $_SESSION['user']['mname'] = $db_mname;
        $_SESSION['user']['lname'] = $db_lname;
        $_SESSION['user']['gradelevel'] = $db_grade;
        $_SESSION['user']['section'] = $db_section;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Subject</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
    :root {
        --sky-blue: #cbdde9;
        --sage-green: #c2cb96;
        --peach: #f5bda8;
        --forest-green: #3f4d34;
        --sun-yellow: #eecb75;
        --white: #ffffff;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Comic Sans MS", "Marker Felt", "Arial Rounded MT Bold",
            sans-serif;
    }

    /* Fun Header with Animated Elements */
    header {
        background-color: var(--white);
        padding: 20px 0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        position: relative;
    }

    .header-content {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 20px;
        position: relative;
        z-index: 2;
    }

    .logo {
        display: flex;
        align-items: center;
    }

    .logo-icon {
        width: 50px;
        height: 50px;
        background-color: var(--sun-yellow);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        color: var(--forest-green);
        font-size: 1.5rem;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transform: rotate(15deg);
        animation: bounce 2s infinite;
    }

    .logo-text {
        font-size: 1.8rem;
        font-weight: bold;
        color: var(--forest-green);
    }

    .logo-text span {
        color: var(--peach);
    }

    nav ul {
        display: flex;
        list-style: none;
    }

    nav ul li {
        margin-left: 25px;
    }

    nav ul li a {
        color: var(--forest-green);
        text-decoration: none;
        font-weight: bold;
        padding: 8px 15px;
        border-radius: 20px;
        transition: all 0.3s;
        position: relative;
    }

    nav ul li a:hover {
        background-color: var(--sage-green);
        color: var(--white);
    }

    nav ul li a:before {
        content: "";
        position: absolute;
        width: 8px;
        height: 8px;
        background-color: var(--peach);
        border-radius: 50%;
        top: -5px;
        right: -5px;
        opacity: 0;
        transition: all 0.3s;
    }

    nav ul li a:hover:before {
        opacity: 1;
    }

    /* Profile Dropdown Styles */
    .profile-dropdown {
        position: relative;
    }

    .profile-dropdown .dropdown-content {
        display: none;
        position: absolute;
        right: 0;
        top: 38px;
        background: #fff;
        min-width: 220px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.13);
        border-radius: 12px;
        padding: 18px 18px 12px 18px;
        z-index: 10;
        animation: pulse 0.3s;
    }

    .profile-dropdown.active .dropdown-content {
        display: block;
    }

    .profile-info div {
        margin-bottom: 6px;
        color: #3f4d34;
        font-size: 1rem;
    }

    .logout-btn {
        width: 100%;
        background: var(--peach);
        color: #fff;
        border: none;
        padding: 8px 0;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.2s;
        font-size: 1rem;
    }

    .logout-btn:hover {
        background: var(--forest-green);
        color: #fff;
    }

    .profile-dropdown>span {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Floating Decorations */
    .floating-elements {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        pointer-events: none;
        z-index: 1;
    }

    .floating-element {
        position: absolute;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: var(--peach);
        opacity: 0.6;
        animation: float 15s infinite linear;
    }

    .floating-element:nth-child(1) {
        top: 20%;
        left: 10%;
        width: 30px;
        height: 30px;
        background-color: var(--sun-yellow);
        animation-delay: 0s;
        animation-duration: 12s;
    }

    .floating-element:nth-child(2) {
        top: 60%;
        left: 80%;
        width: 25px;
        height: 25px;
        background-color: var(--sage-green);
        animation-delay: 2s;
        animation-duration: 18s;
    }

    .floating-element:nth-child(3) {
        top: 30%;
        left: 70%;
        width: 35px;
        height: 35px;
        background-color: var(--peach);
        animation-delay: 4s;
        animation-duration: 15s;
    }

    .floating-element:nth-child(4) {
        top: 80%;
        left: 20%;
        width: 20px;
        height: 20px;
        background-color: var(--sun-yellow);
        animation-delay: 1s;
        animation-duration: 20s;
    }

    @keyframes float {
        0% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-20px);
        }

        100% {
            transform: translateY(0px);
        }
    }

    @keyframes bounce {

        0%,
        100% {
            transform: translateY(0) rotate(15deg);
        }

        50% {
            transform: translateY(-10px) rotate(15deg);
        }
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.05);
        }

        100% {
            transform: scale(1);
        }
    }


    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
        }

        nav ul {
            margin-top: 20px;
        }

        nav ul li {
            margin: 0 10px;
        }

        .hero-content h1 {
            font-size: 2.5rem;
        }
    }
    </style>
</head>

<body>
    <header>
        <div class="floating-elements">
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
        </div>
        <div class="header-content">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="logo-text">Edu<span>taktika</span></div>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="subject.php">Subject</a></li>
                    <li><a href="studentlist.php">Student</a></li>
                    <li><a href="leaderboard.php">Leaderboard</a></li>
                    <li class="profile-dropdown">
                        <a href="#" id="profileBtn"><i class="fas fa-user-circle"></i> Profile <i class="fas fa-caret-down"></i></a>
                        <div class="dropdown-content" id="profileDropdown">
                            <div class="profile-info">
                                <div><strong>ID Number:</strong> <?= htmlspecialchars($_SESSION['user']['id'] ?? '') ?></div>
                                <div><strong>First Name:</strong> <?= htmlspecialchars($_SESSION['user']['fname'] ?? '') ?></div>
                                <div><strong>Middle Name:</strong> <?= htmlspecialchars($_SESSION['user']['mname'] ?? '') ?></div>
                                <div><strong>Last Name:</strong> <?= htmlspecialchars($_SESSION['user']['lname'] ?? '') ?></div>
                                <div><strong>Grade Level:</strong> <?= htmlspecialchars($_SESSION['user']['gradelevel'] ?? '') ?></div>
                                <?php if (!empty($_SESSION['user']['section'])): ?>
                                    <div><strong>Section:</strong> <?= htmlspecialchars($_SESSION['user']['section']) ?></div>
                                <?php endif; ?>
                            </div>
                            <form action="logout.php" method="post" style="margin-top:10px;">
                                <button type="submit" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</button>
                            </form>
                        </div>
                    </li>
                </ul>
            </nav>
        </div>
    </header>
    <script>
    document.getElementById('profileBtn').addEventListener('click', function(e) {
        e.preventDefault();
        var dropdown = document.getElementById('profileDropdown');
        var parent = this.parentElement;
        parent.classList.toggle('active');
        // Close if clicked outside
        document.addEventListener('click', function handler(ev) {
            if (!parent.contains(ev.target)) {
                parent.classList.remove('active');
                document.removeEventListener('click', handler);
            }
        });
    });
    </script>
</body>

</html>