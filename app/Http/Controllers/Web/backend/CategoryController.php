<?php
namespace App\Http\Controllers\Web\backend;

use Exception;
use App\Helper\Helper;
use App\Models\Category;
use Illuminate\Http\File;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\CategoryRequest;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\Response
     */
public function index(Request $request)
{
    if ($request->ajax()) {
        $data = Category::with('subCategories')->latest();
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('image', function ($data) {
                $image = $data->image;
                return '<img src="' . asset($image ?? 'backend/app-assets/images/elements/homepod.png') . '" class="img-fluid" width="50" height="50">';
            })
            ->addColumn('trending', function ($data) {
                return '<div class="form-check form-check-primary ms-3">
                            <input class="form-check-input fs-5" type="checkbox" value="1" name="trending"
                                id="trending" ' . ($data->trending == true ? 'checked' : '') . ' disabled>
                        </div>';
            })
            ->addColumn('popular', function ($data) {
                return '<div class="form-check form-check-primary ms-3">
                            <input class="form-check-input fs-5" type="checkbox" value="1" name="popular"
                                id="popular" ' . ($data->popular == true ? 'checked' : '') . ' disabled>
                        </div>';
            })
            ->addColumn('subcategory', function ($data) {
                $html = '';
                foreach ($data->subCategories as $subCategory) {
                    $html .= '<span class="badge text-bg-primary position-relative me-2 mb-1 d-inline-block" style="padding-right: 50px;">'
                        . $subCategory->title .
                        '<span class="bg-danger p-1 rounded position-absolute topMinusAndRight" style="right: 0;" title="Delete">
                            <i class="fa-regular fa-trash-can" onclick="deleteSubCategory(event, ' . $subCategory->id . ')"></i>
                        </span>' .
                        '<span class="bg-success p-1 rounded position-absolute topMinusAndRight" style="right: 25px;" title="Edit">
                            <i class="fa-regular fa-pen-to-square" onclick="editSubCategory(event, ' . $subCategory->id . ')"></i>
                        </span>' .
                        '</span>';
                }

                if (empty($html)) {
                    $html = '<span class="badge text-bg-secondary">No Sub Category</span>';
                }

                return $html;
            })
            ->addColumn('add_subcategory', function ($data) {
                return '<button type="button" class="btn btn-primary btn-sm" onclick="addSubCategory(event,' . $data->id . ')">
                            <i class="fa-solid fa-plus"></i>
                        </button>';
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
            ->addColumn('action', function ($data) {
                $viewRoute = route('admin.category.edit', ['category' => $data->id]);
                return '<div>
                     <a class="btn btn-sm btn-primary" href="' . $viewRoute . '">
                         <i class="fa-solid fa-pen"></i>
                     </a>
                     <button type="button" onclick="showDeleteAlert(' . $data->id . ')" class="btn btn-sm btn-danger">
                         <i class="fa-regular fa-trash-can"></i>
                     </button>
                 </div>';
            })
            // Add export customization for trending, popular, and status
            ->setRowAttr([
                'data-export-trending' => function ($data) {
                    return $data->trending ? 'Yes' : 'No';
                },
                'data-export-popular' => function ($data) {
                    return $data->popular ? 'Yes' : 'No';
                },
                'data-export-status' => function ($data) {
                    return $data->status == 'active' ? 'Active' : 'Inactive';
                },
            ])
            ->rawColumns(['bulk_check', 'trending', 'add_subcategory', 'subcategory', 'popular', 'image', 'status', 'action'])
            ->make(true);
    }

    return view('backend.layout.category.index');
}

    /**
     * Store a newly created resource in storage.
     * @return View
     */
    public function create()
    {
        return view('backend.layout.category.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CategoryRequest $request)
    {
        try {
            $category = new Category();
            $category->title = $request->title;
            $category->slug = Str::slug($request->validated('title'));

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $category->image = Helper::fileUpload($image, 'category', Str::slug($request->title));
            }
            if ($request->trending) {
                $category->trending = true;
            }

            if ($request->popular) {
                $category->popular = true;
            }

            $category->save();
            return redirect()->route('admin.category.index')->with('t-success', 'Category created successfully');
        } catch (Exception $exception) {
            return redirect()->back()->with('t-error', $exception->getMessage());
        }
    }

    /**
     * Edit the specified resource in storage.
     * @return View
     */
    public function edit(Category $category)
    {
        return view('backend.layout.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:190', 'unique:categories,title,' . $category->id],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        try {
            $category->title = $request->title;
            $category->slug = Str::slug($request->title);

            if ($request->hasFile('image')) {

                if (File::exists(public_path($category->image))) {
                    File::delete(public_path($category->image));
                }

                $image = $request->file('image');
                $category->image = Helper::fileUpload($image, 'category', Str::slug($request->title));
            }
            if ($request->trending) {
                $category->trending = true;
            } else {
                $category->trending = false;
            }

            if ($request->popular) {
                $category->popular = true;
            } else {
                $category->popular = false;
            }

            $category->save();
            return redirect()->route('admin.category.index')->with('t-success', 'Category updated successfully');
        } catch (Exception $exception) {
            return redirect()->back()->with('t-error', $exception->getMessage());
        }

    }

    /**
     * Change the status of the specified resource.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function status(int $id): JsonResponse
    {
        $data = Category::findOrFail($id);
        if ($data->status == 'active') {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data' => $data,
            ]);
        } else {
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data' => $data,
            ]);
        }
    }

    /**
     * Delete the specified resource from storage.
     * @param  Category
     * @return \Illuminate\Http\Response
     */
    public function destroy(Category $category)
    {
        try {
            $category->delete();
            return response()->json([
                'success' => true,
                'message' => 'Category deleted successfully',
            ]);
        } catch (Exception $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ]);
        }
    }

    /**
     * multiple user destroy resource
     *
     * @return \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function bulkDelete(Request $request)
    {
        if ($request->ajax()) {
            $result = Category::whereIn('id', $request->ids)->get();

            if ($result) {
                Category::destroy($request->ids);
                return response()->json([
                    'success' => true,
                    'message' => 'Categories deleted successfully',
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Categories not found',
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



