<?php
$search_submitted = array_key_exists("search", $_GET);
$search_term = isset($_GET["search"]) && is_string($_GET["search"])
    ? trim($_GET["search"])
    : "";
$search_results = array();
$search_error = $search_submitted && isset($_GET["search"]) && !is_string($_GET["search"])
    ? "Please enter a valid search term."
    : "";

if ($search_submitted && $search_error === "") {
    require_once("settings.php");
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = mysqli_connect($host, $user, $pwd, $sql_db);

    if (!$conn) {
        $search_error = "Job search is unavailable right now.";
    } else {
        mysqli_set_charset($conn, "utf8mb4");
        if ($search_term === "") {
            $statement = mysqli_prepare($conn, "SELECT job_ref, title, description FROM jobs ORDER BY title");
        } else {
            $statement = mysqli_prepare($conn, "SELECT job_ref, title, description FROM jobs WHERE title LIKE ? OR job_ref LIKE ? ORDER BY title");
        }

        if (!$statement) {
            $search_error = "Job search is unavailable right now.";
        } else {
            if ($search_term !== "") {
                $search_pattern = "%" . $search_term . "%";
                mysqli_stmt_bind_param($statement, "ss", $search_pattern, $search_pattern);
            }

            if (mysqli_stmt_execute($statement)) {
                $result = mysqli_stmt_get_result($statement);
                if ($result) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $search_results[] = $row;
                    }
                } else {
                    $search_error = "Job search is unavailable right now.";
                }
            } else {
                $search_error = "Job search is unavailable right now.";
            }
            mysqli_stmt_close($statement);
        }
        mysqli_close($conn);
    }
}

function escape_html($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jobs | EdTech</title>
  <link rel="stylesheet" href="styles/styles.css">
</head>
<body>
  <header class="header">
    <div class="ok">
      <a href="index.php" aria-label="EdTech home">
        <img id="logo" src="images/edtechlogo.jpg" alt="EdTech logo" width="65">
      </a>

      <nav aria-label="Main navigation">
        <div class="menu"><a href="login.php"><strong>LOGIN</strong></a></div>
        <div class="menu"><a href="index.php"><strong>MENU</strong></a></div>
        <div class="menu"><a href="jobs.php" aria-current="page"><strong>JOBS</strong></a></div>
        <div class="menu"><a href="apply.php"><strong>APPLY</strong></a></div>
        <div class="menu"><a href="about.php"><strong>ABOUT</strong></a></div>
      </nav>
    </div>


  </header>

  <main>
    <?php if ($search_submitted): ?>
      <section class="job-search-results" aria-live="polite">
        <h2>Search Results</h2>
        <?php if ($search_error !== ""): ?>
          <p><?php echo escape_html($search_error); ?></p>
        <?php elseif (count($search_results) === 0): ?>
          <p>No jobs matched your search.</p>
        <?php else: ?>
          <p><?php echo count($search_results); ?> job(s) found.</p>
          <div class="job-table-wrap">
            <table class="job-table">
              <thead>
                <tr>
                  <th scope="col">Position</th>
                  <th scope="col">Job Code</th>
                  <th scope="col">Description</th>
                  <th scope="col">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($search_results as $job): ?>
                  <tr>
                    <td><?php echo escape_html($job["title"]); ?></td>
                    <td><?php echo escape_html($job["job_ref"]); ?></td>
                    <td><?php echo escape_html($job["description"]); ?></td>
                    <td><a href="apply.php?jobref=<?php echo rawurlencode($job["job_ref"]); ?>">Apply</a></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </section>
    <?php endif; ?>

    <section class="intro">
      <h2>Careers at EdTech</h2>
      <p>
        EdTech develops digital learning tools and online education platforms.
        Our goal is to make education more accessible and inclusive for everyone.
        Join us to help create user-friendly digital learning experiences.
      </p>
    </section>

    <section id="jobs">
      <h2>Available Jobs</h2>
      <h3>Explore opportunities at EdTech</h3>

      <div class="job-table-wrap">
        <table class="job-table">
          <caption>Available positions by department</caption>
          <thead>
            <tr>
              <th rowspan="2" scope="col">Department</th>
              <th colspan="2" scope="colgroup">Job Information</th>
            </tr>
            <tr>
              <th scope="col">Position</th>
              <th scope="col">Job Code</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Technology</td>
              <td><a href="#edu01">Junior Web Developer</a></td>
              <td>EDU01</td>
            </tr>
            <tr>
              <td>Education</td>
              <td><a href="#edu02">Learning Content Assistant</a></td>
              <td>EDU02</td>
            </tr>
            <tr>
              <td>Marketing</td>
              <td><a href="#edu03">Digital Marketing Specialist</a></td>
              <td>EDU03</td>
            </tr>
            <tr>
              <td>Sales</td>
              <td><a href="#edu04">Education Account Executive</a></td>
              <td>EDU04</td>
            </tr>
            <tr>
              <td>Human Resources</td>
              <td><a href="#edu05">HR Coordinator</a></td>
              <td>EDU05</td>
            </tr>
            <tr>
              <td>Finance</td>
              <td><a href="#edu06">Financial Analyst</a></td>
              <td>EDU06</td>
            </tr>
            <tr>
              <td>Customer Support</td>
              <td><a href="#edu07">Student Support Agent</a></td>
              <td>EDU07</td>
            </tr>
            <tr>
              <td>Operations</td>
              <td><a href="#edu08">Education Platform Coordinator</a></td>
              <td>EDU08</td>
            </tr>
            <tr>
              <td>Research</td>
              <td><a href="#edu09">Learning Experience Researcher</a></td>
              <td>EDU09</td>
            </tr>
            <tr>
              <td>Design</td>
              <td><a href="#edu10">UI/UX Designer</a></td>
              <td>EDU10</td>
            </tr>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="2">View all available positions</td>
              <td><a href="#job-listings">See Jobs</a></td>
            </tr>
          </tfoot>
        </table>
      </div>

      <h2 id="job-listings">Job Details</h2>

      <article class="job" id="edu01">
        <h3>Junior Web Developer — EDU01</h3>
        <p>Help build and improve EdTech’s online education platforms and digital learning tools.</p>
        <h4>Responsibilities</h4>
        <ul>
          <li>Develop and update website features using HTML and CSS.</li>
          <li>Help make pages work well on phones, tablets, and computers.</li>
          <li>Work with designers to improve the learning experience.</li>
        </ul>
        <h4>Requirements</h4>
        <ul>
          <li>Basic knowledge of HTML and CSS.</li>
          <li>Interest in accessible, user-friendly websites.</li>
          <li>Good communication and problem-solving skills.</li>
        </ul>
        <a href="apply.php" aria-label="Apply for Junior Web Developer">Apply for this job</a>
      </article>

      <article class="job" id="edu02">
        <h3>Learning Content Assistant — EDU02</h3>
        <p>Help prepare clear and useful learning materials for EdTech’s online courses.</p>
        <h4>Responsibilities</h4>
        <ul>
          <li>Organise lesson text, images, and other learning materials.</li>
          <li>Check content for clarity, spelling, and accuracy.</li>
          <li>Work with educators to prepare online course content.</li>
        </ul>
        <h4>Requirements</h4>
        <ul>
          <li>Strong writing and attention-to-detail skills.</li>
          <li>Interest in education and online learning.</li>
          <li>Good organisation and teamwork skills.</li>
        </ul>
        <a href="apply.php" aria-label="Apply for Learning Content Assistant">Apply for this job</a>
      </article>

      <article class="job" id="edu03">
        <h3>Digital Marketing Specialist — EDU03</h3>
        <p>Help more students and educators discover EdTech’s learning tools and services.</p>
        <h4>Responsibilities</h4>
        <ul>
          <li>Prepare content for digital marketing campaigns.</li>
          <li>Help manage social media and company updates.</li>
          <li>Review campaign results and suggest improvements.</li>
        </ul>
        <h4>Requirements</h4>
        <ul>
          <li>Interest in digital marketing and communication.</li>
          <li>Clear writing and creative thinking skills.</li>
          <li>Ability to work well with a team.</li>
        </ul>
        <a href="apply.php" aria-label="Apply for Digital Marketing Specialist">Apply for this job</a>
      </article>

      <article class="job" id="edu04">
        <h3>Education Account Executive — EDU04</h3>
        <p>Build relationships with schools and organisations interested in EdTech’s services.</p>
        <h4>Responsibilities</h4>
        <ul>
          <li>Talk with potential education customers about their needs.</li>
          <li>Explain EdTech products and services clearly.</li>
          <li>Keep customer information and follow-up notes organised.</li>
        </ul>
        <h4>Requirements</h4>
        <ul>
          <li>Good communication and relationship-building skills.</li>
          <li>Interest in education technology.</li>
          <li>Confidence presenting information to others.</li>
        </ul>
        <a href="apply.php" aria-label="Apply for Education Account Executive">Apply for this job</a>
      </article>

      <article class="job" id="edu05">
        <h3>HR Coordinator — EDU05</h3>
        <p>Support the people and processes that help EdTech’s team do its best work.</p>
        <h4>Responsibilities</h4>
        <ul>
          <li>Help organise interviews and staff onboarding.</li>
          <li>Maintain employee records carefully and confidentially.</li>
          <li>Assist with staff communications and team activities.</li>
        </ul>
        <h4>Requirements</h4>
        <ul>
          <li>Strong organisation and communication skills.</li>
          <li>Respect for privacy and confidential information.</li>
          <li>Helpful, reliable approach to teamwork.</li>
        </ul>
        <a href="apply.php" aria-label="Apply for HR Coordinator">Apply for this job</a>
      </article>

      <article class="job" id="edu06">
        <h3>Financial Analyst — EDU06</h3>
        <p>Help EdTech understand financial information and plan its resources responsibly.</p>
        <h4>Responsibilities</h4>
        <ul>
          <li>Organise and review financial data.</li>
          <li>Prepare simple reports to support planning.</li>
          <li>Check figures for accuracy and raise questions when needed.</li>
        </ul>
        <h4>Requirements</h4>
        <ul>
          <li>Numeracy and attention-to-detail skills.</li>
          <li>Comfort working with spreadsheets and data.</li>
          <li>Responsible handling of confidential information.</li>
        </ul>
        <a href="apply.php" aria-label="Apply for Financial Analyst">Apply for this job</a>
      </article>

      <article class="job" id="edu07">
        <h3>Student Support Agent — EDU07</h3>
        <p>Help students use EdTech’s online learning platform and find answers to their questions.</p>
        <h4>Responsibilities</h4>
        <ul>
          <li>Respond to student questions in a friendly and clear way.</li>
          <li>Help users with basic platform issues.</li>
          <li>Pass complex technical problems to the right team.</li>
        </ul>
        <h4>Requirements</h4>
        <ul>
          <li>Patient, helpful communication style.</li>
          <li>Basic confidence using websites and computers.</li>
          <li>Good problem-solving and listening skills.</li>
        </ul>
        <a href="apply.php" aria-label="Apply for Student Support Agent">Apply for this job</a>
      </article>

      <article class="job" id="edu08">
        <h3>Education Platform Coordinator — EDU08</h3>
        <p>Help coordinate the daily work that keeps EdTech’s learning platform organised and available.</p>
        <h4>Responsibilities</h4>
        <ul>
          <li>Coordinate platform updates and learning content schedules.</li>
          <li>Share progress and issues with the relevant teams.</li>
          <li>Help check that platform tasks are completed on time.</li>
        </ul>
        <h4>Requirements</h4>
        <ul>
          <li>Strong organisation and time-management skills.</li>
          <li>Clear communication and teamwork.</li>
          <li>Interest in online education platforms.</li>
        </ul>
        <a href="apply.php" aria-label="Apply for Education Platform Coordinator">Apply for this job</a>
      </article>

      <article class="job" id="edu09">
        <h3>Learning Experience Researcher — EDU09</h3>
        <p>Study how people use online learning tools and help make those experiences better.</p>
        <h4>Responsibilities</h4>
        <ul>
          <li>Gather feedback from learners and educators.</li>
          <li>Look for patterns in feedback and research findings.</li>
          <li>Share ideas to improve courses and platform features.</li>
        </ul>
        <h4>Requirements</h4>
        <ul>
          <li>Curiosity about how people learn.</li>
          <li>Good listening, writing, and analysis skills.</li>
          <li>Careful and respectful approach to gathering feedback.</li>
        </ul>
        <a href="apply.php" aria-label="Apply for Learning Experience Researcher">Apply for this job</a>
      </article>

      <article class="job" id="edu10">
        <h3>UI/UX Designer — EDU10</h3>
        <p>Design clear and engaging experiences for students and educators using EdTech products.</p>
        <h4>Responsibilities</h4>
        <ul>
          <li>Plan page layouts and simple user journeys.</li>
          <li>Create design mock-ups for learning tools.</li>
          <li>Work with developers to improve accessibility and usability.</li>
        </ul>
        <h4>Requirements</h4>
        <ul>
          <li>Interest in digital design and online education.</li>
          <li>Attention to accessibility and ease of use.</li>
          <li>Good communication and creative problem-solving skills.</li>
        </ul>
        <a href="apply.php" aria-label="Apply for UI/UX Designer">Apply for this job</a>
      </article>
    </section>
  </main>

  <footer>
    <p>&copy; 2026 EdTech – Educational Technology Company</p>
  </footer>
</body>
</html>