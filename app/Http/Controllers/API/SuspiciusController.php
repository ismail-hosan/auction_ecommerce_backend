<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Suspicious;
use App\Traits\apiresponse;

class SuspiciusController extends Controller
{
    use apiresponse;

    public function index()
    {
        $suspicious = Suspicious::where('status', 'active')
            ->select([
                'id',
                'name',
                'status',
                'slug',
            ])
            ->paginate(12);

        return $this->success($suspicious, 'Suspicious List', 200);
    }
}
