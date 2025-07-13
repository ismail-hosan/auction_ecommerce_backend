<?php

namespace App\Http\Controllers\Web\Backend\CMS\AboutPage;

use App\Enums\Page;
use App\Models\CMS;
use App\Enums\Section;
use App\Helper\Helper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class AboutPageController extends Controller
{
    /**
     * Display the banner section of the homepage.
     *
     * @return \Illuminate\View\View
     */

    public function bannerSection()
    {
        // Retrieve the CMS data for the banner section of the homepage
        $data = CMS::where('page', Page::AboutPage)->where('section', Section::BannerSection)->first();
        return view('backend.layout.cms.about-page.banner', compact('data'));
    }

    /**
     * Store or update the first section of the homepage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeBannerSection(Request $request)
    {
        $request->validate([
            'main_text' => 'nullable',
            'sub_text' => 'nullable',
            'button_text' => 'nullable',
        ]);


        // Retrieve existing CMS data for the banner section, if it exists
        $data = CMS::where('page', Page::AboutPage)->where('section', Section::BannerSection)->first();

        // Update or create record
        $data = CMS::updateOrCreate(
            [
                'page' => Page::AboutPage,
                'section' => Section::BannerSection,
            ],
            [
                'main_text' => $request->main_text,
                'sub_text' => $request->sub_text,
                'button_text' => $request->button_text,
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


    /**
     * Display the about section of the homepage.
     *
     * @return \Illuminate\View\View
     */

    public function aboutSection()
    {
        // Retrieve the CMS data for the banner section of the homepage
        $data = CMS::where('page', Page::AboutPage)->where('section', Section::AboutSection)->first();

        return view('backend.layout.cms.about-page.about', compact('data'));
    }

    /**
     * Store or update the about section of the homepage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */


    public function storeAboutSection(Request $request)
    {
        $request->validate([
            'title' => 'nullable',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4048',
        ]);



        $data = CMS::where('page', Page::AboutPage)->where('section', Section::AboutSection)->first();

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
                'page' => Page::AboutPage,
                'section' => Section::AboutSection,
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
}
