@props([
    'active' => false,
    'id',
    'name',
    'logo',
    'application_id',
])
<div class="module__item">
    <input type="radio" name="application" value="{{ $id }}" @checked($active)>
    <div class="module__icon-wrapper" @if (!isset($logo)) style="background: #efefef" @endif>
        @if (isset($logo))
            <img src="{{ $logo }}" alt="flag" />
        @endif
    </div>
    <div class="module__content">
        <h3>{{ $name }}</h3>
        <p>{{ $application_id }}</p>
    </div>
</div>
