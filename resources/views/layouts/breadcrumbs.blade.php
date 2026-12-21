@if(!empty($breadcrumbs))
    <nav class="breadcrumbs">
        @foreach($breadcrumbs as $label => $url)
            @if($loop->last || !$url)
                <span>{{ $label }}</span>
            @else
                <a href="{{ $url }}">{{ $label }}</a> /
            @endif
        @endforeach
    </nav>
@endif