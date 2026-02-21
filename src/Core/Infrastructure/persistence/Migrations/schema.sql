-- Crear base de datos
CREATE DATABASE IF NOT EXISTS mantenimiento_hvac 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE mantenimiento_hvac;

-- ============================================
-- TABLAS MAESTRAS
-- ============================================

-- Sedes (clínicas)
CREATE TABLE sedes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre_sede VARCHAR(100) NOT NULL,
    direccion VARCHAR(255),
    telefono VARCHAR(20),
    responsable_nombre VARCHAR(100),
    responsable_cargo VARCHAR(50),
    estado ENUM('activa', 'inactiva') DEFAULT 'activa',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Ubicaciones (sótanos, pisos, azoteas)
CREATE TABLE ubicaciones (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sede_id INT NOT NULL,
    tipo_ubicacion ENUM('sotano', 'piso', 'azotea', 'cochera', 'techo') NOT NULL,
    numero_piso VARCHAR(20), -- -2, -1, 0, 1, 2, 3, 'azotea'
    descripcion VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sede_id) REFERENCES sedes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tipos de sistema (split, vrf, chiller, etc)
CREATE TABLE tipos_sistema (
    id INT PRIMARY KEY AUTO_INCREMENT,
    codigo VARCHAR(30) UNIQUE NOT NULL,
    nombre VARCHAR(50) NOT NULL,
    descripcion TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Técnicos
CREATE TABLE tecnicos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre_completo VARCHAR(100) NOT NULL,
    documento_identidad VARCHAR(20) UNIQUE,
    licencia VARCHAR(50),
    especialidad VARCHAR(100),
    telefono VARCHAR(20),
    email VARCHAR(100),
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLAS PRINCIPALES
-- ============================================

-- Sistemas (antes "equipos")
CREATE TABLE sistemas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    codigo_sistema VARCHAR(50) UNIQUE NOT NULL,
    nombre_sistema VARCHAR(100) NOT NULL,
    tipo_sistema_id INT NOT NULL,
    sede_id INT NOT NULL,
    capacidad_total DECIMAL(10,2), -- BTU
    frecuencia_mantenimiento ENUM('mensual', 'bimestral', 'trimestral', 'semestral') DEFAULT 'trimestral',
    estado ENUM('activo', 'inactivo', 'mantenimiento', 'baja') DEFAULT 'activo',
    fecha_instalacion DATE,
    proximo_mantenimiento DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tipo_sistema_id) REFERENCES tipos_sistema(id),
    FOREIGN KEY (sede_id) REFERENCES sedes(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Componentes (evaporadores, condensadores, fan coils, etc)
CREATE TABLE componentes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tipo_componente ENUM(
        'condensador',
        'evaporador', 
        'unidad_exterior',
        'unidad_interior',
        'chiller',
        'fan_coil',
        'torre_enfriamiento',
        'unidad_paquete',
        'controlador',
        'compresor'
    ) NOT NULL,
    numero_serie VARCHAR(100) UNIQUE NOT NULL,
    marca VARCHAR(50),
    modelo VARCHAR(50),
    capacidad_btu DECIMAL(10,2),
    tipo_refrigerante VARCHAR(30),
    consumo_electrico DECIMAL(10,2), -- kW
    fecha_fabricacion DATE,
    estado ENUM('activo', 'inactivo', 'reemplazado', 'reparacion') DEFAULT 'activo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_tipo (tipo_componente),
    INDEX idx_serie (numero_serie)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Relación Sistema-Componentes (N:M)
CREATE TABLE sistema_componentes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sistema_id INT NOT NULL,
    componente_id INT NOT NULL,
    capacidad_asignada DECIMAL(10,2), -- BTU asignados (para VRF/Chiller)
    zona_instalacion VARCHAR(100),
    posicion_red INT, -- Para VRF (dirección)
    fecha_asignacion DATE NOT NULL,
    es_activo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sistema_id) REFERENCES sistemas(id) ON DELETE CASCADE,
    FOREIGN KEY (componente_id) REFERENCES componentes(id) ON DELETE RESTRICT,
    UNIQUE KEY unique_componente_sistema (sistema_id, componente_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLAS DE MANTENIMIENTO
-- ============================================

-- Reportes de mantenimiento (cabecera)
CREATE TABLE reportes_mantenimiento (
    id INT PRIMARY KEY AUTO_INCREMENT,
    codigo_reporte VARCHAR(30) UNIQUE NOT NULL,
    sistema_id INT NOT NULL,
    tecnico_id INT NOT NULL,
    tipo_mantenimiento ENUM('preventivo', 'correctivo', 'emergencia', 'diagnostico') NOT NULL,
    fecha_inicio DATETIME NOT NULL,
    fecha_fin DATETIME,
    horas_trabajo DECIMAL(5,2),
    observaciones TEXT,
    recomendaciones TEXT,
    firma_digital TEXT, -- Base64 de la firma
    estado_reporte ENUM('programado', 'en_proceso', 'completado', 'cancelado') DEFAULT 'programado',
    proximo_mantenimiento DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (sistema_id) REFERENCES sistemas(id),
    FOREIGN KEY (tecnico_id) REFERENCES tecnicos(id),
    INDEX idx_fecha (fecha_inicio),
    INDEX idx_codigo (codigo_reporte)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Actividades por componente
CREATE TABLE reporte_actividades (
    id INT PRIMARY KEY AUTO_INCREMENT,
    reporte_id INT NOT NULL,
    componente_id INT NOT NULL,
    actividad_realizada TEXT NOT NULL,
    estado_pre_mantenimiento VARCHAR(50),
    estado_post_mantenimiento VARCHAR(50),
    mediciones_antes JSON, -- {temperatura: 25, presion: 120}
    mediciones_despues JSON,
    fotos_antes JSON,
    fotos_despues JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reporte_id) REFERENCES reportes_mantenimiento(id) ON DELETE CASCADE,
    FOREIGN KEY (componente_id) REFERENCES componentes(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Mediciones específicas
CREATE TABLE reporte_mediciones (
    id INT PRIMARY KEY AUTO_INCREMENT,
    reporte_id INT NOT NULL,
    tipo_medicion VARCHAR(30) NOT NULL,
    punto_medicion VARCHAR(100),
    valor_antes DECIMAL(10,2),
    valor_despues DECIMAL(10,2),
    unidad VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reporte_id) REFERENCES reportes_mantenimiento(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Repuestos utilizados
CREATE TABLE reporte_repuestos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    reporte_id INT NOT NULL,
    actividad_id INT,
    codigo_repuesto VARCHAR(50),
    descripcion VARCHAR(255) NOT NULL,
    cantidad DECIMAL(10,2) NOT NULL,
    unidad VARCHAR(20) DEFAULT 'unidad',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reporte_id) REFERENCES reportes_mantenimiento(id) ON DELETE CASCADE,
    FOREIGN KEY (actividad_id) REFERENCES reporte_actividades(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Checklist por reporte
CREATE TABLE reporte_checklist (
    id INT PRIMARY KEY AUTO_INCREMENT,
    reporte_id INT NOT NULL,
    item VARCHAR(255) NOT NULL,
    estado ENUM('ok', 'revisar', 'reparar', 'no_aplica') NOT NULL,
    observacion TEXT,
    orden INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reporte_id) REFERENCES reportes_mantenimiento(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- DATOS INICIALES
-- ============================================

-- Tipos de sistema
INSERT INTO tipos_sistema (codigo, nombre, descripcion) VALUES
('SPLIT', 'Split Individual', '1 condensador + 1 evaporador'),
('MULTI', 'Multi-Split', '1 condensador + 2-4 evaporadores'),
('VRF', 'VRF/VRV', 'Sistema de volumen de refrigerante variable'),
('CHILLER', 'Chiller', 'Sistema central con enfriadora de agua'),
('PAQUETE', 'Paquete', 'Equipo compacto todo-en-uno');

-- Sede inicial
INSERT INTO sedes (nombre_sede, direccion) VALUES
('Clínica Principal', 'Av. Principal 123');

-- Ubicaciones iniciales
INSERT INTO ubicaciones (sede_id, tipo_ubicacion, numero_piso, descripcion) VALUES
(1, 'sotano', '-2', 'Sótano 2 - Sala de máquinas'),
(1, 'sotano', '-1', 'Sótano 1 - Archivo'),
(1, 'piso', '1', 'Piso 1 - Recepción'),
(1, 'piso', '2', 'Piso 2 - Consultorios'),
(1, 'piso', '3', 'Piso 3 - Hospitalización'),
(1, 'piso', '4', 'Piso 4 - Administración'),
(1, 'azotea', 'azotea', 'Azotea - Equipos exteriores');

-- Técnico inicial
INSERT INTO tecnicos (nombre_completo, documento_identidad, licencia, especialidad) VALUES
('Juan Pérez', '12345678', 'HVAC-001', 'Sistemas VRF');