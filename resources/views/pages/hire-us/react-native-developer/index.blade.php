@extends('layouts.app')
@section('content')
@include('layouts.title')

@include('pages.hire-us.react-native-developer.partial.section-1')
@include('pages.hire-us.react-native-developer.partial.section-2')
@include('pages.hire-us.react-native-developer.partial.section-3')
@include('pages.hire-us.react-native-developer.partial.section-4')
@include('pages.hire-us.react-native-developer.partial.section-5')
{{-- @include('pages.hire-use.vue-js-developer.partial.projects')
@include('pages.hire-use.vue-js-developer.partial.vue-js-developer-process')
@include('pages.hire-use.vue-js-developer.partial.android-development-faq')
@push('scripts')
@include('pages.hire-use.website-development.schema-js')
@endpush --}}
@endsection