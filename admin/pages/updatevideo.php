<?php
include('config.php');
include('header.php');

// Get ID and fetch existing data
if (isset($_GET['up_id'])) {
    $id = intval($_GET['up_id']);
    $query = "SELECT * FROM video WHERE id = $id";
    $result = mysqli_query($connect, $query);
    $data = mysqli_fetch_assoc($result);
} else {
    die("Invalid Request: Video ID not provided.");
}

// Update Logic
if (isset($_POST['update'])) {
    $name        = $_POST['name'];
    $description = $_POST['description'];
    $duration    = $_POST['duration'];
    $year        = $_POST['year'];
    $artist      = $_POST['artist'];
    $album       = $_POST['album'];

    $image = $data['image'];
    $video = $data['music_video'];

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $temp  = $_FILES['image']['tmp_name'];
        move_uploaded_file($temp, "images/" . $image);
    }

    if (!empty($_FILES['video']['name'])) {
        $video = $_FILES['video']['name'];
        $temp  = $_FILES['video']['tmp_name'];
        move_uploaded_file($temp, "videos/" . $video);
    }

    $updateQuery = "UPDATE video SET 
        name='$name', 
        description='$description', 
        duration='$duration', 
        year='$year', 
        artist='$artist', 
        album='$album', 
        image='$image', 
        music_video='$video' 
        WHERE id=$id";

    if (mysqli_query($connect, $updateQuery)) {
        echo "<script>alert('Video Updated Successfully'); window.location.href='showvideo.php';</script>";
    } else {
        echo "<script>alert('Update Failed');</script>";
    }
}
?>

<style>
.gradient-border {
    position: relative;
    padding: 12px;
    border-radius: 20px;
    background: conic-gradient(from 0deg, rgb(255, 110, 226), rgb(243, 234, 243), rgb(228, 121, 250));
    background-size: 250% 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    width: 480px;
    max-width: 95%;
}

.inner-card {
    background-color: rgba(194, 181, 197, 0.49);
    border-radius: 18px;
    padding: 30px;
    box-shadow: 0 0 20px rgba(180, 38, 38, 0.9);
    position: relative;
    z-index: 1;
    width: 100%;
}

.inner-card input[type="text"],
.inner-card input[type="number"],
.inner-card input[type="file"],
.inner-card select {
    color: black;
    background-color: rgb(253, 253, 253);
}

.inner-card select option {
    color: black;
    background-color: white;
}

.inner-card label {
    color: #111;
    font-weight: 500;
}

.purple {
    background: conic-gradient(from 0deg, rgb(255, 70, 218), rgb(243, 234, 243), rgb(213, 52, 245));
    background-size: 300% 300%;
    color: white;
    font-size: 1.2rem;
    padding: 10px 30px;
    border-radius: 8px;
    border: none;
}
</style>

<br>
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="gradient-border">
        <div class="inner-card">
            <h3 class="text-center mb-4">Update Video</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group mb-3">
                    <label>Name:</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($data['name']) ?>" class="form-control" required>
                </div>

                <div class="form-group mb-3">
                    <label>Description:</label>
                    <input type="text" name="description" value="<?= htmlspecialchars($data['description']) ?>" class="form-control" required>
                </div>

                <div class="form-group mb-3">
                    <label>Duration:</label>
                    <input type="text" name="duration" value="<?= htmlspecialchars($data['duration']) ?>" class="form-control" required>
                </div>

                <div class="form-group mb-3">
                    <label>Year:</label>
                    <select name="year" class="form-control" required>
                        <option value="">-- Select Year --</option>
                        <?php
                        $yearQuery = "SELECT id, year_name FROM year ORDER BY year_name DESC";
                        $yearRun = mysqli_query($connect, $yearQuery);
                        while ($yearRow = mysqli_fetch_assoc($yearRun)) {
                            $selected = ($data['year'] == $yearRow['id']) ? 'selected' : '';
                            echo "<option value='{$yearRow['id']}' $selected>{$yearRow['year_name']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label>Artist:</label>
                    <select name="artist" class="form-control" required>
                        <option value="">-- Select Artist --</option>
                        <?php
                        $artistQuery = "SELECT id, artist_name FROM artist ORDER BY artist_name ASC";
                        $artistRun = mysqli_query($connect, $artistQuery);
                        while ($artistRow = mysqli_fetch_assoc($artistRun)) {
                            $selected = ($data['artist'] == $artistRow['id']) ? 'selected' : '';
                            echo "<option value='{$artistRow['id']}' $selected>{$artistRow['artist_name']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label>Album:</label>
                    <select name="album" class="form-control" required>
                        <option value="">-- Select Album --</option>
                        <?php
                        $albumQuery = "SELECT id, album_name FROM album ORDER BY album_name ASC";
                        $albumRun = mysqli_query($connect, $albumQuery);
                        while ($albumRow = mysqli_fetch_assoc($albumRun)) {
                            $selected = ($data['album'] == $albumRow['id']) ? 'selected' : '';
                            echo "<option value='{$albumRow['id']}' $selected>{$albumRow['album_name']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group mb-4">
                    <label>Current Image:</label><br>
                    <img src="images/<?= htmlspecialchars($data['image']) ?>" width="100" class="mb-2"><br>
                    <label>Change Image:</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="form-group mb-4">
                    <label>Change Video:</label><br>
                    🎥 <?= htmlspecialchars($data['music_video']) ?><br><br>
                    <input type="file" name="video" class="form-control">
                </div>

                <div class="text-center">
                    <button type="submit" name="update" class="purple">Update Video</button>
                </div>
            </form>
        </div>
    </div>
</div>

<br><br>

<?php include('footer.php'); ?>
