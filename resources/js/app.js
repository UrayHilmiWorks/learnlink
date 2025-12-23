import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Copy announcement link function
function copyAnnouncementLink(id) {
    const url = `${window.location.origin}/announcements?open=${id}`;

    navigator.clipboard.writeText(url)
        .then(() => alert('Link copied!'))
        .catch(() => alert('Failed to copy link'));
}

// AJAX Like functionality
document.addEventListener('DOMContentLoaded', function() {
    // Get CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    
    // ==================== LIKE BUTTON ====================
    document.querySelectorAll('.like-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const announcementId = this.dataset.announcementId;
            const isLiked = this.dataset.liked === 'true';
            
            // Disable button while processing
            this.disabled = true;
            this.style.opacity = '0.6';
            
            // Send AJAX request
            fetch(`/announcements/${announcementId}/like`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update button state
                    this.dataset.liked = data.liked ? 'true' : 'false';
                    
                    // Update button class
                    if (data.liked) {
                        this.classList.remove('btn-secondary');
                        this.classList.add('btn-like');
                    } else {
                        this.classList.remove('btn-like');
                        this.classList.add('btn-secondary');
                    }
                    
                    // Update heart icon fill
                    const heartIcon = this.querySelector('.heart-icon');
                    if (heartIcon) {
                        heartIcon.setAttribute('fill', data.liked ? 'currentColor' : 'none');
                    }
                    
                    // Update likes count
                    const countSpan = this.querySelector('.like-count');
                    if (countSpan) {
                        countSpan.textContent = data.likes_count;
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Failed to update like. Please try again.', 'error');
            })
            .finally(() => {
                // Re-enable button
                this.disabled = false;
                this.style.opacity = '1';
            });
        });
    });

    // ==================== COMMENT TOGGLE ====================
    document.querySelectorAll('.comment-toggle-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const announcementId = this.dataset.announcementId;
            const commentSection = document.querySelector(`.comment-section-${announcementId}`);
            
            if (commentSection) {
                // Toggle class for smooth animation
                if (commentSection.classList.contains('show')) {
                    commentSection.classList.remove('show');
                    setTimeout(() => {
                        commentSection.style.display = 'none';
                    }, 400); // match CSS transition time
                } else {
                    commentSection.style.display = 'block';
                    // Force reflow for animation
                    commentSection.offsetHeight;
                    commentSection.classList.add('show');
                }
            }
        });
    });

    // ==================== COMMENT SUBMIT (AJAX) ====================
    document.querySelectorAll('.add-comment-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const announcementId = this.dataset.announcementId;
            const commentInput = this.querySelector('input[name="comment"]');
            const commentText = commentInput.value.trim();
            const submitButton = this.querySelector('button[type="submit"]');
            
            if (!commentText) return;
            
            // Disable form while processing
            submitButton.disabled = true;
            submitButton.textContent = 'Sending...';
            commentInput.disabled = true;
            
            // Send AJAX request
            fetch(`/announcements/${announcementId}/comment`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    comment: commentText
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Clear input
                    commentInput.value = '';
                    
                    // Update comment count in button
                    const commentCountBtn = document.querySelector(`.comment-count-${announcementId}`);
                    if (commentCountBtn) {
                        commentCountBtn.textContent = data.comments_count;
                    }
                    
                    // Update total count in comment section
                    const commentTotal = document.querySelector(`.comment-total-${announcementId}`);
                    if (commentTotal) {
                        commentTotal.textContent = data.comments_count;
                    }
                    
                    // Add new comment to list
                    const commentsList = document.querySelector(`.comments-list-${announcementId}`);
                    if (commentsList) {
                        const newCommentHTML = `
                            <div class="comment-item" data-comment-id="${data.comment.id}">
                                <div class="comment-content">
                                    <strong>${data.comment.user_name}:</strong>
                                    <span class="comment-text">${data.comment.comment}</span>
                                    ${data.comment.user_id === parseInt('{{ auth()->id() }}') ? `
                                    <span class="comment-actions">
                                        <a href="/announcements?comment=${announcementId}&edit=${data.comment.id}" class="comment-action-btn" title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                        </a>
                                        <form method="POST" action="/announcements/comments/${data.comment.id}" style="display:inline;">
                                            <input type="hidden" name="_token" value="${csrfToken}">
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="submit" class="comment-action-btn comment-delete" title="Delete">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                                </svg>
                                            </button>
                                        </form>
                                    </span>
                                    ` : ''}
                                </div>
                            </div>
                        `;
                        
                        commentsList.insertAdjacentHTML('beforeend', newCommentHTML);
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Failed to post comment. Please try again.', 'error');
            })
            .finally(() => {
                // Re-enable form
                submitButton.disabled = false;
                submitButton.textContent = 'Send';
                commentInput.disabled = false;
            });
        });
    });
});

// ==================== IMAGE LIGHTBOX ====================
window.openLightbox = function(imageSrc) {
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    
    lightboxImg.src = imageSrc;
    lightbox.classList.add('show');
    
    // Prevent body scroll when lightbox is open
    document.body.style.overflow = 'hidden';
};

window.closeLightbox = function(event) {
    // Close only if clicking on backdrop or close button
    if (event.target.id === 'lightbox' || event.target.classList.contains('lightbox-close')) {
        const lightbox = document.getElementById('lightbox');
        lightbox.classList.remove('show');
        
        // Restore body scroll
        document.body.style.overflow = '';
    }
};

// Close lightbox with ESC key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const lightbox = document.getElementById('lightbox');
        if (lightbox.classList.contains('show')) {
            lightbox.classList.remove('show');
            document.body.style.overflow = '';
        }
    }
});

// ==================== TOAST NOTIFICATION ====================
window.showToast = function(message, type = 'success', duration = 3000) {
    const container = document.getElementById('toast-container');
    
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    
    // Icons for different types
    const icons = {
        success: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>',
        error: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>',
        info: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>'
    };
    
    toast.innerHTML = `
        <div class="toast-icon">
            ${icons[type] || icons.info}
        </div>
        <div class="toast-content">
            <div class="toast-message">${message}</div>
        </div>
        <button class="toast-close" onclick="closeToast(this)">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
        <div class="toast-progress"></div>
    `;
    
    container.appendChild(toast);
    
    // Auto remove after duration
    setTimeout(() => {
        closeToast(toast);
    }, duration);
};

window.closeToast = function(element) {
    const toast = element.classList ? element : element.closest('.toast');
    toast.classList.add('hiding');
    
    setTimeout(() => {
        toast.remove();
    }, 300);
};

// ==================== SIDEBAR TOGGLE ====================
document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebar-overlay');
    
    if (sidebarToggle && sidebar && sidebarOverlay) {
        // Toggle sidebar
        sidebarToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            sidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
        });
        
        // Close sidebar when clicking overlay
        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        });
        
        // Close sidebar when clicking a link (mobile only)
        if (window.innerWidth <= 1024) {
            const sidebarLinks = sidebar.querySelectorAll('.sidebar-link');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                    sidebarOverlay.classList.remove('show');
                });
            });
        }
        
        // Close sidebar on window resize if screen becomes large
        window.addEventListener('resize', function() {
            if (window.innerWidth > 1024) {
                sidebar.classList.remove('show');
                sidebarOverlay.classList.remove('show');
            }
        });
    }
    
});