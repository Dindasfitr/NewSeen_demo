<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Article;

/**
 * @OA\Schema(
 *     schema="Category",
 *     type="object",
 *     title="Category Model",
 *     description="Kategori artikel di sistem NewSeen",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Keamanan Siber"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2025-10-16T12:00:00Z"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2025-10-16T12:30:00Z"),
 *     @OA\Property(
 *         property="articles",
 *         type="array",
 *         @OA\Items(ref="#/components/schemas/Article"),
 *         description="Daftar artikel yang termasuk kategori ini"
 *     )
 * )
 */
class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug'];

    /**
     * Relasi: satu kategori bisa memiliki banyak artikel
     */
    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}
