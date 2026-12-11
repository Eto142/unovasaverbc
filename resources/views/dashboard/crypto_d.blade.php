<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Crypto Deposit | {{env('APP_NAME')}}</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    *{box-sizing:border-box}
    body{margin:0;background:#f5f6fa;font-family:'Inter',system-ui,sans-serif;color:#1a1426;padding-bottom:140px}
    /* Keep fixed bottom nav BELOW page content z-index */
    .navbar.fixed-bottom{z-index:10 !important}

    /* Extra space at the bottom of every form card so the submit button clears the fixed nav */
    .card-body form:last-child{padding-bottom:24px}
    .page-wrap{max-width:680px;margin:0 auto;padding:24px 16px 0}

    /* alerts */
    .alert{border-radius:12px;border:none;font-size:.9rem;font-weight:500;padding:14px 18px;margin-bottom:16px}
    .alert-danger {background:#fff0f0;color:#c41e1e}
    .alert-success{background:#eafaf0;color:#1d7a3a}

    /* banner */
    .balance-banner{background:linear-gradient(135deg,#1a1426 0%,#e51c24 60%,#AC39D4 100%);border-radius:18px;padding:28px 24px;color:#fff;margin-bottom:20px}
    .bb-label{font-size:.78rem;text-transform:uppercase;letter-spacing:1.5px;opacity:.75;font-weight:600;margin-bottom:4px}
    .bb-amount{font-size:2rem;font-weight:800}
    .bb-acct{display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.15);border-radius:30px;padding:5px 12px;font-size:.82rem;font-weight:600;margin-top:12px}

    /* cards */
    .card{border-radius:16px;border:1px solid #eee;background:#fff;margin-bottom:20px}
    .card-head{padding:18px 20px;border-bottom:1px solid #f0f0f0;display:flex;align-items:center;gap:12px}
    .card-icon{width:40px;height:40px;border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:#fff;flex-shrink:0}
    .card-head h3{font-size:1rem;font-weight:700;margin:0;color:#1a1426}
    .card-head p{font-size:.8rem;color:#999;margin:0}
    .card-body{padding:20px}

    /* labels & inputs */
    .flabel{font-size:.78rem;font-weight:700;color:#555;text-transform:uppercase;letter-spacing:.7px;display:block;margin-bottom:7px}
    .finput{width:100%;border:2px solid #eee;border-radius:11px;padding:11px 14px;font-size:.95rem;font-weight:500;background:#fafafa;outline:none;transition:border-color .2s}
    .finput:focus{border-color:#e51c24;background:#fff}
    .finput::placeholder{color:#bbb}
    .igroup{display:flex}
    .igroup-pre{border:2px solid #eee;border-right:none;border-radius:11px 0 0 11px;background:#fafafa;padding:11px 13px;font-weight:700;font-size:.95rem;white-space:nowrap}
    .igroup .finput{border-radius:0 11px 11px 0;border-left:none}

    /* coin selector */
    .coin-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:4px}
    .coin-opt{border:2px solid #eee;border-radius:11px;padding:12px 8px;cursor:pointer;display:flex;flex-direction:column;align-items:center;gap:7px;background:#fafafa;text-align:center;transition:all .2s}
    .coin-opt:hover,.coin-opt.active{border-color:#e51c24;background:#fef7f7}
    .coin-opt input{display:none}
    .coin-badge{width:38px;height:38px;border-radius:10px;background:#1a1426;display:flex;align-items:center;justify-content:center;font-size:.6rem;font-weight:700;color:#fff;letter-spacing:.5px}
    .coin-name{font-size:.8rem;font-weight:700;color:#1a1426}

    /* buttons */
    .btn-main{display:block;width:100%;background:linear-gradient(135deg,#e51c24,#AC39D4);color:#fff;border:none;border-radius:11px;padding:14px;font-size:1rem;font-weight:700;cursor:pointer;text-align:center;text-decoration:none;letter-spacing:.3px;transition:opacity .2s;position:relative;z-index:50}
    .btn-main:hover{opacity:.9;color:#fff}
    .btn-main:disabled{opacity:.6;cursor:not-allowed}
    .btn-copy{display:flex;align-items:center;justify-content:center;gap:7px;width:100%;background:#f0f0f0;border:none;border-radius:10px;padding:10px;font-size:.88rem;font-weight:600;cursor:pointer;transition:all .2s;margin-bottom:20px}
    .btn-copy:hover{background:#1a1426;color:#fff}

    /* address box */
    .addr-box{border:2px solid #eee;border-radius:11px;background:#fafafa;padding:13px 14px;font-family:monospace;font-size:.85rem;word-break:break-all;color:#1a1426;margin-bottom:10px}

    /* upload area */
    .upload-area{display:block;border:2px dashed #ddd;border-radius:11px;padding:18px;text-align:center;cursor:pointer;background:#fafafa;transition:border-color .2s}
    .upload-area:hover{border-color:#e51c24}
    .upload-area.has-file{border-color:#2BC155;background:#f0faf4}
    .upload-area input{display:none}
    .upload-area i{font-size:1.6rem;color:#ccc;display:block;margin-bottom:5px}
    .upload-area.has-file i{color:#2BC155}
    .upload-area span{font-size:.83rem;color:#999;font-weight:500}
    .upload-area.has-file span{color:#1d7a3a}

    /* info note */
    .info-note{background:#eff6ff;border-left:4px solid #3b82f6;padding:12px 14px;border-radius:9px;margin-bottom:18px;font-size:.86rem;font-weight:500;color:#1e40af}

    /* step badge */
    .step-wrap{display:flex;gap:8px;align-items:center;margin-bottom:18px}
    .step-num{width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,#e51c24,#AC39D4);color:#fff;font-size:.78rem;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0}
    .step-txt{font-size:.9rem;font-weight:600;color:#1a1426}

    /* bottom nav */
    .bottom-nav{border-top:1px solid #e5e7eb}
    .bottom-nav .nav-link{color:#999;font-size:12px;font-weight:500}
    .bottom-nav .nav-link.active{color:#e51c24}

    @media(max-width:480px){.coin-grid{grid-template-columns:repeat(2,1fr)}.bb-amount{font-size:1.6rem}}
  </style>
</head>
<body>

@if(session('error'))
<div class="page-wrap" style="padding-bottom:0">
  <div class="alert alert-danger">
    <i class="bi bi-exclamation-circle me-2"></i><strong>Error:</strong> {{ session('error') }}
  </div>
</div>
@endif
@if(session('status'))
<div class="page-wrap" style="padding-bottom:0">
  <div class="alert alert-success">
    <i class="bi bi-check-circle me-2"></i>{{ session('status') }}
  </div>
</div>
@endif

<div class="page-wrap">

  <div style="margin-bottom:20px">
    <h1 style="font-size:1.5rem;font-weight:800;margin:0 0 3px"><i class="bi bi-arrow-down-circle me-2" style="color:#e51c24"></i>Crypto Deposit</h1>
    <p style="margin:0;color:#777;font-size:.88rem">Add cryptocurrency funds to your account</p>
  </div>

  {{-- ── Balance Banner ── --}}
  <div class="balance-banner">
    <div class="bb-label">Available Balance</div>
    <div class="bb-amount">{{ Auth::user()->currency }}{{ number_format($balance, 2, '.', ',') }}</div>
    <div class="bb-acct"><i class="bi bi-wallet2"></i>{{ Auth::user()->a_number }}</div>
  </div>

  {{-- ── STEP 1: Select coin & amount, choose wallet ── --}}
  @if(!request()->has('step') || request('step') == '1')

  <div class="card">
    <div class="card-head">
      <div class="card-icon" style="background:linear-gradient(135deg,#1dab56,#2BC155)"><i class="bi bi-arrow-down-circle"></i></div>
      <div><h3>Deposit Details</h3><p>Choose coin and enter amount</p></div>
    </div>
    <div class="card-body">

      <div class="info-note"><i class="bi bi-info-circle-fill me-2"></i>Select your cryptocurrency and enter the amount. You will be shown the wallet address to send to.</div>

      @if($wallets->isEmpty())
        <div class="info-note" style="border-color:#e51c24;color:#c41e1e;background:#fff0f0"><i class="bi bi-exclamation-circle me-2"></i>No crypto wallets are configured. Please contact support.</div>
      @else

      <form method="GET" action="{{ route('crypto_deposit') }}">
        <input type="hidden" name="step" value="2">

        <div style="margin-bottom:18px">
          <label class="flabel">Pay With</label>
          <div class="coin-grid" id="coinGrid">
            @foreach($wallets as $i => $wallet)
            <label class="coin-opt {{ $i === 0 ? 'active' : '' }}" id="coinOpt_{{ $i }}">
              <input type="radio" name="coin" value="{{ $wallet->wallet_name }}" {{ $i === 0 ? 'checked' : '' }} onchange="updateCoins(this, {{ $i }})">
              <div class="coin-badge">{{ strtoupper($wallet->wallet_type) }}</div>
              <div class="coin-name">{{ $wallet->wallet_name }}</div>
            </label>
            @endforeach
          </div>
        </div>

        <div style="margin-bottom:20px">
          <label class="flabel" for="amtInput">Amount</label>
          <div class="igroup">
            <span class="igroup-pre">{{ Auth::user()->currency }}</span>
            <input type="number" id="amtInput" name="amount" class="finput" placeholder="0.00" min="1" step="any" required>
          </div>
        </div>

        <button type="submit" class="btn-main">
          <i class="bi bi-arrow-right-circle me-2"></i>Proceed to Payment
        </button>
      </form>

      @endif
    </div>
  </div>

  {{-- ── STEP 2: Show wallet address + proof form ── --}}
  @elseif(request('step') == '2')

  @php
    $selectedCoin = request('coin');
    $depositAmount = request('amount');
    $selectedWallet = $wallets->firstWhere('wallet_name', $selectedCoin) ?? $wallets->first();
  @endphp

  @if(!$selectedWallet)
    <div class="info-note" style="border-color:#e51c24;color:#c41e1e;background:#fff0f0">
      <i class="bi bi-exclamation-circle me-2"></i>Wallet not found. <a href="{{ route('crypto_deposit') }}">Go back</a>
    </div>
  @else

  {{-- Wallet address card --}}
  <div class="card">
    <div class="card-head" style="background:linear-gradient(135deg,#1a1426,#e51c24,#AC39D4)">
      <div class="card-icon" style="background:rgba(255,255,255,.2)"><i class="bi bi-wallet2" style="color:#fff"></i></div>
      <div>
        <h3 style="color:#fff">{{ $selectedWallet->wallet_name }} Deposit</h3>
        <p style="color:rgba(255,255,255,.75)">Send exactly {{ Auth::user()->currency }}{{ number_format($depositAmount, 2) }} worth of {{ strtoupper($selectedWallet->wallet_type) }}</p>
      </div>
    </div>
    <div class="card-body">

      <div class="step-wrap"><div class="step-num">1</div><div class="step-txt">Copy the wallet address below and send your payment</div></div>

      @if($selectedWallet->wallet_image)
      <div style="text-align:center;margin-bottom:16px">
        <img src="{{ asset('admin/uploads/wallets/'.$selectedWallet->wallet_image) }}" alt="QR Code" style="max-height:160px;border-radius:12px;border:1px solid #eee">
      </div>
      @endif

      <div class="addr-box" id="walletAddr">{{ $selectedWallet->wallet_address }}</div>
      <button type="button" class="btn-copy" onclick="doCopy()">
        <i class="bi bi-copy" id="copyIcon"></i><span id="copyTxt">Copy Address</span>
      </button>

      <hr style="border-color:#f0f0f0;margin:16px 0">

      <div class="step-wrap"><div class="step-num">2</div><div class="step-txt">Upload your payment screenshot and enter your PIN</div></div>

      <form method="POST" action="{{ route('make.cryptodeposit') }}" enctype="multipart/form-data" id="proofForm">
        @csrf
        <input type="hidden" name="email"        value="{{ Auth::user()->email }}">
        <input type="hidden" name="amount"        value="{{ $depositAmount }}">
        <input type="hidden" name="deposit_type"  value="{{ $selectedWallet->wallet_name }}">

        <div style="margin-bottom:16px">
          <label class="flabel">Upload Payment Screenshot / Receipt</label>
          <label class="upload-area" id="uploadArea" for="proofFile">
            <i class="bi bi-cloud-arrow-up" id="uploadIcon"></i>
            <span id="uploadLabel">Click to upload proof of payment</span>
            <input type="file" id="proofFile" name="front_cheque" accept="image/*,application/pdf">
          </label>
        </div>

        <div style="margin-bottom:20px">
          <label class="flabel" for="pinInput">Transaction PIN</label>
          <input type="password" id="pinInput" name="transaction_pin" class="finput"
                 placeholder="Enter 4-digit PIN" maxlength="4"
                 inputmode="numeric"
                 style="letter-spacing:8px;text-align:center;font-size:1.3rem">
        </div>

        <div style="margin-bottom:8px">
          <button type="submit" class="btn-main" id="submitBtn">
            <i class="bi bi-send me-2"></i>Submit Payment
          </button>
        </div>
      </form>

    </div>
  </div>

  <a href="{{ route('crypto_deposit') }}" style="display:block;text-align:center;color:#777;font-size:.88rem;text-decoration:none;margin-top:-8px">
    <i class="bi bi-arrow-left me-1"></i>Back to deposit options
  </a>

  @endif
  @endif

</div>

@include('dashboard.footer')

<script>
function updateCoins(radio, idx) {
  document.querySelectorAll('.coin-opt').forEach(function(el){ el.classList.remove('active'); });
  document.getElementById('coinOpt_' + idx).classList.add('active');
}

function doCopy() {
  var addr = document.getElementById('walletAddr').textContent.trim();
  var icon = document.getElementById('copyIcon');
  var txt  = document.getElementById('copyTxt');
  if (navigator.clipboard) {
    navigator.clipboard.writeText(addr).then(function(){
      icon.className = 'bi bi-check2';
      txt.textContent = 'Copied!';
      setTimeout(function(){ icon.className = 'bi bi-copy'; txt.textContent = 'Copy Address'; }, 2500);
    });
  } else {
    var ta = document.createElement('textarea');
    ta.value = addr; ta.style.position = 'fixed'; ta.style.opacity = '0';
    document.body.appendChild(ta); ta.focus(); ta.select();
    try { document.execCommand('copy'); icon.className = 'bi bi-check2'; txt.textContent = 'Copied!'; } catch(e){}
    document.body.removeChild(ta);
    setTimeout(function(){ icon.className = 'bi bi-copy'; txt.textContent = 'Copy Address'; }, 2500);
  }
}

var proofFile = document.getElementById('proofFile');
if (proofFile) {
  proofFile.addEventListener('change', function(){
    if (this.files[0]) {
      document.getElementById('uploadLabel').textContent = this.files[0].name;
      document.getElementById('uploadArea').classList.add('has-file');
      document.getElementById('uploadIcon').style.color = '#2BC155';
    }
  });
}
var proofForm = document.getElementById('proofForm');
if (proofForm) {
  proofForm.addEventListener('submit', function(e){
    var pin = document.getElementById('pinInput');
    var file = document.getElementById('proofFile');

    if (!file || !file.files || file.files.length === 0) {
      // proof is optional — skip file check
    }
    if (!pin || pin.value.length !== 4) {
      e.preventDefault();
      alert('Please enter your 4-digit transaction PIN.');
      pin.focus();
      return;
    }

    var btn = document.getElementById('submitBtn');
    btn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Submitting...';
    // Do NOT disable — disabled buttons don't submit in some browsers
  });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</body>
</html>
