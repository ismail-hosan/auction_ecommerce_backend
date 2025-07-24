<?php

namespace App\Http\Controllers\Web\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SuspiciousActivityMonitor;
use App\Models\User;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Str;

class SuspiciousActivityMonitorController extends Controller
{
public function list(Request $request)
{
    if ($request->ajax()) {
        $data = SuspiciousActivityMonitor::with('user')->latest();
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('bulk_check', function ($data) {
                return '<input type="checkbox" class="select_data" value="' . $data->id . '">';
            })
            ->addColumn('name', function ($data) {
                return $data->name;
            })
            ->addColumn('slug', function ($data) {
                return $data->slug;
            })
            ->addColumn('user', function ($data) {
                return $data->user ? $data->user->name : 'N/A';
            })
            ->addColumn('status', function ($data) {
                $status = $data->status;
                return '<div class="form-check form-switch mb-2">
                    <input class="form-check-input" onclick="showStatusChangeAlert(' . $data->id . ')" 
                    type="checkbox" ' . ($status == 'active' ? 'checked' : '') . '>
                </div>';
            })
            ->addColumn('action', function ($data) {
                $viewBtn = '<a href="' . route('admin.suspicious_activity_monitor.view', $data->id) . '" class="btn btn-sm btn-primary">
                    <i class="fa-solid fa-eye"></i></a>';
                return $viewBtn;
            })
            ->rawColumns(['bulk_check', 'status', 'action'])
            ->make(true);
    }
    return view('backend.layout.suspicious_activity_monitor.index');
}

public function view($id)
{
    $activity = SuspiciousActivityMonitor::with('user')->findOrFail($id);
    $user = $activity->user;
    $involvements = [
        'bids' => $user ? $user->bids()->with('product')->get() : collect([]),
        'bookmarks' => $user ? $user->bookmarks()->with('product')->get() : collect([]),
    ];
    return view('backend.layout.suspicious_activity_monitor.view', compact('activity', 'user', 'involvements'));
}

    public function banUser(Request $request, $id)
{
    try {
        $activity = SuspiciousActivityMonitor::findOrFail($id);
        $user = $activity->user;
        if ($user) {
            $user->ban();
            return response()->json([
                'success' => true,
                'message' => 'User banned successfully',
            ]);
        }
        return response()->json([
            'success' => false,
            'message' => 'User not found',
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
        ]);
    }
}
}