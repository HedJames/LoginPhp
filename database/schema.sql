-- Sistema de Autenticación OTP y Auditoría
-- Ejecutar en MySQL/MariaDB (compatible con importación en phpMyAdmin)

CREATE DATABASE IF NOT EXISTS login_otp_db; -- Crea base de datos solo si no existe

-- Tabla de usuarios
CREATE TABLE login_otp_db.users (
    id INT AUTO_INCREMENT PRIMARY KEY,     -- Autoincrementador de id
    email VARCHAR(255) UNIQUE NOT NULL,    -- correo electrónico
    password_hash VARCHAR(255) NOT NULL,   -- Hash de la contraseña
    must_change_password TINYINT(1) DEFAULT 0, -- 1 = debe cambiar la contraseña
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- Fecha de creación del usuario
    locked_until DATETIME NULL, -- Fecha/hora hasta la cual estará bloqueada la cuenta
    failed_attempts INT DEFAULT 0,  -- Contador de intentos fallidos consecutivos
    INDEX idx_email (email), -- Busqueda rápida por email
    INDEX idx_locked (locked_until)  -- Busqueda rápida por cuentas bloqueadas
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de códigos OTP
CREATE TABLE login_otp_db.otp_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,       -- Autoincrementador de id
    user_id INT NOT NULL,                    -- Relación con el usuario
    code VARCHAR(6) NOT NULL,                -- Código de 6 dígitos
    expires_at DATETIME NOT NULL,            -- Fecha/hora de expiración del código
    used TINYINT(1) DEFAULT 0,               -- 0 = no usado, 1 = ya usado
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,    -- 
    FOREIGN KEY (user_id) REFERENCES login_otp_db.users(id) ON DELETE CASCADE,
    INDEX idx_user_used (user_id, used),  -- Búsqueda rápida: OTPs de un usuario que aún no se usaron
    INDEX idx_expires (expires_at)   -- Ayuda a consultas de limpieza (borrar OTPs vencidos)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de auditoría
CREATE TABLE login_otp_db.audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,     -- Autoincrementador de id
    user_id INT NULL,                      --          
    action VARCHAR(50) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,         -- Soporta IPv4 e IPv6
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,  -- Momento exacto en donde ocurre la acción
    FOREIGN KEY (user_id) REFERENCES login_otp_db.users(id) ON DELETE SET NULL, -- los valores de user_id deben existir en la columna 
                                                                                -- id de la tabla users de la misma base de datos
    INDEX idx_action (action),
    INDEX idx_user_created (user_id, created_at),
    INDEX idx_ip_created (ip_address(45), created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla para bloqueo por IP (intentos fallidos)
CREATE TABLE login_otp_db.login_attempts_ip (
    id INT AUTO_INCREMENT PRIMARY KEY,                -- Autoincrementador de id
    ip_address VARCHAR(45) NOT NULL,        -- Soporta IPv4 e IPv6
    attempt_count INT DEFAULT 0,            -- Intentos fallidos acumulados
    locked_until DATETIME NULL,             -- Si no es NULL → IP bloqueada hasta esa fecha/hora
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, 
    UNIQUE KEY uk_ip (ip_address)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de empleados para el módulo Recursos Humanos
CREATE TABLE IF NOT EXISTS login_otp_db.employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    type ENUM('instructor', 'desarrollador', 'administrador', 'asistente') DEFAULT 'instructor',
    position VARCHAR(150) NOT NULL,
    department VARCHAR(100) NOT NULL,
    status ENUM('activo', 'inactivo') DEFAULT 'activo',
    hire_date DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_type (type),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO login_otp_db.employees (name, email, type, position, department, status, hire_date) VALUES
('Carlos Perez', 'carlos@ejemplo.com', 'instructor', 'Coordinador de Contenido', 'Desarrollo', 'activo', '2024-01-10');


CREATE TABLE IF NOT EXISTS login_otp_db.landing_statistics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_type ENUM('visit', 'product_click') NOT NULL,
    product_key VARCHAR(100) NULL,
    product_name VARCHAR(255) NULL,
    ip_address VARCHAR(45) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_event_type (event_type),
    INDEX idx_product_key (product_key),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
