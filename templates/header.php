<?php if (session_status() == PHP_SESSION_NONE) { session_start(); } ?>
<header>
  <div class="header-left">
    <div class="logo-container">
      <div class="logo-icon">
        <svg
          viewBox="0 0 48 48"
          fill="none"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path
            fill-rule="evenodd"
            clip-rule="evenodd"
            d="M24 4H6V17.3333V30.6667H24V44H42V30.6667V17.3333H24V4Z"
            fill="currentColor"
          ></path>
        </svg>
      </div>
      <h2>Pawsitive Match</h2>
    </div>
    <nav>
      <a href="index.php">Home</a>
      <a href="about_us.php">About Us</a>
      <a href="adopt.php">Adopt</a>
      <a href="volunteer.php">Volunteer</a>
      <a href="contact.php">Contact</a>
    </nav>
  </div>
  <div class="header-right">
      <?php if (isset($_SESSION['admin_loggedin']) && $_SESSION['admin_loggedin'] === true): ?>
          <a href="admin_dashboard.php" class="login-button">
              <span class="truncate">Dashboard</span>
          </a>
          <a href="admin_logout.php" class="login-button">
              <span class="truncate">Logout</span>
          </a>
      <?php elseif (isset($_SESSION['user_loggedin']) && $_SESSION['user_loggedin'] === true): ?>
          <a href="user_dashboard.php" class="login-button">Profile</a>
          <a href="logout.php" class="login-button">
              <span class="truncate">Logout</span>
          </a>
      <?php else: ?>
          <a href="login.php" class="login-button">
              <span class="truncate">Login/Register</span>
          </a>
      <?php endif; ?>
  </div>
</header>
