{{-- Program Curriculum Section --}}
@php
    $title = $content['title'] ?? 'Course Curriculum by Modules';
    $subtitle = $content['subtitle'] ?? 'Explore our comprehensive curriculum designed to provide you with industry-relevant skills and knowledge.';
    $emptyMessage = $content['empty_message'] ?? 'Curriculum information is not available at this time.';
    $emptyCta = $content['empty_cta'] ?? 'Please contact admissions for detailed course information.';
    $showModuleNumbers = $settings['show_module_numbers'] ?? true;
    $collapsible = $settings['collapsible_courses'] ?? true;
    $showDetailModal = $settings['show_course_details_modal'] ?? true;
    $sectionId = $section['id'] ?? 'curriculum';
    $isFirst = isset($firstTabId) && $firstTabId === $sectionId;
@endphp

<div class="tab-pane fade {{ $isFirst ? 'show active' : '' }}" id="{{ $sectionId }}" role="tabpanel">
    @if(!empty($program['courses']))
    <div class="content-card-enhanced bg-white rounded-4 shadow-sm p-5 mb-4">
        <h2 class="h3 mb-4 fw-bold td_heading_color" style="border-bottom: 3px solid var(--accent-color, #667eea); display: inline-block; padding-bottom: 10px;">
            <i class="fas fa-book-open td_accent_color me-2"></i>{{ $title }}
        </h2>
        <p class="text-muted mb-5">{{ $subtitle }}</p>

        @php
            $moduleCounter = 1;
        @endphp

        @foreach($program['courses'] as $courseGroup)
            {{-- Module Card --}}
            <div class="module-section mb-5">
                <div class="module-header p-4 rounded-4 mb-3" style="background: var(--gradient-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));">
                    <div class="d-flex align-items-center text-white">
                        @if($showModuleNumbers)
                        <div class="module-number me-4" style="font-size: 3rem; font-weight: 700; opacity: 0.5;">
                            {{ str_pad($moduleCounter, 2, '0', STR_PAD_LEFT) }}
                        </div>
                        @endif
                        <div>
                            <h3 class="h4 mb-1 fw-bold">Module {{ $moduleCounter }}: {{ $courseGroup['courseType'] ?? 'Core' }} Courses</h3>
                            <p class="mb-0 small" style="opacity: 0.9;">
                                {{ count($courseGroup['courses'] ?? []) }} courses in this module
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Courses in Module --}}
                <div class="module-courses">
                    @foreach($courseGroup['courses'] ?? [] as $course)
                    <div class="course-item mb-3 border border-2 rounded-4 overflow-hidden hover-lift" style="transition: all 0.3s ease;">
                        <div class="course-header p-4" style="background: #f8f9fa; cursor: pointer;"
                             @if($collapsible)
                             data-bs-toggle="collapse" data-bs-target="#course-{{ $loop->parent->index }}-{{ $loop->index }}"
                             @endif
                        >
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center flex-grow-1">
                                    <span class="badge td_accent_bg me-3 px-3 py-2" style="font-size: 0.85rem; font-weight: 600;">
                                        {{ $course['courseCode'] ?? 'CODE' }}
                                    </span>
                                    <div>
                                        <h5 class="mb-1 fw-bold td_heading_color">{{ $course['courseName'] ?? 'Course Name' }}</h5>
                                        @if(!empty($course['courseTwoLiner']))
                                        <p class="mb-0 small text-muted">{{ Str::limit($course['courseTwoLiner'], 100) }}</p>
                                        @endif
                                    </div>
                                </div>
                                @if($collapsible)
                                <i class="fas fa-chevron-down td_accent_color" style="font-size: 1.2rem;"></i>
                                @endif
                            </div>
                        </div>

                        @if($collapsible)
                        <div id="course-{{ $loop->parent->index }}-{{ $loop->index }}" class="collapse">
                            <div class="course-body p-4 bg-white">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h6 class="fw-bold mb-3 td_accent_color">
                                            <i class="fas fa-info-circle me-2"></i>Course Overview
                                        </h6>
                                        <p class="text-muted" style="line-height: 1.8;">
                                            {{ $course['courseTwoLiner'] ?? 'No description available for this course.' }}
                                        </p>

                                        @if($showDetailModal && !empty($course['courseDetail']))
                                        <div class="mt-4">
                                            <button class="btn btn-outline-primary btn-sm rounded-pill px-4" type="button" data-bs-toggle="modal" data-bs-target="#courseDetailModal-{{ $loop->parent->index }}-{{ $loop->index }}">
                                                <i class="fas fa-file-alt me-2"></i>View Detailed Syllabus
                                            </button>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>

            @php
                $moduleCounter++;
            @endphp
        @endforeach
    </div>
    @else
    <div class="content-card-enhanced bg-white rounded-4 shadow-sm p-5 text-center">
        <i class="fas fa-book text-muted mb-3" style="font-size: 4rem; opacity: 0.3;"></i>
        <h4 class="text-muted">{{ $emptyMessage }}</h4>
        <p class="text-muted">{{ $emptyCta }}</p>
    </div>
    @endif
</div>
