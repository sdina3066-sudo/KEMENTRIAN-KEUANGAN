/**
 * KEUWUWUW — Digital Memory Gallery
 * Frontend Interactions: Photo Viewer Modal, Drag & Drop Upload with Real-time Progress,
 * Mobile Touch Swipe, Clipboard Sharing, and Toast Feedback.
 */

document.addEventListener('DOMContentLoaded', function () {
  initPhotoModal();
  initUploadForm();
  initQuickDownload();
});

/* ==========================================================================
   Toast Notification System
   ========================================================================== */
window.showKeuToast = function (message) {
  let toast = document.getElementById('keuToast');
  if (!toast) {
    toast = document.createElement('div');
    toast.id = 'keuToast';
    toast.className = 'keu-toast';
    document.body.appendChild(toast);
  }
  toast.innerHTML = `<span>${message}</span>`;
  toast.classList.add('show');
  
  clearTimeout(window.keuToastTimeout);
  window.keuToastTimeout = setTimeout(() => {
    toast.classList.remove('show');
  }, 3200);
};

/* ==========================================================================
   Photo Viewer Modal with Swipe & Share Link
   ========================================================================== */
function initPhotoModal() {
  const modal = document.getElementById('photoViewerModal');
  if (!modal) return;

  const modalImg = document.getElementById('modalImage');
  const modalUploader = document.getElementById('modalUploader');
  const modalAvatar = document.getElementById('modalAvatar');
  const modalDate = document.getElementById('modalDate');
  const modalCaption = document.getElementById('modalCaption');
  const modalDownload = document.getElementById('modalDownloadBtn');
  const modalCounter = document.getElementById('modalCounter');
  const prevBtn = document.getElementById('modalPrevBtn');
  const nextBtn = document.getElementById('modalNextBtn');
  const closeBtn = document.getElementById('modalCloseBtn');
  const shareBtn = document.getElementById('modalShareBtn');

  let currentPhotoId = null;

  window.openPhotoModal = function (photoId) {
    if (!photoId) return;
    currentPhotoId = photoId;

    modal.classList.add('open');
    document.body.style.overflow = 'hidden';

    // Update browser URL without page reload
    if (history.pushState) {
      const newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + '?photo=' + photoId;
      window.history.pushState({ path: newUrl }, '', newUrl);
    }

    fetch(`/photos/${photoId}`, {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    .then(res => {
      if (!res.ok) throw new Error('Could not load photo');
      return res.json();
    })
    .then(data => {
      modalImg.src = data.url;
      modalImg.alt = data.caption || 'Memory Photo';
      modalUploader.textContent = data.uploader_name;
      
      const initials = (data.uploader_name || 'M').charAt(0).toUpperCase();
      if (modalAvatar) modalAvatar.textContent = initials;

      modalDate.textContent = data.formatted_date + (data.formatted_size ? ` • ${data.formatted_size}` : '');
      modalCaption.textContent = data.caption ? `“${data.caption}”` : 'A quiet, cherished moment.';
      
      modalDownload.href = data.download_url;
      if (modalCounter) {
        modalCounter.textContent = `${data.position || 1} / ${data.total || 1}`;
      }

      // Prev / Next button states
      if (prevBtn) {
        if (data.prev_id) {
          prevBtn.disabled = false;
          prevBtn.onclick = () => openPhotoModal(data.prev_id);
        } else {
          prevBtn.disabled = true;
          prevBtn.onclick = null;
        }
      }

      if (nextBtn) {
        if (data.next_id) {
          nextBtn.disabled = false;
          nextBtn.onclick = () => openPhotoModal(data.next_id);
        } else {
          nextBtn.disabled = true;
          nextBtn.onclick = null;
        }
      }
    })
    .catch(err => {
      console.error(err);
    });
  };

  function closeModal() {
    modal.classList.remove('open');
    document.body.style.overflow = '';
    currentPhotoId = null;

    // Reset URL query param without reload
    if (history.pushState) {
      const cleanUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
      window.history.pushState({ path: cleanUrl }, '', cleanUrl);
    }
  }

  if (closeBtn) closeBtn.addEventListener('click', closeModal);

  modal.addEventListener('click', function (e) {
    if (e.target === modal) {
      closeModal();
    }
  });

  // Copy shareable link
  if (shareBtn) {
    shareBtn.addEventListener('click', function () {
      if (!currentPhotoId) return;
      const shareUrl = window.location.origin + '/photos/' + currentPhotoId;
      if (navigator.clipboard) {
        navigator.clipboard.writeText(shareUrl).then(() => {
          showKeuToast('Moment link copied to clipboard ♡');
        });
      } else {
        const temp = document.createElement('input');
        temp.value = shareUrl;
        document.body.appendChild(temp);
        temp.select();
        document.execCommand('copy');
        document.body.removeChild(temp);
        showKeuToast('Moment link copied to clipboard ♡');
      }
    });
  }

  // Keyboard navigation
  document.addEventListener('keydown', function (e) {
    if (!modal.classList.contains('open')) return;
    if (e.key === 'Escape') closeModal();
    if (e.key === 'ArrowLeft' && prevBtn && !prevBtn.disabled) prevBtn.click();
    if (e.key === 'ArrowRight' && nextBtn && !nextBtn.disabled) nextBtn.click();
  });

  // Touch swipe on mobile
  let touchStartX = 0;
  let touchEndX = 0;

  modal.addEventListener('touchstart', function (e) {
    touchStartX = e.changedTouches[0].screenX;
  }, { passive: true });

  modal.addEventListener('touchend', function (e) {
    touchEndX = e.changedTouches[0].screenX;
    handleSwipe();
  }, { passive: true });

  function handleSwipe() {
    const diff = touchEndX - touchStartX;
    if (Math.abs(diff) > 50) {
      if (diff > 0 && prevBtn && !prevBtn.disabled) {
        // Swiped right -> go to previous
        prevBtn.click();
      } else if (diff < 0 && nextBtn && !nextBtn.disabled) {
        // Swiped left -> go to next
        nextBtn.click();
      }
    }
  }

  // Check URL param ?photo=ID on page load
  const urlParams = new URLSearchParams(window.location.search);
  const photoParam = urlParams.get('photo');
  if (photoParam) {
    openPhotoModal(photoParam);
  }
}

/* ==========================================================================
   Upload Page Form with Drag-and-Drop & Progress Bar
   ========================================================================== */
function initUploadForm() {
  const dropzone = document.getElementById('uploadDropzone');
  const fileInput = document.getElementById('photoInput');
  const previewBox = document.getElementById('uploadPreviewBox');
  const previewImg = document.getElementById('previewImg');
  const previewFilename = document.getElementById('previewFilename');
  const previewFilesize = document.getElementById('previewFilesize');
  const removeBtn = document.getElementById('removePreviewBtn');
  const uploadForm = document.getElementById('photoUploadForm');
  const submitBtn = document.getElementById('uploadSubmitBtn');
  const progressBox = document.getElementById('uploadProgressBox');
  const progressFill = document.getElementById('uploadProgressFill');
  const progressText = document.getElementById('uploadProgressText');

  if (!dropzone || !fileInput) return;

  dropzone.addEventListener('click', () => fileInput.click());

  // Drag & drop events
  ['dragenter', 'dragover'].forEach(eventName => {
    dropzone.addEventListener(eventName, (e) => {
      e.preventDefault();
      e.stopPropagation();
      dropzone.classList.add('dragover');
    }, false);
  });

  ['dragleave', 'drop'].forEach(eventName => {
    dropzone.addEventListener(eventName, (e) => {
      e.preventDefault();
      e.stopPropagation();
      dropzone.classList.remove('dragover');
    }, false);
  });

  dropzone.addEventListener('drop', (e) => {
    const dt = e.dataTransfer;
    const files = dt.files;
    if (files && files.length > 0) {
      fileInput.files = files;
      handleFileSelected(files[0]);
    }
  });

  fileInput.addEventListener('change', function () {
    if (this.files && this.files[0]) {
      handleFileSelected(this.files[0]);
    }
  });

  function handleFileSelected(file) {
    if (!file.type.startsWith('image/')) {
      alert('Please select an image file (JPG, PNG, WEBP, GIF).');
      return;
    }

    const reader = new FileReader();
    reader.onload = function (e) {
      if (previewImg) previewImg.src = e.target.result;
      if (previewFilename) previewFilename.textContent = file.name;
      
      const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
      if (previewFilesize) previewFilesize.textContent = `${sizeMB} MB`;

      dropzone.style.display = 'none';
      if (previewBox) previewBox.style.display = 'block';
      if (submitBtn) submitBtn.disabled = false;
    };
    reader.readAsDataURL(file);
  }

  if (removeBtn) {
    removeBtn.addEventListener('click', function () {
      fileInput.value = '';
      if (previewBox) previewBox.style.display = 'none';
      dropzone.style.display = 'block';
      if (submitBtn) submitBtn.disabled = true;
    });
  }

  // Handle Form Submission with Real-time Upload Progress
  if (uploadForm && submitBtn) {
    uploadForm.addEventListener('submit', function (e) {
      if (!fileInput.files || fileInput.files.length === 0) {
        return; // standard HTML validation
      }

      // Use AJAX with XMLHttpRequest to provide smooth progress feedback
      e.preventDefault();

      submitBtn.disabled = true;
      if (progressBox) progressBox.style.display = 'block';

      const formData = new FormData(uploadForm);
      const xhr = new XMLHttpRequest();

      xhr.open('POST', uploadForm.action, true);
      xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
      xhr.setRequestHeader('Accept', 'application/json');

      // Track progress
      xhr.upload.onprogress = function (e) {
        if (e.lengthComputable) {
          const percent = Math.round((e.loaded / e.total) * 100);
          if (progressFill) progressFill.style.width = percent + '%';
          if (progressText) progressText.textContent = `Saving your memory... ${percent}%`;
        }
      };

      xhr.onload = function () {
        if (xhr.status >= 200 && xhr.status < 300) {
          try {
            const res = JSON.parse(xhr.responseText);
            if (res.success) {
              window.location.reload(); // Reloads to display the lovely success flash card!
              return;
            }
          } catch (e) {}
          window.location.reload();
        } else {
          // If validation error occurred, submit normally so Laravel blade renders errors
          uploadForm.submit();
        }
      };

      xhr.onerror = function () {
        uploadForm.submit();
      };

      xhr.send(formData);
    });
  }
}

/* ==========================================================================
   Quick Download Handler
   ========================================================================== */
function initQuickDownload() {
  document.querySelectorAll('.quick-download-btn').forEach(btn => {
    btn.addEventListener('click', function (e) {
      e.stopPropagation(); // Don't trigger modal opening
    });
  });
}
