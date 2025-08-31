@extends('theme::admin.include.admin')

@section('title', 'Product | Edit')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.product') }}" class="btn btn-danger me-3">Back</a>
        </div>


        <div class="row">
            <!-- Basic Layout -->
            <div class="col-xxl">
                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Prodcut Edit</h5>
                    </div>


                    @if ($errors->any())
                        <ul class="alert alert-warning">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif


                    <div class="card-body">
                        @if (!checkAccess('admin.product.update'))
                            <p class="text-danger">Access Restricted: Your current permissions do not allow this action.
                                Please consult with your administrator if you require access.</p>
                        @endif
                        <form action="{{ route('admin.product.update', $product->id) }}" method="POST"
                            enctype="multipart/form-data">

                            @csrf
                            @method('PUT')

                            <!-- name -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="basic-default-name">Name</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="name"
                                        value="{{ $product->name }}" />
                                </div>
                                <span class="text-danger">
                                    @error('name')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>


                            {{-- description --}}
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Description</label>
                                <div class="col-sm-10">
                                    <div id="quill-editor" style="height: 200px;"></div>
                                    <textarea id="description" name="description" style="display:none;">{{ $product->description }}</textarea>
                                </div>
                                <span class="text-danger">
                                    @error('description')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            {{-- price --}}
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="basic-default-name">Price</label>
                                <div class="col-sm-10">
                                    <input type="number" class="form-control" value="{{ $product->price }}" name="price"
                                        id="html5-number-input" />
                                </div>
                                <span class="text-danger">
                                    @error('price')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            {{-- demo_link --}}
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="basic-default-name">Demo Link</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="demo_link"
                                        value="{{ $product->demo_link }}" />
                                </div>
                                <span class="text-danger">
                                    @error('demo_link')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            {{-- thumbnail --}}
                            <div class="row mb-3">
                                <label for="thumbnail" class="col-sm-2  form-label">Thumbnail Image</label>
                                <div class="col-sm-10">
                                    <input class="form-control" name="thumbnail" type="file" id="formFile" />
                                </div>
                                <span class="text-danger">
                                    @error('thumbnail')
                                        {{ $message }}
                                    @enderror
                                </span>
                                @if ($product->thumbnail)
                                    <img src="{{ asset('storage/' . $product->thumbnail) }}"
                                        style="width: 100px; height: 100px;" alt="Thumbnail">
                                @endif
                            </div>

                            {{-- screenshots --}}
                            <div class="row mb-3">
                                <label for="formFile" class="col-sm-2  form-label">Screenshots (Allow Multiple
                                    Screenshots Upload) </label>
                                <div class="col-sm-10">
                                    <input class="form-control" name="screenshots[]" type="file" id="formFile"
                                        multiple />
                                </div>

                                @if ($product->screenshots)
                                    @foreach ($product->screenshots as $screenshot)
                                        <img src="{{ asset('storage/' . $screenshot->screenshot_path) }}"
                                            style="width: 100px; height: 100px;" alt="Screenshot">
                                    @endforeach
                                @endif
                                <span class="text-danger">
                                    @error('screenshots')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            <div class="row justify-content-end">
                                <div class="col-sm-10">
                                    <button type="submit" name="save" class="btn btn-primary">update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


        </div>



    </div>

@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var quill = new Quill('#quill-editor', {
                theme: 'snow',
                modules: {
                    toolbar: {
                        container: [
                            ['bold', 'italic', 'underline', 'strike',
                                'code'
                            ],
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
                            ['blockquote', 'code-block'],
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
                            ['clean']
                        ],
                        handlers: {
                            image: imageHandler,
                            video: videoHandler
                        }
                    }
                }
            });

            var description = {!! json_encode($product->description) !!};
            if (description) {
                quill.root.innerHTML = description;
            }

            document.querySelector('form').onsubmit = function() {
                var descriptionInput = document.querySelector('textarea[name=description]');
                descriptionInput.value = quill.root.innerHTML;
            };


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
            function videoHandler() {
                let fileInput = document.createElement('input');
                fileInput.setAttribute('type', 'file');
                fileInput.setAttribute('accept', 'video/*');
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
                        quill.insertEmbed(range.index, 'video', result.url);
                    }).catch(err => console.error('Upload failed:', err));
                };
            }
        });
    </script>
@endpush
