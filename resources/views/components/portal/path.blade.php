@props(['label', 'title', 'url', 'action'])
<article class="paper">
    <p class="kicker">{{ $label }}</p>
    <h3>{{ $title }}</h3>
    <p>{{ $slot }}</p>
    <a href="{{ $url }}">{{ $action }} @include('partials.arrow')</a>
</article>
