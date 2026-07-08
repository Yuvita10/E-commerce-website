CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    image VARCHAR(255) DEFAULT ''
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    sale_price DECIMAL(10,2) DEFAULT NULL,
    category_id INT,
    image VARCHAR(255) DEFAULT '',
    stock INT DEFAULT 100,
    featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS cart_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(100) NOT NULL,
    product_id INT NOT NULL,
    size VARCHAR(20) DEFAULT 'M',
    quantity INT DEFAULT 1,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status VARCHAR(30) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    size VARCHAR(20) DEFAULT 'M',
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

INSERT IGNORE INTO categories (name, slug, image) VALUES
('Dresses', 'dresses', 'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=600&q=80'),
('Tops', 'tops', 'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=600&q=80'),
('Bottoms', 'bottoms', 'https://images.unsplash.com/photo-1611042553365-9b101441c135?w=600&q=80'),
('Outerwear', 'outerwear', 'https://images.unsplash.com/photo-1548624313-0396c75e4b1a?w=600&q=80'),
('Accessories', 'accessories', 'https://images.unsplash.com/photo-1590548784585-643d2b9f2925?w=600&q=80'),
('Activewear', 'activewear', 'https://images.unsplash.com/photo-1518310383802-640c2de311b2?w=600&q=80');

INSERT IGNORE INTO products (name, slug, description, price, sale_price, category_id, image, stock, featured) VALUES
('Floral Maxi Dress', 'floral-maxi-dress', 'Elegant floral maxi dress perfect for summer evenings and special occasions. Made from lightweight chiffon fabric.', 89.99, 69.99, 1, 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=600&q=80', 50, 1),
('Wrap Midi Dress', 'wrap-midi-dress', 'Classic wrap midi dress that flatters every body type. Available in multiple colors.', 75.00, NULL, 1, 'https://images.unsplash.com/photo-1612336307429-8a898d10e223?w=600&q=80', 40, 1),
('Boho Summer Dress', 'boho-summer-dress', 'Free-spirited bohemian dress with delicate embroidery and flowy silhouette.', 65.00, 49.99, 1, 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=600&q=80', 35, 0),
('Satin Slip Dress', 'satin-slip-dress', 'Luxurious satin slip dress that transitions effortlessly from day to night.', 110.00, NULL, 1, 'https://images.unsplash.com/photo-1596783074918-c84cb06531ca?w=600&q=80', 25, 1),
('Linen Shirt Dress', 'linen-shirt-dress', 'Casual yet chic linen shirt dress, ideal for weekend outings and brunch dates.', 58.00, NULL, 1, 'https://images.unsplash.com/photo-1566206091558-7f218b696731?w=600&q=80', 60, 0),
('Silk Blouse', 'silk-blouse', 'Smooth silk blouse with delicate pearl buttons. A timeless wardrobe essential.', 65.00, NULL, 2, 'https://images.unsplash.com/photo-1485462537746-965f33f7f6a7?w=600&q=80', 45, 1),
('Crop Lace Top', 'crop-lace-top', 'Delicate lace crop top that pairs beautifully with high-waist bottoms.', 42.00, 32.00, 2, 'https://images.unsplash.com/photo-1554568218-0f1715e72254?w=600&q=80', 55, 0),
('Ruffle Sleeve Blouse', 'ruffle-sleeve-blouse', 'Romantic ruffle-sleeve blouse with a feminine touch. Perfect for dates and events.', 55.00, NULL, 2, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600&q=80', 40, 1),
('Fitted Ribbed Top', 'fitted-ribbed-top', 'Stretchy ribbed top that hugs the body in all the right places. Very versatile.', 28.00, NULL, 2, 'https://images.unsplash.com/photo-1583744946564-b52ac1c389c8?w=600&q=80', 80, 0),
('Off-Shoulder Top', 'off-shoulder-top', 'Flirty off-shoulder top with an elastic neckline. Great for warm-weather styling.', 35.00, 25.00, 2, 'https://images.unsplash.com/photo-1520013817300-1f4c1cb245ef?w=600&q=80', 65, 1),
('Wide Leg Pants', 'wide-leg-pants', 'Flowing wide-leg pants with a high waist and relaxed fit. Effortlessly chic.', 72.00, NULL, 3, 'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=600&q=80', 40, 1),
('Pleated Midi Skirt', 'pleated-midi-skirt', 'Elegant pleated midi skirt that swings beautifully with every step you take.', 58.00, 45.00, 3, 'https://images.unsplash.com/photo-1577900232427-18219b9166a0?w=600&q=80', 50, 0),
('Flare Denim Jeans', 'flare-denim-jeans', 'Retro-inspired flare jeans with a flattering high-rise waist. A fashion staple.', 85.00, NULL, 3, 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=600&q=80', 60, 1),
('Mini Leather Skirt', 'mini-leather-skirt', 'Edgy faux-leather mini skirt that adds bold style to any outfit.', 62.00, NULL, 3, 'https://images.unsplash.com/photo-1583496661160-fb5218afa9a3?w=600&q=80', 35, 0),
('Trench Coat', 'trench-coat', 'Classic belted trench coat in beige — the ultimate layering piece for any season.', 145.00, 120.00, 4, 'https://images.unsplash.com/photo-1539533113208-f6df8cc8b543?w=600&q=80', 25, 1),
('Wool Blend Coat', 'wool-blend-coat', 'Luxurious wool-blend coat in deep camel. Structured and sophisticated.', 195.00, NULL, 4, 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=600&q=80', 20, 1),
('Leather Biker Jacket', 'leather-biker-jacket', 'Sleek faux-leather biker jacket with silver hardware. Adds edge to any look.', 130.00, 99.00, 4, 'https://images.unsplash.com/photo-1548126032-079a0fb0099d?w=600&q=80', 30, 0),
('Gold Chain Necklace', 'gold-chain-necklace', 'Delicate 18k gold-plated chain necklace. Layer it or wear alone for elegance.', 32.00, NULL, 5, 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=600&q=80', 100, 1),
('Pearl Drop Earrings', 'pearl-drop-earrings', 'Timeless freshwater pearl drop earrings set in gold tone metal.', 28.00, NULL, 5, 'https://images.unsplash.com/photo-1589128777073-263566ae5e4d?w=600&q=80', 80, 0),
('Leather Tote Bag', 'leather-tote-bag', 'Spacious structured leather tote in rich tan. Perfect for work and weekend.', 115.00, 89.00, 5, 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=600&q=80', 30, 1),
('High-Waist Leggings', 'high-waist-leggings', 'Ultra-soft high-waist leggings with 4-way stretch. Perfect for yoga and daily wear.', 45.00, NULL, 6, 'https://images.unsplash.com/photo-1506629082955-511b1aa562c8?w=600&q=80', 90, 1),
('Sports Bra', 'sports-bra', 'Medium-impact sports bra with removable cups and moisture-wicking fabric.', 35.00, NULL, 6, 'https://images.unsplash.com/photo-1518459031867-a89b944bffe4?w=600&q=80', 75, 0),
('Running Shorts', 'running-shorts', 'Lightweight running shorts with built-in liner and side pockets.', 38.00, 28.00, 6, 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=600&q=80', 65, 0);
