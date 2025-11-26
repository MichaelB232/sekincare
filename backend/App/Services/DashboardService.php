<?php

namespace App\Services;

use App\Repositories\ProductRepository;

class DashboardService
{
    private ProductRepository $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }
    public function getHomeDashboard()
    {
        $latestReleases = $this->productRepository->findLatestRelease();
        $bestSellers = $this->productRepository->findBestSellers();
        return [
            'latest_releases' => $latestReleases,
            'best_sellers' => $bestSellers
        ];
    }
}
