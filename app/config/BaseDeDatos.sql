-- ============================================================================
-- PROYECTO: Sistema Inteligente de Mercado, Precios e Inventario Hogar
-- FASE 1: Script de Base de Datos Normalizado (MySQL 8.0+ / MariaDB 10.6+)
-- CODIFICACIÓN: utf8mb4_unicode_ci
-- ============================================================================

DROP DATABASE IF EXISTS mercado_inteligente_db;
CREATE DATABASE mercado_inteligente_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE mercado_inteligente_db;

-- ----------------------------------------------------------------------------
-- 1. TABLA: hogares (Agrupa inventario y precios compartidos por familia)
-- ----------------------------------------------------------------------------
CREATE TABLE hogares (
    id_hogar INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre_hogar VARCHAR(100) NOT NULL,
    estado TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 2. TABLA: usuarios (Autenticación y control de acceso RBAC)
-- ----------------------------------------------------------------------------
CREATE TABLE usuarios (
    id_usuario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_hogar INT UNSIGNED NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'miembro') NOT NULL DEFAULT 'miembro',
    activo TINYINT(1) NOT NULL DEFAULT 1,
    ultimo_acceso DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_usuarios_hogar FOREIGN KEY (id_hogar) 
        REFERENCES hogares(id_hogar) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 3. TABLA: categorias (Clasificación de artículos del mercado)
-- ----------------------------------------------------------------------------
CREATE TABLE categorias (
    id_categoria INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL UNIQUE,
    icono VARCHAR(50) NOT NULL DEFAULT 'bi-basket',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 4. TABLA: tiendas (Supermercados, tiendas de barrio, plazas)
-- ----------------------------------------------------------------------------
CREATE TABLE tiendas (
    id_tienda INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_hogar INT UNSIGNED NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    sucursal_zona VARCHAR(120) NULL,
    tipo_tienda ENUM('Supermercado', 'Hard Discount', 'Tienda Barrio', 'Plaza/Fruver', 'Otro') NOT NULL DEFAULT 'Supermercado',
    direccion VARCHAR(200) NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_tiendas_hogar FOREIGN KEY (id_hogar) 
        REFERENCES hogares(id_hogar) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_tienda_nombre (id_hogar, nombre)
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 5. TABLA: productos (Catálogo maestro estandarizado)
-- ----------------------------------------------------------------------------
CREATE TABLE productos (
    id_producto INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_hogar INT UNSIGNED NOT NULL,
    id_categoria INT UNSIGNED NOT NULL,
    nombre_estandar VARCHAR(150) NOT NULL,
    marca VARCHAR(80) NULL DEFAULT 'Genérica',
    codigo_barras VARCHAR(50) NULL,
    unidad_base ENUM('g', 'ml', 'u') NOT NULL DEFAULT 'u' COMMENT 'g=gramos, ml=mililitros, u=unidad',
    contenido_neto DECIMAL(10,2) NOT NULL DEFAULT 1.00 COMMENT 'Ej: 500 para 500g, 1000 para 1L',
    es_destacado TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1=Producto frecuente o prioritario',
    ruta_imagen VARCHAR(255) NULL DEFAULT 'uploads/productos/default.png',
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_productos_hogar FOREIGN KEY (id_hogar) 
        REFERENCES hogares(id_hogar) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_productos_categoria FOREIGN KEY (id_categoria) 
        REFERENCES categorias(id_categoria) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_codigo_barras (codigo_barras),
    INDEX idx_nombre_producto (id_hogar, nombre_estandar)
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 6. TABLA: producto_alias (Homologación de nombres de tirillas de compra)
-- ----------------------------------------------------------------------------
CREATE TABLE producto_alias (
    id_alias INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_producto INT UNSIGNED NOT NULL,
    id_tienda INT UNSIGNED NULL,
    texto_tirilla VARCHAR(150) NOT NULL COMMENT 'Texto exacto como sale en el recibo POS',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_alias_producto FOREIGN KEY (id_producto) 
        REFERENCES productos(id_producto) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_alias_tienda FOREIGN KEY (id_tienda) 
        REFERENCES tiendas(id_tienda) ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX idx_texto_tirilla (texto_tirilla)
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 7. TABLA: inventario_hogar (Control de despensa y alertas de stock)
-- ----------------------------------------------------------------------------
CREATE TABLE inventario_hogar (
    id_inventario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_hogar INT UNSIGNED NOT NULL,
    id_producto INT UNSIGNED NOT NULL,
    stock_actual DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock_minimo DECIMAL(10,2) NOT NULL DEFAULT 1.00,
    ubicacion_casa VARCHAR(60) NULL DEFAULT 'Alacena' COMMENT 'Alacena, Nevera, Aseo, etc.',
    ultima_revision DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_inventario_hogar FOREIGN KEY (id_hogar) 
        REFERENCES hogares(id_hogar) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_inventario_producto FOREIGN KEY (id_producto) 
        REFERENCES productos(id_producto) ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY uk_hogar_producto (id_hogar, id_producto)
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 8. TABLA: compras (Encabezado de facturas / tiras de mercado)
-- ----------------------------------------------------------------------------
CREATE TABLE compras (
    id_compra INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_hogar INT UNSIGNED NOT NULL,
    id_tienda INT UNSIGNED NOT NULL,
    id_usuario INT UNSIGNED NOT NULL,
    fecha_compra DATE NOT NULL,
    numero_factura VARCHAR(60) NULL,
    total_compra DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    metodo_ingreso ENUM('Manual', 'Foto_Gondola', 'Escaneo_Tirilla') NOT NULL DEFAULT 'Manual',
    ruta_tirilla VARCHAR(255) NULL,
    observaciones TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_compras_hogar FOREIGN KEY (id_hogar) 
        REFERENCES hogares(id_hogar) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_compras_tienda FOREIGN KEY (id_tienda) 
        REFERENCES tiendas(id_tienda) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_compras_usuario FOREIGN KEY (id_usuario) 
        REFERENCES usuarios(id_usuario) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_fecha_compra (id_hogar, fecha_compra)
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 9. TABLA: detalle_compras (Histórico de precios e ítems adquiridos)
-- ----------------------------------------------------------------------------
CREATE TABLE detalle_compras (
    id_detalle INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_compra INT UNSIGNED NOT NULL,
    id_producto INT UNSIGNED NOT NULL,
    cantidad DECIMAL(10,2) NOT NULL DEFAULT 1.00,
    precio_unitario DECIMAL(12,2) NOT NULL,
    precio_unidad_base DECIMAL(12,4) NOT NULL COMMENT 'Precio normalizado por 1g, 1ml o 1u',
    subtotal DECIMAL(12,2) NOT NULL,
    es_solo_cotizacion TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1=Foto en góndola sin comprar aún',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_detalle_compra FOREIGN KEY (id_compra) 
        REFERENCES compras(id_compra) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_detalle_producto FOREIGN KEY (id_producto) 
        REFERENCES productos(id_producto) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_historico_producto (id_producto, precio_unitario)
) ENGINE=InnoDB;

-- ============================================================================
-- VISTAS ANALÍTICAS (Para Modo Góndola y Alertas de Inventario)
-- ============================================================================

-- Vista 1: Mejor precio histórico registrado por producto y tienda
CREATE OR REPLACE VIEW vw_mejores_precios AS
SELECT 
    p.id_hogar,
    p.id_producto,
    p.nombre_estandar,
    p.marca,
    p.codigo_barras,
    p.unidad_base,
    p.contenido_neto,
    t.id_tienda,
    t.nombre AS tienda,
    t.sucursal_zona,
    dc.precio_unitario AS mejor_precio,
    dc.precio_unidad_base AS mejor_precio_unidad_base,
    c.fecha_compra AS fecha_registro
FROM detalle_compras dc
INNER JOIN compras c ON dc.id_compra = c.id_compra
INNER JOIN productos p ON dc.id_producto = p.id_producto
INNER JOIN tiendas t ON c.id_tienda = t.id_tienda
WHERE dc.precio_unidad_base = (
    SELECT MIN(dc2.precio_unidad_base)
    FROM detalle_compras dc2
    INNER JOIN compras c2 ON dc2.id_compra = c2.id_compra
    WHERE dc2.id_producto = p.id_producto
      AND c2.id_hogar = p.id_hogar
);

-- Vista 2: Reporte general de inventario y semáforo de alertas de stock
CREATE OR REPLACE VIEW vw_estado_inventario AS
SELECT 
    ih.id_inventario,
    ih.id_hogar,
    p.id_producto,
    cat.nombre AS categoria,
    p.nombre_estandar,
    p.marca,
    p.es_destacado,
    ih.ubicacion_casa,
    ih.stock_actual,
    ih.stock_minimo,
    CASE 
        WHEN ih.stock_actual <= 0 THEN 'AGOTADO'
        WHEN ih.stock_actual <= ih.stock_minimo THEN 'STOCK_BAJO'
        ELSE 'OPTIMO'
    END AS estado_stock,
    ih.ultima_revision
FROM inventario_hogar ih
INNER JOIN productos p ON ih.id_producto = p.id_producto
INNER JOIN categorias cat ON p.id_categoria = cat.id_categoria
WHERE p.activo = 1;

-- ============================================================================
-- DATOS SEMILLA (Seed Data para pruebas inmediatas)
-- ============================================================================

INSERT INTO hogares (nombre_hogar) VALUES ('Hogar Principal');

-- Contraseña de prueba: Admin123* (Hash BCRYPT válido)
INSERT INTO usuarios (id_hogar, nombre, email, password_hash, rol) VALUES 
(1, 'Administrador Hogar', 'admin@mercado.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT INTO categorias (nombre, icono) VALUES 
('Granos y Despensa', 'bi-box-seam'),
('Lácteos y Huevos', 'bi-egg-fried'),
('Carnes y Proteínas', 'bi-shop'),
('Frutas y Verduras', 'bi-apple'),
('Aseo Hogar', 'bi-stars'),
('Aseo Personal', 'bi-droplet'),
('Bebidas', 'bi-cup-straw');

INSERT INTO tiendas (id_hogar, nombre, sucursal_zona, tipo_tienda) VALUES 
(1, 'Tiendas D1', 'Ciudad Verde', 'Hard Discount'),
(1, 'Ara', 'Prado Verde', 'Hard Discount'),
(1, 'Éxito', 'Mercurio / Centro', 'Supermercado'),
(1, 'Fruver La Cosecha', 'Barrio', 'Plaza/Fruver');

INSERT INTO productos (id_hogar, id_categoria, nombre_estandar, marca, codigo_barras, unidad_base, contenido_neto, es_destacado) VALUES 
(1, 1, 'Arroz Blanco 500g', 'Diana', '7702511000014', 'g', 500.00, 1),
(1, 1, 'Aceite Vegetal 900ml', 'Girasoli', '7702025101018', 'ml', 900.00, 1),
(1, 2, 'Leche Entera Bolsa 1100ml', 'Alpina', '7702001041237', 'ml', 1100.00, 1),
(1, 2, 'Huevos AA Cubeta x30', 'Kikes', '7707234120015', 'u', 30.00, 1),
(1, 5, 'Detergente Líquido 2000ml', 'Fab', '7702006123450', 'ml', 2000.00, 0);

INSERT INTO inventario_hogar (id_hogar, id_producto, stock_actual, stock_minimo, ubicacion_casa) VALUES 
(1, 1, 2.00, 2.00, 'Alacena'),
(1, 2, 0.50, 1.00, 'Alacena'),
(1, 3, 1.00, 2.00, 'Nevera'),
(1, 4, 12.00, 10.00, 'Cocina'),
(1, 5, 0.00, 1.00, 'Zona Lavado');