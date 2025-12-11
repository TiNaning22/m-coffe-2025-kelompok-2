<?php
namespace App\Services;

use GuzzleHttp\Client;
use Exception;

class MLService
{
    private $client;
    private $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('ML_MICROSERVICE_URL', 'http://localhost:5000');
        $this->client = new Client();
    }

    /**
     * Get Favorite Menu
     */
    public function getFavoriteMenu(string $startDate, string $endDate)
    {
        try {
            $response = $this->client->get(
                "{$this->baseUrl}/api/v1/favorite-menu",
                [
                    'query' => [
                        'start_date' => $startDate,
                        'end_date' => $endDate
                    ]
                ]
            );

            return json_decode($response->getBody(), true);
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Get Purchase Pattern
     */
    public function getPurchasePattern(string $startDate, string $endDate)
    {
        try {
            $response = $this->client->get(
                "{$this->baseUrl}/api/v1/purchase-pattern",
                [
                    'query' => [
                        'start_date' => $startDate,
                        'end_date' => $endDate
                    ]
                ]
            );

            return json_decode($response->getBody(), true);
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Get Sales Forecast
     */
    public function getSalesForecast(int $productId = null, int $forecastDays = 30)
    {
        try {
            $query = ['forecast_days' => $forecastDays];
            if ($productId) {
                $query['product_id'] = $productId;
            }

            $response = $this->client->get(
                "{$this->baseUrl}/api/v1/sales-forecast",
                ['query' => $query]
            );

            return json_decode($response->getBody(), true);
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
}