<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login/Register</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background: #d7fbe8 url('https://png.pngtree.com/thumb_back/fw800/background/20230425/pngtree-cartoon-children-learning-education-background-image_2499646.jpg') no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 40px 20px;
      font-size: 14px;
    }

    .container {
      width: 100%;
      max-width: 720px; /* Keep large size for register */
      background: #eaffef;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
      padding: 20px 0;
    }

    .form-wrapper {
      display: none;
      padding: 0 20px;
    }

    .form-wrapper.active-form {
      display: block;
    }

    .login-wrapper {
      max-width: 400px; /* Shrink login form only */
      margin: 0 auto;
    }

    .toggle-switch {
      display: flex;
      justify-content: space-between;
      background: #e0e0e0;
      border-radius: 50px;
      padding: 5px;
      width: 220px;
      margin: 0 auto 20px auto;
      position: relative;
    }

    .toggle-btn {
      flex: 1;
      padding: 8px 0;
      text-align: center;
      border-radius: 50px;
      cursor: pointer;
      font-weight: 600;
      z-index: 2;
      position: relative;
      transition: color 0.3s;
      font-size: 14px;
    }

    .active {
      color: #fff;
    }

    .slider {
      position: absolute;
      height: 90%;
      width: 50%;
      top: 5%;
      left: 0;
      background-color: #00c776;
      border-radius: 50px;
      z-index: 1;
      transition: all 0.3s ease;
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 10px;
      margin-bottom: 10px;
    }

    .form-row {
      display: flex;
      flex-direction: column;
      margin-bottom: 10px;
    }

    label {
      margin-bottom: 4px;
      font-size: 13px;
      color: #333;
      font-weight: 500;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"],
    input[type="date"] {
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    .checkbox-row {
      display: flex;
      align-items: center;
      margin-bottom: 12px;
      font-size: 13px;
    }

    .checkbox-row input {
      margin-right: 6px;
    }

    .btn {
      padding: 10px;
      width: 100%;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
      font-weight: bold;
    }

    .btn-primary {
      background-color: #00c776;
      color: white;
      margin-bottom: 8px;
    }

    .btn-secondary {
      background-color: #c9ffe1;
      color: #000;
      border: 1px solid #00c776;
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Toggle Switch -->
    <div class="toggle-switch">
      <div id="loginBtn" class="toggle-btn active">Login</div>
      <div id="registerBtn" class="toggle-btn">Register</div>
      <div class="slider" id="slider"></div>
    </div>

    <!-- Login Form Wrapper -->
    <div id="loginForm" class="form-wrapper active-form login-wrapper">
      <form onsubmit="handleLogin(event)">
        <div class="form-row">
          <label>Email</label>
          <input type="email" required placeholder="Email">
        </div>
        <div class="form-row">
          <label>Password</label>
          <input type="password" required placeholder="Password">
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
      </form>
    </div>

    <!-- Register Form Wrapper -->
    <div id="registerForm" class="form-wrapper register-wrapper">
      <form onsubmit="handleRegister(event)">
        <div class="form-grid">
          <div class="form-row">
            <label>First Name</label>
            <input type="text" required placeholder="First Name">
          </div>
          <div class="form-row">
            <label>Middle Name</label>
            <input type="text" placeholder="Middle Name">
          </div>
          <div class="form-row">
            <label>Last Name</label>
            <input type="text" required placeholder="Last Name">
          </div>
        </div>

        <div class="form-row">
          <label>Address</label>
          <input type="text" required placeholder="Address">
        </div>

        <div class="form-grid">
          <div class="form-row">
            <label>Grade Level</label>
            <input type="text" required placeholder="Grade Level">
          </div>
          <div class="form-row">
            <label>Subject</label>
            <input type="text" required placeholder="Subject">
          </div>
          <div class="form-row">
            <label>Section</label>
            <input type="text" required placeholder="Section">
          </div>
        </div>

        <div class="form-grid">
          <div class="form-row">
            <label>Age*</label>
            <input type="text" required placeholder="Age">
          </div>
          <div class="form-row">
            <label>Birth Date*</label>
            <input type="date" required>
          </div>
          <div class="form-row">
            <label>Gender*</label>
            <input type="text" required placeholder="Gender">
          </div>
        </div>

        <div class="form-row">
          <label>Email*</label>
          <input type="email" required placeholder="Your email">
        </div>

        <div class="form-row">
          <label>Password*</label>
          <input type="password" required placeholder="Create a password">
        </div>

        <div class="form-row">
          <label>Confirm Password*</label>
          <input type="password" required placeholder="Confirm your password">
        </div>

        <div class="checkbox-row">
          <input type="checkbox" required>
          <label>I agree to all Terms of Service and Privacy policy</label>
        </div>

        <button type="submit" class="btn btn-primary">Create Account</button>
        <button type="button" class="btn btn-secondary" onclick="switchToLogin()">SIGN IN NOW</button>
      </form>
    </div>
  </div>

  <script>
    const loginBtn = document.getElementById('loginBtn');
    const registerBtn = document.getElementById('registerBtn');
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const slider = document.getElementById('slider');

    loginBtn.addEventListener('click', () => {
      loginForm.classList.add('active-form');
      registerForm.classList.remove('active-form');
      slider.style.left = '0%';
      loginBtn.classList.add('active');
      registerBtn.classList.remove('active');
    });

    registerBtn.addEventListener('click', () => {
      loginForm.classList.remove('active-form');
      registerForm.classList.add('active-form');
      slider.style.left = '50%';
      loginBtn.classList.remove('active');
      registerBtn.classList.add('active');
    });

    function switchToLogin() {
      loginBtn.click();
    }

    function handleLogin(e) {
      e.preventDefault();
      alert("Logged in successfully!");
    }

    function handleRegister(e) {
      e.preventDefault();
      alert("Account created successfully!");
    }
  </script>
</body>
</html>
