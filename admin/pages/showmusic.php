<?php
include('config.php');
include('header.php');

// Delete logic
if (isset($_GET['del_id'])) {
    $delete_id = intval($_GET['del_id']);
    $stmt = $connect->prepare("DELETE FROM music WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        echo "<script>alert('Music Deleted'); window.location.href='showmusic.php';</script>";
    } else {
        echo "<script>alert('Delete Failed');</script>";
    }
}
?>

<style>
.music-container {
    max-width: 900px;
    margin-left: auto;
    margin-right: auto;
    width: 90%;
    background-color: rgba(138, 122, 122, 0.99);
    padding: 50px;
    border-radius: 15px;
    box-shadow: 0 0 25px rgba(250, 250, 250, 0.99);
}

.table img {
    border-radius: 8px;
}
</style>

<br><br>
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="music-container">
        <h3 class="text-center mb-4">Music List</h3>
        <div class="table-responsive">
            <table class="table table-bordered text-center table-sm">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Desc</th>
                        <th>Time</th>
                        <th>Year</th>
                        <th>Image</th>
                        <th>Artist</th>
                        <th>Album</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $query = "SELECT * FROM music ORDER BY id ASC";
                $result = mysqli_query($connect, $query);
                $sn = 1;
                while ($row = mysqli_fetch_assoc($result)) {

                    // fetch year safely
                    $yearName = $row['year']; // Default to music table value (e.g. '2018')
                    if (!empty($row['year'])) {
                        try {
                            $yq = mysqli_query($connect, "SELECT * FROM year WHERE id = '{$row['year']}'");
                            if ($yq && mysqli_num_rows($yq) > 0) {
                                $yr = mysqli_fetch_assoc($yq);
                                $yearName = $yr['year'] ?? $yr['year_name'] ?? $yr['name'] ?? $row['year'];
                            }
                        } catch (\Throwable $e) {
                            // Table doesn't exist, ignore and use default
                        }
                    }

                    // fetch artist name safely
                    $artistName = $row['artist']; // Default to music table value (e.g. 'Atif Aslam')
                    if (!empty($row['artist'])) {
                        try {
                            $aq = mysqli_query($connect, "SELECT * FROM artist WHERE id = '{$row['artist']}'");
                            if ($aq && mysqli_num_rows($aq) > 0) {
                                $ar = mysqli_fetch_assoc($aq);
                                $artistName = $ar['artist_name'] ?? $ar['name'] ?? $row['artist'];
                            }
                        } catch (\Throwable $e) {
                            // Table doesn't exist, ignore and use default
                        }
                    }

                    // fetch album name safely
                    $albumName = $row['album']; // Default to music table value
                    if (!empty($row['album'])) {
                        try {
                            $alq = mysqli_query($connect, "SELECT * FROM album WHERE id = '{$row['album']}'");
                            if ($alq && mysqli_num_rows($alq) > 0) {
                                $alr = mysqli_fetch_assoc($alq);
                                $albumName = $alr['album_name'] ?? $alr['name'] ?? $row['album'];
                            }
                        } catch (\Throwable $e) {
                            // Table doesn't exist, ignore and use default
                        }
                    }
                ?>
                    <tr>
                        <td><?= $sn++ ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                        <td><?= htmlspecialchars($row['duration']) ?></td>
                        <td><?= htmlspecialchars($yearName) ?></td>
                        <td><img src="images/<?= htmlspecialchars($row['image']) ?>" width="50" height="50"></td>
                        <td><?= htmlspecialchars($artistName) ?></td>
                        <td><?= htmlspecialchars($albumName) ?></td>
                        <td>
                            <a href="updatemusic.php?up_id=<?= $row['id'] ?>" class="btn btn-warning btn-sm mb-1">Update</a>
                            <a href="showmusic.php?del_id=<?= $row['id'] ?>" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Are you sure to delete?')">Delete</a>
                            <a href="playmusic.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Play Music</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<br>
<?php include('footer.php'); ?>