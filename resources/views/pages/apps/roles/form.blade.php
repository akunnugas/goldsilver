@php
    // jika edit
    if (isset($data)) {
        foreach ($rules as $k => $v) {
            $rules[$k]['value'] = $data[$k] ?? null;
        }
    }
@endphp
<x-layout.admin>
    @if (!isset($data))
        <x-slot:title>
            Tambah Data Role
        </x-slot:title>
        <x-slot:subtitle>
            Form untuk menambahkan role baru
        </x-slot:subtitle>
    @else
        <x-slot:title>
            Edit Data Modul
        </x-slot:title>
        <x-slot:subtitle>
            {{ $data->name }} - {{ $data->role_code }}
        </x-slot:subtitle>
    @endif
    <x-quantum-alert />
    <x-quantum.form.card :id="isset($data) ? $data->id : null"
        action="{{ isset($data) ? url('apps/roles/' . $data->id) : url('apps/roles') }}">
        <x-quantum.form.section>
            @php
                $layout = [Arr::only($rules, ['name']), Arr::only($rules, ['role_code'])];
            @endphp
            <x-quantum.form.group :data="$layout"></x-quantum.form.group>
        </x-quantum.form.section>
        <x-slot:buttons>
            <x-quantum.button color="default" :href="url('apps/roles')" outline>Kembali</x-quantum.button>
            <x-quantum.button type="submit" color="primary">
                @if (!isset($data))
                    Tambah
                @else
                    Simpan
                @endif
            </x-quantum.button>
        </x-slot:buttons>
    </x-quantum.form.card>
</x-layout.admin>
