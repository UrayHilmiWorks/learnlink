@extends('layouts.app')

@section('content')

{{-- Page Header --}}
<div class="page-header">
    

</div>

{{-- Announcements List --}}
@foreach ($announcements as $a)
    <div class="card" id="announcement-{{ $a->id }}">

        {{-- TITLE --}}
        <h3 class="post-title">{{ $a->title }}</h3>

        {{-- META --}}
        <div class="meta">
            Posted by {{ $a->user->name }} • {{ $a->created_at->diffForHumans() }}
        </div>

        {{-- CONTENT --}}
        <p class="post-content">{{ $a->content }}</p>

        {{-- LINK --}}
        @if($a->link)
            <div class="link-box">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;">
                        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                        <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                    </svg>
                    <a href="{{ $a->link }}" target="_blank" style="word-break: break-all;">{{ $a->link }}</a>
                </div>
            </div>
        @endif

        {{-- ATTACHMENT --}}
        @if($a->attachment)
            @php
                $ext = strtolower(pathinfo($a->attachment, PATHINFO_EXTENSION));
                $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                $isImage = in_array($ext, $imageExtensions);
            @endphp

            @if($isImage)
                {{-- Display Image --}}
                <div style="margin: 16px 0;">
                    <img src="{{ asset('storage/'.$a->attachment) }}" 
                         alt="Attachment" 
                         class="attachment-image"
                         style="max-width: 100%; height: auto; border-radius: 8px; border: 1px solid #e5e7eb;"
                         onclick="openLightbox(this.src)">
                </div>
            @else
                {{-- Display File Download --}}
                <div class="file-attachment">
                    <div class="file-info">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="file-icon">
                            <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path>
                            <polyline points="13 2 13 9 20 9"></polyline>
                        </svg>
                        <div>
                            <div class="file-name">{{ basename($a->attachment) }}</div>
                            <div class="file-type">{{ strtoupper($ext) }} DOCUMENT</div>
                        </div>
                    </div>
                    <a href="{{ asset('storage/'.$a->attachment) }}" 
                       class="btn btn-primary" 
                       download
                       style="text-decoration: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                        Download
                    </a>
                </div>
            @endif
        @endif

        {{-- ACTION BAR --}}
        <div class="action-buttons">

            {{-- LIKE --}}
            <button 
                class="btn like-btn {{ $a->isLikedByUser(auth()->id()) ? 'btn-like' : 'btn-secondary' }}" 
                data-announcement-id="{{ $a->id }}"
                data-liked="{{ $a->isLikedByUser(auth()->id()) ? 'true' : 'false' }}"
                type="button">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="{{ $a->isLikedByUser(auth()->id()) ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="heart-icon">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
                <span class="like-text">Liked</span> (<span class="like-count">{{ $a->likes->count() }}</span>)
            </button>

            {{-- COMMENT TOGGLE --}}
            <button class="btn btn-secondary comment-toggle-btn" 
                    data-announcement-id="{{ $a->id }}"
                    type="button">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
                <span class="comment-count-{{ $a->id }}">{{ $a->comments->count() }}</span> Comments
            </button>

            {{-- SHARE --}}
            <a class="btn btn-secondary" href="javascript:void(0)"
            onclick="copyAnnouncementLink({{ $a->id }})">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"></path>
                    <polyline points="16 6 12 2 8 6"></polyline>
                    <line x1="12" y1="2" x2="12" y2="15"></line>
                </svg>
                Share
            </a>

            {{-- EDIT / DELETE (ROLE BASED) --}}
            @if(
                auth()->user()->role === 'admin' ||
                (auth()->user()->role === 'lecturer' && $a->user_id === auth()->id())
            )
                <span style="margin-left:auto; display:flex; gap:10px;">

                    <a class="btn btn-secondary" href="{{ route('announcements.edit', $a->id) }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                        </svg>
                        Edit
                    </a>

                    <form method="POST"
                        action="{{ route('announcements.destroy', $a->id) }}"
                        onsubmit="return confirm('Delete this announcement?')"
                        style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" type="submit">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            </svg>
                            Delete
                        </button>
                    </form>

                </span>
            @endif
        </div>

        {{-- COMMENTS SECTION (TOGGLE) --}}
        <div class="comment comment-section-{{ $a->id }} {{ request('comment') == $a->id ? 'show' : '' }}" style="display: {{ request('comment') == $a->id ? 'block' : 'none' }};">

            <strong>Comments (<span class="comment-total-{{ $a->id }}">{{ $a->comments->count() }}</span>)</strong>

            <div class="comments-list-{{ $a->id }}">
                @foreach($a->comments as $c)
                    <div class="comment-item" data-comment-id="{{ $c->id }}">
                        {{-- EDIT MODE --}}
                        @if(request('edit') == $c->id && $c->user_id === auth()->id())
                            <div class="comment-edit-mode">
                                <strong>{{ $c->user->name }}:</strong>
                                <form method="POST"
                                      action="{{ route('announcements.comments.update', $c->id) }}"
                                      class="comment-edit-form">
                                    @csrf
                                    @method('PUT')

                                    <input type="text"
                                           name="comment"
                                           value="{{ $c->comment }}"
                                           class="comment-input"
                                           required>

                                    <div class="comment-edit-actions">
                                        <button class="btn btn-primary btn-sm" type="submit">Save</button>
                                        <a class="btn btn-secondary btn-sm" href="{{ route('announcements.index', ['comment' => $a->id]) }}">Cancel</a>
                                    </div>
                                </form>
                            </div>

                        {{-- NORMAL MODE --}}
                        @else
                            <div class="comment-content">
                                <strong>{{ $c->user->name }}:</strong>
                                <span class="comment-text">{{ $c->comment }}</span>
                                
                                @if($c->user_id === auth()->id())
                                    <span class="comment-actions">
                                        <a href="{{ route('announcements.index', [
                                            'comment' => $a->id,
                                            'edit' => $c->id
                                        ]) }}" class="comment-action-btn" title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                        </a>

                                        <form method="POST"
                                              action="{{ route('announcements.comments.delete', $c->id) }}"
                                              style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="comment-action-btn comment-delete" title="Delete">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                                </svg>
                                            </button>
                                        </form>
                                    </span>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- ADD COMMENT --}}
            <form class="add-comment-form comment-form-{{ $a->id }}" data-announcement-id="{{ $a->id }}">
                @csrf
                <div class="comment-input-wrapper">
                    <input type="text"
                           name="comment"
                           placeholder="Write a comment..."
                           class="comment-input-field"
                           required>
                    <button class="btn btn-primary" type="submit">Send</button>
                </div>
            </form>

        </div>

    </div>
@endforeach

{{-- Empty State --}}
@if($announcements->count() == 0)
    <div class="empty-state">
        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
        </svg>
        <h3>No announcements found</h3>
        <p>There are no announcements to display at the moment.</p>
        
        @if(in_array(auth()->user()->role, ['lecturer', 'admin']))
            <a href="{{ route('announcements.create') }}" class="btn btn-primary" style="margin-top: 16px; display: inline-flex;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Create First Announcement
            </a>
        @endif
    </div>
@endif

{{-- TOAST CONTAINER --}}
<div class="toast-container" id="toast-container"></div>

{{-- LIGHTBOX --}}
<div class="lightbox" id="lightbox" onclick="closeLightbox(event)">
    <div class="lightbox-content">
        <button class="lightbox-close" onclick="closeLightbox(event)">&times;</button>
        <img id="lightbox-img" src="" alt="Lightbox Image">
    </div>
</div>

<script>
function copyAnnouncementLink(announcementId) {
    // Membuat URL lengkap untuk announcement
    const url = window.location.origin + '/announcements#announcement-' + announcementId;
    
    // Menggunakan Clipboard API untuk copy
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(function() {
            // Berhasil copy - show toast
            showToast('Link copied to clipboard!', 'success');
        }).catch(function(err) {
            // Gagal copy dengan Clipboard API, gunakan fallback
            fallbackCopyTextToClipboard(url);
        });
    } else {
        // Browser tidak support Clipboard API, gunakan fallback
        fallbackCopyTextToClipboard(url);
    }
}

function fallbackCopyTextToClipboard(text) {
    const textArea = document.createElement("textarea");
    textArea.value = text;
    
    // Prevent scrolling to bottom
    textArea.style.top = "0";
    textArea.style.left = "0";
    textArea.style.position = "fixed";
    
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    
    try {
        const successful = document.execCommand('copy');
        if (successful) {
            showToast('Link copied to clipboard!', 'success');
        } else {
            showToast('Failed to copy link', 'error');
        }
    } catch (err) {
        showToast('Failed to copy link', 'error');
    }
    
    document.body.removeChild(textArea);
}
</script>

@endsection