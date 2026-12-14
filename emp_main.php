<html>
    <body>
        <?php
            session_start();
        ?>
        <p1>Welcome to our online store! - Employee View!</p1>
        <br>
        <p3>What would you like to do? Please click one of the buttons</p3>
        <br>
        <?php

        if (isset($_SESSION["username"])) {
            echo '<p align="right"> Welcome '. $_SESSION["username"].'</p>';
            echo "<form action = 'emp_main.php' method = 'POST' >";
            echo "<p align='right'>";
            echo "<input type='submit' value='logout (double click)' name='logout'>";
            echo "<input type='submit' value='update product' name='updateProduct'>";
            echo "</p>";
            echo "</form>";
        } else {
            echo "<form action='emp_login.php' method='post'>";
            echo "<input type='submit' name = 'login' value='Log in'>";
            echo "</form>";
        }
        
        if (isset($_POST["logout"])) {
            session_destroy();
        }
        ?>
    </body>
</html>
