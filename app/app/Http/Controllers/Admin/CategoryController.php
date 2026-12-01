<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CategoryType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $type = CategoryType::tryFrom((string) $request->query('tipo')) ?? CategoryType::Project;

        $categories = Category::ofType($type)->get()->each(fn ($c) => $c->setAttribute('usage', $c->usageCount()));

        return view('admin.categories.index', compact('categories', 'type'));
    }

    public function create(Request $request): View
    {
        $type = CategoryType::tryFrom((string) $request->query('tipo')) ?? CategoryType::Project;

        return view('admin.categories.form', ['category' => new Category(['type' => $type])]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $category = Category::create($request->validated() + ['sort_order' => 0]);
        ActivityLogger::log('created', "Criou a categoria «{$category->name}»", $category);

        return redirect()->route('admin.categories.index', ['tipo' => $category->type->value])->with('success', 'Categoria criada.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());
        ActivityLogger::log('updated', "Editou a categoria «{$category->name}»", $category);

        return redirect()->route('admin.categories.index', ['tipo' => $category->type->value])->with('success', 'Categoria guardada.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $usage = $category->usageCount();
        $category->delete(); // os conteúdos associados ficam "sem categoria" (nullOnDelete)
        ActivityLogger::log('deleted', "Eliminou a categoria «{$category->name}»", $category);

        return redirect()->route('admin.categories.index', ['tipo' => $category->type->value])
            ->with('success', $usage ? "Categoria eliminada. {$usage} conteúdo(s) ficaram sem categoria." : 'Categoria eliminada.');
    }
}
