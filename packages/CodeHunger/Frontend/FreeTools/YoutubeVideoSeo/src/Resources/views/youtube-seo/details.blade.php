@extends('layouts.app')

@push('styles')
<style>
    .card-one {
        border: 1px solid #e3e6f0;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        border-radius: 0.5rem;
        background-color: #ffffff;
    }

    .card-header-one {
        background-color: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
        padding: 1rem;
        border-radius: 0.5rem 0.5rem 0 0;
        font-weight: bold;
    }

    .card-body-one {
        padding: 2rem;
    }

    h1 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #4e73df;
        margin-bottom: 1.5rem;
    }

    .thumbnail {
        border-radius: 0.5rem;
        margin-bottom: 1.5rem;
    }

    pre {
        white-space: pre-wrap;
        word-wrap: break-word;
        font-family: inherit;
        color: #343a40;
    }

    .quality-select {
        margin-bottom: 1.5rem;
    }

    .btn-warning {
        background-color: #f6c23e;
        border-color: #f6c23e;
        font-size: 1.2rem;
        font-weight: bold;
        padding: 0.75rem 1.25rem;
    }

    .btn-warning:hover {
        background-color: #f4b619;
        border-color: #f4b619;
    }

    p strong {
        font-weight: 600;
        color: #858796;
    }

    .keywords {
        font-size: 1rem;
        color: #5a5c69;
    }

    #copy-keywords-btn {
        margin-top: 10px;
    }

    .download-thumbnail-btn {
        font-size: 0.8rem;
        padding: 0.25rem 0.5rem;
    }
</style>
@endpush

@section('content')
@include('layouts.title')
<div class="container my-4">
    {{-- Loading... --}}
    <div class="modal fade show" id="LoadSpinner" tabindex="-1" role="dialog" aria-labelledby="emailModalLabel"
        aria-hidden="true" style="background: #00000026;display: none;">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="d-flex align-items-center">
                        <strong>Loading...</strong>
                        <div class="spinner-border ms-auto" role="status" aria-hidden="true"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End Loading... --}}

    {{-- Youtube Video Link Enter --}}
    <div class="card-one p-5 mb-2">
        <div class="card-body-one">
            <h1 class="d-flex justify-content-center my-3 text-dark">Youtube SEO</h1>
            <form method="GET" action="{{ route('youtube-seo-download-details') }}" id="youtube-form">
                <div class="mb-3">
                    <label class="m-2">Enter Youtube Video Link:-</label>
                    <input type="text" class="form-control @error('url') is-invalid @enderror" name="url"
                        value="{{$url}}" />
                    @error('url')
                    <div class="text-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-warning w-100">Show Details</button>
            </form>
        </div>
    </div>
    {{--End Youtube Video Link Enter --}}

    {{-- YouTube Video details Show --}}
    <div class="card-one">
        <div class="card-header-one text-center">
            YouTube Audio Download
        </div>
        <div class="card-body-one">
            <div class="text-start">
                <div class="row">
                    <div class="col-lg-6 col-md-12 col-sm-12">

                        @foreach ($metadata['thumbnails'] as $index => $thumbnail)
                        <div class="thumbnail-container" style="position: relative; display: inline-block;">
                            <p>{{$index+1}}. {{$thumbnail['width']}}px X {{$thumbnail['height']}}px</p>
                            <img src="{{ $thumbnail['url'] }}" alt="Video Thumbnail"
                                class="img-fluid thumbnail text-center" width="{{$thumbnail['width']}}"
                                height="{{$thumbnail['height']}}">

                            @php
                            $signedUrl = URL::signedRoute('youtube.download.thumbnail', [
                            'url' => $thumbnail['url'],
                            'title' => $metadata['title'],
                            'width' => $thumbnail['width'],
                            'height' => $thumbnail['height']
                            ]);
                            @endphp

                            <button class="btn btn-sm btn-danger download-thumbnail-btn"
                                data-thumbnail-url="{{ $signedUrl }}"
                                style="position: absolute; bottom: 10px; right: 10px;">
                                Download
                            </button>
                        </div>
                        @endforeach

                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12">
                        <pre class="fs-3 text-dark "><strong >{{ $metadata['title'] }}</strong></pre>
                    </div>
                </div>
                <form class="my-3" method="POST" action="{{ route('youtube-audio-download-save') }}" id="download-form">
                    @csrf
                    <input type="hidden" name="url" value="{{ $url }}">
                    <input type="hidden" name="title" value="{{ $metadata['title'] }}">

                    <div class="form-group quality-select">
                        <label for="quality" class="form-label">Select Audio Quality:</label>
                        <select id="quality" name="quality" class="form-control">
                            <option value="highestaudio">Highest Quality</option>
                            <option value="lowestaudio">Lowest Quality</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-warning w-100">Download Audio</button>
                </form>

                <!-- Keywords section with copy button -->
                <div class="keywords-section">
                    <h6 class="card-header-one">Keywords:</h6>
                    <p class="keywords" id="keywords">{{ implode(', ', $metadata['keywords'] ?? []) }}</p>
                    <button id="copy-keywords-btn" class="btn btn-sm btn-warning mb-2">Copy Keywords</button>
                </div>

                <h6 class="card-header-one ">Description :- </h6>
                <pre class="text-muted">{{ $metadata['description'] }}</pre>
            </div>
        </div>
    </div>
    {{-- End YouTube Video details Show --}}

</div>

@include('pages.freetools.carousel')

@endsection

@push('scripts')
<script>
    // Youtube Video Link Enter
document.getElementById('youtube-form').addEventListener('submit', function () {
    document.getElementById('LoadSpinner').style.display = 'block';
    document.body.style.background = '#eee';
    document.body.style.cursor = 'not-allowed';
});
// End Youtube Video Link Enter

//audio download button
    document.getElementById('download-form').addEventListener('submit', function (event) {
    event.preventDefault();

    document.getElementById('LoadSpinner').style.display = 'block';
    document.body.style.background = '#eee';
    document.body.style.cursor = 'not-allowed';

    var form = this;
    var formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Failed to download audio');
        }
        var disposition = response.headers.get('Content-Disposition');
        var fileName = 'music.mp3';

        if (disposition && disposition.indexOf('attachment') !== -1) {
            var filenameRegex = /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/;
            var matches = filenameRegex.exec(disposition);
            if (matches != null && matches[1]) {
                fileName = matches[1].replace(/['"]/g, '');
            }
        }
        return response.blob().then(blob => ({ blob, fileName }));
    })
    .then(({ blob, fileName }) => {
        document.getElementById('LoadSpinner').style.display = 'none';
        document.body.style.background = '';
        document.body.style.cursor = '';

        var link = document.createElement('a');
        link.href = window.URL.createObjectURL(blob);
        link.download = fileName;
        link.click();
    })
    .catch(error => {
        console.error(error);
        document.getElementById('LoadSpinner').style.display = 'none';
        document.body.style.background = '';
        document.body.style.cursor = '';

        alert('Error: ' + error.message);
    });
});
//end audio download button

// thumbnail download
    document.querySelectorAll('.download-thumbnail-btn').forEach(button => {
        button.addEventListener('click', function() {
            const downloadUrl = this.getAttribute('data-thumbnail-url');

            const link = document.createElement('a');
            link.href = downloadUrl;
            link.download = '';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });
    });
//End thumbnail download

// Copy Keywords Button Functionality
document.getElementById('copy-keywords-btn').addEventListener('click', function() {
    var keywordsText = document.getElementById('keywords').innerText;
        navigator.clipboard.writeText(keywordsText).then(function() {
            alert('Keywords copied to clipboard!');
        }).catch(function(err) {
            console.error('Failed to copy keywords: ', err);
        });
});
// End Copy Keywords Button Functionality

</script>
@endpush
