<x-layout.admin>
    <x-slot:title>
        Beranda
    </x-slot:title>
    <x-slot:subtitle>
        Pilih aplikasi untuk membuat data navigasi
    </x-slot:subtitle>
    <div class="card card-details">
        <div class="card-body">
            <h3>Selamat datang, {{ Auth::user()->name }}</h3>
        </div>
    </div>
    <x-slot:buttons>
        <form method="POST" action="{{ route('auth.logout') }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn_danger btn_small">
                <span class="icon icon-arrow-right-on-rectangle-solid"></span>
                Keluar
            </button>
        </form>
    </x-slot:buttons>
</x-layout.admin>
