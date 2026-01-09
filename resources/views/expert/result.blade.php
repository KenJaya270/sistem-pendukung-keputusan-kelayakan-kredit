<h2>Hasil Evaluasi Kelayakan</h2>

<h3>Fakta Awal</h3>
<pre>{{ print_r($facts, true) }}</pre>

<h3>Fakta Akhir (Setelah Inferensi)</h3>
<pre>{{ print_r($result, true) }}</pre>

@if(isset($result['kelayakan']))
    <h2>Status Kelayakan Kredit</h2>

    <h3>
        {{ strtoupper(str_replace('_', ' ', $result['kelayakan'])) }}
    </h3>

    @if(isset($result['confidence']))
        <p>
            <strong>Tingkat Keyakinan:</strong>
            {{ $result['confidence'] * 100 }}%
        </p>
    @endif

    @if(isset($result['analysis']) && count($result['analysis']) > 0)
        <h3>Alasan Penilaian:</h3>
        <ul>
            @foreach($result['analysis'] as $reason)
                <li>{{ $reason }}</li>
            @endforeach
        </ul>
    @endif
@endif
        