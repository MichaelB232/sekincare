<?php

namespace App\Controllers;

use App\Services\DashboardService;


class DashboardController
{
    private DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function getDashboard()
    {
        try {
            $data = $this->dashboardService->getHomeDashboard();
            http_response_code(200);
            echo json_encode(['data' => $data]);
        } catch (\Throwable $e) {
            $httpsStatusCode = $e->getCode() >= 400 ? $e->getCode() : 500;
            http_response_code($httpsStatusCode);
            echo json_encode(
                ['error' => $e->getMessage()]
            );
        }
    }
}
