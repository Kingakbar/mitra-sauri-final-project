<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap"
        rel="stylesheet">
    <link rel="icon" href="{{ asset('asset/msuri.png') }}" type="image/png">
    @vite('resources/css/detail_artikel.css')
</head>

<body>

    <!-- NAV -->
    <header class="nav">
        <div class="nav-inner">
            <a class="navbar-brand d-flex align-items-center"
                href="\">
                <img src="{{ asset('asset/logosauri.png') }}" alt="Logo LPK MITRA SAURI"
                class="logo me-2" width="180">
            </a>
            <a href="/" class="nav-back">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2"
                    viewBox="0 0 24 24">
                    <path d="M15 18l-6-6 6-6" />
                </svg>
                Kembali
            </a>
        </div>
    </header>

    <!-- READING PROGRESS -->
    <div class="rp">
        <div class="rp-bar" id="rpBar"></div>
    </div>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-blob1"></div>
        <div class="hero-blob2"></div>
        <div class="hero-grid"></div>
        <div class="hero-content">
            <div class="hero-chip">
                <div class="hero-chip-dot"></div>
                Artikel
            </div>

            <h1>{{ $article->title }}</h1>

            @if ($article->excerpt)
                <p class="hero-excerpt">{{ $article->excerpt }}</p>
            @endif

            <div class="hero-pills">
                <div class="h-pill">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                    </svg>
                    {{ $article->published_at ? $article->published_at->format('d F Y') : $article->created_at->format('d F Y') }}
                </div>
                <div class="h-pill">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                    {{ number_format($article->views) }}
                </div>
                <div class="h-pill">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12,6 12,12 16,14" />
                    </svg>
                    {{ ceil(str_word_count(strip_tags($article->content)) / 200) }}
                </div>
            </div>
        </div>

        <div class="thumb-wrap">
            @if ($article->thumbnail)
                <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}">
            @else
                <div class="thumb-placeholder">
                    <svg width="64" height="64" fill="none" stroke="rgba(255,255,255,.3)" stroke-width="1.5"
                        viewBox="0 0 24 24">
                        <rect x="3" y="3" width="18" height="18" rx="3" />
                        <circle cx="8.5" cy="8.5" r="1.5" />
                        <polyline points="21,15 16,10 5,21" />
                    </svg>
                </div>
            @endif
        </div>

    </section>



    <!-- BODY -->
    <div class="body-wrap">

        <!-- ARTICLE -->
        <main>
            <div class="article-card">
                <div class="article-body">
                    <div class="prose">
                        {!! $article->content !!}
                    </div>
                </div>

                <div class="card-sep"></div>

                <div class="share-bar">
                    <span class="share-label">Bagikan</span>

                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                        target="_blank" class="sb sb-fb">
                        <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                        </svg>
                        Facebook
                    </a>

                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($article->title) }}"
                        target="_blank" class="sb sb-tw">
                        <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z" />
                        </svg>
                        Twitter
                    </a>

                    <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . request()->url()) }}"
                        target="_blank" class="sb sb-wa">
                        <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
                        </svg>
                        WhatsApp
                    </a>

                    <button class="sb sb-cp" onclick="copyLink()">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                            <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                        </svg>
                        Salin Link
                    </button>
                </div>
            </div>
        </main>

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <!-- INFO -->
            <div class="sc">
                <div class="sc-head">
                    <div class="sc-bar"></div>
                    <div class="sc-title">Informasi Artikel</div>
                </div>
                <div class="info-list">
                    <div class="info-row">
                        <div class="info-ico">
                            <svg width="16" height="16" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                        </div>
                        <div class="info-txt">
                            <strong>Tanggal Terbit</strong>
                            <span>{{ $article->published_at ? $article->published_at->format('d F Y') : $article->created_at->format('d F Y') }}</span>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-ico">
                            <svg width="16" height="16" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </div>
                        <div class="info-txt">
                            <strong>Total Pembaca</strong>
                            <span>{{ number_format($article->views) }} orang</span>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-ico">
                            <svg width="16" height="16" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12,6 12,12 16,14" />
                            </svg>
                        </div>
                        <div class="info-txt">
                            <strong>Estimasi Baca</strong>
                            <span>{{ ceil(str_word_count(strip_tags($article->content)) / 200) }} menit</span>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-ico">
                            <svg width="16" height="16" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">
                                <polyline points="4,7 4,4 20,4 20,7" />
                                <line x1="9" y1="20" x2="15" y2="20" />
                                <line x1="12" y1="4" x2="12" y2="20" />
                            </svg>
                        </div>
                        <div class="info-txt">
                            <strong>Jumlah Kata</strong>
                            <span>{{ number_format(str_word_count(strip_tags($article->content))) }} kata</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RELATED -->
            @if ($relatedArticles->count() > 0)
                <div class="sc">
                    <div class="sc-head">
                        <div class="sc-bar"></div>
                        <div class="sc-title">Artikel Lainnya</div>
                    </div>
                    <div class="rel-list">
                        @foreach ($relatedArticles as $related)
                            <a href="{{ route('detail.artikel', $related->slug) }}" class="rel-item">
                                @if ($related->thumbnail)
                                    <img src="{{ asset('storage/' . $related->thumbnail) }}"
                                        alt="{{ $related->title }}" class="rel-thumb">
                                @else
                                    <div class="rel-ph">
                                        <svg width="22" height="22" fill="none" stroke="#93BFFF"
                                            stroke-width="1.5" viewBox="0 0 24 24">
                                            <rect x="3" y="3" width="18" height="18" rx="3" />
                                            <circle cx="8.5" cy="8.5" r="1.5" />
                                            <polyline points="21,15 16,10 5,21" />
                                        </svg>
                                    </div>
                                @endif
                                <div class="rel-body">
                                    <div class="rel-title">{{ $related->title }}</div>
                                    <div class="rel-date">
                                        {{ $related->published_at ? $related->published_at->diffForHumans() : $related->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

        </aside>
    </div>

    <!-- TOAST -->
    <div class="toast" id="toast">🔗 Link berhasil disalin!</div>

    <script>
        // Progress bar
        const rpBar = document.getElementById('rpBar');
        window.addEventListener('scroll', () => {
            const h = document.documentElement;
            rpBar.style.width = Math.min((h.scrollTop / (h.scrollHeight - h.clientHeight)) * 100, 100) + '%';
        }, {
            passive: true
        });

        // Copy link
        function copyLink() {
            navigator.clipboard.writeText(window.location.href).then(() => {
                const t = document.getElementById('toast');
                t.classList.add('show');
                setTimeout(() => t.classList.remove('show'), 2800);
            });
        }
    </script>
</body>

</html>
