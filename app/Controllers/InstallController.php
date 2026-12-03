<?php
// app/Controllers/InstallController.php

class InstallController extends Controller {
    private Database $dbWrapper;
    private PDO $pdo;

    public function __construct() {
        $this->dbWrapper = new Database();
        $this->pdo = $this->dbWrapper->getConnection();
    }

    public static function isSchemaInstalled(PDO $pdo): bool {
        try {
            $t1 = $pdo->query("SHOW TABLES LIKE 'tienda_config'")->fetchColumn();
            $t2 = $pdo->query("SHOW TABLES LIKE 'usuarios_admin'")->fetchColumn();
            if (!$t1 || !$t2) {
                return false;
            }
            $admins = (int)$pdo->query('SELECT COUNT(*) FROM usuarios_admin')->fetchColumn();
            return $admins > 0;
        } catch (Throwable $e) {
            return false;
        }
    }

    public function index(): void {
        if (self::isSchemaInstalled($this->pdo)) {
            header('Location: ?c=Home&a=index');
            exit;
        }

        $this->view('install/index', [
            'dbInfo' => $this->dbWrapper->getDbSummary(),
            'error'  => $_SESSION['install_error'] ?? null,
        ], 'none');
        unset($_SESSION['install_error']);
    }

    public function run(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?c=Install&a=index');
            exit;
        }

        if (self::isSchemaInstalled($this->pdo)) {
            http_response_code(403);
            die('La base de datos ya fue inicializada.');
        }

        $sqlFile = 'schema_cloud.sql';
        if (!file_exists($sqlFile)) {
            $_SESSION['install_error'] = 'No se encontró schema_cloud.sql en el despliegue.';
            header('Location: ?c=Install&a=index');
            exit;
        }

        try {
            $rawSql = file_get_contents($sqlFile);
            $lines = preg_split('/\r\n|\r|\n/', $rawSql ?: '');
            $cleanLines = [];
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if ($trimmed === '' || strpos($trimmed, '--') === 0) {
                    continue;
                }
                $cleanLines[] = $line;
            }
            $statements = preg_split('/;\s*(?:\r\n|\r|\n|$)/', implode("\n", $cleanLines));
            foreach ($statements as $stmtSql) {
                $stmtSql = trim($stmtSql);
                if ($stmtSql !== '') {
                    $this->pdo->exec($stmtSql);
                }
            }

            // Opcional: actualizar email/clave inicial si el usuario ingresó datos propios en el instalador
            $customEmail = trim($_POST['admin_email'] ?? '');
            $customPass  = $_POST['admin_password'] ?? '';
            if ($customEmail !== '' && filter_var($customEmail, FILTER_VALIDATE_EMAIL) && strlen($customPass) >= 6) {
                $stmt = $this->pdo->prepare("UPDATE usuarios_admin SET email = :email, password_hash = :hash WHERE email = 'admin@botinesaltagama.com' LIMIT 1");
                $stmt->execute([
                    ':email' => $customEmail,
                    ':hash'  => password_hash($customPass, PASSWORD_BCRYPT),
                ]);
            }

            header('Location: ?c=Admin&a=login');
            exit;
        } catch (Throwable $e) {
            $_SESSION['install_error'] = 'Error al ejecutar esquema: ' . $e->getMessage();
            header('Location: ?c=Install&a=index');
            exit;
        }
    }
}
