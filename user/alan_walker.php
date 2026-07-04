<?php include('header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Alan Walker - Artist Page</title>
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

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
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
<br><br><br><br><br><br>


<div class="container">
  <div class="con text-center mb-5">
    <h1 class="display-4 font-weight-bold">Alan Walker</h1>
    <p class="lead">Alan Walker is a British-Norwegian DJ and music producer known for his signature hoodie and face mask look. He rose to fame with his hit single "Faded" and has since released many successful tracks blending electronic, deep house, and pop elements.</p>
  </div>

  <div class="loaders mt-5 text-white">
    <div class="elements_title">Alan Walker Music Stats</div>
    <div class="row text-center justify-content-center">
      <div class="col-md-3 mb-4">
        <div class="circle-loader" data-percent="90">
          <svg>
            <circle cx="50" cy="50" r="45"></circle>
            <circle cx="50" cy="50" r="45"></circle>
          </svg>
          <div class="percentage">90%</div>
        </div>
        <div class="mt-2">Live Music</div>
      </div>
      <div class="col-md-3 mb-4">
        <div class="circle-loader" data-percent="85">
          <svg>
            <circle cx="50" cy="50" r="45"></circle>
            <circle cx="50" cy="50" r="45"></circle>
          </svg>
          <div class="percentage">85%</div>
        </div>
        <div class="mt-2">Fans</div>
      </div>
      <div class="col-md-3 mb-4">
        <div class="circle-loader" data-percent="95">
          <svg>
            <circle cx="50" cy="50" r="45"></circle>
            <circle cx="50" cy="50" r="45"></circle>
          </svg>
          <div class="percentage">95%</div>
        </div>
        <div class="mt-2">Good Music</div>
      </div>
      <div class="col-md-3 mb-4">
        <div class="circle-loader" data-percent="78">
          <svg>
            <circle cx="50" cy="50" r="45"></circle>
            <circle cx="50" cy="50" r="45"></circle>
          </svg>
          <div class="percentage">78%</div>
        </div>
        <div class="mt-2">Crazy</div>
      </div>
    </div>
  </div>

  <div class="milestones mb-5">
    <div class="elements_title">Milestones</div>
    <div class="row">
      <div class="col-md-3 milestone">
        <div class="d-flex align-items-center">
          <div class="milestone_icon"><img src="images/icon_1.svg" alt=""></div>
          <div>
            <h4>1M+</h4>
            <p>Albums Sold</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 milestone">
        <div class="d-flex align-items-center">
          <div class="milestone_icon"><img src="images/icon_2.svg" alt=""></div>
          <div>
            <h4>250</h4>
            <p>Live Concerts</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 milestone">
        <div class="d-flex align-items-center">
          <div class="milestone_icon"><img src="images/icon_3.svg" alt=""></div>
          <div>
            <h4>50+</h4>
            <p>Awards Won</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 milestone">
        <div class="d-flex align-items-center">
          <div class="milestone_icon"><img src="images/icon_4.svg" alt=""></div>
          <div>
            <h4>40</h4>
            <p>New Singles</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="icon_boxes">
    <div class="elements_title">Why Fans Love Alan Walker</div>
    <div class="row">
      <div class="col-md-4">
        <div class="icon_box">
          <div class="d-flex align-items-center">
            <div class="ib_icon"><img src="images/icon_1.svg" alt=""></div>
            <h5>Signature Sound</h5>
          </div>
          <p>His music uniquely blends deep melodies and catchy drops that resonate worldwide.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="icon_box">
          <div class="d-flex align-items-center">
            <div class="ib_icon"><img src="images/icon_2.svg" alt=""></div>
            <h5>Mystery Look</h5>
          </div>
          <p>The hoodie and mask have become iconic, symbolizing his brand and global reach.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="icon_box">
          <div class="d-flex align-items-center">
            <div class="ib_icon"><img src="images/icon_3.svg" alt=""></div>
            <h5>Global Tours</h5>
          </div>
          <p>Alan has performed in major festivals and concerts around the globe.</p>
        </div>
      </div>
    </div>
  </div>
</div>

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

<?php include('footer.php'); ?>
