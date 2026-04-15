<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
use App\Traits\UploadTrait;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Posts")]
class PostController extends Controller
{
    use ApiResponseTrait, UploadTrait;

    #[OA\Get(
        path: "/api/posts",
        summary: "Get all posts",
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "Posts fetched successfully")
        ]
    )]
    public function index()
    {
        return $this->success('All posts', Post::all());
    }

    #[OA\Post(
        path: "/api/posts",
        summary: "Create post",
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "multipart/form-data",
                schema: new OA\Schema(
                    required: ["title"],
                    properties: [
                        new OA\Property(property: "title", type: "string", example: "My Post"),
                        new OA\Property(property: "description", type: "string", example: "Post description"),
                        new OA\Property(
                            property: "image",
                            type: "string",
                            format: "binary"
                        )
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Post created successfully"),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
    public function store(Request $request)
    {
        $image = null;

        if ($request->hasFile('image')) {
            $image = $this->uploadFile($request->file('image'));
        }

        $post = Post::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $image
        ]);

        return $this->success('Post created', $post);
    }

    #[OA\Delete(
        path: "/api/posts/{id}",
        summary: "Delete post",
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Post deleted successfully"),
            new OA\Response(response: 404, description: "Post not found")
        ]
    )]
    public function destroy($id)
    {
        Post::destroy($id);
        return $this->success('Deleted');
    }
}
