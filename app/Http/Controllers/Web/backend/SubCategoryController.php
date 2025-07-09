<?php
namespace App\Http\Controllers\Web\backend;

use App\Helper\Helper;
use App\Http\Controllers\Controller;
use App\Models\SubCategory;
use App\Traits\apiresponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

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
            $category              = new SubCategory();
            $category->category_id = $request->category_id;
            $category->title       = $request->title;
            $category->slug        = Str::slug($request->title);

            if ($request->hasFile('image')) {
                $image           = $request->file('image');
                $category->image = Helper::fileUpload($image, 'subcategory', Str::slug($request->title));
            }
            if ($request->tranding) {
                $category->tranding = true;
            }

            if ($request->popular) {
                $category->popular = true;
            }

            $category->save();
            return $this->success($category, 'Sub Category created successfully');
        } catch (\Exception $exception) {
            return $this->error([], $exception->getMessage(), 422);
        }
    }
}
