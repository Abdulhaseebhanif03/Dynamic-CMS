@extends('layouts.department.department')

@section('title', $page_title ?? 'Academics')

@section('content')
{{-- Render sections dynamically based on sections_order --}}
@foreach($sectionsOrder as $sectionKey)
    @if(isset($sections[$sectionKey]) && ($sections[$sectionKey]['visible'] ?? true))
        @php
            $section = $sections[$sectionKey];
            $sectionType = $section['type'];
            $sectionData = $section['data'];
        @endphp

        @switch($sectionType)
            @case('hero-standard')
                @include('partials.page-builder.hero-standard', ['section' => $sectionData, 'data' => $sectionData])
                @break

            @case('programs-listing')
                @include('partials.page-builder.programs-listing', [
                    'section' => $sectionData,
                    'data' => $sectionData,
                    'programsByType' => $programsByType ?? [],
                    'department' => $department ?? [],
                    'globals' => $globals ?? []
                ])
                @break

            @case('cta-standard')
                @include('partials.page-builder.cta-standard', ['section' => $sectionData, 'data' => $sectionData])
                @break

            @case('about-standard')
                @include('partials.page-builder.about-standard', ['section' => $sectionData, 'data' => $sectionData])
                @break

            @case('testimonial-slider')
                @include('partials.page-builder.testimonial-slider', ['section' => $sectionData, 'data' => $sectionData])
                @break

            @case('faq-accordion')
                @include('partials.page-builder.faq-accordion', ['section' => $sectionData, 'data' => $sectionData])
                @break

            @case('contact-form')
                @include('partials.page-builder.contact-form', ['section' => $sectionData, 'data' => $sectionData])
                @break

            @case('features-grid')
                @include('partials.page-builder.features-grid', ['section' => $sectionData, 'data' => $sectionData])
                @break

            @case('team-grid')
                @include('partials.page-builder.team-grid', ['section' => $sectionData, 'data' => $sectionData])
                @break

            @case('text-block')
                @include('partials.page-builder.text-block', ['section' => $sectionData, 'data' => $sectionData])
                @break

            @case('image-text')
                @include('partials.page-builder.image-text', ['section' => $sectionData, 'data' => $sectionData])
                @break

            @case('gallery-grid')
                @include('partials.page-builder.gallery-grid', ['section' => $sectionData, 'data' => $sectionData])
                @break

            @case('spacer')
                @include('partials.page-builder.spacer', ['section' => $sectionData, 'data' => $sectionData])
                @break

            @case('divider')
                @include('partials.page-builder.divider', ['section' => $sectionData, 'data' => $sectionData])
                @break

            @default
                {{-- Try to include the partial if it exists --}}
                @if(view()->exists('partials.page-builder.' . $sectionType))
                    @include('partials.page-builder.' . $sectionType, ['section' => $sectionData, 'data' => $sectionData])
                @endif
        @endswitch
    @endif
@endforeach
@endsection
