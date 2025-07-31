<?php
namespace App\Http\Controllers\API\Home;

use App\Http\Controllers\Controller;
use App\Models\BookMark;
use App\Models\Category;
use App\Models\Product;
use App\Models\SubCategory;
use App\Traits\apiresponse;
use Illuminate\Support\Facades\Request;

class CategoryController extends Controller
{
    use apiresponse;
    /**
     * Get All Active Category
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories = Category::where('status', 'active')->with('subcategories')->get();
        return $this->success($categories, 'Categories Retrieved Successfully');
    }

    /**
     * Get Sub Category
     * @return \Illuminate\Http\Response
     */
    public function SubCategory()
    {
        $subCat = SubCategory::with('category')->get();
        return $this->success($subCat, 'Sub Categories Retrieved Successfully');
    }

    /**
     * Category wise Sub Category
     * @param Category $category
     * @return \Illuminate\Http\Response
     */
    public function SubCategoryByCategory(Category $category)
    {
        $subCat = SubCategory::where('category_id', $category->id)->get();
        return $this->success($subCat, $category->title . ' Sub Categories Retrieved Successfully');
    }

}
