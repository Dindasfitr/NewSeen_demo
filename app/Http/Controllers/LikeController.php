<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Like;

/**
 * @OA\Tag(
 *     name="Likes",
 *     description="Endpoint untuk likes artikel"
 * )
 */
class LikeController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/likes",
     *     summary="Get list of all likes",
     *     tags={"Likes"},
     *     @OA\Response(
     *         response=200,
     *         description="Successful response",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Like"))
     *     )
     * )
     */
    public function index()
    {
        return response()->json(Like::with(['user', 'article'])->get());
    }

    /**
     * @OA\Post(
     *     path="/api/likes",
     *     summary="Create a new like",
     *     tags={"Likes"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"user_id","article_id"},
     *             @OA\Property(property="user_id", type="integer", example=1),
     *             @OA\Property(property="article_id", type="integer", example=10)
     *         )
     *     ),
     *     @OA\Response(response=201, description="Like created successfully", @OA\JsonContent(ref="#/components/schemas/Like"))
     * )
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'article_id' => 'required|integer|exists:articles,id'
        ]);

        $like = Like::create($validated);
        return response()->json($like, 201);
    }

    /**
     * @OA\Get(
     *     path="/api/likes/{like}",
     *     summary="Get detail of a like",
     *     tags={"Likes"},
     *     @OA\Parameter(
     *         name="like",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Like found", @OA\JsonContent(ref="#/components/schemas/Like")),
     *     @OA\Response(response=404, description="Like not found")
     * )
     */
    public function show(Like $like)
    {
        return response()->json($like->load(['user', 'article']));
    }

    /**
     * @OA\Delete(
     *     path="/api/likes/{like}",
     *     summary="Delete a like",
     *     tags={"Likes"},
     *     @OA\Parameter(
     *         name="like",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Like deleted successfully"),
     *     @OA\Response(response=404, description="Like not found")
     * )
     */
    public function destroy(Like $like)
    {
        $like->delete();
        return response()->json(['message' => 'Like deleted successfully']);
    }
}
