<?php
//index.php
include 'includes/config.php';
include 'includes/header.php';

//Ambil semua project
$stmt = $conn->prepare("SELECT id, title, description, image, created_at FROM projects ORDER BY id DESC");
if (!$stmt) {
    die("Query prepare gagal: " . $conn->error);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<section class="hero">
    <div class="hero-inner">
        <h2>Hello, I'm Nilam.</h2>
        <p class="lead">Bcakend Developer & UI/UX Designer - siswa SMK Hidayah yang ingin menjadi Full Stack Programer.</p>
    </div>
</section>  

    <div class="about-left">
        <img src="assets/image/affanfaisal.jpg" alt="Foto" class="profile-pic">
        <div class="socials">
            <span>Email: <a href="mailto:hafizfiqar57@gmal.com">nilamhidayah29122006@gmail.com</a></span>
            <span>WA: 0123654789</span>
            <span>IG: @xqzcv006</span>
            <span>GitHub: @nilam006</span>
        </div>
    </div>
    <div class="about-right">
        <h3>About Me</h3>
        <p>Saya Nilam Cahya siswi SMK Hidayah yang ingin menjadi Programer Full Stack untuk membimbing negara lebih maju dengan teknologi canggih yang sedang ingin dibuatkan.</p>
    </div>
</section>

<section class="portofolio">
    <h3 class="section-title">Portofolio</h3>
    <div class="grid">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <article class="card">
                <?php if (!empty($row['image']) && file_exists('asset/image/' . $row['image'])): ?>
                    <div class="card-media">
                        <img src="assets/images/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                    </div>
                    <?php else: ?>
                        <div class="card-media noimg">
                            <span>No Image</span>
                        </div>
                        <?php endif; ?>
                        <div class="card-body">
                            <h4><?php echo htmlspecialchars($row['title']); ?></h4>
                            <p class="muted"><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                            <span class="meta"><?php echo htmlspecialchars($row['created_at']); ?></span>
                        </div>
            </article>
            <?php endwhile; ?>
    </div>
</section>

<section class="contact">
    <h3 class="section-title">Contact Me</h3>
    <p>Jika tertarik bekerja sama atau ingin bertanya, hubungi via email atau WA yang tercantum diatas.</p>
</section>

<?php
include 'includes/footer.php';
?> 

