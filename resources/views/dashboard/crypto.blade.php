<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Crypto Withdrawal | {{env('APP_NAME')}}</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    *{box-sizing:border-box}
    body{margin:0;background:#f5f6fa;font-family:'Inter',system-ui,-apple-system,sans-serif;color:#1a1426;padding-bottom:80px}

    .page-wrap{max-width:680px;margin:0 auto;padding:24px 20px 0}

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

    /* ── section card ─────────────────────────────── */
    .section-card{background:#fff;border-radius:16px;border:1px solid #eee;overflow:hidden;margin-bottom:24px}
    .sc-head{padding:20px 24px;border-bottom:1px solid #f0f0f0;display:flex;align-items:center;gap:12px}
    .sc-icon{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:#fff;flex-shrink:0}
    .sc-head h3{font-size:1.05rem;font-weight:700;margin:0;color:#1a1426}
    .sc-head p{font-size:.82rem;color:#999;margin:0}
    .sc-body{padding:24px}

    /* ── form ─────────────────────────────────────── */
    .form-label{font-size:.82rem;font-weight:700;color:#555;text-transform:uppercase;letter-spacing:.8px;margin-bottom:8px}
    .form-control,.form-select{border:2px solid #eee;border-radius:12px;padding:12px 16px;font-size:.95rem;font-weight:500;transition:all .2s ease;background:#fafafa}
    .form-control:focus,.form-select:focus{border-color:#e51c24;background:#fff;box-shadow:0 0 0 4px rgba(229,28,36,.1)}
    .form-control::placeholder{color:#bbb}
    .input-group-text{border:2px solid #eee;border-right:none;border-radius:12px 0 0 12px;background:#fafafa;font-weight:700;color:#1a1426}
    .input-group .form-control{border-left:none;border-radius:0 12px 12px 0}

    /* ── coin selector ────────────────────────────── */
    .coin-selector{display:grid;grid-template-columns:repeat(2,1fr);gap:12px;margin-bottom:4px}
    .coin-option{border:2px solid #eee;border-radius:12px;padding:14px;cursor:pointer;transition:all .2s ease;display:flex;align-items:center;gap:10px;background:#fafafa}
    .coin-option:hover{border-color:#e51c24;background:#fef7f7}
    .coin-option input[type=radio]{display:none}
    .coin-option.selected{border-color:#e51c24;background:#fef7f7}
    .coin-badge{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1rem;color:#fff;font-weight:700;flex-shrink:0}
    .coin-name{font-size:.88rem;font-weight:700;color:#1a1426}
    .coin-ticker{font-size:.75rem;color:#999}

    /* ── warning note ─────────────────────────────── */
    .warning-note{background:#fff8e1;border-left:4px solid #f59e0b;padding:14px 16px;border-radius:10px;margin-bottom:24px;font-size:.88rem;font-weight:500;color:#92400e}
    .warning-note i{color:#f59e0b}

    /* ── submit button ────────────────────────────── */
    .btn-submit{background:linear-gradient(135deg,#e51c24 0%,#AC39D4 100%);color:#fff;border:none;border-radius:12px;padding:14px;font-size:1rem;font-weight:700;width:100%;transition:all .25s ease;letter-spacing:.3px}
    .btn-submit:hover{box-shadow:0 8px 20px rgba(229,28,36,.35);transform:translateY(-2px);color:#fff}
    .btn-submit:active{transform:translateY(0)}
    .btn-submit:disabled{opacity:.7;pointer-events:none}

    /* ── modal ────────────────────────────────────── */
    .modal-content{border:none;border-radius:18px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.2)}
    .modal-header{background:linear-gradient(135deg,#1a1426 0%,#e51c24 60%,#AC39D4 100%);padding:24px 28px;border:none}
    .modal-header .modal-title{color:#fff;font-weight:700;font-size:1.15rem}
    .modal-header .btn-close{filter:brightness(0) invert(1);opacity:.7}
    .modal-body{padding:28px}

    /* ── bottom nav ───────────────────────────────── */
    .bottom-nav{border-top:1px solid #e5e7eb}
    .bottom-nav .nav-link{color:#999;font-size:13px;font-weight:500}
    .bottom-nav .nav-link.active{color:#e51c24;font-weight:700}

    .clickable{cursor:pointer}

    @media(max-width:767px){.page-wrap{padding:16px 14px 0}.bb-amount{font-size:1.8rem}.balance-banner{padding:24px 20px}}
    @media(max-width:480px){.coin-selector{grid-template-columns:1fr 1fr}.bb-amount{font-size:1.5rem}}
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
    <h1><i class="bi bi-currency-bitcoin me-2" style="color:#e51c24"></i>Crypto Withdrawal</h1>
    <p>Send crypto from your account to an external wallet</p>
  </div>

  <!-- Balance Banner -->
  <div class="balance-banner">
    <div class="bb-label">Available Balance</div>
    <div class="bb-amount">{{Auth::user()->currency}}{{number_format($balance, 2, '.', ',')}}</div>
    <div class="bb-account">
      <i class="bi bi-wallet2"></i>
      <span id="accountNumber">{{Auth::user()->a_number}}</span>
      <i class="bi bi-copy clickable ms-1" id="copyIcon" onclick="copyAccountNumber()" data-bs-toggle="tooltip" data-bs-placement="top" title="Copy to clipboard"></i>
    </div>
  </div>

  <!-- Withdrawal Form -->
  <div class="section-card">
    <div class="sc-head">
      <div class="sc-icon" style="background:linear-gradient(135deg,#e51c24,#AC39D4)">
        <i class="bi bi-arrow-up-circle"></i>
      </div>
      <div>
        <h3>Withdrawal Details</h3>
        <p>Fill in the details below to proceed</p>
      </div>
    </div>
    <div class="sc-body">

      <div class="warning-note">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        You're about to transfer funds from your account. This action cannot be reversed.
      </div>

      <form action="{{ route('crypto.transfer') }}" method="POST" id="withdrawalForm">
        @csrf
        <input type="hidden" name="email" value="{{ Auth::user()->email }}">

        <div class="mb-4">
          <label class="form-label">Select Cryptocurrency</label>
          <div class="coin-selector" id="coinSelector">
            <label class="coin-option selected">
              <input type="radio" name="wallet_type" value="Bitcoin" checked>
              <div class="coin-badge" style="background:#f7931a"><i class="bi bi-currency-bitcoin"></i></div>
              <div><div class="coin-name">Bitcoin</div><div class="coin-ticker">BTC</div></div>
            </label>
            <label class="coin-option">
              <input type="radio" name="wallet_type" value="Ethereum">
              <div class="coin-badge" style="background:#627eea"><i class="bi bi-currency-ethereum"></i></div>
              <div><div class="coin-name">Ethereum</div><div class="coin-ticker">ETH</div></div>
            </label>
            <label class="coin-option">
              <input type="radio" name="wallet_type" value="Litecoin">
              <div class="coin-badge" style="background:#345d9d"><i class="bi bi-currency-bitcoin"></i></div>
              <div><div class="coin-name">Litecoin</div><div class="coin-ticker">LTC</div></div>
            </label>
            <label class="coin-option">
              <input type="radio" name="wallet_type" value="USDT">
              <div class="coin-badge" style="background:#26a17b;font-size:.7rem">USDT</div>
              <div><div class="coin-name">Tether</div><div class="coin-ticker">USDT</div></div>
            </label>
          </div>
        </div>

        <div class="mb-4">
          <label class="form-label">Amount</label>
          <div class="input-group">
            <span class="input-group-text">{{Auth::user()->currency}}</span>
            <input type="number" name="amount" class="form-control" placeholder="0.00" required min="0" step="any">
          </div>
        </div>

        <div class="mb-4">
          <label class="form-label">Wallet Address</label>
          <input type="text" name="wallet_address" class="form-control" placeholder="Enter destination wallet address" required>
        </div>

        <div class="mb-4">
          <label class="form-label">Transaction PIN</label>
          <input type="password" name="transaction_pin" class="form-control" placeholder="Enter 4-digit PIN"
                 maxlength="4" required inputmode="numeric"
                 style="letter-spacing:8px;text-align:center;font-size:1.2rem">
        </div>

        <button type="submit" class="btn-submit" id="submitBtn">
          <span id="submitText"><i class="bi bi-arrow-up-circle me-2"></i>Withdraw Crypto</span>
          <span id="loadingSpinner" class="spinner-border spinner-border-sm d-none ms-2" role="status" aria-hidden="true"></span>
        </button>
      </form>
    </div>
  </div>

</div>

<!-- OTP Modal -->
<div class="modal fade" id="otpModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-shield-lock me-2"></i>OTP Verification</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-success mb-4" style="background:#eafaf0;border:none;border-radius:12px;color:#1d7a3a;font-weight:500">
          <i class="bi bi-envelope-check me-2"></i>Enter the OTP sent to your registered email
        </div>
        <div class="mb-4">
          <label class="form-label">OTP Code</label>
          <input type="number" name="otp" class="form-control" placeholder="Enter OTP"
                 style="letter-spacing:8px;text-align:center;font-size:1.2rem" inputmode="numeric">
        </div>
        <button type="button" class="btn-submit"><i class="bi bi-check-circle me-2"></i>Confirm Withdrawal</button>
      </div>
    </div>
  </div>
</div>

@include('dashboard.footer')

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

  // Coin selector visual toggle
  document.querySelectorAll('#coinSelector .coin-option').forEach(option => {
    option.addEventListener('click', function() {
      document.querySelectorAll('#coinSelector .coin-option').forEach(o => o.classList.remove('selected'));
      this.classList.add('selected');
    });
  });

  // Form submit loading state
  document.getElementById('withdrawalForm').addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    document.getElementById('submitText').textContent = 'Processing...';
    document.getElementById('loadingSpinner').classList.remove('d-none');
    btn.disabled = true;
  });

  document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
    @if(session('show_otp'))
      new bootstrap.Modal(document.getElementById('otpModal')).show();
    @endif
  });
</script>
</body>
</html>
