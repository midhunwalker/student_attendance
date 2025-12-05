<!DOCTYPE html>
<html lang="en">
<?php 
session_start();
include('./db_connect.php');
ob_start();
if(!isset($_SESSION['system'])){
  $system = $conn->query("SELECT * FROM system_settings limit 1")->fetch_array();
  foreach($system as $k => $v){
    $_SESSION['system'][$k] = $v;
  }
}
ob_end_flush();
?>
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?php echo $_SESSION['system']['name'] ?></title>

  <?php include('./header.php'); ?>
  <?php 
  if(isset($_SESSION['login_id']))
    header("location:index.php?page=home");
  ?>

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');
    :root {
      --bg: radial-gradient(circle at 20% 20%, rgba(99,102,241,0.18) 0, transparent 30%),
            radial-gradient(circle at 80% 0%, rgba(236,72,153,0.2) 0, transparent 28%),
            #0f172a;
      --card: rgba(15, 23, 42, 0.78);
      --border: rgba(255,255,255,0.08);
      --text: #e2e8f0;
      --muted: #94a3b8;
      --accent: #6366f1;
      --accent-2: #ec4899;
      --shadow: 0 20px 70px rgba(0,0,0,0.35);
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      min-height: 100vh;
      background: var(--bg);
      color: var(--text);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      overflow: hidden;
    }
    main#main {
      width: 100%;
      max-width: 1100px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 32px;
      align-items: center;
    }
    .hero {
      color: var(--text);
      padding: 8px;
      animation: float 8s ease-in-out infinite;
    }
    .hero h1 {
      font-weight: 700;
      font-size: clamp(28px, 4vw, 36px);
      margin: 0 0 12px;
    }
    .hero p {
      margin: 0;
      color: var(--muted);
      line-height: 1.6;
      max-width: 520px;
    }
    .card {
      background: linear-gradient(145deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border: 1px solid var(--border);
      box-shadow: var(--shadow);
      border-radius: 20px;
      padding: 28px;
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
    }
    .brand {
      text-align: center;
      margin-bottom: 18px;
    }
    .brand h4 {
      margin: 0;
      font-weight: 600;
      letter-spacing: 0.2px;
    }
    .form-group {
      margin-bottom: 16px;
    }
    label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      font-size: 14px;
      color: var(--muted);
    }
    .form-control {
      width: 100%;
      border-radius: 12px;
      border: 1px solid var(--border);
      padding: 12px 14px;
      background: rgba(255,255,255,0.02);
      color: var(--text);
      transition: border-color 0.2s, box-shadow 0.2s, transform 0.08s;
    }
    .form-control:focus {
      outline: none;
      border-color: rgba(99,102,241,0.6);
      box-shadow: 0 0 0 4px rgba(99,102,241,0.12);
      transform: translateY(-1px);
    }
    .btn-primary {
      width: 100%;
      border: none;
      border-radius: 12px;
      padding: 12px;
      font-weight: 700;
      letter-spacing: 0.2px;
      color: #fff;
      background: linear-gradient(135deg, var(--accent), var(--accent-2));
      box-shadow: 0 10px 30px rgba(99,102,241,0.35);
      transition: transform 0.1s ease, box-shadow 0.2s ease, filter 0.2s;
    }
    .btn-primary:hover {
      filter: brightness(1.05);
      box-shadow: 0 12px 36px rgba(99,102,241,0.45);
      transform: translateY(-1px);
    }
    .btn-primary:active {
      transform: translateY(0);
      box-shadow: 0 8px 24px rgba(99,102,241,0.35);
    }
    .helper {
      margin-top: 10px;
      text-align: center;
      color: var(--muted);
      font-size: 13px;
    }
    .alert {
      border-radius: 12px;
      padding: 12px 14px;
      font-size: 14px;
      margin-bottom: 12px;
    }
    .alert-danger {
      background: rgba(248,113,113,0.12);
      color: #fecdd3;
      border: 1px solid rgba(248,113,113,0.35);
    }
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-6px); }
    }
    @media (max-width: 640px) {
      body { padding: 16px; }
      .card { padding: 22px; }
    }
  </style>
</head>
<body>
  <main id="main">
    <div class="hero">
      <h1><?php echo $_SESSION['system']['name'] ?></h1>
      <p>Welcome back! Please sign in to continue managing your dashboard. Your credentials are securely processed.</p>
    </div>

    <div class="card">
      <div class="brand">
        <h4>Sign in</h4>
      </div>
      <form id="login-form">
        <div class="form-group">
          <label for="username">Username</label>
          <input autocomplete="username" type="text" id="username" name="username" class="form-control" required>
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input autocomplete="current-password" type="password" id="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn-primary" id="login-btn">Login</button>
        <div class="helper">Trouble signing in? Contact your administrator.</div>
      </form>
    </div>
  </main>

  <a href="#" class="back-to-top" style="display:none;"><i class="icofont-simple-up"></i></a>

  <script>
    $('#login-form').submit(function(e){
      e.preventDefault();
      const $btn = $('#login-btn');
      $btn.prop('disabled', true).text('Logging in...');
      if($(this).find('.alert-danger').length > 0 )
        $(this).find('.alert-danger').remove();
      $.ajax({
        url:'ajax.php?action=login',
        method:'POST',
        data:$(this).serialize(),
        error: err => {
          console.log(err);
          $btn.prop('disabled', false).text('Login');
        },
        success: function(resp){
          if(resp == 1){
            location.href ='index.php?page=home';
          } else {
            $('#login-form').prepend('<div class="alert alert-danger">Username or password is incorrect.</div>');
            $btn.prop('disabled', false).text('Login');
          }
        }
      });
    });
  </script>
</body>
</html>
