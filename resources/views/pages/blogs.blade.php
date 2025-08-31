@extends('layouts.app')
@include('layouts.title')
@section('content')
    <section class="pricing-area-two pt-100 pb-70 bg-f4f7fe">
        <div class="container">
            <div class="section-title">
                <h2>Redirecting to CodeHunger Blog <div id="lblCount"></div>...</h2>

                <div id="dvCountDown"></div>
                <p>If redirection was not worked please clicked on <a target="_blank"
                        class="btn btn-primary"href="https://blog.codehunger.in">Go To CodeHunger Blog</a></p>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(function() {
            var seconds = 5;
            $("#lblCount").html(seconds);
            setInterval(function() {
                seconds--;
                $("#lblCount").html(seconds);
                if (seconds == 0) {
                    console.log("sdfdf");
                    clearInterval(seconds);
                    window.open('https://blog.codehunger.in', '_blank');
                }

                if(seconds < 0) {
                    seconds = 0;
                    return false;
                }
            }, 1000);
        });
    </script>
@endpush
