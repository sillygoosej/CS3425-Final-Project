set @reset_sample_data := 1;

delimiter //
drop procedure if exists create_employee //
create procedure create_employee (
in in_employee_id int, 
in in_username varchar(20), 
in in_email varchar(30))
begin
insert into employee(employee_id, username, email, password, changePassword) 
values (in_employee_id, in_username, in_email, SHA2(in_username, 256), 'no');
end //
delimiter ;

delimiter //
drop procedure if exists insert_category //
create procedure insert_category (
in in_category_name varchar(15), 
in in_category_description varchar(50))
begin
insert into category(category_name, category_description) 
values (in_category_name, in_category_description);
end //
delimiter ;

delimiter //
drop procedure if exists insert_product //
create procedure insert_product (
in in_product_id int,
in in_product_name varchar(40), 
in in_description varchar(100), 
in in_price numeric(9, 2),
in in_threshold int, 
in in_act_stock int,
in in_image varchar(100),
in in_discontinued ENUM('yes', 'no'),
in in_category_name varchar(15))
begin
declare newID int;
set newID = (select count(history_id) from productHistory) + 3000;
insert into product(product_id, product_name, description, price, threshold, act_stock, image, discontinued, category_name) 
values (in_product_id, in_product_name, in_description, in_price, in_threshold, in_act_stock, in_image, in_discontinued, in_category_name);
insert into productHistory(history_id, action, time, product_id, new_price, new_stock)
values (newID, 'INSERT', (select now()), in_product_id, in_price, in_act_stock);
# History IDs start from 3000 and increment up based on part 1A dataset
end //
delimiter ;

delimiter //
drop procedure if exists log_product_update //
create procedure log_product_update (
    in in_product_id INT,
    in in_action ENUM('INSERT', 'UPDATE', 'DELETE'),
    in in_old_price numeric(9,2),
    in in_new_price numeric(9,2),
    in in_old_stock INT,
    in in_new_stock INT,
    in in_employee_id INT,
    in in_customer_id INT,
    in in_order_id INT
)
begin 
	declare newID int;
	set newID = (select count(history_id) from productHistory) + 3000;
	insert into productHistory(history_id, action, employee_id, customer_id, time, old_price, new_price, old_stock, new_stock, product_id, order_id)
		values(newID, in_action, in_employee_id, in_customer_id, now(), in_old_price, in_new_price, in_old_stock, in_new_stock, in_product_id, in_order_id);
	update product p set p.price = in_new_price where p.product_id = in_product_id;
	update product p set p.act_stock = in_new_stock where p.product_id = in_product_id;
end //
delimiter ;

delimiter //
drop trigger if exists prevent_product_id_change //
create trigger prevent_product_id_change
before update on product
for each row
begin
	if old.product_id != new.product_id then
		signal sqlstate '45000'
		set message_text = ' The prod id is not allowed to be changed';
	end if;
end //
delimiter ;

delimiter //
drop trigger if exists prevent_product_delete //
create trigger prevent_product_delete
before delete on product
for each row
begin
	if @reset_sample_data != 1 then
		signal sqlstate '45000'
		set message_text = ' Cannot delete entry; it is discontinued instead. Set @reset_sample_data = 1 to override.';
	end if;
end //
delimiter ;

# Logging every change will be done through calling the procedure instead of creating a new trigger.

delimiter //
drop procedure if exists checkout //
create procedure checkout (
	in p_customer_id int,
	out p_order_id int,
	out p_out_of_stock_product int
)
label: begin
	declare done int default false;
	declare temp int;
	declare price numeric(9,2);
	declare pid, quant, stock int;
	declare total int default 0;
	declare cur cursor for select product_id, quantity from hasInCart where customer_id = p_customer_id;
	declare continue handler for not found set done = true;
	open cur;
	start transaction;
	set temp := (select count(order_number) from orders) + 1; 
	# Order IDs start from 1 and increment up based on part 1A dataset. Do not commit to p_order_id yet
	insert into orders values
		(temp, now(), 0, 'processing', p_customer_id);
	
	read_loop: loop
		fetch cur into pid, quant;
		if done then
			leave read_loop;
		end if;
		set price = (select p.price from product p where p.product_id = pid);
		set stock = (select act_stock from product where product_id = pid);
		if stock >= quant then
			set total = total + (price * quant);
			insert into hasProduct values
				(temp, pid, quant, price);
			call log_product_update(pid, 'UPDATE', price, price, stock, stock - quant, null, p_customer_id, temp);
		else
			rollback;
			update orders o set o.status = 'cancelled' where o.order_number = temp;
			set p_out_of_stock_product = pid;
			close cur;
			leave label;
		end if;
	end loop;
	update orders o set o.total = total where o.order_number = temp;
	update orders o set o.status = 'shipped' where o.order_number = temp;
	delete from hasInCart where customer_id = p_customer_id;
	commit;
	set p_order_id = temp;
	close cur;
end //
delimiter ;



select * from employee;
call create_employee(3, 'newhire', 'newhire@email.com');
select * from employee;

select * from category;
call insert_category('newcat', 'Not a cat, but a category');
select * from category;

delete from productHistory where product_id = 1011;
delete from product where product_id = 1011;

select * from product;
call insert_product(1011, 'newprod', 'It does something', 32.45, 10, 100, null, 'no', 'newcat');
select * from product;

select * from productHistory ph;
call log_product_update(1011, 'UPDATE', 32.45, 23.21, 100, 100, 2, null, null);
call log_product_update(1011, 'UPDATE', 23.21, 23.21, 100, 200, null, 100, 10);
select * from productHistory ph;



select * from hasInCart hic where hic.customer_id = 100;

