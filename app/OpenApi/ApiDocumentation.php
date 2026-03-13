<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Brigade API',
    description: 'API documentation for authentication, categories, and plats management.'
)]
#[OA\Server(url: 'http://localhost:8000', description: 'Local server')]
#[OA\Server(url: 'https://api.example.com', description: 'Production server')]
#[OA\SecurityScheme(
    securityScheme: 'sanctum',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT',
    description: 'Use: Bearer {token}'
)]
#[OA\Tag(name: 'Auth', description: 'User authentication endpoints')]
#[OA\Tag(name: 'Categories', description: 'Category CRUD and category-plat assignment')]
#[OA\Tag(name: 'Plats', description: 'Plat CRUD operations')]
class ApiDocumentation
{
    #[OA\Post(
        path: '/api/register',
        tags: ['Auth'],
        summary: 'Register a new user and restaurant',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['restaurant_name', 'name', 'email', 'password', 'password_confirmation'],
                properties: [
                    new OA\Property(property: 'restaurant_name', type: 'string', maxLength: 255, example: 'Mon Restaurant'),
                    new OA\Property(property: 'name', type: 'string', maxLength: 255, example: 'John Doe'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'john@example.com'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', minLength: 8, example: 'password123'),
                    new OA\Property(property: 'password_confirmation', type: 'string', format: 'password', example: 'password123'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Registered successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/AuthResponse')
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error',
                content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')
            ),
        ]
    )]
    public function register(): void
    {
    }

    #[OA\Post(
        path: '/api/login',
        tags: ['Auth'],
        summary: 'Login and get access token',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'john@example.com'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'password123'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Login successful',
                content: new OA\JsonContent(ref: '#/components/schemas/LoginResponse')
            ),
            new OA\Response(
                response: 401,
                description: 'Invalid credentials',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function login(): void
    {
    }

    #[OA\Get(
        path: '/api/user',
        tags: ['Auth'],
        summary: 'Get authenticated user',
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Current user', content: new OA\JsonContent(ref: '#/components/schemas/User')),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public function user(): void
    {
    }

    #[OA\Post(
        path: '/api/logout',
        tags: ['Auth'],
        summary: 'Logout current user',
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Logged out', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public function logout(): void
    {
    }

    #[OA\Get(
        path: '/api/categories',
        tags: ['Categories'],
        summary: "List categories for the authenticated user's restaurant",
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Categories list', content: new OA\JsonContent(ref: '#/components/schemas/CategoryPaginator')),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public function listCategories(): void
    {
    }

    #[OA\Post(
        path: '/api/categories',
        tags: ['Categories'],
        summary: 'Create category',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', maxLength: 255, example: 'Entrees'),
                    new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Categorie test'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Category created', content: new OA\JsonContent(ref: '#/components/schemas/Category')),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ]
    )]
    public function createCategory(): void
    {
    }

    #[OA\Get(
        path: '/api/categories/{category}',
        tags: ['Categories'],
        summary: 'Show category',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'category', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Category details', content: new OA\JsonContent(ref: '#/components/schemas/CategoryWithPlats')),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Not found', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public function showCategory(): void
    {
    }

    #[OA\Put(
        path: '/api/categories/{category}',
        tags: ['Categories'],
        summary: 'Update category',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'category', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'name', type: 'string', maxLength: 255, example: 'Plats principaux'),
                    new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Categorie mise a jour'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Category updated', content: new OA\JsonContent(ref: '#/components/schemas/Category')),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Not found', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ]
    )]
    public function updateCategory(): void
    {
    }

    #[OA\Delete(
        path: '/api/categories/{category}',
        tags: ['Categories'],
        summary: 'Delete category',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'category', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Category deleted', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Not found', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public function deleteCategory(): void
    {
    }

    #[OA\Post(
        path: '/api/categories/{category}/plats',
        tags: ['Categories'],
        summary: 'Attach plats to category',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'category', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['plat_ids'],
                properties: [
                    new OA\Property(property: 'plat_ids', type: 'array', items: new OA\Items(type: 'integer')),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Plats attached', content: new OA\JsonContent(ref: '#/components/schemas/AttachPlatsResponse')),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation or ownership error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ]
    )]
    public function attachPlats(): void
    {
    }

    #[OA\Get(
        path: '/api/plats',
        tags: ['Plats'],
        summary: "List plats for the authenticated user's restaurant",
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Plats list', content: new OA\JsonContent(ref: '#/components/schemas/PlatPaginator')),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public function listPlats(): void
    {
    }

    #[OA\Post(
        path: '/api/plats',
        tags: ['Plats'],
        summary: 'Create plat',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'price'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', maxLength: 255, example: 'Pizza Royale'),
                    new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Pizza test'),
                    new OA\Property(property: 'price', type: 'number', format: 'float', minimum: 0, example: 85),
                    new OA\Property(property: 'stock', type: 'integer', minimum: 0, example: 10),
                    new OA\Property(property: 'is_available', type: 'boolean', example: true),
                    new OA\Property(property: 'category_id', type: 'integer', nullable: true, example: 1),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Plat created', content: new OA\JsonContent(ref: '#/components/schemas/PlatWithCategory')),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ]
    )]
    public function createPlat(): void
    {
    }

    #[OA\Get(
        path: '/api/plats/{plat}',
        tags: ['Plats'],
        summary: 'Show plat',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'plat', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Plat details', content: new OA\JsonContent(ref: '#/components/schemas/PlatWithCategory')),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Not found', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public function showPlat(): void
    {
    }

    #[OA\Put(
        path: '/api/plats/{plat}',
        tags: ['Plats'],
        summary: 'Update plat',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'plat', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'name', type: 'string', maxLength: 255, example: 'Pizza 4 Fromages'),
                    new OA\Property(property: 'price', type: 'number', format: 'float', minimum: 0, example: 95),
                    new OA\Property(property: 'stock', type: 'integer', minimum: 0, example: 7),
                    new OA\Property(property: 'is_available', type: 'boolean', example: true),
                    new OA\Property(property: 'category_id', type: 'integer', nullable: true, example: 1),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Plat updated', content: new OA\JsonContent(ref: '#/components/schemas/PlatWithCategory')),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Not found', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ]
    )]
    public function updatePlat(): void
    {
    }

    #[OA\Delete(
        path: '/api/plats/{plat}',
        tags: ['Plats'],
        summary: 'Delete plat',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'plat', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Plat deleted', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Not found', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public function deletePlat(): void
    {
    }
}

#[OA\Schema(
    schema: 'User',
    required: ['id', 'restaurant_id', 'name', 'email'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'restaurant_id', type: 'integer', nullable: true, example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'John Doe'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'john@example.com'),
        new OA\Property(property: 'email_verified_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
    type: 'object'
)]
class UserSchema
{
}

#[OA\Schema(
    schema: 'Category',
    required: ['id', 'restaurant_id', 'name'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'restaurant_id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Entrees'),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'plats_count', type: 'integer', nullable: true, example: 3),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
    type: 'object'
)]
class CategorySchema
{
}

#[OA\Schema(
    schema: 'Plat',
    required: ['id', 'restaurant_id', 'name', 'price', 'stock', 'is_available'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'restaurant_id', type: 'integer', example: 1),
        new OA\Property(property: 'category_id', type: 'integer', nullable: true, example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Pizza Royale'),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'price', type: 'number', format: 'float', example: 85),
        new OA\Property(property: 'stock', type: 'integer', example: 10),
        new OA\Property(property: 'is_available', type: 'boolean', example: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
    type: 'object'
)]
class PlatSchema
{
}

#[OA\Schema(
    schema: 'PlatWithCategory',
    allOf: [
        new OA\Schema(ref: '#/components/schemas/Plat'),
        new OA\Schema(
            properties: [
                new OA\Property(property: 'category', ref: '#/components/schemas/Category', nullable: true),
            ],
            type: 'object'
        ),
    ]
)]
class PlatWithCategorySchema
{
}

#[OA\Schema(
    schema: 'CategoryWithPlats',
    allOf: [
        new OA\Schema(ref: '#/components/schemas/Category'),
        new OA\Schema(
            properties: [
                new OA\Property(
                    property: 'plats',
                    type: 'array',
                    items: new OA\Items(ref: '#/components/schemas/Plat')
                ),
            ],
            type: 'object'
        ),
    ]
)]
class CategoryWithPlatsSchema
{
}

#[OA\Schema(
    schema: 'MessageResponse',
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Operation completed successfully.'),
    ],
    type: 'object'
)]
class MessageResponseSchema
{
}

#[OA\Schema(
    schema: 'ErrorResponse',
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Unauthenticated.'),
    ],
    type: 'object'
)]
class ErrorResponseSchema
{
}

#[OA\Schema(
    schema: 'ValidationErrorResponse',
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'The given data was invalid.'),
        new OA\Property(
            property: 'errors',
            type: 'object',
            additionalProperties: new OA\AdditionalProperties(
                type: 'array',
                items: new OA\Items(type: 'string')
            )
        ),
    ],
    type: 'object'
)]
class ValidationErrorResponseSchema
{
}

#[OA\Schema(
    schema: 'AuthResponse',
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Utilisateur cree avec succes'),
        new OA\Property(property: 'token', type: 'string', example: '1|longaccesstoken'),
        new OA\Property(property: 'user', ref: '#/components/schemas/User'),
    ],
    type: 'object'
)]
class AuthResponseSchema
{
}

#[OA\Schema(
    schema: 'LoginResponse',
    properties: [
        new OA\Property(property: 'token', type: 'string', example: '1|longaccesstoken'),
        new OA\Property(property: 'token_type', type: 'string', example: 'Bearer'),
        new OA\Property(property: 'user', ref: '#/components/schemas/User'),
    ],
    type: 'object'
)]
class LoginResponseSchema
{
}

#[OA\Schema(
    schema: 'CategoryPaginator',
    properties: [
        new OA\Property(property: 'current_page', type: 'integer', example: 1),
        new OA\Property(property: 'per_page', type: 'integer', example: 15),
        new OA\Property(property: 'total', type: 'integer', example: 1),
        new OA\Property(property: 'last_page', type: 'integer', example: 1),
        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Category')),
    ],
    type: 'object'
)]
class CategoryPaginatorSchema
{
}

#[OA\Schema(
    schema: 'PlatPaginator',
    properties: [
        new OA\Property(property: 'current_page', type: 'integer', example: 1),
        new OA\Property(property: 'per_page', type: 'integer', example: 15),
        new OA\Property(property: 'total', type: 'integer', example: 1),
        new OA\Property(property: 'last_page', type: 'integer', example: 1),
        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/PlatWithCategory')),
    ],
    type: 'object'
)]
class PlatPaginatorSchema
{
}

#[OA\Schema(
    schema: 'AttachPlatsResponse',
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Plats attached to category successfully.'),
        new OA\Property(property: 'category', ref: '#/components/schemas/CategoryWithPlats'),
    ],
    type: 'object'
)]
class AttachPlatsResponseSchema
{
}
