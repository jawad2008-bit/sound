<?php 
include('header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Atif Aslam - Artist Page</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body {
      background: #0c0c0cea;
      color: #fff;
      font-family: 'Segoe UI', sans-serif;
    }
.con {
    background: #1b1818ea;
    width: 1110px;  /* Custom width */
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

    /* loder */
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
  stroke: #e91e63;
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
.img-fluid{
    height: 550px;
    width: 1100px;
}
  </style>
</head>
<body>

<br><br><br><br><br><br>
 
<div class="container ">
  <div class=" con text-center mb-5">
    <h1 class="display-4 font-weight-bold">Atif Aslam</h1>
    <p class="lead">Atif Aslam is one of the most celebrated playback singers in South Asia, known for his soulful voice and versatile singing style. He has recorded numerous hits in Urdu, Hindi, and Punjabi. With a massive fanbase, he has performed worldwide and won countless music awards.</p>
  </div>
<br><br>
<!-- Loaders -->
<div class="loaders mt-5 text-white">
  <div class="elements_title text-center mb-4">Atif Aslam Music Stats</div>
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
      <div class="circle-loader" data-percent="80">
        <svg>
          <circle cx="50" cy="50" r="45"></circle>
          <circle cx="50" cy="50" r="45"></circle>
        </svg>
        <div class="percentage">85%</div>
      </div>
      <div class="mt-2">Fans</div>
    </div>
    <div class="col-md-3 mb-4">
      <div class="circle-loader" data-percent="100">
        <svg>
          <circle cx="50" cy="50" r="45"></circle>
          <circle cx="50" cy="50" r="45"></circle>
        </svg>
        <div class="percentage">100%</div>
      </div>
      <div class="mt-2">Good Music</div>
    </div>
    <div class="col-md-3 mb-4">
      <div class="circle-loader" data-percent="75">
        <svg>
          <circle cx="50" cy="50" r="45"></circle>
          <circle cx="50" cy="50" r="45"></circle>
        </svg>
        <div class="percentage">75%</div>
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
            <h4>300k</h4>
            <p>Albums Sold</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 milestone">
        <div class="d-flex align-items-center">
          <div class="milestone_icon"><img src="images/icon_2.svg" alt=""></div>
          <div>
            <h4>200</h4>
            <p>Live Concerts</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 milestone">
        <div class="d-flex align-items-center">
          <div class="milestone_icon"><img src="images/icon_3.svg" alt=""></div>
          <div>
            <h4>42</h4>
            <p>Awards Won</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 milestone">
        <div class="d-flex align-items-center">
          <div class="milestone_icon"><img src="images/icon_4.svg" alt=""></div>
          <div>
            <h4>20</h4>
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
            <h5>Live Music</h5>
          </div>
          <p>Atif Aslam has performed in countless live concerts worldwide, captivating fans with his electrifying performances.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="icon_box">
          <div class="d-flex align-items-center">
            <div class="ib_icon"><img src="images/icon_2.svg" alt=""></div>
            <h5>Many Awards</h5>
          </div>
          <p>He has received numerous awards including Lux Style Awards, Filmfare nominations, and more for his outstanding vocals.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="icon_box">
          <div class="d-flex align-items-center">
            <div class="ib_icon"><img src="images/icon_3.svg" alt=""></div>
            <h5>New Singles</h5>
          </div>
          <p>Atif regularly releases hit singles that trend across music platforms and continue to resonate with fans.</p>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
<?php 
include('footer.php'); ?>