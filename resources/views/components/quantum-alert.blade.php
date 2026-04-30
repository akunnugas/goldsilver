@php
    $alert = session('alert');
    if (empty($alert)) {
        $alert = session('success');
        if (!empty($alert)) {
            $alert = ['message' => $alert];
        } else {
            $alert = session('error');
            if (!empty($alert)) {
                $alert = ['message' => $alert, 'error' => true];
            }
        }
    }
    
    // jika ada with accordion
    $accordion = session('expanded');
    $expandedMsg = session('expanded_message');
@endphp
@if (!empty($alert))
    @php
        $color = empty($alert['error']) ? 'success' : 'danger';
        $message = $alert['message'] ?? null;
    @endphp
    @if (!$accordion && !empty($message))
        <x-quantum.alert :$color>
            {{ $message }}
        </x-quantum.alert>
    @elseif ($accordion && !empty($message) && !empty($expandedMsg))
        <div id="collapseExample" class="accordion alert alert-{{ $color }}">
            <div class="d-flex justify-content-between align-items-center">
                <p class="m-0">
                    {!! $message !!}
                </p>
                <a class="collapsed" data-bs-toggle="collapse" data-bs-target="#collapse-top-alert" aria-expanded="false"
                    aria-controls="collapse-top-alert" style="cursor: pointer;">
                    Selengkapnya
                </a>
            </div>
            <div class="collapse" id="collapse-top-alert" style="max-height: 250px;">
                {!! $expandedMsg !!}
            </div>
        </div>
    @endif
@endif
