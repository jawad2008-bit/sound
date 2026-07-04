<?php
include('config.php');
include('header.php');

// albums (or artists) array
$singers = [
    [ 'name' => 'Alan Walker',    'tag' => 'Electronic',    'image' => 'Alan1.png' ],
    [ 'name' => 'Ali Zafar',      'tag' => 'Pop Rock',       'image' => 'ali3.jpeg' ],
    [ 'name' => 'Dua Lipa',       'tag' => 'Melody Queen',   'image' => 'dualipa.jpg' ],
    [ 'name' => 'Atif Aslam',     'tag' => 'Heartthrob',     'image' => '2.jpeg' ],
    [ 'name' => 'Ed Sheeran',     'tag' => 'Classic Rock',   'image' => 'ed sheeran.jpg' ],
    [ 'name' => 'Young Stunners', 'tag' => 'Indie Stars',    'image' => 'youngstunners.jpeg' ],
];
?>

<style>
body {
    background: #111;
    font-family: Arial, sans-serif;
    color: #fff;
    margin: 0;
    padding: 0;
    min-height: 100vh;
}
.album-container {
    max-width: 1200px;
    margin: 20px auto;
    text-align: center;
}
h2 {
    font-weight: bold;
    margin-bottom: 40px;
}
.cards-wrapper {
    overflow: hidden;
    width: 100%;
    max-width: 1000px;
    margin: 0 auto;
    position: relative;
}
.cards {
    display: flex;
    gap: 20px;
    transition: transform 0.5s ease;
}
.card {
    position: relative;
    width: 250px;
    height: 300px;
    border-radius: 10px;
    overflow: hidden;
    cursor: pointer;
    box-shadow: 0 4px 8px rgba(255,255,255,0.1);
    text-decoration: none;
    color: #fff;
    background: #222;
    flex-shrink: 0;
}
.card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.card .overlay {
    position: absolute;
    bottom: 0;
    width: 100%;
    background: rgba(0,0,0,0.6);
    color: #fff;
    padding: 10px;
    font-size: 16px;
    text-align: center;
}
button {
    margin: 20px 10px 0 10px;
    padding: 10px 20px;
    background: #444;
    border: none;
    color: #fff;
    cursor: pointer;
    border-radius: 5px;
}
</style>

<div class="album-container">
    <h2>Discover Albums & Artists</h2>
    <br><br><br>

    <div class="cards-wrapper">
        <div class="cards" id="cards">
            <?php foreach ($singers as $singer): ?>
                <a href="songs.php?artist=<?= urlencode($singer['name']) ?>" class="card">
                    <img src="/sound/user/uploads/images/<?= htmlspecialchars($singer['image']) ?>" alt="<?= htmlspecialchars($singer['name']) ?>">
                    <div class="overlay">
                        <?= htmlspecialchars($singer['name']) ?><br>
                        <small><?= htmlspecialchars($singer['tag']) ?></small>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <button onclick="slideCards('left')">⬅ Slide Backward</button>
    <button onclick="slideCards('right')">➡ Slide Forward</button>
</div>

<script>
const cardsContainer = document.getElementById('cards');
const cardWidth = 270; // card + gap
let offset = 0;

const originalCards = [...cardsContainer.children];
originalCards.forEach(card => {
    const clone = card.cloneNode(true);
    cardsContainer.appendChild(clone);
});

function slideCards(direction) {
    if (direction === 'right') {
        offset -= cardWidth;
    } else if (direction === 'left') {
        offset += cardWidth;
    }

    cardsContainer.style.transition = 'transform 0.5s ease';
    cardsContainer.style.transform = `translateX(${offset}px)`;

    setTimeout(() => {
        if (Math.abs(offset) >= cardWidth * originalCards.length) {
            cardsContainer.style.transition = 'none';
            offset = 0;
            cardsContainer.style.transform = `translateX(${offset}px)`;
        } else if (offset > 0) {
            cardsContainer.style.transition = 'none';
            offset = -cardWidth * (originalCards.length - 1);
            cardsContainer.style.transform = `translateX(${offset}px)`;
        }
    }, 500);
}
</script>

<?php include('footer.php'); ?>
