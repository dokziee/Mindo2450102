<?php
$page = 'about'; $title = 'About';
include 'includes/header.php';
?>
<section class="page-head">
    <span class="rule"></span>
    <h1>about me</h1>
    <p class="muted">A little about who I am, what I study and what I enjoy.</p>
</section>

<section class="about-grid">
    <div class="card about-photo">
        <img src="images/mendok-web.jpg" alt="Abdulrahim B. Mindo">
        <p class="quote">&ldquo;Learning, improving, and building my skills one step at a time.&rdquo;</p>
    </div>
    <div class="card facts">
        <dl>
            <div><dt>name</dt><dd>Abdulrahim B. Mindo</dd></div>
            <div><dt>course</dt><dd>Bachelor of Science in Information Technology</dd></div>
            <div><dt>school</dt><dd>Cotabato State University</dd></div>
            <div><dt>status</dt><dd>College Student</dd></div>
            <div><dt>interests</dt><dd>Programming, Web Development, Technology, and Learning New Skills</dd></div>
            <div><dt>favorite sports</dt><dd>Badminton, Volleyball, Basketball</dd></div>
            <div><dt>favorite foods</dt><dd>Kwek-kwek, Fishball, Hotdog</dd></div>
        </dl>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
