-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : jeu. 16 avr. 2026 à 06:54
-- Version du serveur : 8.4.7
-- Version de PHP : 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `novacore`
--
CREATE DATABASE IF NOT EXISTS `novacore` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `novacore`;

DELIMITER $$
--
-- Fonctions
--
DROP FUNCTION IF EXISTS `howmanybooks`$$
CREATE DEFINER=`root`@`localhost` FUNCTION `howmanybooks` (`Id_user` INT, `id_art` INT) RETURNS INT  BEGIN
DECLARE v_quantite INT DEFAULT 0;
SELECT qte INTO v_quantite
    FROM panier
    WHERE ID_UTILISATEUR = Id_user 
      AND ID_ARTICLE = id_art
      LIMIT 1;
      
    IF v_quantite IS NULL THEN
        RETURN 0;
    ELSE
        RETURN v_quantite;
    END IF;

END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `article`
--

DROP TABLE IF EXISTS `article`;
CREATE TABLE IF NOT EXISTS `article` (
  `ID_ARTICLE` int NOT NULL AUTO_INCREMENT,
  `Nom` varchar(50) NOT NULL,
  `Description` text NOT NULL,
  `Modele` varchar(50) NOT NULL,
  `Prix` decimal(15,3) NOT NULL,
  `Reference` varchar(50) NOT NULL,
  `Configuration` text NOT NULL,
  `ID_MARQUE` int NOT NULL,
  PRIMARY KEY (`ID_ARTICLE`),
  KEY `Article_Marque_FK` (`ID_MARQUE`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `article`
--

INSERT INTO `article` (`ID_ARTICLE`, `Nom`, `Description`, `Modele`, `Prix`, `Reference`, `Configuration`, `ID_MARQUE`) VALUES
(1, 'PC Work BRONZE Pro', 'La plupart des composants de ce PC peuvent être remplacés pour gagner en puissance ou en capacité de stockage et ainsi prolonger sa durée de vie.', 'BRONZE', 549.000, 'dsgliusld8s6d', 'Intel Core i5-12400 (3.3 GHz)\r\nSocket 1700 - Hexa Core - Cache 18 Mo - Alder Lake - Ventirad inclus\r\nCarte mère\r\nGIGABYTE H610M S2H V3 DDR4\r\nMicro ATX - USB 3.0 - M.2 PCIe 3.0\r\nMémoire\r\nDDR4 Corsair Vengeance LPX Noir - 16 Go (2 x 8 Go) 3200 MHz - CAS 16\r\nPC-25600 - Low-Pr', 8),
(2, 'Mac Mini', 'Maintenant doté de la puce M4 ou M4 Pro, le Mac mini livre des performances hors normes et des capacités d’IA inédites. Les deux puces intègrent le cœur de CPU le plus rapide au monde, ce qui vous garantit vitesse et fluidité. La puissance du GPU avec gurante.', 'Mini M4 Pro - 24 Go - 512 Go', 1650.000, 'MCX44FN/A', 'Dimensions\r\n12.7 x 12.7 x 5 cm\r\nPoids\r\n0.73 Kg\r\nProcesseur\r\nApple M4 Pro :\r\n\r\nCPU 12 cœurs avec 8 cœurs de perfor­mance et 4 cœurs à haute effica­cité éner­gétique\r\nGPU 16 cœurs\r\nRay tracing à accélération matérielle\r\nN', 5),
(3, ' 579.99 € EN STOCK Voir la dispo dans le store ASU', 'PERFORMANCES LIBÉRÉES\r\n\r\nAvec les processeurs Intel® Core ™ de 11e génération déverrouillés et les cartes graphiques séparées à double slot, vous pouvez vivre des parties bourrées d’action qui redéfiniront votre gameplay.\r\n', 'NUC11BTMi70002', 579.000, 'NUC11BTMi70002', 'Liste produits connexes :\r\nPC de bureau avec processeur i7 | PC sans OS\r\n', 7),
(4, ' 519.99 € dont ECO part: 0.72 € EN STOCK Voir la d', 'N PC COMPACT POUR TOUTES VOS TÂCHES\r\n \r\nLe Petit F2-N10016-N05 se distingue par sa polyvalence et sa compacité. Que ce soit dans un bureau ou un salon, il s\'intègre discrètement grâce à son format ultra-compact.\r\nimale.', 'N10016-N05', 520.000, 'P2-N10016-N05', 'Références connexes :\r\nApple iMac M4 (2024) 24\" - 16 Go - 256 Go - Orange | Apple Mac Mini M4 - 32 Go - 2 To | Altyk Le Petit PC Famille (F2-N10016-N05-2) | Apple iMac M4 (2024) 24\" - 32 Go - 2 To - Argent | Apple iMac M4 (20', 6),
(5, 'ASUS M3702WFAK-WA025W', 'DES VISUELS BRILLANTS\r\n \r\nL\'ASUS M3702WFA est incroyablement compact et léger, avec un écran NanoEdge à cadre fin. Cet écran large de 27 pouces offre des a', 'M3702WFAK-WA025W', 900.000, 'M3702WFAK-WA025W', 'Liste produits connexes :\r\nPC Tout en un (All-in-One) | PC de bureau avec processeur | PC de bureau RAM 8 Go | ', 7),
(6, 'MSI MPG Trident AS ', 'INTEL CORE 14ÈME GÉNÉRATION\r\n \r\nLe processeur Intel® Core™ i5 est équipé de 6 cœurs Performances (P-cores) et de 4 cœurs Efficiency (E-cores) qui peuvent aider à répondre de manière simultanée aux b', '14NUD5-650EU', 1500.000, '14NUD5-650EU', 'Liste produits connexes :\r\nPC Tour Gamer | PC de bureau avec processeur i5 | PC de bureau RAM 16 Go | PC de bureau stockage 1 To | PC de bureau ', 2),
(7, 'MSI Cubi NUC', 'CONÇU POUR LES UTILISATEURS PROFESSIONNELS\r\n \r\nLe Cubi NUC est équipé d\'un processeur Intel® Core™ 3 100U à 6 cœurs et 8 threads qui offre des performances plus rapides et ', 'Cubi NUC', 790.000, '1M-003EU', 'Liste produits connexes :\r\nPC de bureau RAM 8 Go | PC de bureau stockage 256 Go | PC de bureau Disque SSD\r\nRéférences connexes :\r\nASUS ROG NUC RNUC14SRKU9189A2I | Asus ROG A', 2),
(8, 'MSI MAG Infinite S3', 'INTEL 14ÈME GÉNÉRATION\r\n \r\nLe processeur Intel® Core™ I5-14400F est équipé de 6 cœurs Performances (P-cores) e', '14NUD5-1433EU', 1500.000, '14NUD5', 'Liste produits connexes :\r\nPC Tour Gamer | PC de bureau avec processeur i5 | PC de bureau RAM 16 Go | ', 2),
(10, 'Apple iMac M4', 'INCROYABLE. AVANCÉE.\r\n\r\nApple Intelligence est capable de réviser vos écrits, d’en proposer diffé­rentes v', 'M4', 1750.000, 'REF M58', 'Processeur\r\nPuce Apple M4\r\n\r\nCPU 10 cœurs avec 4 cœurs de perfor­mance et 6 cœurs à haute effica­cité énergétique\r\nGPU 10 cœurs\r\n', 5);

-- --------------------------------------------------------

--
-- Structure de la table `marque`
--

DROP TABLE IF EXISTS `marque`;
CREATE TABLE IF NOT EXISTS `marque` (
  `ID_MARQUE` int NOT NULL AUTO_INCREMENT,
  `Nom` varchar(50) NOT NULL,
  PRIMARY KEY (`ID_MARQUE`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `marque`
--

INSERT INTO `marque` (`ID_MARQUE`, `Nom`) VALUES
(1, 'HP'),
(2, 'MSI'),
(3, 'ACER'),
(4, 'Lenovo'),
(5, 'APPLE'),
(6, 'SAMSUNG'),
(7, 'ASUS'),
(8, 'DELL');

-- --------------------------------------------------------

--
-- Structure de la table `panier`
--

DROP TABLE IF EXISTS `panier`;
CREATE TABLE IF NOT EXISTS `panier` (
  `ID_PANIER` int NOT NULL AUTO_INCREMENT,
  `QTE` int NOT NULL,
  `ID_UTILISATEUR` int DEFAULT NULL,
  `ID_ARTICLE` int DEFAULT NULL,
  PRIMARY KEY (`ID_PANIER`),
  KEY `Panier_Utilisateurs_FK` (`ID_UTILISATEUR`),
  KEY `Panier_Article0_FK` (`ID_ARTICLE`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `panier`
--

INSERT INTO `panier` (`ID_PANIER`, `QTE`, `ID_UTILISATEUR`, `ID_ARTICLE`) VALUES
(1, 1, 2, 7),
(2, 4, 2, 6),
(3, 4, 1, 10),
(4, 1, 1, 8),
(6, 18, 2, 10);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `ID_UTILISATEUR` int NOT NULL AUTO_INCREMENT,
  `Login` varchar(50) NOT NULL,
  `MDP` varchar(100) NOT NULL,
  `Prenom` varchar(50) NOT NULL,
  `Nom` varchar(50) NOT NULL,
  PRIMARY KEY (`ID_UTILISATEUR`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`ID_UTILISATEUR`, `Login`, `MDP`, `Prenom`, `Nom`) VALUES
(1, 'admin', '$2y$10$bBGT5005IamPFysy645sCe.X64HYa1F5.9tyn0/ya0GhTNyW1scvG', 'Gerard', 'Menvu'),
(2, 'tom', '$2y$10$oC955ParO.D8LfEwc29Mg.fEIVMP.W88e9KgKacmLrdkUDSeHJNQa', 'tom', 'pouce');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `article`
--
ALTER TABLE `article`
  ADD CONSTRAINT `Article_Marque_FK` FOREIGN KEY (`ID_MARQUE`) REFERENCES `marque` (`ID_MARQUE`);

--
-- Contraintes pour la table `panier`
--
ALTER TABLE `panier`
  ADD CONSTRAINT `Panier_Article0_FK` FOREIGN KEY (`ID_ARTICLE`) REFERENCES `article` (`ID_ARTICLE`),
  ADD CONSTRAINT `Panier_Utilisateurs_FK` FOREIGN KEY (`ID_UTILISATEUR`) REFERENCES `utilisateurs` (`ID_UTILISATEUR`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
