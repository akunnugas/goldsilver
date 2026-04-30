<x-layout.admin>
    <x-slot:title>
        Panduan Penggunaan
    </x-slot:title>
    <x-slot:subtitle>
        Berikut adalah bantuan untuk menggunakan aplikasi ini.
    </x-slot:subtitle>
    <nav-widget module-code="navigation_module" disable-showhide="true"></nav-widget>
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
