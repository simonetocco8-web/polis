@props(['row', 'society' => false])
<dl class="highlights">
    @foreach(['balance_cent' => 'Saldo dei 12 mesi', 'cash_cent' => 'Cassa finale', 'debt_cent' => 'Debito finale'] as $key => $name)
        <div><dt>{{ $name }}</dt><dd>{{ App\Portal\Bulletin::money($row[$key]) }}</dd></div>
    @endforeach
    @if($society)
        @foreach(['population' => 'Abitanti', 'employed' => 'Occupati', 'unemployed' => 'Disoccupati'] as $key => $name)
            <div><dt>{{ $name }}</dt><dd>{{ $row[$key] === null ? 'n.d.' : number_format($row[$key], 0, ',', '.') }}</dd></div>
        @endforeach
    @endif
</dl>
