<?php
namespace App\Http\Controllers\API\Home;

use App\Http\Controllers\Controller;
use App\Traits\apiresponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SwitchAccountController extends Controller
{
    use apiresponse;
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'to_type' => 'required|in:buyer,seller',
        ]);

        if ($valid->fails()) {
            return $this->error([], $valid->errors()->first(), 422);
        }

        if(auth()->user()->type == $request->to_type) {
            return $this->error([], 'You are already a '.$request->to_type, 422); 
        }

        $user = auth()->user();
        $user->update([
            'type' => $request->to_type,
        ]);
        return $this->success($user, 'Account Switched Successfully');

    }
}
