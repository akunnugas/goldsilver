<x-quantum.modal id="module" class="modal_module" title="Pilih Aplikasi" form-method="POST" :form-action="route('session.application.set', [0])">
    <div class="card">
        <div class="module">
            @foreach (Quantum::applications() as $i => $application)
                @if (!empty($i))
                    <hr />
                @endif
                @php
                    $attributes = new \Illuminate\View\ComponentAttributeBag($application);
                    $active = $application['id'] == (session()->get('active-application')->id ?? 0);
                @endphp
                <x-quantum.managerial.application-item :$active {{ $attributes }} />
            @endforeach
        </div>
    </div>
    <x-slot:footer>
        <button class="btn btn_outlined btn_small neutral" data-dismiss="modal">
            Batal
        </button>
        <button class="btn btn_primary btn_small" type="submit">Konfirmasi</button>
    </x-slot:footer>
</x-quantum.modal>
