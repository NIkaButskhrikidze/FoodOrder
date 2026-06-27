

DROP DATABASE IF EXISTS food_ordering_system;

CREATE DATABASE food_ordering_system 
    CHARACTER SET utf8mb4 
    COLLATE utf8mb4_general_ci;

USE food_ordering_system;

-- -----------------------------------------------------------
-- მომხმარებლები
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'courier', 'admin') NOT NULL DEFAULT 'user',
    phone VARCHAR(50) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -----------------------------------------------------------
-- რესტორნები
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS restaurants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT DEFAULT NULL,
    address TEXT DEFAULT NULL,
    phone VARCHAR(50) DEFAULT NULL,
    image VARCHAR(500) DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -----------------------------------------------------------
-- მენიუს ელემენტები
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT DEFAULT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(500) DEFAULT NULL,
    category VARCHAR(100) DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -----------------------------------------------------------
-- კალათა
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -----------------------------------------------------------
-- შეკვეთები
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    restaurant_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending','confirmed','preparing','on_the_way','delivered','cancelled') NOT NULL DEFAULT 'pending',
    payment_method VARCHAR(50) DEFAULT NULL,
    delivery_address TEXT DEFAULT NULL,
    courier_id INT DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE,
    FOREIGN KEY (courier_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -----------------------------------------------------------
-- შეკვეთის ელემენტები
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- საწყისი მონაცემები (Seed Data)
-- ============================================================

-- ადმინისტრატორი (პაროლი: admin123)
INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@foodsystem.com', '$2y$10$Zv/2hMP84R/Pl.jFCVpJjeh6MLPYG2QN408ND1vTvjrJUYamH.RqK', 'admin');

-- კურიერი (პაროლი: courier123)
INSERT INTO users (username, email, password, role, phone) VALUES
('courier1', 'courier1@foodsystem.com', '$2y$10$eLzolUJe5hJPhgIopx.A7uE/3qTvEaOCXVCgJkrRMIqMPQ/KBXm72', 'courier', '599123456');

-- ============================================================
-- რესტორნები (image = Unsplash direct URL)
-- ============================================================
INSERT INTO restaurants (name, description, address, phone, image) VALUES
('მაჭაკა', 'ქართული სამზარეულოს ტრადიციული კერძები', 'რუსთაველი 12, თბილისი', '595111111', 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=600&q=80'),
('პიცერია ვენეცია', 'იტალიური პიცა და პასტა', 'პეკინი 45, თბილისი', '595222222', 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=600&q=80'),
('სუშის სახლი', 'იაპონური სუში და როლები', 'ვაჟა-ფშაველა 23, თბილისი', '595333333', 'https://images.unsplash.com/photo-1579871494447-9811cf80d66c?w=600&q=80'),
('ბურგერ კლუბი', 'წვნიანი ბურგერები და ფრი', 'აღმაშენებელი 78, თბილისი', '595444444', 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600&q=80'),
('ხაჭაპურის ქოხი', 'ქართული ხაჭაპურის სახეობები', 'საბურთალო 15, თბილისი', '595555555', 'https://images.unsplash.com/photo-1530469912745-a215c6b256ea?w=600&q=80'),
('თბილისური სუფრა', 'ავთენტური ქართული სადილი', 'ჭავჭავაძე 33, თბილისი', '595666666', 'https://images.unsplash.com/photo-1544025162-d76694265947?w=600&q=80'),
('ინდური ქარი', 'ინდური კერძები და კარი', 'გლდანი 7, თბილისი', '595777777', 'https://images.unsplash.com/photo-1585937421612-70a008356fbe?w=600&q=80'),
('ბარბექიუ ქინგი', 'ნახშირზე შემწვარი ხორცი', 'ვარკეთილი 5, თბილისი', '595888888', 'https://images.unsplash.com/photo-1544025162-d76694265947?w=600&q=80'),
('მექსიკური სამყარო', 'ტაკოები, ბურიტოები, ნაჩოები', 'ისანი 21, თბილისი', '595999999', 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?w=600&q=80'),
('ჩინური დრაკონი', 'ჩინური სამზარეულო და dim sum', 'ნაძალადევი 44, თბილისი', '595000001', 'https://images.unsplash.com/photo-1563245372-f21724e3856d?w=600&q=80'),
('ბელგიური ვაფლი', 'ვაფლები, დესერტები, ყავა', 'ვაკე 9, თბილისი', '595000002', 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?w=600&q=80'),
('ზღვის სიმდიდრე', 'ახალი ზღვის პროდუქტები', 'ორთაჭალა 3, თბილისი', '595000003', 'https://images.unsplash.com/photo-1534482421-64566f976cfa?w=600&q=80'),
('პიდე სარაი', 'თურქული პიდე და ქებაბი', 'სამგორი 18, თბილისი', '595000004', 'https://images.unsplash.com/photo-1561347981-969c80b891b2?w=600&q=80'),
('ბერძნული ოლიმპი', 'ბერძნული კერძები და გირო', 'დიდუბე 6, თბილისი', '595000005', 'https://bernard.ge/wp-content/uploads/2020/08/berdznuli_salati.jpg'),
('ვეგან გარდენი', 'მხოლოდ მცენარეული კერძები', 'მთაწმინდა 2, თბილისი', '595000006', 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600&q=80');

-- ============================================================
-- მენიუ
-- ============================================================

-- 1. მაჭაკა (ქართული)
INSERT INTO menu_items (restaurant_id, name, description, price, category, image) VALUES
(1, 'ხაჭაპური იმერული', 'ყველით სავსე ქართული ხაჭაპური', 12.50, 'ცხელი კერძები', 'https://images.unsplash.com/photo-1530469912745-a215c6b256ea?w=400&q=80'),
(1, 'ხინკალი (10 ც.)', 'წვნიანი ხინკალი ხორცით', 18.00, 'ცხელი კერძები', 'https://images.unsplash.com/photo-1625220194771-7ebdea0b70b9?w=400&q=80'),
(1, 'მწვადი', 'ღორის ხორცის მწვადი ხახვთან ერთად', 15.00, 'გრილი', 'https://images.unsplash.com/photo-1544025162-d76694265947?w=400&q=80'),
(1, 'ლობიანი', 'ლობიოთი სავსე ცომეული', 8.00, 'ცხელი კერძები', 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=400&q=80'),
(1, 'ჩაქაფული', 'ხბოს ხორცი მწვანილით', 16.00, 'ცხელი კერძები', 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400&q=80'),
(1, 'ბადრიჯნები', 'ნიგვზის სოუსით, ნიორი, სუნელი', 9.00, 'სალათები', 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=400&q=80'),
(1, 'სოკო ქეთეში', 'სოკო კარაქსა და ყველში', 11.00, 'ცხელი კერძები', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400&q=80'),
(1, 'კუპატი', 'ხელნაკეთი ქართული კუპატი', 13.00, 'გრილი', 'https://images.unsplash.com/photo-1529042410759-befb1204b468?w=400&q=80');

-- 2. პიცერია ვენეცია (იტალიური)
INSERT INTO menu_items (restaurant_id, name, description, price, category, image) VALUES
(2, 'პიცა მარგარიტა', 'ტომატის სოუზი, მოცარელა, რეჰანი', 14.00, 'პიცა', 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=400&q=80'),
(2, 'პიცა პეპერონი', 'პეპერონი, მოცარელა, ტომატის სოუზი', 16.50, 'პიცა', 'https://images.unsplash.com/photo-1628840042765-356cda07504e?w=400&q=80'),
(2, 'პიცა კვატრო ფორმაჯი', 'ოთხი სახეობის ყველი', 18.00, 'პიცა', 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=400&q=80'),
(2, 'პასტა კარბონარა', 'სპაგეტი, ბეკონი, კვერცხი, ყველი', 13.00, 'პასტა', 'https://images.unsplash.com/photo-1612874742237-6526221588e3?w=400&q=80'),
(2, 'პასტა ბოლოგნეზე', 'სპაგეტი, ხორცის სოუზი', 13.50, 'პასტა', 'https://images.unsplash.com/photo-1555949258-eb67b1ef0ceb?w=400&q=80'),
(2, 'პასტა არაბიატა', 'ტომატი, ნიორი, ცხარე წიწაკა', 12.00, 'პასტა', 'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?w=400&q=80'),
(2, 'ბრუსკეტა', 'პური, პომიდორი, რეჰანი, ზეთისხილი', 9.00, 'მსუბუქი კერძები', 'https://images.unsplash.com/photo-1572695157366-5e585ab2b69f?w=400&q=80'),
(2, 'ტირამისუ', 'კლასიკური იტალიური დესერტი', 7.50, 'დესერტები', 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=400&q=80');

-- 3. სუშის სახლი (იაპონური)
INSERT INTO menu_items (restaurant_id, name, description, price, category, image) VALUES
(3, 'ფილადელფია როლი', 'ორაგული, ნაღების ყველი, ავოკადო', 22.00, 'როლები', 'https://images.unsplash.com/photo-1617196034183-421b4040ed20?w=400&q=80'),
(3, 'კალიფორნია როლი', 'კრაბი, ავოკადო, კიტრი', 18.00, 'როლები', 'https://images.unsplash.com/photo-1559410545-0bdcd187e0a6?w=400&q=80'),
(3, 'სპაიდერ მენ როლი', 'ცხარე ტუნა, ავოკადო, ნიახური', 24.00, 'როლები', 'https://images.unsplash.com/photo-1562802378-063ec186a863?w=400&q=80'),
(3, 'ნიგირი ორაგული', 'ბრინჯი, უმი ორაგული', 15.00, 'ნიგირი', 'https://images.unsplash.com/photo-1611143669185-af224c5e3252?w=400&q=80'),
(3, 'ნიგირი ტუნა', 'ბრინჯი, უმი ტუნა', 16.00, 'ნიგირი', 'https://images.unsplash.com/photo-1617196034738-26b7c6d0a37c?w=400&q=80'),
(3, 'მისოს სუპი', 'ტოფუ, ზღვის მწვანილი, მისო', 8.00, 'სუპები', 'https://images.unsplash.com/photo-1547592180-85f173990554?w=400&q=80'),
(3, 'ედამამე', 'მოხარშული სოიოს წიპწები', 7.00, 'სნეკი', 'https://images.unsplash.com/photo-1629260009010-b75c0a62c5c7?w=400&q=80'),
(3, 'ტემპურა კრევეტი', 'ტემპურაში გახვეული კრევეტი', 19.00, 'ცხელი კერძები', 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?w=400&q=80');

-- 4. ბურგერ კლუბი
INSERT INTO menu_items (restaurant_id, name, description, price, category, image) VALUES
(4, 'კლასიკური ბურგერი', 'საქონლის ხორცი, სალათი, პომიდორი', 11.00, 'ბურგერები', 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400&q=80'),
(4, 'ჩიზბურგერი', 'საქონლის ხორცი, ყველი, მწნილი', 12.50, 'ბურგერები', 'https://images.unsplash.com/photo-1553979459-d2229ba7433a?w=400&q=80'),
(4, 'დაბლ ბურგერი', 'ორმაგი ხორცი, ორმაგი ყველი', 16.00, 'ბურგერები', 'https://images.unsplash.com/photo-1551782450-a2132b4ba21d?w=400&q=80'),
(4, 'ქათმის ბურგერი', 'გრილ ქათამი, ლეტუსი, მაიონეზი', 11.50, 'ბურგერები', 'https://images.unsplash.com/photo-1606755962773-d324e0a13086?w=400&q=80'),
(4, 'კარტოფილი ფრი', 'ხრაშუნა კარტოფილი სოუზით', 6.00, 'გარნირები', 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?w=400&q=80'),
(4, 'ონიონ რინგი', 'ხრაშუნა ხახვის რგოლები', 6.50, 'გარნირები', 'https://images.unsplash.com/photo-1639024471283-03518883512d?w=400&q=80'),
(4, 'ქათმის ფრთები', 'ცხარე ქათმის ფრთები BBQ სოუზით', 10.00, 'სნეკი', 'https://images.unsplash.com/photo-1527477396000-e27163b481c2?w=400&q=80'),
(4, 'მილქშეიქი შოკოლადი', 'ნაღებიანი შოკოლადის შეიქი', 7.00, 'სასმელები', 'https://images.unsplash.com/photo-1572490122747-3e9523c23e60?w=400&q=80');

-- 5. ხაჭაპურის ქოხი
INSERT INTO menu_items (restaurant_id, name, description, price, category, image) VALUES
(5, 'ხაჭაპური აჭარული', 'ცომი, ყველი, კვერცხი, კარაქი', 14.00, 'ხაჭაპური', 'https://images.unsplash.com/photo-1574484284002-952d92456975?w=400&q=80'),
(5, 'ხაჭაპური მეგრული', 'ორმაგი ყველით', 13.00, 'ხაჭაპური', 'https://images.unsplash.com/photo-1585937421612-70a008356fbe?w=400&q=80'),
(5, 'ხაჭაპური ლობიანი', 'ლობიოსა და ყველის ნარევით', 10.00, 'ხაჭაპური', 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=400&q=80'),
(5, 'პენოვანი', 'თხელი ცომის ხაჭაპური', 9.00, 'ხაჭაპური', 'https://images.unsplash.com/photo-1484723091739-30a097e8f929?w=400&q=80'),
(5, 'მაწვნის სუპი', 'ხაჭაპურის ქოხის სპეციალური სუპი', 8.00, 'სუპები', 'https://images.unsplash.com/photo-1547592180-85f173990554?w=400&q=80'),
(5, 'ქადა', 'ტკბილი ცომეული', 6.50, 'ტკბილეული', 'https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=400&q=80');

-- 6. თბილისური სუფრა
INSERT INTO menu_items (restaurant_id, name, description, price, category, image) VALUES
(6, 'სუპი ხარჩო', 'ბრინჯი, ნიგოზი, ტომატი, ქინძი', 10.00, 'სუპები', 'https://images.unsplash.com/photo-1547592180-85f173990554?w=400&q=80'),
(6, 'ოსური ხაჭაპური', 'ოსური სტილის ხაჭაპური კარტოფილით', 12.00, 'ცხელი კერძები', 'https://images.unsplash.com/photo-1574484284002-952d92456975?w=400&q=80'),
(6, 'ჩახოხბილი', 'ქათამი ტომატის სოუსში', 14.00, 'ცხელი კერძები', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400&q=80'),
(6, 'საცივი', 'ქათამი კაკლის სოუსში', 15.00, 'ცხელი კერძები', 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400&q=80'),
(6, 'ფხალი სამი სახეობა', 'ჭარხლის, ისპანახის, ლობიოს ფხალი', 11.00, 'სალათები', 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=400&q=80'),
(6, 'ჩვილი ღვინო', 'ახალი ქართული ღვინო (150 მლ)', 9.00, 'სასმელები', 'https://images.unsplash.com/photo-1510812431401-41d2bd2722f3?w=400&q=80'),
(6, 'ნადუღი', 'ახალი ქართული ყველი', 7.00, 'სალათები', 'https://images.unsplash.com/photo-1486297678162-eb2a19b0a32d?w=400&q=80'),
(6, 'მჭადი', 'სიმინდის პური ყველთან', 5.00, 'პური', 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400&q=80');

-- 7. ინდური ქარი
INSERT INTO menu_items (restaurant_id, name, description, price, category, image) VALUES
(7, 'ბატერ ქიქენი', 'ნაღების ტომატის კარი ქათმით', 16.00, 'კარი', 'https://images.unsplash.com/photo-1585937421612-70a008356fbe?w=400&q=80'),
(7, 'პალაკ პანირი', 'ისპანახის სოუსი ყველთან', 14.00, 'ვეგეტარიანული', 'https://images.unsplash.com/photo-1546833998-877b37c2e5c6?w=400&q=80'),
(7, 'ნანი', 'ახალგამომცხვარი ინდური პური', 4.00, 'პური', 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?w=400&q=80'),
(7, 'ბირიანი ქათმით', 'სუნელებიანი ბრინჯი ქათმით', 17.00, 'ბრინჯი', 'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?w=400&q=80'),
(7, 'სამოსა (4 ც.)', 'ბოსტნეულის ნამცხვარი', 8.00, 'სნეკი', 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=400&q=80'),
(7, 'ლასი მანგო', 'მანგოს იოგურტის სასმელი', 6.00, 'სასმელები', 'https://images.unsplash.com/photo-1546548970-71785318a17b?w=400&q=80'),
(7, 'ვინდალო', 'ცხარე ღორის ან ქათმის კარი', 16.50, 'კარი', 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400&q=80'),
(7, 'გულაბ ჯამუნი', 'ტკბილი ბურთულები სიროფში', 6.50, 'დესერტები', 'https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=400&q=80');

-- 8. ბარბექიუ ქინგი
INSERT INTO menu_items (restaurant_id, name, description, price, category, image) VALUES
(8, 'ნეკნები BBQ', 'ღორის ნეკნები BBQ სოუსში', 22.00, 'ხორცი', 'https://images.unsplash.com/photo-1544025162-d76694265947?w=400&q=80'),
(8, 'სმოუქდ ბრისქეტი', 'ნელ-ნელა შებოლილი საქონლის ხორცი', 24.00, 'ხორცი', 'https://images.unsplash.com/photo-1529042410759-befb1204b468?w=400&q=80'),
(8, 'BBQ ქათამი', 'ნახშირზე შემწვარი ქათამი', 18.00, 'ხორცი', 'https://images.unsplash.com/photo-1527477396000-e27163b481c2?w=400&q=80'),
(8, 'კოლსლო', 'კომბოსტოს სალათი', 5.00, 'გარნირები', 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=400&q=80'),
(8, 'სიმინდი გრილზე', 'შებოლილი სიმინდი კარაქით', 6.00, 'გარნირები', 'https://images.unsplash.com/photo-1601593346740-925612772716?w=400&q=80'),
(8, 'ლუდი 0.5', 'გრილის ლუდი გამაგრილებელი', 7.00, 'სასმელები', 'https://images.unsplash.com/photo-1566633806827-5cd07d57a0a6?w=400&q=80'),
(8, 'პოლ&ქართ', 'ნახევარი ქათამი + კარტოფილი ფრი', 15.00, 'კომბო', 'https://images.unsplash.com/photo-1598515213692-5e7f4b8b44b3?w=400&q=80');

-- 9. მექსიკური სამყარო
INSERT INTO menu_items (restaurant_id, name, description, price, category, image) VALUES
(9, 'ბიფ ტაკო (3 ც.)', 'ხორცი, სალსა, ავოკადო, ლეტუსი', 13.00, 'ტაკო', 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?w=400&q=80'),
(9, 'ქიქენ ბურიტო', 'ქათამი, ბრინჯი, ლობიო, ყველი', 14.00, 'ბურიტო', 'https://images.unsplash.com/photo-1553909489-cd47e0907980?w=400&q=80'),
(9, 'ნაჩოსი', 'სიმინდის ჩიფსი ყველითა და სალსათი', 10.00, 'სნეკი', 'https://images.unsplash.com/photo-1513456852971-30c0b8199d4d?w=400&q=80'),
(9, 'კესადია', 'ტორტილა ყველითა და ქათმით', 12.00, 'ქესადია', 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=400&q=80'),
(9, 'გუაკამოლე', 'ახალი ავოკადოს სოუსი ნაჩოზი', 8.00, 'სნეკი', 'https://images.unsplash.com/photo-1551504734-5ee1c4a1479b?w=400&q=80'),
(9, 'ჩუროსი', 'ტკბილი ცომი შოკოლადის სოუსით', 7.00, 'დესერტები', 'https://images.unsplash.com/photo-1624371414361-e670edf4568b?w=400&q=80'),
(9, 'კლასიკური მარგარიტა', 'ტექილა, ლაიმი, ნარინჯის ლიქიორი', 11.00, 'სასმელები', 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&q=80');

-- 10. ჩინური დრაკონი
INSERT INTO menu_items (restaurant_id, name, description, price, category, image) VALUES
(10, 'პეკინური იხვი', 'ტრადიციული პეკინური იხვი', 28.00, 'ცხელი კერძები', 'https://images.unsplash.com/photo-1563245372-f21724e3856d?w=400&q=80'),
(10, 'Dim Sum კრზალი (6 ც.)', 'ჩვეულებრივი dim sum', 12.00, 'Dim Sum', 'https://images.unsplash.com/photo-1496116218417-1a781b1c416c?w=400&q=80'),
(10, 'ქათამი ტკბილ-ცხარე სოუსში', 'ტკბილი და ცხარე სოუსით', 15.00, 'ცხელი კერძები', 'https://images.unsplash.com/photo-1527477396000-e27163b481c2?w=400&q=80'),
(10, 'ფრიდ რაისი', 'კვერცხი, ბოსტნეული, სოიოს სოუსი', 11.00, 'ბრინჯი', 'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?w=400&q=80'),
(10, 'ვონ-ტონ სუპი', 'ნარინჯისფერი ბულიონი ნიოროვანი', 9.00, 'სუპები', 'https://images.unsplash.com/photo-1547592180-85f173990554?w=400&q=80'),
(10, 'სპრინგ როლი (4 ც.)', 'ბოსტნეულის სპრინგ როლი', 10.00, 'Dim Sum', 'https://images.unsplash.com/photo-1617196034183-421b4040ed20?w=400&q=80'),
(10, 'პეკინური ლაფშა', 'ლაფშა ხორცით და ბოსტნეულით', 13.00, 'ლაფშა', 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=400&q=80');

-- 11. ბელგიური ვაფლი
INSERT INTO menu_items (restaurant_id, name, description, price, category, image) VALUES
(11, 'ვაფლი ნუტელათი', 'ბელგიური ვაფლი ნუტელათი', 9.00, 'ვაფლები', 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?w=400&q=80'),
(11, 'ვაფლი მარწყვით', 'ვაფლი ახალი მარწყვითა და ნაღებით', 10.00, 'ვაფლები', 'https://images.unsplash.com/photo-1562376552-0d160a2f238d?w=400&q=80'),
(11, 'ვაფლი ნაყინით', 'ვაფლი ორი ბურთი ნაყინითა და სიროფით', 11.00, 'ვაფლები', 'https://images.unsplash.com/photo-1516684732162-798a0062be99?w=400&q=80'),
(11, 'ჰოთ ჩოქოლეიტი', 'ცხელი შოკოლადი ნაღებით', 6.00, 'სასმელები', 'https://images.unsplash.com/photo-1542990253-0d0f5be5f0ed?w=400&q=80'),
(11, 'კაპუჩინო', 'ორმაგი ესპრესო ნაღებით', 5.50, 'სასმელები', 'https://images.unsplash.com/photo-1534040385115-33dcb3acba5b?w=400&q=80'),
(11, 'ბელგიური შოკოლადი (100გ)', 'სხვადასხვა გემოს ბელგიური შოკოლადი', 8.00, 'დესერტები', 'https://images.unsplash.com/photo-1481391319762-47dff72954d9?w=400&q=80');

-- 12. ზღვის სიმდიდრე
INSERT INTO menu_items (restaurant_id, name, description, price, category, image) VALUES
(12, 'გრილ ორაგული', 'სტეიქი ორაგულისა ლიმონის სოუსით', 22.00, 'გრილი', 'https://images.unsplash.com/photo-1534482421-64566f976cfa?w=400&q=80'),
(12, 'კრევეტი გარლიქ-ბატერი', 'კრევეტი ნიოროვან კარაქში', 18.00, 'ზღვის პროდუქტი', 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?w=400&q=80'),
(12, 'თევზის სუპი', 'ახალი თევზის ბულიონი', 11.00, 'სუპები', 'https://images.unsplash.com/photo-1547592180-85f173990554?w=400&q=80'),
(12, 'ოქტოპუსი გრილზე', 'გრილ ოქტოპუსი ჩიფსებთან', 26.00, 'გრილი', 'https://images.unsplash.com/photo-1559410545-0bdcd187e0a6?w=400&q=80'),
(12, 'მიდიები ღვინოში', 'მიდიები თეთრ ღვინოში პურთან', 20.00, 'ზღვის პროდუქტი', 'https://images.unsplash.com/photo-1551504734-5ee1c4a1479b?w=400&q=80'),
(12, 'ჩიფსი ტარტარ სოუზით', 'ხრაშუნა კარტოფილი ზღვის სოუზით', 7.00, 'გარნირები', 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?w=400&q=80');

-- 13. პიდე სარაი
INSERT INTO menu_items (restaurant_id, name, description, price, category, image) VALUES
(13, 'ხორცის პიდე', 'თურქული ნავი-ფორმის ხაჭაპური ხორცით', 14.00, 'პიდე', 'https://images.unsplash.com/photo-1561347981-969c80b891b2?w=400&q=80'),
(13, 'ყველის პიდე', 'ყველით სავსე პიდე', 12.00, 'პიდე', 'https://images.unsplash.com/photo-1574484284002-952d92456975?w=400&q=80'),
(13, 'ადანა ქებაბი', 'ცხარე ხელნაკეთი ქებაბი', 16.00, 'ქებაბი', 'https://images.unsplash.com/photo-1544025162-d76694265947?w=400&q=80'),
(13, 'შიშ ქებაბი', 'ხორცი ბოსტნეულთან ერთად', 17.00, 'ქებაბი', 'https://images.unsplash.com/photo-1529042410759-befb1204b468?w=400&q=80'),
(13, 'ბაქლავა (4 ც.)', 'ნიგვზიანი ბაქლავა თაფლით', 8.00, 'დესერტები', 'https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=400&q=80'),
(13, 'თურქული ჩაი', 'ტრადიციული წითელი ჩაი', 3.50, 'სასმელები', 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&q=80');

-- 14. ბერძნული ოლიმპი
INSERT INTO menu_items (restaurant_id, name, description, price, category, image) VALUES
(14, 'გირო ქათმით', 'ლავაშში ქათამი, ცაციკი, ბოსტნეული', 13.00, 'გირო', 'https://images.unsplash.com/photo-1599021456807-9c50dfe0aa8a?w=400&q=80'),
(14, 'ბერძნული სალათი', 'ფეტა, ზეთისხილი, პომიდორი, კიტრი', 11.00, 'სალათები', 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=400&q=80'),
(14, 'მუსაკა', 'ბადრიჯანი, ხორცი, ბეშამელი', 16.00, 'ცხელი კერძები', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400&q=80'),
(14, 'სუვლაკი (4 ც.)', 'ხორცის სწრაფი შამფური', 14.00, 'გრილი', 'https://images.unsplash.com/photo-1544025162-d76694265947?w=400&q=80'),
(14, 'ცაციკი', 'იოგურტი, კიტრი, ნიორი, ზეთი', 7.00, 'სნეკი', 'https://images.unsplash.com/photo-1486297678162-eb2a19b0a32d?w=400&q=80'),
(14, 'ბაკლავა ბერძნული', 'ფილო ცომი, ნიგოზი, თაფლი', 8.00, 'დესერტები', 'https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=400&q=80');

-- 15. ვეგან გარდენი
INSERT INTO menu_items (restaurant_id, name, description, price, category, image) VALUES
(15, 'ბუდა ბოული', 'მარცვლეული, ბოსტნეული, ჰუმუსი', 14.00, 'ბოული', 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=400&q=80'),
(15, 'ჰუმუსი ლავაშით', 'ახალი ჰუმუსი ლავაშითა და ზეთისხილით', 10.00, 'სნეკი', 'https://images.unsplash.com/photo-1571197119738-4797e9e9d4ae?w=400&q=80'),
(15, 'ვეგან ბურგერი', 'წიწიბურას კოტლეტი, სალათი, ავოკადო', 13.00, 'ბურგერები', 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400&q=80'),
(15, 'ახალი ჯუსი', 'სეზონური ახალი ხილისა და ბოსტნეულის ჯუსი', 8.00, 'სასმელები', 'https://images.unsplash.com/photo-1546548970-71785318a17b?w=400&q=80'),
(15, 'ტოფუ სტირ-ფრაი', 'ტოფუ ბოსტნეულში სოიოს სოუსით', 13.00, 'ცხელი კერძები', 'https://images.unsplash.com/photo-1546833998-877b37c2e5c6?w=400&q=80'),
(15, 'ვეგანური ბრაუნი', 'შოკოლადის ბრაუნი ყოველგვარი რძის გარეშე', 6.50, 'დესერტები', 'https://images.unsplash.com/photo-1481391319762-47dff72954d9?w=400&q=80'),
(15, 'ავოკადო ტოსტი', 'ავოკადო, ჩია, ლიმონი, მარილი', 9.00, 'ტოსტი', 'https://images.unsplash.com/photo-1600335895229-6e75511892c8?w=400&q=80');
