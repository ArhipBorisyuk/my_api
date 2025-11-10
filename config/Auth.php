<?php
require_once 'Database.php';

class Auth {
    private $conn;

    public function __construct() {
        $this->conn = (new Database())->getConnection();
    }

    // Проверка API-ключа через хеш
    public function checkApiKey($key) {
        $stmt = $this->conn->prepare("SELECT api_key, is_active FROM api_keys WHERE is_active = 1");
        $stmt->execute();
        $keys = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($keys as $row) {
            if (password_verify($key, $row['api_key'])) {
                return true;
            }
        }
        return false;
    }
}
?>
