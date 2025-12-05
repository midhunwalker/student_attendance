<?php include 'db_connect.php' ?>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Inter:wght@500;600&display=swap');
  body {
    font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
    background: radial-gradient(circle at 20% 20%, rgba(99,102,241,0.15) 0, transparent 32%),
                radial-gradient(circle at 80% 0%, rgba(236,72,153,0.18) 0, transparent 28%),
                #0f172a;
    color: #e2e8f0;
    min-height: 100vh;
  }
  .container-fluid {
    padding: 24px;
  }
  .welcome-card {
    border: 1px solid rgba(255,255,255,0.08);
    background: linear-gradient(145deg, rgba(255,255,255,0.02), rgba(255,255,255,0.04));
    border-radius: 18px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.35);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    padding: 22px 24px;
    position: relative;
    overflow: hidden;
  }
  .welcome-card:before {
    content: '';
    position: absolute;
    inset: -80% 60% auto auto;
    width: 260px;
    height: 260px;
    background: radial-gradient(circle, rgba(99,102,241,0.35), transparent 60%);
    transform: rotate(20deg);
    pointer-events: none;
  }
  .welcome-title {
    font-weight: 700;
    font-size: clamp(22px, 2.6vw, 28px);
    margin: 0;
  }
  .welcome-sub {
    color: #94a3b8;
    margin: 6px 0 0;
  }
  hr {
    border-color: rgba(255,255,255,0.08);
    margin: 14px 0 0;
  }

  /* Image carousel improvements */
  .imgs { margin: .5em; }
  .imgs img { max-width: 100%; max-height: 100%; cursor: pointer; }
  #imagesCarousel,
  #imagesCarousel .carousel-inner,
  #imagesCarousel .carousel-item {
    height: 60vh !important;
    background: #0b1220;
    border-radius: 14px;
    overflow: hidden;
  }
  #imagesCarousel .carousel-item,
  #imagesCarousel .carousel-item.active,
  #imagesCarousel .carousel-item-next {
    display: flex !important;
    align-items: center;
    justify-content: center;
  }
  #imagesCarousel img {
    width: auto !important;
    height: auto !important;
    max-height: 100% !important;
    max-width: 100% !important;
    object-fit: contain;
  }

  /* Utility */
  .text-muted-2 { color: #94a3b8; }
  .btn-gradient {
    background: linear-gradient(135deg, #6366f1, #ec4899);
    color: #fff;
    border: none;
    border-radius: 12px;
    padding: 10px 16px;
    font-weight: 700;
    box-shadow: 0 10px 30px rgba(99,102,241,0.35);
    transition: transform 0.1s ease, box-shadow 0.2s ease, filter 0.2s;
  }
  .btn-gradient:hover {
    filter: brightness(1.05);
    transform: translateY(-1px);
    box-shadow: 0 12px 36px rgba(99,102,241,0.45);
  }
  .btn-gradient:active {
    transform: translateY(0);
    box-shadow: 0 8px 24px rgba(99,102,241,0.35);
  }

  /* Summary icon positioning kept for compatibility */
  span.float-right.summary_icon {
    font-size: 3rem;
    position: absolute;
    right: 1rem;
    top: 0;
    color: #6366f1;
    opacity: 0.35;
  }

  @media (max-width: 768px) {
    .container-fluid { padding: 18px; }
    .welcome-card { padding: 18px; }
  }
</style>

<div class="container-fluid">
  <div class="row mt-2">
    <div class="col-lg-12">
      <div class="welcome-card">
        <span class="float-right summary_icon"><i class="fa fa-smile"></i></span>
        <h2 class="welcome-title">Welcome back, <?php echo $_SESSION['login_name']; ?>!</h2>
        <p class="welcome-sub">Here’s a quick look at your workspace. Jump back in whenever you’re ready.</p>
        <hr>
      </div>
    </div>
  </div>
</div>

<script>
  $('#manage-records').submit(function(e){
    e.preventDefault()
    start_load()
    $.ajax({
      url:'ajax.php?action=save_track',
      data: new FormData($(this)[0]),
      cache: false,
      contentType: false,
      processData: false,
      method: 'POST',
      type: 'POST',
      success:function(resp){
        resp = JSON.parse(resp)
        if(resp.status==1){
          alert_toast("Data successfully saved",'success')
          setTimeout(function(){
            location.reload()
          },800)
        }
      }
    })
  })
  $('#tracking_id').on('keypress',function(e){
    if(e.which == 13){
      get_person()
    }
  })
  $('#check').on('click',function(e){
    get_person()
  })
  function get_person(){
    start_load()
    $.ajax({
      url:'ajax.php?action=get_pdetails',
      method:"POST",
      data:{tracking_id : $('#tracking_id').val()},
      success:function(resp){
        if(resp){
          resp = JSON.parse(resp)
          if(resp.status == 1){
            $('#name').html(resp.name)
            $('#address').html(resp.address)
            $('[name="person_id"]').val(resp.id)
            $('#details').show()
            end_load()
          }else if(resp.status == 2){
            alert_toast("Unknown tracking id.",'danger');
            end_load();
          }
        }
      }
    })
  }
</script>
