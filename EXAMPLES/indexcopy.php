<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <title>Eduktaktika</title>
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

    body {
        background-color: var(--sky-blue);
        color: var(--forest-green);
        overflow-x: hidden;
    }

    /* Hero/Overview Section */
    .hero {
        height: 89vh;
        display: flex;
        align-items: center;
        padding: 80px 0;
        background-image: url('4178142.jpg');
        background-position: bottom;
    }

    .hero-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        text-align: center;
        z-index: 1;
        position: relative;
    }

    .hero-container h1 {
        font-size: 3rem;
        margin-bottom: 30px;
        color: var(--forest-green);
        line-height: 1.2;
    }

    .hero-container h1 span {
        color: var(--sun-yellow);
        display: inline-block;
        transform: rotate(-4deg);
    }

    .hero-container h1 div {
        color: var(--forest-green);
        display: inline-block;
        transform: rotate(4deg);
    }

    .hero p {
        font-size: 1.2rem;
        max-width: 800px;
        margin: 0 auto 30px;
        color: white;
    }

    .btn {
        display: inline-block;
        background-color: var(--sun-yellow);
        color: var(--forest-green);
        padding: 15px 30px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: bold;
        font-size: 1.1rem;
        transition: all 0.3s;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }

    /* Benefits Section */
    .benefits {
        padding: 80px 0;
        background-color: var(--sage-green);
    }

    .section-title {
        text-align: center;
        margin-bottom: 50px;
    }


    .section-title h2 {
        font-size: 2.5rem;
        color: var(--forest-green);
        margin-bottom: 15px;
        position: relative;
    }

    .section-title h2:after {
        content: "";
        position: absolute;
        width: 50px;
        height: 4px;
        background-color: var(--peach);
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
    }

    .benefits-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .benefit-card {
        background-color: var(--white);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
        border-top: 5px solid var(--peach);
    }

    .benefit-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }

    .benefit-icon {
        width: 60px;
        height: 60px;
        background-color: var(--peach);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        color: var(--forest-green);
        font-size: 1.5rem;
    }

    .benefit-card h3 {
        font-size: 1.5rem;
        margin-bottom: 15px;
        color: var(--forest-green);
    }

    /* Mission & Vision Section */
    .mission-vision {
        padding: 80px 0;
        background-color: var(--white);
    }

    .mv-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 50px;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .mv-card {
        background-color: #c2cb96;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
    }

    .mv-card:before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background-color: var(--sun-yellow);
    }

    .mv-card h2 {
        font-size: 1.8rem;
        margin-bottom: 20px;
        color: var(--forest-green);
    }

    /* Interactive Elements */
    .interactive-elements {
        position: fixed;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        pointer-events: none;

    }

    .floating-element {
        position: absolute;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background-color: var(--peach);
        opacity: 0.6;
        animation: float 15s infinite linear;
    }

    .floating-element:nth-child(1) {
        top: 20%;
        left: 10%;
        animation-delay: 0s;
        animation-duration: 12s;
    }

    .floating-element:nth-child(2) {
        top: 60%;
        left: 80%;
        background-color: var(--sun-yellow);
        animation-delay: 2s;
        animation-duration: 18s;
    }

    .floating-element:nth-child(3) {
        top: 30%;
        left: 75%;
        animation-delay: 4s;
        animation-duration: 15s;
    }

    /* Animations */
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

    /* Responsive Design */
    @media (max-width: 992px) {
        .hero-container {
            grid-template-columns: 1fr;
            text-align: center;
        }

        .hero-image {
            order: -1;
            max-width: 500px;
            margin: 0 auto;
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

    .imgs {
        top: 30%;
        left: 20%;

        background-repeat: no-repeat;
        background-size: cover;
        z-index: -1;
        position: absolute;
        animation: float 5s infinite linear;
    }
    </style>
</head>

<body>

    <?php
    include 'header.php';
    ?>

    <!--<div class="imgs">
        <img src="dinosaur.png" alt="">
    </div>-->

    <div class="interactive-elements">
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
    </div>


    <!-- Overview Section -->
    <section class="hero">
        <div class="hero-container">
            <h1>
                <div>Welcome to</div>
                <span>Eduktaktika!</span>
            </h1>
            <p>
                EduTaktika is a web-based platform that transforms the way students
                learn Math, English, and Science through interactive, game-based
                presentations. Featuring drag-and-drop tools, visual aids, and
                engaging activities, it makes lessons more dynamic and accessible.
                Designed for elementary students, EduTaktika helps reduce learning
                stress and boosts confidence by turning education into a fun, hands-on
                experience. With a user-friendly interface and real-time feedback, the
                platform empowers teachers to deliver dynamic lessons that inspire
                active participation in core subjects.
            </p>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="benefits">
        <div class="section-title">
            <h2>Our Benefits</h2>
            <p>
                With a dedicated team of experienced educators, state-of-the-art
                facilities, and a comprehensive curriculum, we aim to lay a strong
                foundation for your child's future.
            </p>
        </div>
        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-gamepad"></i>
                </div>
                <h3>Boosts Student Engagement</h3>
                <p>
                    Eduktaktika makes learning fun with interactive games and visual
                    aids that capture student's attention. It keeps them motivated and
                    excited about learning.
                </p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <h3>Reduces Learning Stress</h3>
                <p>
                    The platform's hands-on approach helps ease anxiety, allowing
                    students to learn at their own pace without the fear of making
                    mistakes.
                </p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <h3>Enhances Teacher Efficiency</h3>
                <p>
                    Eduktaktika streamlines lesson planning with easy-to-use tools,
                    saving teachers time and allowing them to focus on delivering
                    quality lessons.
                </p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <h3>Improves Subject Understanding</h3>
                <p>
                    Interactive exercises and visual aids make complex topics in Math,
                    English, and Science easier to understand and remember.
                </p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-hands-helping"></i>
                </div>
                <h3>Promotes Active Learning</h3>
                <p>
                    With drag-and-drop features and clickable elements, Eduktaktika
                    encourages students to engage directly with the material, enhancing
                    retention.
                </p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Supports Secure Learning</h3>
                <p>
                    The platform offers a secure environment for both teachers and
                    students, ensuring privacy and smooth access across devices.
                </p>
            </div>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="mission-vision">
        <div class="section-title">
            <h2>Mission & Vision</h2>
            <p>
                We are here to provide a nurturing and inclusive environment where
                young minds can thrive, fostering a love for learning and personal
                growth.
            </p>
        </div>
        <div class="mv-container">
            <div class="mv-card">
                <h2>Our Mission</h2>
                <p>
                    At Eduktaktika, our mission is to transform the learning experience
                    by leveraging interactive, game-based tools that inspire engagement
                    and foster a love for Math, English, and Science. We are committed
                    to supporting both students and teachers, creating a dynamic
                    environment where learning is fun, accessible, and empowering.
                </p>
            </div>
            <div class="mv-card">
                <h2>Our Vision</h2>
                <p>
                    We envision a future where education is not only informative but
                    also enjoyable, stimulating and building confidence in every
                    student. Eduktaktika aims to be a catalyst for change in education,
                    helping students of all backgrounds develop a lifelong passion for
                    learning.
                </p>
            </div>
        </div>
    </section>

    <?php
    include 'footer.php';
    ?>

</body>

</html>