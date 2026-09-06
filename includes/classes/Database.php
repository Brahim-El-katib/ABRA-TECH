<?php
class Database
{
    private string $dataDir;
    private array $products = [];
    private array $allowedFiles = ['messages.txt', 'newsletter.txt'];

    public function __construct(string $dataDir)
    {
        $this->dataDir = rtrim($dataDir, '/');
        $this->loadProducts();
    }

    private function loadProducts(): void
    {
        $file = $this->dataDir . '/products.json';
        if (is_file($file)) {
            $json = file_get_contents($file);
            $decoded = json_decode($json, true);
            $this->products = is_array($decoded) ? $decoded : [];
        }
    }

    public function getProducts(): array
    {
        return $this->products;
    }

    public function appendLine(string $filename, string $line): void
    {
        if (!in_array($filename, $this->allowedFiles, true)) {
            return; 
        }
        $path = $this->dataDir . '/' . $filename;
        $cleanLine = strip_tags($line);
        file_put_contents($path, $cleanLine . PHP_EOL, FILE_APPEND | LOCK_EX);
    }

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
        
        $sanitizeCsv = function($value) {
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