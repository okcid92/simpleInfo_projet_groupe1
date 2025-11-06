<?php

// Version simplifiée pour démonstration
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Routes simplifiées
switch ($path) {
    case '/api/login':
        if ($method === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            if ($input['email'] === 'admin@example.com' && $input['password'] === 'password') {
                echo json_encode([
                    'user' => ['id' => 1, 'name' => 'Admin', 'email' => 'admin@example.com', 'role' => 'admin'],
                    'token' => 'demo-token-admin'
                ]);
            } elseif ($input['email'] === 'user@example.com' && $input['password'] === 'password') {
                echo json_encode([
                    'user' => ['id' => 2, 'name' => 'Utilisateur', 'email' => 'user@example.com', 'role' => 'user'],
                    'token' => 'demo-token-user'
                ]);
            } else {
                http_response_code(401);
                echo json_encode(['message' => 'Identifiants incorrects']);
            }
        }
        break;
        
    case '/api/users':
        if ($method === 'GET') {
            echo json_encode([
                ['id' => 1, 'name' => 'Admin', 'email' => 'admin@example.com', 'role' => 'admin'],
                ['id' => 2, 'name' => 'Utilisateur', 'email' => 'user@example.com', 'role' => 'user']
            ]);
        } elseif ($method === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            echo json_encode([
                'id' => rand(3, 100),
                'name' => $input['name'],
                'email' => $input['email'],
                'role' => $input['role']
            ]);
        }
        break;
        
    case '/api/messages':
        if ($method === 'GET') {
            echo json_encode([
                [
                    'id' => 1,
                    'content' => 'Bienvenue sur la plateforme de gestion des utilisateurs !',
                    'author' => 'Admin',
                    'created_at' => '2024-01-01T10:00:00Z'
                ],
                [
                    'id' => 2,
                    'content' => 'N\'hésitez pas à explorer toutes les fonctionnalités disponibles.',
                    'author' => 'Admin',
                    'created_at' => '2024-01-01T11:00:00Z'
                ]
            ]);
        } elseif ($method === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            echo json_encode([
                'id' => rand(3, 100),
                'content' => $input['content'],
                'author' => 'Admin',
                'created_at' => date('c')
            ]);
        }
        break;
        
    case '/api/metrics':
        echo "# HELP laravel_users_total Total number of users\n";
        echo "# TYPE laravel_users_total gauge\n";
        echo "laravel_users_total 2\n";
        echo "# HELP laravel_http_requests_total Total HTTP requests\n";
        echo "# TYPE laravel_http_requests_total counter\n";
        echo "laravel_http_requests_total{method=\"GET\",route=\"/api/users\",status_code=\"200\"} 10\n";
        break;
        
    default:
        http_response_code(404);
        echo json_encode(['message' => 'Route not found']);
}