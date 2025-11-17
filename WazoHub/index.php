<?php
session_start();
require_once "db_connect.php";

// SIGN UP
if (isset($_POST['signup'])) {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // Prevent admin self-signup
    if ($role === 'admin') {
        echo "<script>alert('You cannot register as an admin.');</script>";
        exit();
    }

    // Check if email exists
    $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Email already exists. Try logging in.');</script>";
    } else {
        $stmt = $conn->prepare("INSERT INTO users(fullname, email, password, role, status) VALUES (?, ?, ?, ?, 'inactive')");
        $stmt->bind_param("ssss", $fullname, $email, $password, $role);
        if ($stmt->execute()) {
            echo "<script>alert('Account created! Wait for admin activation.');</script>";
        } else {
            echo "<script>alert('Error creating account. Try again.');</script>";
        }
    }
}

// SIGN IN
if (isset($_POST['signin'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // ✅ Default admin fallback
    if ($email === 'admin@wazohub.org' && $password === 'Wazo@123') {
        $_SESSION['user'] = [
            'id' => 0, // arbitrary ID for default admin
            'fullname' => 'Lawrie',
            'email' => $email,
            'role' => 'admin',
            'status' => 'active'
        ];
        header("Location: admin-dashboard.php");
        exit();
    }

    // Fetch user from DB
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Check activation for non-admins
        if ($user['role'] !== 'admin' && $user['status'] !== 'active') {
            echo "<script>alert('Your account is not activated yet. Please wait for admin approval.');</script>";
            exit();
        }

        if (password_verify($password, $user['password'])) {
            // Store full user info in session
            $_SESSION['user'] = $user;

            // Redirect based on role
            switch ($user['role']) {
                case 'admin':
                    header("Location: admin-dashboard.php");
                    exit();
                case 'student':
                    header("Location: student-dashboard.php");
                    exit();
                case 'mentor':
                    header("Location: mentor-dashboard.php");
                    exit();
                default:
                    echo "<script>alert('Unknown role.');</script>";
            }
        } else {
            echo "<script>alert('Invalid password.');</script>";
        }
    } else {
        echo "<script>alert('No account found with that email.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Wazo Hub | Innovation Starts Here</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body { background: #fff; color: #333; scroll-behavior: smooth; }

    /* Navbar */
    header {
      position: fixed; top: 0; left: 0; width: 100%;
      background: rgba(255,255,255,0.95);
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      z-index: 1000;
      display: flex; justify-content: space-between; align-items: center;
      padding: 15px 8%; transition: 0.3s;
    }
    header.scrolled { background: #fff; }
    .logo { font-size: 1.6em; font-weight: 700; color: #1e3c72; letter-spacing: 1px; }
    nav ul { display: flex; list-style: none; }
    nav ul li { margin-left: 25px; }
    nav ul li a { text-decoration: none; color: #333; font-weight: 500; transition: 0.3s; }
    nav ul li a:hover { color: #1e3c72; }
    .btn-primary { background: #1e3c72; color: #fff; padding: 10px 20px; border-radius: 8px; text-decoration: none; transition: 0.3s; }
    .btn-primary:hover { background: #2a5298; }

    /* Hero */
    .hero {
      height: 100vh;
      background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.6)),
      url('https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
      display: flex; flex-direction: column; justify-content: center; align-items: center;
      color: #fff; text-align: center; padding: 0 20px;
    }
    .hero h1 { font-size: 3.5em; margin-bottom: 15px; }
    .hero p { font-size: 1.2em; max-width: 700px; margin: 0 auto 25px; opacity: 0.9; }

    /* About */
    section { padding: 80px 10%; }
    .about { display: flex; align-items: center; gap: 40px; flex-wrap: wrap; }
    .about img { width: 45%; border-radius: 16px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); height: 350px; object-fit: cover; }
    .about-content { flex: 1; }
    .about h2 { font-size: 2.2em; color: #1e3c72; margin-bottom: 15px; }
    .about p { font-size: 1.1em; line-height: 1.7; color: #555; }

    /* Programs */
    #programs h2 { text-align: center; color: #1e3c72; margin-bottom: 20px; }
    .programs {
      display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 25px; margin-top: 30px;
    }
    .program { background: #f8faff; border-radius: 12px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: 0.3s; }
    .program img { width: 100%; height: 200px; object-fit: cover; }
    .program:hover { transform: translateY(-5px); }
    .program h3 { color: #1e3c72; margin: 15px; }
    .program p { margin: 0 15px 20px; color: #555; }

    /* Auth */
    #authSection { background: #f3f6fc; padding: 100px 10%; text-align: center; }
    .auth-container {
      background: #fff; border-radius: 14px; box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      display: flex; flex-wrap: wrap; max-width: 900px; margin: 0 auto; overflow: hidden;
    }
    .auth-left {
      flex: 1; background: url('https://imgs.search.brave.com/AI6Wvv3fkBkgwJgdFBUdY4A-1ti-3ndOj6kEm9mTtNY/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9tZWRp/YS5pc3RvY2twaG90/by5jb20vaWQvMjE2/Nzc0MDE4MS9waG90/by9hLWxpYnJhcnlz/LXF1aWV0LWVtYnJh/Y2Utcm93cy1vZi1i/b29rcy1saW5pbmct/d29vZGVuLXNoZWx2/ZXMuanBnP3M9NjEy/eDYxMiZ3PTAmaz0y/MCZjPWYtV0V6dHNS/QjZwUXZsZmhuTEQ1/OGZzcWVqaDJnb1la/ZkxpS1ZKUVBHLUE9') center/cover no-repeat;
      min-height: 400px;
    }
    .auth-right { flex: 1; padding: 40px; }
    form { display: flex; flex-direction: column; gap: 10px; }
    input, select {
      padding: 12px; border: 1px solid #ccc; border-radius: 8px;
    }
    button {
      background: #1e3c72; color: #fff; padding: 12px;
      border: none; border-radius: 8px; font-size: 16px; transition: 0.3s;
    }
    button:hover { background: #2a5298; }
    .switch-link { margin-top: 10px; font-size: 14px; }
    .switch-link a { color: #1e3c72; text-decoration: underline; cursor: pointer; }

    footer { text-align: center; background: #1e3c72; color: #fff; padding: 25px 0; margin-top: 60px; }

    @media (max-width: 800px) {
      header { padding: 10px 5%; }
      .about { flex-direction: column; text-align: center; }
      .about img { width: 100%; }
      .auth-container { flex-direction: column; }
      .auth-left { display: none; }
    }
  </style>
</head>
<body>

<header>
  <div class="logo">Wazo Hub</div>
  <nav>
    <ul>
      <li><a href="#home">Home</a></li>
      <li><a href="#about">About</a></li>
      <li><a href="#programs">Programs</a></li>
      <li><a href="#authSection">Login</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
  </nav>
  <a href="#authSection" class="btn-primary">Join Now</a>
</header>

<section class="hero" id="home">
   <h1>Empowering Students, Mentors & Innovators</h1>
   <p>Connect, learn, and grow together in a community that values mentorship, innovation, and knowledge sharing.</p>
   <a href="#authSection" class="btn-primary">Get Started</a>
</section>

<section class="about" id="about">
  <img src="https://images.unsplash.com/photo-1600880292089-90a7e086ee0c?auto=format&fit=crop&w=800&q=80" alt="About Wazo Hub">
  <div class="about-content">
    <h2>About Wazo Hub</h2>
    <p>Wazo Hub connects students, mentors, and innovators across Africa to inspire creativity, collaboration, and real-world impact.</p>
  </div>
</section>

<section id="programs">
  <h2>Our Programs</h2>
  <div class="programs">
    <div class="program">
      <img src="https://images.unsplash.com/photo-1560264418-c4445382edbc?auto=format&fit=crop&w=800&q=80" alt="Mentorship">
      <h3>Mentorship Program</h3>
      <p>Connect with industry professionals who guide you through your innovation journey.</p>
    </div>
    <div class="program">
      <img src="https://images.unsplash.com/photo-1556761175-4b46a572b786?auto=format&fit=crop&w=800&q=80" alt="Startup Acceleration">
      <h3>Startup Acceleration</h3>
      <p>Transform your idea into a startup with structured mentor support.</p>
    </div>
    <div class="program">
      <img src="https://imgs.search.brave.com/XDDw7Yyv6lgw0aZo-FcK69AhN3cyIlivgCoDd-xIIcw/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly93d3cu/cGlvbmVlcmxhYi5k/ZS93cC1jb250ZW50/L3VwbG9hZHMvcGlv/bmVlci1sYWItaW5u/b3ZhdGlvbi1jaGFs/bGVuZ2UtMi0xNjAw/eDY2Ny5qcGc" alt="Innovation Challenges">
      <h3>Innovation Challenges</h3>
      <p>Work on real-world problems and craft sustainable solutions.</p>
    </div>
  </div>
</section>

<section id="authSection">
  <div class="auth-container" id="authContainer">
    <div class="auth-left"></div>
    <div class="auth-right">
      <!-- Login -->
      <div class="signin-panel">
        <form method="POST" action="">
          <h2>Sign In</h2>
          <input type="email" name="email" placeholder="Email" required>
          <input type="password" name="password" placeholder="Password" required>
          <button type="submit" name="signin">Sign In</button>
          <div class="switch-link">Don’t have an account? <a id="showSignup">Sign Up</a></div>
        </form>
      </div>

      <!-- Signup -->
      <div class="signup-panel" style="display:none;">
        <form method="POST" action="">
          <h2>Create Account</h2>
          <input type="text" name="fullname" placeholder="Full Name" required>
          <input type="email" name="email" placeholder="Email" required>
          <input type="password" name="password" placeholder="Password" required>
          <select name="role" required>
            <option value="">Select Role</option>
            <option value="student">Student</option>
            <option value="mentor">Mentor</option>
          </select>
          <button type="submit" name="signup">Sign Up</button>
          <div class="switch-link">Already have an account? <a id="showSignin">Sign In</a></div>
        </form>
      </div>
    </div>
  </div>
</section>
<!-- Contact Section -->
<section id="contact" class="contact-section">
  <div class="contact-container">
    <div class="contact-text">
      <h2>Contact Us</h2>
      <p>We’d love to hear from you! Whether you have a question about mentorship, programs, or partnership opportunities, our team is here to help you connect and innovate.</p>
      <div class="contact-info">
        <p><strong>Email:</strong> info@wazohub.org</p>
        <p><strong>Phone:</strong> +254 716 603 708</p>
        <p><strong>Location:</strong> Zetech University, Nairobi, Kenya</p>
      </div>
    </div>
    <div class="contact-form">
      <form method="POST" action="contact_submit.php">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
        <button type="submit">Send Message</button>
      </form>
    </div>
  </div>
</section>

<style>
  .contact-section {
    background: linear-gradient(rgba(30, 60, 114, 0.8), rgba(42, 82, 152, 0.8)),
      url('https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
    color: #fff;
    padding: 100px 10%;
  }

  .contact-container {
    display: flex;
    flex-wrap: wrap;
    gap: 40px;
    justify-content: space-between;
    align-items: center;
  }

  .contact-text {
    flex: 1;
    min-width: 280px;
  }

  .contact-text h2 {
    font-size: 2.2em;
    margin-bottom: 15px;
  }

  .contact-text p {
    font-size: 1.1em;
    line-height: 1.6;
    margin-bottom: 20px;
  }

  .contact-info p {
    font-size: 1em;
    margin: 5px 0;
  }

  .contact-form {
    flex: 1;
    min-width: 320px;
    background: rgba(255, 255, 255, 0.1);
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
  }

  .contact-form input,
  .contact-form textarea {
    width: 100%;
    padding: 12px;
    margin-bottom: 12px;
    border: none;
    border-radius: 8px;
    outline: none;
  }

  .contact-form input::placeholder,
  .contact-form textarea::placeholder {
    color: #555;
  }

  .contact-form button {
    width: 100%;
    padding: 12px;
    background: #fff;
    color: #1e3c72;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    transition: 0.3s;
    cursor: pointer;
  }

  .contact-form button:hover {
    background: #2a5298;
    color: #fff;
  }

  @media (max-width: 800px) {
    .contact-container {
      flex-direction: column;
      text-align: center;
    }
  }
</style>


<footer>
  <p>&copy; <?= date('Y') ?> Wazo Hub. Empowering Innovation in Africa. Built by MJLTechs.</p>
</footer>

<script>
  const header = document.querySelector("header");
  window.addEventListener("scroll", () => {
    header.classList.toggle("scrolled", window.scrollY > 50);
  });

  const showSignup = document.getElementById("showSignup");
  const showSignin = document.getElementById("showSignin");
  const signinPanel = document.querySelector(".signin-panel");
  const signupPanel = document.querySelector(".signup-panel");

  showSignup.addEventListener("click", () => {
    signinPanel.style.display = "none";
    signupPanel.style.display = "block";
  });
  showSignin.addEventListener("click", () => {
    signupPanel.style.display = "none";
    signinPanel.style.display = "block";
  });
</script>

</body>
</html>
