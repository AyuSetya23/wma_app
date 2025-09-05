<?php

namespace App\Http\Controllers\Admin\Master\Category;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Requests\CategoryRequest;
use App\Services\CategoryService;

class CategoryController extends Controller
{
    public function index()
    {
        $data = Category::all();
        return view('admin.master.category.index', compact('data'));
    }

    public function add(Request $request)
    {
        $editable = false;
        return view('admin.master.category.add', compact('editable'));
    }

    public function store(Request $request, CategoryRequest $categoryRequest, CategoryService $categoryService)
    {
        try {
            $message = '';
            $input = $categoryRequest->validated();
            if ($categoryRequest->editable == 'false') {
                $categoryService->insert($input);
                $message = 'Data Berhasil Disimpan!';
            } else {
                $categoryService->update($input);
                $message = 'Data Berhasil Diupdate!';
            }

            return redirect()->route('admin.master.category.index')->with('message', $message);
        } catch (\Throwable $th) {
            return back()->with('errors', $th->getMessage());
        }
    }

    public function edit($id, CategoryService $categoryService)
    {
        $editable = true;
        $data = $categoryService->findById($id);
        return view('admin.master.category.add', compact('data', 'editable'));
    }

    public function delete($id, CategoryService $categoryService)
    {
        $categoryService->delete($id);
        return redirect()->route('admin.master.category.index')->with('message', 'Data Berhasil Dihapus!');
    }
}
