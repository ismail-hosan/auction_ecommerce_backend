<?php
namespace App\Http\Controllers\API\Home;

use App\Http\Controllers\Controller;
use App\Traits\apiresponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookMarkController extends Controller
{
    use apiresponse;
    /**
     * Get My BookMarks
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $bookmark = Auth::user()->bookmarks()->with('product')->get();
        return $this->success($bookmark, 'BookMarks Retrieved Successfully');
    }

    /**
     * Store Or Remove BookMark
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        try {
            if (Auth::user()->bookmarks()->where('product_id', $request->product_id)->exists()) {
                $bookmark = Auth::user()->bookmarks()->where('product_id', $request->product_id)->delete();
                return $this->success($bookmark, 'BookMark Deleted Successfully');
            } else {
                $bookmark = Auth::user()->bookmarks()->create([
                    'product_id' => $request->product_id,
                ]);
                return $this->success($bookmark, 'BookMark Created Successfully');
            }
        } catch (\Throwable $th) {
            return $this->error($th->getMessage(), 'BookMark Toggled Failed');
        }
    }
}
