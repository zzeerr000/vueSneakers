<?php

namespace App\Http\Controllers;

use App\Models\Liked_items;
use Illuminate\Http\Request;

class LikedItemsController extends Controller
{
    /**
     * Получить все избранные товары
     */
    public function index()
    {
        return Liked_items::all();
    }

    /**
     * Добавить товар в избранное
     */
    public function store(Request $request)
    {
        $request->validate([
            'parentId' => 'required|integer',
        ]);

        $likedItem = Liked_items::create([
            'parentId' => $request->parentId,
        ]);

        return response()->json($likedItem, 201);
    }

    /**
     * Удалить товар из избранного
     */
    public function destroy($id)
    {
        $likedItem = Liked_items::find($id);
        
        if (!$likedItem) {
            return response()->json(['error' => 'Not found'], 404);
        }

        $likedItem->delete();

        return response()->json(['success' => true], 200);
    }
}

