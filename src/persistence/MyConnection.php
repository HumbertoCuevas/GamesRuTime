<?php
class MyConnetion {
    private ?PDO $pdo = null;
    private string $host;
    private string $user;
    private string $password;
    private string $database;
    private int $port;
    private static ?MyConnetion $instance = null;
    public static function getInstance(): self {
        if (self::$instance === null) self::$instance = new self();
        return self::$instance;
    }
    private function __construct(string $host='127.0.0.1', string $user='sega_admin', string $password='SegaStore#2026!Db', string $database='sega_juegos', int $port=3306) {
        $this->host = getenv('DB_HOST') ?: $host;
        $this->user = getenv('DB_USER') !== false ? getenv('DB_USER') : $user;
        $this->password = getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : $password;
        $this->database = getenv('DB_NAME') ?: $database;
        $this->port = (int) (getenv('DB_PORT') ?: $port);
    }
    public function connect(): PDO {
        if ($this->pdo === null) {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->database};charset=utf8mb4";
            try {
                $this->pdo = new PDO($dsn, $this->user, $this->password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $ex) {
                SimpleLogger::getInstance()->error('Fallo la conexion a MariaDB', ['error'=>$ex->getMessage()]);
                throw new RuntimeException('No se pudo conectar a MariaDB. Importa el SQL y revisa MyConnection.php.');
            }
        }
        return $this->pdo;
    }
    public function query(string $sql, array $params=[]): array {
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    public function execute(string $sql, array $params=[]): int {
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }
    public function close(): void { $this->pdo = null; }
}
