-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 07, 2026 at 04:27 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fmk224tv` c2827117c_fmk224tv
--

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` bigint NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci,
  `excerpt` text COLLATE utf8mb4_unicode_ci,
  `category_id` bigint DEFAULT NULL,
  `icon` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 0xF09F93B0,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `date` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `time_ago` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `views` int DEFAULT '0',
  `location` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'Guinée',
  `read_time` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT '3 min de lecture',
  `is_hero` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `title`, `slug`, `content`, `excerpt`, `category_id`, `icon`, `image`, `date`, `time_ago`, `views`, `location`, `read_time`, `is_hero`, `created_at`, `updated_at`) VALUES
(6, 'Syli Stars : Naby Keïta convoqué pour les éliminatoires de la CAN 2025', 'syli-stars-naby-keita-can-2025', '<p>Le milieu de terrain guinéen Naby Keïta a été convoqué par le sélectionneur national pour les prochains matches éliminatoires de la CAN 2025. Malgré une blessure contractée en club, le joueur de Liverpool devrait être rétabli à temps.</p>\r\n    <p>Le staff technique a exprimé sa confiance dans les capacités du joueur à mener l\'équipe vers la qualification.</p>\r\n    <h2>Un retour très attendu</h2>\r\n    <p>Les supporters guinéens espèrent voir le capitaine des Syli Stars retrouver son meilleur niveau. Les prochains matches contre le Sénégal et le Cameroun seront décisifs pour la qualification.</p>', 'Le milieu de terrain guinéen Naby Keïta a été convoqué pour les éliminatoires de la CAN 2025.', 12, '⚽', '', '12 juin 2025', 'Il y a 2h 05', 15200, 'Conakry', '4 min de lecture', 0, '2026-06-22 19:10:17', '2026-06-22 19:10:17'),
(8, 'Boxe : le champion guinéen Ibrahima Baldé remporte son combat à Paris', 'boxe-ibrahima-balde-paris', '<p>Le boxeur guinéen Ibrahima Baldé s\'est imposé par KO au 5e round face à son adversaire mexicain. Cette victoire le propulse à la 8e place du classement mondial WBA.</p>\r\n    <p>Baldé, 28 ans, originaire de Labé, confirme son statut de meilleur boxeur guinéen de l\'histoire. Il vise désormais un combat pour le titre mondial en 2026.</p>', 'Le boxeur guinéen Ibrahima Baldé s\'est imposé par KO au 5e round face à son adversaire mexicain.', 4, '🥊', '', '12 juin 2025', 'Il y a 2h', 6700, 'Paris, France', '3 min de lecture', 0, '2026-06-22 19:10:17', '2026-06-22 19:10:17'),
(10, 'OMSS : un nouveau centre de vaccination contre le paludisme ouvrira à Kindia', 'oms-centre-vaccination-paludisme-kindia', '<p>L\'Organisation Mondiale de la Santé a annoncé l\'ouverture d\'un centre de vaccination contre le paludisme à Kindia. Ce centre pilote devrait servir de modèle pour d\'autres régions du pays.</p>\r\n    <p>Le paludisme reste l\'une des principales causes de mortalité en Guinée. Ce nouveau centre vise à renforcer la prévention et à réduire le nombre de cas graves.</p>', 'L\'OMS a annoncé l\'ouverture d\'un centre de vaccination contre le paludisme à Kindia.', 5, '🏥', '', '12 juin 2025', 'Il y a 3h', 5600, 'Kindia', '4 min de lecture', 0, '2026-06-22 19:11:13', '2026-06-22 19:24:14'),
(14, 'Rio Tinto confirme le démarrage des exports de minerai de fer du Simandou pour 2025', 'rio-tinto-simandou-exports-2025', '<p>Le géant minier Rio Tinto a officiellement confirmé que les premiers exports de minerai de fer du projet Simandou débuteront en 2025. Cette annonce marque une étape cruciale pour le plus grand gisement de fer inexploité au monde.</p>\r\n    <p>Le projet Simandou représente un investissement de près de 20 milliards de dollars et devrait générer des milliers d\'emplois directs et indirects pour la Guinée.</p>\r\n    <h2>Un projet stratégique pour le pays</h2>\r\n    <p>Le gouvernement guinéen a salué cette avancée qui s\'inscrit dans la stratégie de développement minier du pays. Les infrastructures ferroviaires et portuaires nécessaires à l\'exportation sont actuellement en phase de construction.</p>', 'Rio Tinto confirme le démarrage des exports de minerai de fer du Simandou pour 2025.', 6, '⛏️', '', '12 juin 2025', 'Il y a 1h 20', 8450, 'Simandou, Guinée', '6 min de lecture', 0, '2026-06-22 19:12:08', '2026-06-22 19:12:08'),
(15, 'Simandou : ce que les Guinéens vont vraiment gagner du méga-projet minier', 'simandou-retombees-guineens', '<p>Le projet Simandou, estimé à plus de 500 milliards de dollars, suscite de nombreuses interrogations sur les retombées pour la Guinée. Entre promesses de développement et risques de dépendance, FMK 224 TV fait le point.</p>\r\n    <p>Le gouvernement promet que 30% des revenus du projet seront réinvestis dans les infrastructures et les services sociaux. Des experts estiment que le projet pourrait contribuer à hauteur de 15% du PIB guinéen d\'ici 2030.</p>', 'Le projet Simandou suscite de nombreuses interrogations sur les retombées pour la Guinée.', 6, '⛰️', '', '12 juin 2025', 'Il y a 8h', 28600, 'Simandou, Guinée', '8 min de lecture', 0, '2026-06-22 19:12:08', '2026-06-22 19:12:08'),
(18, 'Résultats du BAC 2024 : taux de réussite en hausse de 4 points', 'resultats-bac-2024', '<p>Le ministère de l\'Éducation nationale a publié les résultats du BAC 2024. Le taux de réussite national atteint 68%, soit une hausse de 4 points par rapport à l\'année précédente.</p>\r\n    <p>Cette progression est attribuée aux réformes pédagogiques et au renforcement des infrastructures scolaires dans les régions rurales.</p>', 'Le taux de réussite au BAC 2024 atteint 68%, en hausse de 4 points.', 8, '🎓', '', '12 juin 2025', 'Il y a 4h 30', 22000, 'Conakry', '4 min de lecture', 0, '2026-06-22 19:12:56', '2026-06-22 19:12:56'),
(19, 'Université de Conakry : 3 nouveaux laboratoires scientifiques', 'universite-conakry-laboratoires', '<p>L\'Université de Conakry a inauguré trois nouveaux laboratoires scientifiques financés par l\'Union Européenne. Ces installations permettront de renforcer la recherche dans les domaines de la biologie, de la chimie et de la physique.</p>', 'L\'Université de Conakry a inauguré trois nouveaux laboratoires scientifiques.', 8, '📚', '', '12 juin 2025', 'Il y a 1h', 3200, 'Conakry', '3 min de lecture', 0, '2026-06-22 19:12:56', '2026-06-22 19:12:56'),
(22, 'Sékouba Bambino en concert exceptionnel à Conakry', 'sekouba-bambino-concert-conakry', '<p>Le chanteur Sékouba Bambino donnera un concert exceptionnel au Palais du Peuple. 20 000 fans sont attendus pour cet événement unique qui célèbre la musique guinéenne.</p>\r\n    <p>Le concert, prévu le 15 juillet prochain, réunira plusieurs artistes invités et promet d\'être un moment mémorable pour la culture guinéenne.</p>', 'Sékouba Bambino donnera un concert exceptionnel au Palais du Peuple.', 9, '🎶', '', '12 juin 2025', 'Il y a 2h', 9100, 'Conakry', '3 min de lecture', 0, '2026-06-22 19:14:18', '2026-06-22 19:14:18'),
(23, 'La Guinée exposée au Musée du Quai Branly', 'guinee-exposee-musee-quai-branly', '<p>40 œuvres d\'artistes contemporains guinéens sont exposées au Musée du Quai Branly à Paris. Cette exposition met en lumière la richesse et la diversité de la création artistique guinéenne.</p>\r\n    <p>L\'exposition, intitulée \"Regards de Guinée\", se tiendra jusqu\'en septembre 2025 et a déjà attiré plus de 10 000 visiteurs.</p>', '40 œuvres d\'artistes contemporains guinéens sont exposées au Musée du Quai Branly.', 9, '🎨', '', '12 juin 2025', 'Il y a 4h', 4320, 'Paris, France', '4 min de lecture', 0, '2026-06-22 19:14:18', '2026-06-22 19:14:18'),
(26, 'CEDEAO : les chefs d\'État se réunissent à Abuja', 'cedeao-sommet-abuja', '<p>Les chefs d\'État de la CEDEAO se réunissent à Abuja pour une session extraordinaire consacrée à la situation politique et sécuritaire dans la région.</p>\r\n    <p>La sécurité dans le Sahel, la lutte contre le terrorisme et les transitions politiques dans les États membres seront au cœur des discussions.</p>', 'Les chefs d\'État de la CEDEAO se réunissent à Abuja pour une session extraordinaire.', 10, '🌍', '', '12 juin 2025', 'Il y a 1h', 3900, 'Abuja, Nigeria', '3 min de lecture', 0, '2026-06-22 19:14:18', '2026-06-22 19:14:18'),
(27, 'Orange annonce la couverture 4G de 200 nouvelles localités rurales', 'orange-4g-localites-rurales', '<p>Orange Guinée a annoncé l\'extension de son réseau 4G à 200 nouvelles localités rurales. Cette initiative vise à réduire la fracture numérique et à favoriser l\'inclusion digitale.</p>\r\n    <p>Les travaux d\'installation des infrastructures ont déjà débuté dans les préfectures de Kindia, Mamou et Labé.</p>', 'Orange Guinée étend son réseau 4G à 200 nouvelles localités rurales.', 10, '📱', '', '12 juin 2025', 'Il y a 3h', 4700, 'Toute la Guinée', '3 min de lecture', 0, '2026-06-22 19:14:18', '2026-06-22 19:14:18'),
(35, 'Le Franc guinéen se stabilise face au dollar après des semaines de turbulences', 'franc-guineen-stabilise-dollars', '<p>Après plusieurs semaines de volatilité, le Franc guinéen s\'est stabilisé face au dollar américain. La Banque Centrale attribue cette amélioration à des mesures de régulation et à l\'augmentation des réserves de change.</p>\n    <p>Le taux de change s\'établit désormais à 8 950 GNF pour 1 USD, un niveau qui n\'avait pas été atteint depuis trois mois. Les experts prévoient une poursuite de cette tendance favorable dans les prochaines semaines.</p>', 'Après plusieurs semaines de volatilité, le Franc guinéen s\'est stabilisé face au dollar américain.', 1, '💰', '/uploads/20260707_162033_6a4d2751ef477.jpg', '12 juin 2025', 'Il y a quelques minutes', 0, 'Conakry', '4 min de lecture', 0, '2026-06-22 19:40:58', '2026-07-07 16:20:37'),
(37, 'Guinée – Maroc : signature d\'un accord de coopération dans le secteur agricole', 'guinee-maroc-accord-agricoles', '<p>La Guinée et le Maroc ont signé un accord de coopération dans le secteur agricole. Cet accord prévoit le transfert de technologie, la formation des agriculteurs et des investissements dans les infrastructures agricoles.</p>\n    <p>Les deux pays ont également convenu de créer un centre de recherche agricole à Kindia, qui servira de vitrine pour les innovations agricoles en Afrique de l\'Ouest.</p>', 'La Guinée et le Maroc ont signé un accord de coopération dans le secteur agricole.', 1, '🤝', '/uploads/20260624_104752_6a3bb5d88bdb7.png', '22 June 2026', 'Il y a quelques minutes', 0, 'Conakry / Rabat', '3 min de lecture', 0, '2026-06-22 19:40:58', '2026-06-24 10:47:55'),
(41, 'Santé et innovation: de l’administration publique à l’impact sanitaire', 'Un constat qui interpelle', 'À Conakry, une nouvelle dynamique se met en place dans le secteur de la santé.\n\nÀ travers EMS Med Solution,agence de tourisme médicale ouvre ses portes à Conakry et Freetown. l’entrepreneure Kadé Koumba Baldé propose bien plus qu’un service : une réponse structurée aux défis des évacuations sanitaires en Guinée.\n\nUn constat qui interpelle\n\nEn Guinée, accéder à des soins spécialisés relève encore, pour de nombreuses familles, d’un véritable parcours du combattant. Diagnostics complexes, manque de plateaux techniques adaptés, évacuations sanitaires mal encadrées : les obstacles sont nombreux et souvent coûteux, tant sur le plan financier qu’humain.\n\nFace à cette réalité, EMS Med Solution émerge avec l’ambition de transformer durablement le système d’accompagnement des patients.\n\nDerrière cette initiative, une femme au profil singulier : Kadé Koumba Baldé.\n\nDiplômée en Marketing Management, elle a d’abord évolué au cœur de l’administration publique guinéenne, notamment au sein du Ministère de la Sécurité puis du Ministère des Affaires Étrangères. Une expérience qui lui a permis de comprendre en profondeur les enjeux institutionnels, diplomatiques et organisationnels liés aux systèmes de santé.\n\nMais c’est sur le terrain africain que sa vision va véritablement se structurer. En tant que consultante, elle intervient dans plusieurs pays, notamment en Tanzanie, au Congo-Brazzaville, en République démocratique du Congo (Kinshasa) et à Djibouti. Des expériences qui lui offrent une lecture comparative des systèmes sanitaires du continent, mais surtout une compréhension fine des défis communs : accès aux soins, coordination médicale, et accompagnement des patients.\n\nTransformer l’information en solutions concrètes\n\n« Parce que mon don a toujours été la recherche de l’information, ma mission aujourd’hui est claire : transformer l’information en un levier d’action, de guérison et de solutions concrètes. »\n\nCette signature personnelle résume l’approche de l’entrepreneure. Une approche renforcée par des certifications en sécurité des patients (Patient Safety) et en gestion des établissements de santé, qui viennent crédibiliser son positionnement à l’intersection de la communication stratégique et du management sanitaire.\n\nEMS Med Solution : une passerelle vers l’excellence médicale\n\nAvec EMS Med Solution, Kadé Koumba Baldé met en place une solution structurée pour accompagner les patients guinéens et ouest Africains vers des soins spécialisés, notamment en Égypte, Inde et Turquie reconnue pour la qualité de ses infrastructures hospitalières et ses coûts compétitifs.\n\nL’ambition est claire : simplifier et sécuriser le parcours du patient, de la première consultation jusqu’au suivi post-traitement.\n\nConcrètement, l’agence propose :\n\n• une orientation médicale personnalisée,\n\n• la coordination avec des établissements de santé partenaires,\n\n• l’organisation logistique du voyage,\n\n• un accompagnement administratif,\n\n• et un suivi complet post traitement du patient.\n\nUne approche globale qui tranche avec les pratiques souvent informelles observées dans le domaine des évacuations sanitaires.\n\nUn écosystème au service de l’impact\n\nEMS Med Solution n’est cependant qu’une pièce d’un dispositif plus large.\n\nKadé Koumba Baldé dirige également :\n\n• Bold Solution, un cabinet spécialisé dans la collecte et l’analyse de données stratégiques,\n\n• et K.are Center, un centre d’accompagnement dédié aux femmes atteintes du cancer du sein et à leurs familles.\n\nEngagée sur les questions de santé féminine, elle est aussi l’auteure de l’ouvrage « Vaincre le cancer du sein : comprendre et agir », contribuant à sensibiliser et informer sur une pathologie encore entourée de nombreux tabous.\n\nHumaniser les parcours de soins\n\nAu-delà des services proposés, c’est une vision qui se dessine : replacer le patient au cœur du système.\n\n« Mon équipe et moi nous engageons à ce que chaque patient soit traité avec la plus grande dignité, de son départ de Conakry jusqu’à son rétablissement complet », souligne-t-elle.\n\nDans un contexte où les évacuations sanitaires sont souvent synonymes d’incertitude et de stress, cette promesse d’accompagnement humain constitue un élément différenciateur majeur.\n\nVers une nouvelle approche des évacuations sanitaires en Afrique\n\nÀ travers EMS Med Solution, Kadé Koumba Baldé propose finalement une lecture nouvelle du secteur : celle d’un écosystème organisé, transparent et centré sur les besoins réels des patients.\n\nUne approche qui pourrait, à terme, contribuer à structurer davantage le marché des évacuations sanitaires en Guinée et, plus largement, en Afrique de l’Ouest.\n\nCar au-delà des services, c’est bien une ambition qui se dessine : faire de l’accès aux soins spécialisés non plus un privilège, mais une possibilité encadrée, accessible et digne.\n\nN’hésitez pas à les contacter pour plus d’informations\n\nTel: +224 612980948', '« Parce que mon don a toujours été la recherche de l’information, ma mission aujourd’hui est claire : transformer l’information en un levier d’action, de guérison et de solutions concrètes. »', 5, '📰', '/uploads/20260702_174600_6a46a3d89e05d.jpg', '02 juillet 2026', 'Il y a quelques minutes', 0, 'Guinée', '3 min de lecture', 1, '2026-06-22 23:51:28', '2026-07-02 17:48:20');

-- --------------------------------------------------------

--
-- Table structure for table `article_gallery`
--

CREATE TABLE `article_gallery` (
  `id` bigint NOT NULL,
  `article_id` bigint NOT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_index` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `article_gallery`
--

INSERT INTO `article_gallery` (`id`, `article_id`, `image_url`, `title`, `order_index`, `created_at`) VALUES
(1, 37, '/uploads/20260707_160732_6a4d2444b7361.jpg', 'image1', 1, '2026-07-07 15:44:56');

-- --------------------------------------------------------

--
-- Table structure for table `article_search`
--

CREATE TABLE `article_search` (
  `article_id` bigint NOT NULL,
  `title` text COLLATE utf8mb4_unicode_ci,
  `content` text COLLATE utf8mb4_unicode_ci
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `article_videos`
--

CREATE TABLE `article_videos` (
  `id` bigint NOT NULL,
  `article_id` bigint NOT NULL,
  `video_url` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_index` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `article_videos`
--

INSERT INTO `article_videos` (`id`, `article_id`, `video_url`, `thumbnail_url`, `title`, `duration`, `order_index`, `created_at`) VALUES
(1, 8, 'https://youtu.be/U1BErwaE3zo?si=XVkpf9-2YNwp7xQd', '/uploads/20260707_161130_6a4d2532d453f.jpg', 'vidéo', '10:20', 1, '2026-07-07 16:11:58'),
(2, 37, 'https://youtu.be/U1BErwaE3zo?si=O-3plyJKvZlSVDOR', '/uploads/20260707_161511_6a4d260fe5110.jpg', 'teste', '20:19', 1, '2026-07-07 16:15:42');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 0xF09F93B0,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `icon`, `created_at`) VALUES
(1, 'Actualités', 'actualites', '📰', '2026-06-22 19:06:14'),
(2, 'Politique', 'politique', '🏛️', '2026-06-22 19:06:14'),
(3, 'Économie', 'economie', '💰', '2026-06-22 19:06:14'),
(4, 'Sport', 'sport', '⚽', '2026-06-22 19:06:14'),
(5, 'Santé', 'sante', '💊', '2026-06-22 19:06:14'),
(6, 'Mines', 'mines', '⛏️', '2026-06-22 19:06:14'),
(7, 'Environnement', 'environnement', '🌿', '2026-06-22 19:06:14'),
(8, 'Éducation', 'education', '🎓', '2026-06-22 19:06:14'),
(9, 'Culture', 'culture', '🎭', '2026-06-22 19:06:14'),
(10, 'Divers', 'divers', '🌐', '2026-06-22 19:06:14'),
(11, 'Diplomatie', 'diplomatie', '🤝', '2026-06-22 19:06:14'),
(12, 'Football', 'football', '🏆', '2026-06-22 19:06:14');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('admin','editor','user') COLLATE utf8mb4_unicode_ci DEFAULT 'user',
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@fmk224tv.com', '$2y$10$Fnrioq4Qu4BUR8O7jW5m0..jqRFv84ZTfA6j0y36k5EG0dnEtdjEa', 'Administrateur', 'admin', 'active', '2026-06-22 21:02:53', '2026-07-07 16:21:14'),
(4, 'ahmed', 'ahmad@gmail.com', '$2y$10$h9uJs0X6fitklRQg7nCoN.IJ58bufo0.2uNOqK8pMR1PfO2eyQRly', 'conscient', 'editor', 'active', '2026-06-23 00:56:22', '2026-06-24 10:31:04'),
(5, 'user', 'user@gmail.com', '$2y$10$E.NzBR7.GPpTqzY0kvR4Z.jFnMCkp8TSnI6UPerKOea89Kpj6Temq', 'utilisateur', 'user', 'active', '2026-06-23 00:58:56', '2026-06-24 10:30:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_category` (`category_id`),
  ADD KEY `idx_hero` (`is_hero`),
  ADD KEY `idx_created` (`created_at` DESC),
  ADD KEY `idx_slug` (`slug`);

--
-- Indexes for table `article_gallery`
--
ALTER TABLE `article_gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `article_id` (`article_id`);

--
-- Indexes for table `article_search`
--
ALTER TABLE `article_search`
  ADD PRIMARY KEY (`article_id`);
ALTER TABLE `article_search` ADD FULLTEXT KEY `idx_search` (`title`,`content`);

--
-- Indexes for table `article_videos`
--
ALTER TABLE `article_videos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `article_id` (`article_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_slug` (`slug`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `article_gallery`
--
ALTER TABLE `article_gallery`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `article_videos`
--
ALTER TABLE `article_videos`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `article_gallery`
--
ALTER TABLE `article_gallery`
  ADD CONSTRAINT `article_gallery_ibfk_1` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `article_videos`
--
ALTER TABLE `article_videos`
  ADD CONSTRAINT `article_videos_ibfk_1` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
