<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Category;
use App\Models\DownloadHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class DocumentController extends Controller
{

    public function index(Request $request)
    {
        $query = Document::with(['category', 'documentType', 'uploader'])
            ->whereIn('status', ['active', 'inactive'])
            ->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }


        // Get all documents for display  
        $documents = $query->paginate(20);
        
        // Only show sections when no specific filters are applied
        $showSections = !$request->hasAny(['search', 'category']);
        

        $categories = Category::withCount('documents')->get();
        
        $stats = [
            'total_documents' => Document::whereIn('status', ['active', 'inactive'])->count(),
            'total_downloads' => DownloadHistory::count(),
        ];

        $totalDocuments = Document::whereIn('status', ['active', 'inactive'])->count();

        return view('documents.index-simple', compact(
            'documents', 
            'categories', 
            'stats',
            'totalDocuments'
        ));
    }

    public function show(Document $document)
    {
        $document->load(['category', 'documentType', 'uploader', 'tags']);
        
        $relatedDocuments = Document::active()
            ->where('category_id', $document->category_id)
            ->where('id', '!=', $document->id)
            ->take(5)
            ->get();

        return view('documents.show', compact('document', 'relatedDocuments'));
    }

    public function download(Document $document, Request $request)
    {
        if (!Storage::disk('public')->exists($document->file_path)) {
            abort(404, 'File tidak ditemukan');
        }

        DownloadHistory::create([
            'document_id' => $document->id,
            'user_id' => auth()->id(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'downloaded_at' => now()
        ]);

        $document->increment('download_count');

        return Storage::disk('public')->download($document->file_path, $document->original_filename);
    }

    public function search(Request $request)
    {
        if (!$request->filled('q')) {
            return response()->json([]);
        }

        $documents = Document::with(['category'])
            ->active()
            ->where('title', 'LIKE', '%' . $request->q . '%')
            ->take(10)
            ->get()
            ->map(function ($document) {
                return [
                    'id' => $document->id,
                    'title' => $document->title,
                    'category' => $document->category,
                    'upload_date' => $document->upload_date->format('d/m/Y')
                ];
            });

        return response()->json($documents);
    }

}
