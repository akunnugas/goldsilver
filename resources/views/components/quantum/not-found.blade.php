@props([
    'page' => false,
    'list' => false,
    'title' => 'Tidak Ada Data',
    'description' => 'Silakan tambahkan data dengan cara klik tombol tambah baru',
])
@if (empty($page))
    @php($context = empty($list) ? 'detail' : 'list')
    <div class="empty-{{ $context }}">
        <div class="empty-{{ $context }}__wrapper">
            <div class="empty-{{ $context }}__illustration">
                <img src="{{ Quantum::assets('images/empty-list-illustration.png') }}" alt="illustration">
            </div>
            <div class="empty-{{ $context }}__content">
                <h1>{{ $title }}</h1>
                <p>{{ $description }}</p>
            </div>
        </div>
    </div>
@else
    <div class="handler">
        <div class="handler__wrapper">
            <div class="handler__illustration">
                <img src="{{ Quantum::assets('images/handler-illustration.png') }}" alt="illustration" />
            </div>
            <div class="handler__content">
                <h1>Halaman Tidak Ditemukan</h1>
                <p>Maaf, kami tidak dapat menemukan halaman yang Anda cari</p>
            </div>
            <div class="handler__action">
                <a href="{{ url(route('root')) }}" class="btn btn_primary btn_small">
                    <span class="icon icon-arrow-left-mini"></span>
                    Kembali ke beranda
                </a>
            </div>
        </div>
    </div>
@endif
