<?php

namespace App\Http\Controllers\Api;

use App\Adapters\ApiAdapter;
use App\DTO\Categories\CreateCategoryDTO;
use App\DTO\Categories\UpdateCategoryDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService $category
    ) {}
    /**
     * Display a listing of the resource.
     */
    /**
     * @OA\Get(
     *     path="/api/categories",
     *     security={{"token": {}}},
     *     summary="List all Category",
     *     tags={"Category"},
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="show result according to page",
     *         required=false,
     *         @OA\Schema(
     *             type="integer",
     *             format="int32"
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="An paged array of category",
     *         @OA\Header(header="x-next", @OA\Schema(type="string"), description="A link to the next page of responses")
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="unexpected error",
     *         @OA\Schema(ref="#/components/schemas/Error")
     *     )
     * )
     */
    public function index(Request $request)
    {
        $category = $this->category->paginate(
            page: $request->get('page', 1),
            totalPerPage: $request->get('per_page', 2),
        );

        return ApiAdapter::toJson($category);
    }
    /**
     * Store a newly created resource in storage.
     */
    /**
     * @OA\Post(
     *     path="/api/categories",
     *     security={{"token": {}}},
     *     summary="Create a new Category",
     *     tags={"Category"},
     *   @OA\Parameter(
     *      name="name",
     *      in="query",
     *      required=true,
     *      @OA\Schema(
     *          type="string"
     *      )
     *   ),
     *     @OA\Response(
     *         response=200,
     *         description="An paged array of category",
     *         @OA\Header(header="x-next", @OA\Schema(type="string"), description="A link to the next page of responses")
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="unexpected error",
     *         @OA\Schema(ref="#/components/schemas/Error")
     *     )
     * )
     */

    public function store(StoreUpdateCategoryRequest $request)
    {
        $category = $this->category->new(
            CreateCategoryDTO::makeFromRequest($request)
        );
        return new CategoryResource($category);
    }
    /**
     * Display the specified resource.
     */
    /**
     * @OA\Get(
     *     path="/api/categories/{id}",
     *     security={{"token": {}}},
     *     summary="List category based by ID",
     *     description="Returns a category based on a single ID",
     *     tags={"Category"},
     *     @OA\Parameter(
     *         description="ID of category",
     *         in="path",
     *         name="id",
     *         required=true,
     *         @OA\Schema(
     *             type="integer",
     *             format="int64",
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="category response",
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="unexpected error",
     *     )
     * )
     */
    public function show(string $id)
    {
        if (!$category = $this->category->findOne($id)) {
            return response()->json([
                'error' => "Not Found"
            ], Response::HTTP_NOT_FOUND);
        }
        return new CategoryResource($category);
    }
    public function update(StoreUpdateCategoryRequest $request, string $id)
    {
        if (!$category = $this->category->update(
            UpdateCategoryDTO::makeFromRequest($request, $id)
        )) {
            return response()->json([
                'error' => "Not Found"
            ], Response::HTTP_NOT_FOUND);
        }
        return new CategoryResource($category);
    }

    public function destroy(string $id)
    {
        if (!$this->category->findOne($id)) {
            return response()->json([
                'error' => "Not Found"
            ], Response::HTTP_NOT_FOUND);
        }
        $this->category->delete($id);

        return response()->json([
            'message' => 'Category deleted'
        ], Response::HTTP_NO_CONTENT);
    }
}
