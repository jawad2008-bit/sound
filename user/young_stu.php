<?php 
include('header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Young Stunners - Artist Page</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body {
      background: #0c0c0cea;
      color: #fff;
      font-family: 'Segoe UI', sans-serif;
    }

    .con {
      background: #1b1818ea;
      width: 1110px;
      height: 30vh;
    }

    .elements_title {
      font-size: 28px;
      font-weight: bold;
      margin-bottom: 30px;
      text-align: center;
    }

    .milestone, .icon_box {
      background: rgba(255, 255, 255, 0.05);
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 20px;
    }

    .milestone_icon img, .ib_icon img {
      width: 40px;
      margin-right: 15px;
    }

    .circle-loader {
      position: relative;
      width: 100px;
      height: 100px;
      margin: 0 auto;
    }

    .circle-loader svg {
      width: 100px;
      height: 100px;
      transform: rotate(-90deg);
    }

    .circle-loader circle {
      fill: none;
      stroke-width: 10;
      stroke-linecap: round;
    }

    .circle-loader circle:nth-child(1) {
      stroke: #ddd;
    }

    .circle-loader circle:nth-child(2) {
      stroke: #ee59609a;
      stroke-dasharray: 283;
      stroke-dashoffset: 283;
      transition: stroke-dashoffset 1s ease-out;
    }

    .percentage {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      font-weight: bold;
      font-size: 1.2rem;
    }

    .img-fluid {
      height: 550px;
      width: 1100px;
    }
  </style>
</head>
<body>
<br><br><br>
<br><br><br>



<div class="container">
  <div class="con text-center mb-5">
    <h1 class="display-4 font-weight-bold">Young Stunners</h1>
    <p class="lead">Young Stunners, comprising Talha Anjum and Talhah Yunus, are pioneers of the Urdu rap scene in Pakistan. Their powerful lyrics, raw energy, and socially aware content have reshaped the music landscape for the youth. With viral hits like "Why Not Meri Jaan" and "Gumaan", they are the voice of a new generation.</p>
  </div>

  <!-- Loaders -->
  <div class="loaders mt-5 text-white">
    <div class="elements_title text-center mb-4">Young Stunners Music Stats</div>
    <div class="row text-center justify-content-center">
      <div class="col-md-3 mb-4">
        <div class="circle-loader" data-percent="93">
          <svg>
            <circle cx="50" cy="50" r="45"></circle>
            <circle cx="50" cy="50" r="45"></circle>
          </svg>
          <div class="percentage">93%</div>
        </div>
        <div class="mt-2">Lyrical Power</div>
      </div>
      <div class="col-md-3 mb-4">
        <div class="circle-loader" data-percent="88">
          <svg>
            <circle cx="50" cy="50" r="45"></circle>
            <circle cx="50" cy="50" r="45"></circle>
          </svg>
          <div class="percentage">88%</div>
        </div>
        <div class="mt-2">Fanbase</div>
      </div>
      <div class="col-md-3 mb-4">
        <div class="circle-loader" data-percent="90">
          <svg>
            <circle cx="50" cy="50" r="45"></circle>
            <circle cx="50" cy="50" r="45"></circle>
          </svg>
          <div class="percentage">90%</div>
        </div>
        <div class="mt-2">Street Cred</div>
      </div>
      <div class="col-md-3 mb-4">
        <div class="circle-loader" data-percent="85">
          <svg>
            <circle cx="50" cy="50" r="45"></circle>
            <circle cx="50" cy="50" r="45"></circle>
          </svg>
          <div class="percentage">85%</div>
        </div>
        <div class="mt-2">Performance</div>
      </div>
    </div>
  </div>

  <!-- Milestones -->
  <div class="milestones mb-5">
    <div class="elements_title">Milestones</div>
    <div class="row">
      <div class="col-md-3 milestone">
        <div class="d-flex align-items-center">
          <div class="milestone_icon"><img src="images/icon_1.svg" alt=""></div>
          <div>
            <h4>100M+</h4>
            <p>Streams</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 milestone">
        <div class="d-flex align-items-center">
          <div class="milestone_icon"><img src="images/icon_2.svg" alt=""></div>
          <div>
            <h4>150+</h4>
            <p>Live Events</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 milestone">
        <div class="d-flex align-items-center">
          <div class="milestone_icon"><img src="images/icon_3.svg" alt=""></div>
          <div>
            <h4>12</h4>
            <p>Viral Hits</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 milestone">
        <div class="d-flex align-items-center">
          <div class="milestone_icon"><img src="images/icon_4.svg" alt=""></div>
          <div>
            <h4>4</h4>
            <p>EPs Released</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Icon Boxes -->
  <div class="icon_boxes">
    <div class="elements_title">Icon Boxes</div>
    <div class="row">
      <div class="col-md-4">
        <div class="icon_box">
          <div class="d-flex align-items-center">
            <div class="ib_icon"><img src="images/icon_1.svg" alt=""></div>
            <h5>Rap Kings</h5>
          </div>
          <p>Young Stunners are widely credited for reviving and popularizing Urdu rap across South Asia.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="icon_box">
          <div class="d-flex align-items-center">
            <div class="ib_icon"><img src="images/icon_2.svg" alt=""></div>
            <h5>Bold Lyrics</h5>
          </div>
          <p>Their songs highlight social issues and personal struggles, connecting deeply with youth.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="icon_box">
          <div class="d-flex align-items-center">
            <div class="ib_icon"><img src="images/icon_3.svg" alt=""></div>
            <h5>Street Legends</h5>
          </div>
          <p>From underground battles to mainstream stardom — their journey inspires the new generation.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Loader Animation Script -->
<script>
  document.querySelectorAll('.circle-loader').forEach(loader => {
    const percent = loader.getAttribute('data-percent');
    const circle = loader.querySelector('circle:nth-child(2)');
    const radius = 45;
    const circumference = 2 * Math.PI * radius;
    const offset = circumference - (percent / 100) * circumference;
    circle.style.strokeDashoffset = offset;
  });
</script>

</body>
</html>
<?php 
include('footer.php'); ?>