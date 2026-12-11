<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Crypto | {{env('APP_NAME')}}</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    *{box-sizing:border-box}
    body{margin:0;background:#f5f6fa;font-family:'Inter',system-ui,-apple-system,sans-serif;color:#1a1426;padding-bottom:80px}

    .page-wrap{max-width:720px;margin:0 auto;padding:24px 20px 0}

    .alert{border-radius:12px;border:none;font-size:.9rem;font-weight:500;padding:14px 18px}
    .alert-danger{background:#fff0f0;color:#c41e1e}
    .alert-success{background:#eafaf0;color:#1d7a3a}

    .page-header{margin-bottom:28px}
    .page-header h1{font-size:1.65rem;font-weight:800;color:#1a1426;margin:0 0 4px}
    .page-header p{margin:0;color:#777;font-size:.92rem}

    /* ── balance banner ───────────────────────────── */
    .balance-banner{
      background:linear-gradient(135deg,#1a1426 0%,#e51c24 60%,#AC39D4 100%);
      border-radius:18px;padding:32px 28px;color:#fff;position:relative;overflow:hidden;margin-bottom:24px;
    }
    .balance-banner::before{content:'';position:absolute;width:260px;height:260px;border-radius:50%;background:rgba(255,255,255,.06);top:-80px;right:-60px}
    .balance-banner::after{content:'';position:absolute;width:140px;height:140px;border-radius:50%;background:rgba(255,255,255,.04);bottom:-40px;left:30px}
    .balance-banner *{position:relative;z-index:1}
    .bb-label{font-size:.8rem;text-transform:uppercase;letter-spacing:1.5px;opacity:.75;font-weight:600;margin-bottom:6px}
    .bb-amount{font-size:2.4rem;font-weight:800;letter-spacing:.5px;line-height:1.2}
    .bb-account{display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.15);border-radius:30px;padding:6px 14px;font-size:.82rem;font-weight:600;margin-top:14px;backdrop-filter:blur(4px)}
    .bb-meta{display:flex;gap:24px;margin-top:18px}
    .bb-meta-item .meta-label{font-size:.72rem;text-transform:uppercase;letter-spacing:1px;opacity:.65;font-weight:600}
    .bb-meta-item .meta-value{font-size:.95rem;font-weight:700;margin-top:2px}

    /* ── action cards ─────────────────────────────── */
    .action-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px}
    .action-card{
      border-radius:16px;padding:24px 20px;text-decoration:none;display:flex;flex-direction:column;
      align-items:flex-start;gap:12px;transition:all .25s ease;position:relative;overflow:hidden;
    }
    .action-card:hover{transform:translateY(-3px);box-shadow:0 10px 24px rgba(0,0,0,.12)}
    .action-card::before{content:'';position:absolute;top:0;right:0;width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,.12);transform:translate(20px,-20px)}
    .action-card .ac-icon{width:48px;height:48px;border-radius:14px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:1.3rem;color:#fff}
    .action-card .ac-title{font-size:1rem;font-weight:700;color:#fff;position:relative}
    .action-card .ac-desc{font-size:.8rem;color:rgba(255,255,255,.75);position:relative;margin-top:-6px}
    .ac-deposit{background:linear-gradient(135deg,#1dab56,#2BC155)}
    .ac-withdraw{background:linear-gradient(135deg,#e51c24,#AC39D4)}

    /* ── quick actions ────────────────────────────── */
    .quick-actions{display:flex;flex-direction:column;gap:14px;margin-bottom:24px}
    .qa-card{
      border-radius:14px;padding:18px 20px;color:#fff;text-decoration:none;
      display:flex;align-items:center;gap:14px;transition:all .25s ease;position:relative;overflow:hidden;
    }
    .qa-card:hover{transform:translateY(-3px);box-shadow:0 10px 24px rgba(0,0,0,.15);color:#fff}
    .qa-card::before{content:'';position:absolute;top:0;right:0;width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,.1);transform:translate(20px,-20px)}
    .qa-card .qa-icon{width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0}
    .qa-card .qa-label{font-size:.95rem;font-weight:600;position:relative}
    .qa-card .qa-arr{margin-left:auto;opacity:.6;font-size:1rem;position:relative}
    .qa-transfer{background:linear-gradient(135deg,#1a1426,#3d2d5c)}
    .qa-history{background:linear-gradient(135deg,#1dab56,#2BC155)}

    /* ── modal ────────────────────────────────────── */
    .modal-content{border:none;border-radius:18px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.2)}
    .modal-header{background:linear-gradient(135deg,#1a1426 0%,#e51c24 60%,#AC39D4 100%);padding:24px 28px;border:none}
    .modal-header .modal-title{color:#fff;font-weight:700;font-size:1.15rem}
    .modal-header .btn-close{filter:brightness(0) invert(1);opacity:.7}
    .modal-body{padding:28px}
    .form-control{border:2px solid #eee;border-radius:12px;padding:12px 16px;font-size:.95rem;font-weight:500;background:#fafafa}
    .form-control:focus{border-color:#e51c24;background:#fff;box-shadow:0 0 0 4px rgba(229,28,36,.1)}
    .btn-submit{background:linear-gradient(135deg,#e51c24 0%,#AC39D4 100%);color:#fff;border:none;border-radius:12px;padding:14px;font-size:1rem;font-weight:700;width:100%;transition:all .25s ease}
    .btn-submit:hover{box-shadow:0 8px 20px rgba(229,28,36,.35);transform:translateY(-2px);color:#fff}
    .btn-outline-dismiss{border:2px solid #eee;border-radius:12px;padding:12px;font-size:.95rem;font-weight:600;color:#555;background:#fff;width:100%;transition:all .2s ease}
    .btn-outline-dismiss:hover{border-color:#e51c24;color:#e51c24}

    /* ── bottom nav ───────────────────────────────── */
    .bottom-nav{border-top:1px solid #e5e7eb}
    .bottom-nav .nav-link{color:#999;font-size:13px;font-weight:500}
    .bottom-nav .nav-link.active{color:#e51c24;font-weight:700}

    .clickable{cursor:pointer}

    @media(max-width:767px){.page-wrap{padding:16px 14px 0}.bb-amount{font-size:1.8rem}.balance-banner{padding:24px 20px}}
    @media(max-width:480px){.bb-amount{font-size:1.5rem}.action-grid{grid-template-columns:1fr}}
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
@elseif (session('status'))
  <div class="page-wrap" style="padding-bottom:0">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="bi bi-check-circle me-2"></i><strong>Success!</strong> {{ session('status') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  </div>
@endif

<div class="page-wrap">

  <div class="page-header">
    <h1><i class="bi bi-currency-bitcoin me-2" style="color:#e51c24"></i>Crypto</h1>
    <p>Manage your cryptocurrency deposits and withdrawals</p>
  </div>

  <!-- Balance Banner -->
  <div class="balance-banner">
    <div class="bb-label">Main Balance</div>
    <div class="bb-amount">{{Auth::user()->currency}}{{number_format($balance, 2, '.', ',')}}</div>
    <div class="bb-meta">
      <div class="bb-meta-item">
        <div class="meta-label">Account Type</div>
        <div class="meta-value">{{Auth::user()->account_type}}</div>
      </div>
      <div class="bb-meta-item">
        <div class="meta-label">Account Owner</div>
        <div class="meta-value">{{Auth::user()->first_name}} {{Auth::user()->last_name}}</div>
      </div>
    </div>
    <div class="bb-account">
      <i class="bi bi-wallet2"></i>
      <span id="accountNumber">{{Auth::user()->a_number}}</span>
      <i class="bi bi-copy clickable ms-1" id="copyIcon" onclick="copyAccountNumber()" data-bs-toggle="tooltip" data-bs-placement="top" title="Copy to clipboard"></i>
    </div>
  </div>

  <!-- Action Cards -->
  <div class="action-grid">
    <a href="{{route('crypto_deposit')}}" class="action-card ac-deposit">
      <div class="ac-icon"><i class="bi bi-arrow-down-circle"></i></div>
      <div class="ac-title">Crypto Deposit</div>
      <div class="ac-desc">Add crypto to your account</div>
    </a>
    <a href="{{route('crypto')}}" class="action-card ac-withdraw">
      <div class="ac-icon"><i class="bi bi-arrow-up-circle"></i></div>
      <div class="ac-title">Crypto Withdrawal</div>
      <div class="ac-desc">Send to external wallets</div>
    </a>
  </div>

  <!-- Quick Actions -->
  <div class="quick-actions">
    <a href="{{route('bank')}}" class="qa-card qa-transfer">
      <div class="qa-icon"><i class="bi bi-arrow-left-right"></i></div>
      <span class="qa-label">Transfer Funds</span>
      <i class="bi bi-chevron-right qa-arr"></i>
    </a>
    <a href="{{route('transactions')}}" class="qa-card qa-history">
      <div class="qa-icon"><i class="bi bi-clock-history"></i></div>
      <span class="qa-label">View Transactions</span>
      <i class="bi bi-chevron-right qa-arr"></i>
    </a>
  </div>

</div>

<!-- Crypto Deposit Modal -->
<div class="modal fade" id="cryptoModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-arrow-down-circle me-2"></i>Crypto Deposit</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="alert" style="background:#eff6ff;border:none;border-radius:12px;color:#1e40af;font-weight:500;margin-bottom:20px">
          <i class="bi bi-info-circle me-2"></i>Copy the address below to deposit crypto
        </div>
        <div class="mb-4">
          <label style="font-size:.82rem;font-weight:700;color:#555;text-transform:uppercase;letter-spacing:.8px;margin-bottom:8px;display:block">Wallet Address</label>
          <div class="input-group">
            <input type="text" class="form-control" id="walletAddress" value="1FpSrZ5NNLzGeX7384xWmrdqixt1UGPJxd" readonly style="font-family:'Courier New',monospace;font-size:.85rem">
            <button class="btn" type="button" id="copyAddress" style="border:2px solid #eee;border-left:none;border-radius:0 12px 12px 0;background:#fafafa;color:#e51c24;font-weight:700">
              <i class="bi bi-copy"></i>
            </button>
          </div>
        </div>
        <a href="https://moonpay.com" class="btn-submit d-block text-center text-decoration-none mb-3" style="line-height:1.6">
          <i class="bi bi-currency-bitcoin me-2"></i>Buy Crypto
        </a>
        <button type="button" class="btn-outline-dismiss" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<nav class="navbar fixed-bottom bg-white bottom-nav">
  <div class="container d-flex justify-content-around text-center">
    <a class="nav-link" href="{{route('dashboard')}}"><i class="bi bi-house-door"></i><br><small>Home</small></a>
    <a class="nav-link" href="{{route('card')}}"><i class="bi bi-credit-card-2-front"></i><br><small>Card</small></a>
    <a class="nav-link" href="{{route('bank')}}"><i class="bi bi-arrow-left-right"></i><br><small>Transfers</small></a>
    <a class="nav-link active" href="{{route('transactions')}}"><i class="bi bi-clock-history"></i><br><small>History</small></a>
  </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function copyAccountNumber() {
    const accNum = document.getElementById("accountNumber").innerText;
    const icon = document.getElementById("copyIcon");
    navigator.clipboard.writeText(accNum).then(() => {
      const tooltip = bootstrap.Tooltip.getInstance(icon);
      tooltip.setContent({ '.tooltip-inner': 'Copied!' });
      icon.classList.replace("bi-copy", "bi-check2");
      setTimeout(() => {
        tooltip.setContent({ '.tooltip-inner': 'Copy to clipboard' });
        icon.classList.replace("bi-check2", "bi-copy");
      }, 2000);
    });
  }

  document.getElementById('copyAddress').addEventListener('click', function() {
    navigator.clipboard.writeText(document.getElementById('walletAddress').value).then(() => {
      this.innerHTML = '<i class="bi bi-check2"></i>';
      setTimeout(() => { this.innerHTML = '<i class="bi bi-copy"></i>'; }, 2000);
    });
  });

  document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
  });
</script>
</body>
</html>
