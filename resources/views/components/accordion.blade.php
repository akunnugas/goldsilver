@props(['layout' => [], 'data' => [], 'rules' => [], 'name' => null, 'title' => null, 'readonly' => false])

<div id="{{ $name ?? 'accordion' }}" style="display: flex; margin-bottom: 28px; flex-direction: column; gap: 12px">
    <template>
        @php
            $layout = [];
            foreach ($rules as $k => $v) {
                $layout[] = Arr::only($rules, [$k]);
            }
        @endphp
        <div class="card card-details" data-expand="true">
            <div class="card-header" style="cursor: pointer; padding: 0.5rem 1.5rem;">
                <div style="display: flex; align-items: center; gap: 8px">
                    <svg class="draggable" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18"
                        @if ($readonly) style="display: none" @endif height="18">
                        <path
                            d="M8.5 7C9.32843 7 10 6.32843 10 5.5C10 4.67157 9.32843 4 8.5 4C7.67157 4 7 4.67157 7 5.5C7 6.32843 7.67157 7 8.5 7ZM8.5 13.5C9.32843 13.5 10 12.8284 10 12C10 11.1716 9.32843 10.5 8.5 10.5C7.67157 10.5 7 11.1716 7 12C7 12.8284 7.67157 13.5 8.5 13.5ZM10 18.5C10 19.3284 9.32843 20 8.5 20C7.67157 20 7 19.3284 7 18.5C7 17.6716 7.67157 17 8.5 17C9.32843 17 10 17.6716 10 18.5ZM15.5 7C16.3284 7 17 6.32843 17 5.5C17 4.67157 16.3284 4 15.5 4C14.6716 4 14 4.67157 14 5.5C14 6.32843 14.6716 7 15.5 7ZM17 12C17 12.8284 16.3284 13.5 15.5 13.5C14.6716 13.5 14 12.8284 14 12C14 11.1716 14.6716 10.5 15.5 10.5C16.3284 10.5 17 11.1716 17 12ZM15.5 20C16.3284 20 17 19.3284 17 18.5C17 17.6716 16.3284 17 15.5 17C14.6716 17 14 17.6716 14 18.5C14 19.3284 14.6716 20 15.5 20Z">
                        </path>
                    </svg>
                    <h2 class="card-title" style="font-size: 0.85rem">{{ $title }} 1</h2>
                </div>

                <i class="icon icon-chevron-down"></i>
            </div>
            <div class="card-body">
                <div class="documentation">
                    <div class="content-component">
                        <x-quantum.form.group :data="$layout"></x-quantum.form.group>
                        @if (!$readonly)
                            <div class="d-flex" style="justify-content: end; margin-top: 16px">
                                <x-quantum.button class="delete-{{ $name }}" type="button" color="danger">
                                    <span class="icon icon-trash"></span> Hapus
                                </x-quantum.button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </template>
    @if (!empty($data))
        @foreach ($data as $key => $val)
            @php
                $layout = [];
                foreach ($rules as $k => $v) {
                    $rules[$k]['id'] = 'item-' . $key;
                    $rules[$k]['value'] = $val[$k] ?? null;
                    $rules[$k]['name'] = $name . '[' . $key . '][' . $k . ']';
                    $layout[] = Arr::only($rules, [$k]);
                }
            @endphp
            <div class="card card-details" data-expand="false">
                <div class="card-header" style="cursor: pointer; padding: 0.5rem 1.5rem;">
                    <div style="display: flex; align-items: center; gap: 8px">
                        <svg class="draggable" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18"
                            @if ($readonly) style="display: none" @endif height="18">
                            <path
                                d="M8.5 7C9.32843 7 10 6.32843 10 5.5C10 4.67157 9.32843 4 8.5 4C7.67157 4 7 4.67157 7 5.5C7 6.32843 7.67157 7 8.5 7ZM8.5 13.5C9.32843 13.5 10 12.8284 10 12C10 11.1716 9.32843 10.5 8.5 10.5C7.67157 10.5 7 11.1716 7 12C7 12.8284 7.67157 13.5 8.5 13.5ZM10 18.5C10 19.3284 9.32843 20 8.5 20C7.67157 20 7 19.3284 7 18.5C7 17.6716 7.67157 17 8.5 17C9.32843 17 10 17.6716 10 18.5ZM15.5 7C16.3284 7 17 6.32843 17 5.5C17 4.67157 16.3284 4 15.5 4C14.6716 4 14 4.67157 14 5.5C14 6.32843 14.6716 7 15.5 7ZM17 12C17 12.8284 16.3284 13.5 15.5 13.5C14.6716 13.5 14 12.8284 14 12C14 11.1716 14.6716 10.5 15.5 10.5C16.3284 10.5 17 11.1716 17 12ZM15.5 20C16.3284 20 17 19.3284 17 18.5C17 17.6716 16.3284 17 15.5 17C14.6716 17 14 17.6716 14 18.5C14 19.3284 14.6716 20 15.5 20Z">
                            </path>
                        </svg>
                        <h2 class="card-title" style="font-size: 0.85rem">
                            {{ $title }} {{ $key + 1 }} - {{ $val['name'] ?? $val['title'] }}
                        </h2>
                    </div>

                    <i class="icon icon-chevron-down"></i>
                </div>
                <div class="card-body" style="display: none">
                    <div class="documentation">
                        <div class="content-component">
                            <x-quantum.form.group :data="$layout" :$readonly></x-quantum.form.group>
                            @if (!$readonly)
                                <div class="d-flex" style="justify-content: end; margin-top: 16px">
                                    <x-quantum.button class="delete-{{ $name }}" type="button" color="danger">
                                        <span class="icon icon-trash"></span> Hapus
                                    </x-quantum.button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>

@if (!$readonly)
    <div style="padding-bottom: 28px">
        <x-quantum.button id="add-{{ $name }}" type="button" color="primary">
            Tambah {{ $title }}
        </x-quantum.button>
    </div>
@endif

@push('scripts')
    @if (!empty($data))
        <script>
            $(document).ready(function() {
                const template = $("#{{ $name ?? 'accordion' }}").find('template');
                if ($(template.html()).find('select').length > 0) {
                    $("#{{ $name ?? 'accordion' }}").find('select').select2({
                        width: 'resolve'
                    });

                    $("#{{ $name ?? 'accordion' }}").find('.card.card-details').each(function() {
                        $(this).find('input, select, textarea').each(function(_, item) {
                            // Sementara hanya select
                            if ($(item).is('select')) {
                                let value = $(item).val();
                                value = $(item).find(`option[value="${value}"]`).text();

                                // update card title 
                                // hanya input yang pertama dari masing masing card-details
                                const firstInput = $(item).parents('.card-details').find(
                                        'input:not(:hidden), select, textarea:not(:hidden)'
                                    )
                                    .attr('name');
                                if (firstInput == $(item).attr('name')) {
                                    $(item).parents('.card-details').find('.card-title').text(
                                        `{{ $title }} ${$(item).parents('.card-details').index()} - ${value || 'Tanpa Judul'}`
                                    )
                                }
                            }
                        })
                    })
                }
            })
        </script>
    @endif
    <script>
        $(document).ready(function() {
            $("#{{ $name ?? 'accordion' }}").sortable({
                handle: '.draggable',
                stop: function(event, ui) {
                    // Sort the card title ascending
                    $(event.target).find('.card-title').each(function(i) {
                        $(this).text(`{{ $title }} ${i + 1} - ` + $(this).text()
                            .replace(
                                new RegExp("{{ $title }} \\d+ - ", 'g'),
                                ''));
                    });
                }
            });

            if ({{ empty($data) ? 'true' : 'false' }}) {
                clone();
            }

            $("#{{ $name ?? 'accordion' }}").on('click', '.card-header', function() {
                const isExpand = $(this).parent().data('expand');
                if (!isExpand) {
                    $(this).parent().find('.card-body').slideDown();
                    $(this).parent().data('expand', true);

                    $(this).find('i').css({
                        'transform': 'rotate(180deg)',
                        'transition': 'transform 0.6s ease'
                    });
                } else {
                    $(this).parent().find('.card-body').slideUp();
                    $(this).parent().data('expand', false);

                    $(this).find('i').css({
                        'transform': 'rotate(0deg)',
                        'transition': 'transform 0.6s ease'
                    });
                }
            });

            // clone dari template ketika klik button add
            $("#add-{{ $name }}").on('click', function() {
                try {
                    const invalid = $("#{{ $name ?? 'accordion' }}").find('input, select, textarea').map(
                        function() {
                            // jika required dan value kosong maka return true
                            if ($(this).attr('required') && $(this).val() === '') {
                                return true;
                            } else {
                                return false;
                            }
                        })?.toArray();

                    if (invalid.includes(true)) {
                        alert('Mohon lengkapi isian yang belum terisi terlebih dahulu');
                    } else {
                        clone();
                    }
                } catch (e) {
                    console.error(e);
                }
            });

            // hapus
            $("#{{ $name ?? 'accordion' }}").on('click', '.delete-{{ $name }}', function() {
                if (confirm('Apakah anda yakin ingin menghapus {{ strtolower($title) }} ini?')) {
                    $(this).parents('.card-body').slideUp(500);
                    setTimeout(() => {
                        $(this).parents('.card-details').fadeOut(500, "linear",
                            function() {
                                $(this).remove();
                                $("#{{ $name ?? 'accordion' }}").find('.card-title').each(
                                    function(i) {
                                        $(this).text(`{{ $title }} ${i + 1} - ` + $(
                                                this).text()
                                            .replace(new RegExp(
                                                "{{ $title }} \\d+ - ", 'g'
                                            ), ''));
                                    }
                                );
                            }
                        );
                    }, 550);
                }
            });

            // on change input
            $("#{{ $name ?? 'accordion' }}").on('change', 'input, select, textarea', function() {
                let value = $(this).val();

                if ($(this).is('select')) {
                    value = $(this).find(`option[value="${value}"]`).text();
                }

                // update card title 
                // hanya input yang pertama dari masing masing card-details
                const firstInput = $(this).parents('.card-details').find(
                    'input:not(:hidden), select:not(:hidden), textarea:not(:hidden)').attr('name');
                if (firstInput == $(this).attr('name')) {
                    $(this).parents('.card-details').find('.card-title').text(
                        `{{ $title }} ${$(this).parents('.card-details').index()} - ${value || 'Tanpa Judul'}`
                    )
                }
            })

            $(`#submit-form`).on('click', function() {
                try {
                    $("#{{ $name ?? 'accordion' }}").find('input, select, textarea').each(function() {
                        if ($(this).is(':invalid')) {
                            const isExpand = $(this).parents('.card-details').data('expand');
                            if (!isExpand) {
                                $(this).parents('.card-details').find('.card-header').trigger(
                                    'click');
                            }
                            return false;
                        }
                    })
                } catch {}
            })
        });

        function clone() {
            const template = $("#{{ $name ?? 'accordion' }}").find('template');
            template.find('.card-title').text(
                `Tanpa Judul`);
            $("#{{ $name ?? 'accordion' }}").append(template.html());

            if ($(template.html()).find('select').length > 0) {
                $("#{{ $name ?? 'accordion' }}").find('select').select2({
                    width: 'resolve'
                });
            }
            // update card-title on last element
            $("#{{ $name ?? 'accordion' }}").find('.card-title').last().text(
                `{{ $title }} ${$("#{{ $name ?? 'accordion' }}").find('.card-title').length} - Tanpa Judul`);

            // Menambahkan index form
            $("#{{ $name ?? 'accordion' }}").find('.card-body').last().find('input, select, textarea').each(
                function() {
                    const name = $(this).attr('name');
                    $(this).attr('name', name.replace('[]', `[${
                        $("#{{ $name ?? 'accordion' }}").find('.card-title').length - 1
                    }]`));
                });
            // Membuat unique id di setiap input
            $("#{{ $name ?? 'accordion' }}").find('.card-body').last().find('input, select, textarea').each(
                function() {
                    const id = `item-${
                        $("#{{ $name ?? 'accordion' }}").find('.card-title').length - 1
                    }`;
                    $(this).attr('id', id);

                    $(this).parent().parent().find('label').attr('for', id);
                });
        }
    </script>
@endpush
