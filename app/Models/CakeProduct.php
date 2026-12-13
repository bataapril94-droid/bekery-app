<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CakeProduct extends Model
{
    use HasFactory;

    protected $table = 'cake_products';
    protected $primaryKey = 'cake_product_id';

    protected $fillable = [
        'cake_flavor',
        'cake_size',
        'base_price',
    ];

    public function bakeryOrders(): HasMany
    {
        return $this->hasMany(BakeryOrder::class, 'cake_product_id', 'cake_product_id');
    }

    public function imagePath(): string
    {
        return match ($this->cake_flavor) {
            'Strawberry Cheesecake' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?auto=format&fit=crop&w=1200&q=85',
            'Vanilla Buttercream' => 'https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?auto=format&fit=crop&w=1200&q=85',
            'Chocolate Drip Cake' => 'https://images.unsplash.com/photo-1571115177098-24ec42ed204d?auto=format&fit=crop&w=1200&q=85',
            default => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1200&q=85',
        };
    }

    public function description(): string
    {
        return match ($this->cake_flavor) {
            'Classic Chocolate Cake' => 'Rich chocolate layers made for sharing.',
            'Strawberry Cheesecake' => 'Creamy cheesecake finished with a bright strawberry topping.',
            'Vanilla Buttercream' => 'Soft vanilla cake wrapped in smooth buttercream.',
            'Chocolate Drip Cake' => 'A celebration cake finished with a generous chocolate drip.',
            default => 'Freshly prepared to order by Artisan Bakery.',
        };
    }
}
