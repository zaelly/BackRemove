<?php

namespace Config;

use mysqli;

class Database {
    private static $instance = null;

    public static function getConnection() {
        if (self::$instance === null) {
            // Lendo as variáveis do $_ENV carregadas pelo Dotenv no public/index.php
            $host = $_ENV['database.default.hostname'];
            $user = $_ENV['database.default.username'];
            $pass = $_ENV['database.default.password'];
            $db   = $_ENV['database.default.database'];
            $port = $_ENV['database.default.port'];

            self::$instance = new mysqli($host, $user, $pass, $db, $port);

            if (self::$instance->connect_error) {
                die("Erro de Conexão: " . self::$instance->connect_error);
            }
        }
        return self::$instance;
    }
}