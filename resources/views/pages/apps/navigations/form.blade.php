@php
    use Illuminate\Support\Arr;
    use App\Models\NavigationStep;
    use Carbon\Carbon;
    
    // jika edit
    $readonly = false;
    if (isset($data)) {
        if ($mode === 'copy') {
            $readonly = false;
        } else {
            $readonly = $data->is_published;
        }
        $data['application_roles'] = $data->applicationRolesNavigations
            ->map(function ($item) {
                return $item->application_role_id;
            })
            ->toArray();
    
        $data['modules'] = $data->module->name;
        foreach ($rules as $k => $v) {
            if (isset($mode) && $mode === 'copy') {
                switch ($v['name']) {
                    case 'navigation_code':
                        $rules[$k]['value'] = null;
                        break;
                    case 'title':
                        $rules[$k]['value'] = 'Salinan - ' . $data[$k];
                        break;
                    default:
                        $rules[$k]['value'] = $data[$k] ?? null;
                        break;
                }
            } else {
                $rules[$k]['value'] = $data[$k] ?? null;
            }
        }
        $payload = [
            'id' => $data->id ?? null,
            'role_id' => $data->application_role_id ?? null,
            'navigation_code' => $data->navigation_code ?? null,
            'module_code' => $data->module->module_code ?? null,
            'base_path' => $data->module->base_path ?? null,
            'link_knowledgebase' => $data->link_knowledgebase ?? null,
            'title' => $data->title ?? null,
            'subtitle' => $data->subtitle ?? null,
            'order' => $data->order ?? null,
            'file_url' => $data->file_url ?? null,
            'progress' => [
                'percentage' => 0,
                'done' => 0,
                'total' => 0,
            ],
        ];
        $payloadDetail = [
            'file_url' => $payload['file_url'],
            'id' => $payload['id'],
            'navigation_code' => $payload['navigation_code'],
            'order' => $payload['order'],
            'path' => $payload['base_path'],
            'role_id' => $payload['role_id'],
            'steps' => $data->navigationSteps
                ->map(function ($step) {
                    $step = $step->only(['description', 'file_url', 'id', 'is_done', 'name', 'navigation_id', 'order', 'path', 'updated_at']);
                    $step['is_done'] = false;
                    $step['updated_at'] = Carbon::parse($step['updated_at'])
                        ->setTimezone('Asia/Jakarta')
                        ->translatedFormat('d F Y, H:i');
                    return $step;
                })
                ->toArray(),
        ];
        if (isset($mode) && $mode === 'copy') {
            $stepData = $stepData->map(function ($data) {
                return Arr::except($data, ['id']);
            });
        }
    }
    
    $stepRules = NavigationStep::detailRules();
@endphp
<x-quantum.managerial.layout>
    @if (!isset($data))
        <x-slot:title>
            Tambah Data Panduan Kerja
        </x-slot:title>
        <x-slot:subtitle>
            Form untuk menambahkan panduan kerja baru
        </x-slot:subtitle>
    @else
        @push('head')
            @vite(['resources/js/modules/preview/preview.ts'])
            <script>
                window.payload = @json($payload);
                window.payloadDetail = @json($payloadDetail);
                localStorage.setItem('_navigation__preview-data', JSON.stringify(window.payloadDetail));
            </script>
        @endpush
        <x-slot:title>
            @if (isset($mode) && $mode === 'copy')
                Duplikasi Panduan Kerja
            @else
                Edit Data Panduan Kerja
            @endif
        </x-slot:title>
        <x-slot:subtitle>
            @if (isset($mode) && $mode === 'copy')
                Form untuk menduplikasi panduan kerja
            @else
                {{ $data->title }} - {{ $data->navigation_code }}
            @endif
        </x-slot:subtitle>
        @if (!(isset($mode) && $mode === 'copy'))
            <x-slot:buttons>
                <x-quantum.button id="preview" size="small" color="default" outline>
                    <span class="icon icon-eye"></span> Preview
                </x-quantum.button>
                <x-quantum.button color="{{ $data->is_published ? 'danger' : 'primary' }}" size="small"
                    data-toggle="modal" data-target="#publish-confirmation" outline>
                    <span class="icon icon-{{ $data->is_published ? 'x-mark' : 'paper-airplane' }}"></span>
                    {{ $data->is_published ? 'UnPublish' : 'Publish' }}
                </x-quantum.button>
            </x-slot:buttons>
        @endif
    @endif
    <x-quantum-alert />
    <x-quantum.form.card :id="isset($data) && !(isset($mode) && $mode === 'copy') ? $data->id : null"
        action="{{ isset($data) && !(isset($mode) && $mode === 'copy') ? url('apps/navigations/' . $data->id . '?module_id=' . $moduleId) : url('apps/navigations?module_id=' . $moduleId) }}">
        <x-quantum.form.section>
            @php
                $layout = [Arr::only($rules, ['modules']), Arr::only($rules, ['navigation_code']), Arr::only($rules, ['title']), Arr::only($rules, ['subtitle']), Arr::only($rules, ['file_url']), Arr::only($rules, ['link_knowledgebase']), Arr::only($rules, ['application_roles']), Arr::only($rules, ['role_keyword'])];
            @endphp
            <x-quantum.form.group :data="$layout" :$readonly></x-quantum.form.group>
        </x-quantum.form.section>
        <x-slot:buttons>
            <x-quantum.button color="default" :href="url('apps/navigations?module_id=' . $moduleId)" outline>Kembali</x-quantum.button>
            <x-quantum.button type="submit" id="submit-form" color="primary">
                @if (!isset($data))
                    Tambah
                @else
                    Simpan
                @endif
            </x-quantum.button>
        </x-slot:buttons>
        <x-slot:outer>
            <div style="margin-top: 28px;">
                <x-accordion :data="$stepData ?? []" :rules="$stepRules" name="steps" title="Step" :$readonly></x-accordion>
            </div>
        </x-slot:outer>
    </x-quantum.form.card>

    @if (isset($data) && !(isset($mode) && $mode === 'copy'))
        <x-quantum.modal id="publish-confirmation" color="warning"
            title="{{ $data->is_published ? 'Unpublish Panduan?' : 'Publish Panduan?' }}"
            form-action="{{ route($data->is_published ? 'apps.navigation.unpublish' : 'apps.navigation.publish', ['id' => $data->id]) }}"
            form-method="PUT"
            subtitle="Apakah anda yakin ingin {{ $data->is_published ? 'mengunpublish' : 'mempublish' }} data ini?">
            <p>
                Apakah anda yakin ingin {{ $data->is_published ? 'mengunpublish' : 'mempublish' }} panduan ini?
            </p>
            <input type="hidden" name="module_id" value="{{ $moduleId }}">
            <x-slot:footer>
                <x-quantum.button color="default" outline data-dismiss="modal">
                    Batal
                </x-quantum.button>
                <x-quantum.button type="submit" color="danger">
                    Yakin
                </x-quantum.button>
            </x-slot:footer>
        </x-quantum.modal>

        @push('scripts')
            <nav-side></nav-side>
            <script>
                $(document).ready(function() {
                    $("#preview").on("click", function() {
                        const dispatchTriggerSidePanel = new CustomEvent(
                            "navigation:open-sidepanel", {
                                detail: window.payload,
                            }
                        );

                        window.dispatchEvent(dispatchTriggerSidePanel);
                    });
                })
            </script>
        @endpush
    @endif
    @push('scripts')
        <script>
            $(document).ready(function() {
                @if (isset($data) && $data->is_published && $mode !== 'copy')
                    $(".form-navigation").find('button[type="submit"]')
                        .attr('disabled', true)
                @endif
                const isEmptyRole = $('.dropdown__list').find('ul').children().length === 1;
                if (isEmptyRole) {
                    $('.dropdown__search').hide();
                    $(".dropdown__empty").show();
                    $('.dropdown__empty-information').find('h2').text('Tidak ada role');
                    $('.dropdown__empty-information').find('p').text('Silahkan tambahkan role terlebih dahulu');
                    // change button to tag a
                    $('.dropdown__empty-action').find('button').replaceWith(function() {
                        return $('<a />', {
                            href: '{{ route('apps.roles.create') }}',
                            class: 'btn btn_secondary',
                            text: 'Tambah Role'
                        });
                    });
                }
            })
        </script>
    @endpush
</x-quantum.managerial.layout>
