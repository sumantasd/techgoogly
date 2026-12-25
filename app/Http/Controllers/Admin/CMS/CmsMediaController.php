<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Media;
use App\Models\ActivityLog;
use App\Models\SiteSetting;
use App\Models\Service;
use App\Models\BlogPost;
use App\Models\Page;
use App\Models\PortfolioProject;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CmsMediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('file_name', 'like', '%' . $search . '%')
                  ->orWhere('alt_text', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('type')) {
            if ($request->type === 'image') {
                $query->where('mime_type', 'like', 'image/%');
            } elseif ($request->type === 'svg') {
                $query->where('mime_type', 'like', '%svg%');
            }
        }

        $mediaItems = $query->orderBy('created_at', 'desc')->paginate(24);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $mediaItems->items(),
                'pagination' => [
                    'current_page' => $mediaItems->currentPage(),
                    'last_page' => $mediaItems->lastPage(),
                    'total' => $mediaItems->total(),
                ]
            ]);
        }

        return view('admin.cms.media.index', compact('mediaItems'));
    }

    public function apiList(Request $request)
    {
        $query = Media::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('file_name', 'like', '%' . $search . '%')
                  ->orWhere('alt_text', 'like', '%' . $search . '%');
            });
        }

        $media = $query->orderBy('created_at', 'desc')->paginate(24);

        return response()->json([
            'success' => true,
            'items' => $media->map(function($m) {
                return [
                    'id' => $m->id,
                    'name' => $m->name,
                    'file_name' => $m->file_name,
                    'path' => $m->path,
                    'url' => $m->url,
                    'alt_text' => $m->alt_text ?? $m->name,
                    'size' => $m->size,
                    'mime_type' => $m->mime_type,
                    'formatted_size' => round($m->size / 1024, 1) . ' KB',
                    'created_at' => $m->created_at->format('M d, Y'),
                ];
            }),
            'has_more' => $media->hasMorePages(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
            'alt_text' => 'nullable|string|max:255',
        ]);

        $file = $request->file('file');
        
        // SVG Sanitization Guard
        if ($file->getClientOriginalExtension() === 'svg' || str_contains($file->getClientMimeType(), 'svg')) {
            $content = file_get_contents($file->getRealPath());
            if (preg_match('/<script|on\w+=/i', $content)) {
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json(['success' => false, 'error' => 'SVG file contains unsafe scripts.'], 422);
                }
                return redirect()->back()->with('error', 'Unsafe SVG file detected.');
            }
        }

        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeName = Str::slug($originalName) . '-' . time() . '.' . $file->getClientOriginalExtension();

        $path = $file->storeAs('uploads/cms', $safeName, 'public');

        $media = Media::create([
            'name' => $originalName,
            'file_name' => $safeName,
            'mime_type' => $file->getClientMimeType(),
            'path' => $path,
            'disk' => 'public',
            'size' => $file->getSize(),
            'alt_text' => $request->alt_text ?? $originalName,
            'user_id' => auth()->id(),
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'uploaded',
            'description' => "Uploaded media file: {$media->file_name}",
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'media' => [
                    'id' => $media->id,
                    'name' => $media->name,
                    'file_name' => $media->file_name,
                    'path' => $media->path,
                    'url' => $media->url,
                    'alt_text' => $media->alt_text,
                    'formatted_size' => round($media->size / 1024, 1) . ' KB',
                    'created_at' => $media->created_at->format('M d, Y'),
                ]
            ]);
        }

        return redirect()->route('admin.cms.media.index')->with('success', 'Media uploaded successfully.');
    }

    public function update(Request $request, Media $media)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'alt_text' => 'nullable|string|max:255',
        ]);

        $media->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated media metadata for: {$media->file_name}",
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'media' => $media]);
        }

        return redirect()->route('admin.cms.media.index')->with('success', 'Media metadata updated successfully.');
    }

    public function destroy(Request $request, Media $media)
    {
        // Relationship Usage Safety Check
        $path = $media->path;
        $inUseLocations = [];

        // Check SiteSettings
        $settingMatch = SiteSetting::where('value', 'like', '%' . $path . '%')->exists();
        if ($settingMatch) {
            $inUseLocations[] = 'Site Settings (Logos / Favicon / OG Image)';
        }

        // Check Services
        if (Service::where('featured_image', $path)->orWhere('icon', $path)->exists()) {
            $inUseLocations[] = 'Services CMS';
        }

        // Check Blog Posts
        if (BlogPost::where('featured_image', $path)->exists()) {
            $inUseLocations[] = 'Blog Posts CMS';
        }

        // Check Pages
        if (Page::where('featured_image', $path)->exists()) {
            $inUseLocations[] = 'Pages CMS';
        }

        if (!empty($inUseLocations) && !$request->has('force')) {
            $msg = "Cannot delete '{$media->name}' because it is in active use in: " . implode(', ', $inUseLocations) . ". Reassign or remove references first.";
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'error' => $msg], 422);
            }
            return redirect()->back()->with('error', $msg);
        }

        Storage::disk($media->disk ?? 'public')->delete($media->path);
        $name = $media->file_name;
        $media->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => "Deleted media file: {$name}",
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('admin.cms.media.index')->with('success', 'Media deleted successfully.');
    }
}
