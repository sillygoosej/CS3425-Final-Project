drop table if exists hasInCart;
drop table if exists associatedOrder;
drop table if exists customerChanged;
drop table if exists employeeChanged;
drop table if exists hasProduct;
drop table if exists productHistory;
drop table if exists orders;
drop table if exists customer;
drop table if exists product;
drop table if exists category;
drop table if exists employee;

create table employee (
employee_id int primary key,
username varchar(20) not null unique,
email varchar(30) not null unique,
password blob(256) not null,
changePassword varchar(3)
);

create table category (
category_name varchar(15) primary key,
category_description varchar(50)
);

create table product(
product_id int primary key,
product_name varchar(40) not null, 
description varchar(100), 
price numeric(9, 2) not null,
threshold int not null, 
act_stock int not null,
image varchar(100),
discontinued ENUM('yes', 'no'), 
category_name varchar(15),
foreign key (category_name) references category(category_name) on delete set null on update cascade
);

create table customer(
customer_id int primary key,
username varchar(20) not null unique,
password blob(256) not null,
first_name varchar(20) not null,
last_name varchar(20) not null, 
email varchar(30) not null unique,
shipping_address varchar(100) not null
);

create table orders(
order_number int primary key,
time timestamp not null,
total numeric(10, 2) not null,
status enum('processing', 'shipped', 'delivered', 'cancelled') not null,
customer_id int,
foreign key(customer_id) references customer(customer_id)
on update cascade
);

create table productHistory(
history_id int primary key,
action ENUM('INSERT', 'UPDATE', 'DELETE') not null,
employee_id int,
customer_id int,
time timestamp not null,
old_price numeric(9, 2),
new_price numeric(9, 2), 
old_stock int,
new_stock int, 
product_id int not null,
order_id int,
foreign key(employee_id) references employee(employee_id) on update cascade on delete cascade,
foreign key(customer_id) references customer(customer_id) on update cascade on delete cascade,
foreign key(product_id) references product(product_id) on update cascade on delete cascade,
foreign key(order_id) references orders(order_number) on update cascade on delete cascade
);

create table hasProduct(
order_number int,
product_id int, 
quantity int not null, 
ordered_price numeric(9, 2) not null,
foreign key(order_number) references orders(order_number) on update cascade on delete cascade,
foreign key(product_id) references product(product_id) on update cascade on delete cascade,
primary key(order_number, product_id)
);

create table employeeChanged(
employee_id int,
history_id int,
foreign key (employee_id) references employee(employee_id) on update cascade on delete cascade,
foreign key (history_id) references productHistory(history_id) on update cascade on delete cascade,
primary key(employee_id, history_id)
);


create table customerChanged(
customer_id int,
history_id int,
foreign key (customer_id) references customer(customer_id) on update cascade on delete cascade,
foreign key (history_id) references productHistory(history_id) on update cascade on delete cascade,
primary key(customer_id, history_id)
);

create table associatedOrder(
history_id int,
order_number int,
foreign key (history_id) references productHistory(history_id) on update cascade on delete cascade,
foreign key (order_number) references orders(order_number) on update cascade on delete cascade,
primary key(history_id, order_number)
);

create table hasInCart(
customer_id int,
product_id int, 
quantity int not null,
foreign key (customer_id) references customer(customer_id) on update cascade on delete cascade,
foreign key (product_id) references product(product_id) on update cascade on delete cascade,
primary key(customer_id, product_id)
);

