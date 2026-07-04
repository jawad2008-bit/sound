<?php 
include('header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Ali Zafar - Artist Page</title>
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
    .milestone {
      background: rgba(255, 255, 255, 0.05);
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 20px;
    }
    .milestone_icon img {
      width: 40px;
      margin-right: 15px;
    }
    .icon_box {
      background: rgba(255, 255, 255, 0.05);
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 30px;
    }
    .ib_icon img {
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
    <br><br><br>  <br><br><br>

<div class="container">
  <div class="con text-center mb-5">
    <h1 class="display-4 font-weight-bold">Ali Zafar</h1>
    <p class="lead">Ali Zafar is a renowned Pakistani singer, songwriter, actor, and painter. Known for his melodious voice and charming personality, he has made a mark in both the Pakistani and Indian music and film industries. With multiple hit songs and albums, Ali Zafar continues to inspire fans across the globe.</p>
  </div>

  <!-- Loaders -->
  <div class="loaders mt-5 text-white">
    <div class="elements_title text-center mb-4">Ali Zafar Music Stats</div>
    <div class="row text-center justify-content-center">
      <div class="col-md-3 mb-4">
        <div class="circle-loader" data-percent="88">
          <svg>
            <circle cx="50" cy="50" r="45"></circle>
            <circle cx="50" cy="50" r="45"></circle>
          </svg>
          <div class="percentage">88%</div>
        </div>
        <div class="mt-2">Live Music</div>
      </div>
      <div class="col-md-3 mb-4">
        <div class="circle-loader" data-percent="82">
          <svg>
            <circle cx="50" cy="50" r="45"></circle>
            <circle cx="50" cy="50" r="45"></circle>
          </svg>
          <div class="percentage">82%</div>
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
        <div class="circle-loader" data-percent="70">
          <svg>
            <circle cx="50" cy="50" r="45"></circle>
            <circle cx="50" cy="50" r="45"></circle>
          </svg>
          <div class="percentage">70%</div>
        </div>
        <div class="mt-2">Crazy</div>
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
            <h4>500k</h4>
            <p>Albums Sold</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 milestone">
        <div class="d-flex align-items-center">
          <div class="milestone_icon"><img src="images/icon_2.svg" alt=""></div>
          <div>
            <h4>180</h4>
            <p>Live Concerts</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 milestone">
        <div class="d-flex align-items-center">
          <div class="milestone_icon"><img src="images/icon_3.svg" alt=""></div>
          <div>
            <h4>30</h4>
            <p>Awards Won</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 milestone">
        <div class="d-flex align-items-center">
          <div class="milestone_icon"><img src="images/icon_4.svg" alt=""></div>
          <div>
            <h4>18</h4>
            <p>New Singles</p>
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
            <h5>Live Performer</h5>
          </div>
          <p>Ali Zafar is known for his powerful and engaging live performances across the globe.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="icon_box">
          <div class="d-flex align-items-center">
            <div class="ib_icon"><img src="images/icon_2.svg" alt=""></div>
            <h5>Award Winner</h5>
          </div>
          <p>He has received several national and international awards for his contributions to music and film.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="icon_box">
          <div class="d-flex align-items-center">
            <div class="ib_icon"><img src="images/icon_3.svg" alt=""></div>
            <h5>Creative Singles</h5>
          </div>
          <p>Ali Zafar often experiments with new genres and styles, keeping his music fresh and original.</p>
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