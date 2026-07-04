<?php
include('config.php');
include('header.php');

if (!isset($_GET['artist'])) {
    echo "<h2 style='color:white; text-align:center;'>No artist selected!</h2>";
    exit;
}

$artistName = mysqli_real_escape_string($connect, $_GET['artist']);

// Get artist ID
$artistRes = mysqli_query($connect, "SELECT id FROM artist WHERE artist_name = '$artistName'");
$artistRow = mysqli_fetch_assoc($artistRes);
if (!$artistRow) {
    echo "<h2 style='color:white; text-align:center;'>Artist not found!</h2>";
    exit;
}
$artistId = $artistRow['id'];

// Get audio songs
$songs = mysqli_query($connect, "
    SELECT m.*, y.year_name, a.album_name
    FROM music m
    LEFT JOIN year y ON m.year = y.id
    LEFT JOIN album a ON m.album = a.id
    WHERE m.artist = $artistId
    ORDER BY m.id ASC
");

// Get videos
$videos = mysqli_query($connect, "
    SELECT v.*, y.year_name, al.album_name
    FROM video v
    LEFT JOIN year y ON v.year = y.id
    LEFT JOIN album al ON v.album = al.id
    WHERE v.artist = $artistId
    ORDER BY v.id ASC
");
?>

<style>
body {
    background: #111;
    color: #fff;
    font-family: Arial, sans-serif;
    text-align: center;
}
.song-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 120px 20px 20px 20px;
}

/* shared row style */
.scroll-row {
    display: flex;
    justify-content: flex-start;
    flex-wrap: nowrap;
    overflow-x: auto;
    gap: 20px;
    margin-top: 20px;
    padding-bottom: 10px;
}

/* audio cards */
.audio-card {
    background: #222;
    margin: 10px;
    padding: 15px;
    border-radius: 8px;
    flex: 0 0 auto;
    width: 250px;
    text-align: center;
}
.audio-card img {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 8px;
}
audio {
    width: 100%;
    outline: none;
}
.control-btn {
    margin: 3px;
    padding: 4px 8px;
    background: #444;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 12px;
}

/* video cards */
.video-card {
    background: #222;
    margin: 10px;
    padding: 15px;
    border-radius: 8px;
    flex: 0 0 auto;
    width: 400px;
    text-align: center;
}
video {
    width: 100%;
    height: 250px;
    border-radius: 8px;
}
</style>

<div class="song-container">
    <h2><?= htmlspecialchars($artistName) ?> — Songs</h2>

    <?php if (mysqli_num_rows($songs) > 0): ?>
        <div class="scroll-row">
        <?php while($row = mysqli_fetch_assoc($songs)): ?>
            <div class="audio-card">
                <img src="/sound/admin/pages/images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                <h4><?= htmlspecialchars($row['name']) ?></h4>
                <p><?= htmlspecialchars($row['description']) ?></p>
                <p>Album: <?= htmlspecialchars($row['album_name']) ?></p>
                <p>Year: <?= htmlspecialchars($row['year_name']) ?></p>
                <div>
                    <audio id="audio-<?= $row['id'] ?>" controls preload="metadata" onplay="pauseOthers('audio', this)">
                        <source src="/sound/admin/pages/audio/<?= htmlspecialchars($row['audio']) ?>" type="audio/mpeg">
                        Your browser does not support the audio tag.
                    </audio><br>
                    <button class="control-btn" onclick="seekAudio('audio-<?= $row['id'] ?>', -5)">⏪ Back 5s</button>
                    <button class="control-btn" onclick="seekAudio('audio-<?= $row['id'] ?>', 5)">⏩ Forward 5s</button>
                </div>
            </div>
        <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p>No songs found for this artist.</p>
    <?php endif; ?>

    <hr style="margin:40px 0; border-top:1px solid #555;">
    <h2><?= htmlspecialchars($artistName) ?> — Videos</h2>

    <?php if (mysqli_num_rows($videos) > 0): ?>
        <div class="scroll-row">
        <?php while($vrow = mysqli_fetch_assoc($videos)): ?>
            <div class="video-card">
                <h4><?= htmlspecialchars($vrow['name']) ?></h4>
                <p><?= htmlspecialchars($vrow['description']) ?></p>
                <p>Album: <?= htmlspecialchars($vrow['album_name']) ?></p>
                <p>Year: <?= htmlspecialchars($vrow['year_name']) ?></p>
                <video controls preload="metadata" onplay="pauseOthers('video', this)">
                    <source src="/sound/admin/pages/videos/<?= htmlspecialchars($vrow['music_video']) ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p>No videos found for this artist.</p>
    <?php endif; ?>
</div>

<script>
// stop other audio & videos when one is played
function pauseOthers(type, current) {
    const selector = type === 'audio' ? 'audio' : 'video';
    document.querySelectorAll(selector).forEach(el => {
        if (el !== current) {
            el.pause();
        }
    });
}

// seek audio forward/backward
function seekAudio(id, seconds) {
    const audio = document.getElementById(id);
    if (audio) {
        audio.currentTime += seconds;
    }
}
</script>

<?php include('footer.php'); ?>
