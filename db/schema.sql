-- -----------------------------------------------------
-- Esquema de base de datos para el Registro de Defectos
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS empleados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero INT NOT NULL UNIQUE,
    nombres VARCHAR(120) NOT NULL,
    apellido_paterno VARCHAR(120) NOT NULL,
    apellido_materno VARCHAR(120) DEFAULT '',
    fecha_ingreso DATE NULL,
    estatus CHAR(1) NOT NULL DEFAULT 'A',
    nombre_puesto VARCHAR(160) NOT NULL,
    supervisor_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_empleados_supervisor FOREIGN KEY (supervisor_id) REFERENCES empleados(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE INDEX idx_empleados_supervisor ON empleados(supervisor_id);
CREATE INDEX idx_empleados_estatus ON empleados(estatus);

CREATE TABLE IF NOT EXISTS clasificaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL UNIQUE,
    descripcion TEXT NULL,
    color_hex VARCHAR(7) NOT NULL DEFAULT '#FFFFFF',
    text_color_hex VARCHAR(7) NOT NULL DEFAULT '#1F2937',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS defectos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(160) NOT NULL,
    descripcion_corta VARCHAR(160) DEFAULT '',
    clasificacion_id INT NOT NULL,
    orden INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_defectos_clasificacion FOREIGN KEY (clasificacion_id) REFERENCES clasificaciones(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE INDEX idx_defectos_clasificacion ON defectos(clasificacion_id);
CREATE INDEX idx_defectos_orden ON defectos(clasificacion_id, orden);

CREATE TABLE IF NOT EXISTS registros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    supervisor_id INT NOT NULL,
    fecha DATE NOT NULL,
    turno TINYINT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_registros_supervisor FOREIGN KEY (supervisor_id) REFERENCES empleados(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE INDEX idx_registros_supervisor ON registros(supervisor_id);
CREATE INDEX idx_registros_fecha ON registros(fecha);

CREATE TABLE IF NOT EXISTS registro_defectos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registro_id INT NOT NULL,
    empleado_id INT NOT NULL,
    defecto_id INT NOT NULL,
    cantidad INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_registro_defectos_registro FOREIGN KEY (registro_id) REFERENCES registros(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_registro_defectos_empleado FOREIGN KEY (empleado_id) REFERENCES empleados(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_registro_defectos_defecto FOREIGN KEY (defecto_id) REFERENCES defectos(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE INDEX idx_registro_detalle_registro ON registro_defectos(registro_id);
CREATE INDEX idx_registro_detalle_empleado ON registro_defectos(empleado_id);
CREATE INDEX idx_registro_detalle_defecto ON registro_defectos(defecto_id);
