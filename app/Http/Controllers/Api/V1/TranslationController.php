<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTranslationRequest;
use App\Http\Requests\UpdateTranslationRequest;
use App\Http\Resources\TranslationResource;
use App\Models\Translation;
use App\Services\TranslationService;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class TranslationController extends Controller
{
    public function __construct(
        private TranslationService $translationService
    ) {}

    #[OA\Get(
        path: "/translations",
        summary: "List and search translations",
        tags: ["Translations"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "tag", in: "query", description: "Filter by tag name", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "key", in: "query", description: "Filter by key (partial match)", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "content", in: "query", description: "Filter by content (partial match)", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "locale", in: "query", description: "Filter by locale", schema: new OA\Schema(type: "string"))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Successful operation",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "success"),
                        new OA\Property(property: "code", type: "integer", example: 200),
                        new OA\Property(property: "message", type: "string", example: "Success"),
                        new OA\Property(property: "data", type: "array", items: new OA\Items(ref: "#/components/schemas/Translation"))
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: "Unauthenticated",
                content: new OA\JsonContent(ref: "#/components/schemas/ErrorResponse")
            )
        ]
    )]
    public function index(Request $request)
    {
        $filters = $request->only(['tag', 'key', 'content', 'locale']);
        $translations = $this->translationService->search($filters);

        return $this->success(TranslationResource::collection($translations));
    }

    #[OA\Post(
        path: "/translations",
        summary: "Create a new translation",
        tags: ["Translations"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["locale", "key", "content"],
                properties: [
                    new OA\Property(property: "locale", type: "string", example: "en"),
                    new OA\Property(property: "key", type: "string", example: "auth.login"),
                    new OA\Property(property: "content", type: "string", example: "Login to your account"),
                    new OA\Property(property: "tags", type: "array", items: new OA\Items(type: "string", format: "uuid"))
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: "Translation created",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "success"),
                        new OA\Property(property: "code", type: "integer", example: 201),
                        new OA\Property(property: "message", type: "string", example: "Translation created successfully"),
                        new OA\Property(property: "data", ref: "#/components/schemas/Translation")
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: "Validation error",
                content: new OA\JsonContent(ref: "#/components/schemas/ValidationErrorResponse")
            ),
            new OA\Response(
                response: 401,
                description: "Unauthenticated",
                content: new OA\JsonContent(ref: "#/components/schemas/ErrorResponse")
            )
        ]
    )]
    public function store(StoreTranslationRequest $request)
    {
        $translation = $this->translationService->create($request->validated());

        return $this->success(new TranslationResource($translation), 'Translation created successfully', 201);
    }

    #[OA\Get(
        path: "/translations/{id}",
        summary: "Get a single translation",
        tags: ["Translations"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, description: "Translation ID", schema: new OA\Schema(type: "string", format: "uuid"))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Successful operation",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "success"),
                        new OA\Property(property: "code", type: "integer", example: 200),
                        new OA\Property(property: "message", type: "string", example: "Success"),
                        new OA\Property(property: "data", ref: "#/components/schemas/Translation")
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: "Resource not found",
                content: new OA\JsonContent(ref: "#/components/schemas/ErrorResponse")
            ),
            new OA\Response(
                response: 401,
                description: "Unauthenticated",
                content: new OA\JsonContent(ref: "#/components/schemas/ErrorResponse")
            )
        ]
    )]
    public function show(Translation $translation)
    {
        $translation->load('tags');
        return $this->success(new TranslationResource($translation));
    }

    #[OA\Put(
        path: "/translations/{id}",
        summary: "Update an existing translation",
        tags: ["Translations"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, description: "Translation ID", schema: new OA\Schema(type: "string", format: "uuid"))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "locale", type: "string", example: "en"),
                    new OA\Property(property: "key", type: "string", example: "auth.login"),
                    new OA\Property(property: "content", type: "string", example: "Login updated"),
                    new OA\Property(property: "tags", type: "array", items: new OA\Items(type: "string", format: "uuid"))
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Translation updated",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "success"),
                        new OA\Property(property: "code", type: "integer", example: 200),
                        new OA\Property(property: "message", type: "string", example: "Translation updated successfully"),
                        new OA\Property(property: "data", ref: "#/components/schemas/Translation")
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: "Validation error",
                content: new OA\JsonContent(ref: "#/components/schemas/ValidationErrorResponse")
            ),
            new OA\Response(
                response: 404,
                description: "Resource not found",
                content: new OA\JsonContent(ref: "#/components/schemas/ErrorResponse")
            ),
            new OA\Response(
                response: 401,
                description: "Unauthenticated",
                content: new OA\JsonContent(ref: "#/components/schemas/ErrorResponse")
            )
        ]
    )]
    public function update(UpdateTranslationRequest $request, Translation $translation)
    {
        $translation = $this->translationService->update($translation, $request->validated());

        return $this->success(new TranslationResource($translation), 'Translation updated successfully');
    }

    #[OA\Delete(
        path: "/translations/{id}",
        summary: "Delete a translation",
        tags: ["Translations"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, description: "Translation ID", schema: new OA\Schema(type: "string", format: "uuid"))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Translation deleted",
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: "status", type: "string", example: "success"),
                    new OA\Property(property: "code", type: "integer", example: 200),
                    new OA\Property(property: "message", type: "string", example: "Translation deleted successfully")
                ])
            ),
            new OA\Response(
                response: 404,
                description: "Resource not found",
                content: new OA\JsonContent(ref: "#/components/schemas/ErrorResponse")
            ),
            new OA\Response(
                response: 401,
                description: "Unauthenticated",
                content: new OA\JsonContent(ref: "#/components/schemas/ErrorResponse")
            )
        ]
    )]
    public function destroy(Translation $translation)
    {
        $translation->delete();

        return $this->success(null, 'Translation deleted successfully');
    }
}
