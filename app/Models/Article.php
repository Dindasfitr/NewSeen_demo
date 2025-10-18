<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

/**
 * @OA\Schema(
 *     schema="Article",
 *     type="object",
 *     title="Article Model",
 *     description="Data artikel yang ditulis oleh user di NewSeen",
 *     @OA\Property(property="id", type="integer", example=10),
 *     @OA\Property(property="title", type="string", example="Keamanan Siber di Era Digital"),
 *     @OA\Property(property="content", type="string", example="Artikel ini membahas ancaman keamanan siber terkini..."),
 *     @OA\Property(property="user_id", type="integer", example=1),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2025-10-15T12:00:00Z"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2025-10-15T12:30:00Z"),
 *     @OA\Property(
 *         property="author",
 *         ref="#/components/schemas/User",
 *         description="User yang menulis artikel"
 *     )
 * )
 */
class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'user_id',
        'category_id',
        'is_paid',
        'views',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
