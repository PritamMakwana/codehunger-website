@extends('theme::admin.include.admin')

@section('title', 'Blog | Add')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-md-12">
                <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
                    @if (!checkAccess('admin.blogs.store'))
                        <p class="text-danger">Access Restricted: Your current permissions do not allow this action.
                            Please consult with your administrator if you require access.</p>
                    @endif
                    @csrf
                    <div class="row">
                        <!-- Page Header -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="mb-0">Add New Blog</h3>
                            <a href="{{ route('admin.blogs.index') }}" class="btn btn-danger me-3">Back</a>
                        </div>

                        <div class="col-md-8">
                            <!-- Blog Details -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Blog Details</h5>
                                </div>
                                <div class="card-body">
                                    <!-- Blog Title -->
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Blog Title</label>
                                        <input type="text" id="title" name="title" class="form-control"
                                            value="{{ old('title') }}" placeholder="Enter blog title" required>
                                        @error('title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Content -->
                                    <div class="mb-3">
                                        <label for="content" class="form-label">Content</label>
                                        <div id="quill-editor" style="height: 500px;"></div>
                                        <textarea id="content" name="content" style="display: none;">{{ old('content') }}</textarea>
                                        <span class="text-danger" id="quill-content-error" style="display: none;"></span>
                                        @error('content')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Featured Image -->
                                    <div class="mb-3">
                                        <label for="featured_image" class="form-label">Featured Image</label>
                                        <input type="file" id="featured_image" name="featured_image" class="form-control"
                                            accept=".jpg,.jpeg,.png">
                                        <small class="form-text text-muted">Recommended size: 416x339 pixels</small>
                                        @error('featured_image')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <!-- Additional Settings -->
                            <div class="col-md-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="mb-0">Additional Settings</h5>
                                    </div>
                                    <div class="card-body row">
                                        <!-- Category Selection -->
                                        <div class="col-md-12 mb-3">
                                            <label for="category_id" class="form-label">Categories</label>
                                            <select id="category_id" name="category_id[]" class="form-select" multiple>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}"
                                                        {{ is_array(old('category_id')) && in_array($category->id, old('category_id')) ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('category_id')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="col-md-12 mb-3">
                                            <label for="related_blogs" class="form-label">Related Blogs</label>
                                            <select id="related_blogs" name="related_blogs[]" class="form-select" multiple>
                                                @foreach ($blogs as $blog)
                                                    <option value="{{ $blog->id }}"
                                                        {{ is_array(old('related_blogs')) && in_array($blog->id, old('related_blogs')) ? 'selected' : '' }}>
                                                        {{ $blog->title }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('related_blogs')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- Published Toggle -->
                                        <div class="col-md-12 mb-3">
                                            <label for="is_published" class="form-label">Published</label>
                                            <div class="form-check form-switch">
                                                <input type="checkbox" id="is_published" name="is_published"
                                                    class="form-check-input" value="true"
                                                    {{ old('is_published', 'false') === 'true' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_published">Yes</label>
                                            </div>
                                            @error('is_published')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- Publish Date -->
                                        <div class="col-md-12 mb-3">
                                            <label for="publish_date" class="form-label">Publish Date</label>
                                            <input type="date" id="publish_date" name="publish_date" class="form-control"
                                                value="{{ old('publish_date') }}">
                                            @error('publish_date')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- SEO Details -->
                            <div class="col-md-12">

                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="mb-0">SEO Details</h5>
                                    </div>
                                    <div class="card-body">
                                        <!-- SEO Title -->
                                        <div class="mb-3">
                                            <label for="seo_title" class="form-label">SEO Title</label>
                                            <input type="text" id="seo_title" name="seo_title" class="form-control"
                                                value="{{ old('seo_title') }}">
                                            @error('seo_title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- SEO Description -->
                                        <div class="mb-3">
                                            <label for="seo_description" class="form-label">SEO Description</label>
                                            <textarea id="seo_description" name="seo_description" class="form-control">{{ old('seo_description') }}</textarea>
                                            @error('seo_description')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- SEO Keywords -->
                                        <div class="mb-3">
                                            <label for="seo_keywords" class="form-label">SEO Keywords</label>
                                            <textarea id="seo_keywords" name="seo_keywords" class="form-control">{{ old('seo_keywords') }}</textarea>
                                            @error('seo_keywords')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Blog Promotion -->
                            <div class="col-md-12">

                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="mb-0">Blog Promotion</h5>
                                    </div>
                                    <div class="card-body">

                                        <!-- Promotion Image -->
                                        <div class="mb-3">
                                            <label for="promotion_image" class="form-label">Promotion Image</label>
                                            <input type="file" id="promotion_image" name="promotion_image"
                                                class="form-control" accept=".jpg,.jpeg,.png">
                                            @error('promotion_image')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- Promotion Link -->
                                        <div class="mb-3">
                                            <label for="promotion_link" class="form-label">Promotion Link</label>
                                            <input type="url" id="promotion_link" name="promotion_link"
                                                class="form-control" value="{{ old('promotion_link') }}">
                                            @error('promotion_link')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>

                        <!-- Submit Button -->
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Add Blog</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/quill-table@latest/dist/quill-table.min.js"></script>
    <script>
        //Quill editor
        document.addEventListener('DOMContentLoaded', function() {

            const quill = new Quill('#quill-editor', {
                theme: 'snow',
                modules: {
                    syntax: true,
                    table: true,
                    tableUI: true,
                    toolbar: {
                        container: [
                            ['bold', 'italic', 'underline', 'strike', 'code'],
                            [{
                                'color': []
                            }, {
                                'background': []
                            }],
                            [{
                                'script': 'sub'
                            }, {
                                'script': 'super'
                            }],
                            ['link'],
                            [{
                                'font': []
                            }],
                            [{
                                'size': ['small', false, 'large', 'huge']
                            }],
                            [{
                                'header': [1, 2, 3, 4, 5, 6, false]
                            }],
                            ['blockquote', {
                                'code-block': {
                                    'code': 'Code Block',
                                    'plain': 'Plain Text',
                                    'javascript': 'JavaScript',
                                    'php': 'PHP',
                                    'python': 'Python'
                                }
                            }],
                            [{
                                'list': 'ordered'
                            }, {
                                'list': 'bullet'
                            }],
                            [{
                                'indent': '-1'
                            }, {
                                'indent': '+1'
                            }],
                            [{
                                'align': []
                            }],
                            [{
                                'direction': 'rtl'
                            }],
                            ['formula', 'image', 'video'],
                            ['table'],
                            ['clean']
                        ],
                        handlers: {
                            image: imageHandler,
                            video: videoHandler,
                            table: function() {
                                const tableModule = this.quill.getModule('table');
                                const rows = prompt('Enter number of rows:', '3');
                                const cols = prompt('Enter number of columns:', '2');

                                if (rows && cols) {
                                    const tableModule = this.quill.getModule('table');
                                    tableModule.insertTable(parseInt(rows), parseInt(cols));
                                }
                            }
                        }
                    }
                }
            });

            const contentInput = document.getElementById('content');
            quill.root.innerHTML = {!! json_encode(old('content')) !!};
            const contentErrorSpan = document.querySelector('#quill-content-error');

            // Sync Quill content with textarea
            document.querySelector('form').onsubmit = function() {
                contentInput.value = quill.root.innerHTML;

                const quillText = quill.getText().trim();
                if (quillText === '' || quillText === '\n') {
                    event.preventDefault();
                    if (contentErrorSpan) {
                        contentErrorSpan.textContent = 'Content is required.';
                        contentErrorSpan.style.display = 'block';
                    } else {
                        alert('The content field is required.');
                    }
                } else {
                    if (contentErrorSpan) {
                        contentErrorSpan.style.display = 'none';
                    }
                }

            };

            quill.on('text-change', function() {
                if (contentErrorSpan && quill.getText().trim() !== '' && quill.getText().trim() !== '\n') {
                    contentErrorSpan.style.display = 'none';
                }
            });


            // code blocks

            const codeLanguages = [
                'javascript', 'php', 'python', 'java', 'c', 'cpp', 'csharp',
                'ruby', 'go', 'swift', 'kotlin', 'typescript', 'html', 'css',
                'sql', 'bash', 'json', 'xml', 'markdown', 'plaintext'
            ];

            // Enhanced code block handler with language selection
            function codeBlockHandler() {
                const range = this.quill.getSelection();
                const selected = prompt('Enter language (' + codeLanguages.join(', ') + '):', 'javascript');

                if (selected !== null) {
                    const language = codeLanguages.includes(selected.toLowerCase()) ?
                        selected.toLowerCase() : 'plaintext';

                    this.quill.formatLine(range.index, 1, 'code-block', language);
                }
            }

            function codeBlockHandler() {
                const range = this.quill.getSelection();
                const container = document.createElement('div');
                const select = document.createElement('select');

                codeLanguages.forEach(lang => {
                    const option = document.createElement('option');
                    option.value = lang;
                    option.textContent = lang;
                    select.appendChild(option);
                });

                container.appendChild(select);

                const dialog = new bootstrap.Modal(container);
                dialog.show();

                select.addEventListener('change', () => {
                    this.quill.formatLine(range.index, 1, 'code-block', select.value);
                    dialog.hide();
                });
            }
            // end code blocks


            // Image handler
            function imageHandler() {
                let fileInput = document.createElement('input');
                fileInput.setAttribute('type', 'file');
                fileInput.setAttribute('accept', 'image/*');
                fileInput.click();

                fileInput.onchange = () => {
                    let file = fileInput.files[0];
                    let formData = new FormData();
                    formData.append('file', file);
                    formData.append('_token', '{{ csrf_token() }}');

                    fetch('{{ route('admin.quill.upload') }}', {
                        method: 'POST',
                        body: formData
                    }).then(res => res.json()).then(result => {
                        let range = quill.getSelection();
                        quill.insertEmbed(range.index, 'image', result.url);
                    }).catch(err => console.error('Upload failed:', err));
                };
            }

            // Video handler
            //-----------------------------------------------

            function videoHandler() {
                // Create modal
                const modal = document.createElement('div');
                modal.style.position = 'fixed';
                modal.style.top = '0';
                modal.style.left = '0';
                modal.style.width = '100%';
                modal.style.height = '100%';
                modal.style.backgroundColor = 'rgba(0,0,0,0.5)';
                modal.style.display = 'flex';
                modal.style.justifyContent = 'center';
                modal.style.alignItems = 'center';
                modal.style.zIndex = '9999';

                modal.innerHTML = `
                <div style="background: white; padding: 20px; border-radius: 8px; width: 400px; max-width: 90%;">
                    <h3 style="margin-top: 0; color: #333;">Insert Video</h3>

                    <div style="margin-bottom: 15px;">
                        <button id="upload-video-btn" style="padding: 8px 15px; background: #4a6da7; color: white; border: none; border-radius: 4px; cursor: pointer;">
                            Upload Video File
                        </button>
                        <p style="margin: 10px 0; text-align: center; color: #666;">or</p>

                        <div style="margin-bottom: 15px;">
                            <input type="text" id="video-url-input" placeholder="Paste YouTube/Vimeo URL"
                                   style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;">
                        </div>
                    </div>

                    <div id="video-preview" style="margin-bottom: 15px; display: none;">
                        <div style="background: #f5f5f5; padding: 10px; border-radius: 4px;">
                            <p style="margin: 0; font-size: 14px; color: #666;">Video Preview:</p>
                            <div id="preview-container" style="margin-top: 10px;"></div>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 10px;">
                        <button id="cancel-video-btn" style="padding: 8px 15px; background: #f0f0f0; border: none; border-radius: 4px; cursor: pointer;">
                            Cancel
                        </button>
                        <button id="insert-video-btn" disabled style="padding: 8px 15px; background: #4a6da7; color: white; border: none; border-radius: 4px; cursor: pointer;">
                            Insert Video
                        </button>
                    </div>

                    <div id="upload-progress" style="margin-top: 15px; display: none;">
                        <div style="height: 5px; background: #f0f0f0; border-radius: 3px; overflow: hidden;">
                            <div id="progress-bar" style="height: 100%; background: #4a6da7; width: 0%;"></div>
                        </div>
                        <p id="progress-text" style="margin: 5px 0 0; font-size: 12px; color: #666;">Uploading: 0%</p>
                    </div>
                </div>
                `;

                document.body.appendChild(modal);

                // Track the current video URL
                let currentVideoUrl = null;
                let isUploading = false;

                // Elements
                const uploadBtn = modal.querySelector('#upload-video-btn');
                const urlInput = modal.querySelector('#video-url-input');
                const insertBtn = modal.querySelector('#insert-video-btn');
                const cancelBtn = modal.querySelector('#cancel-video-btn');
                const uploadProgress = modal.querySelector('#upload-progress');
                const progressBar = modal.querySelector('#progress-bar');
                const progressText = modal.querySelector('#progress-text');
                const videoPreview = modal.querySelector('#video-preview');
                const previewContainer = modal.querySelector('#preview-container');

                // Upload video file (Your existing logic - seems fine)
                uploadBtn.addEventListener('click', () => {
                    if (isUploading) return;

                    const fileInput = document.createElement('input');
                    fileInput.setAttribute('type', 'file');
                    fileInput.setAttribute('accept', 'video/*');
                    fileInput.click();

                    fileInput.onchange = () => {
                        if (!fileInput.files.length) return;

                        const file = fileInput.files[0];
                        if (!file.type.match('video.*')) {
                            alert('Please select a valid video file');
                            return;
                        }

                        isUploading = true;
                        uploadProgress.style.display = 'block';
                        progressBar.style.width = '0%';
                        progressText.textContent = 'Uploading: 0%';
                        insertBtn.disabled = true;
                        videoPreview.style.display = 'none';
                        previewContainer.innerHTML = ''; // Clear URL preview if any

                        const formData = new FormData();
                        formData.append('file', file);
                        // Ensure csrf_token() and route() are available in this scope if this code is not in a Blade file directly
                        // If they are from a global JS variable set by Blade, that's fine.
                        formData.append('_token', typeof csrf_token === 'function' ? csrf_token() :
                            '{{ csrf_token() }}'); // Fallback for dynamic environments

                        const xhr = new XMLHttpRequest();
                        xhr.open('POST', typeof route === 'function' ? route('admin.quill.upload') :
                            '{{ route('admin.quill.upload') }}', true); // Fallback

                        xhr.upload.onprogress = (e) => {
                            if (e.lengthComputable) {
                                const percent = Math.round((e.loaded / e.total) * 100);
                                progressBar.style.width = percent + '%';
                                progressText.textContent = `Uploading: ${percent}%`;
                            }
                        };

                        xhr.onload = () => {
                            isUploading = false;
                            if (xhr.status === 200) {
                                try {
                                    const response = JSON.parse(xhr.responseText);
                                    currentVideoUrl = response.url; // This is for uploaded files
                                    progressText.textContent = 'Upload complete!';
                                    insertBtn.disabled = false;

                                    previewContainer.innerHTML = `
            <video controls style="max-width: 100%; min-height:150px;">
                <source src="${currentVideoUrl}" type="${file.type}">
                Your browser does not support the video tag.
            </video>`;
                                    videoPreview.style.display = 'block';
                                } catch (e) {
                                    console.error('Error parsing response:', e);
                                    progressText.textContent = 'Upload failed: Invalid response.';
                                }
                            } else {
                                console.error('Upload failed:', xhr.responseText);
                                progressText.textContent =
                                    `Upload failed: ${xhr.statusText || 'Server error'}`;
                            }
                        };

                        xhr.onerror = () => {
                            isUploading = false;
                            console.error('Upload failed');
                            progressText.textContent = 'Upload failed: Network error.';
                        };
                        xhr.send(formData);
                    };
                });

                // Helper function to get embed URL (Corrected)
                function getVideoEmbedUrl(url) {
                    if (!url) return null;
                    url = url.trim();
                    let videoId;

                    // YouTube
                    const youtubePatterns = [
                        /(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|\S*?[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/,
                        /(?:https?:\/\/)?(?:www\.)?youtube\.com\/shorts\/([a-zA-Z0-9_-]{11})/
                    ];
                    for (const pattern of youtubePatterns) {
                        const match = url.match(pattern);
                        if (match && match[1]) {
                            videoId = match[1];
                            return `https://www.youtube.com/embed/${videoId}?rel=0`;
                        }
                    }

                    // Fallback for the specific googleusercontent URL if it's a legacy or internal requirement.
                    // However, it should still produce a standard YouTube embed URL.
                    const googleUserContentPattern =
                        /googleusercontent\.com\/youtube\.com\/(?:[01]\/|.*?&v=)([^#&?]{11})/;
                    const googleMatch = url.match(googleUserContentPattern);
                    if (googleMatch && googleMatch[1]) {
                        return `https://www.youtube.com/embed/${googleMatch[1]}?rel=0`;
                    }

                    // Vimeo
                    const vimeoPatterns = [
                        /(?:https?:\/\/)?(?:www\.)?vimeo\.com\/(\d+)/,
                        /(?:https?:\/\/)?player\.vimeo\.com\/video\/(\d+)/
                    ];
                    for (const pattern of vimeoPatterns) {
                        const match = url.match(pattern);
                        if (match && match[1]) {
                            videoId = match[1];
                            return `https://player.vimeo.com/video/${videoId}`;
                        }
                    }

                    // Direct video files
                    if (url.match(/\.(mp4|webm|ogg|mov)(\?[^?]+)?$/i)) {
                        return url;
                    }

                    return null;
                }

                // Handle URL input (Corrected Preview Logic)
                urlInput.addEventListener('input', () => {
                    const url = urlInput.value.trim();
                    const embedUrl = getVideoEmbedUrl(url);

                    uploadProgress.style.display = 'none'; // Hide upload progress when typing URL

                    if (embedUrl) {
                        currentVideoUrl = embedUrl;
                        insertBtn.disabled = false;
                        videoPreview.style.display = 'block';
                        previewContainer.innerHTML = ''; // Clear previous preview

                        if (embedUrl.includes('youtube.com/embed') || embedUrl.includes(
                                'player.vimeo.com/video')) {
                            previewContainer.innerHTML = `
                    <iframe src="${embedUrl}"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen
                            style="width: 100%; min-height: 225px;">
                    </iframe>`;
                        } else if (embedUrl.match(/\.(mp4|webm|ogg|mov)(\?[^?]+)?$/i)) {
                            let videoType = 'video/mp4';
                            const extensionMatch = embedUrl.match(/\.([^.?]+)(\?|$)/);
                            if (extensionMatch && extensionMatch[1]) {
                                const ext = extensionMatch[1].toLowerCase();
                                if (ext === 'webm') videoType = 'video/webm';
                                else if (ext === 'ogg') videoType = 'video/ogg';
                                else if (ext === 'mov') videoType = 'video/quicktime';
                            }
                            previewContainer.innerHTML = `
                    <video controls style="max-width: 100%; min-height: 225px;">
                        <source src="${embedUrl}" type="${videoType}">
                        Your browser does not support the video tag.
                    </video>`;
                        } else {
                            videoPreview.style.display = 'none'; // No specific preview for this type
                        }
                    } else {
                        currentVideoUrl = null;
                        insertBtn.disabled = true;
                        videoPreview.style.display = 'none';
                        previewContainer.innerHTML = '';
                    }
                });

                // Insert video
                insertBtn.addEventListener('click', () => {
                    if (!currentVideoUrl || isUploading) return;

                    try {
                        const range = quill.getSelection(true);
                        if (range) {
                            quill.insertEmbed(range.index, 'video', currentVideoUrl);
                            quill.setSelection(range.index + 1, Quill.sources
                                .SILENT);
                        } else {
                            quill.insertEmbed(quill.getLength(), 'video', currentVideoUrl);
                            quill.setSelection(quill.getLength() + 1, Quill.sources.SILENT);
                        }
                        document.body.removeChild(modal);
                    } catch (error) {
                        console.error('Error inserting video:', error);
                        alert(
                            'Failed to insert video. Please ensure the Quill editor is active or try again.'
                        );
                    }
                });

                // Cancel
                cancelBtn.addEventListener('click', () => {
                    document.body.removeChild(modal);
                });
            }

            // ----------------------------------------------

        });
        //End Quill editor






        $(document).ready(function() {
            $('#related_blogs').select2({
                placeholder: "Select related blogs",
                allowClear: true,
                minimumSelectionLength: 0,
                maximumSelectionLength: 4
            });
        });
    </script>
@endpush
