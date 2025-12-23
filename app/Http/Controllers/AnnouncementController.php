<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use App\Models\AnnouncementLike;
use App\Models\AnnouncementComment;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $query = Announcement::with([
            'user',
            'likes',
            'comments.user'
        ]);

        if ($request->filled('q')) {
            $search = $request->q;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $announcements = $query->latest()->get();

        return view('announcements.index', compact('announcements'));
    }



    public function create()
    {
        if (!in_array(auth()->user()->role, ['lecturer', 'admin'])) {
            abort(403);
        }

        return view('announcements.create');
    }

    public function edit(Announcement $announcement)
    {
        // admin boleh edit semua
        // lecturer hanya boleh edit punya sendiri
        if (
            auth()->user()->role !== 'admin' &&
            $announcement->user_id !== auth()->id()
        ) {
            abort(403);
        }

        return view('announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        // permission
        if (
            auth()->user()->role !== 'admin' &&
            $announcement->user_id !== auth()->id()
        ) {
            abort(403);
        }

        $data = $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'link' => 'nullable|url',
            'attachment' => 'nullable|file|max:102400',
        ]);

        // kalau upload file baru
        if ($request->hasFile('attachment')) {
            // hapus file lama kalau ada
            if ($announcement->attachment) {
                Storage::disk('public')->delete($announcement->attachment);
            }

            // Simpan dengan nama asli file
            $file = $request->file('attachment');
            $originalName = $file->getClientOriginalName();
            $filename = time() . '_' . $originalName; // timestamp + nama asli untuk mencegah duplikat
            
            $data['attachment'] = $file->storeAs('attachments', $filename, 'public');
        }

        $announcement->update($data);

        return redirect()->route('announcements.index');
    }



    public function store(Request $request)
    {
        // hanya admin & lecturer
        if (!in_array(auth()->user()->role, ['admin', 'lecturer'])) {
            abort(403);
        }

        // validasi
        $data = $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'link' => 'nullable|url',
            'attachment' => 'nullable|file|max:102400', // 100MB
        ]);

        // handle upload file (jika ada) dengan nama asli
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $originalName = $file->getClientOriginalName();
            $filename = time() . '_' . $originalName; // timestamp + nama asli untuk mencegah duplikat
            
            $data['attachment'] = $file->storeAs('attachments', $filename, 'public');
        }

        // set user
        $data['user_id'] = auth()->id();

        Announcement::create($data);

        return redirect()->route('announcements.index');
    }


    public function like(Request $request, Announcement $announcement)
    {
        $userId = auth()->id();

        $liked = AnnouncementLike::where('announcement_id', $announcement->id)
            ->where('user_id', $userId)
            ->first();

        if ($liked) {
            $liked->delete(); // unlike
            $isLiked = false;
        } else {
            AnnouncementLike::create([
                'announcement_id' => $announcement->id,
                'user_id' => $userId,
            ]);
            $isLiked = true;
        }

        $likesCount = $announcement->likes()->count();

        // Jika request AJAX, return JSON
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'liked' => $isLiked,
                'likes_count' => $likesCount
            ]);
        }

        // Jika bukan AJAX, redirect seperti biasa (fallback)
        return back();
    }

    public function comment(Request $request, Announcement $announcement)
    {
        $request->validate([
            'comment' => 'required',
        ]);

        $comment = AnnouncementComment::create([
            'announcement_id' => $announcement->id,
            'user_id' => auth()->id(),
            'comment' => $request->comment,
        ]);

        // Load user relationship
        $comment->load('user');

        // Jika request AJAX, return JSON
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'comment' => [
                    'id' => $comment->id,
                    'comment' => $comment->comment,
                    'user_name' => $comment->user->name,
                    'user_id' => $comment->user_id,
                    'created_at' => $comment->created_at->diffForHumans()
                ],
                'comments_count' => $announcement->comments()->count()
            ]);
        }

        return back();
    }

    public function deleteComment(AnnouncementComment $comment)
    {
        if ($comment->user_id !== auth()->id()) {
            abort(403);
        }

        $comment->delete();

        return back();
    }

    public function updateComment(Request $request, AnnouncementComment $comment)
    {
        if ($comment->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'comment' => 'required',
        ]);

        $comment->update([
            'comment' => $request->comment,
        ]);

        return redirect()->route('announcements.index');
    }

    public function destroy(Announcement $announcement)
    {
        if (
            auth()->user()->role !== 'admin' &&
            $announcement->user_id !== auth()->id()
        ) {
            abort(403);
        }

        if ($announcement->attachment) {
            Storage::disk('public')->delete($announcement->attachment);
        }

        $announcement->delete();

        return redirect()->route('announcements.index');
    }



}