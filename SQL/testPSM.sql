select * from employee;
call create_employee(3, 'newhire', 'newhire@email.com');
select * from employee;

select * from category;
call insert_category('newcat', 'Not a cat, but a category');
select * from category;

select * from product;
call insert_product(1011, 'newprod', 'It does something', 32.45, 10, 100, null, 'no', 'newcat');
select * from product;

select * from productHistory ph;
call log_product_update(1011, 'UPDATE', 32.45, 23.21, 100, 100, 2, null, null);
call log_product_update(1011, 'UPDATE', 23.21, 23.21, 100, 200, null, 100, 10);
select * from productHistory ph;

select * from orders;
select * from hasInCart hic where hic.customer_id = 100;
call checkout(100, @order_id, @out_of_stock);
select * from hasProduct hp;
select @order_id;
select @out_of_stock;

select * from hasInCart hic where hic.customer_id = 101;
call checkout(101, @order_id, @out_of_stock);
select * from hasInCart hic where hic.customer_id = 101;
select * from orders;
select @order_id;
select @out_of_stock;

update product p set p.product_id = 2000 where p.product_id = 1001;
select * from product;

set @reset_sample_data = 0;
delete from product p where p.product_id = 1001;
select * from product;

set @reset_sample_data = 1;
delete from product p where p.product_id = 1001;

select * from orders;
select * from hasProduct;
select * from customer;

insert into orders values
	(11, '2026-12-13 09:00:00', 90.50, 'delivered', 103);

insert into hasProduct values
	(11, 1001, 1, 4.00),
	(11, 1002, 1, 6.50),
	(11, 1006, 2, 40.00);

select time, action, old_stock, new_stock, 
	(select IFNULL((select username from employee e where e.employee_id = ph.employee_id), (select username from customer c where c.customer_id = ph.customer_id))) user,
	order_id from productHistory ph where (old_stock <> new_stock or isnull(old_stock)) and product_id = 1004;

select username from employee where employee_id = 1;

select IFNULL((select username from employee where employee_id = 100), (select username from customer where customer_id = 100));

select time, action, old_stock, new_stock, 
	(select ph.new_stock - (select ifnull((select ph.old_stock), 0))) diff,
	(select IFNULL((select username from employee e where e.employee_id = ph.employee_id), 
	(select username from customer c where c.customer_id = ph.customer_id))) user,
	order_id from productHistory ph 
	where (old_stock <> new_stock or isnull(old_stock)) and product_id = 1004;

select time, action, old_price, new_price, 
	(select CONCAT(round((1 - (ph.new_price / ph.old_price)) * 100, 1), "%")) diff,
	(select username from employee e where e.employee_id = ph.employee_id) user
	from productHistory ph 
	where (old_price <> new_price or isnull(old_price)) and product_id = 1006;

call log_product_update(1011, 'UPDATE', 
	(select price from product where product_id = 1011), "123", 
	(select act_stock from product where product_id = 1011), 200, 
	1, null, null);
select * from product where product_id = 1011;
select * from productHistory where product_id = 1011;


select * from hasInCart;

select product_id, (select price from product p where p.product_id = hic.product_id) price, 
	quantity, (select price * quantity) subtotal from hasInCart hic where hic.customer_id = 101;

select sum((select price from product p where p.product_id = hic.product_id) * quantity) from hasInCart hic where hic.customer_id = 100;

update hasInCart set quantity = 10 where customer_id = 101 and product_id = 1004;

delete from hasInCart where customer_id = 101 and product_id = 1006;

insert into hasInCart values (101, 1011, 10);

update hasInCart set quantity = 10 where customer_id = 101 and product_id = 1004;

select quantity from hasInCart where customer_id = 101 and product_id = 1011;

select product_id, if(p.discontinued = 'yes', 0, act_stock) from product p;

select (select p.product_name from product p where p.product_id = hic.product_id) name, 
	(hic.quantity <= (select if(p.discontinued = 'yes', 0, act_stock) 
		from product p where p.product_id = hic.product_id)) isValid
	from hasInCart hic where hic.customer_id = 101;

select * from hasInCart where customer_id = 101;

SELECT username, order_number, product_id, product_name, ordered_price, quantity from 
	((customer natural join orders) natural join hasProduct) 
	natural join product;

select ifnull((select customer_id from customer where username = "user1" and password = "404cdd7bc109c432f8cc2443b45bcfe95980f5107215c645236e577929ac3e52"), -1) id;
select ifnull((select employee_id from employee where username = "user1"), -1) id;

select * from customer;

select * from hasInCart hic where hic.customer_id = 100;

select sha2("isaack", 256);

select * from productHistory ph;

