<?php

namespace App\Http\Controllers\Admin\Master\Products;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use App\Services\CategoryService;
use App\Services\UnitsService;
use App\Services\ProductsService;
use App\Http\Requests\ProductsRequest;
use App\Models\Category;

class ProductsController extends Controller
{
    public function index(Request $request)
    {      
        if($request->input('category_code')){
            $data = Products::where('category_code', $request->input('category_code'))->get();
        }else{
            $data = Products::all(); 
        }
        
        $category = Category::all();
        return view('admin.master.products.index', compact('data', 'category'));
    }
   

    public function add(Request $request, UnitsService $unitsService, CategoryService $categoryService)
    {
        $category = $categoryService->get();
        $units = $unitsService->get();
        $editable = false;
        return view('admin.master.products.add', compact('editable', 'units', 'category'));
    }

    public function store(Request $request, ProductsRequest $productsRequest, ProductsService $productsService)
    {
        try {
            $message = '';
            $input = $productsRequest->validated();
            if ($productsRequest->editable == 'false') {
                $productsService->insert($input);
                $message = 'Data Berhasil Disimpan!';
            } else {
                $productsService->update($input);
                $message = 'Data Berhasil Diupdate!';
            }

            return redirect()->route('admin.master.products.index')->with('message', $message);
        } catch (\Throwable $th) {
            return back()->with('errors', $th->getMessage());
        }
    }

    public function edit($id, productsService $productsService,  UnitsService $unitsService, CategoryService $categoryService)
    {
        $editable = true;
        $category = $categoryService->get();
        $units = $unitsService->get();
        $data = $productsService->findById($id);
        return view('admin.master.products.add', compact('data', 'editable','units','category'));
    }

    public function getByCategory(Request $request)
    {
    
    $categoryCode = $request->category;

    // pastikan di DB field yg dipakai sesuai, contoh: category_code
    $data = Products::where('category_code', $categoryCode)->get();

    return redirect()->route('admin.master.products.index')->with('data', $data);
    // return view('products.table', compact('products'));
    }

}




