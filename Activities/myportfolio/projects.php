<?php
$page = 'projects';
$title = 'Projects';
include 'includes/header.php';

$projects = [
    ['librarysystem',      'Library Information System',       'Manage books with create, view, edit and delete.'],
    ['enrollmentsystem',   'Enrollment Information System',    'Track student enrollment records.'],
    ['studentsystem',      'Student Information System',       'Student records with validated forms.'],
    ['hotelbookingsystem', 'Hotel Booking Information System', 'Handle guest bookings and room details.'],
    ['productsystem',      'Product Information System',       'Maintain a catalog of products.'],
];
?>
<section class="page-head">
    <span class="rule"></span>
    <h1>my projects</h1>
    <p class="muted">Basic CRUD systems built with plain PHP, PDO and MySQL. Run them on a local server such as XAMPP.</p>
</section>

<section class="cards grid-3">
    <?php foreach ($projects as $i => [$folder, $name, $desc]): ?>
        <a class="card project" href="projects/<?= $folder ?>/index.php">
            <span class="tag">project <?= $i + 1 ?></span>
            <h3><?= htmlspecialchars($name) ?></h3>
            <p class="muted"><?= htmlspecialchars($desc) ?></p>
            <span class="more">open project &rarr;</span>
        </a>
    <?php endforeach; ?>
</section>
<?php include 'includes/footer.php'; ?>