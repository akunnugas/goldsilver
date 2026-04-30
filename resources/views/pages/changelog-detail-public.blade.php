<x-quantum.layout :title="'Changelog - Versi ' . $changelog->version">
    @push('head')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" crossorigin="anonymous" />
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <style>
            body, html { overflow-x: visible !important; }
            .changelog-detail-page .container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 1rem;
            }
            .vchg-hero {
                position: relative;
                background: #1e3a5f;
                color: #fff;
                padding: 34px 32px 42px;
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
            }
            .vchg-hero-has-bg::before {
                content: '';
                position: absolute;
                inset: 0;
                background: rgba(30, 58, 95, 0.88);
                z-index: 0;
            }
            .vchg-hero-inner { position: relative; z-index: 1; }
            .vchg-hero-title { margin: 0 0 24px 0; font-size: 28px; font-weight: 700; text-transform: capitalize; }
            .vchg-stats { display: flex; gap: 32px; flex-wrap: wrap; }
            .vchg-stat { text-align: left; }
            .vchg-stat-value { display: block; font-size: 24px; font-weight: 700; }
            .vchg-stat-label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.9; }
            .vchg-container {
                display: flex;
                gap: 24px;
                padding: 24px 32px 32px;
                background: #f5f6fa;
                align-items: flex-start;
            }
            .vchg-main { flex: 1; min-width: 0; }
            .vchg-sidebar { flex-shrink: 0; width: 300px; }
            .vchg-section { margin-bottom: 24px; }
            .vchg-section-title {
                font-size: 18px;
                font-weight: 700;
                color: #111827;
                margin: 0 0 12px 0;
                display: flex;
                align-items: center;
                gap: 8px;
            }
            .vchg-section-title i { color: #6b7280; }
            .vchg-card {
                background: #fff;
                border-radius: 12px;
                padding: 20px 24px;
                box-shadow: 0 1px 3px rgba(0,0,0,.08);
            }
            .vchg-overview-image-wrap { padding: 0; overflow: hidden; }
            .vchg-overview-img {
                display: block;
                width: 100%;
                height: auto;
                max-height: 400px;
                object-fit: contain;
                border-radius: 12px;
            }
            .vchg-about-body { line-height: 1.6; color: #374151; }
            .vchg-about-body p { margin: 0 0 12px 0; }
            .vchg-about-body p:last-child { margin-bottom: 0; }
            .vchg-muted { color: #6b7280; margin: 0; }
            .vchg-accordion-card {
                background: #fff;
                border-radius: 12px;
                margin-bottom: 12px;
                box-shadow: 0 1px 3px rgba(0,0,0,.08);
                overflow: hidden;
            }
            .vchg-accordion-card:last-child { margin-bottom: 0; }
            .vchg-accordion-head {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 14px 20px;
                cursor: pointer;
                border-bottom: 1px solid #f3f4f6;
                background: #fff;
            }
            .vchg-accordion-head:hover { background: #fafafa; }
            .vchg-accordion-count { margin-left: auto; font-size: 13px; color: #6b7280; }
            .vchg-accordion-body { display: block; }
            .vchg-detail-item-inner { display: flex; align-items: center; gap: 12px; padding: 12px 20px; }
            .vchg-detail-item {
                border-bottom: 1px solid #f3f4f6;
            }
            .vchg-detail-item:last-child { border-bottom: none; }
            .vchg-detail-item:hover { background: #fafafa; }
            .vchg-detail-num {
                width: 28px;
                height: 28px;
                border-radius: 50%;
                background: #e5e7eb;
                color: #374151;
                font-size: 13px;
                font-weight: 600;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }
            .vchg-detail-title { flex: 1; font-size: 14px; color: #111827; }
            .vchg-detail-desc {
                width: 100%;
                padding: 30px 20px 30px 60px;
                font-size: 13px;
                line-height: 1.5;
                color: #4b5563;
                background: #f9fafb;
                border-top: 1px solid #f3f4f6;
            }
            .vchg-badge {
                display: inline-flex;
                align-items: center;
                gap: 4px;
                padding: 4px 10px;
                border-radius: 6px;
                font-size: 12px;
                font-weight: 600;
            }
            .vchg-badge-breaking { background: #fef2f2; color: #b91c1c; }
            .vchg-badge-feature { background: #dbeafe; color: #1d4ed8; }
            .vchg-badge-improvement { background: #ffedd5; color: #c2410c; }
            .vchg-badge-security { background: #ede9fe; color: #6d28d9; }
            .vchg-badge-fix { background: #dcfce7; color: #15803d; }
            .vchg-badge-default { background: #f3f4f6; color: #4b5563; }
            .vchg-info-row {
                display: flex;
                justify-content: space-between;
                padding: 10px 0;
                border-bottom: 1px solid #f3f4f6;
                font-size: 14px;
            }
            .vchg-info-row:last-child { border-bottom: none; }
            .vchg-info-row span { color: #6b7280; }
            .vchg-info-row strong { color: #111827; }
            .vchg-side-card {
                background: #fff;
                border-radius: 12px;
                padding: 20px;
                margin-bottom: 16px;
                box-shadow: 0 1px 3px rgba(0,0,0,.08);
                position: relative;
            }
            .vchg-side-title { font-size: 16px; font-weight: 700; color: #111827; margin: 0 0 16px 0; }
            .vchg-side-summary-row {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 8px 0;
            }
            .vchg-side-count { font-weight: 600; color: #374151; }
            .vchg-side-total {
                display: flex;
                justify-content: space-between;
                padding-top: 12px;
                margin-top: 12px;
                border-top: 1px solid #e5e7eb;
                font-weight: 600;
            }
            .vchg-side-all {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                background: #fff;
                border-radius: 12px;
                padding: 16px;
                color: #111827;
                text-decoration: none;
                font-weight: 500;
                box-shadow: 0 1px 3px rgba(0,0,0,.08);
                transition: box-shadow 0.2s ease;
            }
            .vchg-side-all:hover { box-shadow: 0 4px 12px rgba(0,0,0,.1); color: #111827; }
            .vchg-detail-desc * {
                padding: revert;
                margin: revert;
                display: revert;
            }
            @media (max-width: 991px) {
                .vchg-container { flex-direction: column; }
                .vchg-sidebar { width: 100%; }
            }
        </style>
    @endpush
    @php
        $detailsByType = $changelog->changelogDetails->groupBy('type');
        $typeLabels = \App\Enums\ChangelogType::options();
        $totalChanges = $changelog->changelogDetails->count();
        $releaseDateFormatted = \Carbon\Carbon::parse($changelog->release_date)->translatedFormat('j F Y');
        $imgSrc = $changelog->image_overview && str_starts_with($changelog->image_overview, 'http')
            ? $changelog->image_overview
            : ($changelog->image_overview ? asset('storage/' . $changelog->image_overview) : null);
    @endphp
    <div class="changelog-detail-page">
        <div class="container">
            <div class="vchg-wrap">
        <header class="vchg-hero {{ $imgSrc ? 'vchg-hero-has-bg' : '' }}" @if($imgSrc) style="background-image: url('{{ e($imgSrc) }}');" @endif>
            <div class="vchg-hero-inner">
                <h1 class="vchg-hero-title">Release {{ $changelog->version }}@if($changelog->platform) - {{ $changelog->platform }}@endif</h1>
                <div class="vchg-stats">
                    <div class="vchg-stat">
                        <span class="vchg-stat-value">{{ $totalChanges }}</span>
                        <span class="vchg-stat-label">Total Perubahan</span>
                    </div>
                    <div class="vchg-stat">
                        <span class="vchg-stat-value">{{ $detailsByType->count() }}</span>
                        <span class="vchg-stat-label">Tipe Perubahan</span>
                    </div>
                    <div class="vchg-stat">
                        <span class="vchg-stat-value">{{ $releaseDateFormatted }}</span>
                        <span class="vchg-stat-label">Tanggal Rilis</span>
                    </div>
                </div>
            </div>
        </header>

        <div class="vchg-container">
            <main class="vchg-main">
                @if($imgSrc)
                    <section class="vchg-section vchg-overview-image">
                        <div class="vchg-card vchg-overview-image-wrap">
                            <img src="{{ $imgSrc }}" alt="Overview versi {{ e($changelog->version) }}" class="vchg-overview-img" />
                        </div>
                    </section>
                @endif

                <section class="vchg-section vchg-about">
                    <h2 class="vchg-section-title"><i class="fa fa-file-alt" aria-hidden="true"></i> Tentang Rilis Ini</h2>
                    <div class="vchg-card">
                        @if($changelog->description)
                            <div class="vchg-about-body">{!! $changelog->description !!}</div>
                        @else
                            <p class="vchg-muted">Tidak ada deskripsi.</p>
                        @endif
                    </div>
                </section>

                @if($changelog->changelogDetails->isNotEmpty())
                    <section class="vchg-section vchg-detail">
                        <h2 class="vchg-section-title"><i class="fa fa-tag" aria-hidden="true"></i> Detail Perubahan</h2>
                        @php $globalNum = 0; @endphp
                        @foreach(\App\Enums\ChangelogType::displayOrder() as $type)
                            @if(!$detailsByType->has($type)) @continue @endif
                            @php $details = $detailsByType[$type]; @endphp
                            @php
                                $label = $typeLabels[$type] ?? ucfirst(str_replace('_', ' ', $type));
                                $badgeClass = match($type) {
                                    'deprecation' => 'vchg-badge-breaking',
                                    'new_feature' => 'vchg-badge-feature',
                                    'improvement' => 'vchg-badge-improvement',
                                    'security_update' => 'vchg-badge-security',
                                    'bug_fix' => 'vchg-badge-fix',
                                    default => 'vchg-badge-default',
                                };
                                $icon = match($type) {
                                    'deprecation' => 'fa-exclamation-triangle',
                                    'new_feature' => 'fa-plus',
                                    'improvement' => 'fa-arrow-up',
                                    'security_update' => 'fa-shield-alt',
                                    'bug_fix' => 'fa-flag',
                                    default => 'fa-tag',
                                };
                            @endphp
                            <div class="vchg-accordion-card vchg-accordion-open">
                                <div class="vchg-accordion-head">
                                    <span class="vchg-badge {{ $badgeClass }}">
                                        <i class="fa {{ $icon }}" aria-hidden="true"></i> {{ $label }}
                                    </span>
                                    <span class="vchg-accordion-count">{{ $details->count() }} item</span>
                                </div>
                                <div class="vchg-accordion-body">
                                    @foreach($details as $detail)
                                        @php $globalNum++; @endphp
                                        <div class="vchg-detail-item">
                                            <div class="vchg-detail-item-inner">
                                                <span class="vchg-detail-num">{{ $globalNum }}</span>
                                                <span class="vchg-detail-title">{{ $detail->title }}</span>
                                            </div>
                                            @if($detail->description)
                                                <div class="vchg-detail-desc">
                                                    {!! $detail->description !!}
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </section>
                @endif
                <a href="{{ route('changelog.public', ['application_id' => $changelog->application_id]) }}" class="vchg-side-all">
                    <i class="fa fa-chevron-left" aria-hidden="true"></i> Semua Rilis
                </a>
            </main>

            <aside class="vchg-sidebar">
                <div class="vchg-side-card">
                    <h3 class="vchg-side-title">Ringkasan Perubahan</h3>
                    @foreach(\App\Enums\ChangelogType::displayOrder() as $type)
                        @if(!$detailsByType->has($type)) @continue @endif
                        @php $details = $detailsByType[$type]; @endphp
                        @php
                            $label = $typeLabels[$type] ?? ucfirst(str_replace('_', ' ', $type));
                            $badgeClass = match($type) {
                                'deprecation' => 'vchg-badge-breaking',
                                'new_feature' => 'vchg-badge-feature',
                                'improvement' => 'vchg-badge-improvement',
                                'security_update' => 'vchg-badge-security',
                                'bug_fix' => 'vchg-badge-fix',
                                default => 'vchg-badge-default',
                            };
                            $icon = match($type) {
                                'deprecation' => 'fa-exclamation-triangle',
                                'new_feature' => 'fa-plus',
                                'improvement' => 'fa-arrow-up',
                                'security_update' => 'fa-shield-alt',
                                'bug_fix' => 'fa-flag',
                                default => 'fa-tag',
                            };
                        @endphp
                        <div class="vchg-side-summary-row">
                            <span class="vchg-badge {{ $badgeClass }}">
                                <i class="fa {{ $icon }}" aria-hidden="true"></i> {{ $label }}
                            </span>
                            <span class="vchg-side-count">{{ $details->count() }}</span>
                        </div>
                    @endforeach
                    <div class="vchg-side-total">
                        <span>Total</span>
                        <span>{{ $totalChanges }}</span>
                    </div>
                </div>

                <div class="vchg-side-card">
                    <h3 class="vchg-side-title">Informasi Rilis</h3>
                    <div class="vchg-info-row">
                        <span>Versi</span>
                        <strong>{{ $changelog->version ? (str_starts_with($changelog->version, 'v') ? $changelog->version : 'v' . $changelog->version) : '-' }}</strong>
                    </div>
                    <div class="vchg-info-row">
                        <span>Platform</span>
                        <strong>{{ $changelog->platform ?? '-' }}</strong>
                    </div>
                    <div class="vchg-info-row">
                        <span>Tanggal Rilis</span>
                        <strong>{{ $releaseDateFormatted }}</strong>
                    </div>
                    <div class="vchg-info-row">
                        <span>Slug</span>
                        <strong>{{ e($changelog->slug) }}</strong>
                    </div>
                    <div class="vchg-info-row">
                        <span>ID</span>
                        <strong>#{{ $changelog->id }}</strong>
                    </div>
                </div>
            </aside>
        </div>
            </div>
        </div>
    </div>
</x-quantum.layout>
