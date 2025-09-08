<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Category;
use App\Models\DocumentType;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminDocumentController extends Controller
{

    public function index(Request $request)
    {
        $query = Document::with(['category', 'documentType', 'uploader'])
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


        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $documents = $query->paginate(20);
        $categories = Category::all();
        
        $stats = [
            'total' => Document::count(),
            'this_month' => Document::whereMonth('created_at', now()->month)->count()
        ];

        return view('admin.documents.index', compact('documents', 'categories', 'stats'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.documents.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:500',
            'kode_surat' => 'required|string|max:100|unique:documents,kode_surat',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'file' => 'required|file|max:10240|mimes:pdf',
            'tags' => 'nullable|string',
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $storedName = time() . '_' . Str::random(10) . '.' . $extension;
        
        $filePath = $file->storeAs('documents', $storedName, 'public');

        $document = Document::create([
            'title' => $request->title,
            'kode_surat' => $request->kode_surat,
            'description' => $request->description,
            'original_filename' => $originalName,
            'stored_filename' => $storedName,
            'file_path' => $filePath,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'file_extension' => $extension,
            'category_id' => $request->category_id,
            'uploaded_by' => auth()->id(),
            'upload_date' => now()->toDateString(),
        ]);

        if ($request->filled('tags')) {
            $tagNames = array_map('trim', explode(',', $request->tags));
            foreach ($tagNames as $tagName) {
                $tag = Tag::firstOrCreate([
                    'name' => $tagName,
                    'slug' => Str::slug($tagName)
                ]);
                $document->tags()->attach($tag->id);
            }
        }

        return redirect()->route('admin.documents.index')
            ->with('success', 'Dokumen berhasil diupload!');
    }

    public function show(Document $document)
    {
        $document->load(['category', 'documentType', 'uploader', 'tags', 'downloadHistory']);
        return view('admin.documents.show', compact('document'));
    }

    public function edit(Document $document)
    {
        $categories = Category::all();
        $document->load('tags');

        return view('admin.documents.edit', compact('document', 'categories'));
    }

    public function update(Request $request, Document $document)
    {
        $request->validate([
            'title' => 'required|string|max:500',
            'kode_surat' => 'required|string|max:100|unique:documents,kode_surat,' . $document->id,
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:active,inactive,archived',
            'tanggal_nonaktif' => 'nullable|date',
            'file' => 'nullable|file|max:10240|mimes:pdf',
            'tags' => 'nullable|string',
        ]);

        $updateData = [
            'title' => $request->title,
            'kode_surat' => $request->kode_surat,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'status' => $request->status,
            'tanggal_nonaktif' => $request->tanggal_nonaktif,
        ];

        // Auto set tanggal_nonaktif jika status diubah ke inactive dan tanggal belum diisi
        if ($request->status == 'inactive' && !$request->tanggal_nonaktif) {
            $updateData['tanggal_nonaktif'] = now()->toDateString();
        }
        
        // Clear tanggal_nonaktif jika status diubah ke active
        if ($request->status == 'active') {
            $updateData['tanggal_nonaktif'] = null;
        }

        if ($request->hasFile('file')) {
            if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }

            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $storedName = time() . '_' . Str::random(10) . '.' . $extension;
            
            $filePath = $file->storeAs('documents', $storedName, 'public');

            $updateData = array_merge($updateData, [
                'original_filename' => $originalName,
                'stored_filename' => $storedName,
                'file_path' => $filePath,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'file_extension' => $extension,
            ]);
        }

        $document->update($updateData);

        $document->tags()->detach();
        if ($request->filled('tags')) {
            $tagNames = array_map('trim', explode(',', $request->tags));
            foreach ($tagNames as $tagName) {
                $tag = Tag::firstOrCreate([
                    'name' => $tagName,
                    'slug' => Str::slug($tagName)
                ]);
                $document->tags()->attach($tag->id);
            }
        }

        return redirect()->route('admin.documents.index')
            ->with('success', 'Dokumen berhasil diupdate!');
    }

    public function destroy(Document $document)
    {
        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return redirect()->route('admin.documents.index')
            ->with('success', 'Dokumen berhasil dihapus!');
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,archive,delete',
            'ids' => 'required|array',
            'ids.*' => 'exists:documents,id'
        ]);

        $documents = Document::whereIn('id', $request->ids);

        switch ($request->action) {
            case 'activate':
                $documents->update(['status' => 'active', 'tanggal_nonaktif' => null]);
                $message = 'Dokumen berhasil diaktifkan';
                break;
            case 'deactivate':
                $documents->update(['status' => 'inactive', 'tanggal_nonaktif' => now()->toDateString()]);
                $message = 'Dokumen berhasil dinonaktifkan';
                break;
            case 'archive':
                $documents->update(['status' => 'archived']);
                $message = 'Dokumen berhasil diarsipkan';
                break;
            case 'delete':
                foreach ($documents->get() as $document) {
                    if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
                        Storage::disk('public')->delete($document->file_path);
                    }
                }
                $documents->delete();
                $message = 'Dokumen berhasil dihapus';
                break;
        }

        return response()->json(['message' => $message]);
    }
}
