@props(['cycles'])
<nav aria-label="Fine ciclo" class="portal-actions" data-picker>
    @foreach($cycles as $row)
        <a href="#m{{ $row['month'] }}" @if($loop->last) aria-current="true" @endif>M{{ $row['month'] }}</a>
    @endforeach
</nav>
