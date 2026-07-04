<?php 
include('header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dua Lipa - Artist Page</title>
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
    <h1 class="display-4 font-weight-bold">Dua Lipa</h1>
    <p class="lead">Dua Lipa is a British-Albanian pop icon known for her captivating voice, futuristic style, and global hits like "New Rules", "Levitating", and "Don't Start Now". She has won numerous Grammy Awards and continues to redefine pop music with every release.</p>
  </div>

  <!-- Loaders -->
  <div class="loaders mt-5 text-white">
    <div class="elements_title text-center mb-4">Dua Lipa Music Stats</div>
    <div class="row text-center justify-content-center">
      <div class="col-md-3 mb-4">
        <div class="circle-loader" data-percent="95">
          <svg>
            <circle cx="50" cy="50" r="45"></circle>
            <circle cx="50" cy="50" r="45"></circle>
          </svg>
          <div class="percentage">95%</div>
        </div>
        <div class="mt-2">Global Reach</div>
      </div>
      <div class="col-md-3 mb-4">
        <div class="circle-loader" data-percent="89">
          <svg>
            <circle cx="50" cy="50" r="45"></circle>
            <circle cx="50" cy="50" r="45"></circle>
          </svg>
          <div class="percentage">89%</div>
        </div>
        <div class="mt-2">Streaming</div>
      </div>
      <div class="col-md-3 mb-4">
        <div class="circle-loader" data-percent="92">
          <svg>
            <circle cx="50" cy="50" r="45"></circle>
            <circle cx="50" cy="50" r="45"></circle>
          </svg>
          <div class="percentage">92%</div>
        </div>
        <div class="mt-2">Vocals</div>
      </div>
      <div class="col-md-3 mb-4">
        <div class="circle-loader" data-percent="87">
          <svg>
            <circle cx="50" cy="50" r="45"></circle>
            <circle cx="50" cy="50" r="45"></circle>
          </svg>
          <div class="percentage">87%</div>
        </div>
        <div class="mt-2">Stage Performance</div>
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
            <h4>20M+</h4>
            <p>Albums Sold</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 milestone">
        <div class="d-flex align-items-center">
          <div class="milestone_icon"><img src="images/icon_2.svg" alt=""></div>
          <div>
            <h4>250+</h4>
            <p>Live Shows</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 milestone">
        <div class="d-flex align-items-center">
          <div class="milestone_icon"><img src="images/icon_3.svg" alt=""></div>
          <div>
            <h4>30+</h4>
            <p>Awards Won</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 milestone">
        <div class="d-flex align-items-center">
          <div class="milestone_icon"><img src="images/icon_4.svg" alt=""></div>
          <div>
            <h4>45</h4>
            <p>Singles Released</p>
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
            <h5>Trendsetter</h5>
          </div>
          <p>Dua Lipa redefines pop with her unique fashion and futuristic sounds.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="icon_box">
          <div class="d-flex align-items-center">
            <div class="ib_icon"><img src="images/icon_2.svg" alt=""></div>
            <h5>Grammy Winner</h5>
          </div>
          <p>Multiple Grammy Awards highlight her global music dominance.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="icon_box">
          <div class="d-flex align-items-center">
            <div class="ib_icon"><img src="images/icon_3.svg" alt=""></div>
            <h5>Pop Queen</h5>
          </div>
          <p>Known for chart-topping hits and infectious dance tracks worldwide.</p>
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