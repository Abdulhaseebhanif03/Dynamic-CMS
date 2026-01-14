{{-- SIDE HEADER OVERLAY (must be outside for proper z-index) --}}
<div class="td_side_header_overlay"></div>

{{-- SIDE HEADER (Mobile Navigation Panel) --}}
<div class="td_side_header">
  <button class="td_close"></button>

  <div class="td_side_header_in">
    <a class="td_site_branding" href="{{ url('/') }}">
      <img src="{{ asset($logos['header']['default'] ?? '') }}" alt="Logo">
    </a>

    {{-- Mobile Navigation Menu --}}
    <nav class="td_side_nav">
      <ul class="td_side_nav_list">
        @foreach($header['menu'] ?? [] as $item)
          <li class="{{ !empty($item['children']) ? 'menu-item-has-children' : '' }}">
            <a href="{{ $item['url'] ?? '#' }}">{{ $item['label'] ?? '' }}</a>
            @if(!empty($item['children']))
              <span class="td_munu_dropdown_toggle"><span></span></span>
              <ul>
                @foreach($item['children'] as $child)
                  <li>
                    <a href="{{ $child['url'] ?? '#' }}">{{ $child['label'] ?? '' }}</a>
                  </li>
                @endforeach
              </ul>
            @endif
          </li>
        @endforeach
      </ul>
    </nav>

    @if(!empty($header['side']['heading']))
    <div class="td_side_header_box">
      <h2 class="td_side_header_heading">
        {!! $header['side']['heading'] !!}
      </h2>
    </div>
    @endif

    @if(!empty($header['side']['contact']))
    <div class="td_side_header_box">
      <h3 class="td_side_header_title td_heading_color">
        {{ $header['side']['contact']['title'] ?? 'Contact Us' }}
      </h3>
      <ul class="td_side_header_contact_info td_mp_0">
        @if(!empty($header['side']['contact']['phone']))
        <li>
          <i class="fa-solid fa-phone"></i>
          <a href="{{ $header['side']['contact']['phone_link'] ?? '#' }}">
            {{ $header['side']['contact']['phone'] }}
          </a>
        </li>
        @endif
        @if(!empty($header['side']['contact']['email']))
        <li>
          <i class="fa-solid fa-envelope"></i>
          <a href="mailto:{{ $header['side']['contact']['email'] }}">
            {{ $header['side']['contact']['email'] }}
          </a>
        </li>
        @endif
        @if(!empty($header['side']['contact']['address']))
        <li>
          <i class="fa-solid fa-location-dot"></i>
          {!! $header['side']['contact']['address'] !!}
        </li>
        @endif
      </ul>
    </div>
    @endif

    @if(!empty($header['side']['subscribe']))
    <div class="td_side_header_box">
      <h3 class="td_side_header_title td_heading_color">
        {{ $header['side']['subscribe']['title'] ?? 'Subscribe' }}
      </h3>
      <form action="{{ $header['side']['subscribe']['action'] ?? '#' }}" class="td_newsletter_form">
        <input
          type="email"
          class="td_newsletter_input"
          placeholder="{{ $header['side']['subscribe']['placeholder'] ?? 'Email address' }}"
        >
        <button type="submit" class="td_btn td_style_1 td_radius_30 td_medium">
          <span class="td_btn_in td_white_color td_accent_bg">
            <span>{{ $header['side']['subscribe']['button'] ?? 'Subscribe' }}</span>
          </span>
        </button>
      </form>
    </div>
    @endif

    @if(!empty($header['side']['social']['links']))
    <div class="td_side_header_box">
      <h3 class="td_side_header_title td_heading_color">
        {{ $header['side']['social']['title'] ?? 'Follow Us' }}
      </h3>
      <div class="td_social_btns td_style_1 td_heading_color">
        @foreach($header['side']['social']['links'] as $social)
          <a href="{{ $social['url'] ?? '#' }}" class="td_center">
            <i class="{{ $social['icon'] ?? '' }}"></i>
          </a>
        @endforeach
      </div>
    </div>
    @endif

  </div>
</div>
