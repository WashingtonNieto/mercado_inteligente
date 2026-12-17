-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2026 at 05:11 PM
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
-- Database: `mercado_inteligente_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `icono` varchar(50) NOT NULL DEFAULT 'bi-basket',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nombre`, `icono`, `created_at`) VALUES
(1, 'Granos y Despensa', 'bi-box-seam', '2026-12-14 22:17:18'),
(2, 'Lácteos y Huevos', 'bi-egg-fried', '2026-12-14 22:17:18'),
(3, 'Carnes y Proteínas', 'bi-shop', '2026-12-14 22:17:18'),
(4, 'Frutas y Verduras', 'bi-apple', '2026-12-14 22:17:18'),
(5, 'Aseo Hogar', 'bi-stars', '2026-12-14 22:17:18'),
(6, 'Aseo Personal', 'bi-droplet', '2026-12-14 22:17:18'),
(7, 'Bebidas', 'bi-cup-straw', '2026-12-14 22:17:18');

-- --------------------------------------------------------

--
-- Table structure for table `compras`
--

CREATE TABLE `compras` (
  `id_compra` int(10) UNSIGNED NOT NULL,
  `id_hogar` int(10) UNSIGNED NOT NULL,
  `id_tienda` int(10) UNSIGNED NOT NULL,
  `id_usuario` int(10) UNSIGNED NOT NULL,
  `fecha_compra` date NOT NULL,
  `numero_factura` varchar(60) DEFAULT NULL,
  `total_compra` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_impuestos` decimal(12,2) NOT NULL DEFAULT 0.00,
  `metodo_ingreso` enum('Manual','Foto_Gondola','Escaneo_Tirilla') NOT NULL DEFAULT 'Manual',
  `ruta_tirilla` varchar(255) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `compras`
--

INSERT INTO `compras` (`id_compra`, `id_hogar`, `id_tienda`, `id_usuario`, `fecha_compra`, `numero_factura`, `total_compra`, `total_impuestos`, `metodo_ingreso`, `ruta_tirilla`, `observaciones`, `created_at`) VALUES
(1, 2, 6, 2, '2026-12-09', 'P66F 116454', 224110.70, 16802.00, 'Manual', NULL, NULL, '2026-12-15 02:43:59');

-- --------------------------------------------------------

--
-- Table structure for table `detalle_compras`
--

CREATE TABLE `detalle_compras` (
  `id_detalle` int(10) UNSIGNED NOT NULL,
  `id_compra` int(10) UNSIGNED NOT NULL,
  `id_producto` int(10) UNSIGNED NOT NULL,
  `cantidad` decimal(10,3) NOT NULL DEFAULT 1.000,
  `precio_unitario` decimal(12,2) NOT NULL,
  `precio_unidad_base` decimal(12,4) NOT NULL COMMENT 'Precio normalizado por 1g, 1ml o 1u',
  `subtotal` decimal(12,2) NOT NULL,
  `es_solo_cotizacion` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1=Foto en góndola sin comprar aún',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detalle_compras`
--

INSERT INTO `detalle_compras` (`id_detalle`, `id_compra`, `id_producto`, `cantidad`, `precio_unitario`, `precio_unidad_base`, `subtotal`, `es_solo_cotizacion`, `created_at`) VALUES
(2, 1, 8, 1.000, 2500.00, 2500.0000, 2500.00, 0, '2026-12-15 03:41:03'),
(3, 1, 9, 1.000, 2392.00, 2.3920, 2392.00, 0, '2026-12-15 03:41:03'),
(4, 1, 10, 1.000, 3500.00, 3500.0000, 3500.00, 0, '2026-12-15 03:41:03'),
(5, 1, 11, 2.000, 2940.00, 2940.0000, 5880.00, 0, '2026-12-15 03:41:03'),
(6, 1, 7, 1.000, 19450.00, 38.9000, 19450.00, 0, '2026-12-15 03:41:03'),
(7, 1, 12, 1.000, 4730.00, 4730.0000, 4730.00, 0, '2026-12-15 03:41:03'),
(8, 1, 13, 2.000, 2650.00, 2650.0000, 5300.00, 0, '2026-12-15 03:41:03'),
(9, 1, 14, 1.000, 8990.00, 8.9900, 8990.00, 0, '2026-12-15 03:41:03'),
(10, 1, 15, 2.000, 9700.00, 2425.0000, 19400.00, 0, '2026-12-15 03:41:03'),
(11, 1, 16, 1.000, 4990.00, 4990.0000, 4990.00, 0, '2026-12-15 03:41:03'),
(12, 1, 17, 1.000, 2290.00, 11.4500, 2290.00, 0, '2026-12-15 03:41:03'),
(13, 1, 18, 1.000, 18490.00, 3081.6667, 18490.00, 0, '2026-12-15 03:41:03'),
(14, 1, 19, 2.000, 5390.00, 2695.0000, 10780.00, 0, '2026-12-15 03:41:03'),
(15, 1, 20, 1.000, 2850.00, 2850.0000, 2850.00, 0, '2026-12-15 03:41:03'),
(16, 1, 21, 1.000, 2550.00, 2.5500, 2550.00, 0, '2026-12-15 03:41:03'),
(17, 1, 22, 1.000, 4900.00, 245.0000, 4900.00, 0, '2026-12-15 03:41:03'),
(18, 1, 23, 1.000, 3990.00, 3.9900, 3990.00, 0, '2026-12-15 03:41:03'),
(19, 1, 24, 1.000, 2290.00, 11.4500, 2290.00, 0, '2026-12-15 03:41:03'),
(20, 1, 25, 1.000, 8990.00, 17.9800, 8990.00, 0, '2026-12-15 03:41:03'),
(21, 1, 26, 1.000, 18500.00, 24.6667, 18500.00, 0, '2026-12-15 03:41:03'),
(22, 1, 27, 1.000, 22950.00, 22950.0000, 22950.00, 0, '2026-12-15 03:41:03'),
(23, 1, 28, 2.000, 6350.00, 12.7000, 12700.00, 0, '2026-12-15 03:41:03'),
(24, 1, 29, 1.000, 6850.00, 6.8500, 6850.00, 0, '2026-12-15 03:41:03'),
(25, 1, 30, 0.342, 29850.00, 87794.1176, 10208.70, 0, '2026-12-15 03:41:03'),
(26, 1, 31, 1.000, 4340.00, 31.0000, 4340.00, 0, '2026-12-15 03:41:03'),
(27, 1, 32, 2.000, 4050.00, 4.0500, 8100.00, 0, '2026-12-15 03:41:03'),
(28, 1, 33, 1.000, 6200.00, 7.7500, 6200.00, 0, '2026-12-15 03:41:03');

-- --------------------------------------------------------

--
-- Table structure for table `hogares`
--

CREATE TABLE `hogares` (
  `id_hogar` int(10) UNSIGNED NOT NULL,
  `nombre_hogar` varchar(100) NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hogares`
--

INSERT INTO `hogares` (`id_hogar`, `nombre_hogar`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'Hogar Principal', 1, '2026-12-14 22:17:18', '2026-12-14 22:17:18'),
(2, 'Nieto-Rodriguez', 1, '2026-12-14 22:17:24', '2026-12-14 22:17:24');

-- --------------------------------------------------------

--
-- Table structure for table `inventario_hogar`
--

CREATE TABLE `inventario_hogar` (
  `id_inventario` int(10) UNSIGNED NOT NULL,
  `id_hogar` int(10) UNSIGNED NOT NULL,
  `id_producto` int(10) UNSIGNED NOT NULL,
  `stock_actual` decimal(10,3) NOT NULL DEFAULT 0.000,
  `stock_minimo` decimal(10,3) NOT NULL DEFAULT 1.000,
  `ubicacion_casa` varchar(60) DEFAULT 'Alacena' COMMENT 'Alacena, Nevera, Aseo, etc.',
  `ultima_revision` datetime DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inventario_hogar`
--

INSERT INTO `inventario_hogar` (`id_inventario`, `id_hogar`, `id_producto`, `stock_actual`, `stock_minimo`, `ubicacion_casa`, `ultima_revision`, `updated_at`) VALUES
(1, 1, 1, 2.000, 2.000, 'Alacena', '2026-12-14 17:17:18', '2026-12-14 22:17:18'),
(2, 1, 2, 0.500, 1.000, 'Alacena', '2026-12-14 17:17:18', '2026-12-14 22:17:18'),
(3, 1, 3, 1.000, 2.000, 'Nevera', '2026-12-14 17:17:18', '2026-12-14 22:17:18'),
(4, 1, 4, 12.000, 10.000, 'Cocina', '2026-12-14 17:17:18', '2026-12-14 22:17:18'),
(5, 1, 5, 0.000, 1.000, 'Zona Lavado', '2026-12-14 17:17:18', '2026-12-14 22:17:18'),
(6, 2, 6, 1.000, 1.000, 'Alacena', '2026-12-14 18:11:49', '2026-12-14 23:11:49'),
(7, 2, 7, 2.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(8, 2, 8, 1.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(9, 2, 9, 1.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(10, 2, 10, 1.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(11, 2, 11, 2.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(12, 2, 12, 1.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(13, 2, 13, 2.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(14, 2, 14, 1.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(15, 2, 15, 2.000, 4.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(16, 2, 16, 1.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(17, 2, 17, 1.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(18, 2, 18, 1.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(19, 2, 19, 2.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(20, 2, 20, 1.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(21, 2, 21, 1.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(22, 2, 22, 1.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(23, 2, 23, 1.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(24, 2, 24, 1.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(25, 2, 25, 1.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(26, 2, 26, 1.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(27, 2, 27, 1.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(28, 2, 28, 2.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(29, 2, 29, 1.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(30, 2, 30, 0.342, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(31, 2, 31, 1.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(32, 2, 32, 2.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03'),
(33, 2, 33, 1.000, 1.000, 'Alacena', '2026-12-14 22:41:03', '2026-12-15 03:41:03');

-- --------------------------------------------------------

--
-- Table structure for table `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(10) UNSIGNED NOT NULL,
  `id_hogar` int(10) UNSIGNED NOT NULL,
  `id_categoria` int(10) UNSIGNED NOT NULL,
  `nombre_estandar` varchar(150) NOT NULL,
  `marca` varchar(80) DEFAULT 'Genérica',
  `codigo_barras` varchar(50) DEFAULT NULL,
  `unidad_base` enum('g','ml','u') NOT NULL DEFAULT 'u' COMMENT 'g=gramos, ml=mililitros, u=unidad',
  `contenido_neto` decimal(10,2) NOT NULL DEFAULT 1.00 COMMENT 'Ej: 500 para 500g, 1000 para 1L',
  `es_destacado` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1=Producto frecuente o prioritario',
  `ruta_imagen` varchar(255) DEFAULT 'uploads/productos/default.png',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `productos`
--

INSERT INTO `productos` (`id_producto`, `id_hogar`, `id_categoria`, `nombre_estandar`, `marca`, `codigo_barras`, `unidad_base`, `contenido_neto`, `es_destacado`, `ruta_imagen`, `activo`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Arroz Blanco 500g', 'Diana', '7702511000014', 'g', 500.00, 1, 'uploads/productos/default.png', 1, '2026-12-14 22:17:18', '2026-12-14 22:17:18'),
(2, 1, 1, 'Aceite Vegetal 900ml', 'Girasoli', '7702025101018', 'ml', 900.00, 1, 'uploads/productos/default.png', 1, '2026-12-14 22:17:18', '2026-12-14 22:17:18'),
(3, 1, 2, 'Leche Entera Bolsa 1100ml', 'Alpina', '7702001041237', 'ml', 1100.00, 1, 'uploads/productos/default.png', 1, '2026-12-14 22:17:18', '2026-12-14 22:17:18'),
(4, 1, 2, 'Huevos AA Cubeta x30', 'Kikes', '7707234120015', 'u', 30.00, 1, 'uploads/productos/default.png', 1, '2026-12-14 22:17:18', '2026-12-14 22:17:18'),
(5, 1, 5, 'Detergente Líquido 2000ml', 'Fab', '7702006123450', 'ml', 2000.00, 0, 'uploads/productos/default.png', 1, '2026-12-14 22:17:18', '2026-12-14 22:17:18'),
(6, 2, 1, 'Aceite Vegetal 900ml', 'Oleocali', NULL, 'ml', 900.00, 0, 'uploads/productos/prod_6b2070f897b858.51648799.jpg', 1, '2026-12-14 22:43:04', '2026-12-14 23:01:21'),
(7, 2, 1, 'Café Tostado y Molido', 'Monumental', '7704269109285', 'g', 500.00, 0, 'uploads/productos/prod_6b2074a7efb070.20651056.webp', 1, '2026-12-14 22:58:47', '2026-12-15 16:08:13'),
(8, 2, 4, 'Perejil x paquete', 'Genérica', NULL, 'u', 1.00, 0, 'uploads/productos/prod_6b209ddf962e78.60674404.jpg', 1, '2026-12-15 01:54:39', '2026-12-15 01:54:39'),
(9, 2, 4, 'Zanahorias Pqt x 1000', 'Genérica', NULL, 'g', 1000.00, 0, 'uploads/productos/prod_6b209e3c645955.68486122.jpg', 1, '2026-12-15 01:56:12', '2026-12-15 01:56:12'),
(10, 2, 4, 'Lechuga tropical', 'Genérica', NULL, 'u', 1.00, 0, 'uploads/productos/prod_6b209e847b2f83.12673902.jpg', 1, '2026-12-15 01:57:24', '2026-12-15 01:57:24'),
(11, 2, 5, 'Tostadas Mantequilla', 'Ama Pan', NULL, 'u', 1.00, 0, 'uploads/productos/prod_6b209eda1eabb2.40882343.jpg', 1, '2026-12-15 01:58:50', '2026-12-15 01:58:50'),
(12, 2, 1, 'Bocadillo Guayaba', 'Genérica', NULL, 'u', 1.00, 0, 'uploads/productos/prod_6b209f52080310.70069184.jpg', 1, '2026-12-15 02:00:50', '2026-12-15 02:00:50'),
(13, 2, 1, 'Canela astilla', 'Genérica', NULL, 'u', 1.00, 0, 'uploads/productos/prod_6b20a00cf188c2.05624919.jpg', 1, '2026-12-15 02:03:56', '2026-12-15 02:03:56'),
(14, 2, 1, 'Chocolate', 'SOL', '7702007084535', 'g', 1000.00, 0, 'uploads/productos/prod_6b20a0510704c3.35615486.jpg', 1, '2026-12-15 02:05:05', '2026-12-15 16:10:35'),
(15, 2, 1, 'Comida humeda gatos Felix Surtido x 4', 'Felix', NULL, 'u', 4.00, 0, 'uploads/productos/prod_6b20a14f05e746.93685254.webp', 1, '2026-12-15 02:07:30', '2026-12-15 02:09:19'),
(16, 2, 1, 'Infusión Digestiva', 'Genérica', NULL, 'u', 1.00, 0, 'uploads/productos/prod_6b20a194ac9160.03932819.jpg', 1, '2026-12-15 02:10:28', '2026-12-15 02:10:28'),
(17, 2, 1, 'Mayonesa', 'Bassi', NULL, 'g', 200.00, 0, 'uploads/productos/prod_6b20a1d77c2b89.79409594.jpg', 1, '2026-12-15 02:11:35', '2026-12-15 02:25:41'),
(18, 2, 2, 'Leche entera x 6 un', 'Cuesta', NULL, 'u', 6.00, 0, 'uploads/productos/prod_6b20a214d9c790.13388064.jpg', 1, '2026-12-15 02:12:36', '2026-12-15 02:12:36'),
(19, 2, 6, 'Jabon de Baño Dove', 'Dove', NULL, 'u', 2.00, 0, 'uploads/productos/prod_6b20a270029cd7.35819965.jpg', 1, '2026-12-15 02:14:08', '2026-12-15 02:15:47'),
(20, 2, 6, 'Jabon de baño be beauty', 'be beauty', NULL, 'u', 1.00, 0, 'uploads/productos/prod_6b20a2c66881c8.38793480.jpg', 1, '2026-12-15 02:15:34', '2026-12-15 02:15:34'),
(21, 2, 1, 'Harina precocida de maiz blanco', 'Del Costal', NULL, 'g', 1000.00, 0, 'uploads/productos/prod_6b20a3a88add94.91178278.webp', 1, '2026-12-15 02:19:20', '2026-12-15 02:19:20'),
(22, 2, 1, 'Pimienta negra bolsa economica', 'Speciaria', NULL, 'g', 20.00, 0, 'uploads/productos/prod_6b20a4233b5b53.16755199.webp', 1, '2026-12-15 02:21:23', '2026-12-15 02:21:23'),
(23, 2, 4, 'Cebolla Cabezona Blanca', 'Genérica', NULL, 'g', 1000.00, 0, 'uploads/productos/prod_6b20a4675ddda2.52621968.jpg', 1, '2026-12-15 02:22:31', '2026-12-15 02:22:31'),
(24, 2, 1, 'Salsa de tomate', 'Bassi', NULL, 'g', 200.00, 0, 'uploads/productos/prod_6b20a4f68c7879.68964489.jpg', 1, '2026-12-15 02:24:54', '2026-12-15 02:24:54'),
(25, 2, 2, 'Yogurt Semidescremado', 'Cuesta', NULL, 'ml', 500.00, 0, 'uploads/productos/prod_6b20a57fa85563.76049115.jpg', 1, '2026-12-15 02:27:11', '2026-12-15 02:27:11'),
(26, 2, 7, 'Vino Cabernet Sauvignon', 'Alto', NULL, 'ml', 750.00, 0, 'uploads/productos/prod_6b20a608c6fc65.43688322.jpg', 1, '2026-12-15 02:29:28', '2026-12-15 02:29:28'),
(27, 2, 3, 'Pollo Asado', 'Ara', NULL, 'u', 1.00, 0, 'uploads/productos/prod_6b20a643667893.11686217.jpg', 1, '2026-12-15 02:30:27', '2026-12-15 02:30:27'),
(28, 2, 1, 'Maiz Dulce x 500', 'Genérica', NULL, 'g', 500.00, 0, 'uploads/productos/prod_6b20a685385c00.27430389.jpg', 1, '2026-12-15 02:31:33', '2026-12-15 02:31:33'),
(29, 2, 2, 'Kumis', 'Cu', NULL, 'ml', 1000.00, 0, 'uploads/productos/prod_6b20a70769a4e7.22382305.jpg', 1, '2026-12-15 02:33:08', '2026-12-15 02:33:43'),
(30, 2, 5, 'Trucha Mariposa', 'Genérica', NULL, 'g', 0.34, 0, 'uploads/productos/prod_6b20a76b389838.33277328.jpg', 1, '2026-12-15 02:35:23', '2026-12-15 02:35:23'),
(31, 2, 1, 'Mixto Ranchero', 'Tojitos', NULL, 'g', 140.00, 0, 'uploads/productos/prod_6b20a7b05d9950.92068972.jpg', 1, '2026-12-15 02:36:32', '2026-12-15 02:37:25'),
(32, 2, 5, 'Quitamanchas', 'Eden', NULL, 'ml', 1000.00, 0, 'uploads/productos/prod_6b20a85ecab400.55292360.jpg', 1, '2026-12-15 02:38:25', '2026-12-15 02:39:26'),
(33, 2, 5, 'Varsol Emulsion', 'Eden', NULL, 'ml', 800.00, 0, 'uploads/productos/prod_6b20a88fc05774.46140581.jpg', 1, '2026-12-15 02:40:15', '2026-12-15 02:40:47');

-- --------------------------------------------------------

--
-- Table structure for table `producto_alias`
--

CREATE TABLE `producto_alias` (
  `id_alias` int(10) UNSIGNED NOT NULL,
  `id_producto` int(10) UNSIGNED NOT NULL,
  `id_tienda` int(10) UNSIGNED DEFAULT NULL,
  `texto_tirilla` varchar(150) NOT NULL COMMENT 'Texto exacto como sale en el recibo POS',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `producto_alias`
--

INSERT INTO `producto_alias` (`id_alias`, `id_producto`, `id_tienda`, `texto_tirilla`, `created_at`) VALUES
(1, 6, 6, 'ACEITE VEGETAL X900ML', '2026-12-14 22:54:45'),
(2, 7, 6, 'CAFE MONUMENTAL', '2026-12-14 22:59:35'),
(3, 8, 6, 'PEREJIL X PQT', '2026-12-15 01:55:26'),
(4, 9, NULL, 'ZAN PQT X 1000', '2026-12-15 01:56:46'),
(5, 11, NULL, 'TOSTADAS MANTEQ', '2026-12-15 01:59:21'),
(6, 12, NULL, 'BOCADILLO GUAYA', '2026-12-15 02:01:10'),
(7, 13, NULL, 'CANELA ASTILLA', '2026-12-15 02:04:08'),
(8, 14, NULL, 'PASTILLAS COCOA', '2026-12-15 02:05:18'),
(9, 15, NULL, 'FELIX SURTIDO 4', '2026-12-15 02:09:41'),
(10, 16, NULL, 'INFUSION DIG/VI', '2026-12-15 02:10:46'),
(11, 17, NULL, 'MAYONESA BASSI', '2026-12-15 02:11:48'),
(12, 18, NULL, 'LECH ENT 6 UN', '2026-12-15 02:13:01'),
(13, 19, NULL, 'JABON DOVE', '2026-12-15 02:14:23'),
(14, 20, NULL, 'JB BB 1/4CRE', '2026-12-15 02:16:14'),
(15, 22, NULL, 'BOLSA ECONO PIM', '2026-12-15 02:21:51'),
(16, 23, NULL, 'CEB BCA SEM', '2026-12-15 02:22:53'),
(17, 24, NULL, 'SALSA DE TOMATE', '2026-12-15 02:25:24'),
(18, 25, NULL, 'YOGURT SEM7%FRU', '2026-12-15 02:27:37'),
(19, 26, NULL, 'VINO CLAS SAUV', '2026-12-15 02:29:47'),
(20, 27, NULL, 'POLLO ASADO ARA', '2026-12-15 02:30:48'),
(21, 28, NULL, 'MAIZ DULCE X500', '2026-12-15 02:31:51'),
(22, 21, NULL, 'HARINACOSTALBLA', '2026-12-15 02:32:26'),
(23, 10, NULL, 'LECHUGA TROPICA', '2026-12-15 02:32:45'),
(24, 29, NULL, 'KUMIS CUESTA 10', '2026-12-15 02:34:02'),
(25, 30, NULL, 'TRUCHA MARIPOSA', '2026-12-15 02:35:40'),
(26, 31, NULL, 'MIXTO RANCHERO', '2026-12-15 02:37:39'),
(27, 32, NULL, 'QUITAMANCHAS 10', '2026-12-15 02:39:40'),
(28, 33, NULL, 'VARSOL EMU AGEN', '2026-12-15 02:41:08');

-- --------------------------------------------------------

--
-- Table structure for table `producto_alias_tirilla`
--

CREATE TABLE `producto_alias_tirilla` (
  `id_alias` int(10) UNSIGNED NOT NULL,
  `id_hogar` int(10) UNSIGNED NOT NULL,
  `id_tienda` int(10) UNSIGNED DEFAULT NULL,
  `id_producto` int(10) UNSIGNED NOT NULL,
  `texto_tirilla` varchar(180) NOT NULL,
  `usos` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `actualizado_en` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tiendas`
--

CREATE TABLE `tiendas` (
  `id_tienda` int(10) UNSIGNED NOT NULL,
  `id_hogar` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `sucursal_zona` varchar(120) DEFAULT NULL,
  `tipo_tienda` enum('Supermercado','Hard Discount','Tienda Barrio','Plaza/Fruver','Otro') NOT NULL DEFAULT 'Supermercado',
  `direccion` varchar(200) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tiendas`
--

INSERT INTO `tiendas` (`id_tienda`, `id_hogar`, `nombre`, `sucursal_zona`, `tipo_tienda`, `direccion`, `activo`, `created_at`) VALUES
(1, 1, 'Tiendas D1', 'Ciudad Verde', 'Hard Discount', NULL, 1, '2026-12-14 22:17:18'),
(2, 1, 'Ara', 'Prado Verde', 'Hard Discount', NULL, 1, '2026-12-14 22:17:18'),
(3, 1, 'Éxito', 'Mercurio / Centro', 'Supermercado', NULL, 1, '2026-12-14 22:17:18'),
(4, 1, 'Fruver La Cosecha', 'Barrio', 'Plaza/Fruver', NULL, 1, '2026-12-14 22:17:18'),
(5, 2, 'Tiendas D1', NULL, 'Hard Discount', NULL, 1, '2026-12-14 22:17:24'),
(6, 2, 'Ara', NULL, 'Hard Discount', NULL, 1, '2026-12-14 22:17:24'),
(7, 2, 'Supermercado Local', NULL, 'Supermercado', NULL, 1, '2026-12-14 22:17:24');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(10) UNSIGNED NOT NULL,
  `id_hogar` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `rol` enum('admin','miembro') NOT NULL DEFAULT 'miembro',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `ultimo_acceso` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `id_hogar`, `nombre`, `email`, `password_hash`, `rol`, `activo`, `ultimo_acceso`, `created_at`, `updated_at`) VALUES
(1, 1, 'Administrador Hogar', 'admin@mercado.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, NULL, '2026-12-14 22:17:18', '2026-12-14 22:17:18'),
(2, 2, 'Washington Nieto', 'washington79289@gmail.com', '$2y$10$yKiygRc/VLxWhfliRSrYsOcR/LhC/HSFHN5ZmidFZL0qVKXpmlLmq', 'admin', 1, '2026-12-17 10:36:19', '2026-12-14 22:17:24', '2026-12-17 15:36:19');

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_estado_inventario`
-- (See below for the actual view)
--
CREATE TABLE `vw_estado_inventario` (
`id_inventario` int(10) unsigned
,`id_hogar` int(10) unsigned
,`id_producto` int(10) unsigned
,`categoria` varchar(80)
,`nombre_estandar` varchar(150)
,`marca` varchar(80)
,`es_destacado` tinyint(1)
,`ubicacion_casa` varchar(60)
,`stock_actual` decimal(10,3)
,`stock_minimo` decimal(10,3)
,`estado_stock` varchar(10)
,`ultima_revision` datetime
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_mejores_precios`
-- (See below for the actual view)
--
CREATE TABLE `vw_mejores_precios` (
`id_hogar` int(10) unsigned
,`id_producto` int(10) unsigned
,`nombre_estandar` varchar(150)
,`marca` varchar(80)
,`codigo_barras` varchar(50)
,`unidad_base` enum('g','ml','u')
,`contenido_neto` decimal(10,2)
,`id_tienda` int(10) unsigned
,`tienda` varchar(100)
,`sucursal_zona` varchar(120)
,`mejor_precio` decimal(12,2)
,`mejor_precio_unidad_base` decimal(12,4)
,`fecha_registro` date
);

-- --------------------------------------------------------

--
-- Structure for view `vw_estado_inventario`
--
DROP TABLE IF EXISTS `vw_estado_inventario`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_estado_inventario`  AS SELECT `ih`.`id_inventario` AS `id_inventario`, `ih`.`id_hogar` AS `id_hogar`, `p`.`id_producto` AS `id_producto`, `cat`.`nombre` AS `categoria`, `p`.`nombre_estandar` AS `nombre_estandar`, `p`.`marca` AS `marca`, `p`.`es_destacado` AS `es_destacado`, `ih`.`ubicacion_casa` AS `ubicacion_casa`, `ih`.`stock_actual` AS `stock_actual`, `ih`.`stock_minimo` AS `stock_minimo`, CASE WHEN `ih`.`stock_actual` <= 0 THEN 'AGOTADO' WHEN `ih`.`stock_actual` <= `ih`.`stock_minimo` THEN 'STOCK_BAJO' ELSE 'OPTIMO' END AS `estado_stock`, `ih`.`ultima_revision` AS `ultima_revision` FROM ((`inventario_hogar` `ih` join `productos` `p` on(`ih`.`id_producto` = `p`.`id_producto`)) join `categorias` `cat` on(`p`.`id_categoria` = `cat`.`id_categoria`)) WHERE `p`.`activo` = 1 ;

-- --------------------------------------------------------

--
-- Structure for view `vw_mejores_precios`
--
DROP TABLE IF EXISTS `vw_mejores_precios`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_mejores_precios`  AS SELECT `p`.`id_hogar` AS `id_hogar`, `p`.`id_producto` AS `id_producto`, `p`.`nombre_estandar` AS `nombre_estandar`, `p`.`marca` AS `marca`, `p`.`codigo_barras` AS `codigo_barras`, `p`.`unidad_base` AS `unidad_base`, `p`.`contenido_neto` AS `contenido_neto`, `t`.`id_tienda` AS `id_tienda`, `t`.`nombre` AS `tienda`, `t`.`sucursal_zona` AS `sucursal_zona`, `dc`.`precio_unitario` AS `mejor_precio`, `dc`.`precio_unidad_base` AS `mejor_precio_unidad_base`, `c`.`fecha_compra` AS `fecha_registro` FROM (((`detalle_compras` `dc` join `compras` `c` on(`dc`.`id_compra` = `c`.`id_compra`)) join `productos` `p` on(`dc`.`id_producto` = `p`.`id_producto`)) join `tiendas` `t` on(`c`.`id_tienda` = `t`.`id_tienda`)) WHERE `dc`.`precio_unidad_base` = (select min(`dc2`.`precio_unidad_base`) from (`detalle_compras` `dc2` join `compras` `c2` on(`dc2`.`id_compra` = `c2`.`id_compra`)) where `dc2`.`id_producto` = `p`.`id_producto` AND `c2`.`id_hogar` = `p`.`id_hogar`) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indexes for table `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id_compra`),
  ADD KEY `fk_compras_tienda` (`id_tienda`),
  ADD KEY `fk_compras_usuario` (`id_usuario`),
  ADD KEY `idx_fecha_compra` (`id_hogar`,`fecha_compra`);

--
-- Indexes for table `detalle_compras`
--
ALTER TABLE `detalle_compras`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `fk_detalle_compra` (`id_compra`),
  ADD KEY `idx_historico_producto` (`id_producto`,`precio_unitario`);

--
-- Indexes for table `hogares`
--
ALTER TABLE `hogares`
  ADD PRIMARY KEY (`id_hogar`);

--
-- Indexes for table `inventario_hogar`
--
ALTER TABLE `inventario_hogar`
  ADD PRIMARY KEY (`id_inventario`),
  ADD UNIQUE KEY `uk_hogar_producto` (`id_hogar`,`id_producto`),
  ADD KEY `fk_inventario_producto` (`id_producto`);

--
-- Indexes for table `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`),
  ADD KEY `fk_productos_categoria` (`id_categoria`),
  ADD KEY `idx_codigo_barras` (`codigo_barras`),
  ADD KEY `idx_nombre_producto` (`id_hogar`,`nombre_estandar`);

--
-- Indexes for table `producto_alias`
--
ALTER TABLE `producto_alias`
  ADD PRIMARY KEY (`id_alias`),
  ADD KEY `fk_alias_producto` (`id_producto`),
  ADD KEY `fk_alias_tienda` (`id_tienda`),
  ADD KEY `idx_texto_tirilla` (`texto_tirilla`);

--
-- Indexes for table `producto_alias_tirilla`
--
ALTER TABLE `producto_alias_tirilla`
  ADD PRIMARY KEY (`id_alias`),
  ADD UNIQUE KEY `uk_pat_hogar_tienda_texto` (`id_hogar`,`id_tienda`,`texto_tirilla`),
  ADD KEY `fk_pat_tienda` (`id_tienda`),
  ADD KEY `fk_pat_producto` (`id_producto`);

--
-- Indexes for table `tiendas`
--
ALTER TABLE `tiendas`
  ADD PRIMARY KEY (`id_tienda`),
  ADD KEY `idx_tienda_nombre` (`id_hogar`,`nombre`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_usuarios_hogar` (`id_hogar`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `compras`
--
ALTER TABLE `compras`
  MODIFY `id_compra` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `detalle_compras`
--
ALTER TABLE `detalle_compras`
  MODIFY `id_detalle` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `hogares`
--
ALTER TABLE `hogares`
  MODIFY `id_hogar` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `inventario_hogar`
--
ALTER TABLE `inventario_hogar`
  MODIFY `id_inventario` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `producto_alias`
--
ALTER TABLE `producto_alias`
  MODIFY `id_alias` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `producto_alias_tirilla`
--
ALTER TABLE `producto_alias_tirilla`
  MODIFY `id_alias` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tiendas`
--
ALTER TABLE `tiendas`
  MODIFY `id_tienda` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `fk_compras_hogar` FOREIGN KEY (`id_hogar`) REFERENCES `hogares` (`id_hogar`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_compras_tienda` FOREIGN KEY (`id_tienda`) REFERENCES `tiendas` (`id_tienda`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_compras_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE;

--
-- Constraints for table `detalle_compras`
--
ALTER TABLE `detalle_compras`
  ADD CONSTRAINT `fk_detalle_compra` FOREIGN KEY (`id_compra`) REFERENCES `compras` (`id_compra`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detalle_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON UPDATE CASCADE;

--
-- Constraints for table `inventario_hogar`
--
ALTER TABLE `inventario_hogar`
  ADD CONSTRAINT `fk_inventario_hogar` FOREIGN KEY (`id_hogar`) REFERENCES `hogares` (`id_hogar`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_inventario_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_productos_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_productos_hogar` FOREIGN KEY (`id_hogar`) REFERENCES `hogares` (`id_hogar`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `producto_alias`
--
ALTER TABLE `producto_alias`
  ADD CONSTRAINT `fk_alias_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_alias_tienda` FOREIGN KEY (`id_tienda`) REFERENCES `tiendas` (`id_tienda`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `producto_alias_tirilla`
--
ALTER TABLE `producto_alias_tirilla`
  ADD CONSTRAINT `fk_pat_hogar` FOREIGN KEY (`id_hogar`) REFERENCES `hogares` (`id_hogar`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pat_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pat_tienda` FOREIGN KEY (`id_tienda`) REFERENCES `tiendas` (`id_tienda`) ON DELETE SET NULL;

--
-- Constraints for table `tiendas`
--
ALTER TABLE `tiendas`
  ADD CONSTRAINT `fk_tiendas_hogar` FOREIGN KEY (`id_hogar`) REFERENCES `hogares` (`id_hogar`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuarios_hogar` FOREIGN KEY (`id_hogar`) REFERENCES `hogares` (`id_hogar`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
