<?php

namespace App\Http\Controllers;

use Prometheus\CollectorRegistry;
use Prometheus\RenderTextFormat;
use Prometheus\Storage\InMemory;

class MetricsController extends Controller
{
    public function metrics()
    {
        $registry = new CollectorRegistry(new InMemory());
        
        $counter = $registry->getOrRegisterCounter(
            'laravel',
            'http_requests_total',
            'Total HTTP requests',
            ['method', 'route', 'status_code']
        );
        
        $gauge = $registry->getOrRegisterGauge(
            'laravel',
            'users_total',
            'Total number of users'
        );
        
        $gauge->set(\App\Models\User::count());
        
        $renderer = new RenderTextFormat();
        $result = $renderer->render($registry->getMetricFamilySamples());
        
        return response($result, 200, ['Content-Type' => RenderTextFormat::MIME_TYPE]);
    }
}