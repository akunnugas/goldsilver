@php
    $listBertugas = explode(',', $value);
@endphp
@foreach ($listBertugas as $cVal)
    @php
        $cVal = explode('(', $cVal);
        $realVal = $cVal[0];
        $cVal = explode(')', $cVal[1]);
        $cVal = $cVal[0];

        $tanggal = explode(' - ', $cVal);
    @endphp
    {{ $loop->iteration }}. {{ trim($realVal) }} <br>({{ Carbon\Carbon::parse($tanggal[0])->translatedFormat('d M Y') }} - {{ Carbon\Carbon::parse($tanggal[1])->translatedFormat('d M Y') }}) <br> <br>
@endforeach
