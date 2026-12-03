<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.ga4')
    <title>MESHu（メッシュ）｜無料・オープンソースのB2B受発注システム（マスタ不要・FAX脱却）</title>
    <meta name="description" content="MESHu（メッシュ）は、事前マスタ登録不要・取引先も月額0円で始められる日本発のオープンソース（AGPLv3）B2B受発注システムです。売りも買いもこれ1本で対等に直結し、FAX・紙伝票の打ち直しや取引先ごとのシステム乱立を解消します。">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">
    <link rel="canonical" href="https://meshu.org/">

    <!-- MESHu 統一 Favicon -->
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="apple-touch-icon" href="/icon-512.png">

    <!-- OGP / SNS共有最適化 -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="MESHu（メッシュ）">
    <meta property="og:locale" content="ja_JP">
    <meta property="og:url" content="https://meshu.org/">
    <meta property="og:title" content="MESHu（メッシュ）｜無料・オープンソースのB2B受発注システム">
    <meta property="og:description" content="売りも買いもこれ1本・取引先も月額0円。事前マスタ登録不要の鏡合わせ共有原簿で、FAXや紙伝票の打ち直し・受発注システム乱立を終わらせる日本発OSS。">

    <!-- Twitter / X Card -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:site" content="@meshu_org">
    <meta name="twitter:title" content="MESHu（メッシュ）｜無料・オープンソースのB2B受発注システム">
    <meta name="twitter:description" content="事前マスタ登録不要・取引先0円・売りも買いもこれ1本。FAX・紙伝票の二重入力と受発注システム乱立を解消する日本発OSS（AGPLv3）。">

    <!-- 構造化データ (JSON-LD: SoftwareApplication + Organization + FAQPage) -->
    @verbatim
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "SoftwareApplication",
          "name": "MESHu（メッシュ）",
          "alternateName": "MESHu B2B受発注プラットフォーム",
          "applicationCategory": "BusinessApplication",
          "operatingSystem": "Web",
          "url": "https://meshu.org/",
          "license": "https://www.gnu.org/licenses/agpl-3.0.html",
          "isAccessibleForFree": true,
          "inLanguage": "ja",
          "description": "事前マスタ登録不要・取引先も月額0円で利用できる日本発のオープンソース（AGPLv3）自律分散型B2B受発注システム。すべての企業が売り手・買い手の対等なノードとして直結し、鏡合わせの共有原簿でFAX・紙伝票の二重入力とシステム乱立を解消します。",
          "offers": {
            "@type": "Offer",
            "price": "0",
            "priceCurrency": "JPY"
          },
          "featureList": [
            "事前商品マスタ・単価マスタ登録不要（マスタレス・自由記述）",
            "売りも買いも1アカウントで対等に直結する多対多ネットワーク",
            "鏡合わせの共有原簿によるFAX・紙伝票の二重入力ゼロ化",
            "見積・相見積・見積回答・注文・注文回答のスマートフロー",
            "オープンソース（AGPLv3）による透明性の担保とDockerでの再現検証対応"
          ]
        },
        {
          "@type": "Organization",
          "name": "MESHu",
          "url": "https://meshu.org/",
          "sameAs": [
            "https://github.com/meshuoffice/MESHu-OSS",
            "https://zenn.dev/meshu",
            "https://x.com/meshu_org",
            "https://x.com/meshu_alisa"
          ]
        },
        {
          "@type": "VideoObject",
          "name": "【実画面デモ】FAX・打ち直しゼロの無料B2B受発注システム「MESHu」｜見積依頼〜受注承諾まで3分半で解説",
          "description": "買手と売手の2社間で、商品マスタの事前登録なしに見積依頼・見積回答・正式注文・受注承諾（取引成立）までが1本の共有原簿上で完結するMESHuの実画面操作デモ動画です。",
          "thumbnailUrl": "https://img.youtube.com/vi/cbzC-S_i_7c/maxresdefault.jpg",
          "uploadDate": "2026-11-29T18:00:00+09:00",
          "duration": "PT3M28S",
          "contentUrl": "https://www.youtube.com/watch?v=cbzC-S_i_7c",
          "embedUrl": "https://www.youtube-nocookie.com/embed/cbzC-S_i_7c"
        },
        {
          "@type": "FAQPage",
          "mainEntity": [
            {
              "@type": "Question",
              "name": "本当に取引先も月額無料で使えますか？",
              "acceptedAnswer": {
                "@type": "Answer",
                "text": "はい。MESHuはオープンソース（AGPLv3）として公開されているB2B受発注基盤であり、取引先への招待や受発注の基本利用に月額利用料はかかりません。高額なライセンス費用の壁をなくすことで、取引先にも気軽に導入してもらいやすい設計です。"
              }
            },
            {
              "@type": "Question",
              "name": "事前の商品マスタや単価マスタの登録は不要ですか？",
              "acceptedAnswer": {
                "@type": "Answer",
                "text": "不要です。MESHuは導入挫折の最大原因となる事前マスタ登録を前提としない「マスタレス・自由記述」設計を採用しています。機械工具・製造業・卸売商社など取扱品番や特注品が多い現場でも、FAXや紙伝票の代わりに初日からそのまま注文を流せます。"
              }
            },
            {
              "@type": "Question",
              "name": "得意先ごとにバラバラな受発注システムを導入させられていますが、1本化できますか？",
              "acceptedAnswer": {
                "@type": "Answer",
                "text": "はい。従来のBtoB ECや販売管理システムのような「売り手専有・買い手はゲスト」という構造ではなく、MESHuはすべての企業が売り手にも買い手にもなる対等なノードとして直結します。売りも買いも1つの画面・1つのIDに集約できるため、システム乱立と月額課金負担を解消できます。"
              }
            },
            {
              "@type": "Question",
              "name": "B2B受発注システムとしてセキュリティや他社データ分離は検証されていますか？",
              "acceptedAnswer": {
                "@type": "Answer",
                "text": "はい。マルチテナント環境における他社データへの不正アクセス（IDOR）防御や競合状態（二重発注攻撃）など複数シナリオのRed Teamセキュリティ検証を実施し、検証内容と結果をGitHub上で全面公開しています。"
              }
            }
          ]
        }
      ]
    }
    </script>
    @endverbatim

    <!-- Google Fonts: Inter & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    <!-- 追加セクション（比較表・FAQ・公式資産リンク）用スタイル -->
    <style>
        .seo-section {
            padding: 5.5rem 0;
        }
        .seo-section.bg-light {
            background-color: var(--color-bg-light);
        }
        .comparison-wrap {
            overflow-x: auto;
            border-radius: 16px;
            border: 1px solid var(--color-border);
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
        }
        .comparison-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 680px;
            text-align: left;
        }
        .comparison-table th,
        .comparison-table td {
            padding: 1.15rem 1.4rem;
            border-bottom: 1px solid var(--color-border);
            font-size: 0.95rem;
            line-height: 1.55;
            vertical-align: top;
        }
        .comparison-table thead th {
            background-color: #f1f5f9;
            color: var(--color-text-dark);
            font-weight: 700;
            font-size: 0.95rem;
        }
        .comparison-table th.col-meshu,
        .comparison-table td.col-meshu {
            background-color: rgba(79, 70, 229, 0.05);
            border-left: 2px solid var(--color-primary);
            border-right: 2px solid var(--color-primary);
        }
        .comparison-table thead th.col-meshu {
            background-color: var(--color-primary);
            color: #ffffff;
            border-top: 2px solid var(--color-primary);
        }
        .comparison-table tbody tr:last-child td {
            border-bottom: none;
        }
        .comparison-table tbody tr:last-child td.col-meshu {
            border-bottom: 2px solid var(--color-primary);
        }
        .comparison-table tbody th {
            font-weight: 700;
            color: var(--color-text-dark);
            background-color: #ffffff;
            width: 22%;
        }
        .tag-good {
            display: inline-block;
            color: #047857;
            background: #d1fae5;
            font-weight: 700;
            font-size: 0.8rem;
            padding: 0.15rem 0.55rem;
            border-radius: 6px;
            margin-bottom: 0.25rem;
        }
        .faq-list {
            max-width: 880px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .faq-item {
            background: #ffffff;
            border: 1px solid var(--color-border);
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            transition: var(--transition-smooth);
        }
        .faq-item[open] {
            border-color: var(--color-primary-light);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.08);
        }
        .faq-item summary {
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--color-text-dark);
            cursor: pointer;
            list-style: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }
        .faq-item summary::-webkit-details-marker {
            display: none;
        }
        .faq-item summary::after {
            content: "+";
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--color-primary);
            flex-shrink: 0;
        }
        .faq-item[open] summary::after {
            content: "−";
        }
        .faq-answer {
            margin-top: 0.9rem;
            padding-top: 0.9rem;
            border-top: 1px solid var(--color-border);
            color: var(--color-text-muted);
            font-size: 0.95rem;
            line-height: 1.75;
        }
        .resources-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.25rem;
            margin-top: 2rem;
        }
        .resource-card {
            display: block;
            text-decoration: none;
            background: #ffffff;
            border: 1px solid var(--color-border);
            border-radius: 12px;
            padding: 1.4rem;
            transition: var(--transition-smooth);
        }
        .resource-card:hover {
            border-color: var(--color-primary);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        }
        .resource-card h3 {
            font-size: 1.05rem;
            color: var(--color-text-dark);
            margin-bottom: 0.45rem;
        }
        .resource-card p {
            font-size: 0.88rem;
            color: var(--color-text-muted);
            line-height: 1.6;
        }
        .resource-badge {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--color-primary);
            background: rgba(79, 70, 229, 0.08);
            padding: 0.15rem 0.55rem;
            border-radius: 9999px;
            margin-bottom: 0.6rem;
        }
        .demo-video-wrap {
            max-width: 920px;
            margin: 0 auto;
            position: relative;
            aspect-ratio: 16 / 9;
            border-radius: 16px;
            overflow: hidden;
            background: #0f172a;
            border: 1px solid var(--color-border);
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.12);
        }
        .demo-video-wrap iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }
        .demo-chapters {
            max-width: 920px;
            margin: 1.5rem auto 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 0.75rem;
        }
        .demo-chapter-link {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.7rem 0.95rem;
            background: #ffffff;
            border: 1px solid var(--color-border);
            border-radius: 10px;
            text-decoration: none;
            color: var(--color-text-dark);
            font-size: 0.85rem;
            font-weight: 600;
            transition: var(--transition-smooth);
        }
        .demo-chapter-link:hover {
            border-color: var(--color-primary);
            color: var(--color-primary);
            transform: translateY(-1px);
        }
        .demo-chapter-time {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--color-primary);
            background: rgba(79, 70, 229, 0.08);
            padding: 0.15rem 0.45rem;
            border-radius: 6px;
            font-variant-numeric: tabular-nums;
            flex-shrink: 0;
        }
    </style>
</head>
<body>

    <!-- ヘッダー -->
    <header class="header">
        <div class="header-container">
            <a href="#" class="logo" aria-label="MESHu トップページ">
                <span class="logo-text">MESH<span class="logo-accent">u</span></span>
            </a>
            <nav class="nav" aria-label="メインナビゲーション">
                <a href="#demo" class="nav-link">操作デモ</a>
                <a href="#concept" class="nav-link">コンセプト</a>
                <a href="#features" class="nav-link">主な仕様</a>
                <a href="#comparison" class="nav-link">比較</a>
                <a href="#faq" class="nav-link">よくある質問</a>
                <a href="/whitepaper/" class="nav-link">技術白書</a>
            </nav>
            <div class="header-actions">
                <a href="{{ route('signup') }}" class="btn btn-primary btn-sm">無料で始める</a>
            </div>
        </div>
    </header>

    <main>
        <!-- ヒーローセクション -->
        <section class="hero">
            <div class="hero-bg-grid"></div>
            <div class="container hero-container">
                <div class="hero-content">
                    <span class="badge">日本発オープンソース（AGPLv3）｜無料B2B受発注プラットフォーム</span>
                    <h1 class="hero-title">
                        売りも買いもこれ1本。<br>
                        企業同士が対等に直結する<span class="text-gradient">無料B2B受発注</span>
                    </h1>
                    <p class="hero-lead">
                        <strong>MESHu（メッシュ）</strong>は、事前商品マスタ登録不要・取引先も月額0円で始められる自律分散型のB2B受発注システムです。FAXや紙伝票の打ち直し（二重入力）、取引先ごとにバラバラな受発注システムの乱立を終わらせ、すべての企業が対等につながる「公共のデジタル公道」を目指します。
                    </p>
                    <div class="hero-buttons">
                        <a href="{{ route('signup') }}" class="btn btn-primary btn-lg">無料でアカウント作成</a>
                        <a href="#demo" class="btn btn-outline btn-lg">▶ 3分半の操作デモを見る</a>
                    </div>
                </div>
                <div class="hero-visual">
                    <div class="mesh-network">
                        <!-- CSSとSVGによる網の目イメージのビジュアル -->
                        <svg viewBox="0 0 400 400" class="mesh-svg" role="img" aria-label="売り手と買い手の企業が網の目のように対等に直結するMESHuのネットワーク構造図">
                            <!-- 接続線 -->
                            <line x1="100" y1="100" x2="200" y2="80" stroke="rgba(99, 102, 241, 0.4)" stroke-width="2" />
                            <line x1="200" y1="80" x2="300" y2="150" stroke="rgba(99, 102, 241, 0.4)" stroke-width="2" />
                            <line x1="100" y1="100" x2="150" y2="250" stroke="rgba(99, 102, 241, 0.4)" stroke-width="2" />
                            <line x1="150" y1="250" x2="300" y2="280" stroke="rgba(99, 102, 241, 0.4)" stroke-width="2" />
                            <line x1="300" y1="150" x2="300" y2="280" stroke="rgba(99, 102, 241, 0.4)" stroke-width="2" />
                            <line x1="200" y1="80" x2="150" y2="250" stroke="rgba(99, 102, 241, 0.4)" stroke-width="2" />
                            <line x1="300" y1="150" x2="150" y2="250" stroke="rgba(99, 102, 241, 0.4)" stroke-width="2" />

                            <!-- ノード（企業） -->
                            <circle cx="100" cy="100" r="14" class="node node-buy" />
                            <circle cx="200" cy="80" r="16" class="node node-sell" />
                            <circle cx="300" cy="150" r="12" class="node node-buy" />
                            <circle cx="150" cy="250" r="18" class="node node-sell" />
                            <circle cx="300" cy="280" r="14" class="node node-buy" />

                            <!-- ノードラベル（属性） -->
                            <text x="100" y="104" text-anchor="middle" class="node-text">買</text>
                            <text x="200" y="84" text-anchor="middle" class="node-text">売</text>
                            <text x="300" y="154" text-anchor="middle" class="node-text">買</text>
                            <text x="150" y="254" text-anchor="middle" class="node-text">売</text>
                            <text x="300" y="284" text-anchor="middle" class="node-text">買</text>
                        </svg>
                    </div>
                </div>
            </div>
        </section>

        <!-- 実画面操作デモ動画セクション -->
        <section id="demo" class="seo-section bg-light">
            <div class="container">
                <div class="section-header">
                    <span class="section-tag">Live Demo</span>
                    <h2>3分半でわかる MESHu 実画面操作デモ</h2>
                    <p>買手（株式会社サンプル商事）と売手（株式会社テスト販売）の2社間で、事前マスタ登録なしの見積依頼から見積回答・正式注文・受注承諾までが1本の「共有原簿」上で完結する流れをご覧いただけます。</p>
                </div>

                <div class="demo-video-wrap">
                    <iframe
                        src="https://www.youtube-nocookie.com/embed/cbzC-S_i_7c?rel=0"
                        title="【実画面デモ】FAX・打ち直しゼロの無料B2B受発注システム「MESHu」｜見積依頼〜受注承諾まで3分半で解説"
                        loading="lazy"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin"
                        allowfullscreen>
                    </iframe>
                </div>

                <div class="demo-chapters" aria-label="デモ動画チャプター">
                    <a href="https://www.youtube.com/watch?v=cbzC-S_i_7c&t=6s" target="_blank" rel="noopener noreferrer" class="demo-chapter-link">
                        <span class="demo-chapter-time">0:06</span>
                        <span>STEP 1｜見積依頼（買手）</span>
                    </a>
                    <a href="https://www.youtube.com/watch?v=cbzC-S_i_7c&t=66s" target="_blank" rel="noopener noreferrer" class="demo-chapter-link">
                        <span class="demo-chapter-time">1:06</span>
                        <span>STEP 2｜見積回答（売手）</span>
                    </a>
                    <a href="https://www.youtube.com/watch?v=cbzC-S_i_7c&t=117s" target="_blank" rel="noopener noreferrer" class="demo-chapter-link">
                        <span class="demo-chapter-time">1:57</span>
                        <span>STEP 3｜正式注文（買手）</span>
                    </a>
                    <a href="https://www.youtube.com/watch?v=cbzC-S_i_7c&t=156s" target="_blank" rel="noopener noreferrer" class="demo-chapter-link">
                        <span class="demo-chapter-time">2:36</span>
                        <span>STEP 4｜受注承諾（売手）</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- コンセプトセクション -->
        <section id="concept" class="concept-section">
            <div class="container">
                <div class="section-header">
                    <span class="section-tag">Concept</span>
                    <h2>FAX・紙伝票・システム乱立を終わらせる3つの設計思想</h2>
                    <p>従来の受発注システムは「売り手が導入し、買い手はゲスト扱い」という非対称な設計でした。MESHuはすべての企業が「買う」と「売る」の両面で対等につながる自律分散型プロトコルです。</p>
                </div>

                <div class="concept-grid">
                    <div class="concept-card">
                        <div class="concept-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                            </svg>
                        </div>
                        <h3>対等な企業間リンク（売りも買いも1本）</h3>
                        <p>仕入先への「発注」も得意先からの「受注」も1つのアカウントに集約。取引先ごとに別々の専用サイトへログインし直す手間や月額課金の重複を解消します。</p>
                    </div>

                    <div class="concept-card">
                        <div class="concept-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3>事前マスタ登録不要・鏡合わせの共有原簿</h3>
                        <p>導入挫折の原因となる商品マスタ・単価マスタの事前登録は不要。発注側が入力した注文がそのまま受注側の画面に反映されるため、FAXや紙伝票の打ち直し・転記ミスがゼロになります。</p>
                    </div>

                    <div class="concept-card">
                        <div class="concept-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a19.94 19.94 0 01-3.128-1.5M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                        </div>
                        <h3>取引先0円・オープンソース（AGPLv3）</h3>
                        <p>特定ベンダーによる囲い込みを避けるため、ソースコードをAGPLv3で公開。取引先も月額無料で参加でき、企業間チャットや担当者別の権限管理も標準で利用できます。</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 特徴・仕様セクション -->
        <section id="features" class="features-section">
            <div class="container">
                <div class="section-header">
                    <span class="section-tag">Features</span>
                    <h2>現場の商習慣を壊さないB2B受発注の主な仕様</h2>
                    <p>見積もり・相見積から注文・納期回答まで。製造業・機械工具・卸売商社など多品種取引の現場をシンプルにカバーします。</p>
                </div>

                <div class="features-list">
                    <div class="feature-item">
                        <div class="feature-content">
                            <h3>01. 見積・相見積・注文のスマートフロー</h3>
                            <p>取引の流れは「見積 → 見積回答 → 注文 → 注文回答」の4ステップ。馴染みの取引先には見積を飛ばして注文から直接開始することも可能です。</p>
                            <ul class="feature-bullets">
                                <li><strong>相見積対応:</strong> 見積時は複数企業を同時指定（チェックボックス）</li>
                                <li><strong>注文の限定:</strong> 注文時は1社のみに確定送信（ラジオボタン）</li>
                                <li><strong>鏡合わせのデータ同期:</strong> 発注側が入力した明細がそのまま受注側へ即反映</li>
                            </ul>
                        </div>
                        <div class="feature-image">
                            <div class="flow-diagram">
                                <div class="flow-step">1. 見積依頼</div>
                                <div class="flow-arrow">↓</div>
                                <div class="flow-step">2. 見積回答</div>
                                <div class="flow-arrow">↓</div>
                                <div class="flow-step">3. 注文</div>
                                <div class="flow-arrow">↓</div>
                                <div class="flow-step flow-step-highlight">4. 注文回答（成立）</div>
                            </div>
                        </div>
                    </div>

                    <div class="feature-item feature-reverse">
                        <div class="feature-content">
                            <h3>02. 柔軟な組織・担当者マッピングと権限分離</h3>
                            <p>本支店構造の親・子会社設定や、従業員ごとの担当取引先割り当てにより、大手企業から中小企業まで実務に合わせた柔軟な運用が可能です。</p>
                            <ul class="feature-bullets">
                                <li><strong>親・子会社設定:</strong> 本社と拠点を階層化し、統合的な取引を支援</li>
                                <li><strong>担当者の割り当て:</strong> 従業員ごとに担当取引先をアサイン可能</li>
                                <li><strong>権限分離と安全な拒絶権:</strong> 全社共有・担当者限定の切替や、取引リンクの承認・否認管理</li>
                            </ul>
                        </div>
                        <div class="feature-image">
                            <div class="card-mockup">
                                <div class="mockup-header">
                                    <div class="mockup-dots"><span></span><span></span><span></span></div>
                                    <div class="mockup-title">担当者別取引先マッピング</div>
                                </div>
                                <div class="mockup-body">
                                    <div class="mockup-item"><span class="mockup-user">鈴木 担当</span> <span class="mockup-link">⇄ 取引先A社</span></div>
                                    <div class="mockup-item"><span class="mockup-user">田中 担当</span> <span class="mockup-link">⇄ 取引先B社, C社</span></div>
                                    <div class="mockup-item highlight"><span class="mockup-user">全社共有設定</span> <span class="mockup-link">⇄ 全取引先（管理者）</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 比較表セクション（SEO & AI検索引用最適化） -->
        <section id="comparison" class="seo-section bg-light">
            <div class="container">
                <div class="section-header">
                    <span class="section-tag">Comparison</span>
                    <h2>FAX・従来の有料B2B受発注システムとの比較</h2>
                    <p>なぜ「紙・FAXからの脱却」や「受発注システム導入」が中小企業の現場で進みにくいのか。MESHuとの構造的な違いを整理しました。</p>
                </div>

                <div class="comparison-wrap">
                    <table class="comparison-table">
                        <thead>
                            <tr>
                                <th scope="col">比較項目</th>
                                <th scope="col">FAX・紙伝票・電話</th>
                                <th scope="col">一般的な有料B2B受発注SaaS</th>
                                <th scope="col" class="col-meshu">MESHu（メッシュ）</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">初期・月額費用</th>
                                <td>紙代・トナー代・通信費・人件費が継続発生</td>
                                <td>初期費用＋月額数万円〜（取引先ごとに課金が増える場合あり）</td>
                                <td class="col-meshu"><span class="tag-good">無料 / OSS</span><br>オープンソース（AGPLv3）・取引先も月額0円で利用可能</td>
                            </tr>
                            <tr>
                                <th scope="row">事前商品マスタ登録</th>
                                <td>不要（手書き・独自書式でそのまま送れる）</td>
                                <td>必須（数千〜数万点の品番・単価登録で導入挫折しやすい）</td>
                                <td class="col-meshu"><span class="tag-good">マスタ不要</span><br>自由記述のマスタレス設計で初日から取引開始</td>
                            </tr>
                            <tr>
                                <th scope="row">取引先ごとの画面・ID</th>
                                <td>得意先ごとにバラバラな独自フォーマットの紙伝票を解読</td>
                                <td>売り手専有のため、取引先ごとに別システム・別IDが乱立</td>
                                <td class="col-meshu"><span class="tag-good">売りも買いも1本</span><br>全社が対等なノードとして1つの画面・1つのIDで完結</td>
                            </tr>
                            <tr>
                                <th scope="row">二重入力・転記ミス</th>
                                <td>発注側が印刷してFAXし、受注側がPCへ手入力で打ち直し</td>
                                <td>導入できた取引先のみ削減（未導入の相手はFAXが残る）</td>
                                <td class="col-meshu"><span class="tag-good">打ち直しゼロ</span><br>鏡合わせの共有原簿により、打った瞬間に相手の画面へ反映</td>
                            </tr>
                            <tr>
                                <th scope="row">透明性・ベンダーロックイン</th>
                                <td>なし（ただし属人化・データ活用不可）</td>
                                <td>ブラックボックス（価格改定・仕様変更リスク）</td>
                                <td class="col-meshu"><span class="tag-good">透明なOSS</span><br>AGPLv3でソースコード公開・手元のDocker環境で再現検証が可能</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- よくある質問セクション（FAQPage JSON-LDと完全連動） -->
        <section id="faq" class="seo-section">
            <div class="container">
                <div class="section-header">
                    <span class="section-tag">FAQ</span>
                    <h2>B2B受発注システム「MESHu」のよくある質問</h2>
                    <p>導入コスト、マスタ管理、システム乱立の解消、セキュリティ検証についてよくいただくご質問です。</p>
                </div>

                <div class="faq-list">
                    <details class="faq-item" open>
                        <summary>Q. 本当に取引先も月額無料で使えますか？</summary>
                        <div class="faq-answer">
                            はい。MESHuはオープンソース（AGPLv3）として公開されているB2B受発注基盤であり、取引先への招待や受発注の基本利用に月額利用料はかかりません。高額なライセンス費用の壁をなくすことで、取引先にも気軽に導入してもらいやすい設計です。
                        </div>
                    </details>

                    <details class="faq-item">
                        <summary>Q. 事前の商品マスタや単価マスタの登録は不要ですか？</summary>
                        <div class="faq-answer">
                            不要です。MESHuは導入挫折の最大原因となる事前マスタ登録を前提としない「マスタレス・自由記述」設計を採用しています。機械工具・製造業・卸売商社など取扱品番や特注品が多い現場でも、FAXや紙伝票の代わりに初日からそのまま注文を流せます。
                        </div>
                    </details>

                    <details class="faq-item">
                        <summary>Q. 得意先ごとにバラバラな受発注システムを導入させられていますが、1本化できますか？</summary>
                        <div class="faq-answer">
                            はい。従来のBtoB ECや販売管理システムのような「売り手専有・買い手はゲスト」という構造ではなく、MESHuはすべての企業が売り手にも買い手にもなる対等なノードとして直結します。売りも買いも1つの画面・1つのIDに集約できるため、システム乱立と月額課金負担を解消できます。
                        </div>
                    </details>

                    <details class="faq-item">
                        <summary>Q. B2B受発注システムとしてセキュリティや他社データ分離は検証されていますか？</summary>
                        <div class="faq-answer">
                            はい。マルチテナント環境における他社データへの不正アクセス（IDOR）防御や競合状態（二重発注攻撃）など複数シナリオのRed Teamセキュリティ検証を実施し、検証内容と結果をGitHub上で全面公開しています。
                        </div>
                    </details>
                </div>
            </div>
        </section>

        <!-- 公式ドキュメント・OSS資産セクション（E-E-A-T強化） -->
        <section id="resources" class="seo-section bg-light">
            <div class="container">
                <div class="section-header">
                    <span class="section-tag">Open Resources</span>
                    <h2>設計思想・ソースコード・セキュリティ検証を全面公開</h2>
                    <p>MESHuはブラックボックスなSaaSではありません。技術ホワイトペーパーからソースコード、セキュリティ監査記録まですべて公開しています。</p>
                </div>

                <div class="resources-grid">
                    <a href="/whitepaper/" class="resource-card">
                        <span class="resource-badge">Whitepaper</span>
                        <h3>技術白書（設計構想）</h3>
                        <p>自律分散型B2B商流プロトコル「MESHu」の全体像と、公共のデジタル公道を目指す背景を詳しく解説しています。</p>
                    </a>
                    <a href="https://github.com/meshuoffice/MESHu-OSS" target="_blank" rel="noopener noreferrer" class="resource-card">
                        <span class="resource-badge">GitHub / AGPLv3</span>
                        <h3>オープンソース・リポジトリ</h3>
                        <p>Laravelベースの最新ソースコードを公開。システムの透明性確認や手元のDocker環境での再現検証が可能です。</p>
                    </a>
                    <a href="https://github.com/meshuoffice/MESHu-OSS/blob/main/docs/security/alisa_custom_attack_plan.md" target="_blank" rel="noopener noreferrer" class="resource-card">
                        <span class="resource-badge">Security Audit</span>
                        <h3>Red Team セキュリティ検証記録</h3>
                        <p>他社データIDOR防御・競合状態テストなど、複数シナリオによるセキュリティ検証ログを全面公開しています。</p>
                    </a>
                    <a href="https://zenn.dev/meshu" target="_blank" rel="noopener noreferrer" class="resource-card">
                        <span class="resource-badge">Zenn Tech Articles</span>
                        <h3>技術記事・アーキテクチャ解説</h3>
                        <p>マスタレス設計、鏡合わせの共有原簿、AIと人間の二層設計など約9.7万字の設計思想を公開中です。</p>
                    </a>
                </div>
            </div>
        </section>

        <!-- CTAセクション -->
        <section class="cta-section">
            <div class="container cta-container">
                <h2>これからは、打った瞬間に届く受発注へ</h2>
                <p>事前マスタ登録なし・取引先も月額0円。今すぐアカウントを作成して、取引先とつながりましょう。</p>
                <a href="{{ route('signup') }}" class="btn btn-primary btn-lg">無料でアカウント作成</a>
            </div>
        </section>
    </main>

    <!-- フッター -->
    <footer id="contact" class="footer">
        <div class="container footer-container">
            <div class="footer-brand">
                <span class="logo-text">MESH<span class="logo-accent">u</span></span>
                <p>日本発・オープンソース（AGPLv3）の自律分散型B2B受発注プラットフォーム</p>
            </div>
            <div class="footer-links" style="display: flex; gap: 1.5rem; align-items: center; flex-wrap: wrap;">
                <a href="https://meshu.org" style="color: #94a3b8; text-decoration: none; font-size: 0.875rem;">公式サイト</a>
                <a href="/whitepaper/" style="color: #94a3b8; text-decoration: none; font-size: 0.875rem;">技術白書 (White Paper)</a>
                <a href="https://github.com/meshuoffice/MESHu-OSS" target="_blank" rel="noopener noreferrer" style="color: #94a3b8; text-decoration: none; font-size: 0.875rem;">GitHub (OSS)</a>
                <a href="https://zenn.dev/meshu" target="_blank" rel="noopener noreferrer" style="color: #94a3b8; text-decoration: none; font-size: 0.875rem;">Zenn 技術記事</a>
                <a href="https://meshu.org/llms.txt" style="color: #94a3b8; text-decoration: none; font-size: 0.875rem;">llms.txt</a>
                <a href="https://x.com/meshu_org" target="_blank" rel="noopener noreferrer" style="color: #94a3b8; text-decoration: none; font-size: 0.875rem; display: inline-flex; align-items: center; gap: 0.35rem;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                    </svg>
                    公式 𝕏 (@meshu_org)
                </a>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026{{ date('Y') > 2026 ? '-' . date('Y') : '' }} MESHu. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>
