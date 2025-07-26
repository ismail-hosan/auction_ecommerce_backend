<?php
namespace App\Http\Controllers\Web\backend;

use Exception;
use App\Helper\Helper;
use App\Models\SubCategory;
use App\Traits\apiresponse;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class SubCategoryController extends Controller
{
    use apiresponse;
    /**
     * Display a listing of the resource.
     * @param $id
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validatedd = Validator::make($request->all(), [
            'title' => ['required', 'string', 'max:190', 'unique:sub_categories,title,' . $request->id],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        if ($validatedd->fails()) {
            return $this->error($validatedd->errors(), 'Validation Error', 422);
        }

        try {
            $category = new SubCategory();
            $category->category_id = $request->category_id;
            $category->title = $request->title;
            $category->slug = Str::slug($request->title);

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $category->image = Helper::fileUpload($image, 'subcategory', Str::slug($request->title));
            }
            if ($request->trending) {
                $category->trending = true;
            }

            if ($request->popular) {
                $category->popular = true;
            }

            $category->save();
            return $this->success($category, 'Sub Category created successfully');
        } catch (Exception $exception) {
            return $this->error([], $exception->getMessage(), 422);
        }
    }

    public function edit(SubCategory $subcategory)
    {
        // Ensure the image URL is complete
        $subcategory->image = $subcategory->image ? asset($subcategory->image) : null;
        return $this->success($subcategory, 'Subcategory data retrieved successfully');
    }


    public function update(Request $request, SubCategory $subcategory)
    {
        $validated = Validator::make($request->all(), [
            'title' => ['required', 'string', 'max:190', 'unique:sub_categories,title,' . $subcategory->id],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($validated->fails()) {
            return $this->error($validated->errors(), 'Validation Error', 422);
        }

        try {
            $subcategory->title = $request->title;
            $subcategory->slug = Str::slug($request->title);

            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($subcategory->image) {
                    Helper::deleteFile($subcategory->image);
                }

                $image = $request->file('image');
                $subcategory->image = Helper::fileUpload($image, 'subcategory', Str::slug($request->title));
            }

            $subcategory->trending = $request->trending ? true : false;
            $subcategory->popular = $request->popular ? true : false;

            $subcategory->save();
            return $this->success($subcategory, 'Sub Category updated successfully');
        } catch (Exception $exception) {
            return $this->error([], $exception->getMessage(), 422);
        }
    }

    public function destroy(SubCategory $subcategory)
    {
        try {
            // Delete the image file if exists
            if ($subcategory->image) {
                Helper::deleteFile($subcategory->image);
            }

            $subcategory->delete();
            return $this->success($subcategory, 'Sub Category deleted successfully');
        } catch (Exception $exception) {
            return $this->error($subcategory, $exception->getMessage(), 422);
        }
    }
}
