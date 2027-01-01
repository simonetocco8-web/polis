<svg class="coast" viewBox="0 0 610 510" role="img" aria-label="Illustrazione di una città immaginaria sul mare fra colline e cipressi">
<defs><clipPath id="arc"><path d="M5 510V307a303 303 0 0 1 606 0v203Z"/></clipPath><linearGradient id="sky" x2="0" y2="1"><stop stop-color="#83cec2"/><stop offset="1" stop-color="#ffe2a8"/></linearGradient>
<g id="casa"><path fill="var(--wall, #ffeac0)" d="M0 0L18 -13L35 0V39H0Z"/><path fill="var(--shadow, #d89e71)" d="M35 0L62 -8V31L35 39Z"/><path fill="var(--roof, #c9583b)" d="M18 -13L45 -20L64 -8L35 1Z"/><path stroke="var(--window, #265657)" stroke-width="5" d="M9 7v7m16 -7v7M9 21v7m16 -7v7m18 -23v7m10 -10v7m-10 10v7m10 -10v7"/><path fill="#754538" d="M14 39V28a4 4 0 0 1 8 0v11Z"/></g>
<g id="tree"><path stroke="#143f40" stroke-width="3" d="M0 0v-24"/><path d="M0 -63Q-17 -4 0 -7Q17 -4 0 -63" fill="#126056"/><path d="M0 -63V-7Q17 -4 0 -63" fill="#0c4545"/></g></defs>
<g clip-path="url(#arc)"><path fill="url(#sky)" d="M0 0h610v510H0Z"/><circle class="sun" cx="385" cy="147" r="85" fill="#ffda86"/><g class="stars" fill="#ffffcd">
    <circle cx="109" cy="146" r="2"/><circle cx="178" cy="98" r="3"/><circle cx="313" cy="38" r="2"/>
    <circle cx="242" cy="127" r="2"/><circle cx="303" cy="164" r="3"/><circle cx="474" cy="98" r="2"/>
    <circle cx="132" cy="168" r="2"/><circle cx="251" cy="42" r="2"/><circle cx="512" cy="148" r="3"/>
</g>
<g class="clouds" stroke="#fff5ce" stroke-width="5" stroke-linecap="round"><path d="M121 126h139m-69 -12h49m225 2h115M86 183h102m230 12h134"/></g>
<g class="hills"><path fill="#659d91" d="M0 160L115 225L201 167L280 222L365 192L459 238L590 120L620 379H0Z"/><path fill="#397f74" d="M0 191Q183 197 366 350L660 165V470H0Z"/><path fill="#89ad74" d="M0 336Q164 178 340 297T630 215V460H0Z"/>
</g><g id="village">
    @for ($j = 0; $j < 4; $j++)
        @for ($i = 0; $i < 11; $i++)
            @continue($j === 0 && $i % 3 === 0)
            <use href="#{{ ($i + 2 * $j) % 5 === 0 ? 'tree' : 'casa' }}"
                 transform="translate({{ $i * 65 - 30 + ($j % 2) * 29 }} {{ round(242 + $j * 35 + sin($i * .9) * 15 - (in_array($i, [4, 5]) ? 20 : 0)) }}) scale({{ .68 + $j * .14 }})"/>
        @endfor
    @endfor
    <path fill="#ffe2aa" d="M250 353V207h34v146Z"/><path fill="#d68c57" d="M284 207l13 -6v142l-13 10Z"/><path fill="#ba4831" d="M244 208l32 -42 26 35 -17 7Z"/><circle cx="267" cy="233" r="11" fill="#164948"/><path stroke="white" fill="none" d="M267 225v8l6 3"/><use href="#casa" transform="translate(233 328) scale(1.45)"/><use href="#tree" transform="translate(217 388) scale(1.7)"/><use href="#tree" transform="translate(336 392) scale(1.5)"/></g>
<g class="sea"><path d="M0 381Q153 431 299 389T630 372V520H0" fill="#edd39c"/><path d="M0 391Q153 441 299 399T630 382V520H0" fill="#38958d"/><path d="M0 425Q153 472 305 431T630 406V520H0" fill="#237976"/>
</g><path class="ripples moving" stroke="#99d4be" stroke-width="3" d="M54 438h54m48 28h152m-56 -27h58m73 -20h65m40 -15h76m-141 62h113m-264 20h103"/><g class="sail moving"><path fill="#fff1cb" d="M387 384v61h-38Zm5 17v44h22Z"/><path fill="#b44936" d="M342 449h78l-12 9h-55Z"/>
</g><g class="gulls moving" stroke="#205757" fill="none" stroke-width="3"><path d="M280 100q11 -2 17 7q3 -10 16 -11M335 121q10 -2 14 6q4 -9 14 -9M249 69q10 -2 14 6q4 -9 14 -9"/></g></g></svg>
