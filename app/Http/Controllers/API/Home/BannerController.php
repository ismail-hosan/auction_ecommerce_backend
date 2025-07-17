<?php

namespace App\Http\Controllers\API\Home;

use App\Models\Category;
use App\Models\Banner;
use App\Models\SubCategory;
use App\Traits\apiresponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use App\Helper\Helper;
use Exception;

class BannerController extends Controller
{
    use apiresponse;
    /**
     * Get All Active Category
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $banner = Banner::where('status', 'active')->with('category')->get();
        return $this->success($banner, 'Categories Retrieved Successfully');
    }

        public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:190', 'unique:banners,title'],
            'sub_title' => ['required', 'string'],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4048',
            'button_text' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id']
        ]);

        try {
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $path = Helper::fileUpload($image, 'banner', Str::slug($request->title));
                
            }
            $banner = Banner::create([
                'title' => $request->title,
                'sub_title' => $request->sub_title,
                'category_id' => $request->category_id,
                'slug' => Str::slug($request->title),
                'status' => $request->status,
                'image' => $path
            ]);

            return $this->success($banner, 'Banner created successfully', 201);
            
            
        } catch (Exception $e) {
            return $this->error($e->getMessage(), 'Banner Store Error', 500);
        }
    }

    public function show($id)
    {
        try {
            $banner = Banner::findOrFail($id);
            return $this->success($banner, 'Banner item retrieved successfully', 200);
             
        } catch (Exception $e) {
            return $this->error($e->getMessage(), 'Banner Show Error', 500);
        }
    }

public function update(Request $request, $id)
{
    $request->validate([
        'title' => ['required', 'string', 'max:190', 'unique:banners,title,'.$id],
        'sub_title' => ['required', 'string'],
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4048',
        'button_text' => ['required', 'string'],
        'category_id' => ['required', 'exists:categories,id']
    ]);

    try {
        $banner = Banner::findOrFail($id);
        
        $updateData = [
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            'category_id' => $request->category_id,
            'slug' => Str::slug($request->title),
            'status' => $request->status,
            'button_text' => $request->button_text
        ];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $path = Helper::fileUpload($image, 'banner', Str::slug($request->title));
            $updateData['image'] = $path;
        }

        $banner->update($updateData);

        return $this->success($banner, 'Banner updated successfully');
        
    } catch (Exception $e) {
        return $this->error($e->getMessage(), 'Banner Update Error', 500);
    }
}

public function destroy($id)
{
    try {
        $banner = Banner::findOrFail($id);
        $banner->delete();
        return $this->success([], 'Banner deleted successfully', 200);
        
    } catch (Exception $e) {
        return $this->error($e->getMessage(), 'Banner Destroy Error', 500);
    }
}



}
