<?php

namespace App\Http\Controllers\Web\Backend\CMS\HomePage;

use App\Enums\Page;
use App\Enums\Section;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class HomePageController extends Controller
{
    /**
     * Display the first section of the homepage.
     *
     * @return \Illuminate\View\View
     */

    /**
     * Display the banner section of the homepage.
     *
     * @return \Illuminate\View\View
     */

    public function bannerSection()
    {
        // Retrieve the CMS data for the banner section of the homepage
        $data = CMS::where('page', Page::HomePage)->where('section', Section::BannerSection)->first();
        return view('backend.layouts.cms.home-page.banner-section', compact('data'));
    }

    /**
     * Store or update the first section of the homepage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
//    public function storeBannerSection(Request $request)
//    {
//        $request->validate([
//            'main_text' => 'nullable',
//            'sub_text' => 'nullable',
//            'button_text' => 'nullable',
//        ]);
//
//
//        // Retrieve existing CMS data for the banner section, if it exists
//        $data = CMS::where('page', Page::HomePage)->where('section', Section::BannerSection)->first();
//
//        // Update or create record
//        $data = CMS::updateOrCreate(
//            [
//                'page' => Page::HomePage,
//                'section' => Section::BannerSection,
//            ],
//            [
//                'main_text' => $request->main_text,
//                'sub_text' => $request->sub_text,
//                'button_text' => $request->button_text,
//            ]
//        );
//
//        if ($data)
//        {
//            return redirect()->back()->with('notify-success', 'Data Updated Successfully');
//        }
//        else
//        {
//            return redirect()->back()->with('notify-warning', 'Data Update Failed');
//        }
//    }

    public function storeBannerSection(Request $request)
    {
        $request->validate([
            'main_text' => 'nullable',
            'sub_text' => 'nullable',
            'button_text' => 'nullable',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // validate each image
        ]);

        // Update or create CMS record
        $data = CMS::updateOrCreate(
            [
                'page' => Page::HomePage,
                'section' => Section::BannerSection,
            ],
            [
                'main_text' => $request->main_text,
                'sub_text' => $request->sub_text,
                'button_text' => $request->button_text,
            ]
        );

        // Delete selected gallery images
        if ($request->has('delete_gallery')) {
            foreach ($request->delete_gallery as $id) {
                $gallery = Gallery::find($id);
                if ($gallery) {
                    $imagePath = public_path($gallery->gallery);
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                    $gallery->delete();
                }
            }
        }

        // Handle gallery uploads
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $image) {
                $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();

                // Save in public folder (not storage)
                $image->move(public_path('uploads/banner-gallery'), $imageName);

                // Save record in galleries table
                Gallery::create([
                    'c_m_s_id' => $data->id,
                    'gallery' => 'uploads/banner-gallery/' . $imageName,
                    'status' => 'active',
                ]);
            }
        }

        if ($data) {
            return redirect()->back()->with('notify-success', 'Data Updated Successfully');
        } else {
            return redirect()->back()->with('notify-warning', 'Data Update Failed');
        }
    }




    /**
     * Display the feature section of the homepage.
     *
     * @return \Illuminate\View\View
     */

    public function differenceSection()
    {

        $data[0] = CMS::where('page', Page::HomePage)->where('section', Section::DifferenceSection)->first();
        $data[1] = CMS::where('page', Page::HomePage)->where('section', Section::DifferenceSection)->skip(1)->first();
        $data[2] = CMS::where('page', Page::HomePage)->where('section', Section::DifferenceSection)->skip(2)->first();

        return view('backend.layouts.cms.home-page.difference-section', compact('data'));
    }

    /**
     * Store or update the feature section of the homepage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeDifferenceSection(Request $request)
    {
        $request->validate([
            'title' => 'nullable',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4048',
        ]);



        $data = CMS::where('page', Page::HomePage)->where('section', Section::DifferenceSection)->first();

        // Check Image Update
        // Handle image upload and replacement if a new image is provided

        if ($request->hasFile('image')) {
            // Remove old image if it exists
            if ($data) {
                $oldImagePath = $data->image;
                if ($oldImagePath && File::exists(public_path($oldImagePath))) {
                    File::delete(public_path($oldImagePath));
                }
            }

            // Generate a random string and store new image
            $featuredImage = Helper::fileUpload( $request->file( 'image' ), 'cms-image', $request->image);
        }else{
            // Use existing image if no new image is provided
//            $featuredImage = $data->image;
            $featuredImage = $data ? $data->image : null;
        }

        // Update or create record
        $data = CMS::updateOrCreate(
            [
                'page' => Page::HomePage,
                'section' => Section::DifferenceSection,
            ],
            [
                'title' => $request->title,
                'description' => $request->description,
                'image' => $featuredImage,
            ]
        );

        if ($data)
        {
            return redirect()->back()->with('notify-success', 'Data Updated Successfully');
        }
        else
        {
            return redirect()->back()->with('notify-warning', 'Data Update Failed');
        }
    }

    public function storeDifferenceSectionItemOne(Request $request)
    {
        $request->validate([
            'title' => 'nullable',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4048',
        ]);
        $getData = CMS::where('page', Page::HomePage)->where('section', Section::DifferenceSection)->skip(1)->first();

        // Check Image Update
        // Handle image upload and replacement if a new image is provided

        if ($request->hasFile('image')) {
            // Remove old image if it exists
            if ($getData) {
                $oldImagePath = $getData->image;
                if ($oldImagePath && File::exists(public_path($oldImagePath))) {
                    File::delete(public_path($oldImagePath));
                }
            }

            $featuredImage = Helper::fileUpload( $request->file( 'image' ), 'cms-image', $request->image);
        }else{

            $featuredImage = $getData ? $getData->image : null;
        }

        if ($getData){
            $data = $getData->update(
                [
                    'title' => $request->title,
                    'description' => $request->description,
                    'image' => $featuredImage,
                ]
            );
        }else{
            $data = CMS::create(
                [
                    'page' => Page::HomePage,
                    'section' => Section::DifferenceSection,
                    'title' => $request->title,
                    'description' => $request->description,
                    'image' => $featuredImage,

                ],
            );
        }

        if ($data)
        {
            return redirect()->back()->with('notify-success', 'Data Updated Successfully');
        }
        else
        {
            return redirect()->back()->with('notify-warning', 'Data Update Failed');
        }
    }

    public function storeDifferenceSectionItemTwo(Request $request)
    {
        $request->validate([
            'title' => 'nullable',
            'sub_title' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4048',
        ]);
        $getData = CMS::where('page', Page::HomePage)->where('section', Section::DifferenceSection)->skip(2)->first();

        // Check Image Update
        // Handle image upload and replacement if a new image is provided

        if ($request->hasFile('image')) {
            // Remove old image if it exists
            if ($getData) {
                $oldImagePath = $getData->image;
                if ($oldImagePath && File::exists(public_path($oldImagePath))) {
                    File::delete(public_path($oldImagePath));
                }
            }

            $featuredImage = Helper::fileUpload( $request->file( 'image' ), 'cms-image', $request->image);
        }else{

            $featuredImage = $getData ? $getData->image : null;
        }

        if ($getData){
            $data = $getData->update(
                [
                    'title' => $request->title,
                    'sub_title' => $request->sub_title,
                    'image' => $featuredImage,
                ]
            );
        }else{
            $data = CMS::create(
                [
                    'page' => Page::HomePage,
                    'section' => Section::DifferenceSection,
                    'title' => $request->title,
                    'sub_title' => $request->sub_title,
                    'image' => $featuredImage,

                ],
            );
        }

        if ($data)
        {
            return redirect()->back()->with('notify-success', 'Data Updated Successfully');
        }
        else
        {
            return redirect()->back()->with('notify-warning', 'Data Update Failed');
        }
    }


    /**
     * Display the journey section of the homepage.
     *
     * @return \Illuminate\View\View
     */

    public function processSection()
    {

        $data[0] = CMS::where('page', Page::HomePage)->where('section', Section::ProcessSection)->first();
        $data[1] = CMS::where('page', Page::HomePage)->where('section', Section::ProcessSection)->skip(1)->first();
        $data[2] = CMS::where('page', Page::HomePage)->where('section', Section::ProcessSection)->skip(2)->first();
        return view('backend.layouts.cms.home-page.process-section', compact('data'));
    }

    /**
     * Store or update the process section of the homepage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeProcessSection(Request $request)
    {
        $request->validate([
            'title' => 'nullable',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4048',
        ]);



        $data = CMS::where('page', Page::HomePage)->where('section', Section::ProcessSection)->first();


        // Check Image Update
        // Handle image upload and replacement if a new image is provided

        if ($request->hasFile('image')) {
            // Remove old image if it exists
            if ($data) {
                $oldImagePath = $data->image;
                if ($oldImagePath && File::exists(public_path($oldImagePath))) {
                    File::delete(public_path($oldImagePath));
                }
            }

            // Generate a random string and store new image
//            $randomString = Str::random(20);
//            $featuredImage = Helper::fileUpload($request->file('image'), 'cms-image', $randomString);
            $featuredImage = Helper::fileUpload( $request->file( 'image' ), 'cms-image', $request->image);
        }else{
            // Use existing image if no new image is provided
//            $featuredImage = $data->image;
            $featuredImage = $data ? $data->image : null;
        }

        // Update or create record
        $data = CMS::updateOrCreate(
            [
                'page' => Page::HomePage,
                'section' => Section::ProcessSection,
            ],
            [
                'title' => $request->title,
                'description' => $request->description,
                'image' => $featuredImage,
            ]
        );

        if ($data)
        {
            return redirect()->back()->with('notify-success', 'Data Updated Successfully');
        }
        else
        {
            return redirect()->back()->with('notify-warning', 'Data Update Failed');
        }
    }


    public function storeProcessSectionStepTwo(Request $request)
    {
        $request->validate([
            'title' => 'nullable',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4048',
        ]);
        $getData = CMS::where('page', Page::HomePage)->where('section', Section::ProcessSection)->skip(1)->first();

        // Check Image Update
        // Handle image upload and replacement if a new image is provided

        if ($request->hasFile('image')) {
            // Remove old image if it exists
            if ($getData) {
                $oldImagePath = $getData->image;
                if ($oldImagePath && File::exists(public_path($oldImagePath))) {
                    File::delete(public_path($oldImagePath));
                }
            }

            $featuredImage = Helper::fileUpload( $request->file( 'image' ), 'cms-image', $request->image);
        }else{

            $featuredImage = $getData ? $getData->image : null;
        }

        if ($getData){
            $data = $getData->update(
                [
                    'title' => $request->title,
                    'description' => $request->description,
                    'image' => $featuredImage,
                ]
            );
        }else{
            $data = CMS::create(
                [
                    'page' => Page::HomePage,
                    'section' => Section::ProcessSection,
                    'title' => $request->title,
                    'description' => $request->description,
                    'image' => $featuredImage,

                ],
            );
        }

        if ($data)
        {
            return redirect()->back()->with('notify-success', 'Data Updated Successfully');
        }
        else
        {
            return redirect()->back()->with('notify-warning', 'Data Update Failed');
        }
    }

    public function storeProcessSectionStepThree(Request $request)
    {
        $request->validate([
            'title' => 'nullable',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4048',
        ]);
        $getData = CMS::where('page', Page::HomePage)->where('section', Section::ProcessSection)->skip(2)->first();

        // Check Image Update
        // Handle image upload and replacement if a new image is provided

        if ($request->hasFile('image')) {
            // Remove old image if it exists
            if ($getData) {
                $oldImagePath = $getData->image;
                if ($oldImagePath && File::exists(public_path($oldImagePath))) {
                    File::delete(public_path($oldImagePath));
                }
            }

            $featuredImage = Helper::fileUpload( $request->file( 'image' ), 'cms-image', $request->image);
        }else{

            $featuredImage = $getData ? $getData->image : null;
        }

        if ($getData){
            $data = $getData->update(
                [
                    'title' => $request->title,
                    'description' => $request->description,
                    'image' => $featuredImage,
                ]
            );
        }else{
            $data = CMS::create(
                [
                    'page' => Page::HomePage,
                    'section' => Section::ProcessSection,
                    'title' => $request->title,
                    'description' => $request->description,
                    'image' => $featuredImage,

                ],
            );
        }

        if ($data)
        {
            return redirect()->back()->with('notify-success', 'Data Updated Successfully');
        }
        else
        {
            return redirect()->back()->with('notify-warning', 'Data Update Failed');
        }
    }


}
