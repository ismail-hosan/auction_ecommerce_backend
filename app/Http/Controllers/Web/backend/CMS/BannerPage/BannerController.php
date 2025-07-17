<?php
namespace App\Http\Controllers\Web\Backend\CMS\BannerPage;

use App\Enums\Page;
use App\Enums\Section;
use App\Helper\Helper;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;
use Validator;

class BannerController extends Controller
{
    public function index()
    {
        // Get sliders without any specific order from database
        $sliders = CMS::where('page', Page::BannerPage)
            ->where('section', Section::BannerSlider)
            ->get();

        // Get ordered IDs from cache/session or create new order
        $orderedIds = Cache::get('banner_slider_order', $sliders->pluck('id')->toArray());

        // Sort sliders according to the ordered IDs
        $orderedSliders = collect($orderedIds)
            ->map(function ($id) use ($sliders) {
                return $sliders->firstWhere('id', $id);
            })
            ->filter();

        // If we have new sliders not in the ordered list, append them
        $newSliders = $sliders->whereNotIn('id', $orderedIds);
        if ($newSliders->isNotEmpty()) {
            $orderedSliders = $orderedSliders->merge($newSliders);
            $this->updateSliderOrder($orderedSliders->pluck('id')->toArray());
        }

        return view('backend.layout.cms.banner.index', ['sliders' => $orderedSliders]);
    }

    public function create()
    {
        return view('backend.layout.cms.banner.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:4048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $imagePath = Helper::fileUpload(
            $request->file('image'),
            'banner-sliders',
            $request->title ?: 'banner-' . time()
        );

        $slider = CMS::create([
            'page' => Page::BannerPage,
            'section' => Section::BannerSlider,
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            'button_text' => $request->button_text,
            'image' => $imagePath,
            'status' => 'active',
        ]);

        // Add new slider ID to the end of the order list
        $orderedIds = Cache::get('banner_slider_order', []);
        $orderedIds[] = $slider->id;
        $this->updateSliderOrder($orderedIds);

        return redirect()->route('admin.cms.banner.index')->with('notify-success', 'Slider added successfully!');
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:c_m_s,id'
        ]);

        $slider = CMS::findOrFail($request->id);
        $slider->status = $request->status ? 'active' : 'inactive';
        $slider->save();

        return response()->json(['message' => 'Status updated successfully']);
    }

    public function reorder(Request $request)
    {
        $this->updateSliderOrder($request->order);
        return response()->json(['message' => 'Order updated successfully']);
    }

    protected function updateSliderOrder(array $orderedIds)
    {
        Cache::put('banner_slider_order', $orderedIds, now()->addDays(30));
    }

public function edit($id)
{
    $slider = CMS::findOrFail($id);
    return view('backend.layout.cms.banner.edit', compact('slider'));
}

public function update(Request $request, $id)
{
    $validator = Validator::make($request->all(), [
        'title' => 'nullable|string|max:255',
        'sub_title' => 'nullable|string|max:255',
        'button_text' => 'nullable|string|max:255',
        'image' => 'sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:4048',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    $slider = CMS::findOrFail($id);

    // Handle image upload if new image is provided
    if ($request->hasFile('image')) {
        // Delete old image
        Helper::deleteFile($slider->image);
        
        // Upload new image
        $imagePath = Helper::fileUpload(
            $request->file('image'), 
            'banner-sliders',
            $request->title ?: 'banner-'.time()
        );
        $slider->image = $imagePath;
    }

    // Update other fields
    $slider->title = $request->title;
    $slider->sub_title = $request->sub_title;
    $slider->button_text = $request->button_text;
    $slider->save();

    return redirect()->route('admin.cms.banner.index')
                   ->with('notify-success', 'Slider updated successfully!');
}

    public function destroy($id)
    {
        $slider = CMS::findOrFail($id);
        // Delete the image file first
        Helper::deleteFile($slider->image);
        $slider->delete();

        // Remove from ordered IDs cache
        $orderedIds = Cache::get('banner_slider_order', []);
        $orderedIds = array_diff($orderedIds, [$id]);
        $this->updateSliderOrder($orderedIds);

        return redirect()->back()->with('notify-success', 'Slider deleted successfully');
    }
}