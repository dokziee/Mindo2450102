<?php
$page = 'home';
$title = 'Home';
include 'includes/header.php';
?>
<section class="hero">
    <div class="hero-text">
        <span class="rule"></span>
        <h1>Hi, I'm Abdulrahim B. Mindo,<br>a <span class="accent">Web Developer</span><br>in the making.</h1>
        <p>
            BSIT student at Cotabato State University, interested in technology,
            programming and web development. Learning, improving, and building
            my skills one step at a time.
        </p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="contact.php">contact me</a>
            <a class="btn btn-light" href="projects.php">browse projects</a>
        </div>
    </div>
    <div class="hero-photo">
        <div class="ring-outer"></div>
        <div class="ring">
            <img src="images/mendok-web.jpg" alt="Portrait of Abdulrahim B. Mindo">
        </div>
    </div>
</section>

<section class="block">
    <div class="block-head">
        <div>
            <span class="rule"></span>
            <h2>my expertise</h2>
            <p class="muted">What I practice through school activities and projects.</p>
        </div>
        <div class="arrows" aria-hidden="false">
            <button class="arrow" data-scroll="-1" aria-label="Previous">&#8249;</button>
            <button class="arrow arrow-solid" data-scroll="1" aria-label="Next">&#8250;</button>
        </div>
    </div>
    <div class="cards scroller" id="expertise">
        <article class="card center">
            <div class="icon-tile">&lt;/&gt;</div>
            <h3>web development</h3>
            <p class="muted">HTML, CSS and JavaScript for building pages that work on any screen.</p>
        </article>
        <article class="card center">
            <div class="icon-tile">php</div>
            <h3>php programming</h3>
            <p class="muted">Server-side apps with forms, validation and PDO prepared statements.</p>
        </article>
        <article class="card center">
            <div class="icon-tile">db</div>
            <h3>databases</h3>
            <p class="muted">MySQL tables and full create, read, update and delete (CRUD) workflows.</p>
        </article>
        <article class="card center">
            <div class="icon-tile">it</div>
            <h3>it fundamentals</h3>
            <p class="muted">Networking and other core areas of Information Technology.</p>
        </article>
    </div>
</section>

<section class="block">
    <div class="block-head">
        <div>
            <span class="rule"></span>
            <h2>latest projects</h2>
            <p class="muted">Classroom information systems built with PHP and MySQL.</p>
        </div>
        <a class="btn btn-light" href="projects.php">all projects</a>
    </div>
    <div class="cards grid-3">
        <a class="card project" href="projects/librarysystem/index.php">
            <span class="tag">project 1</span>
            <h3>Library Information System</h3>
            <p class="muted">Manage books: add, view, edit and delete records.</p>
        </a>
        <a class="card project" href="projects/enrollmentsystem/index.php">
            <span class="tag">project 2</span>
            <h3>Enrollment Information System</h3>
            <p class="muted">Keep track of student enrollment records.</p>
        </a>
        <a class="card project" href="projects/studentsystem/index.php">
            <span class="tag">project 3</span>
            <h3>Student Information System</h3>
            <p class="muted">Student records with validated forms.</p>
        </a>
    </div>
</section>
<?php include 'includes/footer.php'; ?>