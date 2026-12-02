<?php
$page_title = 'About Us | EdTech';
$page_description = 'Learn about EdTech, the educational technology company making learning accessible to everyone.';
$stylesheet = 'stylesabout.css';
$active_page = 'about';
$logo_path = 'images/logo.jpg';
$show_brand = false;
require __DIR__ . '/settings.php';
$members = null;
$member_query_error = false;
if ($conn instanceof mysqli) {
    $members = $conn->query('SELECT name, student_id, contribution, quote_vi, quote_en FROM members ORDER BY id');
    $member_query_error = ($members === false);
}
?>
<!DOCTYPE html>
<html lang="en">
<?php require __DIR__ . '/includes/head.php'; ?>
<body>
<?php require __DIR__ . '/includes/header.php'; ?>
<main>
  <h1>About EdTech</h1>
  <p class="slogan">Making Education Accessible to Everyone</p>
    <section>
        <h2>Who We Are</h2>
        <p>EdTech provides innovative educational solutions to bridge the gap between traditional learning and modern technology. Our platform offers engaging content and personalized learning experiences to students worldwide.</p>
    </section>
    <section>
        <h2>Our Mission</h2>
        <p>To make education accessible, affordable and engaging for all students, regardless of their location or background.</p>
    </section>
    <section>
        <h2>Our Values</h2>
        <ul>
            <li><strong>Accessibility </strong>  Quality education should be within reach of every learner, regardless of location, income or device.</li>
            <li><strong>Inclusivity </strong>  We design for learners of all abilities, ages and backgrounds so that no one is left behind.</li>
            <li><strong>Innovation </strong>  We keep improving our digital learning tools and online platforms with new ideas and technology.</li>
            <li><strong>User-centered Design </strong>  We build simple, clear and friendly learning experiences based on what learners actually need.</li>
        </ul>
    </section>
    <section>
      <h2>Why EdTech?</h2>
      <p>We are looking for web developers and designers to help us create user-friendly digital learning experiences and improve our online education services. Meet the team behind this website below</p>
    </section>
    <section>
        <h2>Our Group</h2>
        <ul>
            <li>Group Name: Hello</li>
            <li>Class Day and Time</li>
            <ul>
              <li>Day: Friday</li>
              <li>Time: 9:00 AM - 12:00 PM</li>
            </ul>
        </ul>
    </section>
    <section>
      <h2>Member Contributions and Quotes</h2>
      <?php if (!$conn): ?>
        
      <?php elseif ($member_query_error): ?>
        
      <?php elseif ($members->num_rows === 0): ?>
      
      <?php else: ?>  
      <dl>
        <?php while ($member = $members->fetch_assoc()): ?>
        <dt>
          <?= htmlspecialchars($member['name'], ENT_QUOTES, 'UTF-8') ?>
          <span class="student-id">ID: <?= htmlspecialchars($member['student_id'], ENT_QUOTES, 'UTF-8') ?></span>
        </dt>
        <dd>Contribution: <?= htmlspecialchars($member['contribution'], ENT_QUOTES, 'UTF-8') ?></dd>
        <dd>
          Quote: <q lang="vi"><?= htmlspecialchars($member['quote_vi'], ENT_QUOTES, 'UTF-8') ?></q><br>
          English translation: <q><?= htmlspecialchars($member['quote_en'], ENT_QUOTES, 'UTF-8') ?></q>
        </dd>
        <?php endwhile; ?>
      </dl>
      <?php endif; ?>
    </section>
    <section>
      <h2>Fun Facts</h2>
      <table>
        <caption>Fun facts about the our team</caption>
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
<footer>
    <p>&copy; 2026 EdTech</p>
</footer>
</body>
</html>
</main>
<?php
$footer_text = 'EdTech';
$show_footer_links = false;
require __DIR__ . '/includes/footer.php';
?>
</body>
</html>
