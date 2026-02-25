<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserItem extends Model
{
    protected $fillable = ['user_id', 'shop_item_id', 'quantity', 'purchased_at'];

    public function item()
    {
        return $this->belongsTo(ShopItem::class, 'shop_item_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
