<?php
// 1. Block direct access: if the form was not submitted, go back to the form
if (!isset($_POST["jobref"])) {
    header("Location: apply.php");
    exit();
}

require_once("settings.php");

function post_value($key) {
    return isset($_POST[$key]) && is_string($_POST[$key])
        ? trim($_POST[$key])
        : "";
}

// 3. Get the data from the form
$jobref       = post_value("jobref");
$first_name   = post_value("firstname");
$last_name    = post_value("lastname");
$dob          = post_value("dob");
$gender       = post_value("gender");
$street       = post_value("street");
$suburb       = post_value("suburb");
$state        = post_value("state");
$postcode     = post_value("postcode");
$email        = post_value("email");
$phone        = post_value("phone");
$other_skills = post_value("otherskills");

$allowed_skills = array("HTML", "CSS", "JavaScript", "Python");
$submitted_skills = isset($_POST["skills"]) && is_array($_POST["skills"])
    ? $_POST["skills"]
    : array();
$skills = array();
foreach ($submitted_skills as $skill) {
    if (is_string($skill) && in_array($skill, $allowed_skills, true)) {
        $skills[] = $skill;
    }
}
$skills = implode(",", array_unique($skills));

// 4. Connect to the database (details in settings.php)
mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect($host, $user, $pwd, $sql_db);
if ($conn) {
    mysqli_set_charset($conn, "utf8mb4");
}

// 5. Check every field and collect the errors
$errors = array();

if (!$conn) {
    $errors[] = "Database connection failed.";
}

if (!preg_match("/^[A-Za-z0-9]{5}$/", $jobref)) {
    $errors[] = "Job reference must be exactly 5 letters or digits.";
} else if ($conn) {
    // the job reference must exist in the jobs table
    $job_lookup = mysqli_prepare($conn, "SELECT job_ref FROM jobs WHERE job_ref = ?");
    if (!$job_lookup) {
        $errors[] = "Could not verify the selected job. Please try again later.";
    } else {
        if (!mysqli_stmt_bind_param($job_lookup, "s", $jobref) || !mysqli_stmt_execute($job_lookup)) {
            $errors[] = "Could not verify the selected job. Please try again later.";
        } else {
            $result = mysqli_stmt_get_result($job_lookup);
            if (!$result) {
                $errors[] = "Could not verify the selected job. Please try again later.";
            } elseif (mysqli_num_rows($result) == 0) {
                $errors[] = "Job reference does not exist.";
            }
        }
        mysqli_stmt_close($job_lookup);
    }
}

if (!preg_match("/^[A-Za-z]{1,20}$/", $first_name)) {
    $errors[] = "First name must be 1 to 20 letters only.";
}

if (!preg_match("/^[A-Za-z]{1,20}$/", $last_name)) {
    $errors[] = "Last name must be 1 to 20 letters only.";
}

// date of birth: dd/mm/yyyy
$dob_sql = "";
if (!preg_match("#^(\d{2})/(\d{2})/(\d{4})$#", $dob, $m) || !checkdate((int)$m[2], (int)$m[1], (int)$m[3])) {
    $errors[] = "Date of birth must be a real date in dd/mm/yyyy format.";
} else {
    // $m[1] = day, $m[2] = month, $m[3] = year. MySQL needs yyyy-mm-dd
    $dob_sql = $m[3] . "-" . $m[2] . "-" . $m[1];
    $age = date("Y") - (int)$m[3];
    if ($age < 15 || $age > 80) {
        $errors[] = "Age must be between 15 and 80.";
    }
}

if ($gender != "Male" && $gender != "Female" && $gender != "Other") {
    $errors[] = "Please select a gender.";
}

if (strlen($street) < 1 || strlen($street) > 40) {
    $errors[] = "Street address is required (maximum 40 characters).";
}

if (strlen($suburb) < 1 || strlen($suburb) > 40) {
    $errors[] = "Suburb/town is required (maximum 40 characters).";
}

$states = array("VIC", "NSW", "QLD", "NT", "WA", "SA", "TAS", "ACT");
if (!in_array($state, $states)) {
    $errors[] = "Please select a valid state.";
}

if (!preg_match("/^[0-9]{4}$/", $postcode)) {
    $errors[] = "Postcode must be exactly 4 digits.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

if (!preg_match("/^[0-9]{8,12}$/", $phone)) {
    $errors[] = "Phone number must be 8 to 12 digits.";
}

// 6. Show the page
include("header.inc");
echo "<link rel=\"stylesheet\" href=\"styles/eoi.css\">";
echo "<main class=\"eoi-result\"><div class=\"eoi-card\">";

if (count($errors) > 0) {
    // show error messages
    echo "<div class=\"eoi-icon eoi-icon-error\">!</div>";
    echo "<h1>Application could not be submitted</h1>";
    echo "<p class=\"eoi-sub\">Please fix the following and try again:</p>";
    echo "<ul class=\"eoi-errors\">";
    foreach ($errors as $e) {
        echo "<li>" . $e . "</li>";
    }
    echo "</ul>";
    echo "<div class=\"eoi-actions\"><a class=\"eoi-btn\" href=\"apply.php\">Back to the application form</a></div>";
} else {
    // 7. Create the eoi table if it does not exist
    $create = "CREATE TABLE IF NOT EXISTS eoi (
        EOInumber    INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        job_ref      VARCHAR(5)   NOT NULL,
        first_name   VARCHAR(20)  NOT NULL,
        last_name    VARCHAR(20)  NOT NULL,
        dob          DATE         NOT NULL,
        gender       ENUM('Male','Female','Other') NOT NULL,
        street       VARCHAR(40)  NOT NULL,
        suburb       VARCHAR(40)  NOT NULL,
        state        ENUM('VIC','NSW','QLD','NT','WA','SA','TAS','ACT') NOT NULL,
        postcode     CHAR(4)      NOT NULL,
        email        VARCHAR(100) NOT NULL,
        phone        VARCHAR(12)  NOT NULL,
        skills       SET('HTML','CSS','JavaScript','Python') NULL,
        other_skills TEXT NULL,
        status       ENUM('New','Current','Final') NOT NULL DEFAULT 'New'
    )";
    if (!mysqli_query($conn, $create)) {
        $result = false;
        echo "<div class=\"eoi-icon eoi-icon-error\">!</div>";
        echo "<h1>Something went wrong</h1>";
        echo "<p class=\"eoi-sub\">The application database is unavailable. Please try again later.</p>";
        echo "<div class=\"eoi-actions\"><a class=\"eoi-btn\" href=\"apply.php\">Back to the application form</a></div>";
    } else {
        // 8. Insert the application using a prepared statement
        $sql = "INSERT INTO eoi (job_ref, first_name, last_name, dob, gender, street, suburb, state, postcode, email, phone, skills, other_skills)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $statement = mysqli_prepare($conn, $sql);
        if ($statement) {
            $result = mysqli_stmt_bind_param(
                $statement,
                "sssssssssssss",
                $jobref,
                $first_name,
                $last_name,
                $dob_sql,
                $gender,
                $street,
                $suburb,
                $state,
                $postcode,
                $email,
                $phone,
                $skills,
                $other_skills
            ) && mysqli_stmt_execute($statement);
        } else {
            $result = false;
        }

        if ($result) {
            // get the EOInumber that MySQL created
            $eoi_number = mysqli_insert_id($conn);
            mysqli_stmt_close($statement);

            echo "<div class=\"eoi-icon eoi-icon-ok\">&#10003;</div>";
            echo "<h1>Application received</h1>";
            echo "<p class=\"eoi-sub\">Thank you, " . htmlspecialchars($first_name, ENT_QUOTES, "UTF-8") . ". Your application has been submitted.</p>";
            echo "<div class=\"eoi-number\"><span>Your EOI number</span><strong>" . $eoi_number . "</strong></div>";
            echo "<ul class=\"eoi-details\">";
            echo "<li><span>Position</span><strong>" . htmlspecialchars($jobref, ENT_QUOTES, "UTF-8") . "</strong></li>";
            echo "<li><span>Applicant</span><strong>" . htmlspecialchars($first_name . " " . $last_name, ENT_QUOTES, "UTF-8") . "</strong></li>";
            echo "<li><span>Email</span><strong>" . htmlspecialchars($email, ENT_QUOTES, "UTF-8") . "</strong></li>";
            echo "<li><span>Status</span><strong>New</strong></li>";
            echo "</ul>";
            echo "<p class=\"eoi-note\">Please keep your EOI number for your records.</p>";
            echo "<div class=\"eoi-actions\"><a class=\"eoi-btn\" href=\"index.php\">Back to home</a> <a class=\"eoi-btn eoi-btn-light\" href=\"jobs.php\">View more jobs</a></div>";
        } else {
            if ($statement) {
                mysqli_stmt_close($statement);
            }
            echo "<div class=\"eoi-icon eoi-icon-error\">!</div>";
            echo "<h1>Something went wrong</h1>";
            echo "<p class=\"eoi-sub\">We could not save your application. Please try again.</p>";
            echo "<div class=\"eoi-actions\"><a class=\"eoi-btn\" href=\"apply.php\">Back to the application form</a></div>";
        }
    }
}

echo "</div></main>";
include("footer.inc");
if ($conn) {
    mysqli_close($conn);
}
?>