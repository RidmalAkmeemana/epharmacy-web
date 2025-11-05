-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 02, 2021 at 06:27 AM
-- Server version: 10.4.17-MariaDB
-- PHP Version: 8.0.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `epharmacy`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `user_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`user_id`, `name`, `username`, `password`, `status`) VALUES
(1, 'Administrator', 'admin', '21232f297a57a5a743894a0e4a801fc3', 'administrator');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `catID` varchar(10) NOT NULL,
  `catName` varchar(20) DEFAULT NULL,
  `img` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`catID`, `catName`, `img`) VALUES
('1', 'Syrups', 'http://192.168.1.2/epharmacy/Images/Categories/sy.png'),
('2', 'Tablets', 'http://192.168.1.2/epharmacy/Images/Categories/tb.png'),
('3', 'Vaccine', 'http://192.168.1.2/epharmacy/Images/Categories/download.png');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `email` varchar(50) NOT NULL,
  `pwd` text DEFAULT NULL,
  `fname` varchar(20) DEFAULT NULL,
  `lname` varchar(20) DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL,
  `phoneNo` varchar(15) DEFAULT NULL,
  `image` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`email`, `pwd`, `fname`, `lname`, `address`, `phoneNo`, `image`) VALUES
('nilesh@gmail.com', '2f2806f817c45f0314b76bcac92fd063', NULL, NULL, NULL, NULL, NULL),
('ridmal@gmail.com', '86814d8e68fd67978f40b3afbda789c0', 'Ridmal', 'Akmeemana', '570/4, Erewwala, Pannipitiya', '0773697070', 'http://192.168.1.2/epharmacy/Images/User/ridmal@gmail.com.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `diet_plan`
--

CREATE TABLE `diet_plan` (
  `planID` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `breakfast` text DEFAULT NULL,
  `afbreakfast` text DEFAULT NULL,
  `lunch` text DEFAULT NULL,
  `dinner` text DEFAULT NULL,
  `afdinner` text DEFAULT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `diet_plan`
--

INSERT INTO `diet_plan` (`planID`, `name`, `description`, `breakfast`, `afbreakfast`, `lunch`, `dinner`, `afdinner`, `email`) VALUES
(1, 'Diet Plan', 'In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document ', 'Break fast In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document ', 'after break fast In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document ', 'lunch In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document ', 'dinnerIn publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document ', 'after dinnerIn publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document ', 'Admin'),
(2, 'Diet Plan 2', 'dsfgsf', 'sfsuifhgsufhusio', 'sfushgfushyfuiyhs', 'fsfsfhshfjshfjkh', 'sfsuhfusihfsfhuisfh', 'sfsihfiuhsfhsuihfuh', 'Admin');

-- --------------------------------------------------------

--
-- Table structure for table `lab_test`
--

CREATE TABLE `lab_test` (
  `testID` varchar(10) NOT NULL,
  `name` varchar(20) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` float(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `lab_test`
--

INSERT INTO `lab_test` (`testID`, `name`, `description`, `price`) VALUES
('1', 'CT Scan', 'In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the', 10000.00),
('2', 'PCR', 'In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the', 6000.00);

-- --------------------------------------------------------

--
-- Table structure for table `lab_test_order`
--

CREATE TABLE `lab_test_order` (
  `orderID` int(11) NOT NULL,
  `orderDate` date DEFAULT NULL,
  `time` varchar(20) NOT NULL,
  `orderStatus` enum('Pending','Approved','Rejected') DEFAULT NULL,
  `testID` varchar(10) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `lab_test_order`
--

INSERT INTO `lab_test_order` (`orderID`, `orderDate`, `time`, `orderStatus`, `testID`, `email`) VALUES
(20, '2021-10-26', '9:00 AM', 'Pending', '1', 'ridmal@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `prescription`
--

CREATE TABLE `prescription` (
  `presID` int(11) NOT NULL,
  `img` varchar(100) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `price` float NOT NULL,
  `note` text NOT NULL COMMENT 'Admin Note ',
  `orderStatus` enum('Pending','Approved','Rejected') NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `prescription`
--

INSERT INTO `prescription` (`presID`, `img`, `email`, `price`, `note`, `orderStatus`, `date`) VALUES
(6, 'http://192.168.1.2/epharmacy/Images/Prescription/pr.jpg', 'ridmal@gmail.com', 800, 'Get Well Soon', 'Approved', '2021-10-24');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `prodID` varchar(10) NOT NULL,
  `name` varchar(20) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` float(10,2) DEFAULT NULL,
  `img` varchar(100) DEFAULT NULL,
  `catID` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`prodID`, `name`, `description`, `price`, `img`, `catID`) VALUES
('1', 'Piriton', 'In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before final copy is availabl', 500.00, 'http://192.168.1.2/epharmacy/Images/Products/piriton.jpg', '1'),
('2', 'Panadol', 'In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before final copy is availabl', 200.00, 'http://192.168.1.2/epharmacy/Images/Products/panadol.jpg', '2'),
('3', 'Synopharm', 'In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before final copy is availabl', 6000.00, 'http://192.168.1.2/epharmacy/Images/Products/download.jpg', '3');

-- --------------------------------------------------------

--
-- Table structure for table `product_order`
--

CREATE TABLE `product_order` (
  `OrderID` int(11) NOT NULL,
  `orderDate` varchar(15) DEFAULT NULL,
  `price` float(10,2) DEFAULT NULL,
  `orderStatus` enum('Pending','Approved','Rejected') DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `pID` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `product_order`
--

INSERT INTO `product_order` (`OrderID`, `orderDate`, `price`, `orderStatus`, `email`, `pID`) VALUES
(17, '2021-10-24', 200.00, 'Approved', 'ridmal@gmail.com', '2'),
(18, '2021-10-24', 500.00, 'Pending', 'ridmal@gmail.com', '1'),
(19, '2021-10-24', 500.00, 'Pending', 'ridmal@gmail.com', '1'),
(20, '2021-10-30', 200.00, 'Pending', 'ridmal@gmail.com', '2');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`catID`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `diet_plan`
--
ALTER TABLE `diet_plan`
  ADD PRIMARY KEY (`planID`);

--
-- Indexes for table `lab_test`
--
ALTER TABLE `lab_test`
  ADD PRIMARY KEY (`testID`);

--
-- Indexes for table `lab_test_order`
--
ALTER TABLE `lab_test_order`
  ADD PRIMARY KEY (`orderID`),
  ADD KEY `testID` (`testID`),
  ADD KEY `email` (`email`);

--
-- Indexes for table `prescription`
--
ALTER TABLE `prescription`
  ADD PRIMARY KEY (`presID`),
  ADD KEY `email` (`email`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`prodID`),
  ADD KEY `catID` (`catID`);

--
-- Indexes for table `product_order`
--
ALTER TABLE `product_order`
  ADD PRIMARY KEY (`OrderID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `diet_plan`
--
ALTER TABLE `diet_plan`
  MODIFY `planID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `lab_test_order`
--
ALTER TABLE `lab_test_order`
  MODIFY `orderID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `prescription`
--
ALTER TABLE `prescription`
  MODIFY `presID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `product_order`
--
ALTER TABLE `product_order`
  MODIFY `OrderID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `lab_test_order`
--
ALTER TABLE `lab_test_order`
  ADD CONSTRAINT `lab_test_order_ibfk_1` FOREIGN KEY (`testID`) REFERENCES `lab_test` (`testID`),
  ADD CONSTRAINT `lab_test_order_ibfk_2` FOREIGN KEY (`email`) REFERENCES `customer` (`email`);

--
-- Constraints for table `prescription`
--
ALTER TABLE `prescription`
  ADD CONSTRAINT `prescription_ibfk_1` FOREIGN KEY (`email`) REFERENCES `customer` (`email`);

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`catID`) REFERENCES `category` (`catID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
