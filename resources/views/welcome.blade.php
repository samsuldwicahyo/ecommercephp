@extends('layouts.app')

@section('content')

    @include('components.hero-section')

    @include('components.categories-section')

    {{-- Include Product Collections Section --}}
    @include('components.product-collection')

    {{-- Include Flash Sale Banner --}}
    @include('components.flash-sale-banner')

    {{-- Include Deals of the Day --}}
    @include('components.deals-of-the-day')

    {{-- Include Promotion Banner --}}
    @include('components.promotion-banner')

    {{-- Include Client Testimonial Section --}}
    @include('components.client-testimonial')

    {{-- Include Latest Blogs Section --}}
    @include('components.latest-blogs')

    {{-- Include Instagram Feed --}}
    @include('components.instagram-feed')

    {{-- Include FAQ Section --}}
    @include('components.faq-section')

    {{-- Include Newsletter Subscription --}}
    @include('components.newsletter-subscription')

    

    {{-- Include Site Footer --}}
    {{-- @include('components.site-footer') --}}

@endsection