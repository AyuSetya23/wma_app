<?php

namespace App\Http\Controllers\Admin\Master\Units;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Unit;
use App\Http\Requests\UnitsRequest;
use App\Services\UnitsService;


class UnitsController extends Controller
{
    public function index()
    {
        $data = Unit::all();
        return view('admin.master.units.index', compact('data'));
    }
    public function add(Request $request)
    {
        $editable = false;
        return view('admin.master.units.add', compact('editable'));
    }
public function store(Request $request, UnitsRequest $unitsRequest, UnitsService $unitsService)
{
    try {
        $input = $unitsRequest->validated();

        if ($request->editable == 'false') {
            $unitsService->create($input);
            $message = 'Data Berhasil Disimpan!';
        } else {
            $unitsService->update($input);
            $message = 'Data Berhasil Diupdate!';
        }

        return redirect()->route('admin.master.units.index')->with('success', $message);
    } catch (\Exception $e) {
        return redirect()->back()->with('error', $e->getMessage());
    }
}
    public function edit($id, UnitsService $unitsService)
    {
        $editable = true;
        $data = $unitsService->findById($id);
        return view('admin.master.units.add', compact('data', 'editable'));
    }

    public function delete($id, UnitsService $unitsService)
    {
        $unitsService->delete($id);
        return redirect()->route('admin.master.units.index')->with('message', 'Data Berhasil Dihapus!');
    }
}


