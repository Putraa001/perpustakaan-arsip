<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Category;
use App\Models\User;
use App\Models\DownloadHistory;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_documents' => Document::count(),
            'active_documents' => Document::where('status', 'active')->count(),
            'total_users' => User::count(),
            'admin_users' => User::where('role', 'admin')->count(),
            'total_downloads' => DownloadHistory::count(),
            'this_month_uploads' => Document::whereMonth('created_at', now()->month)->count(),
        ];

        $recentDocuments = Document::with(['category', 'uploader'])
            ->latest()
            ->take(10)
            ->get();

        $popularDocuments = Document::orderBy('download_count', 'desc')
            ->take(5)
            ->get();

        $categoriesWithCount = Category::withCount('documents')->get();

        return view('admin.dashboard', compact(
            'stats', 
            'recentDocuments', 
            'popularDocuments', 
            'categoriesWithCount'
        ));
    }
}
