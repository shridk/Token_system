-- phpMyAdmin SQL Dump
-- version 3.2.0.1
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Mar 14, 2013 at 08:33 AM
-- Server version: 5.1.36
-- PHP Version: 5.3.0

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `client_token_appdb13march`
--

-- --------------------------------------------------------

--
-- Table structure for table `cms_purchase_bill`
--

CREATE TABLE IF NOT EXISTS `cms_purchase_bill` (
  `cfr_no` varchar(30) NOT NULL,
  `name_of_the_form_issuing_dealer` varchar(100) NOT NULL,
  `email_id` varchar(50) NOT NULL,
  `cst_tin_no` varchar(50) NOT NULL,
  `location_of_main_pob` varchar(50) NOT NULL,
  `date_of_application` date NOT NULL,
  `mob_no` text NOT NULL,
  PRIMARY KEY (`cfr_no`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `cms_purchase_bill`
--

INSERT INTO `cms_purchase_bill` (`cfr_no`, `name_of_the_form_issuing_dealer`, `email_id`, `cst_tin_no`, `location_of_main_pob`, `date_of_application`, `mob_no`) VALUES
('CFR2', 'test', 'test', 'test', 'wet', '2013-03-07', 'wetwe'),
('CFR1', 'dsg', 'dsg', 'sdg', 'dsg', '2013-03-07', 'dsg');

-- --------------------------------------------------------

--
-- Table structure for table `cms_purchase_bill_lines`
--

CREATE TABLE IF NOT EXISTS `cms_purchase_bill_lines` (
  `cfr_no` varchar(20) NOT NULL,
  `sr_no` varchar(20) NOT NULL,
  `name_of_the_form_accepting_dealer` varchar(100) NOT NULL,
  `cst_rc` varchar(50) NOT NULL,
  `period_of_transaction_from` varchar(20) NOT NULL,
  `period_of_transaction_to` varchar(20) NOT NULL,
  `total_no_transaction` varchar(50) NOT NULL,
  `total_value_of_transaction_including_tax` varchar(50) NOT NULL,
  `description_of_goods` varchar(50) NOT NULL,
  `email_id` varchar(50) NOT NULL,
  `mob_no` varchar(30) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `cms_purchase_bill_lines`
--

INSERT INTO `cms_purchase_bill_lines` (`cfr_no`, `sr_no`, `name_of_the_form_accepting_dealer`, `cst_rc`, `period_of_transaction_from`, `period_of_transaction_to`, `total_no_transaction`, `total_value_of_transaction_including_tax`, `description_of_goods`, `email_id`, `mob_no`) VALUES
('CFR2', '2', 'test21', 'cst565651', '20111', '201131', '51', '51', 'eryery1', '@1', '1'),
('CFR2', '1', 'test11', 'cst1231', '20101', '20121', '51', '51', 'ertey1', '@1', '4541'),
('CFR1', '1', 'test2', 'wetwt', 'wetwet', 'wetwet', '', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `c_form_register`
--

CREATE TABLE IF NOT EXISTS `c_form_register` (
  `cfr_no` varchar(20) NOT NULL,
  `date` date NOT NULL,
  `token_no` int(11) NOT NULL,
  `name_of_the_firm` varchar(50) NOT NULL,
  `rd_constitution` varchar(20) NOT NULL,
  `name_of_authorized_signatory` varchar(50) NOT NULL,
  `address_of_business_place1` varchar(30) NOT NULL,
  `address_of_business_place2` varchar(30) NOT NULL,
  `address_of_business_place3` varchar(30) NOT NULL,
  `address_of_business_place4` varchar(30) NOT NULL,
  `city` varchar(30) NOT NULL,
  `state` varchar(30) NOT NULL,
  `pincode` int(11) NOT NULL,
  `cms_purchases_bill` varchar(20) NOT NULL,
  `shown_vat_return_Not_revised_return` varchar(20) NOT NULL,
  `vat_challan_paid` varchar(20) NOT NULL,
  `estimated_charges` float NOT NULL,
  `prepared_by` varchar(20) NOT NULL,
  `work_done_by` varchar(20) NOT NULL,
  PRIMARY KEY (`cfr_no`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `c_form_register`
--

INSERT INTO `c_form_register` (`cfr_no`, `date`, `token_no`, `name_of_the_firm`, `rd_constitution`, `name_of_authorized_signatory`, `address_of_business_place1`, `address_of_business_place2`, `address_of_business_place3`, `address_of_business_place4`, `city`, `state`, `pincode`, `cms_purchases_bill`, `shown_vat_return_Not_revised_return`, `vat_challan_paid`, `estimated_charges`, `prepared_by`, `work_done_by`) VALUES
('CFR1', '2013-03-07', 0, 'OM SAI FIRE GROUP', 'Proprietor', 'dsfs', ': PIMPLE SAUDAGAR,', 'TANAYA DAIRY ', 'AUNDH CAMP', 'PUNE', 'PUNE', 'Maharashtra', 411027, 'sdg', '', '', 0, '', ''),
('CFR2', '2013-03-07', 0, 'OM SAI FIRE GROUP', 'Proprietor', 'test', ': PIMPLE SAUDAGAR,', 'TANAYA DAIRY ', 'AUNDH CAMP', 'PUNE', 'PUNE', 'Maharashtra', 411027, 'test', 'yes', 'yes', 0, 'D-005', 'D-005');
