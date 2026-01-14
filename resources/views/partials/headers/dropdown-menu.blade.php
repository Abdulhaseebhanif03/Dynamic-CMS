{{--
  Reusable Dropdown Menu Component
  Handles single column (≤6 items) and two columns (>6 items)

  Usage: @include('partials.headers.dropdown-menu', ['item' => $menuItem])
--}}

@php
    $children = $item['children'] ?? [];
    $childCount = count($children);
    $useTwoColumns = $childCount > 6;

    // Split into two columns if needed
    if ($useTwoColumns) {
        $halfCount = (int) ceil($childCount / 2);
        $column1 = array_slice($children, 0, $halfCount);
        $column2 = array_slice($children, $halfCount);
    }
@endphp

<li class="menu-item-has-children {{ $useTwoColumns ? 'td_mega_menu' : '' }}">
    <a href="{{ $item['url'] ?? '#' }}">{{ $item['label'] ?? '' }}</a>

    @if($useTwoColumns)
        {{-- Two Column Layout for 7+ items --}}
        <ul class="td_mega_wrapper td_two_columns">
            <li class="menu-item-has-children">
                <ul>
                    @foreach($column1 as $child)
                        <li>
                            <a href="{{ $child['url'] ?? '#' }}">{{ $child['label'] ?? '' }}</a>
                        </li>
                    @endforeach
                </ul>
            </li>
            <li class="menu-item-has-children">
                <ul>
                    @foreach($column2 as $child)
                        <li>
                            <a href="{{ $child['url'] ?? '#' }}">{{ $child['label'] ?? '' }}</a>
                        </li>
                    @endforeach
                </ul>
            </li>
        </ul>
    @else
        {{-- Single Column Layout for ≤6 items --}}
        <ul>
            @foreach($children as $child)
                <li>
                    <a href="{{ $child['url'] ?? '#' }}">{{ $child['label'] ?? '' }}</a>
                </li>
            @endforeach
        </ul>
    @endif
</li>
