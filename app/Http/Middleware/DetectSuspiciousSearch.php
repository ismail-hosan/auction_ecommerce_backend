<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Suspicious;
use App\Models\SuspiciousActivityMonitor;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class DetectSuspiciousSearch
{
    public function handle(Request $request, Closure $next)
    {
        // Get search query, handling both single values and arrays
        $searchQuery = $request->input('search') ?? $request->input('query') ?? '';

        // If searchQuery is an array, convert to string or skip
        if (is_array($searchQuery)) {
            $searchQuery = implode(' ', $searchQuery); // Convert array to space-separated string
        }

        if ($searchQuery && is_string($searchQuery)) {
            $suspiciousWords = Suspicious::where('status', 'active')
                ->pluck('name')
                ->filter(function ($word) {
                    return is_string($word); // Ensure only strings are processed
                })
                ->map(function ($word) {
                    return strtolower(trim($word)); // Trim and convert to lowercase
                })
                ->toArray();

            $queryWords = explode(' ', strtolower(trim($searchQuery)));

            foreach ($queryWords as $word) {
                if (in_array($word, $suspiciousWords) && Auth::check()) {
                    SuspiciousActivityMonitor::create([
                        'user_id' => Auth::id(),
                        'name' => $word,
                        'slug' => Str::slug($word),
                        'status' => 'pending',
                    ]);
                }
            }
        }

        return $next($request);
    }
}