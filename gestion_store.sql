-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jun 08, 2026 at 10:07 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gestion_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(255) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `motpasse` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `nom`, `email`, `motpasse`, `role`) VALUES
(8, 'YASSINE', 'elarissyassine1@gmail.com', '$2y$10$2KkuECiGR4ql9cTE0L6nf.SiLYqaBIG8BDo0BLqYe5yDdf1E2suYG', 'Admin'),
(9, 'YASSINE2', 'elarissyassine2@gmail.com', '$2y$10$x7AfqIswNYaGZXeanFD2yubDfNbnZqtgXL84yeeVhr8FmQ4vKlLVi', 'Utilisateur'),
(10, 'YASSINE', 'elarissyassine3@gmail.com', '$2y$10$IU26gYitlspWkxaKWzClTO3Cgv70GdSKALcOeuzyOAdzgMQeC1x.S', 'Admin');

-- --------------------------------------------------------

--
-- Table structure for table `produit`
--

CREATE TABLE `produit` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prix_achat` int(11) NOT NULL,
  `prix_vente` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `categorie` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produit`
--

INSERT INTO `produit` (`id`, `nom`, `prix_achat`, `prix_vente`, `quantite`, `categorie`, `image`) VALUES
(3, 'AAA', 123, 32, 32, 'Ordinateur', ''),
(4, 'dsjksdkg', 324, 324, 324, 'Vêtements', ''),
(5, 'QQQQ', 23, 23, 23, 'Vêtements', ''),
(6, 'PPPPPPPP', 0, 0, 1111111, 'Ordinateur', ''),
(7, 'wwwwwww', 33, 33, 33, 'Vêtements', ''),
(8, 'SURVETE NIKE', 32, 324, 234, 'Ordinateur', ''),
(9, 'TELEPHONE', 34, 765, 56, 'Ordinateur', ''),
(10, 'PC', 54, 80, 2, 'informatique', ''),
(11, 'NEW', 34432, 43234432, 34, 'Cosmétique', 'Uploads/42a281e1-283b-4b79-bfa2-b69a4a58e1c6.png'),
(12, 'PC2', 3000, 5000, 23, 'Alimentaire', 'Uploads/Screenshot from 2026-06-03 21-46-50.png'),
(13, 'PC3', 213123, 123, 123, 'Vêtements', 'Uploads/Screenshot from 2026-06-03 21-46-50.png'),
(14, 'WER', 234234, 2342, 3424, 'Vêtements', 'Uploads/Screenshot from 2026-06-03 21-46-17.png'),
(15, 'DSFS', 3452345, 534, 234534, 'Vêtements', 'Uploads/1780885666_Screenshot from 2026-06-03 21-46-50.png'),
(16, 'ASDASD', 324, 23424, 342, 'Cosmétique', 'Uploads/1780886077_Screenshot from 2026-06-03 21-46-50.png'),
(17, 'NEW USER', 2342, 2342, 234, 'Électronique', '../../Uploads/1780886411_Screenshot from 2026-06-03 21-46-50.png'),
(18, 'ASAS', 34, 234, 342, 'Électronique', '/opt/lampp/htdocs/PHP/PROJECT PHP CONTROL/controllers/ProductControllerUploads/');

-- --------------------------------------------------------

--
-- Table structure for table `Vente`
--

CREATE TABLE `Vente` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `produit` varchar(255) NOT NULL,
  `client` varchar(255) NOT NULL,
  `quantite` int(11) NOT NULL,
  `prix_vente` int(11) NOT NULL,
  `statut` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Vente`
--

INSERT INTO `Vente` (`id`, `date`, `produit`, `client`, `quantite`, `prix_vente`, `statut`) VALUES
(1, '2026-06-03', 'Vêtements', '2ewr', 123, 2123, 'En attente'),
(2, '2026-06-03', 'Électronique', '2132132sdasdasd', 321, 312, 'Payée'),
(4, '2026-06-04', '5', '2132132sdasdasd', 234, 23, 'Payée'),
(5, '2026-06-04', '6', 'werqr', 234, 234, 'En attente'),
(6, '2026-06-04', '7', '23werwr', 2344, 2345, 'En attente'),
(7, '2026-06-04', '8', 'ertet', 324, 324, 'En attente'),
(8, '2026-06-04', '4', 'ertet', 23, 324, 'En attente'),
(9, '2026-06-04', 'wwwwwww', '312', 12, 33, 'Payée'),
(10, '2026-06-04', 'QQQQ', 'AAAAAA', 3, 2, 'Payée'),
(11, '2026-06-04', 'wwwwwww', '2ewr', 653, 33, 'En attente'),
(12, '2026-06-05', 'wwwwwww', 'ertet', 5675, 33, 'Payée'),
(13, '2026-01-05', 'PC Portable', 'Ahmed', 1, 6500, 'Payée'),
(14, '2026-01-08', 'Clavier', 'Sara', 2, 250, 'Payée'),
(15, '2026-01-12', 'Souris', 'Youssef', 3, 120, 'Payée'),
(16, '2026-01-18', 'Écran', 'Khalid', 1, 1800, 'Payée'),
(17, '2026-02-03', 'PC Portable', 'Amine', 1, 6700, 'Payée'),
(18, '2026-02-06', 'Chaise Bureau', 'Salma', 2, 450, 'Payée'),
(19, '2026-02-10', 'Clavier', 'Hassan', 1, 250, 'Payée'),
(20, '2026-02-15', 'Souris', 'Nadia', 2, 120, 'Payée'),
(21, '2026-03-02', 'PC Gamer', 'Omar', 1, 9500, 'Payée'),
(22, '2026-03-05', 'Écran', 'Yassine', 2, 1800, 'Payée'),
(23, '2026-03-09', 'Clavier', 'Amina', 3, 250, 'Payée'),
(24, '2026-03-14', 'Souris', 'Karim', 4, 120, 'Payée'),
(25, '2026-04-01', 'PC Portable', 'Hamza', 1, 6500, 'Payée'),
(26, '2026-04-04', 'Écran', 'Imane', 1, 1800, 'Payée'),
(27, '2026-04-08', 'Casque', 'Ayoub', 2, 350, 'Payée'),
(28, '2026-04-15', 'Clavier', 'Souad', 2, 250, 'Payée'),
(29, '2026-05-03', 'PC Gamer', 'Rachid', 1, 9800, 'Payée'),
(30, '2026-05-06', 'Souris', 'Samir', 5, 120, 'Payée'),
(31, '2026-05-10', 'Écran', 'Meryem', 2, 1800, 'Payée'),
(32, '2026-05-18', 'Casque', 'Anas', 3, 350, 'Payée'),
(33, '2026-06-02', 'PC Portable', 'Salim', 1, 6700, 'Payée'),
(34, '2026-06-05', 'Clavier', 'Fatima', 4, 250, 'Payée'),
(35, '2026-06-11', 'Souris', 'Othmane', 6, 120, 'Payée'),
(36, '2026-06-19', 'Écran', 'Yahya', 2, 1800, 'Payée'),
(37, '2026-07-04', 'PC Gamer', 'Kamal', 1, 9900, 'Payée'),
(38, '2026-07-08', 'Casque', 'Nour', 4, 350, 'Payée'),
(39, '2026-07-12', 'Clavier', 'Adil', 3, 250, 'Payée'),
(40, '2026-07-20', 'Souris', 'Rim', 5, 120, 'Payée'),
(41, '2026-08-03', 'PC Portable', 'Mehdi', 1, 6600, 'Payée'),
(42, '2026-08-07', 'Écran', 'Yasmine', 3, 1800, 'Payée'),
(43, '2026-08-13', 'Casque', 'Walid', 2, 350, 'Payée'),
(44, '2026-08-21', 'Clavier', 'Hicham', 5, 250, 'Payée'),
(45, '2026-09-02', 'PC Gamer', 'Oumaima', 1, 10000, 'Payée'),
(46, '2026-09-05', 'Souris', 'Tarik', 7, 120, 'Payée'),
(47, '2026-09-09', 'Écran', 'Zakaria', 2, 1800, 'Payée'),
(48, '2026-09-15', 'Casque', 'Ilham', 3, 350, 'Payée'),
(49, '2026-10-01', 'PC Portable', 'Nabil', 1, 6800, 'Payée'),
(50, '2026-10-06', 'Clavier', 'Sanaa', 4, 250, 'Payée'),
(51, '2026-10-11', 'Souris', 'Reda', 5, 120, 'Payée'),
(52, '2026-10-18', 'Écran', 'Mohamed', 2, 1800, 'Payée'),
(53, '2026-11-03', 'PC Gamer', 'Asmae', 1, 10200, 'Payée'),
(54, '2026-11-07', 'Casque', 'Younes', 4, 350, 'Payée'),
(55, '2026-11-12', 'Clavier', 'Hafsa', 3, 250, 'Payée'),
(56, '2026-11-19', 'Souris', 'Bilal', 6, 120, 'Payée'),
(57, '2026-12-02', 'PC Portable', 'Soufiane', 1, 6900, 'Payée'),
(58, '2026-12-05', 'Écran', 'Kenza', 3, 1800, 'Payée'),
(59, '2026-12-10', 'Casque', 'Marouane', 5, 350, 'Payée'),
(60, '2026-12-15', 'Clavier', 'Aya', 4, 250, 'Payée'),
(61, '2026-12-20', 'Souris', 'Ismail', 8, 120, 'Payée'),
(62, '2026-12-28', 'PC Gamer', 'Rania', 1, 10500, 'Payée'),
(63, '2026-06-08', 'PC', 'AAAAAA', 43, 80, 'En attente');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `produit`
--
ALTER TABLE `produit`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `Vente`
--
ALTER TABLE `Vente`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `produit`
--
ALTER TABLE `produit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `Vente`
--
ALTER TABLE `Vente`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
