<style>
  @import url('https://fonts.googleapis.com/css2?family=Inter:wght@500;600&display=swap');
  :root {
    --bg: #0b1220;
    --panel: rgba(15, 23, 42, 0.9);
    --border: rgba(255,255,255,0.06);
    --text: #e2e8f0;
    --muted: #94a3b8;
    --accent: #6366f1;
    --accent-2: #ec4899;
  }
  nav#sidebar {
    width: 260px;
    min-height: 100vh;
    background: linear-gradient(180deg, rgba(99,102,241,0.18), rgba(15,23,42,0.94));
    color: var(--text);
    font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
    border-right: 1px solid var(--border);
    box-shadow: 10px 0 30px rgba(0,0,0,0.28);
    padding: 18px 14px;
    position: sticky;
    top: 0;
  }
  .sidebar-list {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }
  .sidebar-list a {
    color: var(--text);
    text-decoration: none;
    border-radius: 12px;
    padding: 12px 14px;
    display: grid;
    grid-template-columns: 26px 1fr;
    column-gap: 10px;
    align-items: center;
    font-weight: 600;
    position: relative;
    transition: background 0.2s ease, color 0.2s ease, transform 0.08s ease;
  }
  .sidebar-list a .icon-field {
    width: 26px;
    height: 26px;
    display: grid;
    place-items: center;
    color: var(--muted);
  }
  .sidebar-list a:hover {
    background: rgba(255,255,255,0.06);
    color: #fff;
    transform: translateX(2px);
  }
  .sidebar-list a.active {
    background: linear-gradient(135deg, var(--accent), var(--accent-2));
    color: #fff;
    box-shadow: 0 10px 24px rgba(99,102,241,0.35);
  }
  .sidebar-list a.active .icon-field { color: #fff; }
  .sidebar-divider {
    margin: 10px 0 6px;
    height: 1px;
    background: var(--border);
  }
</style>

<nav id="sidebar" class="mx-lt-5">
  <div class="sidebar-list">
    <a href="index.php?page=home" class="nav-item nav-home">
      <span class="icon-field"><i class="fa fa-tachometer-alt"></i></span> Dashboard
    </a>

    <?php if($_SESSION['login_faculty_id'] <= 0): ?>
      <a href="index.php?page=courses" class="nav-item nav-courses">
        <span class="icon-field"><i class="fa fa-th-list"></i></span> Course
      </a>
      <a href="index.php?page=subjects" class="nav-item nav-subjects">
        <span class="icon-field"><i class="fa fa-book"></i></span> Subject
      </a>
      <a href="index.php?page=class" class="nav-item nav-class">
        <span class="icon-field"><i class="fa fa-list-alt"></i></span> Class
      </a>
      <a href="index.php?page=faculty" class="nav-item nav-faculty">
        <span class="icon-field"><i class="fa fa-user-tie"></i></span> Faculty
      </a>
      <a href="index.php?page=students" class="nav-item nav-students">
        <span class="icon-field"><i class="fa fa-user-friends"></i></span> Student
      </a>
      <a href="index.php?page=class_subject" class="nav-item nav-class_subject">
        <span class="icon-field"><i class="fa fa-user-friends"></i></span> Class per Subject
      </a>
    <?php endif; ?>

    <div class="sidebar-divider"></div>

    <a href="index.php?page=check_attendance" class="nav-item nav-check_attendance">
      <span class="icon-field"><i class="fa fa-tasks"></i></span> Check Attendance
    </a>
    <a href="index.php?page=attendance_record" class="nav-item nav-attendance_record">
      <span class="icon-field"><i class="fa fa-tasks"></i></span> Attendance Record
    </a>
    <a href="index.php?page=attendance_report" class="nav-item nav-attendance_report">
      <span class="icon-field"><i class="fa fa-tasks"></i></span> Attendance Report
    </a>

    <?php if($_SESSION['login_type'] == 1): ?>
      <a href="index.php?page=users" class="nav-item nav-users">
        <span class="icon-field"><i class="fa fa-users"></i></span> Users
      </a>
      <!-- <a href="index.php?page=site_settings" class="nav-item nav-site_settings">
        <span class="icon-field"><i class="fa fa-cogs text-danger"></i></span> System Settings
      </a> -->
    <?php endif; ?>
  </div>
</nav>

<script>
  $('.nav_collapse').click(function(){
    $($(this).attr('href')).collapse()
  })
  $('.nav-<?php echo isset($_GET['page']) ? $_GET['page'] : '' ?>').addClass('active')
</script>
