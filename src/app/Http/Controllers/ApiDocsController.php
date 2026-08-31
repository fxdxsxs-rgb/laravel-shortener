<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApiDocsController extends Controller
{
    public function ui(Request $request): View
    {
        return view('docs.swagger', [
            'csrfToken' => $request->session()->token(),
        ]);
    }

    public function spec(): JsonResponse
    {
        return response()->json($this->openApiSpec());
    }

    /** @return array<string, mixed> */
    private function openApiSpec(): array
    {
        return [
            'openapi' => '3.0.3',
            'info' => [
                'title' => 'URL Shortener',
                'version' => '1.0.0',
                'description' => 'Web API documentation for the test Laravel URL shortener project.',
            ],
            'servers' => [
                ['url' => '/'],
            ],
            'tags' => [
                ['name' => 'Authentication'],
                ['name' => 'Links'],
                ['name' => 'Profile'],
                ['name' => 'Redirect'],
            ],
            'paths' => [
                '/register' => [
                    'get' => [
                        'tags' => ['Authentication'],
                        'summary' => 'Форма регистрации',
                        'responses' => ['200' => ['description' => 'HTML form']],
                    ],
                    'post' => [
                        'tags' => ['Authentication'],
                        'summary' => 'Регистрация пользователя',
                        'requestBody' => $this->formBody([
                            'name' => ['type' => 'string', 'example' => 'Иван'],
                            'email' => ['type' => 'string', 'format' => 'email', 'example' => 'ivan@example.com'],
                            'password' => ['type' => 'string', 'format' => 'password', 'example' => 'password'],
                            'password_confirmation' => ['type' => 'string', 'format' => 'password', 'example' => 'password'],
                        ]),
                        'responses' => [
                            '302' => ['description' => 'Redirect to dashboard'],
                            '422' => ['description' => 'Validation error'],
                        ],
                    ],
                ],
                '/login' => [
                    'get' => [
                        'tags' => ['Authentication'],
                        'summary' => 'Форма входа',
                        'responses' => ['200' => ['description' => 'HTML form']],
                    ],
                    'post' => [
                        'tags' => ['Authentication'],
                        'summary' => 'Вход',
                        'requestBody' => $this->formBody([
                            'email' => ['type' => 'string', 'format' => 'email', 'example' => 'ivan@example.com'],
                            'password' => ['type' => 'string', 'format' => 'password', 'example' => 'password'],
                            'remember' => ['type' => 'boolean', 'example' => false],
                        ]),
                        'responses' => [
                            '302' => ['description' => 'Redirect to dashboard'],
                            '422' => ['description' => 'Invalid credentials / validation error'],
                        ],
                    ],
                ],
                '/logout' => [
                    'post' => [
                        'tags' => ['Authentication'],
                        'summary' => 'Выход',
                        'responses' => ['302' => ['description' => 'Redirect to home']],
                    ],
                ],
                '/dashboard' => [
                    'get' => [
                        'tags' => ['Links'],
                        'summary' => 'Личный кабинет',
                        'responses' => ['302' => ['description' => 'Redirect to /links']],
                    ],
                ],
                '/links' => [
                    'get' => [
                        'tags' => ['Links'],
                        'summary' => 'Список собственных коротких ссылок',
                        'parameters' => [$this->pageParameter('page')],
                        'responses' => ['200' => ['description' => 'HTML page with links']],
                    ],
                    'post' => [
                        'tags' => ['Links'],
                        'summary' => 'Создать короткую ссылку',
                        'requestBody' => $this->formBody([
                            'original_url' => ['type' => 'string', 'format' => 'uri', 'example' => 'https://example.com/page'],
                        ]),
                        'responses' => [
                            '302' => ['description' => 'Redirect to links list'],
                            '422' => ['description' => 'Validation error'],
                        ],
                    ],
                ],
                '/links/{link}' => [
                    'delete' => [
                        'tags' => ['Links'],
                        'summary' => 'Удалить свою ссылку',
                        'parameters' => [$this->pathParameter('link')],
                        'responses' => [
                            '302' => ['description' => 'Redirect to links list'],
                            '403' => ['description' => 'Forbidden'],
                            '404' => ['description' => 'Not found'],
                        ],
                    ],
                ],
                '/links/{link}/statistics' => [
                    'get' => [
                        'tags' => ['Links'],
                        'summary' => 'Статистика переходов по ссылке',
                        'parameters' => [$this->pathParameter('link'), $this->pageParameter('page')],
                        'responses' => ['200' => ['description' => 'HTML statistics page']],
                    ],
                ],
                '/profile' => [
                    'get' => [
                        'tags' => ['Profile'],
                        'summary' => 'Форма профиля',
                        'responses' => ['200' => ['description' => 'HTML form']],
                    ],
                    'patch' => [
                        'tags' => ['Profile'],
                        'summary' => 'Обновить профиль',
                        'requestBody' => $this->formBody([
                            'name' => ['type' => 'string', 'example' => 'Иван'],
                            'email' => ['type' => 'string', 'format' => 'email', 'example' => 'ivan@example.com'],
                        ]),
                        'responses' => ['302' => ['description' => 'Redirect to profile']],
                    ],
                    'delete' => [
                        'tags' => ['Profile'],
                        'summary' => 'Удалить аккаунт',
                        'requestBody' => $this->formBody([
                            'password' => ['type' => 'string', 'format' => 'password', 'example' => 'password'],
                        ]),
                        'responses' => ['302' => ['description' => 'Redirect to home']],
                    ],
                ],
                '/{shortCode}' => [
                    'get' => [
                        'tags' => ['Redirect'],
                        'summary' => 'Перенаправить на оригинальный URL',
                        'parameters' => [$this->pathParameter('shortCode', 'short code, например mQqDLt')],
                        'responses' => [
                            '302' => ['description' => 'Redirect to original URL'],
                            '404' => ['description' => 'Short link not found'],
                        ],
                    ],
                ],
            ],
            'components' => [
                'securitySchemes' => [
                    'laravelSession' => [
                        'type' => 'apiKey',
                        'in' => 'cookie',
                        'name' => 'laravel_session',
                    ],
                ],
            ],
        ];
    }

    /** @param array<string, array<string, mixed>> $properties */
    private function formBody(array $properties): array
    {
        return [
            'required' => true,
            'content' => [
                'application/x-www-form-urlencoded' => [
                    'schema' => [
                        'type' => 'object',
                        'properties' => $properties,
                    ],
                ],
            ],
        ];
    }

    private function pathParameter(string $name, ?string $description = null): array
    {
        return [
            'name' => $name,
            'in' => 'path',
            'required' => true,
            'description' => $description ?? $name,
            'schema' => ['type' => 'string'],
        ];
    }

    private function pageParameter(string $name): array
    {
        return [
            'name' => $name,
            'in' => 'query',
            'required' => false,
            'schema' => ['type' => 'integer', 'minimum' => 1, 'default' => 1],
        ];
    }
}
