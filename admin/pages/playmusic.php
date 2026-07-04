<?php
// ڈیٹا بیس کنکشن فائل کو لوڈ کریں
require_once __DIR__ . '/../config.php';
require_once 'header.php';

global $connect;

// کنکشن چیک کریں
if (!$connect) {
    die("Database connection failed: " . mysqli_connect_error());
}

// اگر ID موجود نہ ہو تو واپس بھیجیں
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('No song selected'); window.location.href='showmusic.php';</script>";
    exit;
}

$id = intval($_GET['id']);

// گانا حاصل کریں
$query = "SELECT * FROM music WHERE id = $id";
$result = mysqli_query($connect, $query);
$song = mysqli_fetch_assoc($result);

if (!$song) {
    echo "<script>alert('Song not found'); window.location.href='showmusic.php';</script>";
    exit;
}

// متعلقہ ڈیٹا کو محفوظ طریقے سے حاصل کریں
$song['year_name'] = $song['year'];
$song['artist_name'] = $song['artist'];
$song['album_name'] = $song['album'];

// Year ڈیٹا حاصل کرنا
if (!empty($song['year'])) {
    $yq = mysqli_query($connect, "SELECT * FROM year WHERE id = '{$song['year']}'");
    if ($yq && mysqli_num_rows($yq) > 0) {
        $yr = mysqli_fetch_assoc($yq);
        $song['year_name'] = $yr['year'] ?? $yr['name'] ?? $song['year'];
    }
}

// Artist ڈیٹا حاصل کرنا
if (!empty($song['artist'])) {
    $aq = mysqli_query($connect, "SELECT * FROM artist WHERE id = '{$song['artist']}'");
    if ($aq && mysqli_num_rows($aq) > 0) {
        $ar = mysqli_fetch_assoc($aq);
        $song['artist_name'] = $ar['artist_name'] ?? $ar['name'] ?? $song['artist'];
    }
}

// Album ڈیٹا حاصل کرنا
if (!empty($song['album'])) {
    $alq = mysqli_query($connect, "SELECT * FROM album WHERE id = '{$song['album']}'");
    if ($alq && mysqli_num_rows($alq) > 0) {
        $alr = mysqli_fetch_assoc($alq);
        $song['album_name'] = $alr['album_name'] ?? $alr['name'] ?? $song['album'];
    }
}
?>

<style>
    .player-container {
        max-width: 600px;
        margin: 20px auto;
        padding: 20px;
        background: #f9f9f9;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        text-align: center;
    }
    .song-title { font-size: 24px; font-weight: bold; margin-bottom: 10px; }
    .song-info { margin: 10px 0; color: #555; }
</style>

<div class="player-container">
    <div class="song-title"><?php echo htmlspecialchars($song['title'] ?? 'Unknown Song'); ?></div>
    <div class="song-info">
        <p>آرٹسٹ: <?php echo htmlspecialchars($song['artist_name']); ?></p>
        <p>البم: <?php echo htmlspecialchars($song['album_name']); ?></p>
        <p>سال: <?php echo htmlspecialchars($song['year_name']); ?></p>
    </div>
    
    <!-- آڈیو پلیئر -->
    <audio controls style="width: 100%;">
        <source src="<?php echo htmlspecialchars($song['file_path'] ?? ''); ?>" type="audio/mpeg">
        آپ کا براؤزر آڈیو کو سپورٹ نہیں کرتا۔
    </audio>
</div>

<?php require_once 'footer.php'; ?>