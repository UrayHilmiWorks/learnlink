@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Create Announcement</h2>

    <form method="POST"
          action="{{ route('announcements.store') }}"
          enctype="multipart/form-data">
        @csrf

        <label>Title</label>
        <input type="text" name="title" required>

        <label>Content</label>
        <textarea name="content" rows="6" required></textarea>

        <label>Link (optional)</label>
        <input type="url" name="link">

        <label>Attachment (optional)</label>
        <input type="file" name="attachment">

        <div class="form-actions">
            <a href="{{ route('announcements.index') }}" class="btn btn-secondary">Cancel</a>
            <button class="btn btn-primary" type="submit">Create Announcement</button>
        </div>
    </form>
</div>
@endsection