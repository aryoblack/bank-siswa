/*
SQLyog Ultimate v13.1.1 (64 bit)
MySQL - 8.0.30 : Database - bank_siswa
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`bank_siswa` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `bank_siswa`;

/*Table structure for table `aplikasi` */

DROP TABLE IF EXISTS `aplikasi`;

CREATE TABLE `aplikasi` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nama_owner` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `alamat` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci,
  `tlp` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `brand` varchar(10) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `title` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `nama_aplikasi` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `logo` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `copy_right` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `versi` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `tahun` year DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `nama_pengirim` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `password` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*Data for the table `aplikasi` */

insert  into `aplikasi`(`id`,`nama_owner`,`alamat`,`tlp`,`brand`,`title`,`nama_aplikasi`,`logo`,`copy_right`,`versi`,`tahun`,`email`,`nama_pengirim`,`password`) values 
(1,'Sekolah ABC','jalan raya','085890344288',NULL,'BANK MINI','BANK MINI','Logo.png','Copy Right ©','1.0.0.2',2025,'aryoblack88@gmail.com','Aryo Coding','pfpinffqxutdjexq');

/*Table structure for table `tbl_akses_menu` */

DROP TABLE IF EXISTS `tbl_akses_menu`;

CREATE TABLE `tbl_akses_menu` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_level` int NOT NULL,
  `id_menu` int NOT NULL,
  `view` enum('Y','N') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT 'N',
  `add` enum('Y','N') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT 'N',
  `edit` enum('Y','N') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT 'N',
  `delete` enum('Y','N') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT 'N',
  `print` enum('Y','N') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT 'N',
  `upload` enum('Y','N') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT 'N',
  `download` enum('Y','N') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT 'N',
  PRIMARY KEY (`id`),
  KEY `id_menu` (`id_menu`),
  KEY `id_level` (`id_level`),
  CONSTRAINT `tbl_akses_menu_ibfk_1` FOREIGN KEY (`id_level`) REFERENCES `tbl_userlevel` (`id_level`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tbl_akses_menu_ibfk_2` FOREIGN KEY (`id_menu`) REFERENCES `tbl_menu` (`id_menu`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=432 DEFAULT CHARSET=latin1;

/*Data for the table `tbl_akses_menu` */

insert  into `tbl_akses_menu`(`id`,`id_level`,`id_menu`,`view`,`add`,`edit`,`delete`,`print`,`upload`,`download`) values 
(1,1,1,'Y','N','N','N','N','N','N'),
(69,1,2,'Y','Y','Y','Y','Y','Y','N'),
(94,1,3,'Y','Y','Y','Y','Y','Y','N'),
(207,1,4,'Y','N','N','N','N','N','N'),
(429,1,8,'Y','N','N','N','N','N','N'),
(431,1,10,'Y','N','N','N','N','N','N');

/*Table structure for table `tbl_akses_submenu` */

DROP TABLE IF EXISTS `tbl_akses_submenu`;

CREATE TABLE `tbl_akses_submenu` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `id_level` int NOT NULL,
  `id_submenu` int NOT NULL,
  `view` enum('Y','N') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT 'N',
  `add` enum('Y','N') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT 'N',
  `edit` enum('Y','N') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT 'N',
  `delete` enum('Y','N') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT 'N',
  `print` enum('Y','N') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT 'N',
  `upload` enum('Y','N') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT 'N',
  `download` enum('Y','N') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT 'N',
  PRIMARY KEY (`id`),
  KEY `id_level` (`id_level`),
  KEY `id_submenu` (`id_submenu`),
  CONSTRAINT `tbl_akses_submenu_ibfk_1` FOREIGN KEY (`id_level`) REFERENCES `tbl_userlevel` (`id_level`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tbl_akses_submenu_ibfk_2` FOREIGN KEY (`id_submenu`) REFERENCES `tbl_submenu` (`id_submenu`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=357 DEFAULT CHARSET=latin1;

/*Data for the table `tbl_akses_submenu` */

insert  into `tbl_akses_submenu`(`id`,`id_level`,`id_submenu`,`view`,`add`,`edit`,`delete`,`print`,`upload`,`download`) values 
(2,1,2,'Y','Y','Y','Y','Y','Y','N'),
(4,1,1,'Y','Y','Y','Y','Y','Y','N'),
(6,1,3,'Y','Y','Y','Y','Y','Y','N'),
(9,1,4,'Y','Y','Y','Y','Y','Y','N'),
(209,1,5,'Y','Y','Y','Y','Y','Y','Y'),
(352,1,72,'Y','Y','Y','Y','Y','Y','Y'),
(353,1,73,'Y','Y','Y','Y','Y','Y','Y'),
(354,1,74,'Y','Y','Y','Y','Y','Y','Y'),
(355,1,75,'Y','Y','Y','Y','Y','Y','Y'),
(356,1,76,'Y','Y','Y','Y','Y','Y','Y');

/*Table structure for table `tbl_kelas` */

DROP TABLE IF EXISTS `tbl_kelas`;

CREATE TABLE `tbl_kelas` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_active` enum('Y','N') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Y',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `tbl_kelas` */

insert  into `tbl_kelas`(`id`,`nama`,`keterangan`,`is_active`) values 
(1,'Kelas 1A','Kelas 1 Semester A','Y'),
(2,'Kelas 1B','Kelas 1 Semester B','Y'),
(3,'Kelas 2A','Kelas 2 Semester A','Y');

/*Table structure for table `tbl_menu` */

DROP TABLE IF EXISTS `tbl_menu`;

CREATE TABLE `tbl_menu` (
  `id_menu` int NOT NULL AUTO_INCREMENT,
  `nama_menu` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `link` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `icon` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `urutan` bigint DEFAULT NULL,
  `is_active` enum('Y','N') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT 'Y',
  `parent_id` int DEFAULT '0',
  PRIMARY KEY (`id_menu`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

/*Data for the table `tbl_menu` */

insert  into `tbl_menu`(`id_menu`,`nama_menu`,`link`,`icon`,`urutan`,`is_active`,`parent_id`) values 
(1,'Dashboard','dashboard','fas fa-tachometer-alt',1,'Y',0),
(2,'Konfigurasi','#','fas fa-users-cog',15,'Y',0),
(3,'Ganti Password','ganti_password','fas fa-key',9,'Y',0),
(4,'Master','#','fas fa-database',5,'Y',0),
(8,'Transaksi','#','fas fa-receipt',2,'Y',0),
(10,'Laporan','laporan','fas fa-book',4,'Y',0);

/*Table structure for table `tbl_nasabah` */

DROP TABLE IF EXISTS `tbl_nasabah`;

CREATE TABLE `tbl_nasabah` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nis` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nomor Induk Siswa sebagai Nomor Rekening',
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kelas` int unsigned DEFAULT NULL,
  `alamat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `no_hp` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'default.jpg',
  `saldo` decimal(15,2) DEFAULT '0.00',
  `is_active` enum('Y','N') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Y',
  `user_input` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nis` (`nis`),
  KEY `id_kelas` (`id_kelas`),
  CONSTRAINT `tbl_nasabah_ibfk_1` FOREIGN KEY (`id_kelas`) REFERENCES `tbl_kelas` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `tbl_nasabah` */

insert  into `tbl_nasabah`(`id`,`nis`,`nama`,`id_kelas`,`alamat`,`no_hp`,`foto`,`saldo`,`is_active`,`user_input`,`created_at`,`updated_at`) values 
(1,'2025001','Ahmad Fauzi',1,'Jl. Merdeka No. 10','081234567890','default.jpg',50000.00,'Y',NULL,'2025-10-04 22:23:12','2025-10-04 22:23:12'),
(2,'2025002','Siti Nurhaliza',1,'Jl. Sudirman No. 20','082345678901','219156c79e849bd86aff3aad9c429c62.jpg',75000.00,'Y',NULL,'2025-10-04 22:23:12','2025-10-05 05:11:15'),
(3,'2025003','Budi Santoso',2,'Jl. Gatot Subroto No. 30','083456789012','c5d39d3fd9c354bd401a2328d85012dd.jpg',110000.00,'Y',NULL,'2025-10-04 22:23:12','2025-10-05 21:17:08'),
(7,'87654','Isto',1,'asdasda','4252352352','default.jpg',300000.00,'Y',1,'2025-10-05 21:22:54','2025-10-05 21:26:13');

/*Table structure for table `tbl_setting` */

DROP TABLE IF EXISTS `tbl_setting`;

CREATE TABLE `tbl_setting` (
  `id` int NOT NULL AUTO_INCREMENT,
  `setting_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_value` decimal(5,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `tbl_setting` */

insert  into `tbl_setting`(`id`,`setting_type`,`setting_name`,`setting_value`,`created_at`,`updated_at`) values 
(1,'potongan_kurang_500k','Potongan Kurang dari Rp 500.000',3.00,'2025-10-04 23:32:54','2025-10-06 06:34:38'),
(2,'potongan_lebih_500k','Potongan Lebih dari Rp 500.000',1.50,'2025-10-04 23:32:54','2025-10-04 23:32:54');

/*Table structure for table `tbl_submenu` */

DROP TABLE IF EXISTS `tbl_submenu`;

CREATE TABLE `tbl_submenu` (
  `id_submenu` int NOT NULL AUTO_INCREMENT,
  `nama_submenu` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `link` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `icon` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `id_menu` int DEFAULT NULL,
  `is_active` enum('Y','N') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT 'Y',
  `urutan` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id_submenu`),
  KEY `id_menu` (`id_menu`),
  CONSTRAINT `tbl_submenu_ibfk_1` FOREIGN KEY (`id_menu`) REFERENCES `tbl_menu` (`id_menu`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=77 DEFAULT CHARSET=latin1;

/*Data for the table `tbl_submenu` */

insert  into `tbl_submenu`(`id_submenu`,`nama_submenu`,`link`,`icon`,`id_menu`,`is_active`,`urutan`) values 
(1,'Menu','menu','far fa-circle',2,'Y',NULL),
(2,'Sub Menu','submenu','far fa-circle',2,'Y',NULL),
(3,'Aplikasi','aplikasi','far fa-circle',2,'Y',NULL),
(4,'User Level','userlevel','far fa-circle',2,'Y',NULL),
(5,'Data Pengguna','user','far fa-circle',2,'Y',NULL),
(72,'Kelas','kelas','far fa-circle',4,'Y',8),
(73,'Nasabah','nasabah','far fa-circle',4,'Y',9),
(74,'Debit','transaksi_debit','far fa-circle',8,'Y',1),
(75,'Kedit','transaksi_kredit','far fa-circle',8,'Y',2),
(76,'Setting','setting','far fa-circle',4,'Y',3);

/*Table structure for table `tbl_transaksi_debit` */

DROP TABLE IF EXISTS `tbl_transaksi_debit`;

CREATE TABLE `tbl_transaksi_debit` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tanggal` datetime NOT NULL,
  `nis` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_nasabah` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominal_pengambilan` decimal(15,2) NOT NULL,
  `potongan` decimal(15,2) NOT NULL,
  `total_diterima` decimal(15,2) NOT NULL,
  `saldo_akhir` decimal(15,2) NOT NULL,
  `user_input` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `tbl_transaksi_debit` */

insert  into `tbl_transaksi_debit`(`id`,`tanggal`,`nis`,`nama_nasabah`,`nominal_pengambilan`,`potongan`,`total_diterima`,`saldo_akhir`,`user_input`,`created_at`) values 
(1,'2025-10-05 04:54:34','2025003','Budi Santoso',10000.00,200.00,9800.00,90000.00,1,'2025-10-05 04:54:34'),
(2,'2025-10-05 05:11:15','2025002','Siti Nurhaliza',30000.00,600.00,29400.00,75000.00,1,'2025-10-05 05:11:15');

/*Table structure for table `tbl_transaksi_kredit` */

DROP TABLE IF EXISTS `tbl_transaksi_kredit`;

CREATE TABLE `tbl_transaksi_kredit` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tanggal` datetime NOT NULL,
  `nis` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_nasabah` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominal_menabung` decimal(15,2) NOT NULL,
  `saldo_akhir` decimal(15,2) NOT NULL,
  `user_input` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `tbl_transaksi_kredit` */

insert  into `tbl_transaksi_kredit`(`id`,`tanggal`,`nis`,`nama_nasabah`,`nominal_menabung`,`saldo_akhir`,`user_input`,`created_at`) values 
(3,'2025-10-05 05:09:40','2025002','Siti Nurhaliza',20000.00,95000.00,1,'2025-10-05 05:09:40'),
(4,'2025-10-05 05:09:55','2025002','Siti Nurhaliza',10000.00,105000.00,1,'2025-10-05 05:09:55'),
(5,'2025-10-05 21:17:08','2025003','Budi Santoso',20000.00,110000.00,1,'2025-10-05 21:17:08'),
(6,'2025-10-05 21:26:13','87654','Isto',300000.00,300000.00,1,'2025-10-05 21:26:13');

/*Table structure for table `tbl_user` */

DROP TABLE IF EXISTS `tbl_user`;

CREATE TABLE `tbl_user` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `username` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `full_name` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `id_level` int DEFAULT NULL,
  `image` varchar(500) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `nohp` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `is_active` enum('Y','N') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT 'Y',
  PRIMARY KEY (`id_user`),
  KEY `id_level` (`id_level`),
  CONSTRAINT `tbl_user_ibfk_1` FOREIGN KEY (`id_level`) REFERENCES `tbl_userlevel` (`id_level`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*Data for the table `tbl_user` */

insert  into `tbl_user`(`id_user`,`username`,`full_name`,`password`,`id_level`,`image`,`nohp`,`email`,`is_active`) values 
(1,'admin','Administrator','$2y$05$wfN9wbaVTYHXgOl9qEDgK.MFCWaJro5siDjBdN/WvuGUd8tOOaVxG',1,'admin.jpg','08129837323','admin11@gmail.com','Y');

/*Table structure for table `tbl_userlevel` */

DROP TABLE IF EXISTS `tbl_userlevel`;

CREATE TABLE `tbl_userlevel` (
  `id_level` int NOT NULL AUTO_INCREMENT,
  `nama_level` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  PRIMARY KEY (`id_level`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*Data for the table `tbl_userlevel` */

insert  into `tbl_userlevel`(`id_level`,`nama_level`) values 
(1,'Administrator');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
