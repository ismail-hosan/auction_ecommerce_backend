<?php
namespace App\Http\Controllers\Web\backend;

use Exception;
use App\Helper\Helper;
use App\Models\Banner;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\Models\Category;

use Yajra\DataTables\Facades\DataTables;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     * @param Request $request
     * @return \Illuminate\Contracts\View\View|\Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Banner::with('category')->latest();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($data) {
                    $image = $data->image;
                    return '<img src="' . asset($image ?? 'backend/app-assets/images/elements/homepod.png') . '" class="img-fluid" width="50" height="50">';
                })
                ->addColumn('title', function ($data) {
                    return $data->title;
                })
                ->addColumn('sub_title', function ($data) {
                    return $data->sub_title;
                })
                
                ->addColumn('slug', function ($data) {
                    return $data->slug;
                })
                ->addColumn('status', function ($data) {
                    $status = $data->status;
                    return '<div class="form-check form-switch">
                                <input class="form-check-input" onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" ' . ($status == 'active' ? 'checked' : '') . '>
                            </div>';
                })
                ->addColumn('bulk_check', function ($data) {
                    return Helper::tableCheckbox($data->id);
                })
                ->addColumn('button_text', function ($data) {
                    return $data->button_text;
                })
                ->addColumn('action', function ($data) {
                    $viewRoute = route('admin.banner.edit', ['banner' => $data->id]);
                    return '<div>
                         <a class="btn btn-sm btn-primary" href="' . $viewRoute . '">
                             <i class="fa-solid fa-pen"></i>
                         </a>
                         <button type="button" onclick="showDeleteAlert(' . $data->id . ')" class="btn btn-sm btn-danger">
                             <i class="fa-regular fa-trash-can"></i>
                         </button>
                     </div>';
                })
                ->rawColumns(['bulk_check', 'image', 'status', 'action'])
                ->make(true);
        }

        return view('backend.layout.banner.index');
    }

    /**
     * Show the form for creating a new resource.
     * @return \Illuminate\Contracts\View\View
     */
    public function create()
    {
        $categories = Category::all();
        return view('backend.layout.banner.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {


        $request->validate([
            'title' => ['required', 'string', 'max:190', 'unique:banners,title'],
            'sub_title' => ['required', 'string'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'button_text' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id']
        ]);

        try {
            $banner = new Banner();
            $banner->title = $request->title;
            $banner->sub_title = $request->sub_title;
            $banner->category_id = $request->category_id;
            $banner->slug = Str::slug($request->title);
            $banner->button_text = $request->button_text;
            $banner->status = 'active';

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $path = Helper::fileUpload($image, 'banner', Str::slug($request->title));
                $banner->image = $path;
            }
            $banner->save();
            return redirect()->route('admin.banner.index')->with('t-success', 'Banner created successfully');
        } catch (Exception $exception) {
            return redirect()->back()->with('t-error', $exception->getMessage())->withInput();
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @param  Banner $banner
     * @return \Illuminate\Contracts\View\View
     */
    public function edit(Banner $banner)
    {
        $categories = Category::all(); // Make sure to import the Category model
        return view('backend.layout.banner.edit', compact('banner', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     * @param  \Illuminate\Http\Request  $request
     * @param  Banner $banner
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Banner $banner)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:190', 'unique:banners,title,' . $banner->id],
            'sub_title' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'button_text' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        try {
            $banner->title = $request->title;
            $banner->sub_title = $request->sub_title;
            $banner->category_id = $request->category_id;
            $banner->button_text = $request->button_text;
            $banner->slug = Str::slug($request->title);

            if ($request->hasFile('image')) {
                // Delete old image if exists
                if (File::exists(public_path($banner->image))) {
                    File::delete(public_path($banner->image));
                }

                // Upload new image
                $image = $request->file('image');
                $banner->image = Helper::fileUpload($image, 'banner', Str::slug($request->title));
            }

            $banner->save();
            return redirect()->route('admin.banner.index')->with('t-success', 'Banner updated successfully');
        } catch (Exception $exception) {
            return redirect()->back()->with('t-error', $exception->getMessage());
        }
    }

    /**
     * Change the status of the specified resource.
     * @param int $id
     * @return JsonResponse
     */
    public function status(int $id): JsonResponse
    {
        $banner = Banner::findOrFail($id);
        if ($banner->status == 'active') {
            $banner->status = 'inactive';
            $banner->save();

            return response()->json([
                'success' => true,
                'message' => 'Banner unpublished successfully.',
                'data' => $banner,
            ]);
        } else {
            $banner->status = 'active';
            $banner->save();

            return response()->json([
                'success' => true,
                'message' => 'Banner published successfully.',
                'data' => $banner,
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param  Banner $banner
     * @return JsonResponse
     */
    public function destroy(Banner $banner)
    {
        try {
            if (File::exists(public_path($banner->image))) {
                File::delete(public_path($banner->image));
            }

            $banner->delete();
            return response()->json([
                'success' => true,
                'message' => 'Banner deleted successfully',
            ]);
        } catch (Exception $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ]);
        }
    }

    /**
     * Remove multiple resources from storage.
     * @param  Request $request
     * @return JsonResponse
     */
    public function bulkDelete(Request $request)
    {
        if ($request->ajax()) {
            $banners = Banner::whereIn('id', $request->ids)->get();

            if ($banners->isNotEmpty()) {
                foreach ($banners as $banner) {
                    if (File::exists(public_path($banner->image))) {
                        File::delete(public_path($banner->image));
                    }
                }

                Banner::destroy($request->ids);
                return response()->json([
                    'success' => true,
                    'message' => 'Banners deleted successfully',
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Banners not found',
                ]);
            }
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
            ]);
        }
    }
}