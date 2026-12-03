<?php include("header.inc");?>
        </div>
    </div>
    <form action="process_login.php" method="post">
        <label>Username: </label>
        <input type="text" name="username" required><br><br>
        
        <label>Password: </label>
        <input type="password" name="password" required><br><br>
        
        <input type="submit" value="Login">
    </form>
    <div id="wrong">
        <?php 
        if(isset($_GET['error'])) {
            echo "<p>   Wrong username or password!</p>";
        } 
        ?>
    </div>
<?php include("footer.inc");?>
