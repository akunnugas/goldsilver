@props([
    'activeApplication' => null,
])

@php
    use App\Models\User;
@endphp

<div class="sidebar__footer">
    <ul class="nav__items-wrapper">
        <li class="nav__item">
            <div class="dropdown-action">
                @if (isset($activeApplication))
                    @if (auth()->user()->role === User::ROLE_SUPERADMIN)
                        <form action="{{ route('session.application.unset') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="nav__item-action">
                                <div class="item__titles-wrapper">
                                    <span class="icon icon_default icon-arrow-right-on-rectangle-mini"></span>
                                    <span class="icon icon_active icon-arrow-right-on-rectangle-mini-solid"></span>
                                    <p class="item__title">Kembali ke Beranda</p>
                                </div>
                            </button>
                        </form>
                    @else
                        <button class="nav__item-action" data-toggle="dropdown" aria-expanded="false">
                            <div class="item__titles-wrapper">
                                <span class="icon icon_default icon-bars-3"></span>
                                <span class="icon icon_active icon-bars-3-solid"></span>
                                <p class="item__title">More</p>
                            </div>
                        </button>
                        <x-quantum.managerial.sidebar-footer-action />
                    @endif
                @else
                    <button class="nav__item-action" data-toggle="dropdown" aria-expanded="false">
                        <div class="item__titles-wrapper">
                            <span class="icon icon_default icon-bars-3"></span>
                            <span class="icon icon_active icon-bars-3-solid"></span>
                            <p class="item__title">More</p>
                        </div>
                    </button>
                    <x-quantum.managerial.sidebar-footer-action />
                @endif
            </div>
        </li>
    </ul>
</div>
