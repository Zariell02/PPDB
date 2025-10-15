SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

SET AUTOCOMMIT = 0;

START TRANSACTION;

SET time_zone = "+00:00";

-- Table structure for table `admin`
CREATE TABLE `admin` (
    `adminid` INT NOT NULL AUTO_INCREMENT,
    `adminemail` VARCHAR(50) NOT NULL,
    `adminpassword` VARCHAR(255) NOT NULL,  -- Hash the password
    PRIMARY KEY (`adminid`),
    UNIQUE KEY `adminemail` (`adminemail`)  -- Ensure unique email
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `admin`
INSERT INTO `admin` (`adminemail`, `adminpassword`) VALUES
('admin@richard.id', 'admin');

-- Table structure for table `user`
CREATE TABLE `user` (
    `userid` INT NOT NULL AUTO_INCREMENT,
    `useremail` VARCHAR(50) NOT NULL,
    `userpassword` VARCHAR(255) NOT NULL,  -- Hash the password
    `tgldaftar` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`userid`),
    UNIQUE KEY `useremail` (`useremail`)  -- Ensure unique email
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `user`
INSERT INTO `user` (`useremail`, `userpassword`, `tgldaftar`) VALUES
('guest@richard.id', 'guest', '2020-08-12 02:22:41'),
('me@richard.id', 'guest', '2020-08-12 02:22:41');

-- Table structure for table `data_peserta`
CREATE TABLE `data_peserta` (
    `userdataid` INT NOT NULL AUTO_INCREMENT,
    `userid` INT NOT NULL,
    `nik` VARCHAR(16) NOT NULL,
    `nama_lengkap` VARCHAR(100) NOT NULL,
    `nama_panggilan` VARCHAR(100) NOT NULL,
    `tempat_lahir` VARCHAR(100) NOT NULL,
    `tanggal_lahir` DATE NOT NULL,
    `jenis_kelamin` VARCHAR(20) NOT NULL,
    `agama` VARCHAR(50) NOT NULL,
    `anak_ke` INT NOT NULL,
    `jumlah_saudara` INT NOT NULL,
    `status_keluarga` VARCHAR(100) NOT NULL,
    `alamat` TEXT NOT NULL,
    `nik_ayah` VARCHAR(16) NOT NULL,
    `nama_ayah` VARCHAR(100) NOT NULL,
    `tempat_lahir_ayah` VARCHAR(100) NOT NULL,
    `tanggal_lahir_ayah` DATE NOT NULL,
    `agama_ayah` VARCHAR(50) NOT NULL,
    `pekerjaan_ayah` VARCHAR(100) NOT NULL,
    `pendidikan_ayah` VARCHAR(100) NOT NULL,
    `alamat_ayah` TEXT NOT NULL,
    `no_telepon_ayah` VARCHAR(15) NOT NULL,
    `nik_ibu` VARCHAR(16) NOT NULL,
    `nama_ibu` VARCHAR(100) NOT NULL,
    `tempat_lahir_ibu` VARCHAR(100) NOT NULL,
    `tanggal_lahir_ibu` DATE NOT NULL,
    `agama_ibu` VARCHAR(50) NOT NULL,
    `pekerjaan_ibu` VARCHAR(100) NOT NULL,
    `pendidikan_ibu` VARCHAR(100) NOT NULL,
    `alamat_ibu` TEXT NOT NULL,
    `no_telepon_ibu` VARCHAR(15) NOT NULL,
    `status` VARCHAR(30) NOT NULL DEFAULT 'Unverified',
    `tglkonfirmasi` DATE DEFAULT NULL,
    PRIMARY KEY (`userdataid`),
    FOREIGN KEY (`userid`) REFERENCES `user`(`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `data_peserta`
INSERT INTO `data_peserta` (
    `userid`,
    `nik`,
    `nama_lengkap`,
    `nama_panggilan`,
    `tempat_lahir`,
    `tanggal_lahir`,
    `jenis_kelamin`,
    `agama`,
    `anak_ke`,
    `jumlah_saudara`,
    `status_keluarga`,
    `alamat`,
    `nik_ayah`,
    `nama_ayah`,
    `tempat_lahir_ayah`,
    `tanggal_lahir_ayah`,
    `agama_ayah`,
    `pekerjaan_ayah`,
    `pendidikan_ayah`,
    `alamat_ayah`,
    `no_telepon_ayah`,
    `nik_ibu`,
    `nama_ibu`,
    `tempat_lahir_ibu`,
    `tanggal_lahir_ibu`,
    `agama_ibu`,
    `pekerjaan_ibu`,
    `pendidikan_ibu`,
    `alamat_ibu`,
    `no_telepon_ibu`,
    `status`,
    `tglkonfirmasi`
) VALUES (
    1,
    '00058572552341244',
    'Ahmad Rudiansyah',
    'Rudi',
    'Jakarta',
    '2005-08-15',
    'Laki-laki',
    'Islam',
    1,
    2,
    'Anak Kandung',
    'Jl. Merdeka No. 123, Jakarta',
    '00024883462758734',
    'Budi Santoso',
    'Jakarta',
    '1975-01-10',
    'Islam',
    'Pegawai Negeri',
    'S1',
    'Jl. Merdeka No. 123, Jakarta',
    '08123456789',
    '000285623529947528',
    'Siti Aminah',
    'Bandung',
    '1978-05-12',
    'Islam',
    'Ibu Rumah Tangga',
    'SMA',
    'Jl. Merdeka No. 123, Jakarta',
    '08198765432',
    'Verified',
    '2024-06-08'
);

COMMIT;
