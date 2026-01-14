@extends('layouts.department.department')

@section('title', 'Department')

@section('content')

  @sectionVisible($hero ?? [])
    @include('partials.department.hero')
  @endif

  @sectionVisible($featured_programs ?? [])
    @include('partials.department.featured-section', ['featured_section' => $featured_programs ?? []])
  @endif

  @sectionVisible($about ?? [])
    @include('partials.department.about-section', ['about_section' => $about ?? []])
  @endif

  @sectionVisible($stats ?? [])
    @include('partials.department.stats')
  @endif

  @sectionVisible($ranking ?? [])
    @include('partials.department.ranking')
  @endif

  @sectionVisible($unlock ?? [])
    @include('partials.department.unlock')
  @endif

@endsection
