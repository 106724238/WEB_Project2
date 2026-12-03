<?php
$page_title = 'About Us | EdTech';
$page_description = 'Learn about EdTech, the educational technology company making learning accessible to everyone.';

require_once __DIR__ . '/settings.php';

$conn = mysqli_connect($host, $user, $pwd, $sql_db);
$about_rows = null;
$query_error = false;

if ($conn) {
    mysqli_set_charset($conn, 'utf8mb4');

    $about_rows = $conn->query(
        'SELECT full_name, student_id, project1_contribution,
                project2_contribution
         FROM about
         ORDER BY member_id'
    );

    $query_error = ($about_rows === false);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
          content="<?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?>">
    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="styles/stylesabout.css">
    <link rel="stylesheet" href="styles/nav.css">
</head>
<body>
<div class="header">
    <div class="ok">
        <a class="brand" href="index.php" aria-label="EdTech home">
            <img id="logo" src="images/logo.jpg" alt="EdTech" width="65">
        </a>
        <?php require __DIR__ . '/nav.inc'; ?>
    </div>
</div>

<div id="diff">
<main>
    <h1>About EdTech</h1>
    <p class="slogan">Making Education Accessible to Everyone</p>

    <section>
        <h2>Who We Are</h2>
        <p>
            EdTech provides innovative educational solutions to bridge the gap
            between traditional learning and modern technology. Our platform
            offers engaging content and personalized learning experiences to
            students worldwide.
        </p>
    </section>

    <section>
        <h2>Our Mission</h2>
        <p>
            To make education accessible, affordable and engaging for all students,
            regardless of their location or background.
        </p>
    </section>

    <section>
        <h2>Our Values</h2>
        <ul>
            <li><strong>Accessibility</strong> — Quality education should be within reach of every learner, regardless of location, income or device.</li>
            <li><strong>Inclusivity</strong> — We design for learners of all abilities, ages and backgrounds so that no one is left behind.</li>
            <li><strong>Innovation</strong> — We keep improving our digital learning tools and online platforms with new ideas and technology.</li>
            <li><strong>User-centered Design</strong> — We build simple, clear and friendly learning experiences based on what learners actually need.</li>
        </ul>
    </section>

    <section>
        <h2>Why EdTech?</h2>
        <p>
            We are looking for web developers and designers to help us create
            user-friendly digital learning experiences and improve our online
            education services.
        </p>
    </section>

    <section>
        <h2>Our Group</h2>
        <ul>
            <li>Group Name: Hello</li>
            <li>Class Day and Time
                <ul>
                    <li>Day: Friday</li>
                    <li>Time: 9:00 AM - 12:00 PM</li>
                </ul>
            </li>
        </ul>
    </section>

    <section>
        <h2>Member Contributions</h2>

        <?php if (!$conn): ?>
            <p>Could not connect to the project database. Check settings.php.</p>
        <?php elseif ($query_error): ?>
            <p>Could not load the about table. Check the database table and columns.</p>
        <?php elseif ($about_rows->num_rows === 0): ?>
            <p>No member records were found.</p>
        <?php else: ?>
            <dl>
                <?php while ($member = $about_rows->fetch_assoc()): ?>
                    <dt>
                        <?= htmlspecialchars($member['full_name'], ENT_QUOTES, 'UTF-8') ?>
                        <span class="student-id">
                            ID: <?= htmlspecialchars($member['student_id'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </dt>
                    <dd>
                        Project 1:
                        <?= htmlspecialchars($member['project1_contribution'], ENT_QUOTES, 'UTF-8') ?>
                    </dd>
                    <dd>
                        Project 2:
                        <?= htmlspecialchars($member['project2_contribution'], ENT_QUOTES, 'UTF-8') ?>
                    </dd>
                <?php endwhile; ?>
            </dl>
        <?php endif; ?>
    </section>

    <section>
        <h2>Fun Facts</h2>
        <table>
            <caption>Fun facts about our team</caption>
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Dream job</th>
                    <th scope="col">Coding snack</th>
                    <th scope="col">Hometown</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th scope="row">Nhat Minh</th>
                    <td>Software engineer</td>
                    <td>Coffee</td>
                    <td>Hanoi</td>
                </tr>
                <tr>
                    <th scope="row">Bao Minh</th>
                    <td>Game developer</td>
                    <td>Konjac</td>
                    <td>Nghe An</td>
                </tr>
                <tr>
                    <th scope="row">Sy An</th>
                    <td>Web designer</td>
                    <td>Matcha latte</td>
                    <td>Hanoi</td>
                </tr>
                <tr>
                    <th scope="row">Nguyet Linh</th>
                    <td>Startup founder</td>
                    <td>Bubble tea</td>
                    <td>Nam Dinh</td>
                </tr>
            </tbody>
        </table>
    </section>
</main>

<?php
$footer_text = 'EdTech';
$show_footer_links = false;
require __DIR__ . '/footer.inc';
?>
