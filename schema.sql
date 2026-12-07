-- =========================================================================
-- BOTINES ALTA GAMA - Base de Datos Completa (Reinicio desde cero)
-- Arquitectura Full-Stack MVC (PHP 8 + MySQL PDO + Tailwind Panther Theme)
-- =========================================================================

CREATE DATABASE IF NOT EXISTS tienda_calzado CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tienda_calzado;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS media_assets;
DROP TABLE IF EXISTS app_sessions;
DROP TABLE IF EXISTS pedido_items;
DROP TABLE IF EXISTS pedidos;
DROP TABLE IF EXISTS clientes;
DROP TABLE IF EXISTS resenas;
DROP TABLE IF EXISTS reel_comentarios;
DROP TABLE IF EXISTS reels;
DROP TABLE IF EXISTS hero_slides;
DROP TABLE IF EXISTS producto_variantes;
DROP TABLE IF EXISTS producto_tecnologias;
DROP TABLE IF EXISTS producto_imagenes;
DROP TABLE IF EXISTS productos;
DROP TABLE IF EXISTS tecnologias;
DROP TABLE IF EXISTS colores;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS cupones;
DROP TABLE IF EXISTS anuncios;
DROP TABLE IF EXISTS faqs;
DROP TABLE IF EXISTS guias_talles;
DROP TABLE IF EXISTS tienda_config;
DROP TABLE IF EXISTS usuarios_admin;

SET FOREIGN_KEY_CHECKS = 1;

-- 1. Usuarios Administradores
CREATE TABLE usuarios_admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    rol ENUM('superadmin', 'editor', 'operador') NOT NULL DEFAULT 'superadmin',
    activo TINYINT(1) NOT NULL DEFAULT 1,
    ultimo_acceso TIMESTAMP NULL DEFAULT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Configuración Global de la Tienda, Pagos y Envíos
CREATE TABLE tienda_config (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_tienda VARCHAR(150) NOT NULL DEFAULT 'BOTINES ALTA GAMA',
    subtitulo_tienda VARCHAR(200) NOT NULL DEFAULT 'Botines & Ropa Deportiva Oficial',
    usuario_social VARCHAR(100) NOT NULL DEFAULT 'botines_altagama.ok',
    whatsapp_numero VARCHAR(40) NOT NULL DEFAULT '54923992528515',
    whatsapp_mensaje_default VARCHAR(255) NOT NULL DEFAULT 'Hola! Quisiera hablar con un asesor de Botines Alta Gama.',
    email_contacto VARCHAR(150) NOT NULL DEFAULT 'ventas@botinesaltagama.com',
    splash_activo TINYINT(1) NOT NULL DEFAULT 1,
    splash_titulo VARCHAR(150) NOT NULL DEFAULT 'BIENVENIDO A BOTINES ALTA GAMA',
    splash_subtitulo VARCHAR(255) NOT NULL DEFAULT 'Botines de Élite & Ropa Deportiva Pro · 6 Cuotas Sin Interés · 15% OFF Transferencia.',
    descuento_transferencia_pct DECIMAL(5,2) NOT NULL DEFAULT 15.00,
    cuotas_sin_interes INT NOT NULL DEFAULT 6,
    envio_gratis_desde DECIMAL(12,2) NOT NULL DEFAULT 150000.00,
    envio_costo_base DECIMAL(12,2) NOT NULL DEFAULT 8500.00,
    envio_costo_preferencial DECIMAL(12,2) NOT NULL DEFAULT 6500.00,
    envio_prefijos_preferenciales VARCHAR(100) NOT NULL DEFAULT '1,8',
    transferencia_alias VARCHAR(120) NOT NULL DEFAULT 'BOTINES.ALTAGAMA.MP',
    transferencia_cvu VARCHAR(120) NOT NULL DEFAULT '0000003100084920174621',
    transferencia_titular VARCHAR(150) NOT NULL DEFAULT 'Botines Alta Gama',
    mp_activo TINYINT(1) NOT NULL DEFAULT 1,
    mp_modo ENUM('sandbox', 'produccion') NOT NULL DEFAULT 'sandbox',
    mp_public_key VARCHAR(255) NOT NULL DEFAULT '',
    mp_access_token VARCHAR(255) NOT NULL DEFAULT '',
    footer_texto VARCHAR(255) NOT NULL DEFAULT '© 2026 BOTINES ALTA GAMA · Argentina',
    hero_modo VARCHAR(30) NOT NULL DEFAULT 'hibrido',
    hero_rotar_orden TINYINT(1) NOT NULL DEFAULT 1,
    hero_intervalo_seg INT NOT NULL DEFAULT 5,
    inicio_sliders_categoria TINYINT(1) NOT NULL DEFAULT 1,
    placas_categoria_colores_json TEXT DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Anuncios (Barra Superior y Marquesina del Slider)
CREATE TABLE anuncios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ubicacion ENUM('top_bar', 'hero_marquee') NOT NULL DEFAULT 'top_bar',
    texto VARCHAR(255) NOT NULL,
    icono_emoji VARCHAR(20) DEFAULT '',
    color_punto ENUM('amberGold', 'amberBright', 'emeraldDeal', 'mpBlue') DEFAULT 'amberGold',
    orden INT NOT NULL DEFAULT 0,
    activo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Categorías (Superficies de Botines e Indumentaria)
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo ENUM('botines', 'ropa') NOT NULL DEFAULT 'botines',
    nombre VARCHAR(120) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    descripcion VARCHAR(255) DEFAULT NULL,
    orden INT NOT NULL DEFAULT 0,
    activo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Colores Maestros (con Hex para Swatches y Filtros)
CREATE TABLE colores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL UNIQUE,
    hex_color VARCHAR(20) NOT NULL DEFAULT '#111115',
    orden INT NOT NULL DEFAULT 0,
    activo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tecnologías / Etiquetas de Filtrado
CREATE TABLE tecnologias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    orden INT NOT NULL DEFAULT 0,
    activo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Productos (Botines & Ropa Deportiva)
CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(40) UNIQUE DEFAULT NULL,
    tipo ENUM('botines', 'ropa') NOT NULL DEFAULT 'botines',
    categoria_id INT DEFAULT NULL,
    nombre VARCHAR(200) NOT NULL,
    marca VARCHAR(100) DEFAULT '',
    descripcion TEXT,
    precio_lista DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    es_oferta TINYINT(1) NOT NULL DEFAULT 0,
    calificacion DECIMAL(3,1) NOT NULL DEFAULT 5.0,
    badges_json TEXT,
    specs_json TEXT,
    imagen_principal TEXT DEFAULT NULL,
    og_imagen_url TEXT DEFAULT NULL,
    estado_publicacion ENUM('activo', 'pausado', 'oculto') NOT NULL DEFAULT 'activo',
    destacado TINYINT(1) NOT NULL DEFAULT 0,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Galería de Imágenes por Producto (Zoom 2.2x y Miniaturas)
CREATE TABLE producto_imagenes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    url_imagen TEXT NOT NULL,
    orden INT NOT NULL DEFAULT 0,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Relación Productos <-> Tecnologías
CREATE TABLE producto_tecnologias (
    producto_id INT NOT NULL,
    tecnologia_id INT NOT NULL,
    PRIMARY KEY (producto_id, tecnologia_id),
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE,
    FOREIGN KEY (tecnologia_id) REFERENCES tecnologias(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Variantes de Productos (Talle + Color + Stock + SKU)
CREATE TABLE producto_variantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    talle VARCHAR(20) NOT NULL,
    color_id INT DEFAULT NULL,
    color_nombre VARCHAR(60) NOT NULL,
    color_hex VARCHAR(20) NOT NULL DEFAULT '#111115',
    stock INT NOT NULL DEFAULT 0,
    sku VARCHAR(100) DEFAULT NULL,
    UNIQUE KEY uk_prod_talle_color (producto_id, talle, color_nombre),
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE,
    FOREIGN KEY (color_id) REFERENCES colores(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Hero Slider Principal (Slides configurables vinculados a productos)
CREATE TABLE hero_slides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_orden VARCHAR(10) NOT NULL DEFAULT '01',
    producto_id INT NOT NULL,
    etiqueta_categoria VARCHAR(120) NOT NULL,
    nombre_corto_tab VARCHAR(60) NOT NULL,
    badge VARCHAR(60) NOT NULL DEFAULT 'DESTACADO',
    tecnologia_destacada VARCHAR(150) NOT NULL DEFAULT '',
    filtro_tipo ENUM('all', 'botines', 'ropa') NOT NULL DEFAULT 'botines',
    filtro_categoria VARCHAR(120) DEFAULT '',
    filtro_tag VARCHAR(120) DEFAULT '',
    orden INT NOT NULL DEFAULT 0,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Reels en Acción 9:16
CREATE TABLE reels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    categoria VARCHAR(80) NOT NULL DEFAULT 'Pruebas en Cancha',
    duracion VARCHAR(20) NOT NULL DEFAULT '0:15',
    vistas INT NOT NULL DEFAULT 0,
    likes INT NOT NULL DEFAULT 0,
    imagen_portada TEXT NOT NULL,
    video_url TEXT DEFAULT NULL,
    orden INT NOT NULL DEFAULT 0,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Comentarios de Reels
CREATE TABLE reel_comentarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reel_id INT NOT NULL,
    autor VARCHAR(100) NOT NULL,
    comentario TEXT NOT NULL,
    aprobado TINYINT(1) NOT NULL DEFAULT 1,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reel_id) REFERENCES reels(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. Reseñas Verificadas de Productos
CREATE TABLE resenas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    autor VARCHAR(100) NOT NULL,
    estrellas TINYINT NOT NULL DEFAULT 5,
    comentario TEXT NOT NULL,
    aprobado TINYINT(1) NOT NULL DEFAULT 1,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. Cupones de Descuento
CREATE TABLE cupones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) NOT NULL UNIQUE,
    descripcion VARCHAR(200) DEFAULT '',
    porcentaje_descuento DECIMAL(5,2) NOT NULL DEFAULT 10.00,
    monto_minimo DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    usos_actuales INT NOT NULL DEFAULT 0,
    usos_maximos INT DEFAULT NULL,
    fecha_expiracion DATE DEFAULT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 16. Ayuda, Cambios & FAQ
CREATE TABLE faqs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    icono VARCHAR(20) NOT NULL DEFAULT '✨',
    pregunta VARCHAR(200) NOT NULL,
    respuesta TEXT NOT NULL,
    orden INT NOT NULL DEFAULT 0,
    activo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 17. Guía de Talles Dual (Botines & Ropa)
CREATE TABLE guias_talles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo ENUM('botines', 'ropa') NOT NULL DEFAULT 'botines',
    col1 VARCHAR(30) NOT NULL,
    col2 VARCHAR(30) NOT NULL,
    col3 VARCHAR(30) NOT NULL,
    col4 VARCHAR(30) NOT NULL,
    orden INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 18. Clientes
CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telefono VARCHAR(50) DEFAULT '',
    dni VARCHAR(30) DEFAULT '',
    direccion VARCHAR(255) DEFAULT '',
    codigo_postal VARCHAR(20) DEFAULT '',
    localidad VARCHAR(100) DEFAULT '',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 19. Pedidos y Tracking
CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo_tracking VARCHAR(30) NOT NULL UNIQUE,
    cliente_id INT NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    cupon_codigo VARCHAR(50) DEFAULT NULL,
    descuento_cupon DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    descuento_metodo DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    costo_envio DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    total DECIMAL(12,2) NOT NULL,
    metodo_pago ENUM('mercadopago', 'transferencia', 'efectivo') NOT NULL,
    mp_submetodo VARCHAR(30) DEFAULT NULL,
    mp_cuotas INT NOT NULL DEFAULT 1,
    estado_pago ENUM('pendiente', 'pagado', 'rechazado', 'cancelado') NOT NULL DEFAULT 'pendiente',
    estado_envio ENUM('preparacion', 'control_calidad', 'despachado', 'entregado', 'retira_local') NOT NULL DEFAULT 'preparacion',
    tracking_paso TINYINT NOT NULL DEFAULT 1,
    eta_envio VARCHAR(150) NOT NULL DEFAULT 'Despacho en 24hs hábiles',
    comprobante_archivo TEXT DEFAULT NULL,
    datos_extra TEXT DEFAULT NULL,
    fecha_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 20. Ítems de Pedidos
CREATE TABLE pedido_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT DEFAULT NULL,
    variante_id INT DEFAULT NULL,
    producto_nombre VARCHAR(200) NOT NULL,
    talle VARCHAR(20) NOT NULL,
    color VARCHAR(60) NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE SET NULL,
    FOREIGN KEY (variante_id) REFERENCES producto_variantes(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 21. Sesiones Persistentes Serverless (Vercel + Balanceadores)
CREATE TABLE app_sessions (
    id VARCHAR(128) NOT NULL PRIMARY KEY,
    data MEDIUMTEXT NOT NULL,
    last_access TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_sessions_last_access (last_access)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 22. Archivos Multimedia en Base de Datos (Imágenes cloud sin disco persistente)
CREATE TABLE media_assets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_archivo VARCHAR(180) NOT NULL,
    mime_type VARCHAR(80) NOT NULL,
    size_bytes INT NOT NULL DEFAULT 0,
    contenido LONGBLOB NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================================
-- SEMILLA MÍNIMA ESTRUCTURAL (Catálogo, Reels, Sliders, Pedidos, etc. VACÍOS)
-- =========================================================================

-- Administrador inicial (Credenciales: admin@botinesaltagama.com / Pantera2026!)
INSERT INTO usuarios_admin (nombre, email, password_hash, rol, activo) VALUES
('Administrador Pantera', 'admin@botinesaltagama.com', '$2y$10$2u3VwH2T9y5oEQ8lUNf8g.SrLxrtp7Bi3mrBuMKUPa1d.YtYA9adS', 'superadmin', 1);

-- Fila única de configuración base (100% editable desde Admin -> Configuración)
INSERT INTO tienda_config (id) VALUES (1);
