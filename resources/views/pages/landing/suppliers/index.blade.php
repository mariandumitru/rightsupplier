<x-guest-layout
    :metaTitle="$metaTitle"
    :metaDescription="$metaDescription"
    :metaKeywords="$metaKeywords"
>
    @include('pages.landing.suppliers._header')
    {{--    @include('pages.landing.suppliers._video_tutorial')--}}
    @include('pages.landing.suppliers._benefits')
    @include('pages.landing.clients._benefits')
    {{--    @include('pages.landing.suppliers._get_bonus')--}}
    @include('pages.landing.suppliers._categories')
</x-guest-layout>
