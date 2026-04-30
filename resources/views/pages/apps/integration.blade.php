@php
    $examplePayload = '{
    "host": "www.example.com",
    "user": {
        "reference_code": "USR-001",
        "name": "Admin",
        "email": "admin@gmail.com",
        "role": "admin",
        "timezone": "Asia/Jakarta"
    },
    "client": {
        "code": "UNIV-001",
        "name": "Universitas Indonesia"
    }
}';
@endphp

<x-layout.admin>
    <x-slot:title>
        Integrasi Aplikasi
    </x-slot:title>
    <x-slot:subtitle>
        Integrasi Aplikasi dengan Navigation menu.
    </x-slot:subtitle>
    <div class="card documentation">
        <div class="title-documentation">
            <h3>Quick Start</h3>
            <p>
                Ikuti langkah-langkah dibawah untuk mengintegrasi aplikasi dengan Navigation menu.
            </p>
        </div>
        <ol class="content-instalation">
            <li>
                Include script dibawah ini pada root template html.
                <div class="code-snippet">
                    <div class="code-script block">
                        <div class="block__content">
                            <pre>
                                <code id="code-script" class="language-html">{{ '<script type="module" src="' . asset('build/assets/navigation.js') . '"></script>' }}</code>
                            </pre>
                        </div>
                    </div>
                </div>
            </li>
            <li>
                Buat JWT token terlebih dahulu, contoh payload token seperti dibawah ini.
                <div class="code-snippet">
                    <div class="code-script block">
                        <div class="block__content">
                            <pre>
                                <code id="code-script" class="language-php">{{ $examplePayload }}</code>
                            </pre>
                        </div>
                    </div>
                </div>
                JWT Secret yang digunakan untuk menggenerate token adalah secret aplikasi.
            </li>
            <li>
                Salin tag dibawah ini pada root template html. Kemudian ganti {token} dengan token yang telah dibuat.
                <div class="code-snippet">
                    <div class="code-script block">
                        <div class="block__content">
                            <pre>
                                <code id="code-script" class="language-html">{{ '<nav-side token="{token}" application-id="' . session()->get('active-application')->application_id . '"></nav-side>' }}</code>
                            </pre>
                        </div>
                    </div>
                </div>
            </li>
            <li>
                Jika ingin menggunakan widget, salin tag dibawah ini dan ditempel di halaman yang diinginkan. Kemudian
                ganti {kode-modul} dengan kode modul yang telah dibuat.
                <div class="code-snippet">
                    <div class="code-script block">
                        <div class="block__content">
                            <pre>
                                <code id="code-script" class="language-html">{{ '<nav-widget module-code="{kode-modul}"></nav-widget>' }}</code>
                            </pre>
                        </div>
                    </div>
                </div>
            </li>
            <li>
                Jika ingin menggunakan widget rating inline (custom button), salin tag di bawah ini dan tempelkan di halaman yang diinginkan.
                Tambahkan atau ubah di dalam tag nav-rating. Kemudian ganti {kode-modul} dengan kode modul yang telah dibuat.
                <div class="code-snippet">
                    <div class="code-script block">
                        <div class="block__content">
                            <pre>
                                <code id="code-script" class="language-html">{{ '<nav-rating placement="inline" module-code="{kode-modul}">
    <!-- Contoh custom button -->
    <button type="button" class="btn btn-primary">
        <i class="fa fa-star"></i><span>Rating</span>
    </button>
    <!-- End custom button -->
</nav-rating>'}}</code>
                            </pre>
                        </div>
                    </div>
                </div>
            </li>
        </ol>
    </div>
    @push('head')
        @quantum('stylesheets/css/monokai-sublime.min.css')
        @quantum('stylesheets/css/highlightjs-copy.min.css')
    @endpush
    @push('scripts')
        <script src="//cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/highlight.min.js"></script>
        {{-- <script src="https://unpkg.com/highlightjs-copy/dist/highlightjs-copy.min.js"></script> --}}
        <script>
            hljs.highlightAll();
            // hljs.addPlugin(new CopyButtonPlugin());
        </script>
    @endpush
</x-layout.admin>
