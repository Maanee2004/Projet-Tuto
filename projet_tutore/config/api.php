<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'gestion-presences-api',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'components' => [
        'request' => [
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ],
            'enableCookieValidation' => false,
        ],
        'response' => [
            'format' => yii\web\Response::FORMAT_JSON,
            'charset' => 'UTF-8',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => false,
            'enableSession' => false,
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => $db,
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                // Routes API
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'api/presence',
                    'prefix' => 'api',
                    'extraPatterns' => [
                        'GET {id}/statistiques' => 'statistiques',
                    ],
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'api/absence',
                    'prefix' => 'api',
                    'extraPatterns' => [
                        'POST {id}/valider-justificatif' => 'valider-justificatif',
                    ],
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'api/etudiant',
                    'prefix' => 'api',
                ],
                // Routes d'authentification
                'POST api/auth/login' => 'api/auth/login',
                'POST api/auth/logout' => 'api/auth/logout',
                'GET api/auth/me' => 'api/auth/me',
                // Routes de statistiques
                'GET api/statistique' => 'api/statistique/index',
                'GET api/statistique/etudiant' => 'api/statistique/etudiant',
            ],
        ],
    ],
    'params' => $params,
];

return $config;

