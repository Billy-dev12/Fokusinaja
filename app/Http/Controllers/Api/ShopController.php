<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ShopItem;
use App\Models\UserItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    public function index()
    {
        $items = ShopItem::where('is_active', true)->get();
        return response()->json([
            'success' => true,
            'items' => $items,
            'user_coins' => auth()->user()->f_coins
        ]);
    }

    public function buy(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:shop_items,id'
        ]);

        $user = auth()->user();
        $item = ShopItem::findOrFail($request->item_id);

        if ($user->f_coins < $item->price) {
            return response()->json([
                'success' => false,
                'message' => 'F-Coins tidak cukup! Kerjakan tugas dulu ya. 🪙'
            ], 400);
        }

        // Check if unique item already owned
        if ($item->type === 'theme_unlock' && $user->shopItems()->where('shop_item_id', $item->id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Kamu sudah punya item ini!'
            ], 400);
        }

        DB::transaction(function () use ($user, $item) {
            // Deduct Coins
            $user->f_coins -= $item->price;
            $user->save();

            // Add to Inventory
            if ($item->type === 'consumable') {
                $userItem = $user->shopItems()->where('shop_item_id', $item->id)->first();
                if ($userItem) {
                    $userItem->increment('quantity');
                } else {
                    $user->shopItems()->create(['shop_item_id' => $item->id, 'quantity' => 1]);
                }
            } else {
                // Permanent items (Themes, Upgrades)
                $user->shopItems()->create(['shop_item_id' => $item->id, 'quantity' => 1]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => "Berhasil membeli {$item->name}! 🎉",
            'remaining_coins' => $user->f_coins,
            'item' => $item
        ]);
    }
}
