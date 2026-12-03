<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once("settings.php");
$conn = mysqli_connect($host, $user, $pwd, $sql_db);
?>
<?php include("header.inc");?>

<div class="manage-container">
    <h1 class="dashboard-title">HR Manager Dashboard</h1>
    <p class="welcome-text">Welcome, <?php echo $_SESSION['admin_username'] ?? 'Admin'; ?>! | <a href="logout.php">Logout</a></p>

    <div class="card">
        <h3>Search & Filter</h3>
        <form action="manage.php" method="post">
            <div class="form-row">
                <div class="form-group">
                    <label>Job Reference:</label> 
                    <input type="text" name="job_ref">
                </div>
                <div class="form-group">
                    <label>First Name:</label> 
                    <input type="text" name="fname">
                </div>
                <div class="form-group">
                    <label>Last Name:</label> 
                    <input type="text" name="lname">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Sort By:</label>
                    <select name="sort_by">
                        <option value="EOInumber">EOI Number</option>
                        <option value="job_ref">Job Reference</option>
                        <option value="first_name">First Name</option>
                    </select>
                </div>
                <div class="form-group btn-group">
                    <input type="submit" class="btn btn-primary" name="search" value="Search">
                    <input type="submit" class="btn btn-secondary" name="list_all" value="List All EOIs">
                </div>
            </div>
        </form>
    </div>

    <div class="card">
        <h3>Update EOI Status</h3>
        <form action="manage.php" method="post">
            <div class="form-row">
                <div class="form-group">
                    <label>EOI Number:</label> 
                    <input type="number" name="eoi_num" required>
                </div>
                <div class="form-group">
                    <label>New Status:</label>
                    <select name="new_status">
                        <option value="New">New</option>
                        <option value="Current">Current</option>
                        <option value="Final">Final</option>
                    </select>
                </div>
                <div class="form-group btn-group">
                    <input type="submit" class="btn btn-primary" name="update_status" value="Update Status">
                </div>
            </div>
        </form>
    </div>

    <div class="card">
        <h3>Delete EOIs by Job Reference</h3>
        <form action="manage.php" method="post">
            <div class="form-row">
                <div class="form-group">
                    <label>Job Reference:</label> 
                    <input type="text" name="delete_job_ref" required>
                </div>
                <div class="form-group btn-group">
                    <input type="submit" class="btn btn-danger" name="delete_eoi" value="Delete All EOIs">
                </div>
            </div>
        </form>
    </div>

    <div class="card result-card">
        <h3>Results</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>EOI Number</th>
                    <th>Job Ref</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $sql = "";

            // Search 
            if (isset($_POST['list_all'])) {
                $sql = "SELECT * FROM eoi";
            } elseif (isset($_POST['search'])) {
                $job_ref = mysqli_real_escape_string($conn, $_POST['job_ref']);
                $fname = mysqli_real_escape_string($conn, $_POST['fname']);
                $lname = mysqli_real_escape_string($conn, $_POST['lname']);
                // bỏ qua kt đặc biệt
                $conditions = array();
                if (!empty($job_ref)) $conditions[] = "job_ref = '$job_ref'";
                if (!empty($fname)) $conditions[] = "first_name LIKE '%$fname%'";
                if (!empty($lname)) $conditions[] = "last_name LIKE '%$lname%'";
                
                $sql = "SELECT * FROM eoi";
                if (count($conditions) > 0) {
                    $sql .= " WHERE " . implode(' AND ', $conditions);
                }
                // . là để nối chuỗi, implode là nối mảng thành chuỗi
            }

            // Sorting
            if (!empty($sql) && isset($_POST['sort_by'])) {
                $sort_by = mysqli_real_escape_string($conn, $_POST['sort_by']);
                $sql .= " ORDER BY $sort_by ASC";
                // từ A đến Z
            }

            // Table Display
            if (!empty($sql)) {
                $result = mysqli_query($conn, $sql);
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['EOInumber'] . "</td>";
                        echo "<td>" . $row['job_ref'] . "</td>";
                        echo "<td>" . $row['first_name'] . " " . $row['last_name'] . "</td>";
                        echo "<td>" . $row['email'] . "</td>";
                        echo "<td><span class='status-badge'>" . $row['status'] . "</span></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' class='no-records'>No records found</td></tr>";
                }
            }

            // Status Update
            if (isset($_POST['update_status'])) {
                $eoi_num = $_POST['eoi_num'];
                $new_status = mysqli_real_escape_string($conn, $_POST['new_status']);
                
                $update_sql = "UPDATE eoi SET status = '$new_status' WHERE EOInumber = $eoi_num";
                if (mysqli_query($conn, $update_sql)) {
                    echo "<p class='success-msg'>Updated EOI $eoi_num to $new_status!</p>";
                }
            }

            // Job Delete
            if (isset($_POST['delete_eoi'])) {
                $delete_ref = mysqli_real_escape_string($conn, $_POST['delete_job_ref']);
                
                $delete_sql = "DELETE FROM eoi WHERE job_ref = '$delete_ref'";
                if (mysqli_query($conn, $delete_sql)) {
                    echo "<p class='danger-msg'>Deleted all EOIs for Job Reference: $delete_ref</p>";
                }
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("footer.inc");?>
<?php mysqli_close($conn); ?>