delete from employee;
insert into employee values
	(1, 'jeand', 'jeand@email.com', 'e7cf3ef4f17c3999a94f2c6f612e8a888e5b1026878e4e19398b23bd38ec221a', 'no'),
	(2, 'isaack', 'isaack@email.com', 'c206fbbc248aaa2209e3f4d6470293cff4e0bec8b6e3b10ed84cb461532d6c2b', 'yes');

delete from category;
insert into category values
	('grocery', 'Items to eat or cook with'),
	('clothing', 'Items to wear'),
	('electronics', 'Electronic devices and accessories'),
	('books', 'Books to read');

set @reset_sample_data = 1;
delete from product;
set @reset_sample_data = 0;
insert into product values
	(1001, 'milk (gallon)', 'gallon of milk', 4.00, 50, 200, 'C:\Users\jdoug\OneDrive\Desktop\School\databases\images\milk.png', 'no', 'grocery'),
	(1002, 'apples (4 lb bag)', 'bag of apples', 6.50, 20, 60, 'C:\Users\jdoug\OneDrive\Desktop\School\databases\images\apples.png', 'no', 'grocery'),
	(1003, 'mangos (10 lb bag)', 'bag of mangoes', 100.00, 10, 11, 'C:\Users\jdoug\OneDrive\Desktop\School\databases\images\mango.png', 'yes', 'grocery'),
	(1004, 'shirt', 'a blue shirt', 15.00, 30, 29, 'C:\Users\jdoug\OneDrive\Desktop\School\databases\images\shirt.png', 'no', 'clothing'),
	(1005, 'pants', 'a pair of jeans', 30.00, 20, 30, 'C:\Users\jdoug\OneDrive\Desktop\School\databases\images\pants.png', 'no', 'clothing'),
	(1006, 'shoes', 'a pair of shoes', 30.00, 40, 61, 'C:\Users\jdoug\OneDrive\Desktop\School\databases\images\shoes.png', 'no', 'clothing'),
	(1007, 'tv', 'a flatscreen tv', 1000.00, 20, 18, 'C:\Users\jdoug\OneDrive\Desktop\School\databases\images\tv.png', 'no', 'electronics'),
	(1008, 'phone case', 'a case for a phone', 10.00, 20, 30, 'C:\Users\jdoug\OneDrive\Desktop\School\databases\images\phonecase.png', 'no', 'electronics'),
	(1009, 'fantasy book', 'a fantasy novel', 20.00, 30, 50, 'C:\Users\jdoug\OneDrive\Desktop\School\databases\images\fantasybook.png', 'no', 'books'),
	(1010, 'crime book', 'a crime novel', 20.00, 30, 31, 'C:\Users\jdoug\OneDrive\Desktop\School\databases\images\crimebook.png', 'no', 'books');

delete from customer;
insert into customer values
	(100, 'user1', '404cdd7bc109c432f8cc2443b45bcfe95980f5107215c645236e577929ac3e52', 'User', 'Smith', 'usmith@email.com', '1234 Street Houghton Mi'),
	(101, 'user2', 'c4a69cd2d5af3ae46b56f33475685375e74037b89da824b1925d3897780b4082', 'John', 'Doe', 'jdoe@email.com', '5678 Road Romeo Mi'),
	(102, 'user3', '5028491a7267c4ce9b3fda5f4c9aa0d26045b27d067e365d35d6109aa6e23a99', 'Steve', 'Harvey', 'steveh@email.com', '9999 Steve Street Steve Ca');

delete from orders;
insert into orders values
	(1, '2026-08-12 09:00:00', 90.50, 'delivered', 100),
	(2, '2026-08-17 10:00:00', 68.00, 'delivered', 100),
	(3, '2026-08-30 12:00:00', 60.00, 'shipped', 101),
	(4, '2026-09-10 15:30:00', 1220.00, 'delivered', 101),
	(5, '2026-09-15 14:27:00', 4.50, 'delivered', 102),
	(6, '2026-10-21 19:21:00', 26.00, 'delivered', 100),
	(7, '2026-10-22 12:00:00', 24.50, 'shipped', 102),
	(8, '2026-10-23 01:00:00', 1000.00, 'processing', 100),
	(9, '2026-10-23 02:00:00', 30.00, 'cancelled', 101),
	(10, '2026-10-23 16:00:00', 150.00, 'processing', 102);

delete from hasProduct; # Individual items for orders
insert into hasProduct values
	(1, 1001, 1, 4.00),
	(1, 1002, 1, 6.50),
	(1, 1006, 2, 40.00),
	(2, 1001, 2, 4.00),
	(2, 1010, 3, 20.00),
	(3, 1004, 2, 15.00),
	(3, 1005, 1, 30.00),
	(4, 1007, 1, 1200.00),
	(4, 1010, 1, 20.00),
	(5, 1001, 1, 4.00),
	(6, 1009, 1, 20.00),
	(6, 1008, 1, 6.00),
	(7, 1001, 1, 4.00),
	(7, 1008, 2, 10.00),
	(8, 1007, 1, 1000),
	(9, 1006, 1, 30),
	(10, 1004, 10, 15.00);

delete from hasInCart;
insert into hasInCart values
	(100, 1010, 1),
	(100, 1009, 1),
	(100, 1008, 1),
	(101, 1006, 2),
	(101, 1005, 99),
	(101, 1004, 1);

delete from productHistory;
insert into productHistory values
	(3000, 'INSERT', 1, NULL, '2026-07-08 12:00:00', NULL, 4.00, NULL, 205, 1001, NULL),
	(3001, 'INSERT', 1, NULL, '2026-07-08 12:00:00', NULL, 6.50, NULL, 61, 1002, NULL),
	(3002, 'INSERT', 1, NULL, '2026-07-08 12:00:00', NULL, 100.00, NULL, 11, 1003, NULL),
	(3003, 'INSERT', 1, NULL, '2026-07-08 12:00:00', NULL, 15.00, NULL, 30, 1004, NULL),
	(3004, 'INSERT', 1, NULL, '2026-07-08 12:00:00', NULL, 30.00, NULL, 31, 1005, NULL),
	(3005, 'INSERT', 1, NULL, '2026-07-08 12:00:00', NULL, 40.00, NULL, 63, 1006, NULL),
	(3006, 'INSERT', 1, NULL, '2026-07-08 12:00:00', NULL, 1200.00, NULL, 20, 1007, NULL),
	(3007, 'INSERT', 1, NULL, '2026-07-08 12:00:00', NULL, 10.00, NULL, 33, 1008, NULL),
	(3008, 'INSERT', 1, NULL, '2026-07-08 12:00:00', NULL, 20.00, NULL, 51, 1009, NULL),
	(3009, 'INSERT', 1, NULL, '2026-07-08 12:00:00', NULL, 20.00, NULL, 35, 1010, NULL),
	(3010, 'UPDATE', NULL, 100, '2026-08-12 9:00:00', 4.00, NULL, 205, 204, 1001, 1),
	(3011, 'UPDATE', NULL, 100, '2026-08-12 9:00:00', 6.50, NULL, 61, 60, 1002, 1),
	(3012, 'UPDATE', NULL, 100, '2026-08-12 9:00:00', 40.00, NULL, 63, 61, 1006, 1),
	(3013, 'UPDATE', NULL, 100, '2026-08-17 10:00:00', 4.0, NULL, 204, 202, 1001, 2),
	(3014, 'UPDATE', NULL, 100, '2026-08-17 10:00:00', 4.00, NULL, 35, 32, 1010, 2),
	(3015, 'UPDATE', NULL, 101, '2026-08-30 12:00:00', 15.00, NULL, 30, 28, 1004, 3),
	(3016, 'UPDATE', NULL, 101, '2026-08-30 12:00:00', 30.00, NULL, 31, 30, 1005, 3),
	(3017, 'UPDATE', 1, NULL, '2026-08-30 13:00:00', 15.00, NULL, 28, 39, 1004, NULL),
	(3018, 'UPDATE', NULL, 101, '2026-09-10 15:30:00', 1200.00, NULL, 20, 19, 1007, 4),
	(3019, 'UPDATE', NULL, 101, '2026-09-10 15:30:00', 20.00, NULL, 32, 31, 1010, 4),
	(3020, 'UPDATE', NULL, 102, '2026-09-15 14:27:00', 4.00, NULL, 202, 201, 1001, 5),
	(3021, 'UPDATE', 1, NULL, '2026-10-21 15:57:00', 10.00, 6.00, 33, NULL, 1008, NULL),
	(3022, 'UPDATE', NULL, 100, '2026-10-21 19:21:00', 20.00, NULL, 51, 50, 1009, 6),
	(3023, 'UPDATE', NULL, 100, '2026-10-21 19:21:00', 6.00, NULL, 33, 32, 1008, 6),
	(3024, 'UPDATE', 1, NULL, '2026-10-22 10:00:00', 6.00, 10.00 , 32, NULL, 1008, NULL),
	(3025, 'UPDATE', NULL, 102, '2026-10-22 12:00:00', 4.00, NULL, 201, 200, 1001, 7),
	(3026, 'UPDATE', NULL, 102, '2026-10-22 12:00:00', 10.00, NULL, 32, 30, 1008, 7),
	(3027, 'UPDATE', 2, NULL, '2026-10-22 23:10:00', 40.00, 30.00, 61, NULL, 1006, NULL),
	(3028, 'UPDATE', 2, NULL, '2026-10-22 23:11:00', 1200.00, 1000.00, 19, NULL, 1007, NULL),
	(3029, 'UPDATE', NULL, 100, '2026-10-23 1:00:00', 1000.00, NULL, 19, 18, 1007, 8),
	(3030, 'UPDATE', NULL, 101, '2026-10-23 2:00:00', 30.00, NULL, 61, 60, 1006, 9),
	(3031, 'UPDATE', NULL, 101, '2026-10-23 3:00:00', 30.00, NULL, 60, 61, 1006, 9),
	(3032, 'UPDATE', NULL, 102, '2026-10-23 16:00:00', 15.00, NULL, 39, 29, 1004, 10);
# We use nulls here to follow the part 1A plan. However, we have decided to fill old/new 
# values for quantity and price for convenience. If unchanged, old = new. genReport.sql checks
# for changes will simply look for old != new, which is always true when a value is null in the
# case of this exist data.
