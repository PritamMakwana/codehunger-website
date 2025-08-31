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
                                            value="{{ old('title') }}" placeholder="Enter blog title">
                                        @error('title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Content -->
                                    <div class="mb-3">
                                        <label for="content" class="form-label">Content</label>
                                        <div id="quill-editor" style="height: 500px;"></div>
                                        <textarea id="content" name="content" style="display: none;">{{ old('content') }}</textarea>
                                        @error('content')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Featured Image -->
                                    <div class="mb-3">
                                        <label for="featured_image" class="form-label">Featured Image</label>
                                        <input type="file" id="featured_image" name="featured_image"
                                            class="form-control">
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
    <script>
        //Quill editor
        document.addEventListener('DOMContentLoaded', function() {
            const quill = new Quill('#quill-editor', {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{
                            header: [1, 2, false]
                        }],
                        ['bold', 'italic', 'underline', 'strike'],
                        ['link', 'image', 'blockquote', 'code-block'],
                        [{
                            list: 'ordered'
                        }, {
                            list: 'bullet'
                        }],
                        [{
                            script: 'sub'
                        }, {
                            script: 'super'
                        }],
                        [{
                            align: []
                        }],
                        ['clean']
                    ]
                }
            });

            const contentInput = document.getElementById('content');
            quill.root.innerHTML = {!! json_encode(old('content')) !!};

            // Handle image upload
            quill.getModule('toolbar').addHandler('image', function() {
                const input = document.createElement('input');
                input.setAttribute('type', 'file');
                input.setAttribute('accept', 'image/*');

                input.onchange = function() {
                    const file = input.files[0];
                    if (file) {
                        const formData = new FormData();
                        formData.append('image', file);
                        formData.append('_token', '{{ csrf_token() }}');

                        fetch("{{ route('admin.blogs.image.upload') }}", {
                                method: 'POST',
                                body: formData
                            })
                            .then(response => response.json())
                            .then(result => {
                                if (result.url) {
                                    const range = quill.getSelection();
                                    quill.insertEmbed(range.index, 'image', result.url);
                                } else {
                                    alert('Image upload failed.');
                                }
                            })
                            .catch(() => {
                                alert('Image upload failed.');
                            });
                    }
                };

                input.click();
            });

            // Sync Quill content with textarea
            document.querySelector('form').onsubmit = function() {
                contentInput.value = quill.root.innerHTML;
            };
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
