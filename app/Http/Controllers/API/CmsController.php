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

class CmsController extends Controller
{

    /**
     * Store About Page Section One Data
     */
    public function storeAboutSectionOne(Request $request)
    {
        return $this->storeSectionData(
            $request,
            Page::AboutPage,
            Section::AboutOneSection,
            'About Section One',
            ['image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4048']
        );
    }

    /**
     * Store About Page Section Two Data
     */
    public function storeAboutSectionTwo(Request $request)
    {
        return $this->storeSectionData(
            $request,
            Page::AboutPage,
            Section::AboutTwoSection,
            'About Section Two'
        );
    }

    /**
     * Store About Page Section Three Data
     */
    public function storeAboutSectionThree(Request $request)
    {
        return $this->storeSectionData(
            $request,
            Page::AboutPage,
            Section::AboutThreeSection,
            'About Section Three'
        );
    }

    /**
     * Store About Page Section Four Data
     */
    public function storeAboutSectionFour(Request $request)
    {
        return $this->storeSectionData(
            $request,
            Page::AboutPage,
            Section::AboutFourSection,
            'About Section Four'
        );
    }

    /**
     * Helper method to store section data
     */
    private function storeSectionData(Request $request, $page, $section, $sectionName, $extraRules = [])
    {
        // Default validation rules
        $rules = [
            'title' => 'nullable|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4048',
        ];

        // Merge with extra rules (like image validation for section one)
        $rules = array_merge($rules, $extraRules);

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'code' => 400,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 400);
        }

        $data = CMS::where('page', $page)
            ->where('section', $section)
            ->first();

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
            $featuredImage = Helper::fileUpload($request->file('image'), 'cms-image', $request->image);
        } else {
            // Use existing image if no new image is provided
//            $featuredImage = $data->image;
            $featuredImage = $data ? $data->image : null;
        }

        // Prepare data for update/create
        $cmsData = [
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            'description' => $request->description,
            'button_text' => $request->button_text,
            'image'       => $featuredImage,
        ];

       
        // Update or create record
        $data = CMS::updateOrCreate(
            [
                'page' => $page,
                'section' => $section,
            ],
            $cmsData
        );

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => $sectionName . ' Data Updated Successfully',
            'data' => $this->formatItem($data)
        ]);
    }

    public function getAboutSectionOne()
    {
        return $this->getSectionData(Page::AboutPage, Section::AboutOneSection, 'About Section One');
    }
    

    /**
     * Get About Page Section Two Data
     */
    public function getAboutSectionTwo()
    {
        return $this->getSectionData(Page::AboutPage, Section::AboutTwoSection, 'About Section Two');
    }

    /**
     * Get About Page Section Three Data
     */
    public function getAboutSectionThree()
    {
        return $this->getSectionData(Page::AboutPage, Section::AboutThreeSection, 'About Section Three');
    }

    /**
     * Get About Page Section Four Data
     */
    public function getAboutSectionFour()
    {
        return $this->getSectionData(Page::AboutPage, Section::AboutFourSection, 'About Section Four');
    }

    /**
     * Helper method to get section data
     */
    private function getSectionData($page, $section, $sectionName)
    {
        $data = CMS::where('page', $page)
            ->where('section', $section)
            ->first();
        
        if (!$data) {
            return response()->json([
                'status' => false,
                'code' => 404,
                'message' => $sectionName . ' Data Not Found.',
                'data' => null
            ], 404);
        }

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => $sectionName . ' Data Retrieved Successfully.',
            'data' => $this->formatItem($data)
        ]);
    }


    public function getPageData($page, $section = null)
    {
        $cmsSections = CMS::where('page', $page)
            ->where('status', 'active')
            ->get()
            ->groupBy('section');

        if ($cmsSections->isEmpty()) {
            return response()->json([
                'status' => false,
                'code' => 404,
                'message' => ucfirst($page) . ' Page Data Not Found.',
                'data' => null
            ], 404);
        }

        $formatSection = function ($section, $items) {
            if ($section === 'process_section') {
                $data = [];
                $keys = ['process_one', 'process_two', 'process_three'];
                foreach ($items as $index => $item) {
                    $key = $keys[$index] ?? 'item_' . ($index + 1);
                    $data[$key] = $this->formatItem($item);
                }
                return $data;

            } elseif ($section === 'difference_section') {
                $data = [];
                foreach ($items as $index => $item) {
                    $key = 'item_' . ($index + 1);
                    $data[$key] = $this->formatItem($item);
                }
                return $data;

            } else {
                return $this->formatItem($items->first());
            }
        };

        if ($section) {
            if (!isset($cmsSections[$section])) {
                return response()->json([
                    'status' => false,
                    'code' => 404,
                    'message' => ucfirst($section) . ' Section Not Found.',
                    'data' => null
                ], 404);
            }

            return response()->json([
                'status' => true,
                'code' => 200,
                'message' => ucfirst($section) . ' Section Data Retrieved Successfully.',
                'data' => [
                    $section => $formatSection($section, $cmsSections[$section])
                ]
            ]);
        }

        // Return all sections if no specific section is requested
        $formattedData = [];
        foreach ($cmsSections as $key => $items) {
            $formattedData[$key] = $formatSection($key, $items);
        }

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => ucfirst($page) . ' Page Data Retrieved Successfully.',
            'data' => $formattedData
        ]);
    }

    private function formatItem($item)
    {
        return [
            'title' => $item->title,
            'sub_title' => $item->sub_title,
            'image' => $item->image ? url($item->image) : null,
            'description' => $item->description ? strip_tags($item->description) : null,
            'sub_description' => $item->sub_description ? strip_tags($item->sub_description) : null,
            'main_text' => $item->main_text,
            'sub_text' => $item->sub_text,
            'button_text' => $item->button_text,
            'sub_button_text' => $item->sub_button_text,
            'email'  => $item->email,
            'phone'  => $item->phone,
            'location' => $item->location,
            // 'image' => $item->galleries->map(function ($gallery) {
            //     return url($gallery->gallery);
            // })->toArray(),
        ];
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
