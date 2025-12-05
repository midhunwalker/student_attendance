<!DOCTYPE html>
<html lang="en">
<?php session_start(); ?>
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?php echo isset($_SESSION['system']['name']) ? $_SESSION['system']['name'] : '' ?></title>

  <?php
    if(!isset($_SESSION['login_id']))
      header('location:login.php');
    include('./header.php'); 
    // include('./auth.php'); 
  ?>

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@500;600&display=swap');
    :root {
      --bg: radial-gradient(circle at 20% 20%, rgba(99,102,241,0.16) 0, transparent 30%),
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
    body{
      margin: 0;
      font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
    }
    /* Anchor main content to the top and remove extra gaps */
    main#view-panel {
      display: block;
      padding: 18px;
      min-height: calc(100vh - 60px);
    }
    /* Remove top margins/padding from the first child to avoid big gaps */
    #view-panel > .container-fluid:first-child,
    #view-panel > .row:first-child,
    #view-panel > .card:first-child {
      margin-top: 0 !important;
      padding-top: 0 !important;
    }

    /* Cards and modals */
    .card,
    .modal-content {
      background: linear-gradient(145deg, rgba(255,255,255,0.02), rgba(255,255,255,0.04));
      border: 1px solid var(--border);
      border-radius: 16px;
      box-shadow: var(--shadow);
      color: var(--text);
    }

    /* Modals */
    .modal-dialog.large { width: 80% !important; max-width: unset; }
    .modal-dialog.mid-large { width: 50% !important; max-width: unset; }
    #viewer_modal .btn-close {
      position: absolute;
      z-index: 5;
      background: rgba(255,255,255,0.08);
      border: 1px solid var(--border);
      color: #fff;
      font-size: 22px;
      top: 10px;
      right: 10px;
      border-radius: 50%;
      width: 38px;
      height: 38px;
      display: grid;
      place-items: center;
    }
    #viewer_modal .modal-dialog {
      width: 80%;
      max-width: unset;
      height: 90%;
      max-height: unset;
    }
    #viewer_modal .modal-content {
      background: #0b1220;
      border: unset;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    #viewer_modal img,
    #viewer_modal video{
      max-height: 100%;
      max-width: 100%;
      border-radius: 12px;
    }

    /* Toast */
    #alert_toast {
      background: #111827;
      border: 1px solid var(--border);
      border-radius: 14px;
      box-shadow: 0 12px 40px rgba(0,0,0,0.35);
      overflow: hidden;
    }
    #alert_toast .toast-body { color: #e5e7eb; font-weight: 600; }

    /* Buttons */
    .btn-primary {
      background: linear-gradient(135deg, var(--accent), var(--accent-2));
      border: none;
      border-radius: 12px;
      font-weight: 700;
      box-shadow: 0 10px 30px rgba(99,102,241,0.35);
      transition: transform 0.1s ease, box-shadow 0.2s ease, filter 0.2s;
    }
    .btn-primary:hover { filter: brightness(1.05); transform: translateY(-1px); box-shadow: 0 12px 36px rgba(99,102,241,0.45); }
    .btn-primary:active { transform: translateY(0); box-shadow: 0 8px 24px rgba(99,102,241,0.35); }
    .btn-secondary { border-radius: 12px; }

    /* Preloader overlay */
    #preloader, #preloader2 {
      position: fixed;
      inset: 0;
      background: rgba(15,23,42,0.55);
      z-index: 9999;
      display: grid;
      place-items: center;
    }
    .spinner {
      width: 42px;
      height: 42px;
      border: 4px solid rgba(255,255,255,0.2);
      border-top-color: #fff;
      border-radius: 50%;
      animation: spin 0.8s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* Back to top */
    .back-to-top {
      background: linear-gradient(135deg, var(--accent), var(--accent-2));
      box-shadow: 0 10px 30px rgba(99,102,241,0.4);
      color: #fff !important;
    }
  </style>
</head>

<body>
  <?php include 'topbar.php' ?>
  <?php include 'navbar.php' ?>

  <div class="toast" id="alert_toast" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-body text-white"></div>
  </div>
  
  <main id="view-panel">
    <?php $page = isset($_GET['page']) ? $_GET['page'] :'home'; ?>
    <?php include $page.'.php' ?>
  </main>

  <div id="preloader"><div class="spinner"></div></div>
  <a href="#" class="back-to-top"><i class="icofont-simple-up"></i></a>

  <div class="modal fade" id="confirm_modal" role='dialog'>
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Confirmation</h5></div>
        <div class="modal-body"><div id="delete_content"></div></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" id='confirm' onclick="">Continue</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="uni_modal" role='dialog'>
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header"><h5 class="modal-title"></h5></div>
        <div class="modal-body"></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" id='submit' onclick="$('#uni_modal form').submit()">Save</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="viewer_modal" role='dialog'>
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <button type="button" class="btn-close" data-dismiss="modal"><span class="fa fa-times"></span></button>
        <img src="" alt="">
      </div>
    </div>
  </div>

  <script>
    window.start_load = function(){
      $('body').prepend('<div id="preloader2"><div class="spinner"></div></div>')
    }
    window.end_load = function(){
      $('#preloader2').fadeOut('fast', function() { $(this).remove(); })
    }
    window.viewer_modal = function($src = ''){
      start_load()
      var t = $src.split('.')
      t = t[1]
      var view = (t =='mp4')
        ? $("<video src='"+$src+"' controls autoplay></video>")
        : $("<img src='"+$src+"' />")
      $('#viewer_modal .modal-content video,#viewer_modal .modal-content img').remove()
      $('#viewer_modal .modal-content').append(view)
      $('#viewer_modal').modal({ show:true, backdrop:'static', keyboard:false, focus:true })
      end_load()  
    }
    window.uni_modal = function($title = '' , $url='',$size=""){
      start_load()
      $.ajax({
        url:$url,
        error:err=>{
          console.log(err)
          alert("An error occurred")
        },
        success:function(resp){
          if(resp){
            $('#uni_modal .modal-title').html($title)
            $('#uni_modal .modal-body').html(resp)
            if($size != ''){
              $('#uni_modal .modal-dialog').addClass($size)
            }else{
              $('#uni_modal .modal-dialog').removeAttr("class").addClass("modal-dialog modal-md")
            }
            $('#uni_modal').modal({ show:true, backdrop:'static', keyboard:false, focus:true })
            end_load()
          }
        }
      })
    }
    window._conf = function($msg='',$func='',$params = []){
      $('#confirm_modal #confirm').attr('onclick',$func+"("+$params.join(',')+")")
      $('#confirm_modal .modal-body').html($msg)
      $('#confirm_modal').modal('show')
    }
    window.alert_toast= function($msg = 'TEST',$bg = 'success'){
      $('#alert_toast').removeClass('bg-success bg-danger bg-info bg-warning')
      if($bg == 'success') $('#alert_toast').addClass('bg-success')
      if($bg == 'danger') $('#alert_toast').addClass('bg-danger')
      if($bg == 'info') $('#alert_toast').addClass('bg-info')
      if($bg == 'warning') $('#alert_toast').addClass('bg-warning')
      $('#alert_toast .toast-body').html($msg)
      $('#alert_toast').toast({delay:3000}).toast('show');
    }
    $(document).ready(function(){
      $('#preloader').fadeOut('fast', function() { $(this).remove(); })
    })
    $('.datetimepicker').datetimepicker({
      format:'Y/m/d H:i',
      startDate: '+3d'
    })
    $('.select2').select2({
      placeholder:"Please select here",
      width: "100%"
    })
  </script>
</body>
</html>
