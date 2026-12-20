<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    private function notFound(): JsonResponse
    {
        return response()->json(['message' => 'Item not found'], 404);
    }

    // GET /api/items
    public function index(): JsonResponse
    {
        return response()->json(['data' => Item::orderBy('id')->get()], 200);
    }

    // POST /api/items
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'integer', 'min:0'],
        ]);

        $item = Item::create($validated);

        return response()->json(['data' => $item->fresh()], 201);
    }

    // GET /api/items/{id}
    public function show(string $id): JsonResponse
    {
        $item = Item::find($id);
        if (! $item) {
            return $this->notFound();
        }

        return response()->json(['data' => $item], 200);
    }

    // PUT /api/items/{id}
    public function update(Request $request, string $id): JsonResponse
    {
        $item = Item::find($id);
        if (! $item) {
            return $this->notFound();
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'integer', 'min:0'],
        ]);

        $item->update($validated);

        return response()->json(['data' => $item->fresh()], 200);
    }

    // DELETE /api/items/{id}
    public function destroy(string $id): JsonResponse
    {
        $item = Item::find($id);
        if (! $item) {
            return $this->notFound();
        }

        $item->delete();

        return response()->json(['message' => 'Item deleted'], 200);
    }
}
