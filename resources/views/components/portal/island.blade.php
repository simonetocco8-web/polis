<div class="island">
    <img src="/brand/city.svg" alt="Mappa illustrativa di Nova, un’isola con quattro edifici da esplorare" width="960" height="720">
    <img class="evening" src="/brand/city-night.svg" alt="" width="960" height="720">
    <svg class="traffic" viewBox="0 0 960 720" aria-hidden="true">
        <defs>
            <g id="boat">
                <path d="M-31 6h-25m11 5h-32m86 6h-23" stroke="#e5f7df" opacity=".7" stroke-width="2.4"/>
                <path d="M-25 0H25L14 10H-13Z" fill="#ae4933"/>
                <path d="M0 -46V-3H-20ZM4 -35V-3H20Z" fill="#fff4cc"/>
                <path d="M4 -35v10l6 -1Z" fill="#ef7756"/>
                <path d="M1 -48V0" stroke="#384c4a" stroke-width="1.6"/>
            </g>
            <g id="bus">
                <rect x="-13" y="-10" width="27" height="10" rx="2" fill="currentColor"/>
                <rect x="-11" y="-12" width="22" height="7" rx="2" fill="#204954"/>
                <rect x="-12" y="-14" width="23" height="3" rx="1" fill="#fff1d2"/>
                <circle cx="-8" r="2.6" fill="#142f37"/><circle cx="9" r="2.6" fill="#142f37"/>
            </g>
        </defs>
        <g class="ferry moving"><use href="#boat"/></g>
        <g class="returning moving"><use href="#boat" transform="scale(-.8 .8)"/></g>
        <g class="sail moving"><use href="#boat" x="131" y="518"/><use href="#boat" x="838" y="532"/></g>
        <g class="bus moving"><use href="#bus" transform="skewY(27.65)" color="#df5634"/></g>
        <g class="bus uphill moving"><use href="#bus" transform="skewY(-27.65)" color="#f3be3d"/></g>
    </svg>
    @foreach(['tesoro' => 'Tesoro', 'osservatorio' => 'Osservatorio', 'municipio' => 'Municipio', 'redazione' => 'Redazione'] as $spot => $name)
        <a class="pin {{ $spot }}" href="#{{ $spot }}" data-spot="{{ $spot }}" @if($loop->first) aria-current="true" @endif>{{ $name }}</a>
    @endforeach
</div>
