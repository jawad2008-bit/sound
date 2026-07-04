<?php include('header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cards Page</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
  background-color: #161515ff;
}

#conversion-cards .card {
  background: black;
  border-radius: 20px;
  height: 400px;
  width: 250px;
  position: relative;
  padding: 20px;
  transition: 1s;
  margin: auto;
  cursor: pointer;
}

#conversion-cards .card img {
  width: 250px;
  height: 400px;
  border-radius: 20px;
  transition: 1s;
  object-fit: cover;
}

#conversion-cards .card:hover {
  transform: translateX(-50px);
}

#conversion-cards .card:hover img {
  opacity: 0.3;
}

#conversion-cards .card-body h3 {
  text-align: center;
  font-size: 1.2rem;
  margin-top: 15px;
  color: white;
}

header, footer, header a, footer a, header h1, footer h1, header h2, footer h2 {
  color: white !important;
}
</style>
</head>

<body>
<br><br><br><br><br><br>
<div class="container mt-5 mb-5" id="conversion-cards">
  <div class="row justify-content-center g-4">

    <!-- Card 1 -->
    <div class="col-md-2">
      <a href="atif_aslam.php">
        <div class="card">
          <img src="/sound/user/uploads/images/singer atif aslam.jpg" class="img-fluid" alt="Atif Aslam">
          <div class="card-body">
            <h3>Atif Aslam</h3>
          </div>
        </div>
      </a>
    </div>

    <!-- Card 2 -->
    <div class="col-md-2">
      <a href="alan_walker.php">
        <div class="card">
          <img src="/sound/user/uploads/images/singer alan walker2.jpg" class="img-fluid" alt="Alan Walker">
          <div class="card-body">
            <h3>Alan Walker</h3>
          </div>
        </div>
      </a>
    </div>

    <!-- Card 3 -->
    <div class="col-md-2">
      <a href="ed_sheeran.php">
        <div class="card">
          <img src="/sound/user/uploads/images/singer ed sheran 2.jpg" class="img-fluid" alt="Ed Sheeran">
          <div class="card-body">
            <h3>Ed Sheeran</h3>
          </div>
        </div>
      </a>
    </div>

    <!-- Card 4 -->
    <div class="col-md-2">
      <a href="ali_zafar.php">
        <div class="card">
          <img src="/sound/user/uploads/images/singer ali zafar.jpg" class="img-fluid" alt="Ali Zafar">
          <div class="card-body">
            <h3>Ali Zafar</h3>
          </div>
        </div>
      </a>
    </div>

    <!-- Card 5 -->
    <div class="col-md-2">
      <a href="dua_lipa.php">
        <div class="card">
          <img src="/sound/user/uploads/images/singer dua lipa2.jpg" class="img-fluid" alt="Dua Lipa">
          <div class="card-body">
            <h3>Dua Lipa</h3>
          </div>
        </div>
      </a>
    </div>

    <!-- Card 6 -->
    <div class="col-md-2">
      <a href="young_stu.php">
        <div class="card">
          <img src="/sound/user/uploads/images/singer youngstunner 1.WEBP" class="img-fluid" alt="Young Stu">
          <div class="card-body">
            <h3>Young Stu</h3>
          </div>
        </div>
      </a>
    </div>

  </div>
</div>

</body>
</html>

<?php include('footer.php'); ?>
