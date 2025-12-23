@extends('layouts.app')

@section('content')

<div class="card">
    <h2>Edit Announcement</h2>

    <form method="POST"
          action="{{ route('announcements.update', $announcement->id) }}"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Title</label>
        <input type="text" name="title" value="{{ old('title', $announcement->title) }}" required>

        <label>Content</label>
        <textarea name="content" rows="6" required>{{ old('content', $announcement->content) }}</textarea>

        <label>Link (optional)</label>
        <input type="url" name="link" value="{{ old('link', $announcement->link) }}">

        <label>Attachment (optional)</label>
        <input type="file" name="attachment">

        @if($announcement->attachment)
            <p>Current attachment: <a href="{{ asset('storage/'.$announcement->attachment) }}" target="_blank">{{ basename($announcement->attachment) }}</a></p>
        @endif

        <div class="form-actions" style="margin-top:12px;">
            <a href="{{ route('announcements.index') }}" class="btn btn-secondary">Cancel</a>
            <button class="btn btn-primary" type="submit">Save Changes</button>
        </div>
    </form>
</div>

@endsection
