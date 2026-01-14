<header class="td_site_header td_style_1 td_type_3 td_sticky_header td_medium td_heading_color">
  <div class="td_main_header">
    <div class="container">
      <div class="td_main_header_in">

        {{-- LEFT --}}
        <div class="td_main_header_left">
            <a class="td_site_branding" href="{{ url('/') }}">
            <img src="{{ asset(!empty($logos['header']['v1']) ? $logos['header']['v1'] : ($logos['header']['default'] ?? '')) }}" alt="Logo">
          </a>

          @if(!empty($header['socials']))
          <div class="td_header_social_btns">
            @foreach($header['socials'] as $social)
              <a href="{{ $social['url'] ?? '#' }}" class="td_center">
                <i class="{{ $social['icon'] ?? '' }}"></i>
              </a>
            @endforeach
          </div>
          @endif
        </div>

        {{-- CENTER --}}
        <div class="td_main_header_center">
          <nav class="td_nav">
            <div class="td_nav_list_wrap">
              <div class="td_nav_list_wrap_in">

                @php
                  // Use single menu variable and split it for left/right layout
                  $menuItems = $header['menu'] ?? [];
                  $totalItems = count($menuItems);
                  $splitPoint = (int) ceil($totalItems / 2);
                  $leftMenu = array_slice($menuItems, 0, $splitPoint);
                  $rightMenu = array_slice($menuItems, $splitPoint);
                @endphp

                {{-- LEFT MENU --}}
                <ul class="td_nav_list">
                  @foreach($leftMenu as $item)
                    @php
                      $childCount = count($item['children'] ?? []);
                      $useTwoColumns = $childCount > 6;
                    @endphp
                    <li class="{{ !empty($item['children']) ? 'menu-item-has-children' : '' }} {{ $useTwoColumns ? 'td_mega_menu' : '' }}">
                      <a href="{{ $item['url'] ?? '#' }}">{{ $item['label'] ?? '' }}</a>
                      @if(!empty($item['children']))
                        @if($useTwoColumns)
                          {{-- Two Column Layout for 7+ items --}}
                          @php
                            $halfCount = (int) ceil($childCount / 2);
                            $column1 = array_slice($item['children'], 0, $halfCount);
                            $column2 = array_slice($item['children'], $halfCount);
                          @endphp
                          <ul class="td_mega_wrapper td_two_columns">
                            <li class="menu-item-has-children">
                              <ul>
                                @foreach($column1 as $child)
                                  <li><a href="{{ $child['url'] ?? '#' }}">{{ $child['label'] ?? '' }}</a></li>
                                @endforeach
                              </ul>
                            </li>
                            <li class="menu-item-has-children">
                              <ul>
                                @foreach($column2 as $child)
                                  <li><a href="{{ $child['url'] ?? '#' }}">{{ $child['label'] ?? '' }}</a></li>
                                @endforeach
                              </ul>
                            </li>
                          </ul>
                        @else
                          {{-- Single Column Layout for ≤6 items --}}
                          <ul>
                            @foreach($item['children'] as $child)
                              <li class="{{ !empty($child['children']) ? 'menu-item-has-children' : '' }}">
                                <a href="{{ $child['url'] ?? '#' }}">{{ $child['label'] ?? '' }}</a>
                                @if(!empty($child['children']))
                                  <ul>
                                    @foreach($child['children'] as $grandchild)
                                      <li>
                                        <a href="{{ $grandchild['url'] ?? '#' }}">{{ $grandchild['label'] ?? '' }}</a>
                                      </li>
                                    @endforeach
                                  </ul>
                                @endif
                              </li>
                            @endforeach
                          </ul>
                        @endif
                      @endif
                    </li>
                  @endforeach
                </ul>

                {{-- CENTER LOGO --}}
               <a class="td_site_branding" href="{{ url('/home') }}">
              <img src="{{ asset(!empty($logos['header']['v1']) ? $logos['header']['v1'] : ($logos['header']['default'] ?? '')) }}" alt="Logo">
            </a>

                {{-- RIGHT MENU --}}
                <ul class="td_nav_list">
                  @foreach($rightMenu as $item)
                    @php
                      $childCount = count($item['children'] ?? []);
                      $useTwoColumns = $childCount > 6;
                    @endphp
                    <li class="{{ !empty($item['children']) ? 'menu-item-has-children' : '' }} {{ $useTwoColumns ? 'td_mega_menu' : '' }}">
                      <a href="{{ $item['url'] ?? '#' }}">{{ $item['label'] ?? '' }}</a>
                      @if(!empty($item['children']))
                        @if($useTwoColumns)
                          {{-- Two Column Layout for 7+ items --}}
                          @php
                            $halfCount = (int) ceil($childCount / 2);
                            $column1 = array_slice($item['children'], 0, $halfCount);
                            $column2 = array_slice($item['children'], $halfCount);
                          @endphp
                          <ul class="td_mega_wrapper td_two_columns">
                            <li class="menu-item-has-children">
                              <ul>
                                @foreach($column1 as $child)
                                  <li><a href="{{ $child['url'] ?? '#' }}">{{ $child['label'] ?? '' }}</a></li>
                                @endforeach
                              </ul>
                            </li>
                            <li class="menu-item-has-children">
                              <ul>
                                @foreach($column2 as $child)
                                  <li><a href="{{ $child['url'] ?? '#' }}">{{ $child['label'] ?? '' }}</a></li>
                                @endforeach
                              </ul>
                            </li>
                          </ul>
                        @else
                          {{-- Single Column Layout for ≤6 items --}}
                          <ul>
                            @foreach($item['children'] as $child)
                              <li class="{{ !empty($child['children']) ? 'menu-item-has-children' : '' }}">
                                <a href="{{ $child['url'] ?? '#' }}">{{ $child['label'] ?? '' }}</a>
                                @if(!empty($child['children']))
                                  <ul>
                                    @foreach($child['children'] as $grandchild)
                                      <li>
                                        <a href="{{ $grandchild['url'] ?? '#' }}">{{ $grandchild['label'] ?? '' }}</a>
                                      </li>
                                    @endforeach
                                  </ul>
                                @endif
                              </li>
                            @endforeach
                          </ul>
                        @endif
                      @endif
                    </li>
                  @endforeach
                </ul>

              </div>
            </div>
          </nav>
        </div>

        {{-- RIGHT --}}
        <div class="td_main_header_right">

          {{-- CTA BUTTON --}}
          @if(!empty($header['cta_button']))
          <a href="{{ $header['cta_button']['url'] ?? '/students-registrations' }}"
             class="td_btn td_style_1 td_radius_30 td_medium">
            <span class="td_btn_in td_white_color td_accent_bg">
              <span>{{ $header['cta_button']['label'] ?? 'Apply Now' }}</span>
            </span>
          </a>
          @endif

          {{-- HAMBURGER --}}
          <button class="td_hamburger_btn"></button>
        </div>

      </div>
    </div>
  </div>
</header>

{{-- SIDE HEADER --}}
@include('partials.headers.side-header')
