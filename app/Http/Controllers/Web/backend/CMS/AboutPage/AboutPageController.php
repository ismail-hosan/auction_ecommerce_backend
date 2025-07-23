<?php
namespace App\Http\Controllers\Web\backend\CMS\AboutPage;

use App\Enums\Page;
use App\Models\CMS;
use App\Enums\Section;
use App\Helper\Helper;
use App\Traits\apiresponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class AboutPageController extends Controller
{
    use apiresponse;
    public function aboutOneSection()
    {
        // Retrieve the CMS data for the banner section of the homepage
        $data = CMS::where('page', Page::AboutPage)->where('section', Section::AboutOneSection)->first();

        return view('backend.layout.cms.about-page.about_one', compact('data'));
    }

    public function storeAboutOneSection(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'nullable',
            'sub_title' => 'nullable',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4048',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        $data = CMS::where('page', Page::AboutPage)->where('section', Section::AboutOneSection)->first();

        if ($request->hasFile('image')) {
            // Remove old image if it exists
            if ($data) {
                $oldImagePath = $data->image;
                if ($oldImagePath && File::exists(public_path($oldImagePath))) {
                    File::delete(public_path($oldImagePath));
                }
            }

            // Generate a random string and store new image
            $featuredImage = Helper::fileUpload($request->file('image'), 'cms-image', $request->image);
        } else {
            $featuredImage = $data ? $data->image : null;
        }

        // Update or create record
        $data = CMS::updateOrCreate(
            [
                'page' => Page::AboutPage,
                'section' => Section::AboutOneSection,
            ],
            [
                'title' => $request->title,
                'sub_title' => $request->sub_title,
                'description' => $request->description,
                'image' => $featuredImage,
            ]
        );

        if ($data) {
            return redirect()->back()->with('notify-success', 'Data Updated Successfully');
        } else {
            return redirect()->back()->with('notify-warning', 'Data Update Failed');
        }
    }

    public function aboutTwoSection()
    {
        $data = CMS::where('page', Page::AboutPage)->where('section', Section::AboutTwoSection)->first();
        return view('backend.layout.cms.about-page.about_two', compact('data'));
    }

    public function storeAboutTwoSection(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'nullable',
            'description' => 'nullable',
            'button_text' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4048',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        $data = CMS::where('page', Page::AboutPage)->where('section', Section::AboutTwoSection)->first();

        if ($request->hasFile('image')) {
            // Remove old image if it exists
            if ($data) {
                $oldImagePath = $data->image;
                if ($oldImagePath && File::exists(public_path($oldImagePath))) {
                    File::delete(public_path($oldImagePath));
                }
            }

            // Generate a random string and store new image
            $featuredImage = Helper::fileUpload($request->file('image'), 'cms-image', $request->image);
        } else {
            $featuredImage = $data ? $data->image : null;
        }

        $data = CMS::updateOrCreate(
            [
                'page' => Page::AboutPage,
                'section' => Section::AboutTwoSection,
            ],
            [
                'title' => $request->title,
                'description' => $request->description,
                'button_text' => $request->button_text,
                'image'       => $featuredImage,
            ]
        );

        if ($data) {
            return redirect()->back()->with('notify-success', 'Data Updated Successfully');
        } else {
            return redirect()->back()->with('notify-warning', 'Data Update Failed');
        }
    }

    public function aboutThreeSection()
    {
        $data = CMS::where('page', Page::AboutPage)->where('section', Section::AboutThreeSection)->first();
        return view('backend.layout.cms.about-page.about_three', compact('data'));
    }

    public function storeAboutThreeSection(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'nullable',
            'description' => 'nullable',
            'button_text' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4048',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        $data = CMS::where('page', Page::AboutPage)->where('section', Section::AboutThreeSection)->first();

        if ($request->hasFile('image')) {
            // Remove old image if it exists
            if ($data) {
                $oldImagePath = $data->image;
                if ($oldImagePath && File::exists(public_path($oldImagePath))) {
                    File::delete(public_path($oldImagePath));
                }
            }

            // Generate a random string and store new image
            $featuredImage = Helper::fileUpload($request->file('image'), 'cms-image', $request->image);
        } else {
            $featuredImage = $data ? $data->image : null;
        }

        $data = CMS::updateOrCreate(
            [
                'page' => Page::AboutPage,
                'section' => Section::AboutThreeSection,
            ],
            [
                'title' => $request->title,
                'description' => $request->description,
                'button_text' => $request->button_text,
                'image'=> $featuredImage
            ]
        );

        if ($data) {
            return redirect()->back()->with('notify-success', 'Data Updated Successfully');
        } else {
            return redirect()->back()->with('notify-warning', 'Data Update Failed');
        }


    }

    public function aboutFourSection()
    {
        $data = CMS::where('page', Page::AboutPage)->where('section', Section::AboutFourSection)->first();
        return view('backend.layout.cms.about-page.about_four', compact('data'));
    }

    public function storeAboutFourSection(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'nullable',
            'description' => 'nullable',
            'button_text' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4048',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        $data = CMS::where('page', Page::AboutPage)->where('section', Section::AboutFourSection)->first();

        if ($request->hasFile('image')) {
            // Remove old image if it exists
            if ($data) {
                $oldImagePath = $data->image;
                if ($oldImagePath && File::exists(public_path($oldImagePath))) {
                    File::delete(public_path($oldImagePath));
                }
            }

            // Generate a random string and store new image
            $featuredImage = Helper::fileUpload($request->file('image'), 'cms-image', $request->image);
        } else {
            $featuredImage = $data ? $data->image : null;
        }

        $data = CMS::updateOrCreate(
            [
                'page' => Page::AboutPage,
                'section' => Section::AboutFourSection,
            ],
            [
                'title' => $request->title,
                'description' => $request->description,
                'button_text' => $request->button_text,
                'image'=> $featuredImage
            ]
        );

        if ($data) {
            return redirect()->back()->with('notify-success', 'Data Updated Successfully');
        } else {
            return redirect()->back()->with('notify-warning', 'Data Update Failed');
        }
    }

}
