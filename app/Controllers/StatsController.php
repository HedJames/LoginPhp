<?php
namespace App\Controllers;

use App\Models\LandingStatistics;

class StatsController
{
    public function recordLandingVisit(): void
    {
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        try {
            $db = getConnection();
            $model = new LandingStatistics($db);
            $model->recordVisit();
            echo json_encode(['ok' => true]);
        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode(['ok' => false]);
        }
    }

    public function recordProductClick(): void
    {
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        $productKey = trim($_GET['product'] ?? $_POST['product'] ?? '');
        $productName = trim($_GET['name'] ?? $_POST['name'] ?? '');
        if ($productKey === '') {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'product required']);
            return;
        }
        try {
            $db = getConnection();
            $model = new LandingStatistics($db);
            $model->recordProductClick($productKey, $productName);
            echo json_encode(['ok' => true]);
        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode(['ok' => false]);
        }
    }
}
