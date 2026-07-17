-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : ven. 17 juil. 2026 à 14:40
-- Version du serveur : 10.4.28-MariaDB
-- Version de PHP : 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `bridge_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

CREATE TABLE `categorie` (
  `id_categorie` int(10) UNSIGNED NOT NULL,
  `nom` varchar(100) NOT NULL,
  `icone` varchar(100) NOT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`id_categorie`, `nom`, `icone`, `actif`, `date_creation`) VALUES
(1, 'Électronique', 'bi-cpu', 1, '2026-07-16 21:59:34'),
(2, 'Téléphonie', 'bi-phone', 1, '2026-07-16 21:59:34'),
(3, 'Informatique', 'bi-laptop', 1, '2026-07-16 21:59:34'),
(4, 'Électroménager', 'bi-house-gear', 1, '2026-07-16 21:59:34'),
(5, 'Maison & Décoration', 'bi-house', 1, '2026-07-16 21:59:34'),
(6, 'Mode & Vêtements', 'bi-bag', 1, '2026-07-16 21:59:34'),
(7, 'Beauté & Cosmétique', 'bi-stars', 1, '2026-07-16 21:59:34'),
(8, 'Accessoires', 'bi-handbag', 1, '2026-07-16 21:59:34'),
(9, 'Automobile', 'bi-car-front', 1, '2026-07-16 21:59:34'),
(10, 'Pièces automobiles', 'bi-gear', 1, '2026-07-16 21:59:34'),
(11, 'Machines industrielles', 'bi-gear-wide-connected', 1, '2026-07-16 21:59:34'),
(12, 'Outillage', 'bi-tools', 1, '2026-07-16 21:59:34'),
(13, 'Construction & BTP', 'bi-building', 1, '2026-07-16 21:59:34'),
(14, 'Équipements professionnels', 'bi-briefcase', 1, '2026-07-16 21:59:34'),
(15, 'Sport & Loisirs', 'bi-trophy', 1, '2026-07-16 21:59:34'),
(16, 'Jouets & Enfants', 'bi-balloon', 1, '2026-07-16 21:59:34'),
(17, 'Santé & Médical', 'bi-heart-pulse', 1, '2026-07-16 21:59:34'),
(18, 'Agriculture', 'bi-tree', 1, '2026-07-16 21:59:34'),
(19, 'Énergie solaire', 'bi-sun', 1, '2026-07-16 21:59:34'),
(20, 'Autres', 'bi-box', 1, '2026-07-16 21:59:34');

-- --------------------------------------------------------

--
-- Structure de la table `commande`
--

CREATE TABLE `commande` (
  `id_commande` int(10) UNSIGNED NOT NULL,
  `date_commande` datetime NOT NULL DEFAULT current_timestamp(),
  `prix_total_usd` decimal(12,2) NOT NULL,
  `taux_applique` decimal(15,4) NOT NULL DEFAULT 1.0000,
  `montant_total_local` decimal(15,2) NOT NULL,
  `devise_affichage` varchar(10) NOT NULL,
  `statut` enum('VALIDEE','ACHETEE','EXPEDIEE','EN_TRANSIT','ARRIVEE','LIVREE','ANNULEE') NOT NULL DEFAULT 'VALIDEE',
  `id_devis` int(10) UNSIGNED NOT NULL
) ;

-- --------------------------------------------------------

--
-- Structure de la table `devis`
--

CREATE TABLE `devis` (
  `id_devis` int(10) UNSIGNED NOT NULL,
  `date_devis` datetime NOT NULL DEFAULT current_timestamp(),
  `montant_produits_usd` decimal(12,2) NOT NULL DEFAULT 0.00,
  `frais_expedition_usd` decimal(12,2) NOT NULL DEFAULT 0.00,
  `commission_usd` decimal(12,2) NOT NULL DEFAULT 0.00,
  `taux_conversion` decimal(15,4) NOT NULL,
  `montant_total_usd` decimal(12,2) NOT NULL DEFAULT 0.00,
  `montant_total_local` decimal(15,2) NOT NULL DEFAULT 0.00,
  `devise_affichage` varchar(10) NOT NULL,
  `statut` enum('EN_ATTENTE','VALIDE','REFUSE','PAYE','ANNULE') NOT NULL DEFAULT 'EN_ATTENTE',
  `id_client` int(10) UNSIGNED NOT NULL,
  `id_proxy` int(10) UNSIGNED DEFAULT NULL,
  `date_traitement` datetime DEFAULT NULL,
  `motif_refus` varchar(255) DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Structure de la table `facture`
--

CREATE TABLE `facture` (
  `id_facture` int(10) UNSIGNED NOT NULL,
  `date_emission` datetime NOT NULL DEFAULT current_timestamp(),
  `montant_total_usd` decimal(12,2) NOT NULL,
  `montant_total_local` decimal(15,2) NOT NULL,
  `frais_logistique_usd` decimal(12,2) NOT NULL DEFAULT 0.00,
  `devise_affichage` varchar(10) NOT NULL,
  `fichier_pdf` varchar(255) DEFAULT NULL,
  `id_commande` int(10) UNSIGNED NOT NULL
) ;

-- --------------------------------------------------------

--
-- Structure de la table `ligne_commande`
--

CREATE TABLE `ligne_commande` (
  `id_commande` int(10) UNSIGNED NOT NULL,
  `id_produit` int(10) UNSIGNED NOT NULL,
  `quantite` int(10) UNSIGNED NOT NULL,
  `prix_unitaire_usd` decimal(12,2) NOT NULL,
  `sous_total_usd` decimal(12,2) GENERATED ALWAYS AS (`quantite` * `prix_unitaire_usd`) STORED
) ;

-- --------------------------------------------------------

--
-- Structure de la table `ligne_devis`
--

CREATE TABLE `ligne_devis` (
  `id_devis` int(10) UNSIGNED NOT NULL,
  `id_produit` int(10) UNSIGNED NOT NULL,
  `quantite` int(10) UNSIGNED NOT NULL,
  `prix_unitaire_usd` decimal(12,2) NOT NULL,
  `sous_total_usd` decimal(12,2) GENERATED ALWAYS AS (`quantite` * `prix_unitaire_usd`) STORED
) ;

-- --------------------------------------------------------

--
-- Structure de la table `ligne_panier`
--

CREATE TABLE `ligne_panier` (
  `id_panier` int(10) UNSIGNED NOT NULL,
  `id_produit` int(10) UNSIGNED NOT NULL,
  `quantite` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `prix_unitaire_usd` decimal(12,2) NOT NULL
) ;

-- --------------------------------------------------------

--
-- Structure de la table `marque`
--

CREATE TABLE `marque` (
  `id_marque` int(10) UNSIGNED NOT NULL,
  `nom` varchar(100) NOT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `marque`
--

INSERT INTO `marque` (`id_marque`, `nom`, `actif`, `date_creation`) VALUES
(1, 'Apple', 1, '2026-07-16 22:03:39'),
(2, 'Samsung', 1, '2026-07-16 22:03:39'),
(3, 'Xiaomi', 1, '2026-07-16 22:03:39'),
(4, 'Huawei', 1, '2026-07-16 22:03:39'),
(5, 'Oppo', 1, '2026-07-16 22:03:39'),
(6, 'Vivo', 1, '2026-07-16 22:03:39'),
(7, 'Realme', 1, '2026-07-16 22:03:39'),
(8, 'Lenovo', 1, '2026-07-16 22:03:39'),
(9, 'HP', 1, '2026-07-16 22:03:39'),
(10, 'Dell', 1, '2026-07-16 22:03:39'),
(11, 'Asus', 1, '2026-07-16 22:03:39'),
(12, 'Acer', 1, '2026-07-16 22:03:39'),
(13, 'MSI', 1, '2026-07-16 22:03:39'),
(14, 'Bosch', 1, '2026-07-16 22:03:39'),
(15, 'Makita', 1, '2026-07-16 22:03:39'),
(16, 'Caterpillar', 1, '2026-07-16 22:03:39'),
(17, 'Toyota', 1, '2026-07-16 22:03:39'),
(18, 'Honda', 1, '2026-07-16 22:03:39'),
(19, 'Hyundai', 1, '2026-07-16 22:03:39'),
(20, 'BYD', 1, '2026-07-16 22:03:39'),
(21, 'Tesla', 1, '2026-07-16 22:03:39'),
(22, 'LG', 1, '2026-07-16 22:03:39'),
(23, 'Sony', 1, '2026-07-16 22:03:39'),
(24, 'Philips', 1, '2026-07-16 22:03:39'),
(25, 'Haier', 1, '2026-07-16 22:03:39'),
(26, 'Midea', 1, '2026-07-16 22:03:39'),
(27, 'Hisense', 1, '2026-07-16 22:03:39'),
(28, 'Autres', 1, '2026-07-16 22:03:39');

-- --------------------------------------------------------

--
-- Structure de la table `paiement`
--

CREATE TABLE `paiement` (
  `id_paiement` int(10) UNSIGNED NOT NULL,
  `date_paiement` datetime NOT NULL DEFAULT current_timestamp(),
  `montant_total_usd` decimal(12,2) NOT NULL,
  `montant_total_local` decimal(15,2) NOT NULL,
  `frais_logistique_usd` decimal(12,2) NOT NULL DEFAULT 0.00,
  `devise_affichage` varchar(10) NOT NULL,
  `mode_paiement` enum('CARTE','VIREMENT','MOBILE_MONEY','SIMULATION') NOT NULL DEFAULT 'SIMULATION',
  `statut` enum('EN_ATTENTE','ACCEPTE','REFUSE') NOT NULL DEFAULT 'EN_ATTENTE',
  `reference_transaction` varchar(100) DEFAULT NULL,
  `id_devis` int(10) UNSIGNED NOT NULL,
  `id_commande` int(10) UNSIGNED DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Structure de la table `panier`
--

CREATE TABLE `panier` (
  `id_panier` int(10) UNSIGNED NOT NULL,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp(),
  `date_modification` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `id_client` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `panier`
--

INSERT INTO `panier` (`id_panier`, `date_creation`, `date_modification`, `id_client`) VALUES
(1, '2026-07-16 12:12:38', '2026-07-16 12:12:38', 1);

-- --------------------------------------------------------

--
-- Structure de la table `partenaire`
--

CREATE TABLE `partenaire` (
  `id_partenaire` int(10) UNSIGNED NOT NULL,
  `nom` varchar(150) NOT NULL,
  `type_partenaire` enum('LOGISTIQUE','LIVRAISON','PAIEMENT','FOURNISSEUR') NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `telephone` varchar(30) DEFAULT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `statut` enum('EN_ATTENTE','VALIDE','SUSPENDU') NOT NULL DEFAULT 'EN_ATTENTE',
  `date_creation` datetime NOT NULL DEFAULT current_timestamp(),
  `date_modification` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `produit`
--

CREATE TABLE `produit` (
  `id_produit` int(10) UNSIGNED NOT NULL,
  `nom` varchar(150) NOT NULL,
  `id_categorie` int(10) UNSIGNED NOT NULL,
  `id_marque` int(10) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `prix_base_usd` decimal(12,2) NOT NULL,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `disponibilite` tinyint(1) NOT NULL DEFAULT 1,
  `id_proxy` int(10) UNSIGNED NOT NULL,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp(),
  `date_modification` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Déchargement des données de la table `produit`
--

INSERT INTO `produit` (`id_produit`, `nom`, `id_categorie`, `id_marque`, `description`, `prix_base_usd`, `stock`, `image`, `disponibilite`, `id_proxy`, `date_creation`, `date_modification`) VALUES
(2, 'iphone 14 Pro', 2, 1, 'D\'occasion', 200.00, 3, '4f602218abcc133bab8a3a5c90dfe1de.webp', 1, 2, '2026-07-17 10:56:32', '2026-07-17 13:28:46'),
(3, 'Laptop Dell', 1, 10, 'Bonne qualité', 450.00, 3, '9b16ef3efa12887d517956a905f39eee.jpg', 1, 2, '2026-07-17 12:01:54', '2026-07-17 13:29:47'),
(4, 'Toyota C-HR', 9, 17, 'Bonne qualité', 10000.00, 4, 'ff10c68b71689c784a17a2a6b38631a0.jpg', 1, 2, '2026-07-17 13:35:08', '2026-07-17 13:37:33');

-- --------------------------------------------------------

--
-- Structure de la table `produit_image`
--

CREATE TABLE `produit_image` (
  `id_image` int(10) UNSIGNED NOT NULL,
  `id_produit` int(10) UNSIGNED NOT NULL,
  `nom_fichier` varchar(255) NOT NULL,
  `image_principale` tinyint(1) NOT NULL DEFAULT 0,
  `ordre_affichage` int(11) NOT NULL DEFAULT 0,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `produit_image`
--

INSERT INTO `produit_image` (`id_image`, `id_produit`, `nom_fichier`, `image_principale`, `ordre_affichage`, `date_creation`) VALUES
(1, 3, '918ff33ad133898120dd8ff746944b33.jpg', 0, 0, '2026-07-17 12:01:54'),
(2, 3, '9b16ef3efa12887d517956a905f39eee.jpg', 1, 1, '2026-07-17 12:01:54'),
(4, 4, '41303e1c57509ac7b1663d80dce83552.jpg', 0, 0, '2026-07-17 13:35:08'),
(5, 4, '2605d14c08b039c42d7798d3c8c1fa52.jpg', 0, 1, '2026-07-17 13:35:08'),
(6, 4, 'ff10c68b71689c784a17a2a6b38631a0.jpg', 1, 2, '2026-07-17 13:35:08');

-- --------------------------------------------------------

--
-- Structure de la table `suivi_logistique`
--

CREATE TABLE `suivi_logistique` (
  `id_suivi` int(10) UNSIGNED NOT NULL,
  `etape` enum('VALIDEE','ACHETEE','EXPEDIEE','EN_TRANSIT','ARRIVEE','LIVREE') NOT NULL,
  `date_mise_a_jour` datetime NOT NULL DEFAULT current_timestamp(),
  `localisation` varchar(255) DEFAULT NULL,
  `commentaire` varchar(255) DEFAULT NULL,
  `id_commande` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `tarif_destination`
--

CREATE TABLE `tarif_destination` (
  `id_tarif` int(10) UNSIGNED NOT NULL,
  `pays` varchar(100) NOT NULL,
  `devise_affichage` varchar(10) NOT NULL,
  `taux_usd_vers_devise` decimal(15,4) NOT NULL DEFAULT 1.0000,
  `frais_expedition_usd` decimal(12,2) NOT NULL DEFAULT 0.00,
  `pourcentage_commission` decimal(5,2) NOT NULL DEFAULT 0.00,
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp(),
  `date_mise_a_jour_taux` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Déchargement des données de la table `tarif_destination`
--

INSERT INTO `tarif_destination` (`id_tarif`, `pays`, `devise_affichage`, `taux_usd_vers_devise`, `frais_expedition_usd`, `pourcentage_commission`, `actif`, `date_creation`, `date_mise_a_jour_taux`) VALUES
(1, 'Maroc', 'MAD', 9.3257, 85.00, 8.50, 1, '2026-07-15 22:24:38', '2026-07-15 22:24:38'),
(2, 'RDC', 'CDF', 2304.0000, 80.00, 8.00, 1, '2026-07-15 22:24:38', '2026-07-15 22:24:38'),
(3, 'Congo', 'XAF', 573.7150, 75.00, 7.50, 1, '2026-07-15 22:24:38', '2026-07-15 22:24:38'),
(4, 'Cameroun', 'XAF', 573.7150, 70.00, 7.00, 1, '2026-07-15 22:24:38', '2026-07-15 22:24:38'),
(5, 'Sénégal', 'XOF', 573.8000, 72.00, 7.50, 1, '2026-07-15 22:24:38', '2026-07-15 22:24:38'),
(6, 'Togo', 'XOF', 573.8000, 68.00, 7.00, 1, '2026-07-15 22:24:38', '2026-07-15 22:24:38');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id_utilisateur` int(10) UNSIGNED NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telephone` varchar(30) DEFAULT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` enum('CLIENT','PROXY','ADMIN') NOT NULL,
  `statut_compte` enum('EN_ATTENTE','ACTIF','SUSPENDU') NOT NULL DEFAULT 'ACTIF',
  `id_tarif` int(10) UNSIGNED DEFAULT NULL,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp(),
  `date_modification` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id_utilisateur`, `nom`, `prenom`, `email`, `telephone`, `mot_de_passe`, `role`, `statut_compte`, `id_tarif`, `date_creation`, `date_modification`) VALUES
(1, 'Mohammed', 'Issa', 'shadkalambeau@gmail.com', '0649406423', '$2y$10$O8Qz36LN22LJ5UOqCLLTAOQyhHZ67kYE18jF7cywlaoBt72xTny12', 'CLIENT', 'ACTIF', 1, '2026-07-16 12:12:38', '2026-07-16 12:12:38'),
(2, 'Deucha', 'Mister', 'mamaatata80@gmail.com', '0649644023', '$2y$10$xAc2eo8lHosxCfoL1OvhV.YLI..wo0sg6xPOARes43eFihIyP72Gy', 'PROXY', 'ACTIF', NULL, '2026-07-16 12:25:02', '2026-07-17 01:47:54'),
(3, 'Admin', 'Bridge', 'admin@bridge.com', NULL, '$2y$10$l6KU42ruqhZPPux7Z7xSzeiHFiLeQeQUZuHBtsjnfzUGGtKK0XRMS', 'ADMIN', 'ACTIF', NULL, '2026-07-16 12:30:20', '2026-07-16 12:30:20');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`id_categorie`),
  ADD UNIQUE KEY `uq_categorie_nom` (`nom`);

--
-- Index pour la table `commande`
--
ALTER TABLE `commande`
  ADD PRIMARY KEY (`id_commande`),
  ADD UNIQUE KEY `uq_commande_devis` (`id_devis`),
  ADD KEY `idx_commande_statut` (`statut`);

--
-- Index pour la table `devis`
--
ALTER TABLE `devis`
  ADD PRIMARY KEY (`id_devis`),
  ADD KEY `idx_devis_client` (`id_client`),
  ADD KEY `idx_devis_proxy` (`id_proxy`),
  ADD KEY `idx_devis_statut` (`statut`);

--
-- Index pour la table `facture`
--
ALTER TABLE `facture`
  ADD PRIMARY KEY (`id_facture`),
  ADD UNIQUE KEY `uq_facture_commande` (`id_commande`);

--
-- Index pour la table `ligne_commande`
--
ALTER TABLE `ligne_commande`
  ADD PRIMARY KEY (`id_commande`,`id_produit`),
  ADD KEY `fk_ligne_commande_produit` (`id_produit`);

--
-- Index pour la table `ligne_devis`
--
ALTER TABLE `ligne_devis`
  ADD PRIMARY KEY (`id_devis`,`id_produit`),
  ADD KEY `fk_ligne_devis_produit` (`id_produit`);

--
-- Index pour la table `ligne_panier`
--
ALTER TABLE `ligne_panier`
  ADD PRIMARY KEY (`id_panier`,`id_produit`),
  ADD KEY `fk_ligne_panier_produit` (`id_produit`);

--
-- Index pour la table `marque`
--
ALTER TABLE `marque`
  ADD PRIMARY KEY (`id_marque`),
  ADD UNIQUE KEY `uq_marque_nom` (`nom`);

--
-- Index pour la table `paiement`
--
ALTER TABLE `paiement`
  ADD PRIMARY KEY (`id_paiement`),
  ADD UNIQUE KEY `uq_paiement_devis` (`id_devis`),
  ADD UNIQUE KEY `uq_paiement_commande` (`id_commande`),
  ADD UNIQUE KEY `uq_paiement_reference` (`reference_transaction`),
  ADD KEY `idx_paiement_statut` (`statut`),
  ADD KEY `idx_paiement_devis` (`id_devis`);

--
-- Index pour la table `panier`
--
ALTER TABLE `panier`
  ADD PRIMARY KEY (`id_panier`),
  ADD UNIQUE KEY `uq_panier_client` (`id_client`);

--
-- Index pour la table `partenaire`
--
ALTER TABLE `partenaire`
  ADD PRIMARY KEY (`id_partenaire`),
  ADD KEY `idx_partenaire_statut` (`statut`);

--
-- Index pour la table `produit`
--
ALTER TABLE `produit`
  ADD PRIMARY KEY (`id_produit`),
  ADD KEY `fk_produit_proxy` (`id_proxy`),
  ADD KEY `idx_produit_nom` (`nom`),
  ADD KEY `idx_produit_disponibilite` (`disponibilite`),
  ADD KEY `idx_produit_categorie` (`id_categorie`),
  ADD KEY `idx_produit_marque` (`id_marque`);

--
-- Index pour la table `produit_image`
--
ALTER TABLE `produit_image`
  ADD PRIMARY KEY (`id_image`),
  ADD KEY `idx_produit_image_produit` (`id_produit`);

--
-- Index pour la table `suivi_logistique`
--
ALTER TABLE `suivi_logistique`
  ADD PRIMARY KEY (`id_suivi`),
  ADD KEY `idx_suivi_commande_date` (`id_commande`,`date_mise_a_jour`);

--
-- Index pour la table `tarif_destination`
--
ALTER TABLE `tarif_destination`
  ADD PRIMARY KEY (`id_tarif`),
  ADD UNIQUE KEY `uq_tarif_destination_pays` (`pays`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id_utilisateur`),
  ADD UNIQUE KEY `uq_utilisateur_email` (`email`),
  ADD KEY `fk_utilisateur_tarif` (`id_tarif`),
  ADD KEY `idx_utilisateur_role` (`role`),
  ADD KEY `idx_utilisateur_statut` (`statut_compte`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `categorie`
--
ALTER TABLE `categorie`
  MODIFY `id_categorie` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `commande`
--
ALTER TABLE `commande`
  MODIFY `id_commande` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `devis`
--
ALTER TABLE `devis`
  MODIFY `id_devis` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `facture`
--
ALTER TABLE `facture`
  MODIFY `id_facture` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `marque`
--
ALTER TABLE `marque`
  MODIFY `id_marque` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT pour la table `paiement`
--
ALTER TABLE `paiement`
  MODIFY `id_paiement` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `panier`
--
ALTER TABLE `panier`
  MODIFY `id_panier` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `partenaire`
--
ALTER TABLE `partenaire`
  MODIFY `id_partenaire` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `produit`
--
ALTER TABLE `produit`
  MODIFY `id_produit` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `produit_image`
--
ALTER TABLE `produit_image`
  MODIFY `id_image` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `suivi_logistique`
--
ALTER TABLE `suivi_logistique`
  MODIFY `id_suivi` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `tarif_destination`
--
ALTER TABLE `tarif_destination`
  MODIFY `id_tarif` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id_utilisateur` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commande`
--
ALTER TABLE `commande`
  ADD CONSTRAINT `fk_commande_devis` FOREIGN KEY (`id_devis`) REFERENCES `devis` (`id_devis`) ON UPDATE CASCADE;

--
-- Contraintes pour la table `devis`
--
ALTER TABLE `devis`
  ADD CONSTRAINT `fk_devis_client` FOREIGN KEY (`id_client`) REFERENCES `utilisateur` (`id_utilisateur`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_devis_proxy` FOREIGN KEY (`id_proxy`) REFERENCES `utilisateur` (`id_utilisateur`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Contraintes pour la table `facture`
--
ALTER TABLE `facture`
  ADD CONSTRAINT `fk_facture_commande` FOREIGN KEY (`id_commande`) REFERENCES `commande` (`id_commande`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `ligne_commande`
--
ALTER TABLE `ligne_commande`
  ADD CONSTRAINT `fk_ligne_commande_commande` FOREIGN KEY (`id_commande`) REFERENCES `commande` (`id_commande`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ligne_commande_produit` FOREIGN KEY (`id_produit`) REFERENCES `produit` (`id_produit`) ON UPDATE CASCADE;

--
-- Contraintes pour la table `ligne_devis`
--
ALTER TABLE `ligne_devis`
  ADD CONSTRAINT `fk_ligne_devis_devis` FOREIGN KEY (`id_devis`) REFERENCES `devis` (`id_devis`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ligne_devis_produit` FOREIGN KEY (`id_produit`) REFERENCES `produit` (`id_produit`) ON UPDATE CASCADE;

--
-- Contraintes pour la table `ligne_panier`
--
ALTER TABLE `ligne_panier`
  ADD CONSTRAINT `fk_ligne_panier_panier` FOREIGN KEY (`id_panier`) REFERENCES `panier` (`id_panier`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ligne_panier_produit` FOREIGN KEY (`id_produit`) REFERENCES `produit` (`id_produit`) ON UPDATE CASCADE;

--
-- Contraintes pour la table `paiement`
--
ALTER TABLE `paiement`
  ADD CONSTRAINT `fk_paiement_commande` FOREIGN KEY (`id_commande`) REFERENCES `commande` (`id_commande`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_paiement_devis` FOREIGN KEY (`id_devis`) REFERENCES `devis` (`id_devis`) ON UPDATE CASCADE;

--
-- Contraintes pour la table `panier`
--
ALTER TABLE `panier`
  ADD CONSTRAINT `fk_panier_client` FOREIGN KEY (`id_client`) REFERENCES `utilisateur` (`id_utilisateur`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `produit`
--
ALTER TABLE `produit`
  ADD CONSTRAINT `fk_produit_categorie` FOREIGN KEY (`id_categorie`) REFERENCES `categorie` (`id_categorie`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_produit_marque` FOREIGN KEY (`id_marque`) REFERENCES `marque` (`id_marque`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_produit_proxy` FOREIGN KEY (`id_proxy`) REFERENCES `utilisateur` (`id_utilisateur`) ON UPDATE CASCADE;

--
-- Contraintes pour la table `produit_image`
--
ALTER TABLE `produit_image`
  ADD CONSTRAINT `fk_produit_image_produit` FOREIGN KEY (`id_produit`) REFERENCES `produit` (`id_produit`) ON DELETE CASCADE;

--
-- Contraintes pour la table `suivi_logistique`
--
ALTER TABLE `suivi_logistique`
  ADD CONSTRAINT `fk_suivi_commande` FOREIGN KEY (`id_commande`) REFERENCES `commande` (`id_commande`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD CONSTRAINT `fk_utilisateur_tarif` FOREIGN KEY (`id_tarif`) REFERENCES `tarif_destination` (`id_tarif`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
