@php
    $phoneScreenshots = [
        'wirasakti' => ['file' => 'images/wirasakti-app.jpg', 'alt' => 'Wirasakti Mobile app interface'],
        'paragon'   => ['file' => 'images/paragon-app.png',   'alt' => 'Paragon Mobile app interface'],
        'kdkmp'     => ['file' => 'images/kdkmp-app.jpg',     'alt' => 'KDKMP App interface'],
        'kurir'     => ['file' => 'images/kurir-app.png',     'alt' => 'Kurir KDKMP app interface'],
        'nawakara'  => ['file' => 'images/nawakara-app.png',  'alt' => 'Nawakara Mobile app interface'],
    ];
@endphp

@if ($mockup === 'hcms')
    <div class="browser browser--photo">
        <div class="browser__bar" aria-hidden="true">
            <span class="browser__dot"></span>
            <span class="browser__dot"></span>
            <span class="browser__dot"></span>
        </div>
        <div class="browser__screen">
            <img
                src="{{ asset('images/web-hcms.png') }}?v={{ filemtime(public_path('images/web-hcms.png')) }}"
                alt="Web HCMS Employee Portal dashboard"
                class="browser__screenshot"
                loading="eager"
            >
        </div>
    </div>
@elseif (isset($phoneScreenshots[$mockup]))
    @php $shot = $phoneScreenshots[$mockup]; @endphp
    <div class="phone phone--photo">
        <div class="phone__screen phone__screen--photo">
            <img
                src="{{ asset($shot['file']) }}?v={{ filemtime(public_path($shot['file'])) }}"
                alt="{{ $shot['alt'] }}"
                class="phone__screenshot"
                loading="eager"
            >
        </div>
    </div>
@endif
