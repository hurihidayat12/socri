@extends('layouts.sentinel')

@section('content')

@php
    $attributes = $data['data']['attributes'] ?? [];
    $stats = $attributes['last_analysis_stats'] ?? [];

    $malicious = $stats['malicious'] ?? 0;
    $harmless = $stats['harmless'] ?? 0;
    $suspicious = $stats['suspicious'] ?? 0;
    $undetected = $stats['undetected'] ?? 0;

    $total = $malicious + $harmless + $suspicious + $undetected;
    $score = $total > 0 ? round(($malicious / $total) * 100) : 0;

    // Threat Classification
    if ($malicious == 0) {
        $level = "SAFE";
        $color = "success";
    } elseif ($malicious <= 3) {
        $level = "LOW RISK";
        $color = "warning";
    } else {
        $level = "HIGH RISK";
        $color = "danger";
    }
@endphp


<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">🔍 Scan Result</h3>
        <small class="text-muted">
            Target: {{ $data['data']['id'] ?? '-' }}
        </small>
    </div>

    <div>
        <span class="badge bg-{{ $color }} fs-6 p-2">
            {{ $level }}
        </span>
        <a href="/soc" class="btn btn-secondary ms-2">
            ← Back
        </a>
    </div>
</div>



<!-- RISK SCORE -->
<div class="card card-custom p-4 mb-4">
    <h5 class="mb-3">Threat Score</h5>

    <div class="progress" style="height: 25px;">
        <div class="progress-bar bg-danger"
             role="progressbar"
             style="width: {{ $score }}%">
            {{ $score }}%
        </div>
    </div>

    <small class="text-muted">
        Percentage of malicious detections from total security engines.
    </small>
</div>



<!-- STATISTICS CARDS -->
<div class="row g-4">

    <div class="col-md-3">
        <div class="card card-custom p-4 text-center">
            <h6 class="text-danger">Malicious</h6>
            <h2 class="text-danger">{{ $malicious }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-custom p-4 text-center">
            <h6 class="text-success">Harmless</h6>
            <h2 class="text-success">{{ $harmless }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-custom p-4 text-center">
            <h6 class="text-warning">Suspicious</h6>
            <h2 class="text-warning">{{ $suspicious }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-custom p-4 text-center">
            <h6 class="text-secondary">Undetected</h6>
            <h2 class="text-secondary">{{ $undetected }}</h2>
        </div>
    </div>

</div>



<!-- DETECTION PIE CHART YANG LAMA -->
<!-- <div class="card card-custom p-4 mt-4">
    <h5 class="mb-4">Detection Overview</h5>

    <div class="d-flex justify-content-center">
        <div style="width: 300px; height: 300px;">
            <canvas id="detectionChart"></canvas>
        </div>
    </div>
</div> -->


<!-- DETAIL INFORMATION -->
<div class="card card-custom p-4 mt-4">
    <h5 class="mb-3">Detail Information</h5>
    <hr>

    <div class="row">
        <div class="col-md-6">

            <p><strong>ASN:</strong><br>
                {{ $attributes['asn'] ?? '-' }}
            </p>

            <p><strong>Country:</strong><br>
                {{ $attributes['country'] ?? '-' }}
            </p>

            <p><strong>Network:</strong><br>
                {{ $attributes['network'] ?? '-' }}
            </p>

        </div>

        <div class="col-md-6">

            <p><strong>Reputation:</strong><br>
                {{ $attributes['reputation'] ?? '0' }}
            </p>

            <p><strong>Last Analysis Date:</strong><br>
                @if(isset($attributes['last_analysis_date']))
                    {{ \Carbon\Carbon::createFromTimestamp($attributes['last_analysis_date'])->toDateTimeString() }}
                @else
                    -
                @endif
            </p>

        </div>
    </div>
</div>


<div class="row mt-4">

    <!-- LEFT: Detection Overview -->
    <div class="col-md-5">
        <div class="card card-custom p-4 h-100">
            <h5 class="mb-4">Detection Overview</h5>

            <div class="d-flex justify-content-center">
                <div style="width: 280px; height: 280px;">
                    <canvas id="detectionChart"></canvas>
                </div>
            </div>

            <div class="text-center mt-3">
                <strong>Threat Level:</strong>
                <span class="badge bg-{{ $color }}">
                    {{ $level }}
                </span>
            </div>
        </div>
    </div>


    <!-- RIGHT: Engine Detection Table -->
    <div class="col-md-7">
        <div class="card card-custom p-4 h-100">
            <h5 class="mb-3">Engine Detection Details</h5>

            <div style="max-height:350px; overflow:auto;">
                <table class="table table-hover table-dark align-middle">
                    <thead>
                        <tr>
                            <th>Engine</th>
                            <th>Status</th>
                            <th>Result</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach($attributes['last_analysis_results'] ?? [] as $engine => $result)

                            @php
                                $category = $result['category'] ?? 'undetected';

                                if($category == 'malicious') {
                                    $badge = 'danger';
                                } elseif($category == 'suspicious') {
                                    $badge = 'warning';
                                } elseif($category == 'harmless') {
                                    $badge = 'success';
                                } else {
                                    $badge = 'secondary';
                                }
                            @endphp

                            <tr>
                                <td>{{ $engine }}</td>

                                <td>
                                    <span class="badge bg-{{ $badge }}">
                                        {{ ucfirst($category) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $result['result'] ?? '-' }}
                                </td>
                            </tr>

                        @endforeach

                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>
<!-- ENGINE DETAILS yang lama -->
<!-- <div class="card card-custom p-4 mt-4">
    <h5>Engine Detection Details</h5>

    <div style="max-height:400px; overflow:auto;">
        <table class="table table-dark table-sm table-striped">
            <thead>
                <tr>
                    <th>Engine</th>
                    <th>Category</th>
                    <th>Result</th>
                </tr>
            </thead>
            <tbody>
                @foreach($attributes['last_analysis_results'] ?? [] as $engine => $result)
                <tr>
                    <td>{{ $engine }}</td>
                    <td>{{ $result['category'] ?? '-' }}</td>
                    <td>{{ $result['result'] ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>



<!-- DNS RECORDS (IF DOMAIN) -->
@if(isset($attributes['last_dns_records']))
<div class="card card-custom p-4 mt-4">
    <h5>DNS Records</h5>
    <ul>
        @foreach($attributes['last_dns_records'] as $dns)
            <li>
                <strong>{{ $dns['type'] ?? '' }}</strong> :
                {{ $dns['value'] ?? '' }}
            </li>
        @endforeach
    </ul>
</div>
@endif



<!-- THREAT INSIGHT -->
<div class="card card-custom p-4 mt-4">
    <h5>Threat Intelligence Insight</h5>

    @if($malicious == 0)
        <p class="text-success">
            No malicious activity detected by security vendors.
            The target appears clean based on current intelligence sources.
        </p>
    @else
        <p class="text-danger">
            Detected by {{ $malicious }} security engine(s).
            Further investigation and monitoring is recommended.
        </p>
    @endif
</div>



<!-- RAW JSON -->
<div class="card card-custom p-4 mt-4">
    <h6>
        <a class="text-decoration-none" data-bs-toggle="collapse" href="#rawJson">
            🔽 View Raw JSON Response
        </a>
    </h6>

    <div class="collapse mt-3" id="rawJson">
        <pre style="max-height:400px; overflow:auto; background:#0f172a; color:#e2e8f0; padding:15px; border-radius:8px;">
{{ json_encode($data, JSON_PRETTY_PRINT) }}
        </pre>
    </div>
</div>



<!-- CHART SCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('detectionChart');
new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Malicious', 'Harmless', 'Suspicious', 'Undetected'],
        datasets: [{
            data: [{{ $malicious }}, {{ $harmless }}, {{ $suspicious }}, {{ $undetected }}],
            backgroundColor: ['#dc3545','#198754','#ffc107','#6c757d']
        }]
    }
});
</script>

@endsection