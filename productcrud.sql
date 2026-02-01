-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 20, 2025 at 01:19 PM
-- Server version: 8.0.27
-- PHP Version: 7.4.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `electronics`
--

-- --------------------------------------------------------

--
-- Table structure for table `productcrud`
--

DROP TABLE IF EXISTS `productcrud`;
CREATE TABLE IF NOT EXISTS `productcrud` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `ProductName` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `Category` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `storagecapacity` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `description` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `Price` double DEFAULT NULL,
  `imagefile` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `Brand` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `imagefile1` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `imagefile2` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `imagefile3` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `productstatus` int DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `productcrud`
--

INSERT INTO `productcrud` (`ID`, `ProductName`, `Category`, `storagecapacity`, `description`, `Price`, `imagefile`, `Brand`, `imagefile1`, `imagefile2`, `imagefile3`, `productstatus`) VALUES
(26, 'HP Victus Gaming Laptop, 12th Gen Intel Core i5-12450H,4GB RTX 2050 GPU,15.6-inch(39.6 cm),FHD,IPS,144Hz,16GB DDR4,512GB SSD,Backlit KB,MSO,B&O,9ms Response time(Blue, 2.29 kg)', 'Laptops', '512 GB', 'Brand-HP;\r\nModel Name-15-fa1227tx;\r\nScreen Size-39.6 Centimetres;\r\nColour-Blue; \r\nHard Disk Size-512 GB;\r\nCPU Model-Intel Core i5;\r\nRAM Memory Installed Size-16 GB;\r\nOperating System-Windows 11 Home;\r\nSpecial Feature-Anti Glare Screen, Micro Edge Display;\r\nGraphics Card Description-Dedicated.', 60990, 'f3ccdd27d2000e3f9255a7e3e2c488001728886254.jpg', 'HP', '156005c5baf40ff51a327f1c34f2975b1728886254.jpg', '799bad5a3b514f096e69bbc4a7896cd91728886254.jpg', 'd0096ec6c83575373e3a21d129ff8fef1728886254.jpg', 1),
(27, 'HP [Smart Choice Omen Gaming Laptop,AMD Ryzen 7 7840Hs,8Gb RTX 4060 Gpu,16.1', 'Laptops', '1 TB', 'Brand-HP; Model Name-Laptop; Screen Size-40.9 Centimetres; Colour-Shadow Black; Hard Disk Size-1 TB; CPU Model-Ryzen 7; RAM Memory Installed Size-16 GB; Operating System-Windows 11 Home; Special Feature-FHD, Backlit Keyboard; Graphics Card Description-Dedicated.', 111990, 'f3ccdd27d2000e3f9255a7e3e2c488001728886693.jpg', 'HP', '156005c5baf40ff51a327f1c34f2975b1728886693.jpg', '799bad5a3b514f096e69bbc4a7896cd91728886693.jpg', 'd0096ec6c83575373e3a21d129ff8fef1728886693.jpg', 1),
(28, 'HP Laptop 14, Intel Core Ultra 7 155H, Built-in AI, 14-inch (35.6 cm), FHD, 16GB DDR5, 512GB SSD, Intel Arc Graphics, 1080p FHD Camera w/Privacy Shutter, Backlit KB (Win 11, Silver, 1.4 kg)', 'Laptops', '512 GB', 'Brand-HP; Model Name-HP; Laptop Screen Size-39.6 Centimetres; Colour-Core Ultra 7; Hard Disk Size-512 GB; CPU Model-Others; RAM Memory Installed Size-16 GB; Operating System-Windows 11 Home; Special Feature-Anti Glare Screen, Built in Microphone; Graphics Card Description-Integrated.', 86200, 'f3ccdd27d2000e3f9255a7e3e2c488001728887014.jpg', 'HP', '156005c5baf40ff51a327f1c34f2975b1728887014.jpg', '799bad5a3b514f096e69bbc4a7896cd91728887014.jpg', 'd0096ec6c83575373e3a21d129ff8fef1728887014.jpg', 1),
(30, 'ASUS Vivobook 16X, 16\" FHD+, 144Hz 300nits, Intel Core i5-12500H 2.5 GHz, Creator/Gaming Laptop (16GB RAM/512GB SSD/RTX 2050/win 11/Office Home/50WHr Battery/Cool Silver/1.80 kg)', 'Laptops', '512 GB', 'Brand	ASUS Model Name	ASUS Vivobook 16X Screen Size	16 Inches Colour	Cool Silver CPU Model	Intel Core i5 RAM Memory Installed Size	16 GB Operating System	Windows 11 Home Special Feature	Backlit Keyboard, Num-key Graphics Card Description	Dedicated Graphics Coprocessor	NVIDIA GeForce RTX 2050', 54990, 'f3ccdd27d2000e3f9255a7e3e2c488001728888667.jpg', 'Asus', '156005c5baf40ff51a327f1c34f2975b1728888667.jpg', '799bad5a3b514f096e69bbc4a7896cd91728888667.jpg', 'd0096ec6c83575373e3a21d129ff8fef1728888667.jpg', 1),
(31, 'Apple 2023 MacBook Pro (16-inch, Apple M3 Max chip with 16‑core CPU and 40‑core GPU, 48GB Unified Memory, 1TB) - Space Black', 'Laptops', '1 TB', 'Brand	Apple Model Name	MacBook Pro Screen Size	16 Inches Colour	Space Black Hard Disk Size	1 TB CPU Model	Apple M2 Ultra RAM Memory Installed Size	48 GB Operating System	Mac OS Special Feature	Backlit Keyboard Graphics Card Description	Integrated', 369990, 'f3ccdd27d2000e3f9255a7e3e2c488001728888760.jpg', 'Apple', '156005c5baf40ff51a327f1c34f2975b1728888760.jpg', '799bad5a3b514f096e69bbc4a7896cd91728888760.jpg', 'd0096ec6c83575373e3a21d129ff8fef1728888760.jpg', 1),
(32, 'Samsung Galaxy S24 Ultra 5G AI Smartphone (Titanium Violet, 12GB, 512GB Storage)', 'Smartphones', '512 GB', 'Brand	Samsung Operating System	Android 14 RAM Memory Installed Size	12 GB CPU Model	Snapdragon Memory Storage Capacity	512 GB', 131999, 'f3ccdd27d2000e3f9255a7e3e2c488001728889100.jpg', 'Samsung', '156005c5baf40ff51a327f1c34f2975b1728889100.jpg', '799bad5a3b514f096e69bbc4a7896cd91728889100.jpg', 'd0096ec6c83575373e3a21d129ff8fef1728889100.jpg', 1),
(33, 'OnePlus 12R (Cool Blue, 16GB RAM, 256GB Storage)', 'Smartphones', '256 GB', 'Brand	OnePlus Operating System	OxygenOS RAM Memory Installed Size	16 GB CPU Model	Snapdragon Memory Storage Capacity	256 GB', 40999, 'f3ccdd27d2000e3f9255a7e3e2c488001728889386.jpg', 'OnePlus', '156005c5baf40ff51a327f1c34f2975b1728889386.jpg', '799bad5a3b514f096e69bbc4a7896cd91728889386.jpg', 'd0096ec6c83575373e3a21d129ff8fef1728889386.jpg', 1),
(34, 'Apple iPhone 15 (128 GB) - Black', 'Smartphones', '128 GB', 'Brand	Apple Operating System	iOS Memory Storage Capacity	128 GB Screen Size	6.1 Inches Model Name	iPhone 15', 69990, 'f3ccdd27d2000e3f9255a7e3e2c488001728889452.jpg', 'Apple', '156005c5baf40ff51a327f1c34f2975b1728889452.jpg', '799bad5a3b514f096e69bbc4a7896cd91728889452.jpg', 'd0096ec6c83575373e3a21d129ff8fef1728889452.jpg', 1),
(36, 'Sony WH-CH520, Wireless On-Ear Bluetooth Headphones with Mic, Upto 50 Hours Playtime, DSEE Upscale, Multipoint Connectivity/Dual Pairing,Voice Assistant App Support for Mobile Phones (Blue)', 'Headphones', '', 'Brand	Sony Colour	Blue Ear Placement	On Ear Form Factor	On Ear Impedance	12 Ohm', 3951, 'f3ccdd27d2000e3f9255a7e3e2c488001728889790.jpg', 'Sony', '156005c5baf40ff51a327f1c34f2975b1728889790.jpg', '799bad5a3b514f096e69bbc4a7896cd91728889790.jpg', 'd0096ec6c83575373e3a21d129ff8fef1728889790.jpg', 1),
(37, 'JBL Tune 520BT Wireless On Ear Headphones with Mic, Pure Bass Sound, Upto 57 Hrs Playtime, Speedcharge, Customizable Bass with Headphones App, Lightweight, Bluetooth 5.3 (Black)', 'Headphones', '', 'Colour	Black Brand	JBL Voltage	3.7 Volts Material	Plastic Item Weight	2300 Grams', 3498, 'f3ccdd27d2000e3f9255a7e3e2c488001728889861.jpg', 'JBL', '156005c5baf40ff51a327f1c34f2975b1728889861.jpg', '799bad5a3b514f096e69bbc4a7896cd91728889861.jpg', 'd0096ec6c83575373e3a21d129ff8fef1728889861.jpg', 1),
(39, 'Marshall Major IV Wireless On-Ear Headphones with 80+ hours of Playtime, Multi-Dimensional Control Knob, Wireless Charging- Black', 'Headphones', '', 'Size: Medium Pattern Name: Headphone Brand	Marshall Colour	Black Ear Placement	On Ear Form Factor	On Ear Noise Control	None', 8998, 'f3ccdd27d2000e3f9255a7e3e2c488001728890011.jpg', 'Marshall', '156005c5baf40ff51a327f1c34f2975b1728890011.jpg', '799bad5a3b514f096e69bbc4a7896cd91728890011.jpg', 'd0096ec6c83575373e3a21d129ff8fef1728890011.jpg', 1),
(40, 'boAt Rockerz 450 Bluetooth On Ear Headphones with Mic, Upto 15 Hours Playback, 40MM Drivers, Padded Ear Cushions, Integrated Controls and Dual Modes(Luscious Black)', 'Headphones', '', ' Brand	boAt Colour	Luscious Black Ear Placement	On Ear Form Factor	On Ear Impedance	16 Ohm', 1498, 'f3ccdd27d2000e3f9255a7e3e2c488001728912133.jpg', 'boAt', '156005c5baf40ff51a327f1c34f2975b1728912138.jpg', '3.jpg', 'd0096ec6c83575373e3a21d129ff8fef1728911960.jpg', 1),
(41, 'Nikon D7500 20.9MP Digital SLR Camera (Black) with AF-S DX NIKKOR 18-140mm f/3.5-5.6G ED VR Lens', 'Cameras', '', 'Compatible Mountings	Nikon F Aspect Ratio	16:9, 3:2 Photo Sensor Technology	CMOS Supported File Format	RAW Image Stabilisation	Optical Maximum Focal Length	140 Millimeters Optical Zoom	5 x Maximum Aperture	3.5 f Expanded ISO Minimum	100 Metering Description	3D Color Matrix', 75999, 'f3ccdd27d2000e3f9255a7e3e2c488001728890408.jpg', 'Nikon', '156005c5baf40ff51a327f1c34f2975b1728890408.jpg', '799bad5a3b514f096e69bbc4a7896cd91728890408.jpg', 'd0096ec6c83575373e3a21d129ff8fef1728890408.jpg', 1),
(42, 'Sony Alpha 6100Y APS-C Camera (16-50mm & 55-210mm Lens) with Wireless Bluetooth Speaker (SRS-XB100) | 24.2 MP | Fast Auto Focus, Real-time Eye AF, Real-time Tracking | 4K Vlogging Camera - Black', 'Cameras', '', 'Compatible Mountings	Sony E Photo Sensor Technology	CMOS Supported File Format	JPEG Optical Zoom	1650 Expanded ISO Minimum	100 Brand	Sony Model Name	ILCE Maximum Webcam Image Resolution	24.2 MP Photo Sensor Size	APS-C Exposure Control Type	Automatic', 73924, 'f3ccdd27d2000e3f9255a7e3e2c488001728890787.jpg', 'Sony', '156005c5baf40ff51a327f1c34f2975b1728890787.jpg', '799bad5a3b514f096e69bbc4a7896cd91728890787.jpg', 'd0096ec6c83575373e3a21d129ff8fef1728890787.jpg', 1),
(43, 'Canon EOS R10 24.2MP RF-S18-150mm f/4.5-6.3 is STM Mirrorless Camera (APS-C Sensor, 4K UHD Video) for Wedding & Content Creators – Black', 'Cameras', '', 'Compatible Mountings	Canon EF-S Aspect Ratio	1.50:1, 16:9, 4:3 Photo Sensor Technology	CMOS Supported File Format	aps-c,raw Image Stabilisation	Next Level Maximum Focal Length	150 Millimeters Maximum Aperture	3.5 f Expanded ISO Minimum	100 Metering Description	Center-Weighted Average, Evaluative, Partial, Spot Brand	Canon', 91990, 'f3ccdd27d2000e3f9255a7e3e2c488001728890860.jpg', 'Canon', '156005c5baf40ff51a327f1c34f2975b1728890860.jpg', '799bad5a3b514f096e69bbc4a7896cd91728890860.jpg', 'd0096ec6c83575373e3a21d129ff8fef1728890860.jpg', 1),
(44, 'Panasonic LUMIX G7 16.00 MP 4K Mirrorless Interchangeable Lens Camera Kit with 14-42 mm Lens (Black) with 3x Optical Zoom', 'Cameras', '', ' Compatible Mountings	Micro Four Thirds Supported File Format	qhd Image Stabilisation	Optical Maximum Focal Length	42 Optical Zoom	3 x Maximum Aperture	3.5 Millimeters Expanded ISO Minimum	80 Brand	Panasonic Model Name	G Series Maximum Webcam Image Resolution	16 MP', 37990, 'f3ccdd27d2000e3f9255a7e3e2c488001728890927.jpg', 'Panasonic', '156005c5baf40ff51a327f1c34f2975b1728890927.jpg', '799bad5a3b514f096e69bbc4a7896cd91728890927.jpg', 'd0096ec6c83575373e3a21d129ff8fef1728890927.jpg', 1),
(45, 'Dell [Smartchoice] G15 5530 Gaming Laptop, Intel i7-13650HX Processor/16GB/1TB SSD/NVIDIA RTX 3050, 6 GB GDDR6/15.6 inch (39.62cm) FHD 120Hz 250 nits/Backlit KB RGB/Dark Shadow Grey/Win 11+MSO 21/2.65kg', 'Laptops', '1 TB', 'Brand	Dell Model Name	G15-5530 Screen Size	15.6 Inches Colour	Dark Shadow Gray with Black thermal shelf Hard Disk Size	1 TB CPU Model	Core i7 RAM Memory Installed Size	16 GB Operating System	Windows 11 Home Special Feature	Backlit Keyboard, Numeric Keypad Graphics Card Description	Dedicated', 97490, 'f3ccdd27d2000e3f9255a7e3e2c488001728912408.jpg', 'Dell', '156005c5baf40ff51a327f1c34f2975b1728912408.jpg', '799bad5a3b514f096e69bbc4a7896cd91728912408.jpg', 'd0096ec6c83575373e3a21d129ff8fef1728912408.jpg', 1),
(46, 'Dell Alienware m18 R1 Gaming Laptop,Intel Core i9-13900HX/32GB/1TB SSD/NVIDIA RTX 4080 12GB GDDR6/18.0 inch (45.72cm) QHD 165Hz/Win 11+MSO 21/15 Month McAfee/Backlit KB per-Key AlienFX/Dark Metallic Moon ', 'Laptops', '1 TB', 'Brand 	Dell Model Name 	Alienware Screen Size 	18 Colour 	Dark Metallic Moon Hard Disk Size 	1 TB CPU Model 	Core i9 RAM Memory Installed Size 	32 GB Operating System 	Windows 11 Home Special Feature 	Backlit Keyboard Graphics Card Description 	Dedicated', 343019, 'f3ccdd27d2000e3f9255a7e3e2c488001728915819.jpg', 'Dell', '156005c5baf40ff51a327f1c34f2975b1728915819.jpg', '799bad5a3b514f096e69bbc4a7896cd91728915819.jpg', 'd0096ec6c83575373e3a21d129ff8fef1728915819.jpg', 1),
(47, 'Dell Inspiron 5430 13th Gen Laptop, Intel Core i5-1335U Processor/16GB/ 512GB SSD/14.0 inch (35.56cm) FHD+/Backlit KB + FPR/Windows 11 + MSO 2/McAfee 15 Months/Thunderbolt 4.0 ​Port/Thin & Light-1.59kg ', 'Laptops', '512 GB', 'Brand	Dell Model Name	Inspiron 5430 Screen Size	14 Inches Colour	Platinum Silver Hard Disk Size	512 GB CPU Model	Core i5 RAM Memory Installed Size	16 GB Operating System	Windows 11 Home Special Feature	Fingerprint Reader, Backlit Keyboard Graphics Card Description	Integrated', 67, 'f3ccdd27d2000e3f9255a7e3e2c488001728915990.jpg', 'Dell', '156005c5baf40ff51a327f1c34f2975b1728915990.jpg', '799bad5a3b514f096e69bbc4a7896cd91728915990.jpg', 'd0096ec6c83575373e3a21d129ff8fef1728915990.jpg', 1),
(48, 'iQOO Z7 Pro 5G (Blue Lagoon, 8GB RAM, 256GB Storage) ; 3D Curved AMOLED Display ; 4nm MediaTek Dimesity 7200 5G Processor ; 64MP Aura Light OIS Camera ; Segments Slimmest & Lightest Smartphone', 'Smartphones', '256 GB', 'Brand	iQOO Operating System	Funtouch OS 13 Based On Android 13 RAM Memory Installed Size	8 GB CPU Model	Snapdragon CPU Speed	2.8 GHz', 21999, 'f3ccdd27d2000e3f9255a7e3e2c488001728916086.jpg', 'iQOO', '156005c5baf40ff51a327f1c34f2975b1728916086.jpg', '799bad5a3b514f096e69bbc4a7896cd91728916086.jpg', 'd0096ec6c83575373e3a21d129ff8fef1728916086.jpg', 1);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
