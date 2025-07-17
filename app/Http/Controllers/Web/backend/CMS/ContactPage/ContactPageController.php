<?php

namespace App\Http\Controllers\Web\Backend\CMS\ContactPage;

use App\Enums\Page;
use App\Enums\Section;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;

class ContactPageController extends Controller
{
    /**
     * Display the banner section of the homepage.
     *
     * @return \Illuminate\View\View
     */

    public function getInTouchSection()
    {
        // Retrieve the CMS data for the banner section of the homepage
        $data = CMS::where('page', Page::ContactPage)->where('section', Section::GetInTouchSection)->first();
        return view('backend.layouts.cms.contact-page.get-in-touch', compact('data'));
    }

    /**
     * Store or update the first section of the homepage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeGetInTouchSection(Request $request)
    {
        $request->validate([
            'title' => 'nullable',
            'description' => 'nullable',
            'email' => 'nullable',
            'phone' => 'nullable',
            'location' => 'nullable',
        ]);


        // Retrieve existing CMS data for the banner section, if it exists
        $data = CMS::where('page', Page::ContactPage)->where('section', Section::GetInTouchSection)->first();

        // Update or create record
        $data = CMS::updateOrCreate(
            [
                'page' => Page::ContactPage,
                'section' => Section::GetInTouchSection,
            ],
            [
                'title' => $request->title,
                'description' => $request->description,
                'email' => $request->email,
                'phone' => $request->phone,
                'location' => $request->location,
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
