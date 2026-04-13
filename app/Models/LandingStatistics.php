<?php
namespace App\Models;

class LandingStatistics
{
    private \PDO $db;

    public function __construct(\PDO $db)
    {
        $this->db = $db;
    }

    public function recordVisit(): void
    {
        $ip = AuditLog::getClientIp();
        $stmt = $this->db->prepare(
            "INSERT INTO landing_statistics (event_type, ip_address) VALUES ('visit', ?)"
        );
        $stmt->execute([$ip]);
    }

    public function recordProductClick(string $productKey, string $productName = ''): void
    {
        $ip = AuditLog::getClientIp();
        $stmt = $this->db->prepare(
            "INSERT INTO landing_statistics (event_type, product_key, product_name, ip_address) VALUES ('product_click', ?, ?, ?)"
        );
        $stmt->execute([$productKey, $productName, $ip]);
    }

    public function getTotalVisits(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM landing_statistics WHERE event_type = 'visit'");
        return (int) $stmt->fetchColumn();
    }

    public function getTotalProductClicks(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM landing_statistics WHERE event_type = 'product_click'");
        return (int) $stmt->fetchColumn();
    }

    public function getProductClicksByProduct(): array
    {
        $stmt = $this->db->query(
            "SELECT product_key, product_name, COUNT(*) as total 
             FROM landing_statistics 
             WHERE event_type = 'product_click' AND product_key IS NOT NULL 
             GROUP BY product_key, product_name 
             ORDER BY total DESC"
        );
        return $stmt->fetchAll(\PDO::FETCH_ASSOC) ?: [];
    }
}
