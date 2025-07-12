<?php
namespace App\Http\Controllers\Web\Frontend;

use App\Models\FAQ;
use App\Models\Product;
use App\Models\DynamicPage;
use App\Traits\apiresponse;
use App\Models\SystemSetting;
use App\Http\Controllers\Controller;
use App\Models\Category;

class HomeController extends Controller
{
    use apiresponse;

    /**
     * System Settings
     * @return \Illuminate\Http\Response
     */
    public function getSettings()
    {
        $systemSetting = SystemSetting::first();
        return $this->success($systemSetting, "Settings fetched successfully", 200);
    }
    /**
     * Get Fags
     * @return JsonResponse
     */
    public function fags()
    {
        $faqs = FAQ::where('status', 'active')->get();
        return $this->success($faqs, 'Faqs Retrieved Successfully');
    }
    /**
     * Dynamic Pages
     * @return \Illuminate\Http\Response
     */
    public function dynamicPages()
    {
        $pages = DynamicPage::get([
            'id',
            'page_title',
            'page_slug',
        ]);
        if (empty($pages)) {
            return $this->error(null, "Pages not found", 404);
        } else {
            return $this->success($pages, "Pages fetched successfully", 200);
        }
    }
    /**
     * Dynamic Pages
     * @return \Illuminate\Http\Response
     */
    public function dynamicPage($slug)
    {
        $page = DynamicPage::where('page_slug', $slug)->first();
        if (empty($page)) {
            return $this->error(null, "Page not found", 404);
        }
        return $this->success($page, "Page fetched successfully", 200);
    }

    /**
     * Get trending Categories
     * @return \Illuminate\Http\Response
     */
    public function trendingCategories()
    {
        $trendingCategories = Category::where('trending', '1')->where('status', 'active')->get([
            'id',
            'title',
            'slug',
            'image',
        ]);
        return $this->success($trendingCategories, 'Trending Categories', 200);
    }
    /**
     * Get trending Categories
     * @return \Illuminate\Http\Response
     */
    public function popularCategories()
    {
        $popularCategories = Category::where('popular', '1')->where('status', 'active')->get([
            'id',
            'title',
            'slug',
            'image',
        ]);
        return $this->success($popularCategories, 'Popular Categories', 200);
    }

    

}
