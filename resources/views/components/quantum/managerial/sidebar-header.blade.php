@php
    use App\Models\User;
@endphp

<div class="sidebar__header">
    @php($activeApplication = session()->get('active-application'))
    <div class="header__main">
        <a href="{{ url(route('panel.home')) }}">
            @if (isset($activeApplication->logo_url))
                <div class="d-flex" style="justify-content: center; width: 100%">
                    <img src="{{ $activeApplication->logo_url }}" alt="logo"
                        style="width: 100%" />
                </div>
            @else
                <div class="header__logo">
                    <img class="header__logo" src="{{ Quantum::logo() }}" alt="logo" />
                </div>
                <h3 class="header__title">
                    {{ isset($activeApplication) ? $activeApplication->name : Quantum::title() }}
                </h3>
            @endif
        </a>
        <button class="sidebar__toggle">
            <span class="icon icon-arrows-right-left"> </span>
        </button>
    </div>
    @php($user = Quantum::user())
    <div class="header__user" data-toggle="modal" data-target="#module">
        <div class="user__title-wrapper">
            <h4 class="user__title">{{ ucfirst($user['module']) }}</h4>
            <p class="user__desc">{{ User::getValidRoleName($user['role']) }}</p>
        </div>
        @if (isset($user['profile']))
            <div class="avatar avatar-profile_sm">
                <img src="{{ $user['profile'] }}" alt="profile" />
            </div>
        @else
            <x-quantum.avatar size="sm" name="{{ $user['name'] }}" />
        @endif
    </div>
</div>
