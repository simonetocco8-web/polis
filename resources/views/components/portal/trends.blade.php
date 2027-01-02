@props(['bulletin'])
<section class="trends" @if($bulletin->status !== 'verified') data-example @endif data-trends="{{ json_encode($bulletin->cycles, JSON_THROW_ON_ERROR) }}">
    <div class="portal-row">
        <h2>Nova nel tempo</h2>
        <x-portal.status :bulletin="$bulletin" />
    </div>
    @if($bulletin->status !== 'verified')
        <p>Le tre curve sociali sono esempi inventati per mostrare come si leggono i grafici. I conti seguono l’esempio W06.</p>
    @endif
    <div hidden data-dashboard>
        <div class="scrub">
            <button type="button" class="pill" aria-label="Anno precedente" data-prev>←</button>
            <input type="range" min="0" step="1" aria-label="Anno simulato">
            <button type="button" class="pill" aria-label="Anno successivo" data-next>→</button>
            <output></output>
        </div>
        <div class="plots"></div>
        <p class="caption">Ogni punto chiude un anno simulato. Ogni grafico ha la propria scala. Le interruzioni indicano dati mancanti.</p>
    </div>
    <details>
        <summary>Consulta i valori della raccolta in tabella</summary>
        <div class="overflow-table" tabindex="0" role="region" aria-label="Serie annuali">
            <table>
                <thead><tr><th>Mese</th><th>Abitanti</th><th>Decessi per 1.000</th><th>Benessere / 100</th><th>Occupati</th><th>Saldo (UM)</th><th>Cassa (UM)</th><th>Debito (UM)</th></tr></thead>
                <tbody>
                    @foreach($bulletin->cycles as $row)
                        <tr><th>M{{ $row['month'] }}</th><td>{{ $row['population'] ?? 'n.d.' }}</td><td>{{ $row['mortality'] ?? 'n.d.' }}</td><td>{{ $row['wellbeing'] ?? 'n.d.' }}</td><td>{{ $row['employed'] ?? 'n.d.' }}</td><td>{{ number_format($row['balance_cent']/100, 2, ',', '.') }}</td><td>{{ number_format($row['cash_cent']/100, 2, ',', '.') }}</td><td>{{ number_format($row['debt_cent']/100, 2, ',', '.') }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </details>
</section>
