-- HDB Analytics Database Schema
-- INF2003 Database Project
-- Created: November 7, 2025

DROP DATABASE IF EXISTS hdb_analytics;
CREATE DATABASE hdb_analytics;
USE hdb_analytics;

-- Table: town
-- Master table for HDB towns
DROP TABLE IF EXISTS `town`;
CREATE TABLE `town` (
  `town_id` INT NOT NULL AUTO_INCREMENT,
  `town_name` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`town_id`),
  UNIQUE KEY `town_name` (`town_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Table: flattype
-- Master table for HDB flat types
DROP TABLE IF EXISTS `flattype`;
CREATE TABLE `flattype` (
  `flat_type_id` INT NOT NULL AUTO_INCREMENT,
  `flat_type` VARCHAR(50) NOT NULL,
  `num_rooms` INT DEFAULT NULL,
  `category` VARCHAR(50) DEFAULT NULL,
  PRIMARY KEY (`flat_type_id`),
  UNIQUE KEY `flat_type` (`flat_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Table: towncodemap
-- Maps abbreviated town codes to full town names
DROP TABLE IF EXISTS `towncodemap`;
CREATE TABLE `towncodemap` (
  `code` VARCHAR(10) NOT NULL,
  `full_name` VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Table: towndemographics
-- Demographic information by town and year
DROP TABLE IF EXISTS `towndemographics`;
CREATE TABLE `towndemographics` (
  `demo_id` INT NOT NULL AUTO_INCREMENT,
  `town_id` INT DEFAULT NULL,
  `shs_year` YEAR DEFAULT NULL,
  `total_population` INT DEFAULT NULL,
  `town_name` VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (`demo_id`),
  KEY `town_id` (`town_id`),
  CONSTRAINT `towndemographics_ibfk_1` FOREIGN KEY (`town_id`) REFERENCES `town` (`town_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Table: resaletransaction
-- HDB resale transaction records
DROP TABLE IF EXISTS `resaletransaction`;
CREATE TABLE `resaletransaction` (
  `resale_id` INT NOT NULL AUTO_INCREMENT,
  `town_id` INT DEFAULT NULL,
  `flat_type_id` INT DEFAULT NULL,
  `block` VARCHAR(10) DEFAULT NULL,
  `street_name` VARCHAR(100) DEFAULT NULL,
  `storey_range` VARCHAR(20) DEFAULT NULL,
  `floor_area_sqm` DECIMAL(10,2) DEFAULT NULL,
  `flat_model` VARCHAR(100) DEFAULT NULL,
  `lease_commence_year` INT DEFAULT NULL,
  `remaining_lease` VARCHAR(50) DEFAULT NULL,
  `resale_price` DECIMAL(12,2) DEFAULT NULL,
  `month` VARCHAR(7) DEFAULT NULL,
  PRIMARY KEY (`resale_id`),
  KEY `town_id` (`town_id`),
  KEY `flat_type_id` (`flat_type_id`),
  KEY `idx_resale_price` (`resale_price`),
  KEY `idx_month` (`month`),
  CONSTRAINT `resaletransaction_ibfk_1` FOREIGN KEY (`town_id`) REFERENCES `town` (`town_id`),
  CONSTRAINT `resaletransaction_ibfk_2` FOREIGN KEY (`flat_type_id`) REFERENCES `flattype` (`flat_type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Table: propertyinfo
-- HDB property building information
DROP TABLE IF EXISTS `propertyinfo`;
CREATE TABLE `propertyinfo` (
  `property_id` INT NOT NULL AUTO_INCREMENT,
  `blk_no` VARCHAR(20) DEFAULT NULL,
  `street` VARCHAR(150) DEFAULT NULL,
  `max_floor_lvl` INT DEFAULT NULL,
  `year_completed` YEAR DEFAULT NULL,
  `residential` CHAR(1) DEFAULT NULL,
  `commercial` CHAR(1) DEFAULT NULL,
  `market_hawker` CHAR(1) DEFAULT NULL,
  `miscellaneous` CHAR(1) DEFAULT NULL,
  `multistorey_carpark` CHAR(1) DEFAULT NULL,
  `precinct_pavilion` CHAR(1) DEFAULT NULL,
  `bldg_contract_town` VARCHAR(100) DEFAULT NULL,
  `total_dwelling_units` INT DEFAULT NULL,
  `1room_sold` INT DEFAULT NULL,
  `2room_sold` INT DEFAULT NULL,
  `3room_sold` INT DEFAULT NULL,
  `4room_sold` INT DEFAULT NULL,
  `5room_sold` INT DEFAULT NULL,
  `exec_sold` INT DEFAULT NULL,
  `multigen_sold` INT DEFAULT NULL,
  `studio_apartment_sold` INT DEFAULT NULL,
  `1room_rental` INT DEFAULT NULL,
  `2room_rental` INT DEFAULT NULL,
  `3room_rental` INT DEFAULT NULL,
  `other_room_rental` INT DEFAULT NULL,
  `town_id` INT DEFAULT NULL,
  PRIMARY KEY (`property_id`),
  KEY `fk_propertyinfo_town` (`town_id`),
  KEY `idx_town_year` (`town_id`, `year_completed`),
  CONSTRAINT `fk_propertyinfo_town` FOREIGN KEY (`town_id`) REFERENCES `town` (`town_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Create view for easy querying of resale transactions with related data
CREATE OR REPLACE VIEW resale_details AS
SELECT 
  r.resale_id,
  r.block,
  r.street_name,
  t.town_name,
  f.flat_type,
  f.num_rooms,
  r.storey_range,
  r.floor_area_sqm,
  r.flat_model,
  r.lease_commence_year,
  r.remaining_lease,
  r.resale_price,
  r.month
FROM resaletransaction r
LEFT JOIN town t ON r.town_id = t.town_id
LEFT JOIN flattype f ON r.flat_type_id = f.flat_type_id;

-- Indexes for performance
CREATE INDEX idx_resale_town_price ON resaletransaction(town_id, resale_price);
CREATE INDEX idx_resale_flattype_price ON resaletransaction(flat_type_id, resale_price);
CREATE INDEX idx_property_town_completed ON propertyinfo(town_id, year_completed);
