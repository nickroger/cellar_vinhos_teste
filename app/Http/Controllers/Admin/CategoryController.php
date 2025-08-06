<?php

namespace App\Http\Controllers\Admin;

use App\DTO\Categories\CreateCategoryDTO;
use App\DTO\Categories\UpdateCategoryDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUpdateCategoryRequest;
use App\Models\Category;
use App\Models\User;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService $category
    ) {}
    public function index(Request $request)
    {
        $categories = $this->category->getAll(
            data_start: $request->going_date,
            data_end: $request->back_date
        );
        return view('categories.index', compact('categories'));
    }
    public function create(User $user)
    {
        $users = $this->category->getAllUser();
        return view('categories.create', compact('users'));
    }

    public function store(StoreUpdateCategoryRequest $request, Category $category)
    {
        $this->category->new(CreateCategoryDTO::makeFromRequest($request));
        return redirect()
            ->route('categories.index')
            ->with('message', 'Cadastrado com sucesso!');
    }
    public function show(string $id)
    {
        if (!$this->category->findOne($id)) {
            return back();
        }
        $category = $this->category->findOne($id);
        return view('categories.show', compact('category'));
    }
    public function edit(string $id, User $user)
    {
        if (!$this->category->findOne($id)) {
            return back();
        }
        $category = $this->category->findOne($id);

        $users = $this->category->getAllUser();
        return view('categories.edit', compact('category', 'users'));
    }
    public function update(StoreUpdateCategoryRequest $request, Category $category, string $id)
    {
        $product = $this->category->update(UpdateCategoryDTO::makeFromRequest($request));
        if (!$product) {
            return back();
        }
        return redirect()
            ->route('categories.index')
            ->with('message', 'Atualizado com sucesso!');
    }
    public function destroy(string $id)
    {
        $this->category->delete($id);
        return redirect()
            ->route('categories.index')
            ->with('message', 'Deletado com sucesso!');
    }
}
