<?php
// PHP errors ko screen par show karne ke liye (Sari hidden errors samne aa jayengi)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('config.php');
include('header.php');

if (isset($_POST['submit'])) {
    // Inputs ko secure karna SQL Injection se bachne ke liye
    $name        = mysqli_real_escape_string($connect, $_POST['name']);
    $description = mysqli_real_escape_string($connect, $_POST['description']);
    $duration    = mysqli_real_escape_string($connect, $_POST['duration']);
    $year        = mysqli_real_escape_string($connect, $_POST['year']);
    $artist      = mysqli_real_escape_string($connect, $_POST['artist']);
    $album       = mysqli_real_escape_string($connect, $_POST['album']);

    // Folders check karna aur unhe WAMP local environment ke hisab se absolute path dena
    $imgDir = "images/";
    $audioDir = "audio/";

    if (!is_dir($imgDir)) {
        mkdir($imgDir, 0777, true);
    }
    if (!is_dir($audioDir)) {
        mkdir($audioDir, 0777, true);
    }

    // 1. Image File Upload Handling
    $image = $_FILES['image']['name'];
    $tempImage = $_FILES['image']['tmp_name'];
    $imageError = $_FILES['image']['error'];
    $newImageName = "";

    if ($imageError === UPLOAD_ERR_OK) {
        $imageExtension = strtolower(pathinfo($image, PATHINFO_EXTENSION));
        $allowedImgExt = array('jpg', 'jpeg', 'png', 'gif', 'webp');
        
        if (in_array($imageExtension, $allowedImgExt)) {
            // Unique filename taaki overwrite na ho
            $newImageName = time() . '_img_' . uniqid() . '.' . $imageExtension;
            $imagePath = $imgDir . $newImageName;
        } else {
            echo "<script>alert('Galt Image Format! Sirf JPG, PNG, WEBP allowed hain.');</script>";
            exit();
        }
    } else {
        echo "<script>alert('Image upload error code: " . $imageError . ". Please check file size.');</script>";
        exit();
    }

    // 2. Audio File Upload Handling
    $audio = $_FILES['audio']['name'];
    $tempAudio = $_FILES['audio']['tmp_name'];
    $audioError = $_FILES['audio']['error'];
    $newAudioName = "";

    if ($audioError === UPLOAD_ERR_OK) {
        $audioExtension = strtolower(pathinfo($audio, PATHINFO_EXTENSION));
        $allowedAudioExt = array('mp3', 'wav', 'ogg', 'm4a', 'zip', 'rar');
        
        if (in_array($audioExtension, $allowedAudioExt)) {
            $newAudioName = time() . '_audio_' . uniqid() . '.' . $audioExtension;
            $audioPath = $audioDir . $newAudioName;
        } else {
            echo "<script>alert('Galt Audio Format! Sirf MP3, WAV, ZIP, RAR allowed hain.');</script>";
            exit();
        }
    } else {
        // Agar error code 1 ya 2 hai, iska matlab file size WAMP ki limits se badi hai!
        if ($audioError === UPLOAD_ERR_INI_SIZE) {
            echo "<script>alert('Gana size bahut bada hai! WAMP ki php.ini me upload limit badhayein.');</script>";
        } else {
            echo "<script>alert('Audio upload error code: " . $audioError . "');</script>";
        }
        exit();
    }

    // Files ko server me move karna aur DB entries create karna
    if (move_uploaded_file($tempImage, $imagePath) && move_uploaded_file($tempAudio, $audioPath)) {
        
        // Database query - direct new variables insert ho rahe hain
        $insertQuery = "INSERT INTO music (name, description, duration, year, image, audio, artist, album) 
                        VALUES ('$name', '$description', '$duration', '$year', '$newImageName', '$newAudioName', '$artist', '$album')";

        if (mysqli_query($connect, $insertQuery)) {
            echo "<script>alert('Mubarak Ho! Music Database me save aur folder me upload ho gaya hai!'); window.location.href='showmusic.php';</script>";
        } else {
            // Error hone par uploaded files delete kar dena taaki local storage me kachra na jama ho
            if (file_exists($imagePath)) unlink($imagePath);
            if (file_exists($audioPath)) unlink($audioPath);
            
            echo "<script>alert('Database Error: " . mysqli_error($connect) . "');</script>";
        }
    } else {
        echo "<script>alert('Error: File system me copy nahi ho saki. Folders ke permissions check karein!');</script>";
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
    cursor: pointer;
}
</style>

<br>
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="gradient-border">
        <div class="inner-card">
            <h3 class="text-center mb-4" style="color:#000; font-weight:700;">Add New Music</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group mb-3">
                    <label>Name (Gane Ka Naam):</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Tum Hi Ho" required>
                </div>

                <div class="form-group mb-3">
                    <label>Description:</label>
                    <input type="text" name="description" class="form-control" placeholder="Short description..." required>
                </div>

                <div class="form-group mb-3">
                    <label>Duration:</label>
                    <input type="text" name="duration" class="form-control" placeholder="e.g. 3:45" required>
                </div>

                <div class="form-group mb-3">
                    <label>Year:</label>
                    <select name="year" class="form-control" required>
                        <option value="">-- Select Year --</option>
                        <?php
                        $yearQuery = "SELECT id, year_name FROM year ORDER BY year_name DESC";
                        $yearRun = mysqli_query($connect, $yearQuery);
                        while ($yearRow = mysqli_fetch_assoc($yearRun)) {
                            echo '<option value="'.$yearRow['id'].'">'.$yearRow['year_name'].'</option>';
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
                            echo '<option value="'.$artistRow['id'].'">'.$artistRow['artist_name'].'</option>';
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
                            echo '<option value="'.$albumRow['id'].'">'.$albumRow['album_name'].'</option>';
                        }
                        ?>
                    </select>
                </div>

                <!-- Input File 1: Image Cover -->
                <div class="form-group mb-3">
                    <label>Upload Cover Image (Photo):</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                </div>

                <!-- Input File 2: Audio File -->
                <div class="form-group mb-4">
                    <label>Upload Audio File (Gana/MP3):</label>
                    <input type="file" name="audio" class="form-control" accept="audio/*,.zip,.rar" required>
                </div>

                <div class="text-center">
                    <button type="submit" name="submit" class="purple">Add Music</button>
                </div>
            </form>
        </div>
    </div>
</div>
<br><br>

<?php include('footer.php'); ?>