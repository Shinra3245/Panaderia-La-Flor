<?php

// ===== Configuracion de la base de datos =====
// Ajusta estos valores segun tu entorno local (XAMPP por defecto usa
// usuario "root" sin contrasena).
define('SGBD', 'mysql');
define('HOST', 'localhost');
define('DB', 'panaderia');
define('USER', 'root');
define('PASSWORD', '');

define('UPLOADDIR', __DIR__ . '/../uploads/');

// ===== Configuracion del correo (PHPMailer / SMTP) =====
// Reemplaza con tus propias credenciales SMTP. Para Gmail se recomienda
// usar una "Contrasena de aplicacion" y NO subirla a un repositorio publico.
define('MAILSMTP', 'smtp.gmail.com');
define('MAILPORT', '465');
define('MAILUSER', 'tu-correo@gmail.com');
define('MAILPASSWORD', 'tu-app-password');

if (!class_exists('Database')) {
    class Database {
        private $conn;

        public function conectar() {
            if ($this->conn === null) {
                try {
                    $this->conn = new PDO(SGBD . ":host=" . HOST . ";dbname=" . DB . ";charset=utf8", USER, PASSWORD);
                    $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                } catch (PDOException $e) {
                    die("Error de conexión: " . $e->getMessage());
                }
            }
            return $this->conn;
        }
    }
}
