<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\CMS;
use App\Models\Confidence;
use Illuminate\Http\Request;
use App\Enums\Page;
use App\Enums\Section;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use App\Helper\Helper;
use App\Traits\apiresponse;

class CmsController extends Controller
{
    use apiresponse;



    /**
     * Store About Page Section One Data
     */
    public function storeAboutSectionOne(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4048'
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), 400);
        }

        $data = CMS::where('page', Page::AboutPage)
            ->where('section', Section::AboutOneSection)
            ->first();

        $featuredImage = $data ? $data->image : null;

        if ($request->hasFile('image')) {
            if ($data && $data->image && File::exists(public_path($data->image))) {
                File::delete(public_path($data->image));
            }
            $featuredImage = Helper::fileUpload($request->file('image'), 'cms-image', $request->image);
        }

        $cmsData = [
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            'description' => $request->description,
            'button_text' => $request->button_text,
            'image' => $featuredImage,
        ];

        $data = CMS::updateOrCreate(
            ['page' => Page::AboutPage, 'section' => Section::AboutOneSection],
            $cmsData
        );

        return $this->success([
            'title' => $data->title,
            'sub_title' => $data->sub_title,
            'image' => $data->image ? url($data->image) : null,
            'description' => $data->description ? strip_tags($data->description) : null,
            'button_text' => $data->button_text,
        ], 'About Section One Data Updated Successfully!', 200);
    }

    /**
     * Store About Page Section Two Data
     */
    public function storeAboutSectionTwo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4048'

        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), 400);
        }

        $data = CMS::where('page', Page::AboutPage)
            ->where('section', Section::AboutTwoSection)
            ->first();

        $featuredImage = $data ? $data->image : null;

        if ($request->hasFile('image')) {
            if ($data && $data->image && File::exists(public_path($data->image))) {
                File::delete(public_path($data->image));
            }
            $featuredImage = Helper::fileUpload($request->file('image'), 'cms-image', $request->image);
        }

        $cmsData = [
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            'description' => $request->description,
            'button_text' => $request->button_text,
            'image' => $featuredImage,
        ];

        $data = CMS::updateOrCreate(
            ['page' => Page::AboutPage, 'section' => Section::AboutTwoSection],
            $cmsData
        );

        return $this->success([
            'title' => $data->title,
            'sub_title' => $data->sub_title,
            'image' => $data->image ? url($data->image) : null,
            'description' => $data->description ? strip_tags($data->description) : null,
            'button_text' => $data->button_text,
        ], 'About Section Two Data Updated Successfully!', 200);
    }

    /**
     * Store About Page Section Three Data
     */
    public function storeAboutSectionThree(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4048'
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), 400);
        }

        $data = CMS::where('page', Page::AboutPage)
            ->where('section', Section::AboutThreeSection)
            ->first();

        $featuredImage = $data ? $data->image : null;

        if ($request->hasFile('image')) {
            if ($data && $data->image && File::exists(public_path($data->image))) {
                File::delete(public_path($data->image));
            }
            $featuredImage = Helper::fileUpload($request->file('image'), 'cms-image', $request->image);
        }

        $cmsData = [
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            'description' => $request->description,
            'button_text' => $request->button_text,
            'image' => $featuredImage,
        ];

        $data = CMS::updateOrCreate(
            ['page' => Page::AboutPage, 'section' => Section::AboutThreeSection],
            $cmsData
        );

        return $this->success([
            'title' => $data->title,
            'sub_title' => $data->sub_title,
            'image' => $data->image ? url($data->image) : null,
            'description' => $data->description ? strip_tags($data->description) : null,
            'button_text' => $data->button_text,
        ], 'About Section Three Data Updated Successfully!', 200);
    }

    /**
     * Store About Page Section Four Data
     */
    public function storeAboutSectionFour(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4048'
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), 400);
        }

        $data = CMS::where('page', Page::AboutPage)
            ->where('section', Section::AboutFourSection)
            ->first();

        $featuredImage = $data ? $data->image : null;

        if ($request->hasFile('image')) {
            if ($data && $data->image && File::exists(public_path($data->image))) {
                File::delete(public_path($data->image));
            }
            $featuredImage = Helper::fileUpload($request->file('image'), 'cms-image', $request->image);
        }

        $cmsData = [
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            'description' => $request->description,
            'button_text' => $request->button_text,
            'image' => $featuredImage,
        ];

        $data = CMS::updateOrCreate(
            ['page' => Page::AboutPage, 'section' => Section::AboutFourSection],
            $cmsData
        );

        return $this->success([
            'title' => $data->title,
            'sub_title' => $data->sub_title,
            'image' => $data->image ? url($data->image) : null,
            'description' => $data->description ? strip_tags($data->description) : null,
            'button_text' => $data->button_text,
        ], 'About Section Four Data Updated Successfully!', 200);
    }

    /**
     * Get About Page Section One Data
     */
    public function getAboutSectionOne()
    {
        $data = CMS::where('page', Page::AboutPage)
            ->where('section', Section::AboutOneSection)
            ->first();

        if (!$data) {
            return $this->error('About Section One Data Not Found', 404);
        }

        return $this->success([
            'title' => $data->title,
            'sub_title' => $data->sub_title,
            'image' => $data->image ? url($data->image) : null,
            'description' => $data->description ? strip_tags($data->description) : null,
            'button_text' => $data->button_text,
        ], 'About Section One Data Retrieved Successfully!', 200);
    }

    /**
     * Get About Page Section Two Data
     */
    public function getAboutSectionTwo()
    {
        $data = CMS::where('page', Page::AboutPage)
            ->where('section', Section::AboutTwoSection)
            ->first();

        if (!$data) {
            return $this->error('About Section Two Data Not Found', 404);
        }

        return $this->success([
            'title' => $data->title,
            'sub_title' => $data->sub_title,
            'image' => $data->image ? url($data->image) : null,
            'description' => $data->description ? strip_tags($data->description) : null,
            'button_text' => $data->button_text,
        ], 'About Section Two Data Retrieved Successfully!', 200);
    }

    /**
     * Get About Page Section Three Data
     */
    public function getAboutSectionThree()
    {
        $data = CMS::where('page', Page::AboutPage)
            ->where('section', Section::AboutThreeSection)
            ->first();

        if (!$data) {
            return $this->error('About Section Three Data Not Found', 404);
        }

        return $this->success([
            'title' => $data->title,
            'sub_title' => $data->sub_title,
            'image' => $data->image ? url($data->image) : null,
            'description' => $data->description ? strip_tags($data->description) : null,
            'button_text' => $data->button_text,
        ], 'About Section Three Data Retrieved Successfully!', 200);
    }

    /**
     * Get About Page Section Four Data
     */
    public function getAboutSectionFour()
    {
        $data = CMS::where('page', Page::AboutPage)
            ->where('section', Section::AboutFourSection)
            ->first();

        if (!$data) {
            return $this->error('About Section Four Data Not Found', 404);
        }

        return $this->success([
            'title' => $data->title,
            'sub_title' => $data->sub_title,
            'image' => $data->image ? url($data->image) : null,
            'description' => $data->description ? strip_tags($data->description) : null,
            'button_text' => $data->button_text,
        ], 'About Section Four Data Retrieved Successfully!', 200);
    }


    public function getNewsletterSection($page)
    {
        $newsletter = CMS::where('page', $page)
            ->where('section', 'newsletter_section')
            ->where('status', 'active')
            ->first();

        if (!$newsletter) {
            return response()->json([
                'status' => false,
                'code' => 404,
                'message' => 'Newsletter section not found for ' . ucfirst($page) . '.',
                'data' => null
            ], 404);
        }

        $data = [
            'title' => $newsletter->title,
            'sub_title' => $newsletter->sub_title,
            'image' => $newsletter->image ? url($newsletter->image) : null,
            'video' => $newsletter->video ? url($newsletter->video) : null,
            'description' => $newsletter->description ? strip_tags($newsletter->description) : null,
            'sub_description' => $newsletter->sub_description ? strip_tags($newsletter->sub_description) : null,
            'main_text' => $newsletter->main_text,
            'sub_text' => strip_tags($newsletter->sub_text),
            'button_text' => $newsletter->button_text,
            'sub_button_text' => $newsletter->sub_button_text,
            'link_url' => $newsletter->link_url,
        ];

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Newsletter Section Data Retrieved Successfully.',
            'data' => $data
        ]);
    }



}
