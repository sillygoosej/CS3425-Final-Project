<!DOCTYPE html>
<html>
    <head>
    <title>Online Store - Employee View</title>
    </head>
    <body>
        <?php
            require "common.php";
            session_start();
        ?>
        <h2>Welcome to our online store! - Employee View!</h2>
        <p3>What would you like to do? Please click one of the buttons</p3>
        <br>
        <?php

        # Placed to the front so these are changed before any display!
        if(isset($_POST["changeType"])) {
            if ($_POST["changeType"] == "Price" and is_numeric($_POST["changeAmt"])) {
            change_prod_price($_POST["prodID"], $_POST["changeAmt"], 1); # NOTE!!! Employee ID hard set to 1, PLEASE FIX TO PROPER FETCH
            }
            if ($_POST["changeType"] == "Stock" and is_numeric($_POST["changeAmt"])) {
                change_prod_stock($_POST["prodID"], $_POST["changeAmt"], 1); # NOTE!!! Employee ID hard set to 1, PLEASE FIX TO PROPER FETCH
            }
        }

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

        if (isset($_POST["updateProduct"]) or isset($_POST["prodSelect"])) {
            $prodData = get_emp_products();
            echo "<h3> Employee Product Table : </h3>";
            echo "<table border=\"1\">";
            echo "<tr>";
            echo "<th>ID</th>";
            echo "<th>Product</th>";
            echo "<th>Category</th>";
            echo "<th>Price</th>";
            echo "<th>Stock</th>";
            echo "<th>Threshold</th>";
            echo "<th>Status</th>";
            echo "<th> </th>";
            echo "</tr>";
            foreach ($prodData as $row) {
                echo "<tr>";
                echo "<td>" . $row[0] . "</td>";
                echo "<td>" . $row[1] . "</td>";
                echo "<td>" . $row[2] . "</td>";
                echo "<td>" . $row[3] . "</td>";
                echo "<td>" . $row[4] . "</td>";
                echo "<td>" . $row[5] . "</td>";
                if ($row[6] == "no") {
                    echo "<td>" . "Active" . "</td>";
                }else{
                    echo "<td>" . "Discontinued" . "</td>";
                }
                echo "<td>";
                    echo "<form action = 'emp_main.php' method = 'POST' >";
                    echo "<input type='hidden' name='prodID' value=" . $row[0] . ">";
                    echo "<input type='submit' value='select' name='prodSelect'>";
                    echo "</form>";
                echo "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }

        if (isset($_POST["prodSelect"])) {
            echo "<h3> Selected Product ID : " . $_POST["prodID"] . "</h3>";

            echo "<form action = 'emp_main.php' method = 'POST' >";
            echo "<p>Change Price : ";
            echo "<input type='text' name='changeAmt'>";
            echo "<input type='hidden' name='changeType' value='Price'>";
            echo "<input type='hidden' name='prodID' value=" . $_POST["prodID"] . ">";
            echo "<input type='submit' value='select' name='prodSelect'>";
            echo "</p></form>";

            echo "<form action = 'emp_main.php' method = 'POST' >";
            echo "<p>Change Stock : ";
            echo "<input type='text' name='changeAmt'>";
            echo "<input type='hidden' name='changeType' value='Stock'>";
            echo "<input type='hidden' name='prodID' value=" . $_POST["prodID"] . ">";
            echo "<input type='submit' value='select' name='prodSelect'>";
            echo "</p></form>";

            $prodStockHistory = get_stock_history($_POST["prodID"]);
            echo "<h4> Product Stock History : </h4>";
            echo "<table border=\"1\">";
            echo "<tr>";
            echo "<th>When</th>";
            echo "<th>Action</th>";
            echo "<th>Old Stock</th>";
            echo "<th>New Stock</th>";
            echo "<th>Change</th>";
            echo "<th>By</th>";
            echo "<th>Order</th>";
            echo "</tr>";
            foreach ($prodStockHistory as $row) {
                echo "<tr>";
                echo "<td>" . $row[0] . "</td>";
                echo "<td>" . $row[1] . "</td>";
                echo "<td>" . $row[2] . "</td>";
                echo "<td>" . $row[3] . "</td>";
                echo "<td>" . $row[4] . "</td>";
                echo "<td>" . $row[5] . "</td>";
                echo "<td>" . $row[6] . "</td>";
                echo "</tr>";
            }
            echo "</table>";

            $prodPriceHistory = get_price_history($_POST["prodID"]);
            echo "<h4> Product Price History : </h4>";
            echo "<table border=\"1\">";
            echo "<tr>";
            echo "<th>When</th>";
            echo "<th>Action</th>";
            echo "<th>Old Price</th>";
            echo "<th>New Price</th>";
            echo "<th>Change</th>";
            echo "<th>By</th>";
            echo "</tr>";
            foreach ($prodPriceHistory as $row) {
                echo "<tr>";
                echo "<td>" . $row[0] . "</td>";
                echo "<td>" . $row[1] . "</td>";
                echo "<td>" . $row[2] . "</td>";
                echo "<td>" . $row[3] . "</td>";
                echo "<td>" . $row[4] . "</td>";
                echo "<td>" . $row[5] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        ?>
    </body>
</html>
