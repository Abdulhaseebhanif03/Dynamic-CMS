{{--
  Page Builder wrapper for department section
  This allows department-listing sections to work in custom pages
--}}

@include('partials.about-section.department', [
    'departments' => ['data' => $data ?? []],
    'section' => ['data' => $data ?? []]
])
