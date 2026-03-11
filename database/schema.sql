SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

DROP TABLE IF EXISTS `billing`;
CREATE TABLE `billing` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) DEFAULT NULL,
  `tax` decimal(10,2) DEFAULT NULL,
  `grand_total` decimal(10,2) DEFAULT NULL,
  `payment_method` enum('Cash','Online') DEFAULT NULL,
  `payment_status` enum('Pending','Paid') DEFAULT 'Pending',
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `billing_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `billing` (`id`, `order_id`, `tax`, `grand_total`, `payment_method`, `payment_status`) VALUES
('1', '1', '5.50', '60.50', 'Online', 'Pending'),
('2', '2', '3.75', '41.25', 'Cash', 'Pending'),
('3', '3', '3.75', '41.25', 'Online', 'Pending'),
('4', '4', '2.00', '22.00', 'Online', 'Pending'),
('5', '5', '7.65', '84.15', 'Cash', 'Pending'),
('6', '6', '0.00', '0.00', 'Online', 'Pending'),
('7', '7', '4.95', '54.45', 'Online', 'Pending'),
('8', '8', '3.75', '41.25', 'Online', 'Paid'),
('9', '9', '3.75', '41.25', 'Online', ''),
('10', '10', '0.00', '0.00', 'Cash', 'Pending');

DROP TABLE IF EXISTS `drug_interactions`;
CREATE TABLE `drug_interactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `drug1` varchar(100) DEFAULT NULL,
  `drug2` varchar(100) DEFAULT NULL,
  `severity` enum('Severe','Moderate','Mild') DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `drug_interactions` (`id`, `drug1`, `drug2`, `severity`) VALUES
('1', 'Paracetamol', 'Ibuprofen', 'Moderate'),
('2', 'Aspirin', 'Warfarin', 'Severe'),
('3', 'Cetirizine', 'Paracetamol', 'Mild');

DROP TABLE IF EXISTS `medicines`;
CREATE TABLE `medicines` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `batch_no` varchar(50) DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `image` longtext DEFAULT NULL,
  `purpose` text DEFAULT NULL,
  `side_effects` text DEFAULT NULL,
  `advantages` text DEFAULT NULL,
  `disadvantages` text DEFAULT NULL,
  `category` varchar(50) DEFAULT 'Tablets',
  PRIMARY KEY (`id`),
  KEY `supplier_id` (`supplier_id`),
  CONSTRAINT `medicines_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `medicines` (`id`, `name`, `batch_no`, `expiry_date`, `price`, `stock`, `supplier_id`, `image`, `purpose`, `side_effects`, `advantages`, `disadvantages`, `category`) VALUES
('1', 'Paracetamol', 'B101', '2027-05-10', '20.00', '98', '1', 'uploads/medicines/paracetamol.png', 'Used to treat mild to moderate pain and reduce fever.', 'Nausea, allergic skin reactions (rare), liver damage (if overdosed).', 'Gentle on the stomach, highly effective for fever reduction, widely available.', 'Not an anti-inflammatory, dangerous if taken over the recommended dose.', 'Tablets'),
('2', 'Ibuprofen', 'B202', '2026-12-15', '35.00', '79', '2', 'uploads/medicines/ibuprofen.png', 'Used to reduce inflammation, alleviate pain, and lower fever.', 'Stomach ache, heartburn, indigestion, rare risk of ulcers.', 'Excellent anti-inflammatory properties, effective for muscle and joint pain.', 'Can cause gastrointestinal bleeding with long-term use. Not for empty stomachs.', 'Tablets'),
('3', 'Amoxicillin 500mg Capsules', 'AMX843', '2026-08-20', '12.00', '299', '1', 'uploads/medicines/amoxicillin.png', NULL, NULL, NULL, NULL, 'Tablets'),
('4', 'Cetirizine 10 mg', 'CET127', '2026-12-31', '5.20', '200', '1', 'uploads/medicines/cetirizine.png', NULL, NULL, NULL, NULL, 'Personal Care'),
('5', 'Omeprazole 20 mg', 'OME387', '2026-12-31', '8.99', '200', '1', 'uploads/medicines/omeprazole.png', NULL, NULL, NULL, NULL, 'Tablets'),
('6', 'Azithromycin 250 mg', 'AZI954', '2026-12-31', '15.50', '200', '1', 'uploads/medicines/azithromycin.png', NULL, NULL, NULL, NULL, 'Tablets'),
('7', 'Vitamin C 1000 mg', 'VIT574', '2026-12-31', '10.00', '200', '1', 'uploads/medicines/vitaminc.png', NULL, NULL, NULL, NULL, 'Supplement'),
('8', 'Metformin 500 mg', 'MET147', '2026-12-31', '7.50', '200', '1', 'uploads/medicines/metformin.png', NULL, NULL, NULL, NULL, 'Diabetic Care'),
('9', 'Atorvastatin 10 mg', 'ATO940', '2026-12-31', '18.50', '150', '1', 'uploads/medicines/atorvastatin.png', NULL, NULL, NULL, NULL, 'Tablets'),
('10', 'Amlodipine 5 mg', 'AML198', '2026-12-31', '12.00', '145', '1', 'uploads/medicines/amlodipine.png', NULL, NULL, NULL, NULL, 'Tablets'),
('11', 'Losartan 50 mg', 'LOS968', '2026-12-31', '15.25', '150', '1', 'uploads/medicines/losartan.png', NULL, NULL, NULL, NULL, 'Tablets'),
('12', 'Pantoprazole 40 mg', 'PAN688', '2026-12-31', '11.75', '150', '1', 'uploads/medicines/pantoprazole.png', NULL, NULL, NULL, NULL, 'Tablets'),
('13', 'Omron Blood Pressure Monitor', 'B1360', '2028-11-26', '45.99', '10', '1', 'uploads/omron-blood-pressure-monitor.png', 'Measures blood pressure at home.', 'Standard precautions apply. Consult a doctor if any irritation occurs.', 'High quality, trusted brand, effective results.', 'Must be used exactly as directed. Keep out of reach of children.', 'Devices'),
('14', 'Accu-Chek Active Blood Glucose Meter', 'B1112', '2028-08-26', '25.50', '12', '1', 'uploads/accu-chek.jpg', 'Used for testing blood sugar levels.', 'Standard precautions apply. Consult a doctor if any irritation occurs.', 'High quality, trusted brand, effective results.', 'Must be used exactly as directed. Keep out of reach of children.', 'Devices'),
('15', 'Dr Trust Digital Thermometer', 'B1568', '2029-01-26', '8.99', '50', '1', 'uploads/dr-trust-digital-thermometer.jpg', 'Accurately measures body temperature.', 'Standard precautions apply. Consult a doctor if any irritation occurs.', 'High quality, trusted brand, effective results.', 'Must be used exactly as directed. Keep out of reach of children.', 'Devices'),
('16', 'Pulse Oximeter Fingertip', 'B6908', '2027-08-26', '15.20', '35', '1', 'uploads/pulse-oximeter-fingertip.jpg', 'Measures blood oxygen saturation levels.', 'Standard precautions apply. Consult a doctor if any irritation occurs.', 'High quality, trusted brand, effective results.', 'Must be used exactly as directed. Keep out of reach of children.', 'Devices'),
('17', 'Himalaya Baby Massage Oil', 'B1700', '2027-11-26', '6.50', '100', '1', 'uploads/himalaya-baby-massage-oil.jpg', 'Nourishes and softens baby skin.', 'Standard precautions apply. Consult a doctor if any irritation occurs.', 'High quality, trusted brand, effective results.', 'Must be used exactly as directed. Keep out of reach of children.', 'Baby Care'),
('18', 'Pampers Active Baby Diapers', 'B4527', '2028-04-26', '12.99', '150', '1', 'uploads/pampers-active-baby-diapers.jpg', 'Keeps baby dry and comfortable.', 'Standard precautions apply. Consult a doctor if any irritation occurs.', 'High quality, trusted brand, effective results.', 'Must be used exactly as directed. Keep out of reach of children.', 'Baby Care'),
('19', 'Johnson\'s Baby Powder', 'B9640', '2028-05-26', '4.25', '80', '1', 'uploads/johnson-s-baby-powder.jpg', 'Absorbs excess moisture to keep skin dry.', 'Standard precautions apply. Consult a doctor if any irritation occurs.', 'High quality, trusted brand, effective results.', 'Must be used exactly as directed. Keep out of reach of children.', 'Baby Care'),
('20', 'Sebamed Baby Lotion', 'B9556', '2027-02-26', '14.50', '45', '1', 'uploads/sebamed-baby-lotion.jpg', 'Deeply moisturizes delicate baby skin.', 'Standard precautions apply. Consult a doctor if any irritation occurs.', 'High quality, trusted brand, effective results.', 'Must be used exactly as directed. Keep out of reach of children.', 'Baby Care');

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) DEFAULT NULL,
  `medicine_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `medicine_id` (`medicine_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `order_items` (`id`, `order_id`, `medicine_id`, `quantity`, `price`) VALUES
('1', '1', '2', '1', '35.00'),
('2', '1', '1', '1', '20.00'),
('3', '2', '14', '1', '25.50'),
('4', '2', '10', '1', '12.00'),
('5', '3', '14', '1', '25.50'),
('6', '3', '10', '1', '12.00'),
('7', '4', '1', '1', '20.00'),
('8', '5', '14', '3', '25.50'),
('9', '7', '3', '1', '12.00'),
('10', '7', '10', '1', '12.00'),
('11', '7', '14', '1', '25.50'),
('12', '8', '14', '1', '25.50'),
('13', '8', '10', '1', '12.00'),
('14', '9', '14', '1', '25.50'),
('15', '9', '10', '1', '12.00');

DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `prescription` varchar(255) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `status` enum('Pending','Processing','Delivered','Cancelled') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `orders` (`id`, `user_id`, `address`, `prescription`, `total`, `status`, `created_at`) VALUES
('1', '2', NULL, NULL, '55.00', 'Pending', '2026-02-26 19:20:47'),
('2', '3', NULL, NULL, '37.50', 'Pending', '2026-02-27 07:34:32'),
('3', '2', NULL, NULL, '37.50', 'Pending', '2026-02-27 11:45:44'),
('4', '4', NULL, NULL, '20.00', 'Pending', '2026-02-27 11:52:03'),
('5', '2', NULL, NULL, '76.50', 'Pending', '2026-02-27 15:24:45'),
('6', '2', NULL, NULL, '0.00', 'Pending', '2026-02-27 15:24:58'),
('7', '2', NULL, NULL, '49.50', 'Pending', '2026-02-27 15:31:16'),
('8', '2', NULL, NULL, '37.50', 'Processing', '2026-02-27 15:34:10'),
('9', '2', NULL, NULL, '37.50', 'Pending', '2026-02-27 15:37:52'),
('10', '2', 'gjtgggggggggm', NULL, '0.00', 'Processing', '2026-02-27 15:47:52');

DROP TABLE IF EXISTS `suppliers`;
CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `suppliers` (`id`, `name`, `contact`, `address`) VALUES
('1', 'ABC Pharma', '9876543210', 'Mumbai'),
('2', 'MediCare Ltd', '9988776655', 'Pune');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','pharmacist','customer') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
('1', 'Admin', 'admin@pharmacy.com', '$2y$10$eE..h13RGu.rK.x4kYtq/e2sF.zX/C6O1B0K/k/2gQ4F7u/lF.l', 'admin', '2026-02-26 19:16:34');


COMMIT;
SET FOREIGN_KEY_CHECKS = 1;
