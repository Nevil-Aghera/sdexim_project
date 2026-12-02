-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 05, 2024 at 02:15 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_sdexim`
--

-- --------------------------------------------------------

--
-- Table structure for table `catalog`
--

CREATE TABLE `catalog` (
  `Catalog_Id` int(4) NOT NULL,
  `Catalog_Name` varchar(255) NOT NULL,
  `Catalog_Code` varchar(255) NOT NULL,
  `Catalog_Imges` text NOT NULL,
  `Catalog_PDF` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `catalog`
--

INSERT INTO `catalog` (`Catalog_Id`, `Catalog_Name`, `Catalog_Code`, `Catalog_Imges`, `Catalog_PDF`) VALUES
(3, 'Cumin', ' 09093129', '682957363-product-1-6.jpg', '531293565-'),
(4, 'Onion', '07031019', '708256351-product-1-5.jpg', '823147781-'),
(5, 'Millet', ' 10082100 Download', '325476470-product-1-4.jpg', '876579677-'),
(6, 'Groundnut', ' 20081100', '328274910-product-1-3.jpg', '64512782-'),
(7, 'Rice', '10063020', '519925911-product-1-2.jpg', '144087015-'),
(8, 'Garlic', '070320', '980866204-product-1-1.jpg', '274596337-');

-- --------------------------------------------------------

--
-- Table structure for table `company`
--

CREATE TABLE `company` (
  `Company_Id` int(4) NOT NULL,
  `Company_Name` varchar(255) NOT NULL,
  `Company_Person_Name` varchar(255) NOT NULL,
  `Company_Contact_Number` bigint(12) NOT NULL,
  `Company_Email` varchar(255) NOT NULL,
  `Company_Website` varchar(255) NOT NULL,
  `Company_Address` varchar(255) NOT NULL,
  `Company_GST_Number` varchar(255) NOT NULL,
  `Company_IFC_Code` varchar(255) NOT NULL,
  `Company_City` varchar(255) NOT NULL,
  `Company_State` varchar(255) NOT NULL,
  `Company_Country` varchar(255) NOT NULL,
  `Company_Pincode` varchar(255) NOT NULL,
  `Company_Beneficiary_Name` varchar(255) NOT NULL,
  `Company_Beneficiary_Address` varchar(255) NOT NULL,
  `Company_Beneficiary_Bank` varchar(255) NOT NULL,
  `Company_Beneficiary_Bank_Address` varchar(255) NOT NULL,
  `Company_Beneficiary_AC_No` varchar(255) NOT NULL,
  `Company_Swift_Code` varchar(255) NOT NULL,
  `Company_IFSC_Code` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `company`
--

INSERT INTO `company` (`Company_Id`, `Company_Name`, `Company_Person_Name`, `Company_Contact_Number`, `Company_Email`, `Company_Website`, `Company_Address`, `Company_GST_Number`, `Company_IFC_Code`, `Company_City`, `Company_State`, `Company_Country`, `Company_Pincode`, `Company_Beneficiary_Name`, `Company_Beneficiary_Address`, `Company_Beneficiary_Bank`, `Company_Beneficiary_Bank_Address`, `Company_Beneficiary_AC_No`, `Company_Swift_Code`, `Company_IFSC_Code`) VALUES
(3, 'SD Exim Export', 'Nevil Aghera', 9265174161, ' Sdimportexport111@gmail.com', 'sdexim.com', '12, Export House, Gondal Road', '123456789', 'bnm1236', 'Rajkot', 'Gujarat', 'India', '360002', 'Nevil Aghera', 'Rajkot', 'hdfc', 'Rajkot', '123456956123', '12365', 'fgcn12365');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `Contact_Id` int(4) NOT NULL,
  `Contact_Name` varchar(255) NOT NULL,
  `Contact_Email` varchar(255) NOT NULL,
  `Products` int(4) NOT NULL,
  `Contact_Message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `Customer_Id` int(4) NOT NULL,
  `Customer_Name` varchar(255) NOT NULL,
  `Customer_Mobile_Number` bigint(12) NOT NULL,
  `Customer_Email` varchar(255) NOT NULL,
  `Customer_Company_Name` varchar(255) NOT NULL,
  `Customer_GST_Number` varchar(255) NOT NULL,
  `Customer_City` varchar(255) NOT NULL,
  `Customer_Address` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`Customer_Id`, `Customer_Name`, `Customer_Mobile_Number`, `Customer_Email`, `Customer_Company_Name`, `Customer_GST_Number`, `Customer_City`, `Customer_Address`) VALUES
(9, 'Keyur', 5623456984, 'keyur@gmail.com', 'Palak Namkin', '5623146', 'Rajkot', 'nana mouva main road , rajkot'),
(10, 'Ayush', 5689456231, 'ayush@gmail.com', 'amur fastfood', '5623489', 'Rajkot', 'sadhuvasvani main road, rajkot');

-- --------------------------------------------------------

--
-- Table structure for table `invoice_name`
--

CREATE TABLE `invoice_name` (
  `Invoice_Name_Id` int(4) NOT NULL,
  `Invoice_Name_Name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order`
--

CREATE TABLE `order` (
  `Order_Id` int(4) NOT NULL,
  `customer_id` int(4) NOT NULL,
  `company_id` int(4) NOT NULL,
  `invoice_no` varchar(255) NOT NULL,
  `date` varchar(255) NOT NULL,
  `termscondition` text DEFAULT '',
  `tagline` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order`
--

INSERT INTO `order` (`Order_Id`, `customer_id`, `company_id`, `invoice_no`, `date`, `termscondition`, `tagline`) VALUES
(7, 10, 3, 'sd1', '19-09-2024', '1. Goods once sold will not be taken back.<br>\r\n2. Interest @18% p.a. will be charged if payment is not made within due date.<br>\r\n3. Our risk and responsibility ceases as soon as the goods leave our premises.<br>\r\n4. \"Subject to \"Rajkot Jurisdiction only. E.&.OE\"<br>\r\n                                                        ', 'If You Query Fill Free Contact Us');

-- --------------------------------------------------------

--
-- Table structure for table `order_meta`
--

CREATE TABLE `order_meta` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `Order_id` varchar(255) NOT NULL,
  `product_id` varchar(255) NOT NULL,
  `details` text NOT NULL,
  `quantity` varchar(255) NOT NULL,
  `unit_price` varchar(255) NOT NULL,
  `total` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_meta`
--

INSERT INTO `order_meta` (`id`, `Order_id`, `product_id`, `details`, `quantity`, `unit_price`, `total`) VALUES
(1, '1', '5', 'Box', '2', '800', '1600.00'),
(2, '1', '4', 'Pecat', '3', '800', '2400.00'),
(3, '3', '5', 'Box', '6', '8400', '50400.00'),
(4, '3', '4', 'Box', '4', '950', '3800.00'),
(5, '3', '6', 'Box', '2', '800', '1600.00'),
(6, '3', '7', 'Box', '4', '800', '3200.00'),
(7, '3', '8', 'Box', '10', '950', '9500.00'),
(8, '3', '9', 'Box', '4', '5000', '20000.00'),
(9, '4', '4', '', '1', '9000.55', '9000.55'),
(10, '4', '5', '', '2', '8000', '16000.00'),
(11, '4', '6', '', '4', '8400', '33600.00'),
(12, '4', '8', '', '7', '9500', '66500.00'),
(13, '4', '9', '', '3', '800', '2400.00'),
(14, '5', '16', '10063020', '6', '500', '3000.00'),
(15, '5', '17', '070320', '3', '640', '1920.00'),
(16, '6', '13', '07031019', '7', '100', '700.00'),
(17, '6', '12', '09093129', '4', '250', '1000.00'),
(18, '7', '17', '070320', '3', '520', '1560.00'),
(19, '7', '15', '20081100', '5', '230', '1150.00');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `Products_Id` int(4) NOT NULL,
  `Products_Name` varchar(255) NOT NULL,
  `Products_Code` varchar(255) NOT NULL,
  `Products_Short_Detail` text NOT NULL,
  `Products_Detail` text NOT NULL,
  `Products_Image1` text NOT NULL,
  `Products_Image2` text NOT NULL,
  `Products_Image3` text NOT NULL,
  `Products_Image4` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`Products_Id`, `Products_Name`, `Products_Code`, `Products_Short_Detail`, `Products_Detail`, `Products_Image1`, `Products_Image2`, `Products_Image3`, `Products_Image4`) VALUES
(12, 'Cumin', '09093129', 'At SD Exim Export, we specialize in providing superior-quality cumin sourced from trusted suppliers. Our cumin is known for its aromatic flavor and rich taste, perfect for enhancing a wide range of dishes. Trust SD Exim Export to deliver premium cumin that adds depth and complexity to your culinary creations.', '<p><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\">Cumin, an aromatic spice with a warm and earthy flavor, is a staple in kitchens around the world, prized for its versatility and depth of taste. At SD Exim Export, we specialize in providing premium-quality cumin that meets the highest standards of purity and flavor. Our cumin is sourced from reputable growers who employ traditional cultivation methods to ensure optimal taste and aroma.</span></p><p><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\">Available in both whole and ground forms, cumin adds depth and complexity to a wide range of dishes, from savory curries and stews to spice blends and marinades. Whole cumin seeds are often toasted or dry-roasted to enhance their flavor before being ground into a fine powder, while ground cumin offers convenience and versatility in cooking. Whichever form you choose, you can trust that our cumin products are carefully processed and packaged to preserve their freshness and aroma.</span></p><p><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\">In addition to its culinary uses, cumin boasts a range of health benefits. Rich in antioxidants, vitamins, and minerals, cumin is believed to aid digestion, boost immune function, and support overall wellness. Whether used as a flavor enhancer in cooking or consumed for its potential health benefits, cumin is a valuable addition to any pantry. Trust SD Exim Export to deliver premium-quality cumin that elevates your culinary creations and promotes a healthy lifestyle.</span><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\"><br></span><br></p><p><br></p>', '983161771-project-3-6.jpg', '370421921-gallery-slide-1-6.jpg', '199866275-export-1-6.jpg', '604085673-slider-3-6.jpg'),
(13, 'Onion', '07031019', 'At SD Exim Export, we offer premium-quality onions sourced from trusted farms. Our onions, available in red and white varieties, are selected for their exceptional taste, texture, and shelf life. Perfect for enhancing the flavor of your dishes, trust SD Exim Export to provide fresh and high-quality onions for all your culinary needs.', '<p><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\">Onions, a fundamental ingredient in countless dishes across various cuisines, are celebrated for their distinctive flavor and versatility in cooking. At SD Exim Export, we take pride in offering premium-quality onions sourced from trusted growers who prioritize excellence in cultivation practices. Our onions come in both red and white varieties, each selected for its superior taste, texture, and shelf life.</span></p><p><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\">Renowned for their culinary versatility, onions serve as a flavor base for numerous savory dishes, adding depth and complexity to soups, stews, sauces, and stir-fries. Additionally, they can be enjoyed raw in salads, sandwiches, and salsas, providing a crisp and flavorful accent to a wide range of culinary creations. Whether you prefer the mild sweetness of white onions or the bold flavor of red onions, our products are carefully selected and processed to ensure optimal freshness and quality.</span></p><p><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\">In addition to their culinary appeal, onions offer a host of health benefits. Rich in vitamins, minerals, and antioxidants, they contribute to overall well-being by supporting immune function, aiding digestion, and promoting heart health. At SD Exim Export, we are committed to providing onions of the highest quality that not only enhance the flavor of your dishes but also contribute to a nutritious and balanced diet. Trust us to deliver onions that meet your culinary needs and exceed your expectations for freshness and flavor.</span><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\"><br></span><br></p><p><br></p>', '160065802-project-3-5.jpg', '766278475-gallery-slide-1-5.jpg', '649806208-export-1-5.jpg', '625721027-slider-3-5.jpg'),
(14, 'Millet', '10082100', 'At SD Exim Export, we provide top-grade millet sourced from reliable growers. Our millet varieties, including Pearl Millet and Finger Millet, are chosen for their nutritional richness and superior quality. Perfect for a variety of dishes, trust SD Exim Export to deliver premium millet that meets your culinary needs.', '<p><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\">Millet, a group of small-seeded grasses, has been cultivated for thousands of years and serves as a staple food for many cultures around the world. At SD Exim Export, we offer premium-quality millet that reflects our commitment to excellence in agricultural products. Our millet varieties include Pearl Millet and Finger Millet, each selected for its nutritional richness, culinary versatility, and superior quality.</span></p><p><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\">Pearl Millet, known for its resilience in arid climates, is a nutrient-rich grain packed with protein, fiber, vitamins, and minerals. It serves as a valuable source of sustenance for communities in regions with challenging agricultural conditions. Finger Millet, also known as Ragi, is renowned for its exceptional nutritional profile, containing high levels of calcium, iron, and antioxidants. Both varieties of millet offer numerous health benefits, including supporting digestive health, managing blood sugar levels, and promoting overall well-being.</span></p><p><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\">Our millet is carefully sourced from trusted growers who employ sustainable farming practices, ensuring the integrity of the crop and the well-being of local communities. We meticulously process and package our millet to preserve its freshness, flavor, and nutritional value, allowing you to enjoy the wholesome goodness of this ancient grain in your favorite dishes. Whether used as a base for porridge, added to soups and stews, or incorporated into baked goods, SD Exim Export\'s millet products offer versatility, nutrition, and taste that elevate any meal.</span><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\"><br></span><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\"><br></span><br></p>', '431172577-project-3-4.jpg', '243503019-gallery-slide-1-4.jpg', '628120205-export-1-4.jpg', '312723695-slider-3-4.jpg'),
(15, 'Groundnut', '20081100', 'At SD Exim Export, we offer premium-quality groundnuts sourced from trusted growers. Our groundnuts are carefully selected and processed to ensure optimal taste, freshness, and nutritional value. Perfect for snacking or adding to your favorite recipes, trust SD Exim Export to provide delicious and high-quality groundnuts for your culinary needs.', '<p><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\">Groundnut, also known as peanut, is a versatile and nutritious legume that holds a significant place in both culinary traditions and agricultural economies worldwide. At SD Exim Export, we are dedicated to providing premium-quality groundnuts that meet the highest standards of taste, purity, and safety. Our groundnuts are sourced from trusted growers who employ sustainable farming practices, ensuring not only exceptional quality but also environmental sustainability and social responsibility.</span></p><p><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\">We offer both shelled and unshelled groundnuts to cater to diverse preferences and culinary requirements. Shelled groundnuts provide convenience and ease of use, while unshelled varieties offer the pleasure of cracking open the shell to reveal the delicious nut inside. Whichever option you choose, you can trust that our groundnuts are carefully processed and packaged to preserve their freshness, flavor, and nutritional value.</span></p><p><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\">Rich in protein, healthy fats, vitamins, and minerals, groundnuts are a valuable addition to any diet. They offer numerous health benefits, including supporting heart health, aiding in weight management, and providing essential nutrients for overall well-being. Whether enjoyed as a snack, added to savory dishes, or used as a base for nutritious spreads like peanut butter, groundnuts offer versatility and flavor that enhance a wide range of culinary creations. Trust SD Exim Export to deliver premium-quality groundnuts that elevate your meals and nourish your body.</span><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\"><br></span><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\"><br></span><br></p>', '620066838-project-3-3.jpg', '627772172-gallery-slide-1-3.jpg', '631508465-export-1-3.jpg', '739176805-slider-3-3.jpg'),
(16, 'Rice', '10063020', 'At SD Exim Export, we offer premium-quality rice sourced from trusted growers. Our diverse range includes Basmati and Non-Basmati varieties, meticulously selected and processed for exceptional taste and texture. Packaged with care, our rice is perfect for traditional dishes or innovative recipes.', '<p><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\">Rice stands as a staple food for a significant portion of the world\'s population, valued for its versatility, nutrition, and cultural significance. At SD Exim Export, we take pride in offering premium-quality rice that caters to diverse culinary preferences and dietary needs. Our extensive range includes both Basmati and Non-Basmati varieties, each carefully selected and processed to ensure exceptional taste and texture.</span></p><p><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\">We meticulously source our rice from reputable growers who adhere to sustainable farming practices, prioritizing environmental stewardship and the well-being of local communities. Whether you\'re seeking the aromatic richness of Basmati rice or the dependable quality of Non-Basmati varieties, our commitment to excellence ensures that every grain meets stringent quality standards. From the lush fields to your table, we strive to deliver rice of the highest quality that embodies the essence of purity and flavor.</span></p><p><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\">Packaged with care to preserve freshness and integrity, our rice is available in various packaging options to suit your specific needs, from bulk quantities for commercial use to convenient consumer-sized packs for household consumption. Whether you\'re cooking a traditional family meal or crafting innovative culinary creations, SD Exim Export\'s rice serves as the perfect foundation for a memorable dining experience. Join us in celebrating the timeless appeal and nutritional richness of rice, and let our premium-quality offerings elevate your culinary endeavors to new heights.</span><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\"><br></span><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\"><br></span><br></p>', '46724664-project-3-2.jpg', '907438344-gallery-slide-1-2.jpg', '91802765-export-1-2.jpg', '210854806-slider-3-2.jpg'),
(17, 'Garlic', '070320', 'We specialize in exporting high-quality garlic that meets stringent standards of freshness and taste. Our garlic is carefully selected and processed to ensure it retains its natural flavor and nutritional benefits, making it a preferred choice for culinary uses worldwide.', '<p><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\">Garlic is an indispensable ingredient in kitchens worldwide, cherished for its distinctive flavor and myriad health benefits. At SD Exim Export, we are committed to providing premium quality garlic that meets international standards. Our offerings include both fresh and dehydrated garlic, ensuring versatility for various culinary and industrial applications. Fresh garlic is harvested at its peak to ensure robust flavor and long shelf life, while dehydrated garlic is processed to retain its natural taste and nutrients, making it ideal for long-term storage.</span></p><p><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\">Our garlic is packaged meticulously in mesh bags and carton boxes to provide optimal protection and ventilation during transportation. This careful packaging preserves the quality and extends the usability of our garlic, making it a reliable choice for our customers. We prioritize quality assurance by cultivating our garlic using sustainable farming practices, ensuring it is free from harmful pesticides and adheres to the highest standards of purity and safety.</span></p><p><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\">Beyond its culinary applications, garlic is celebrated for its health benefits. It is known to boost the immune system, support heart health, and possess anti-inflammatory properties. These health benefits make garlic a valuable addition to any diet, contributing to overall wellness. By choosing SD Exim Export\'s garlic, you are selecting a product that is both high in quality and beneficial to health, making it an excellent choice for consumers and businesses alike.</span><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\"><br></span><span style=\"color: rgb(122, 115, 106); font-family: &quot;DM Sans&quot;, sans-serif;\"><br></span><br></p>', '917496499-project-3-1.jpg', '482601349-gallery-slide-1-1.jpg', '259812679-export-1-1.jpg', '710783821-slider-3-1.jpg'),
(18, 'aaa', '123', 'sdfhkadshfs', '', '97238458-gallery-slide-1-1.jpg', '996457487-gallery-slide-1-2.jpg', '240565968-gallery-slide-1-3.jpg', '202707318-gallery-slide-1-5.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `slider`
--

CREATE TABLE `slider` (
  `Slider_Id` int(4) NOT NULL,
  `Slider_Tagline` varchar(255) NOT NULL,
  `Slider_Imges` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slider`
--

INSERT INTO `slider` (`Slider_Id`, `Slider_Tagline`, `Slider_Imges`) VALUES
(3, 'High Quality Cumin Export In Your Town', '529544942-slider-3-6.jpg'),
(4, 'High Quality Rice Export In Your Town', '788013087-slider-3-2.jpg'),
(5, 'High Quality Groundnut Export In Your Town', '266269308-slider-3-3.jpg'),
(6, 'High Quality Onion Export In Your Town', '840148675-slider-3-5.jpg'),
(7, 'High Quality Garlic Export In Your Town', '246021616-slider-3-1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `User_Id` int(4) NOT NULL,
  `User_Name` varchar(255) NOT NULL,
  `User_Email` varchar(255) NOT NULL,
  `User_Mobile_Number` bigint(12) NOT NULL,
  `User_Password` varchar(255) NOT NULL,
  `User_Role` int(4) NOT NULL DEFAULT 2,
  `User_Stasts` int(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`User_Id`, `User_Name`, `User_Email`, `User_Mobile_Number`, `User_Password`, `User_Role`, `User_Stasts`) VALUES
(1, 'vivek', 'vivek@gmail.com', 9265174161, '202cb962ac59075b964b07152d234b70', 1, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `catalog`
--
ALTER TABLE `catalog`
  ADD PRIMARY KEY (`Catalog_Id`);

--
-- Indexes for table `company`
--
ALTER TABLE `company`
  ADD PRIMARY KEY (`Company_Id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`Contact_Id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`Customer_Id`);

--
-- Indexes for table `invoice_name`
--
ALTER TABLE `invoice_name`
  ADD PRIMARY KEY (`Invoice_Name_Id`);

--
-- Indexes for table `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`Order_Id`);

--
-- Indexes for table `order_meta`
--
ALTER TABLE `order_meta`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`Products_Id`);

--
-- Indexes for table `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`Slider_Id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`User_Id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `catalog`
--
ALTER TABLE `catalog`
  MODIFY `Catalog_Id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `company`
--
ALTER TABLE `company`
  MODIFY `Company_Id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `Contact_Id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `Customer_Id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `invoice_name`
--
ALTER TABLE `invoice_name`
  MODIFY `Invoice_Name_Id` int(4) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order`
--
ALTER TABLE `order`
  MODIFY `Order_Id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `order_meta`
--
ALTER TABLE `order_meta`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `Products_Id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `slider`
--
ALTER TABLE `slider`
  MODIFY `Slider_Id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `User_Id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
