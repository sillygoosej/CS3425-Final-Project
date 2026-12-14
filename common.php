<?php
require "dbProject.php";
function get_products($category)
{
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT category_name, product_name, description, price, act_stock FROM product where category_name = :category and discontinued != 'yes'");
        $statement->bindParam(":category", $category);
        $statement->execute();
        return $statement->fetchAll();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
?>
<?php
function get_category()
{
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT category_name FROM category");
        $statement->execute();
        return $statement->fetchAll();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
function get_orders($username)
{
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT order_number, time, status, total from orders natural join customer where username = :username");
        $statement->bindParam(":username", $username);
        $statement->execute();
        return $statement->fetchAll();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
function get_ProductOrders($username, $ordernumber)
{
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT product_id, product_name, ordered_price, quantity from ((customer natural join orders) natural join hasProduct) natural join product where username = :username and order_number = :ordernumber");
        $statement->bindParam(":username", $username);
        $statement->bindParam(":ordernumber", $ordernumber);
        $statement->execute();
        return $statement->fetchAll();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
?>
