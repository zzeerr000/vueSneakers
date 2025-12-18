<?php

namespace App\Http\Controllers;

use App\Models\Added_Items;
use App\Models\Item;
use Illuminate\Http\Request;

class AddedItemsController extends Controller
{
    /**
     * Получить все товары в корзине
     */
    public function index()
    {
        return Added_Items::all();
    }

    /**
     * Добавить товар в корзину
     */
    public function store(Request $request)
    {
        $request->validate([
            'parentId' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        $item = Item::find($request->parentId);
        if (!$item) {
            return response()->json(['error' => 'Товар не найден'], 404);
        }

        if ($item->quantity < $request->quantity) {
            return response()->json(['error' => 'Недостаточно товара на складе'], 409);
        }

        // Списываем со склада
        $item->decrement('quantity', $request->quantity);

        // Если товар уже в корзине, увеличиваем количество, иначе создаем запись
        $addedItem = Added_Items::where('parentId', $item->id)->first();
        if ($addedItem) {
            $addedItem->increment('quantity', $request->quantity);
        } else {
            $addedItem = Added_Items::create([
                'title' => $item->title,
                'price' => $item->price,
                'imageUrl' => $item->imageUrl,
                'isLiked' => false,
                'isAdded' => true,
                'parentId' => $item->id,
                'quantity' => $request->quantity,
            ]);
        }

        return response()->json($addedItem, 201);
    }

    /**
     * Изменить количество товара в корзине (увеличить/уменьшить)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantityDelta' => 'required|integer',
        ]);

        $addedItem = Added_Items::find($id);
        if (!$addedItem) {
            return response()->json(['error' => 'Товар в корзине не найден'], 404);
        }

        $item = Item::find($addedItem->parentId);
        if (!$item) {
            return response()->json(['error' => 'Товар не найден'], 404);
        }

        $delta = (int) $request->quantityDelta;

        if ($delta > 0) {
            if ($item->quantity < $delta) {
                return response()->json(['error' => 'Недостаточно товара на складе'], 409);
            }
            $item->decrement('quantity', $delta);
            $addedItem->increment('quantity', $delta);
        } elseif ($delta < 0) {
            $abs = abs($delta);
            // если вычитаем до нуля или ниже — удаляем из корзины
            if ($addedItem->quantity <= $abs) {
                $item->increment('quantity', $addedItem->quantity);
                $addedItem->delete();
                return response()->json(['deleted' => true], 200);
            }
            $item->increment('quantity', $abs);
            $addedItem->decrement('quantity', $abs);
        }

        return response()->json($addedItem->fresh(), 200);
    }

    /**
     * Удалить товар из корзины
     */
    public function destroy($id)
    {
        $addedItem = Added_Items::find($id);

        if (!$addedItem) {
            return response()->json(['error' => 'Not found'], 404);
        }

        // Вернуть количество на склад
        $item = Item::find($addedItem->parentId);
        if ($item) {
            $item->increment('quantity', $addedItem->quantity ?? 0);
        }

        $addedItem->delete();

        return response()->json(['success' => true], 200);
    }
}

