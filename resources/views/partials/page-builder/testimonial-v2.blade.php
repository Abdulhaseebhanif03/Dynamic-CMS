{{-- Testimonial Section V2 - Page Builder Compatible --}}
@php
    $data = $section ?? $data ?? [];
    $subtitle = $data['subtitle'] ?? 'SUCCESS STORIES';
    $title = $data['title'] ?? 'What Our Students Say';
    $testimonials = $data['items'] ?? [];

    // Add default sample testimonials if none exist
    if (empty($testimonials)) {
        $testimonials = [
            [
                'name' => 'Sarah Johnson',
                'designation' => 'MBA Graduate, Class of 2023',
                'text' => 'The program exceeded my expectations. The faculty\'s expertise and the practical approach to learning helped me advance my career significantly.',
                'rating' => 5,
                'avatar' => ''
            ],
            [
                'name' => 'Michael Chen',
                'designation' => 'Computer Science Student',
                'text' => 'Outstanding curriculum and excellent support from professors. The hands-on projects have been invaluable for my professional development.',
                'rating' => 5,
                'avatar' => ''
            ],
            [
                'name' => 'Emily Rodriguez',
                'designation' => 'Business Administration Alumni',
                'text' => 'This university transformed my career path. The flexible learning options made it possible to balance studies with work.',
                'rating' => 5,
                'avatar' => ''
            ]
        ];
    }
@endphp

<section class="td_testimonial td_style_2">
    <div class="container">
        @if($subtitle || $title)
            <div class="td_section_heading td_style_1 text-center">
                @if($subtitle)
                    <p class="td_section_subtitle_up td_fs_18 td_semibold td_spacing_1 td_mb_10">
                        {{ $subtitle }}
                    </p>
                @endif

                @if($title)
                    <h2 class="td_section_title td_fs_48 mb-0">
                        {!! $title !!}
                    </h2>
                @endif
            </div>
            <div class="td_height_50"></div>
        @endif

        @if(count($testimonials) > 0)
            <div class="row td_gap_y_30">
                @foreach($testimonials as $testimonial)
                    <div class="col-lg-4">
                        <div class="td_testimonial_card td_style_2">
                            @if(!empty($testimonial['rating']))
                                <div class="td_rating td_mb_15">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa-solid fa-star {{ $i <= $testimonial['rating'] ? 'active' : '' }}"></i>
                                    @endfor
                                </div>
                            @endif

                            @if(!empty($testimonial['text']))
                                <p class="td_fs_16 td_mb_20 td_opacity_8">
                                    "{{ $testimonial['text'] }}"
                                </p>
                            @endif

                            <div class="td_testimonial_meta">
                                @if(!empty($testimonial['avatar']))
                                    <div class="td_testimonial_avatar">
                                        <img src="{{ asset($testimonial['avatar']) }}" alt="{{ $testimonial['name'] ?? 'Testimonial' }}">
                                    </div>
                                @endif

                                <div>
                                    @if(!empty($testimonial['name']))
                                        <h3 class="td_fs_18 td_semibold td_mb_2">
                                            {{ $testimonial['name'] }}
                                        </h3>
                                    @endif

                                    @if(!empty($testimonial['designation']))
                                        <p class="td_fs_14 td_opacity_7 mb-0">
                                            {{ $testimonial['designation'] }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center td_opacity_7">No testimonials yet. Add some in the page builder!</p>
        @endif
    </div>
</section>
