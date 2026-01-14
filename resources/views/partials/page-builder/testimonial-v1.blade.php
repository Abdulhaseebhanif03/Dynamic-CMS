{{-- Testimonial Section V1 - Page Builder Compatible --}}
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
                'text' => 'The program exceeded my expectations. The faculty\'s expertise and the practical approach to learning helped me advance my career significantly. I highly recommend this institution to anyone looking for quality education.',
                'rating' => 5,
                'avatar' => ''
            ],
            [
                'name' => 'Michael Chen',
                'designation' => 'Computer Science Student',
                'text' => 'Outstanding curriculum and excellent support from professors. The hands-on projects and industry connections provided through this program have been invaluable for my professional development.',
                'rating' => 5,
                'avatar' => ''
            ],
            [
                'name' => 'Emily Rodriguez',
                'designation' => 'Business Administration Alumni',
                'text' => 'This university transformed my career path. The flexible learning options and dedicated mentorship made it possible to balance my studies with work. I couldn\'t be happier with my decision to enroll here.',
                'rating' => 5,
                'avatar' => ''
            ]
        ];
    }
@endphp

<section class="td_testimonial td_style_1">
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
            <div class="td_slider td_style_1 td_type_1">
                <div class="td_slider_container" data-autoplay="0" data-loop="1" data-speed="600" data-center="0" data-slides-per-view="1">
                    <div class="td_slider_wrapper">
                        @foreach($testimonials as $testimonial)
                            <div class="td_slide">
                                <div class="td_testimonial_card td_style_1">
                                    @if(!empty($testimonial['avatar']))
                                        <div class="td_testimonial_card_img">
                                            <img src="{{ asset($testimonial['avatar']) }}" alt="{{ $testimonial['name'] ?? 'Testimonial' }}">
                                        </div>
                                    @endif

                                    <div class="td_testimonial_card_text">
                                        @if(!empty($testimonial['text']))
                                            <p class="td_fs_20 td_mb_20">
                                                "{{ $testimonial['text'] }}"
                                            </p>
                                        @endif

                                        @if(!empty($testimonial['name']))
                                            <h3 class="td_fs_24 td_semibold td_mb_5">
                                                {{ $testimonial['name'] }}
                                            </h3>
                                        @endif

                                        @if(!empty($testimonial['designation']))
                                            <p class="td_fs_16 td_opacity_7">
                                                {{ $testimonial['designation'] }}
                                            </p>
                                        @endif

                                        @if(!empty($testimonial['rating']))
                                            <div class="td_rating">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fa-solid fa-star {{ $i <= $testimonial['rating'] ? 'active' : '' }}"></i>
                                                @endfor
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="td_pagination td_style_1"></div>
            </div>
        @else
            <p class="text-center td_opacity_7">No testimonials yet. Add some in the page builder!</p>
        @endif
    </div>
</section>
