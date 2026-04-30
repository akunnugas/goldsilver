<div class="dropdown-action__list">
    {{-- <div class="dropdown-action__item">
        <button>
            <span class="icon icon-cog-6-tooth"></span>
            Pengaturan
        </button>
    </div> --}}
    <hr />
    <form method="POST" action="{{ route('auth.logout') }}">
        @csrf
        @method('DELETE')
        <div class="dropdown-action__item">
            <button type="submit">
                <span class="icon icon-arrow-right-on-rectangle-mini"></span>
                Keluar
            </button>
        </div>
    </form>
</div>
