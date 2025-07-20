<?php

namespace App\Http\Controllers\Web\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Suspicious;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Str;

class SuspiciousController extends Controller
{
    public function list(Request $request)
    {
        if ($request->ajax()) {
        $data = Suspicious::latest();
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('bulk_check', function ($data) {
                return '<input type="checkbox" class="select_data" value="'.$data->id.'">';
            })
            ->addColumn('name', function ($data) {
                return $data->name;
            })
            ->addColumn('slug', function ($data) {
                return $data->slug;
            })
            ->addColumn('status', function ($data) {
                $status = $data->status;
                return '<div class="form-check form-switch mb-2">
                    <input class="form-check-input" onclick="showStatusChangeAlert('.$data->id.')" 
                    type="checkbox" '.($status == 'active' ? 'checked' : '').'>
                </div>';
            })
            ->addColumn('action', function ($data) {
                $editBtn = '<a href="'.route('admin.suspicious.edit', $data->id).'" class="btn btn-sm btn-primary">
                    <i class="fa-solid fa-pen-to-square"></i></a>';
                
                $deleteBtn = '<button onclick="showDeleteConfirm('.$data->id.', \''.route('admin.suspicious.destroy', $data->id).'\')" 
                    class="btn btn-sm btn-danger">
                    <i class="fa-solid fa-trash"></i></button>';
                    
                return $editBtn.' '.$deleteBtn;
            })
            ->rawColumns(['bulk_check', 'status', 'action'])
            ->make(true);
    }
    return view('backend.layout.suspicious.index');
    }

    public function create()
    {
        return view('backend.layout.suspicious.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:suspicious,name',
            'status' => 'required|in:active,inactive',
        ]);

        try {
            $suspicious = Suspicious::create([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'status' => $request->status
            ]);

            flash()->success('Suspicious created successfully!');
            return redirect()->route('admin.suspicious.list');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

public function edit($id)
{
    $suspicious = Suspicious::findOrFail($id);
    return view('backend.layout.suspicious.edit', compact('suspicious'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255|unique:suspicious,name,'.$id,
        'status' => 'required|in:active,inactive',
    ]);

    try {
        $suspicious = Suspicious::findOrFail($id);
        $suspicious->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status
        ]);

        return redirect()->route('admin.suspicious.list')
            ->with('success', 'Suspicious updated successfully');
    } catch (\Exception $e) {
        return redirect()->back()
            ->with('error', $e->getMessage())
            ->withInput();
    }
}

    public function destroy($id)
    {
        try {
            $suspicious = Suspicious::findOrFail($id);
            $suspicious->delete();

            return response()->json([
                'success' => true,
                'message' => 'Suspicious deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function status($id)
    {
        $suspicious = Suspicious::findOrFail($id);
        $suspicious->status = $suspicious->status == 'active' ? 'inactive' : 'active';
        $suspicious->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
            'status' => $suspicious->status
        ]);
    }

    public function bulkDelete(Request $request)
{
    $request->validate([
        'ids' => 'required|array',
        'ids.*' => 'exists:suspicious,id',
    ]);

    try {
        Suspicious::whereIn('id', $request->ids)->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Selected items deleted successfully'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}
}