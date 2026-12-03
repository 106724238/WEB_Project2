<?php
require_once __DIR__ . '/settings.php';

mysqli_report(MYSQLI_REPORT_OFF);
$jobs = [];
$jobs_error = '';
$selected_jobref = isset($_GET['jobref']) && is_string($_GET['jobref'])
    ? trim($_GET['jobref'])
    : '';

$conn = @mysqli_connect($host, $user, $pwd, $sql_db);
if (!$conn) {
    $jobs_error = '';
} else {
    mysqli_set_charset($conn, 'utf8mb4');
    $result = mysqli_query($conn, 'SELECT job_ref, title FROM jobs ORDER BY title');
    if (!$result) {
        $jobs_error = '';
    } else {
        while ($job = mysqli_fetch_assoc($result)) {
            $jobs[] = $job;
        }
        mysqli_free_result($result);
    }
    mysqli_close($conn);
}

if (count($jobs) === 0 && $jobs_error === '') {
    $jobs = [
        ['job_ref' => 'EDU01', 'title' => 'Junior Web Developer'],
        ['job_ref' => 'EDU02', 'title' => 'Learning Content Assistant'],
        ['job_ref' => 'EDU03', 'title' => 'Digital Marketing Specialist'],
        ['job_ref' => 'EDU04', 'title' => 'Education Account Executive'],
        ['job_ref' => 'EDU05', 'title' => 'HR Coordinator'],
        ['job_ref' => 'EDU06', 'title' => 'Financial Analyst'],
        ['job_ref' => 'EDU07', 'title' => 'Student Support Agent'],
        ['job_ref' => 'EDU08', 'title' => 'Education Platform Coordinator'],
        ['job_ref' => 'EDU09', 'title' => 'Learning Experience Researcher'],
        ['job_ref' => 'EDU10', 'title' => 'UI/UX Designer'],
        ['job_ref' => 'NW102', 'title' => 'Network Administrator'],
        ['job_ref' => 'WD101', 'title' => 'Web Developer'],
    ];
}
?>
<!-- AI used to generate logo of this page -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply</title>
    <link rel="stylesheet" href="styles/apply.css">
    <link rel="stylesheet" href="styles/nav.css">
</head>
<body id="trang">
    <div class="header">
        <div class="ok">
            <a class="brand" href="index.php" aria-label="EdTech home">
                <img id="logo" src="images/logo.jpg" alt="EdTech" width="65">
            </a>
            <?php require __DIR__ . '/nav.inc'; ?>
        </div>
    </div>

    <div id="diff">
        <h1>Job Application Form</h1>

        <form action="process_eoi.php" method="post" novalidate>

            <label for="jobref">Job Reference Number:</label>
            <select id="jobref" name="jobref" required>
                <option value="">Select a job</option>
                <?php foreach ($jobs as $job): ?>
                    <?php
                    $job_ref = htmlspecialchars($job['job_ref'], ENT_QUOTES, 'UTF-8');
                    $job_title = htmlspecialchars($job['title'], ENT_QUOTES, 'UTF-8');
                    $selected = $job['job_ref'] === $selected_jobref ? ' selected' : '';
                    ?>
                    <option value="<?= $job_ref ?>"<?= $selected ?>>
                        <?= $job_ref ?> - <?= $job_title ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if ($jobs_error !== ''): ?>
                <p role="alert"><?= htmlspecialchars($jobs_error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php elseif (count($jobs) === 0): ?>
                <p>No jobs are currently available.</p>
            <?php endif; ?>
            <br><br>

            <label for="firstname">First Name:</label>
            <input type="text" id="firstname" name="firstname"
                   placeholder="Enter up to 20 alphabetic characters">
            <br><br>

            <label for="lastname">Last Name:</label>
            <input type="text" id="lastname" name="lastname"
                   placeholder="Enter up to 20 alphabetic characters">
            <br><br>

            <label for="dob">Date of Birth (dd/mm/yyyy):</label>
            <input type="text" id="dob" name="dob"
                   placeholder="dd/mm/yyyy">
            <br><br>

            <fieldset>
                <legend>Gender:</legend>

                <input type="radio" id="male" name="gender"
                       value="Male">
                <label for="male">Male</label>

                <input type="radio" id="female" name="gender"
                       value="Female">
                <label for="female">Female</label>

                <input type="radio" id="other" name="gender"
                       value="Other">
                <label for="other">Other</label>
            </fieldset>
            <br>

            <label for="street">Street Address:</label>
            <input type="text" id="street" name="street">
            <br><br>

            <label for="suburb">Suburb/Town:</label>
            <input type="text" id="suburb" name="suburb">
            <br><br>

            <label for="state">State:</label>
            <select id="state" name="state">
                <option value="">Please select</option>
                <option value="VIC">VIC</option>
                <option value="NSW">NSW</option>
                <option value="QLD">QLD</option>
                <option value="NT">NT</option>
                <option value="WA">WA</option>
                <option value="SA">SA</option>
                <option value="TAS">TAS</option>
                <option value="ACT">ACT</option>
            </select>
            <br><br>

            <label for="postcode">Postcode:</label>
            <input type="text" id="postcode" name="postcode"
                   placeholder="Enter exactly 4 digits">
            <br><br>

            <label for="email">Email:</label>
            <input type="text" id="email" name="email">
            <br><br>

            <label for="phone">Phone Number:</label>
            <input type="text" id="phone" name="phone"
                   placeholder="Enter 8 to 12 digits">
            <br><br>

            <fieldset>
                <legend>Skills:</legend>

                <input type="checkbox" id="html" name="skills[]"
                       value="HTML">
                <label for="html">HTML</label>

                <input type="checkbox" id="css" name="skills[]"
                       value="CSS">
                <label for="css">CSS</label>

                <input type="checkbox" id="javascript" name="skills[]"
                       value="JavaScript">
                <label for="javascript">JavaScript</label>

                <input type="checkbox" id="python" name="skills[]"
                       value="Python">
                <label for="python">Python</label>
            </fieldset>
            <br>

            <label for="otherskills">Other Skills:</label>
            <br>
            <textarea id="otherskills" name="otherskills"
                      rows="5" cols="40"></textarea>
            <br><br>

            <div class="form-actions">
                <input type="submit" value="Apply">
                <input type="reset" value="Reset">
            </div>

        </form>
    </div>

    <footer>
        <p>&copy; 2026 EdTech – Educational Technology Company</p>
    </footer>
</body>
</html>