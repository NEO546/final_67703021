CREATE DATABASE IF NOT EXISTS `final_db_67703021`;
USE `final_db_67703021`;

CREATE TABLE `members` (
 `id` int(11) NOT NULL AUTO_INCREMENT,
 `member_id` varchar(20) NOT NULL COMMENT 'รหัสนักศึกษา/บุคลากร',
 `fullname` varchar(150) NOT NULL COMMENT 'ชื่อ-นามสกุล',
 `faculty` varchar(100) NOT NULL COMMENT 'คณะต้นสังกัด',
 `created_at` timestamp DEFAULT CURRENT_TIMESTAMP COMMENT 'วันที่เพิ่มข้อมูล',
 PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;