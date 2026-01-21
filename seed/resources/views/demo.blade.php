<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CTN Shop Demo</title>
  <style>
    :root {
      --bg: #f6f2ea;
      --ink: #1f1b16;
      --accent: #c37a3c;
      --accent-dark: #9b5f2f;
      --card: #ffffff;
      --muted: #7a6f64;
      --line: #eadfce;
    }
    body {
      font-family: "Georgia", "Times New Roman", serif;
      margin: 0;
      background: var(--bg);
      color: var(--ink);
    }
    header {
      background: #1f1b16;
      color: #fdf9f3;
      padding: 18px 40px;
    }
    .topbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
    }
    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .brand-mark {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      background: linear-gradient(135deg, #f1d2b4, #c37a3c);
      display: grid;
      place-items: center;
      color: #1f1b16;
      font-weight: 700;
    }
    header h1 {
      margin: 0;
      font-size: 28px;
      letter-spacing: 1px;
    }
    header p {
      margin: 6px 0 0;
      color: #d6c9ba;
      font-size: 14px;
    }
    nav {
      display: flex;
      gap: 16px;
      font-size: 13px;
      color: #d6c9ba;
    }
    nav a {
      color: inherit;
      text-decoration: none;
    }
    main {
      max-width: 980px;
      margin: 24px auto 80px;
      padding: 0 24px;
      display: grid;
      grid-template-columns: 1.1fr 0.9fr;
      gap: 24px;
    }
    .hero {
      background: linear-gradient(135deg, #fef9f2, #f0dfc7);
      border: 1px solid var(--line);
      border-radius: 18px;
      padding: 26px;
      position: relative;
      overflow: hidden;
    }
    .hero::after {
      content: "";
      position: absolute;
      width: 220px;
      height: 220px;
      right: -60px;
      top: -40px;
      background: radial-gradient(circle, rgba(195, 122, 60, 0.45), transparent 70%);
      pointer-events: none;
    }
    .hero h2 {
      margin: 0 0 8px;
      font-size: 22px;
    }
    .hero p {
      margin: 0;
      color: var(--muted);
      line-height: 1.6;
    }
    .hero-cta {
      margin-top: 16px;
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 14px;
      border-radius: 999px;
      border: 1px solid var(--accent);
      color: var(--accent-dark);
      text-decoration: none;
      font-size: 13px;
      background: #fff7ef;
    }
    .btn.primary {
      background: var(--accent);
      color: #fff;
      border-color: var(--accent);
    }
    .chips {
      margin-top: 14px;
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
    }
    .chip {
      font-size: 12px;
      padding: 4px 10px;
      border-radius: 999px;
      border: 1px solid #e6d8c6;
      background: #fff;
      color: #6c4b2a;
    }
    .products {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 16px;
      margin-top: 16px;
    }
    .product-card {
      background: var(--card);
      border-radius: 14px;
      padding: 16px;
      border: 1px solid #eee3d4;
    }
    .product-card h3 {
      margin: 0 0 6px;
      font-size: 16px;
    }
    .product-card p {
      margin: 0 0 8px;
      color: var(--muted);
      font-size: 13px;
    }
    .product-card .price {
      font-weight: 700;
      color: var(--accent);
    }
    .sidebar {
      display: grid;
      gap: 16px;
    }
    .panel {
      background: var(--card);
      border: 1px solid var(--line);
      border-radius: 14px;
      padding: 16px;
    }
    .panel h3 {
      margin: 0 0 8px;
      font-size: 16px;
    }
    .panel p {
      margin: 0;
      color: var(--muted);
      font-size: 13px;
      line-height: 1.6;
    }
    .badge {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 999px;
      background: #f2dfc8;
      color: #6c4b2a;
      font-size: 12px;
    }
    @media (max-width: 840px) {
      .topbar {
        flex-direction: column;
        align-items: flex-start;
      }
      main {
        grid-template-columns: 1fr;
      }
      .products {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <header>
    <div class="topbar">
      <div class="brand">
        <div class="brand-mark">CTN</div>
        <div>
          <h1>CTN Coffee Roastery</h1>
          <p>シンプルECデモ（本体サイト）</p>
        </div>
      </div>
      <nav>
        <a href="#">Beans</a>
        <a href="#">Gear</a>
        <a href="#">Gifts</a>
        <a href="#">About</a>
      </nav>
    </div>
  </header>
  <main>
    <section class="hero">
      <span class="badge">NEW SEASON</span>
      <h2>今週のおすすめ</h2>
      <p>季節限定の豆やギフトセットをピックアップ。実装デモなので商品は固定データです。</p>
      <div class="hero-cta">
        <a class="btn primary" href="#">今週のセットを見る</a>
        <a class="btn" href="#">人気ランキング</a>
      </div>
      <div class="chips">
        <span class="chip">深煎り</span>
        <span class="chip">ギフト</span>
        <span class="chip">器具</span>
        <span class="chip">限定</span>
      </div>
      <div class="products">
        <div class="product-card">
          <h3>CTN Coffee Beans</h3>
          <p>深煎りのブレンド豆 200g</p>
          <div class="price">¥1,200</div>
        </div>
        <div class="product-card">
          <h3>CTN Drip Bag Set</h3>
          <p>手軽に楽しめるドリップバッグ 10袋</p>
          <div class="price">¥900</div>
        </div>
        <div class="product-card">
          <h3>CTN Mug Cup</h3>
          <p>保温性の高いセラミックマグ</p>
          <div class="price">¥1,500</div>
        </div>
        <div class="product-card">
          <h3>CTN Tote Bag</h3>
          <p>毎日使えるキャンバストート</p>
          <div class="price">¥1,800</div>
        </div>
      </div>
    </section>
    <aside class="sidebar">
      <div class="panel">
        <h3>外部サイト向けウィジェット</h3>
        <p>下の検索UIは外部サイトに埋め込む想定のデモです。</p>
        <div id="ctn-widget"></div>
      </div>
      <div class="panel">
        <h3>お知らせ</h3>
        <p>本体サイトはEC風のUIで、外部サイトは検索UIのみで表示します。</p>
      </div>
    </aside>
  </main>
  <script src="/widget.js" data-target="#ctn-widget" data-title="商品検索" data-placeholder="商品名で検索" data-api="/api/products"></script>
</body>
</html>
