@php
    // Handle both old format ($departments) and new format (section data)
    $sectionData = isset($departments['data']) ? $departments['data'] : (isset($section['data']) ? $section['data'] : $departments);

    // Get dynamic departments from API
    $departmentService = app(\App\Services\DepartmentSyncService::class);
    $allDepartments = $departmentService->getVisibleDepartments();

    // Determine which departments to display
    $displayMode = $sectionData['display_mode'] ?? 'auto';
    $departmentCount = (int) ($sectionData['department_count'] ?? 4);
    $selectedEndpoints = $sectionData['selected_departments'] ?? [];

    // Build items array for display
    $items = [];

    if ($displayMode === 'manual' && !empty($selectedEndpoints)) {
        // Manual mode: Show only selected departments
        foreach ($allDepartments as $dept) {
            if (in_array($dept['endpoint'], $selectedEndpoints)) {
                $items[] = [
                    'title' => $dept['school_name'],
                    'url' => '/' . $dept['endpoint'],
                    'icon' => $dept['icon'] ?? 'icon-1'  // Default icon if not set
                ];
            }
            if (count($items) >= $departmentCount) break;
        }
    } else {
        // Auto mode: Show first N departments
        $count = 0;
        foreach ($allDepartments as $dept) {
            $items[] = [
                'title' => $dept['school_name'],
                'url' => '/' . $dept['endpoint'],
                'icon' => $dept['icon'] ?? 'icon-' . (($count % 4) + 1)  // Cycle through icon-1 to icon-4
            ];
            $count++;
            if ($count >= $departmentCount) break;
        }
    }
@endphp

<section>
  <div class="td_height_112 td_height_lg_75"></div>
  <div class="container">
    <div class="td_section_heading td_style_1 text-center wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.2s">
      <p class="td_section_subtitle_up td_fs_18 td_semibold td_spacing_1 td_mb_10 text-uppercase td_accent_color">
        {{ $sectionData['subtitle'] ?? 'DEPARTMENTS' }}
      </p>
      <h2 class="td_section_title td_fs_48 mb-0">
        {{ $sectionData['title'] ?? 'Popular Departments' }}
      </h2>
      <p class="td_section_subtitle td_fs_18 mb-0">
        {!! $sectionData['description'] ?? 'Explore our diverse range of academic departments' !!}
      </p>
    </div>

    <div class="td_height_50 td_height_lg_50"></div>

    <div class="td_iconbox_1_wrap">
      @foreach($items as $index => $item)
      <div class="td_iconbox td_style_1 text-center wow fadeInUp" data-wow-duration="1s" data-wow-delay="{{ 0.2 + ($index * 0.1) }}s">
        <div class="td_iconbox_icon td_accent_color td_mb_10">
          @if(view()->exists('svg.about.department.' . $item['icon']))
            @include('svg.about.department.' . $item['icon'])
          @elseif(view()->exists('svg.home-v1.department.' . $item['icon']))
            @include('svg.home-v1.department.' . $item['icon'])
          @else
            {{-- Fallback SVG icon --}}
            <svg width="80" height="80" viewBox="0 0 80 80" fill="currentColor">
              <rect x="20" y="20" width="40" height="40" rx="4"/>
            </svg>
          @endif
        </div>
        <h3 class="td_iconbox_title mb-0 td_medium td_fs_36">
          <a href="{{ $item['url'] }}" style="color: inherit; text-decoration: none;">
            {{ $item['title'] }}
          </a>
        </h3>
      </div>
      @endforeach
    </div>
  </div>
  <div class="td_height_120 td_height_lg_80"></div>
</section>
