@extends('layouts.department.department')

@section('title', $page_meta['title'] ?? $page_title ?? 'Department')

@section('content')

{{-- Render all sections from department template --}}
@foreach($sections as $section)
    @if($section['visible'] ?? true)
        @php
            $sectionType = $section['type'] ?? 'unknown';
            $sectionData = $section['data'] ?? [];
            $sectionStyles = $section['styles'] ?? [];

            // Build inline styles from section styles
            $inlineStyles = [];
            if (!empty($sectionStyles['background_color'])) {
                $inlineStyles[] = "background-color: {$sectionStyles['background_color']}";
            }
            if (!empty($sectionStyles['text_color'])) {
                $inlineStyles[] = "color: {$sectionStyles['text_color']}";
            }
            if (!empty($sectionStyles['padding_top'])) {
                $inlineStyles[] = "padding-top: {$sectionStyles['padding_top']}px";
            }
            if (!empty($sectionStyles['padding_bottom'])) {
                $inlineStyles[] = "padding-bottom: {$sectionStyles['padding_bottom']}px";
            }
            $styleAttr = !empty($inlineStyles) ? 'style="' . implode('; ', $inlineStyles) . '"' : '';
        @endphp

        <div class="section-wrapper section-{{ $sectionType }}" {!! $styleAttr !!}>
            @php
                // Try multiple view paths for section partials
                $viewPaths = [
                    "partials.page-builder.{$sectionType}",
                    "partials.home-sections.{$sectionType}",
                    "partials.about-section.{$sectionType}",
                    "partials.department.{$sectionType}",
                ];

                $viewFound = false;
                foreach ($viewPaths as $viewPath) {
                    if (view()->exists($viewPath)) {
                        $viewFound = true;
                        break;
                    }
                }
            @endphp

            @if($viewFound)
                @include($viewPath, [
                    'data' => $sectionData,
                    'section' => $section,
                    'department' => $department ?? []
                ])
            @else
                {{-- Fallback for unknown section types --}}
                <div class="container py-5">
                    <div class="alert alert-warning">
                        <strong>Section Type:</strong> {{ $sectionType }}<br>
                        <small>View not found. Please create view at: <code>partials/page-builder/{{ $sectionType }}.blade.php</code></small>
                    </div>
                </div>
            @endif
        </div>
    @endif
@endforeach

@endsection
