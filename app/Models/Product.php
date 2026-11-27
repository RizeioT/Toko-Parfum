<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    public const GENDERS = ['pria' => 'Pria', 'wanita' => 'Wanita', 'unisex' => 'Unisex'];

    protected $fillable = [
        'category_id', 'brand', 'name', 'slug', 'description',
        'gender', 'size_ml', 'notes', 'price', 'stock', 'image',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    protected function fullName(): Attribute
    {
        return Attribute::get(fn () => "{$this->brand} {$this->name} {$this->size_ml} ml");
    }

    protected function priceLabel(): Attribute
    {
        return Attribute::get(fn () => 'Rp ' . number_format($this->price, 0, ',', '.'));
    }

    protected function genderLabel(): Attribute
    {
        return Attribute::get(fn () => self::GENDERS[$this->gender] ?? ucfirst($this->gender));
    }

    // URL gambar kalau filenya ada di storage/app/public/products, kalau tidak null (tampil placeholder).
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function () {
            if ($this->image && Storage::disk('public')->exists('products/' . $this->image)) {
                return asset('storage/products/' . $this->image);
            }
            return null;
        });
    }

    // Pecah "Top: a | Heart: b | Base: c" menjadi [['Top','a'], ['Heart','b'], ['Base','c']]
    protected function notesList(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->notes) {
                return [];
            }
            return collect(explode('|', $this->notes))
                ->map(fn ($part) => array_map('trim', explode(':', $part, 2)))
                ->filter(fn ($p) => count($p) === 2)
                ->values()
                ->all();
        });
    }

    public function scopeFilter(Builder $query, array $f): Builder
    {
        $query
            ->when($f['q'] ?? null, function ($q, $v) {
                $q->where(function ($w) use ($v) {
                    $w->where('name', 'like', "%{$v}%")
                        ->orWhere('brand', 'like', "%{$v}%")
                        ->orWhere('notes', 'like', "%{$v}%");
                });
            })
            ->when($f['category'] ?? null, fn ($q, $v) => $q->whereHas('category', fn ($c) => $c->where('slug', $v)))
            ->when($f['gender'] ?? null, fn ($q, $v) => $q->where('gender', $v))
            ->when($f['min'] ?? null, fn ($q, $v) => $q->where('price', '>=', (int) $v))
            ->when($f['max'] ?? null, fn ($q, $v) => $q->where('price', '<=', (int) $v));

        return match ($f['sort'] ?? null) {
            'murah' => $query->orderBy('price'),
            'mahal' => $query->orderByDesc('price'),
            'nama' => $query->orderBy('brand')->orderBy('name'),
            default => $query->latest('id'),
        };
    }
}
