<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => Item::query()->orderBy('id')->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $item = Item::create($this->validatedItem($request) + ['stock' => 0]);

        return response()->json($item, 201);
    }

    public function show(Item $item): JsonResponse
    {
        return response()->json($item);
    }

    public function update(Request $request, Item $item): JsonResponse
    {
        $item->update($this->validatedItem($request));

        return response()->json($item);
    }

    public function destroy(Item $item): JsonResponse
    {
        $item->delete();

        return response()->json(['ok' => true]);
    }

    private function validatedItem(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0', 'max:1.7976931348623157e308'],
            'stock' => ['sometimes', 'required', 'integer', 'min:0', 'max:4294967295'],
        ]);
    }
}
