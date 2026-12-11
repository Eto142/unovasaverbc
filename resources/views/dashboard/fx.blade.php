<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>FX Trading | {{env('APP_NAME')}}</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    *{box-sizing:border-box}
    body{margin:0;background:#f5f6fa;font-family:'Inter',system-ui,-apple-system,sans-serif;color:#1a1426;padding-bottom:80px}
    .page-wrap{max-width:1100px;margin:0 auto;padding:24px 20px 0}
    .alert{border-radius:12px;border:none;font-size:.9rem;font-weight:500;padding:14px 18px}
    .alert-danger{background:#fff0f0;color:#c41e1e}
    .alert-success{background:#eafaf0;color:#1d7a3a}
    .page-header{margin-bottom:28px}
    .page-header h1{font-size:1.65rem;font-weight:800;color:#1a1426;margin:0 0 4px}
    .page-header p{margin:0;color:#777;font-size:.92rem}

    /* Balance Banner */
    .balance-banner{background:linear-gradient(135deg,#1a1426 0%,#e51c24 60%,#AC39D4 100%);border-radius:18px;padding:32px 28px;color:#fff;position:relative;overflow:hidden;margin-bottom:24px}
    .balance-banner::before{content:'';position:absolute;width:260px;height:260px;border-radius:50%;background:rgba(255,255,255,.06);top:-80px;right:-60px}
    .balance-banner::after{content:'';position:absolute;width:140px;height:140px;border-radius:50%;background:rgba(255,255,255,.04);bottom:-40px;left:30px}
    .balance-banner *{position:relative;z-index:1}
    .bb-label{font-size:.8rem;text-transform:uppercase;letter-spacing:1.5px;opacity:.75;font-weight:600;margin-bottom:6px}
    .bb-amount{font-size:2.4rem;font-weight:800;letter-spacing:.5px;line-height:1.2}
    .bb-account{display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.15);border-radius:30px;padding:6px 14px;font-size:.82rem;font-weight:600;margin-top:14px;backdrop-filter:blur(4px)}
    .bb-account i{font-size:.9rem;cursor:pointer}

    /* Info strip */
    .info-strip{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;margin-bottom:24px}
    .info-card{background:#fff;border-radius:14px;padding:18px 20px;border:1px solid #eee;transition:box-shadow .25s ease}
    .info-card:hover{box-shadow:0 6px 18px rgba(0,0,0,.06)}
    .info-card .ic-label{font-size:.72rem;text-transform:uppercase;letter-spacing:1.2px;color:#999;font-weight:700;margin-bottom:6px}
    .info-card .ic-value{font-size:1rem;font-weight:700;color:#1a1426}

    /* Section card */
    .section-card{background:#fff;border-radius:16px;border:1px solid #eee;overflow:hidden;margin-bottom:24px}
    .section-card .sc-head{padding:20px 24px;border-bottom:1px solid #f0f0f0;display:flex;align-items:center;gap:12px}
    .section-card .sc-head .sc-icon{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:#fff;flex-shrink:0}
    .section-card .sc-head h3{font-size:1.05rem;font-weight:700;margin:0;color:#1a1426}
    .section-card .sc-head p{font-size:.82rem;color:#999;margin:0}
    .section-card .sc-body{padding:20px 24px}

    /* Tabs */
    .fx-tabs{display:flex;gap:4px;padding:0 24px;border-bottom:1px solid #f0f0f0;background:#fff}
    .fx-tabs .nav-link{border:none;background:none;color:#999;font-weight:600;font-size:.88rem;padding:14px 18px;border-bottom:2px solid transparent;cursor:pointer;transition:all .2s ease;border-radius:0}
    .fx-tabs .nav-link.active{color:#e51c24;border-bottom-color:#e51c24}
    .fx-tabs .nav-link:hover:not(.active){color:#1a1426}

    /* Search */
    .search-wrap{position:relative;margin-bottom:20px}
    .search-wrap i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#bbb;font-size:.95rem}
    .search-wrap input{padding-left:40px;border:2px solid #eee;border-radius:12px;background:#fafafa;font-size:.9rem;font-weight:500;height:44px;width:100%;outline:none;transition:all .2s ease}
    .search-wrap input:focus{border-color:#e51c24;background:#fff;box-shadow:0 0 0 4px rgba(229,28,36,.08)}
    .search-wrap input::placeholder{color:#bbb}

    /* Asset cards */
    .asset-card{background:#fff;border:2px solid #f0f0f0;border-radius:14px;padding:16px 18px;margin-bottom:12px;cursor:pointer;transition:all .25s ease;display:flex;align-items:center;gap:14px}
    .asset-card:hover{border-color:#e51c24;background:#fef7f7;transform:translateY(-2px);box-shadow:0 6px 16px rgba(229,28,36,.08)}
    .asset-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0}
    .stock-icon{background:#e3f2fd;color:#1565c0}
    .crypto-icon{background:#fff0f0;color:#e51c24}
    .forex-icon{background:#f0faf4;color:#1d7a3a}
    .asset-name{font-size:.95rem;font-weight:700;margin:0 0 2px;color:#1a1426}
    .asset-symbol{font-size:.78rem;color:#999;font-weight:600}
    .asset-price{font-size:.95rem;font-weight:700;color:#1a1426;text-align:right}
    .price-change-up{font-size:.78rem;font-weight:600;color:#1d7a3a;text-align:right}
    .price-change-down{font-size:.78rem;font-weight:600;color:#c41e1e;text-align:right}
    .asset-arrow{margin-left:auto;color:#ddd;font-size:1rem;transition:all .2s ease}
    .asset-card:hover .asset-arrow{color:#e51c24}

    /* Quick actions sidebar */
    .quick-actions{display:flex;flex-direction:column;gap:14px}
    .qa-card{border-radius:14px;padding:18px 20px;color:#fff;text-decoration:none;display:flex;align-items:center;gap:14px;transition:all .25s ease;position:relative;overflow:hidden}
    .qa-card:hover{transform:translateY(-3px);box-shadow:0 10px 24px rgba(0,0,0,.15);color:#fff}
    .qa-card::before{content:'';position:absolute;top:0;right:0;width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,.1);transform:translate(20px,-20px)}
    .qa-card .qa-icon{width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0}
    .qa-card .qa-label{font-size:.95rem;font-weight:600;position:relative}
    .qa-card .qa-arr{margin-left:auto;opacity:.6;font-size:1rem;position:relative}
    .qa-deposit{background:linear-gradient(135deg,#e51c24,#AC39D4)}
    .qa-transactions{background:linear-gradient(135deg,#1dab56,#2BC155)}
    .qa-transfer{background:linear-gradient(135deg,#1a1426,#3a2060)}

    /* Chart container */
    .chart-card{background:#fff;border-radius:16px;border:1px solid #eee;overflow:hidden;margin-bottom:24px}
    .chart-card .chart-head{padding:20px 24px;border-bottom:1px solid #f0f0f0;display:flex;align-items:center;gap:12px}
    .chart-card .chart-head .sc-icon{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:#fff;flex-shrink:0;background:linear-gradient(135deg,#1565c0,#42a5f5)}
    .chart-card .chart-head h3{font-size:1.05rem;font-weight:700;margin:0;color:#1a1426}
    .chart-card .chart-head p{font-size:.82rem;color:#999;margin:0}

    /* Modal */
    .modal-content{border:none;border-radius:18px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.2)}
    .modal-header{background:linear-gradient(135deg,#1a1426 0%,#e51c24 60%,#AC39D4 100%);padding:24px 28px;border:none}
    .modal-header .modal-title{color:#fff;font-weight:700;font-size:1.15rem}
    .modal-header .btn-close{filter:brightness(0) invert(1);opacity:.7}
    .modal-header .btn-close:hover{opacity:1}
    .modal-body{padding:28px}
    .modal-footer{padding:0 28px 28px;border:none}
    .modal-body .form-label{font-size:.82rem;font-weight:700;color:#555;text-transform:uppercase;letter-spacing:.8px;margin-bottom:8px}
    .modal-body .form-control,.modal-body .form-select{border:2px solid #eee;border-radius:12px;padding:12px 16px;font-size:.95rem;font-weight:500;transition:all .2s ease;background:#fafafa}
    .modal-body .form-control:focus,.modal-body .form-select:focus{border-color:#e51c24;background:#fff;box-shadow:0 0 0 4px rgba(229,28,36,.1)}
    .modal-body .form-control::placeholder{color:#bbb}

    /* Trade type toggle */
    .trade-toggle{display:flex;background:#f5f6fa;border-radius:12px;padding:4px;margin-bottom:20px;gap:4px}
    .trade-toggle button{flex:1;border:none;background:none;border-radius:9px;padding:10px;font-size:.88rem;font-weight:700;color:#999;transition:all .2s ease;cursor:pointer}
    .trade-toggle button.active-buy{background:#fff;color:#1d7a3a;box-shadow:0 2px 8px rgba(0,0,0,.08)}
    .trade-toggle button.active-sell{background:#fff;color:#e51c24;box-shadow:0 2px 8px rgba(0,0,0,.08)}

    /* Buttons */
    .btn-trade-buy{background:linear-gradient(135deg,#1dab56,#2BC155);color:#fff;border:none;border-radius:12px;padding:14px;font-size:1rem;font-weight:700;width:100%;transition:all .25s ease}
    .btn-trade-buy:hover{box-shadow:0 8px 20px rgba(29,171,86,.35);transform:translateY(-2px);color:#fff}
    .btn-trade-sell{background:linear-gradient(135deg,#e51c24,#AC39D4);color:#fff;border:none;border-radius:12px;padding:14px;font-size:1rem;font-weight:700;width:100%;transition:all .25s ease}
    .btn-trade-sell:hover{box-shadow:0 8px 20px rgba(229,28,36,.35);transform:translateY(-2px);color:#fff}

    /* Section sub-heading */
    .sub-heading{font-size:.78rem;text-transform:uppercase;letter-spacing:1.2px;color:#999;font-weight:700;margin-bottom:14px}

    @media(max-width:767px){.page-wrap{padding:16px 14px 0}.bb-amount{font-size:1.8rem}.balance-banner{padding:24px 20px}.side-col{margin-top:8px}}
    @media(max-width:576px){.bb-amount{font-size:1.5rem}.info-strip{grid-template-columns:1fr 1fr}}
  </style>
</head>
<body>

@if (session('error'))
  <div class="page-wrap" style="padding-bottom:0">
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <i class="bi bi-exclamation-circle me-2"></i><strong>Error!</strong> {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  </div>
@elseif (session('success'))
  <div class="page-wrap" style="padding-bottom:0">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="bi bi-check-circle me-2"></i><strong>Success!</strong> {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  </div>
@endif

<div class="page-wrap">

  <div class="page-header">
    <h1>FX Trading</h1>
    <p>Trade stocks, crypto, and forex from your account</p>
  </div>

  <div class="row g-4">
    <div class="col-lg-8">

      <!-- Balance Banner -->
      <div class="balance-banner">
        <div class="bb-label">Available Balance</div>
        <div class="bb-amount">{{Auth::user()->currency}}{{number_format($balance, 2, '.', ',')}}</div>
        <div class="bb-account">
          <i class="bi bi-wallet2"></i>
          <span id="accountNumber">{{Auth::user()->a_number}}</span>
          <i class="bi bi-copy" id="copyIcon" onclick="copyAccountNumber()" title="Copy account number"></i>
        </div>
      </div>

      <!-- Market Chart -->
      <div class="chart-card">
        <div class="chart-head">
          <div class="sc-icon"><i class="bi bi-graph-up-arrow"></i></div>
          <div>
            <h3>Live Market Chart</h3>
            <p>Real-time price data powered by TradingView</p>
          </div>
        </div>
        <div style="border-radius:0 0 16px 16px;overflow:hidden">
          <div class="tradingview-widget-container">
            <div id="tradingview_chart"></div>
            <script type="text/javascript" src="https://s3.tradingview.com/tv.js"></script>
            <script type="text/javascript">
              new TradingView.widget({
                "width": "100%",
                "height": 380,
                "symbol": "NASDAQ:AAPL",
                "interval": "D",
                "timezone": "Etc/UTC",
                "theme": "light",
                "style": "1",
                "locale": "en",
                "allow_symbol_change": true,
                "container_id": "tradingview_chart"
              });
            </script>
          </div>
        </div>
      </div>

      <!-- Asset Tabs & List -->
      <div class="section-card">
        <div class="sc-head">
          <div class="sc-icon" style="background:linear-gradient(135deg,#e51c24,#AC39D4)">
            <i class="bi bi-bar-chart-line"></i>
          </div>
          <div>
            <h3>Markets</h3>
            <p>Click any asset to place a trade</p>
          </div>
        </div>

        <!-- Tabs -->
        <div class="fx-tabs" id="fxTab" role="tablist">
          <button class="nav-link active" id="stocks-tab" data-bs-toggle="tab" data-bs-target="#stocks" type="button" role="tab">
            <i class="bi bi-bar-chart me-1"></i>Stocks
          </button>
          <button class="nav-link" id="crypto-tab" data-bs-toggle="tab" data-bs-target="#crypto" type="button" role="tab">
            <i class="bi bi-currency-bitcoin me-1"></i>Crypto
          </button>
          <button class="nav-link" id="forex-tab" data-bs-toggle="tab" data-bs-target="#forex" type="button" role="tab">
            <i class="bi bi-globe me-1"></i>Forex
          </button>
        </div>

        <div class="sc-body">
          <!-- Search -->
          <div class="search-wrap">
            <i class="bi bi-search"></i>
            <input type="text" id="assetSearch" placeholder="Search assets..." autocomplete="off">
          </div>

          <!-- Tab Content -->
          <div class="tab-content" id="fxTabContent">

            <!-- Stocks -->
            <div class="tab-pane fade show active" id="stocks" role="tabpanel">
              <div class="sub-heading">Popular Stocks</div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="AAPL">
                <div class="asset-icon stock-icon"><i class="bi bi-apple"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">Apple Inc.</div>
                  <div class="asset-symbol">AAPL</div>
                </div>
                <div>
                  <div class="asset-price">$189.98</div>
                  <div class="price-change-up">+2.34%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="TSLA">
                <div class="asset-icon stock-icon"><i class="bi bi-lightning-charge"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">Tesla Inc.</div>
                  <div class="asset-symbol">TSLA</div>
                </div>
                <div>
                  <div class="asset-price">$248.42</div>
                  <div class="price-change-down">-1.25%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="AMZN">
                <div class="asset-icon stock-icon"><i class="bi bi-cart"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">Amazon.com</div>
                  <div class="asset-symbol">AMZN</div>
                </div>
                <div>
                  <div class="asset-price">$178.75</div>
                  <div class="price-change-up">+0.87%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="MSFT">
                <div class="asset-icon stock-icon"><i class="bi bi-windows"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">Microsoft Corp.</div>
                  <div class="asset-symbol">MSFT</div>
                </div>
                <div>
                  <div class="asset-price">$415.32</div>
                  <div class="price-change-up">+1.12%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="GOOGL">
                <div class="asset-icon stock-icon"><i class="bi bi-google"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">Alphabet Inc.</div>
                  <div class="asset-symbol">GOOGL</div>
                </div>
                <div>
                  <div class="asset-price">$172.45</div>
                  <div class="price-change-down">-0.43%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="NVDA">
                <div class="asset-icon stock-icon"><i class="bi bi-cpu"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">NVIDIA Corp.</div>
                  <div class="asset-symbol">NVDA</div>
                </div>
                <div>
                  <div class="asset-price">$875.40</div>
                  <div class="price-change-up">+3.21%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="META">
                <div class="asset-icon stock-icon"><i class="bi bi-person-badge"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">Meta Platforms</div>
                  <div class="asset-symbol">META</div>
                </div>
                <div>
                  <div class="asset-price">$502.18</div>
                  <div class="price-change-up">+0.95%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="JPM">
                <div class="asset-icon stock-icon"><i class="bi bi-bank"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">JPMorgan Chase</div>
                  <div class="asset-symbol">JPM</div>
                </div>
                <div>
                  <div class="asset-price">$196.74</div>
                  <div class="price-change-down">-0.18%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="NFLX">
                <div class="asset-icon stock-icon"><i class="bi bi-play-circle"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">Netflix Inc.</div>
                  <div class="asset-symbol">NFLX</div>
                </div>
                <div>
                  <div class="asset-price">$634.90</div>
                  <div class="price-change-up">+1.44%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="V">
                <div class="asset-icon stock-icon"><i class="bi bi-credit-card"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">Visa Inc.</div>
                  <div class="asset-symbol">V</div>
                </div>
                <div>
                  <div class="asset-price">$278.63</div>
                  <div class="price-change-up">+0.54%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>
            </div>

            <!-- Crypto -->
            <div class="tab-pane fade" id="crypto" role="tabpanel">
              <div class="sub-heading">Popular Cryptos</div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="BTC">
                <div class="asset-icon crypto-icon"><i class="bi bi-currency-bitcoin"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">Bitcoin</div>
                  <div class="asset-symbol">BTC</div>
                </div>
                <div>
                  <div class="asset-price">$67,245.32</div>
                  <div class="price-change-up">+3.42%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="ETH">
                <div class="asset-icon crypto-icon"><i class="bi bi-currency-ethereum"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">Ethereum</div>
                  <div class="asset-symbol">ETH</div>
                </div>
                <div>
                  <div class="asset-price">$3,512.76</div>
                  <div class="price-change-up">+1.87%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="SOL">
                <div class="asset-icon crypto-icon"><i class="bi bi-currency-exchange"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">Solana</div>
                  <div class="asset-symbol">SOL</div>
                </div>
                <div>
                  <div class="asset-price">$187.34</div>
                  <div class="price-change-down">-0.65%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="BNB">
                <div class="asset-icon crypto-icon"><i class="bi bi-coin"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">BNB</div>
                  <div class="asset-symbol">BNB</div>
                </div>
                <div>
                  <div class="asset-price">$598.20</div>
                  <div class="price-change-up">+1.03%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="XRP">
                <div class="asset-icon crypto-icon"><i class="bi bi-arrow-left-right"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">XRP</div>
                  <div class="asset-symbol">XRP</div>
                </div>
                <div>
                  <div class="asset-price">$0.6134</div>
                  <div class="price-change-up">+2.15%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="ADA">
                <div class="asset-icon crypto-icon"><i class="bi bi-currency-exchange"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">Cardano</div>
                  <div class="asset-symbol">ADA</div>
                </div>
                <div>
                  <div class="asset-price">$0.4872</div>
                  <div class="price-change-down">-0.31%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="DOGE">
                <div class="asset-icon crypto-icon"><i class="bi bi-emoji-smile"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">Dogecoin</div>
                  <div class="asset-symbol">DOGE</div>
                </div>
                <div>
                  <div class="asset-price">$0.1623</div>
                  <div class="price-change-up">+5.42%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="AVAX">
                <div class="asset-icon crypto-icon"><i class="bi bi-lightning-charge"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">Avalanche</div>
                  <div class="asset-symbol">AVAX</div>
                </div>
                <div>
                  <div class="asset-price">$38.90</div>
                  <div class="price-change-up">+1.78%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="LINK">
                <div class="asset-icon crypto-icon"><i class="bi bi-link-45deg"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">Chainlink</div>
                  <div class="asset-symbol">LINK</div>
                </div>
                <div>
                  <div class="asset-price">$17.54</div>
                  <div class="price-change-down">-0.92%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="LTC">
                <div class="asset-icon crypto-icon"><i class="bi bi-currency-bitcoin"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">Litecoin</div>
                  <div class="asset-symbol">LTC</div>
                </div>
                <div>
                  <div class="asset-price">$84.20</div>
                  <div class="price-change-up">+0.67%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>
            </div>

            <!-- Forex -->
            <div class="tab-pane fade" id="forex" role="tabpanel">
              <div class="sub-heading">Major Currency Pairs</div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="EUR/USD">
                <div class="asset-icon forex-icon"><i class="bi bi-globe"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">Euro / US Dollar</div>
                  <div class="asset-symbol">EUR/USD</div>
                </div>
                <div>
                  <div class="asset-price">1.0854</div>
                  <div class="price-change-up">+0.12%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="GBP/USD">
                <div class="asset-icon forex-icon"><i class="bi bi-globe"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">British Pound / US Dollar</div>
                  <div class="asset-symbol">GBP/USD</div>
                </div>
                <div>
                  <div class="asset-price">1.2678</div>
                  <div class="price-change-down">-0.08%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="USD/JPY">
                <div class="asset-icon forex-icon"><i class="bi bi-globe"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">US Dollar / Japanese Yen</div>
                  <div class="asset-symbol">USD/JPY</div>
                </div>
                <div>
                  <div class="asset-price">156.32</div>
                  <div class="price-change-up">+0.24%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="USD/CHF">
                <div class="asset-icon forex-icon"><i class="bi bi-globe"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">US Dollar / Swiss Franc</div>
                  <div class="asset-symbol">USD/CHF</div>
                </div>
                <div>
                  <div class="asset-price">0.8921</div>
                  <div class="price-change-down">-0.09%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="AUD/USD">
                <div class="asset-icon forex-icon"><i class="bi bi-globe"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">Australian Dollar / US Dollar</div>
                  <div class="asset-symbol">AUD/USD</div>
                </div>
                <div>
                  <div class="asset-price">0.6543</div>
                  <div class="price-change-up">+0.18%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="USD/CAD">
                <div class="asset-icon forex-icon"><i class="bi bi-globe"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">US Dollar / Canadian Dollar</div>
                  <div class="asset-symbol">USD/CAD</div>
                </div>
                <div>
                  <div class="asset-price">1.3612</div>
                  <div class="price-change-up">+0.07%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="NZD/USD">
                <div class="asset-icon forex-icon"><i class="bi bi-globe"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">New Zealand Dollar / US Dollar</div>
                  <div class="asset-symbol">NZD/USD</div>
                </div>
                <div>
                  <div class="asset-price">0.5987</div>
                  <div class="price-change-down">-0.22%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="EUR/GBP">
                <div class="asset-icon forex-icon"><i class="bi bi-globe"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">Euro / British Pound</div>
                  <div class="asset-symbol">EUR/GBP</div>
                </div>
                <div>
                  <div class="asset-price">0.8534</div>
                  <div class="price-change-up">+0.05%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="EUR/JPY">
                <div class="asset-icon forex-icon"><i class="bi bi-globe"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">Euro / Japanese Yen</div>
                  <div class="asset-symbol">EUR/JPY</div>
                </div>
                <div>
                  <div class="asset-price">169.74</div>
                  <div class="price-change-up">+0.33%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="GBP/JPY">
                <div class="asset-icon forex-icon"><i class="bi bi-globe"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">British Pound / Japanese Yen</div>
                  <div class="asset-symbol">GBP/JPY</div>
                </div>
                <div>
                  <div class="asset-price">198.41</div>
                  <div class="price-change-up">+0.26%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>

              <div class="asset-card clickable" data-bs-toggle="modal" data-bs-target="#tradeModal" data-asset="XAU/USD">
                <div class="asset-icon forex-icon"><i class="bi bi-gem"></i></div>
                <div class="flex-grow-1">
                  <div class="asset-name">Gold / US Dollar</div>
                  <div class="asset-symbol">XAU/USD</div>
                </div>
                <div>
                  <div class="asset-price">2,318.50</div>
                  <div class="price-change-up">+0.61%</div>
                </div>
                <i class="bi bi-chevron-right asset-arrow"></i>
              </div>
            </div>

          </div><!-- /tab-content -->
        </div><!-- /sc-body -->
      </div><!-- /section-card -->

      <!-- Account Info Strip -->
      <div class="info-strip">
        <div class="info-card">
          <div class="ic-label">Account Holder</div>
          <div class="ic-value">{{Auth::user()->first_name}} {{Auth::user()->last_name}}</div>
        </div>
        <div class="info-card">
          <div class="ic-label">Account Type</div>
          <div class="ic-value">{{Auth::user()->account_type}}</div>
        </div>
        <div class="info-card">
          <div class="ic-label">Account Number</div>
          <div class="ic-value" style="font-family:'Courier New',monospace;letter-spacing:1.5px">{{Auth::user()->a_number}}</div>
        </div>
      </div>

    </div><!-- /col-lg-8 -->

    <div class="col-lg-4 side-col">
      <div class="quick-actions">
        <a href="{{ route('deposit') }}" class="qa-card qa-deposit">
          <div class="qa-icon"><i class="bi bi-plus-circle"></i></div>
          <span class="qa-label">Fund Account</span>
          <i class="bi bi-chevron-right qa-arr"></i>
        </a>
        <a href="{{ route('bank') }}" class="qa-card qa-transfer">
          <div class="qa-icon"><i class="bi bi-arrow-left-right"></i></div>
          <span class="qa-label">Bank Transfer</span>
          <i class="bi bi-chevron-right qa-arr"></i>
        </a>
        <a href="{{ route('transactions') }}" class="qa-card qa-transactions">
          <div class="qa-icon"><i class="bi bi-receipt"></i></div>
          <span class="qa-label">View Transactions</span>
          <i class="bi bi-chevron-right qa-arr"></i>
        </a>
      </div>
    </div>

  </div><!-- /row -->
</div><!-- /page-wrap -->

<!-- Trade Modal -->
<div class="modal fade" id="tradeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="POST" action="{{ route('trades.store') }}">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="tradeModalTitle"><i class="bi bi-bar-chart-line me-2"></i>Place Order</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="asset_symbol" id="assetSymbolInput">
          <input type="hidden" name="asset_name" id="assetNameInput">
          <input type="hidden" name="type" id="tradeTypeInput" value="buy">

          <div class="trade-toggle mb-4">
            <button type="button" id="buyBtn" class="active-buy">
              <i class="bi bi-arrow-up-circle me-1"></i>Buy
            </button>
            <button type="button" id="sellBtn">
              <i class="bi bi-arrow-down-circle me-1"></i>Sell
            </button>
          </div>

          <div class="mb-3">
            <label class="form-label">Amount (USD)</label>
            <input type="number" name="amount_usd" class="form-control" id="tradeAmount" placeholder="0.00" required min="1" step="0.01">
          </div>

          <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control" id="tradeQuantity" placeholder="0" required min="0.0001" step="any">
          </div>

          <div class="mb-3">
            <label class="form-label">Order Type</label>
            <select class="form-select" name="order_type" id="orderType" required>
              <option value="market">Market Order</option>
              <option value="limit">Limit Order</option>
              <option value="stop">Stop Order</option>
            </select>
          </div>

          <div class="mb-3" id="limitPriceContainer" style="display:none">
            <label class="form-label">Limit Price</label>
            <input type="number" name="limit_price" class="form-control" id="limitPrice" placeholder="0.00" step="0.0001">
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn-trade-buy w-100" type="submit" id="placeOrderBtn">Place Order</button>
        </div>
      </form>
    </div>
  </div>
</div>

@include('dashboard.footer')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function copyAccountNumber() {
    const accNum = document.getElementById('accountNumber').innerText;
    const icon = document.getElementById('copyIcon');
    navigator.clipboard.writeText(accNum).then(() => {
      icon.classList.replace('bi-copy', 'bi-check2');
      setTimeout(() => icon.classList.replace('bi-check2', 'bi-copy'), 2000);
    });
  }

  document.addEventListener('DOMContentLoaded', function () {

    // Bootstrap tooltips
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));

    // Buy / Sell toggle
    const buyBtn = document.getElementById('buyBtn');
    const sellBtn = document.getElementById('sellBtn');
    const typeInput = document.getElementById('tradeTypeInput');
    const placeBtn = document.getElementById('placeOrderBtn');

    buyBtn.addEventListener('click', () => {
      buyBtn.className = 'active-buy';
      sellBtn.className = '';
      typeInput.value = 'buy';
      placeBtn.className = 'btn-trade-buy w-100';
    });

    sellBtn.addEventListener('click', () => {
      sellBtn.className = 'active-sell';
      buyBtn.className = '';
      typeInput.value = 'sell';
      placeBtn.className = 'btn-trade-sell w-100';
    });

    // Show/hide limit price
    const orderType = document.getElementById('orderType');
    const limitContainer = document.getElementById('limitPriceContainer');
    orderType.addEventListener('change', function () {
      limitContainer.style.display = this.value === 'limit' ? 'block' : 'none';
    });

    // Populate modal from clicked asset card
    const tradeModal = document.getElementById('tradeModal');
    tradeModal.addEventListener('show.bs.modal', function (event) {
      const card = event.relatedTarget;
      const symbol = card.getAttribute('data-asset');
      const name = card.querySelector('.asset-name').innerText;
      document.getElementById('assetSymbolInput').value = symbol;
      document.getElementById('assetNameInput').value = name;
      document.getElementById('tradeModalTitle').innerHTML = `<i class="bi bi-bar-chart-line me-2"></i>Trade ${symbol}`;
    });

    // Live search filter
    document.getElementById('assetSearch').addEventListener('input', function () {
      const q = this.value.toLowerCase();
      document.querySelectorAll('.asset-card').forEach(card => {
        const name = card.querySelector('.asset-name').innerText.toLowerCase();
        const symbol = card.querySelector('.asset-symbol').innerText.toLowerCase();
        card.style.display = (name.includes(q) || symbol.includes(q)) ? '' : 'none';
      });
    });

  });
</script>

<!-- Live price updates -->
<script>
function updatePrices() {
  // Stocks: Financial Modeling Prep
  const stockSymbols = ['AAPL', 'TSLA', 'AMZN'];
  fetch(`https://financialmodelingprep.com/api/v3/quote/${stockSymbols.join(',')}?apikey=demo`)
    .then(res => res.json())
    .then(data => {
      data.forEach(stock => {
        const card = document.querySelector(`[data-asset="${stock.symbol}"]`);
        if (!card) return;
        const priceEl = card.querySelector('.asset-price');
        const changeEl = card.querySelector('.price-change-up, .price-change-down');
        const price = parseFloat(stock.price).toFixed(2);
        const change = parseFloat(stock.changesPercentage).toFixed(2);
        priceEl.textContent = `$${price}`;
        changeEl.textContent = `${change >= 0 ? '+' : ''}${change}%`;
        changeEl.className = change >= 0 ? 'price-change-up' : 'price-change-down';
      });
    }).catch(() => {});

  // Crypto: CoinGecko
  const cryptoMap = { 'BTC': 'bitcoin', 'ETH': 'ethereum', 'SOL': 'solana' };
  fetch('https://api.coingecko.com/api/v3/simple/price?ids=bitcoin,ethereum,solana&vs_currencies=usd&include_24hr_change=true')
    .then(res => res.json())
    .then(data => {
      for (const [symbol, id] of Object.entries(cryptoMap)) {
        const card = document.querySelector(`[data-asset="${symbol}"]`);
        if (!card || !data[id]) continue;
        const price = data[id].usd.toFixed(2);
        const change = data[id].usd_24h_change.toFixed(2);
        card.querySelector('.asset-price').textContent = `$${price}`;
        const changeEl = card.querySelector('.price-change-up, .price-change-down');
        changeEl.textContent = `${change >= 0 ? '+' : ''}${change}%`;
        changeEl.className = change >= 0 ? 'price-change-up' : 'price-change-down';
      }
    }).catch(() => {});

  // Forex: Frankfurter
  const forexPairs = { 'EUR/USD': ['EUR','USD'], 'GBP/USD': ['GBP','USD'], 'USD/JPY': ['USD','JPY'] };
  Object.entries(forexPairs).forEach(([symbol, [from, to]]) => {
    fetch(`https://api.frankfurter.app/latest?from=${from}&to=${to}`)
      .then(res => res.json())
      .then(data => {
        const card = document.querySelector(`[data-asset="${symbol}"]`);
        if (!card) return;
        card.querySelector('.asset-price').textContent = data.rates[to].toFixed(4);
        const changeEl = card.querySelector('.price-change-up, .price-change-down');
        if (changeEl) changeEl.textContent = '';
      }).catch(() => {});
  });
}

updatePrices();
setInterval(updatePrices, 60000);
</script>
</body>
</html>
