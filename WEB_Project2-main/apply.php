<?php
require_once __DIR__ . "/settings.php";

mysqli_report(MYSQLI_REPORT_OFF);
$jobs = array();
$jobs_error = "";
$selected_jobref = isset($_GET["jobref"]) && is_string($_GET["jobref"])
    ? $_GET["jobref"]
    : "";

$conn = mysqli_connect($host, $user, $pwd, $sql_db);
if (!$conn) {
    $jobs_error = "The job list is unavailable right now. Please try again later.";
} else {
    mysqli_set_charset($conn, "utf8mb4");
    $result = mysqli_query($conn, "SELECT job_ref, title FROM jobs ORDER BY title");
    if (!$result) {
        $jobs_error = "The job list is unavailable right now. Please try again later.";
    } else {
        while ($job = mysqli_fetch_assoc($result)) {
            $jobs[] = $job;
        }
        mysqli_free_result($result);
    }
    mysqli_close($conn);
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
</head>
<body id="trang">
    <div class="header">
        <div class="ok">
            <img id="logo" src="images/logo.jpg" alt="EdTech logo" width="65">
            <nav>
                <div class="menu"><a href="login.php"><strong>LOGIN</strong></a></div>
                <div class="menu"><a href="index.php"><strong>MENU</strong></a></div>
                <div class="menu"><a href="jobs.php"><strong>JOBS</strong></a></div>
                <div class="menu"><a href="apply.php"><strong>APPLY</strong></a></div>
                <div class="menu"><a href="about.php"><strong>ABOUT</strong></a></div>
            </nav>
        </div>
    </div>

    <div id="diff">
        <h1>Job Application Form</h1>

        <form action="process_eoi.php" method="post" novalidate>

            <label for="jobref">Job Reference Number:</label>
            <select id="jobref" name="jobref" required>
                <option value="">Select a job reference</option>
                <?php foreach ($jobs as $job): ?>
                    <?php
                    $job_ref = htmlspecialchars($job["job_ref"], ENT_QUOTES, "UTF-8");
                    $job_title = htmlspecialchars($job["title"], ENT_QUOTES, "UTF-8");
                    $selected = $job["job_ref"] === $selected_jobref ? " selected" : "";
                    ?>
                    <option value="<?php echo $job_ref; ?>"<?php echo $selected; ?>>
                        <?php echo $job_ref . " - " . $job_title; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if ($jobs_error !== ""): ?>
                <p role="alert"><?php echo htmlspecialchars($jobs_error, ENT_QUOTES, "UTF-8"); ?></p>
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