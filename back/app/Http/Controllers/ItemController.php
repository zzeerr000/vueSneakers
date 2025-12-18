<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Получить список товаров с фильтрацией и сортировкой
     */
    public function index(Request $request)
    {
        $query = Item::query();

        // Фильтрация по названию
        if ($request->has('title')) {
            $title = $request->title;
            // Убираем звездочки из поискового запроса
            $title = str_replace('*', '', $title);
            $query->where('title', 'like', '%' . $title . '%');
        }

        // Сортировка
        if ($request->has('sortBy')) {
            $sortBy = $request->sortBy;
            
            if ($sortBy === '-price') {
                $query->orderBy('price', 'desc');
            } elseif ($sortBy === 'price') {
                $query->orderBy('price', 'asc');
            } elseif ($sortBy === 'title') {
                $query->orderBy('title', 'asc');
            }
        } else {
            $query->orderBy('title', 'asc');
        }

        return $query->get();
    }


public function show(Item $product)
{
return $product;
}


public function reserve(Request $request, Item $product)
{
$request->validate(['quantity' => 'required|integer|min:1']);


if ($product->quantity < $request->quantity) {
return response()->json([
'error' => 'Недостаточно товара'
], 409);
}


$product->decrement('quantity', $request->quantity);


return ['success' => true];
}
}
