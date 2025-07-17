<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Suspicious;
use App\Traits\apiresponse;
use Exception;
use Illuminate\Support\Str;

class SuspiciusController extends Controller
{
    use apiresponse;

    public function index()
    {
        try {
            $suspicious = Suspicious::all();
            return $this->success($suspicious, 'Suspicious List', 200);
        } catch (Exception $e) {
            return $this->error($e->getMessage(), 'Suspicious Fetch Error', 500);
        }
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

            return $this->success($suspicious, 'Suspicious created successfully', 201);
            
            
        } catch (Exception $e) {
            return $this->error($e->getMessage(), 'Suspicious Store Error', 500);
        }
    }

    public function show($id)
    {
        try {
            $suspicious = Suspicious::findOrFail($id);
            return $this->success($suspicious, 'Suspicious item retrieved successfully', 200);
            
            
        } catch (Exception $e) {
            return $this->error($e->getMessage(), 'Suspicious Show Error', 500);
        }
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

            return $this->success($suspicious, 'Suspicious updated successfully', 200);
            
        } catch (Exception $e) {
            return $this->error($e->getMessage(), 'Suspicious Update Error', 500);
        }
    }


    public function destroy($id)
    {
        try {
            $suspicious = Suspicious::findOrFail($id);
            $suspicious->delete();
            return $this->success($suspicious, 'Suspicious deleted successfully', 200);
            
        } catch (Exception $e) {
            return $this->error($e->getMessage(), 'Suspicious Destroy Error', 500);
        }
    }

    
}


