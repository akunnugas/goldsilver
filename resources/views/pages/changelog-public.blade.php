<x-quantum.layout title="Changelog">
    @push('head')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" crossorigin="anonymous" />
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

        <style>
            .changelog-page .box-body { padding: 0; }
            .changelog-page .container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 1rem;
            }
            .chg-layout { padding: 24px; }
            .chg-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 24px;
                flex-wrap: wrap;
                gap: 12px;
            }
            .changelog-page__filter { margin-bottom: 24px; display: flex; gap: 0.75rem; align-items: flex-end; flex-wrap: wrap; }
            .changelog-page__filter label { display: block; font-weight: 500; margin-bottom: 0.25rem; color: #374151; }
            .changelog-page__filter select { padding: 0.5rem 0.75rem; border-radius: 0.5rem; border: 1px solid #e5e7eb; min-width: 180px; }
            .changelog-page__filter button { padding: 0.5rem 1rem; background: #2563eb; color: #fff; border: none; border-radius: 0.5rem; cursor: pointer; font-weight: 500; }
            .changelog-page__filter button:hover { background: #1d4ed8; }
            .chg-list { display: flex; flex-direction: column; gap: 0; }
            .chg-row {
                display: flex;
                gap: 54px;
                align-items: flex-start;
            }
            .chg-row:last-child { padding-bottom: 0; border-bottom: none; }
            .chg-row-version {
                flex-shrink: 0;
                width: 200px;
                padding: 24px 0;
                align-self: stretch;
                border-right: 1px solid #e5e7eb;
                box-sizing: border-box;
                text-align: center;
            }
            .chg-badge-latest {
                display: inline-block;
                background: #2563eb;
                color: #fff;
                font-size: 8px;
                font-weight: 700;
                letter-spacing: 0.5px;
                padding: 2px 8px;
                border-radius: 4px;
                margin-bottom: 6px;
                position: absolute;
                right: -10px;
                top: -8px;
            }
            .chg-version-pill {
                display: inline-block;
                padding: 8px 14px;
                border-radius: 8px;
                font-weight: 700;
                font-size: 15px;
                color: #374151;
                background: #fff;
                border: 1px solid #e5e7eb;
            }
            .chg-version-date { margin: 8px 0 0 0; font-size: 13px; color: #6b7280; }
            .chg-version-date i { margin-right: 6px; color: #9ca3af; }
            .chg-row .chg-card { flex: 1; min-width: 0; }
            .chg-card {
                background: #fff;
                border-radius: 12px;
                padding: 24px;
                margin: 24px 0;
                box-shadow: 0 1px 3px rgba(0,0,0,.08);
                transition: box-shadow 0.2s ease;
            }
            .chg-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,.1), 0 2px 6px rgba(0,0,0,.06); }
            a.chg-card {
                display: block;
                text-decoration: none;
                color: inherit;
                cursor: pointer;
            }
            a.chg-card:focus { outline: 2px solid #2563eb; outline-offset: 2px; }
            .chg-card-head {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 12px;
            }
            .chg-card-title {
                margin: 0 0 12px 0;
                font-size: 20px;
                font-weight: 700;
                color: #111827;
                line-height: 1.3;
                text-transform: capitalize;
            }
            .chg-card-arrow { color: #9ca3af; font-size: 14px; margin-top: 4px; opacity: 0; transition: opacity 0.2s ease; }
            .chg-card:hover .chg-card-arrow { opacity: 1; }
            .chg-card-desc {
                margin: 0 0 30px 0;
                font-size: 14px;
                line-height: 1.6;
                color: #6b7280;
            }
            .chg-card-changes { margin-bottom: 20px; }
            .chg-change-row {
                display: flex;
                align-items: center;
                gap: 10px;
                margin-bottom: 12px;
                flex-wrap: wrap;
            }
            .chg-change-row:last-child { margin-bottom: 0; }
            .chg-badge {
                flex-shrink: 0;
                display: inline-flex;
                align-items: center;
                gap: 4px;
                padding: 4px 10px;
                border-radius: 6px;
                font-size: 12px;
                font-weight: 600;
            }
            .chg-badge-breaking { background: #fef2f2; color: #b91c1c; }
            .chg-badge-feature { background: #dbeafe; color: #1d4ed8; }
            .chg-badge-improvement { background: #ffedd5; color: #c2410c; }
            .chg-badge-security { background: #ede9fe; color: #6d28d9; }
            .chg-badge-fix { background: #dcfce7; color: #15803d; }
            .chg-badge-default { background: #f3f4f6; color: #4b5563; }
            .chg-change-text { font-size: 14px; line-height: 1.5; color: #374151; }
            .chg-card-footer {
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 12px;
                padding-top: 16px;
                border-top: 1px solid #f3f4f6;
            }
            .chg-build-id { font-size: 12px; color: #9ca3af; font-family: monospace; }
            .chg-link-detail {
                color: #2563eb;
                font-size: 14px;
                font-weight: 500;
                opacity: 0;
                transition: opacity 0.2s ease;
            }
            .chg-card:hover .chg-link-detail { opacity: 1; }
            .chg-link-detail i { font-size: 12px; margin-left: 2px; }
            .chg-empty { color: #6b7280; padding: 2rem; text-align: center; }
            /* Pagination - rapi dan selaras dengan halaman */
            .changelog-public__pagination { margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e5e7eb; }
            .changelog-public__pagination nav {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: center;
                gap: 0.5rem;
            }
            .changelog-public__pagination nav > div:first-child {
                display: none;
            }
            .changelog-public__pagination nav > div:last-child {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                width: 100%;
            }
            .changelog-public__pagination nav > div:last-child > div:first-child p {
                margin: 0;
                font-size: 14px;
                color: #6b7280;
            }
            .changelog-public__pagination nav > div:last-child > div:last-child > span {
                display: inline-flex;
                align-items: center;
                gap: 0;
                border-radius: 8px;
                overflow: hidden;
            }
            .changelog-public__pagination nav a,
            .changelog-public__pagination nav span span {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-width: 2.5rem;
                height: 2.5rem;
                /* padding: 0 0.5rem; */
                /* border: 1px solid #e5e7eb; */
                background: #fff;
                color: #374151;
                text-decoration: none;
                font-size: 14px;
                font-weight: 500;
                transition: background .15s, border-color .15s, color .15s;
            }
            .changelog-public__pagination nav a:hover {
                background: #f9fafb;
                border-color: #d1d5db;
                color: #111827;
            }
            .changelog-public__pagination nav [aria-current="page"] span {
                background: #2563eb;
                color: #fff;
                border-color: #2563eb;
                cursor: default;
            }
            .changelog-public__pagination nav [aria-disabled="true"] span {
                color: #9ca3af;
                cursor: not-allowed;
                background: #f9fafb;
            }
            .changelog-public__pagination nav svg {
                width: 1.25rem;
                height: 1.25rem;
            }
            @media (max-width: 639px) {
                .changelog-public__pagination nav > div:first-child {
                    display: flex;
                    justify-content: center;
                    gap: 0.75rem;
                }
                .changelog-public__pagination nav > div:first-child a,
                .changelog-public__pagination nav > div:first-child span {
                    padding: 0.5rem 1rem;
                    border-radius: 8px;
                    border: 1px solid #e5e7eb;
                    background: #fff;
                    font-size: 14px;
                    color: #374151;
                }
                .changelog-public__pagination nav > div:first-child a:hover {
                    background: #f9fafb;
                }
                .changelog-public__pagination nav > div:last-child {
                    display: none;
                }
            }
            @media (max-width: 767px) {
                .chg-row { flex-direction: column; gap: 12px; }
                .chg-row-version { width: 100%; border-right: none; border-bottom: 1px solid #e5e7eb; padding-bottom: 12px; }
            }
        </style>
    @endpush
    <div class="changelog-page">
        <div class="container">
            <div class="chg-layout">
            <h1 class="chg-card-title" style="margin-bottom: 24px;">Release Notes</h1>

            <form method="GET" action="{{ route('changelog.public') }}" class="changelog-page__filter">
                @if(request()->query('application_id'))
                    <input type="hidden" name="application_id" value="{{ request()->query('application_id') }}" />
                @endif
                <div>
                    <label for="module">Module</label>
                    <select name="module" id="module">
                        <option value="">Semua module</option>
                        @foreach($modules as $m)
                            <option value="{{ $m->module_code }}" @selected($currentModule === $m->module_code)>{{ $m->name }} ({{ $m->module_code }})</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit">Filter</button>
            </form>

            @if($changelogs->isEmpty())
                <p class="chg-empty">Tidak ada data release notes yang perlu ditampilkan.</p>
            @else
                <div class="chg-list">
                    @foreach($changelogs as $index => $changelog)
                        @php
                            $verDisplay = $changelog->version ? (str_starts_with($changelog->version, 'v') ? $changelog->version : 'v' . $changelog->version) : '';
                            $detailsByType = $changelog->changelogDetails->groupBy('type');
                            $typeLabels = \App\Enums\ChangelogType::options();
                        @endphp
                        <div class="chg-row">
                            <div class="chg-row-version">
                                <div class="chg-version-pill">
                                    {{ $verDisplay }}
                                </div>
                                <p class="chg-version-date">
                                    <i class="fa fa-calendar-alt" aria-hidden="true"></i>
                                    {{ \Carbon\Carbon::parse($changelog->release_date)->translatedFormat('j F Y') }}
                                </p>
                            </div>

                            <a href="{{ route('changelog.public.show', $changelog->slug) }}" class="chg-card">
                                <div class="chg-card-head">
                                    <h3 class="chg-card-title">
                                        Release {{ $changelog->version }}@if($changelog->platform) - {{ $changelog->platform }}@endif
                                    </h3>
                                    <i class="fa fa-chevron-right chg-card-arrow" aria-hidden="true"></i>
                                </div>
                                @if($changelog->description)
                                    <div class="chg-card-desc">
                                    {!! strip_tags($changelog->description, '<p><img><br><strong><em><ul><li><ol><h1><h2><h3><h4><h5><h6>') !!}
                                    </div>
                                @endif
                                <div class="chg-card-changes">
                                    @foreach(\App\Enums\ChangelogType::displayOrder() as $type)
                                        @if(!$detailsByType->has($type)) @continue @endif
                                        @php $details = $detailsByType[$type]; @endphp
                                        @php
                                            $label = $typeLabels[$type] ?? ucfirst(str_replace('_', ' ', $type));
                                            $badgeClass = match($type) {
                                                'deprecation' => 'chg-badge-breaking',
                                                'new_feature' => 'chg-badge-feature',
                                                'improvement' => 'chg-badge-improvement',
                                                'security_update' => 'chg-badge-security',
                                                'bug_fix' => 'chg-badge-fix',
                                                default => 'chg-badge-default',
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
                                        @foreach($details as $detail)
                                            <div class="chg-change-row">
                                                <span class="chg-badge {{ $badgeClass }}">
                                                    <i class="fa {{ $icon }}" aria-hidden="true"></i> {{ $label }}
                                                </span>
                                                <span class="chg-change-text">{{ $detail->title }}</span>
                                            </div>
                                        @endforeach
                                    @endforeach
                                </div>
                                <div class="chg-card-footer">
                                    <span class="chg-build-id">{{ e($changelog->slug) }}</span>
                                    <span class="chg-link-detail">Lihat detail <i class="fa fa-chevron-right" aria-hidden="true"></i></span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                @if($changelogs->hasPages())
                    <div class="changelog-public__pagination">
                        {{ $changelogs->links() }}
                    </div>
                @endif
            @endif
            </div>
        </div>
    </div>
</x-quantum.layout>
