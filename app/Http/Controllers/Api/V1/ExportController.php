<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Translation;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use OpenApi\Attributes as OA;

class ExportController extends Controller
{
    #[OA\Get(
        path: "/translations/export",
        summary: "Export all translations as JSON (Optimized for 100k+ records)",
        tags: ["Translations"],
        responses: [
            new OA\Response(
                response: 200,
                description: "High-performance streamed JSON export",
                content: new OA\JsonContent(type: "array", items: new OA\Items(ref: "#/components/schemas/Translation"))
            )
        ]
    )]
    public function __invoke(Request $request): StreamedResponse
    {
        return response()->stream(function () {
            // Open output stream
            echo '[';

            $first = true;

            // Stream translations in chunks to avoid memory overflow
            Translation::with('tags')->chunk(500, function ($translations) use (&$first) {
                foreach ($translations as $translation) {
                    if (!$first) {
                        echo ',';
                    }
                    $first = false;

                    // Manually encode to JSON for streaming
                    echo json_encode([
                        'id' => $translation->id,
                        'locale' => $translation->locale,
                        'key' => $translation->key,
                        'content' => $translation->content,
                        'tags' => $translation->tags->pluck('name'),
                    ]);
                }
            });

            echo ']';
        }, 200, [
            'Content-Type' => 'application/json',
            'Cache-Control' => 'no-cache',
        ]);
    }
}
