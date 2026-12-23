<?php
/**
 * Database
 *
 * Lightweight JSON flat-file repository powering the ABRA TECH storefront out
 * of the box with zero database setup required.
 *
 * ---------------------------------------------------------------------------
 * Optional MySQL / PDO Migration Guide
 * ---------------------------------------------------------------------------
 * To switch from JSON/CSV/TXT to MySQL later without rewriting page templates,
 * keep the public API identical:
 *   - getProducts(): array
 *   - appendLine(string $filename, string $line): void
 *   - saveOrder(array $order): void
 *
 * Recommended schema when migrating:
 *   CREATE TABLE products (
 *     id INT PRIMARY KEY AUTO_INCREMENT,
 *     slug VARCHAR(191) UNIQUE NOT NULL,
 *     name VARCHAR(255) NOT NULL,
 *     brand VARCHAR(100) NOT NULL,
 *     category VARCHAR(100) NOT NULL,
 *     category_slug VARCHAR(100) NOT NULL,
 *     price DECIMAL(10,2) NOT NULL,
 *     sale_price DECIMAL(10,2) NOT NULL,
 *     stock INT NOT NULL DEFAULT 0,
 *     badge VARCHAR(64) NULL,
 *     image VARCHAR(255) NOT NULL,
 *     spec JSON NULL,
 *     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
 *   );
 *
 *   CREATE TABLE orders (
 *     id VARCHAR(40) PRIMARY KEY,
 *     created_at DATETIME NOT NULL,
 *     nom VARCHAR(160) NOT NULL,
 *     telephone VARCHAR(40) NOT NULL,
 *     ville VARCHAR(100) NOT NULL,
 *     adresse TEXT NOT NULL,
 *     paiement VARCHAR(80) NOT NULL,
 *     articles TEXT NOT NULL,
 *     total DECIMAL(10,2) NOT NULL,
 *     notes TEXT NULL
 *   );
 *
 *   CREATE TABLE contact_messages (
 *     id INT PRIMARY KEY AUTO_INCREMENT,
 *     created_at DATETIME NOT NULL,
 *     nom VARCHAR(160) NOT NULL,
 *     email VARCHAR(191) NULL,
 *     message TEXT NOT NULL
 *   );
 *
 *   CREATE TABLE newsletter_subscribers (
 *     id INT PRIMARY KEY AUTO_INCREMENT,
 *     created_at DATETIME NOT NULL,
 *     email VARCHAR(191) UNIQUE NOT NULL
 *   );
 *
 * Tip: Instantiate PDO with PDO::ERRMODE_EXCEPTION and prepared statements,
 * then map rows in getProducts() so ProductManager, CartManager, and all
 * views continue working seamlessly.
 */
class Database
{
    private string $dataDir;
    private array $products = [];
    private array $allowedFiles = ['messages.txt', 'newsletter.txt'];

    /**
     * Optional PDO handle reserved for future MySQL migration.
     * Remains null while running in flat-file JSON mode.
     */
    private ?PDO $pdo = null;

    public function __construct(string $dataDir, ?PDO $pdo = null)
    {
        $this->dataDir = rtrim($dataDir, '/');
        $this->pdo = $pdo;
        $this->loadProducts();
    }

    /**
     * Whether the repository is currently backed by a PDO/MySQL connection.
     */
    public function isSqlEnabled(): bool
    {
        return $this->pdo instanceof PDO;
    }

    private function loadProducts(): void
    {
        if ($this->pdo instanceof PDO) {
            // Future MySQL path:
            // $stmt = $this->pdo->query('SELECT * FROM products ORDER BY id ASC');
            // $this->products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return;
        }

        $file = $this->dataDir . '/products.json';
        if (is_file($file)) {
            $json = file_get_contents($file);
            $decoded = json_decode($json, true);
            $this->products = is_array($decoded) ? $decoded : [];
        }
    }

    /**
     * Return all catalog products.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getProducts(): array
    {
        return $this->products;
    }

    /**
     * Append a sanitized line to an allowlisted flat-file log
     * (messages.txt or newsletter.txt).
     */
    public function appendLine(string $filename, string $line): void
    {
        if (!in_array($filename, $this->allowedFiles, true)) {
            return;
        }
        $path = $this->dataDir . '/' . $filename;
        $cleanLine = strip_tags($line);
        file_put_contents($path, $cleanLine . PHP_EOL, FILE_APPEND | LOCK_EX);
    }

    /**
     * Persist an order safely to data/commandes.csv with CSV formula escaping.
     *
     * @param array<string, mixed> $order
     */
    public function saveOrder(array $order): void
    {
        $path = $this->dataDir . '/commandes.csv';
        $isNew = !is_file($path);
        $fh = fopen($path, 'a');
        if ($fh === false) {
            return;
        }
        if ($isNew) {
            fputcsv($fh, ['order_id', 'date', 'nom', 'telephone', 'ville', 'adresse', 'paiement', 'articles', 'total', 'notes']);
        }

        $sanitizeCsv = static function ($value): string {
            $value = strip_tags((string)$value);
            if (preg_match('/^[=\-+@]/', $value)) {
                return "'" . $value;
            }
            return $value;
        };

        fputcsv($fh, [
            $sanitizeCsv($order['id']),
            $sanitizeCsv($order['date']),
            $sanitizeCsv($order['nom']),
            $sanitizeCsv($order['telephone']),
            $sanitizeCsv($order['ville']),
            $sanitizeCsv($order['adresse']),
            $sanitizeCsv($order['paiement']),
            $sanitizeCsv($order['articles']),
            $sanitizeCsv($order['total']),
            $sanitizeCsv($order['notes'] ?? ''),
        ]);
        fclose($fh);
    }
}
