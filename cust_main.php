<!DOCTYPE html>
<html>
    <head>
    <title>Online Store - Customer View</title>
    </head>
    <?php
    require "common.php";
    ?>
    <body>
        <?php
            session_start();
        ?>
        <h2>Welcome to our online store! - Customer View!</h2>
        <p3>What would you like to do?</p3>
        <br>
        <?php

        if (isset($_SESSION["username"])) {
            echo '<p align="right"> Welcome '. $_SESSION["username"].'</p>';
            echo "<form action = 'cust_main.php' method = 'POST' >";
            echo "<p align='right'>";
            echo "<input type='submit' value='logout (double click)' name='logout'>";
            echo "<input type='submit' value='shop' name='shop'>";
            echo "<input type='submit' value='View Orders' name='viewOrders'>";
            echo "<input type='submit' value='Change Password' name='changePassword'>";
            echo "</p>";
            echo "</form>";
        }
        else {
            echo "<form action='cust_login.php' method='post'>";
            echo "<input type='submit' name = 'login' value='Log in'>";
            echo "<input type='submit' name = 'register' value='Register'>";
            echo "</form>";
            echo "<form action='cust_main.php' method='post'>";
            echo "<input type='submit' name = 'shop' value='shop'>";
            echo "</form>";

        }
        if (isset($_POST["logout"])) {
            session_destroy();
        }

        # Shopping Cart Things
        if (isset($_SESSION["username"])) {

            # CartUpdate form submission.
            if (isset($_POST["cartupdate"])) {
                switch ($_POST["cartupdate"]) {
                    case "Update":
                        update_cart($_POST["prodID"], $_POST["amount"], 101); # NOTE!!! Customer ID hard set to 101, PLEASE FIX TO PROPER FETCH
                        break;
                    case "Remove":
                        remove_from_cart($_POST["prodID"], 101); # NOTE!!! Customer ID hard set to 101, PLEASE FIX TO PROPER FETCH
                        break;  
                }
            }

            # AddToCart form submission.
            if (isset($_POST["addToCart"]) and $_POST["amount"] != ""){
                add_to_cart($_POST["prodID"], $_POST["amount"], 101); # NOTE!!! Customer ID hard set to 101, PLEASE FIX TO PROPER FETCH
            }

            # The Display
            $cartData = get_cart_data(101); # NOTE!!! Customer ID hard set to 101, PLEASE FIX TO PROPER FETCH
            echo "<h3> Your Shopping Cart : </h3>";
            echo "<table border=\"1\">";
            echo "<tr>";
            echo "<th>Product</th>";
            echo "<th>Price</th>";
            echo "<th>Quantity</th>";
            echo "<th>Subtotal</th>";
            echo "<th> </th>";
            echo "</tr>";
            foreach ($cartData as $row) {
                echo "<tr>";
                echo "<td>" . $row[0] . "</td>";
                echo "<td>" . $row[1] . "</td>";
                echo "<td>";
                    echo "<form action = 'cust_main.php' method = 'POST' >";
                    echo "<input type='number' name='amount' value=" . $row[2] . ">";
                    echo "<input type='hidden' name='prodID' value=" . $row[0] . ">";
                    echo "<input type='submit' value='Update' name='cartupdate'>";
                    echo "</form>";
                echo "</td>";
                echo "<td>" . $row[3] . "</td>";
                echo "<td>";
                    echo "<form action = 'cust_main.php' method = 'POST' >";
                    echo "<input type='hidden' name='prodID' value=" . $row[0] . ">";
                    echo "<input type='submit' value='Remove' name='cartupdate'>";
                    echo "</form>";
                echo "</td>";
                echo "</tr>";
            }
            echo "</table>";
            echo "<form action = 'cust_main.php' method = 'POST' >";
            echo "<p1>Final Price at Checkout : " . get_cart_total(101) . " ";
            echo "<input type='submit' value='Checkout' name='checkout'>";
            echo "</p1></form><br><br>";
        }

        if (isset($_POST["shop"]) or isset($_POST["categories"]) or isset($_POST["addToCart"]))  {
            $categories = get_category();
            echo "<form action = 'cust_main.php' method = 'post'>";
            echo "Select a category: ";
            echo "<select name = 'categories' id = 'categories'>";
            foreach ($categories as $row) {
                echo "<option value='" . $row[0] . "'>" . $row[0] . "</option>";
            }
            echo "</select>";
            echo "<input type='submit' name = 'submit' value='Submit'>";
            echo "</form>";
            if (isset($_POST["categories"])) {
                $category = $_POST["categories"];
                $products = get_products($category);
                echo "<table border=\"1\">";
                echo "<tr>";
                echo "<th>Category</th>";
                echo "<th>Product</th>";
                echo "<th>Description</th>";
                echo "<th>Price</th>";
                echo "<th>In Stock</th>";
                if (isset($_SESSION["username"])) {
                    echo "<th>Quantity to order</th>";
                    echo "<th>Add to Cart</th>";
                }
                echo "</tr>";
                foreach ($products as $row) {
                    echo "<tr>";
                    echo "<td>" . $row[0] . "</td>";
                    echo "<td>" . $row[1] . "</td>";
                    echo "<td>" . $row[2] . "</td>";
                    echo "<td>" . $row[3] . "</td>";
                    echo "<td>" . $row[4] . "</td>";
                    if (isset($_SESSION["username"])) {
                         echo "<td><form action = 'cust_main.php' method = 'post'>";
                         echo "<input type='number' name='amount'></td>";
                         echo "<input type='hidden' name='prodID' value=" . $row[5] . ">";
                         echo "<td><input type='submit' name = 'addToCart' value='Add to Cart'></form></td>";
                    }
                    echo "</tr>";
                }
                echo "</table>";
            }
        }

        if (isset($_POST["viewOrders"])) {
            $orders = get_orders($_SESSION["username"]);
            echo "All orders: ";
                foreach ($orders as $row) {
                    echo "<p> Order number "  . $row[0] . ", time "  . $row[1] .  ", status "   . $row[2] .  ", total "   . $row[3] .  "</p>";
                    $products = get_ProductOrders($_SESSION["username"], $row[0]);
                    echo "<table border=\"1\">";
                    echo "<tr>";
                    echo "<th>Product ID</th>";
                    echo "<th>Product Name</th>";
                    echo "<th>Price</th>";
                    echo "<th>Quantity</th>";
                    echo "</tr>";
                    foreach ($products as $productArray) {
                        echo "<tr>";
                        echo "<td>" . $productArray[0] . "</td>";
                        echo "<td>" . $productArray[1] . "</td>";
                        echo "<td>" . $productArray[2] . "</td>";
                        echo "<td>" . $productArray[3] . "</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                }
        }

        if (isset($_POST["changePassword"])) {
            echo "<form action='cust_login.php' method='POST'>";
            echo "Enter old password: ";
            echo "<input type='password' name='old_password'><br>";
            echo "Enter new password: ";
            echo "<input type='password' name='new_password'><br>";
            echo "<input type='submit' name ='updatePassword' value='Update Password'>";
            echo "</form>";
        }

        ?>
    </body>
</html>
