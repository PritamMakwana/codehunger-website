    @if ($adService->isEnabled())
        <div class="container my-3">
            {!! $adService->display('default_ads') !!}
        </div>
    @endif
