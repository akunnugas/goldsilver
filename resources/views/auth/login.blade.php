@php
    $noPermissionData = session()->get('data');
@endphp

<x-quantum.login.layout>
    @if (!isset($noPermissionData))
        <x-slot:title>
            Login Backend
        </x-slot:title>
        <x-slot:subtitle>
            Login ke backend untuk mengelola data navigasi menu.
        </x-slot:subtitle>

        <div style="margin-bottom: 16px">
            <x-quantum-alert />
        </div>

        <a href="{{ $authorizeUrl }}" class="btn btn_outline-default">
            <img src="https://quantum.sevima.com/v1/assets/images/logo-google.svg" alt=""> Login Dengan Google
        </a>

        <div class="title-login-email">
            <span class="title-line"></span>
            <p class="title-text">Login dengan Email</p>
        </div>
        <form method="POST" action="{{ route('auth.login') }}">
            @csrf
            <x-quantum.form.control label="Email" name="email" type="email" placeholder="Masukkan Email"
                tooltip="Masukkan email dengan benar" :clear="true" :required="true" />

            <x-quantum.form.control label="Password" name="password" type="password" placeholder="Masukkan Password"
                tooltip="Masukkan password akun kamu" :required="true" />

            <x-quantum.button color="primary" type="submit">
                Login
            </x-quantum.button>
        </form>
    @else
        <x-slot:title>
            @if ($noPermissionData['is_not_registered'] === true)
                Tidak Terdaftar
            @else
                Tidak diizinkan
            @endif
        </x-slot:title>
        <div style="display: flex; margin-bottom: 26px; gap: 18px">
            <div>
                @if (isset($noPermissionData['profile_url']))
                    <div class="avatar-profile avatar-profile_md">
                        <img src="{{ $noPermissionData['profile_url'] }}" alt="profile" />
                    </div>
                @else
                    <x-quantum.avatar size="md" name="{{ $noPermissionData['name'] }}" />
                @endif
            </div>
            <div>
                <div class="col-data bordered" style="display: flex; flex-direction: column; gap: 18px">
                    <div class="col-data__top">
                        <h3 class="col-data__label" style="font-size: 15px">Nama</h3>
                        <p class="col-data__value" style="font-size: 15px">{{ $noPermissionData['name'] }}</p>
                    </div>
                    <div class="col-data__bottom">
                        <h3 class="col-data__label" style="font-size: 15px">Email</h3>
                        <p class="col-data__value" style="font-size: 15px">{{ $noPermissionData['email'] }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div style="margin-bottom: 16px">
            <x-quantum-alert />
        </div>
        <form method="POST" action="{{ route('auth.logout') }}">
            @csrf
            @method('DELETE')
            <x-quantum.button color="danger" type="submit">
                Keluar
            </x-quantum.button>
        </form>
    @endif

    @push('scripts')
        @vite(['resources/js/modules/navigation.ts'])
        <script>
            // Flush navigation session
            window.addEventListener("navigation:load", function({
                detail
            }) {
                detail?.flush();
            })
        </script>
    @endpush
</x-quantum.login.layout>
