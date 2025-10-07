<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: http://localhost:3002');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

$api_info = [
    'message' => 'DukaPro - Soko Manager API',
    'version' => '1.0.0',
    'endpoints' => [
        'auth' => [
            'POST /api/auth.php' => 'User authentication (login/logout)',
            'GET /api/auth.php' => 'Check authentication status'
        ],
        'items' => [
            'GET /api/items.php' => 'Get all items',
            'POST /api/items.php' => 'Create new item',
            'PUT /api/items.php?id={id}' => 'Update item',
            'DELETE /api/items.php?id={id}' => 'Delete item'
        ],
        'sales' => [
            'GET /api/sales.php' => 'Get all sales',
            'POST /api/sales.php' => 'Create new sale record'
        ],
        'debts' => [
            'GET /api/debts.php' => 'Get all debts (optional: ?status=pending|paid|all)',
            'POST /api/debts.php' => 'Create new debt record',
            'PUT /api/debts.php?id={id}' => 'Update debt record',
            'DELETE /api/debts.php?id={id}' => 'Delete debt record'
        ],
        'dashboard' => [
            'GET /api/dashboard.php' => 'Get dashboard statistics'
        ]
    ],
    'authentication' => 'All endpoints (except auth) require session-based authentication',
    'demo_credentials' => [
        'username' => 'admin',
        'password' => 'admin123'
    ]
];

echo json_encode($api_info, JSON_PRETTY_PRINT);
?>