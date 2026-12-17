<?php
// Include global configuration
require_once $_SERVER['DOCUMENT_ROOT'] . '/eveflow_BI23110315/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EveFlow Go - Where Every Events Flows to You</title>

  <!-- Styles -->
  <link rel="stylesheet" href="<?php echo BASE_PATH_CSS; ?>style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <!-- ======= Hero Section ======= -->
  <header class="hero">
    <div class="overlay"></div>
    <div class="hero-content">
      <img src="<?php echo BASE_PATH_IMG; ?>logo.jpeg" alt="CEMS Logo" class="logo">
      <h1>User Login Page</h1>
    </div>
  </header>

  <!-- ======= Top Navigation ======= -->
  <?php include ROOT_PATH . '/include/topNav.php'; ?>  

  <main>
  <section class="section-content">	   
    <h3>Login to Your Account</h3>
    
    <form action="<?php echo BASE_URL; ?>/auth/login_action.php" method="post">
      
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required>

      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required>

      <button type="submit">Login</button>

      <p>
        <a href="<?php echo BASE_URL; ?>/auth/register.php">Don't have an account? Register here</a><br>
        <a href="<?php echo BASE_URL; ?>/auth/forgot_password.php">Forgot your password?</a>
      </p>
    </form>
  </section>
</main>

  <!-- ======= Footer ======= -->
  <?php include(ROOT_PATH . '/include/footer.php'); ?> 

  <script>
     // Toggle mobile menu
    const menuIcon = document.getElementById('menu-icon');
    const navLinks = document.getElementById('nav-links');
    menuIcon.onclick = () => navLinks.classList.toggle('active');

    document.addEventListener("DOMContentLoaded", () => {
            const form = document.querySelector("form");
            const output = document.getElementById("output");

            form.addEventListener("submit", function (e) {

                // Collect input values
                const email = document.getElementById("email").value.trim();
                const password = document.getElementById("password").value.trim();

                // Validation: email
                if (!email) {
                    alert("Please enter your email.");
                    output.style.color = "red";
                    output.textContent = "Email is required.";
                    return;
                }

                // Validation: password (6–8 characters)
                if (password.length < 6 || password.length > 8) {
                    alert("Password must be between 6 to 8 characters long.");
                    output.style.color = "red";
                    output.textContent = "Password must be between 6 to 8 characters long.";
                    return;
                }

                // Success message
                output.style.color = "green";
                output.innerHTML = `
                    <strong>Login Successful!</strong><br><br>
                    <b>Email:</b> ${email}<br>
                    <b>Password:</b> ${"*".repeat(password.length)}
                `;
            });
        });
    </script>
</body>
</html>
