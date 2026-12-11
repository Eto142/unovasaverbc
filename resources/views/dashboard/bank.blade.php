<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Bank Transfer | {{env('APP_NAME')}}</title>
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
    .alert-notice{background:#fff8e6;color:#7a5c00;border-radius:10px;font-size:.88rem;font-weight:500;padding:12px 16px}
    .page-header{margin-bottom:28px}
    .page-header h1{font-size:1.65rem;font-weight:800;color:#1a1426;margin:0 0 4px}
    .page-header p{margin:0;color:#777;font-size:.92rem}
    .balance-banner{background:linear-gradient(135deg,#1a1426 0%,#e51c24 60%,#AC39D4 100%);border-radius:18px;padding:32px 28px;color:#fff;position:relative;overflow:hidden;margin-bottom:24px}
    .balance-banner::before{content:'';position:absolute;width:260px;height:260px;border-radius:50%;background:rgba(255,255,255,.06);top:-80px;right:-60px}
    .balance-banner::after{content:'';position:absolute;width:140px;height:140px;border-radius:50%;background:rgba(255,255,255,.04);bottom:-40px;left:30px}
    .balance-banner *{position:relative;z-index:1}
    .bb-label{font-size:.8rem;text-transform:uppercase;letter-spacing:1.5px;opacity:.75;font-weight:600;margin-bottom:6px}
    .bb-amount{font-size:2.4rem;font-weight:800;letter-spacing:.5px;line-height:1.2}
    .bb-account{display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.15);border-radius:30px;padding:6px 14px;font-size:.82rem;font-weight:600;margin-top:14px;backdrop-filter:blur(4px)}
    .bb-account i{font-size:.9rem;cursor:pointer}
    .info-strip{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:24px}
    .info-card{background:#fff;border-radius:14px;padding:20px;border:1px solid #eee;transition:box-shadow .25s ease}
    .info-card:hover{box-shadow:0 6px 18px rgba(0,0,0,.06)}
    .info-card .ic-label{font-size:.72rem;text-transform:uppercase;letter-spacing:1.2px;color:#999;font-weight:700;margin-bottom:8px}
    .info-card .ic-value{font-size:1.05rem;font-weight:700;color:#1a1426}
    .section-card{background:#fff;border-radius:16px;border:1px solid #eee;overflow:hidden;margin-bottom:24px}
    .section-card .sc-head{padding:20px 24px;border-bottom:1px solid #f0f0f0;display:flex;align-items:center;gap:12px}
    .section-card .sc-head .sc-icon{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:#fff;flex-shrink:0}
    .section-card .sc-head h3{font-size:1.05rem;font-weight:700;margin:0;color:#1a1426}
    .section-card .sc-head p{font-size:.82rem;color:#999;margin:0}
    .section-card .sc-body{padding:24px}
    .quick-actions{display:flex;flex-direction:column;gap:14px}
    .qa-card{border-radius:14px;padding:18px 20px;color:#fff;text-decoration:none;display:flex;align-items:center;gap:14px;transition:all .25s ease;position:relative;overflow:hidden}
    .qa-card:hover{transform:translateY(-3px);box-shadow:0 10px 24px rgba(0,0,0,.15);color:#fff}
    .qa-card::before{content:'';position:absolute;top:0;right:0;width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,.1);transform:translate(20px,-20px)}
    .qa-card .qa-icon{width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0}
    .qa-card .qa-label{font-size:.95rem;font-weight:600;position:relative}
    .qa-card .qa-arr{margin-left:auto;opacity:.6;font-size:1rem;position:relative}
    .qa-deposit{background:linear-gradient(135deg,#e51c24,#AC39D4)}
    .qa-transactions{background:linear-gradient(135deg,#1dab56,#2BC155)}
    .modal-content{border:none;border-radius:18px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.2)}
    .modal-header{background:linear-gradient(135deg,#1a1426 0%,#e51c24 60%,#AC39D4 100%);padding:24px 28px;border:none}
    .modal-header .modal-title{color:#fff;font-weight:700;font-size:1.15rem}
    .modal-header .btn-close{filter:brightness(0) invert(1);opacity:.7}
    .modal-header .btn-close:hover{opacity:1}
    .modal-body{padding:28px}
    .form-label{font-size:.82rem;font-weight:700;color:#555;text-transform:uppercase;letter-spacing:.8px;margin-bottom:8px}
    .form-control{border:2px solid #eee;border-radius:12px;padding:12px 16px;font-size:.95rem;font-weight:500;transition:all .2s ease;background:#fafafa}
    .form-control:focus{border-color:#e51c24;background:#fff;box-shadow:0 0 0 4px rgba(229,28,36,.1);outline:none}
    .form-control::placeholder{color:#bbb}
    .btn-main{background:linear-gradient(135deg,#e51c24 0%,#AC39D4 100%);color:#fff;border:none;border-radius:12px;padding:14px;font-size:1rem;font-weight:700;width:100%;transition:all .25s ease;letter-spacing:.3px}
    .btn-main:hover{box-shadow:0 8px 20px rgba(229,28,36,.35);transform:translateY(-2px);color:#fff}
    .btn-main:active{transform:translateY(0)}
    .bottom-nav{border-top:1px solid #e5e7eb}
    .bottom-nav .nav-link{color:#999;font-size:13px;font-weight:500}
    .bottom-nav .nav-link.active{color:#e51c24;font-weight:700}
    @media(max-width:991px){.info-strip{grid-template-columns:1fr 1fr}}
    @media(max-width:767px){.page-wrap{padding:16px 14px 0}.bb-amount{font-size:1.8rem}.balance-banner{padding:24px 20px}.info-strip{grid-template-columns:1fr}.side-col{margin-top:8px}}
    @media(max-width:576px){.bb-amount{font-size:1.5rem}}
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
    <h1>Bank Transfer</h1>
    <p>Send funds securely to any bank account</p>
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

      <!-- Transfer Form Card -->
      <div class="section-card">
        <div class="sc-head">
          <div class="sc-icon" style="background:linear-gradient(135deg,#e51c24,#AC39D4)">
            <i class="bi bi-arrow-left-right"></i>
          </div>
          <div>
            <h3>Transfer Details</h3>
            <p>Enter the recipient's bank information below</p>
          </div>
        </div>
        <div class="sc-body">

          <div class="alert alert-notice mb-4">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            You're about to transfer from your available balance. Please double-check all details before proceeding.
          </div>

          <form action="{{ route('bank.transfer.step2') }}" method="POST" id="transferForm">
            @csrf
            <input type="hidden" name="email" value="{{ Auth::user()->email }}">

            <div class="mb-3">
              <label class="form-label">Account Name</label>
              <input type="text" name="account_name" class="form-control" placeholder="Recipient's full name" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Account Number</label>
              <input type="text" name="account_number" class="form-control" placeholder="Recipient's account number" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Bank Name</label>
              <input type="text" name="bank_name" class="form-control" placeholder="Recipient's bank" required>
            </div>

            <div class="mb-4">
              <label class="form-label">Routing Number</label>
              <input type="text" name="routing_number" class="form-control" placeholder="Bank routing number" required>
            </div>

            <button type="submit" class="btn-main" id="submitBtn">
              <span id="submitText">Continue</span>
              <span id="loadingSpinner" class="spinner-border spinner-border-sm d-none ms-2" role="status" aria-hidden="true"></span>
            </button>
          </form>

        </div>
      </div>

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

    </div>

    <div class="col-lg-4 side-col">
      <div class="quick-actions">
        <a href="{{route('deposit')}}" class="qa-card qa-deposit">
          <div class="qa-icon"><i class="bi bi-plus-circle"></i></div>
          <span class="qa-label">Fund Account</span>
          <i class="bi bi-chevron-right qa-arr"></i>
        </a>
        <a href="{{route('transactions')}}" class="qa-card qa-transactions">
          <div class="qa-icon"><i class="bi bi-receipt"></i></div>
          <span class="qa-label">View Transactions</span>
          <i class="bi bi-chevron-right qa-arr"></i>
        </a>
      </div>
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
        <div class="alert alert-notice mb-4">
          <i class="bi bi-shield-lock me-2"></i>
          Enter the OTP sent to your registered email address.
        </div>
        <div class="mb-4">
          <label class="form-label">One-Time Password</label>
          <input type="number" name="otp" class="form-control" placeholder="Enter OTP" style="letter-spacing:8px;text-align:center;font-size:1.2rem">
        </div>
        <button type="button" class="btn-main">Confirm Transfer</button>
      </div>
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

    // Show OTP modal if session flag set
    @if(session('show_otp'))
      new bootstrap.Modal(document.getElementById('otpModal')).show();
    @endif

    // Loading state on submit
    var form = document.getElementById('transferForm');
    if (form) {
      form.addEventListener('submit', function (e) {
        if (!this.checkValidity()) {
          e.preventDefault();
          e.stopPropagation();
        } else {
          document.getElementById('submitText').textContent = 'Processing...';
          document.getElementById('loadingSpinner').classList.remove('d-none');
          document.getElementById('submitBtn').style.opacity = '.7';
          document.getElementById('submitBtn').style.pointerEvents = 'none';
        }
        this.classList.add('was-validated');
      }, false);
    }
  });
</script>
</body>
</html>
