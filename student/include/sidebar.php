<?php
if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../config.php';
}
?>
<style>
/* Sidebar user card */
.sidebar-user {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px 16px;
    margin: 16px;
    border-radius: 14px;
    background: linear-gradient(
        135deg,
        rgba(255,255,255,0.18),
        rgba(255,255,255,0.06)
    );
    box-shadow: inset 0 0 0 1px rgba(255,255,255,0.15);
}

.sidebar-avatar {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: rgba(255,255,255,0.22);
    display: flex;
    align-items: center;
    justify-content: center;
}

.sidebar-avatar i {
    font-size: 2.2rem;
    color: #fff;
}

.sidebar-user-text {
    display: flex;
    flex-direction: column;
}

.sidebar-name {
    font-size: 0.95rem;
    font-weight: 600;
    color: #fff;
    line-height: 1.2;
}

.sidebar-role {
    font-size: 0.75rem;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: rgba(255,255,255,0.75);
}
</style>
<aside class="sidebar" id="sidebar">
  <nav class="menu">
    <!-- Identity -->
    <div class="sidebar-user">
      <div class="sidebar-avatar">
          <i class="fa fa-user-circle"></i>
      </div>
      <div class="sidebar-user-text">
          <div class="sidebar-name">
              <?= htmlspecialchars($_SESSION['name']) ?>
          </div>
          <div class="sidebar-role">
              <?= htmlspecialchars($_SESSION['role']) ?>
          </div>
      </div>
  </div>

    <!-- Dashboard -->
    <a href="<?= BASE_URL ?>/student/index.php" class="menu-item active">Dashboard</a>

    <!-- Profile -->
    <a href="<?= BASE_URL ?>/student/profile.php" class="menu-item">Profile Management</a>

    <!-- Events Management -->
    <div class="submenu">
      <button class="submenu-toggle">Events Management ▾</button>
      <div class="submenu-content">
        <a href="<?= BASE_URL ?>/student/events/create.php">Create Event</a>
        <a href="<?= BASE_URL ?>/student/events/manage.php">Manage Events</a>
      </div>
    </div>

    <!-- Event Registration -->
    <div class="submenu">
      <button class="submenu-toggle">Event Registration ▾</button>
      <div class="submenu-content">
        <a href="<?= BASE_URL ?>/student/events/browse.php">Browse Events</a>
        <a href="<?= BASE_URL ?>/student/events/my.php">View Registered Events</a>
      </div>
    </div>

    <!-- Reports -->
    <div class="submenu">
      <button class="submenu-toggle">Reports ▾</button>
      <div class="submenu-content">
        <a href="<?= BASE_URL ?>/student/events/report.php">Event Report</a>
      </div>
    </div>

    <!-- Logout -->
    <a href="<?= BASE_URL ?>/auth/logout.php" class="menu-item">Logout</a>
  </nav>
</aside>
