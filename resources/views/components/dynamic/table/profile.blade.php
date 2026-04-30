@props(['row', 'val'])

@if (isset($val))
    <div class="avatar-profile avatar-profile_sm" style="width: 2.375rem; height: 2.375rem;">
        <img src="{{ $val }}" alt="profile" />
    </div>
@else
    <div class="avatar-profile avatar-profile_sm" 
        style="width: 2.375rem; height: 2.375rem; display: flex; justify-content: center; align-items: center;"
        data-name="{{ $row['name'] }}">
    </div>
@endif
