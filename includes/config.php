<?php
// ============================================================
// AquaSense DZ — Configuration
// ============================================================
// Show errors (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 0);  // keep 0 so errors don't break JSON
ini_set('log_errors', 1);

define('DB_HOST', 'localhost');
define('DB_NAME', 'aquasense_dz');
define('DB_USER', 'root');          // Change to your MySQL user
define('DB_PASS', '');              // Change to your MySQL password
define('DB_CHARSET', 'utf8mb4');

define('APP_NAME', 'AquaSense DZ');
define('APP_EMAIL', 'Aquaasensedz@gmail.com');
define('APP_PHONE', '0664584611');
define('APP_VERSION', '2.0');

define('SESSION_LIFETIME', 3600 * 8); // 8 hours
define('OTP_LIFETIME', 300);          // 5 minutes

// ============================================================
// Email OTP Configuration (Free — uses PHP mail())
// Make sure your server has mail() enabled (XAMPP: use SendMail or SMTP)
// ============================================================
define('MAIL_FROM_NAME',  'AquaSense DZ');
define('MAIL_FROM_EMAIL', 'noreply@aquasensedz.dz'); // Change to your domain email

// Supported languages
define('SUPPORTED_LANGS', ['ar', 'fr', 'en']);
define('DEFAULT_LANG', 'fr');

// ============================================================
// PDO Connection (Singleton)
// ============================================================
class DB {
    private static ?PDO $pdo = null;

    public static function get(): PDO {
        if (self::$pdo === null) {
            $dsn = 'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset='.DB_CHARSET;
            try {
                self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (\PDOException $e) {
                error_log('AquaSense DB Connection failed: ' . $e->getMessage());
                // Return a friendly JSON error instead of crashing
                if (!headers_sent()) {
                    header('Content-Type: application/json; charset=utf-8');
                }
                die(json_encode(['ok' => false, 'msg' => 'Connexion à la base de données impossible. Vérifiez config.php et que MySQL est démarré.', 'error' => $e->getMessage()]));
            }
        }
        return self::$pdo;
    }

    public static function query(string $sql, array $params = []): \PDOStatement {
        $stmt = self::get()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function one(string $sql, array $params = []): ?array {
        $row = self::query($sql, $params)->fetch();
        return $row ?: null;
    }

    public static function all(string $sql, array $params = []): array {
        return self::query($sql, $params)->fetchAll();
    }

    public static function insert(string $sql, array $params = []): int {
        self::query($sql, $params);
        return (int) self::get()->lastInsertId();
    }
}

// ============================================================
// Session & Auth helpers
// ============================================================
function startSecureSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_strict_mode', 1);
        session_start();
    }
}

function currentUser(): ?array {
    return $_SESSION['user'] ?? null;
}

function requireLogin(): void {
    if (!currentUser()) {
        header('Location: index.php');
        exit;
    }
}

function jsonResponse(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// ============================================================
// Language helper
// ============================================================
function getLang(): string {
    $lang = $_SESSION['lang'] ?? $_COOKIE['lang'] ?? DEFAULT_LANG;
    return in_array($lang, SUPPORTED_LANGS) ? $lang : DEFAULT_LANG;
}

function t_lang(array $strings): string {
    $lang = getLang();
    return $strings[$lang] ?? $strings['fr'] ?? $strings['ar'] ?? reset($strings);
}
