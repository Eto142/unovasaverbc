<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Transactions | {{env('APP_NAME')}}</title>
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

    /* Transaction rows */
    .txn-row{display:flex;align-items:center;gap:14px;padding:16px 0;border-bottom:1px solid #f5f5f5;cursor:pointer;transition:background .2s ease;border-radius:12px;margin:0 -8px;padding-left:8px;padding-right:8px}
    .txn-row:last-child{border-bottom:none}
    .txn-row:hover{background:#fef7f7}
    .txn-icon{width:46px;height:46px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.15rem;flex-shrink:0}
    .txn-icon.credit{background:#eafaf0;color:#1d7a3a}
    .txn-icon.debit{background:#fff0f0;color:#e51c24}
    .txn-icon.pending{background:#fff8e6;color:#a07000}
    .txn-icon.neutral{background:#f0f0f0;color:#555}
    .txn-desc{font-size:.93rem;font-weight:600;color:#1a1426;margin:0 0 3px}
    .txn-date{font-size:.77rem;color:#aaa;font-weight:500}
    .txn-amount{font-size:.95rem;font-weight:800;white-space:nowrap}
    .txn-amount.credit{color:#1d7a3a}
    .txn-amount.debit{color:#e51c24}
    .txn-arrow{color:#ddd;font-size:.9rem;margin-left:4px;flex-shrink:0}
    .txn-row:hover .txn-arrow{color:#e51c24}

    /* Badges */
    .badge-status{display:inline-block;border-radius:20px;padding:3px 10px;font-size:.72rem;font-weight:700;letter-spacing:.3px}
    .badge-success{background:#eafaf0;color:#1d7a3a}
    .badge-pending{background:#fff8e6;color:#a07000}
    .badge-failed{background:#fff0f0;color:#c41e1e}
    .badge-approved{background:#e8f0fe;color:#1a56db}

    /* Empty state */
    .empty-state{text-align:center;padding:60px 20px}
    .empty-state .es-icon{width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#f5f6fa,#eee);display:flex;align-items:center;justify-content:center;font-size:2rem;color:#ccc;margin:0 auto 20px}
    .empty-state h4{font-size:1.1rem;font-weight:700;color:#1a1426;margin:0 0 8px}
    .empty-state p{font-size:.88rem;color:#aaa;margin:0}

    /* Load more */
    .btn-load-more{background:#fff;border:2px solid #eee;border-radius:12px;padding:12px 28px;font-size:.9rem;font-weight:700;color:#777;transition:all .25s ease;display:block;margin:8px auto 0;cursor:pointer}
    .btn-load-more:hover{border-color:#e51c24;color:#e51c24}

    /* Quick actions sidebar */
    .quick-actions{display:flex;flex-direction:column;gap:14px}
    .qa-card{border-radius:14px;padding:18px 20px;color:#fff;text-decoration:none;display:flex;align-items:center;gap:14px;transition:all .25s ease;position:relative;overflow:hidden}
    .qa-card:hover{transform:translateY(-3px);box-shadow:0 10px 24px rgba(0,0,0,.15);color:#fff}
    .qa-card::before{content:'';position:absolute;top:0;right:0;width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,.1);transform:translate(20px,-20px)}
    .qa-card .qa-icon{width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0}
    .qa-card .qa-label{font-size:.95rem;font-weight:600;position:relative}
    .qa-card .qa-arr{margin-left:auto;opacity:.6;font-size:1rem;position:relative}
    .qa-deposit{background:linear-gradient(135deg,#e51c24,#AC39D4)}
    .qa-transfer{background:linear-gradient(135deg,#1a1426,#3a2060)}
    .qa-fx{background:linear-gradient(135deg,#1565c0,#42a5f5)}

    /* Modal */
    .modal-content{border:none;border-radius:18px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.2)}
    .modal-header{background:linear-gradient(135deg,#1a1426 0%,#e51c24 60%,#AC39D4 100%);padding:28px;border:none;text-align:center;flex-direction:column;align-items:center;position:relative}
    .modal-header .btn-close{position:absolute;top:16px;right:16px;filter:brightness(0) invert(1);opacity:.7}
    .modal-header .btn-close:hover{opacity:1}
    .modal-icon-wrap{width:64px;height:64px;border-radius:20px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:1.6rem;color:#fff;margin:0 auto 14px}
    .modal-txn-amount{font-size:1.8rem;font-weight:800;color:#fff;margin-bottom:8px}
    .modal-body{padding:24px 28px}
    .detail-row{display:flex;justify-content:space-between;align-items:flex-start;padding:12px 0;border-bottom:1px solid #f5f5f5}
    .detail-row:last-child{border-bottom:none}
    .detail-label{font-size:.78rem;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:.8px;display:flex;align-items:center;gap:6px}
    .detail-value{font-size:.88rem;font-weight:600;color:#1a1426;text-align:right;max-width:60%}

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
    <h1>Transaction History</h1>
    <p>A full record of your account activity</p>
  </div>

  <div class="row g-4">
    <div class="col-lg-8">

      <!-- Balance Banner -->
      <div class="balance-banner">
        <div class="bb-label">Available Balance</div>
        <div class="bb-amount">{{Auth::user()->currency}}{{number_format($balance ?? 0, 2, '.', ',')}}</div>
        <div class="bb-account">
          <i class="bi bi-wallet2"></i>
          <span id="accountNumber">{{Auth::user()->a_number}}</span>
          <i class="bi bi-copy" id="copyIcon" onclick="copyAccountNumber()" title="Copy account number"></i>
        </div>
      </div>

      <!-- Transactions Card -->
      <div class="section-card">
        <div class="sc-head">
          <div class="sc-icon" style="background:linear-gradient(135deg,#e51c24,#AC39D4)">
            <i class="bi bi-receipt"></i>
          </div>
          <div>
            <h3>All Transactions</h3>
            <p>Tap any row to view full details</p>
          </div>
        </div>
        <div class="sc-body">

          @if($transaction->isEmpty())
            <div class="empty-state">
              <div class="es-icon"><i class="bi bi-clock-history"></i></div>
              <h4>No transactions yet</h4>
              <p>Your transaction history will appear here once you start transacting.</p>
            </div>
          @else
            @foreach($transaction as $details)
              @php
                $isDebit = in_array($details->transaction, ['Bank Transfer','Paypal Withdrawal','Skrill Withdrawal','Crypto Withdrawal']);
                $isLoan  = $details->transaction == 'Loan';
                $isCard  = $details->transaction == 'Card';

                if ($isCard && $details->transaction_status == '1') {
                  $statusLabel = 'Approved'; $statusClass = 'badge-approved';
                } elseif ($details->transaction_status == '1') {
                  $statusLabel = 'Successful'; $statusClass = 'badge-success';
                } elseif ($details->transaction_status == '0') {
                  $statusLabel = 'Pending'; $statusClass = 'badge-pending';
                } else {
                  $statusLabel = 'Failed'; $statusClass = 'badge-failed';
                }

                $iconMap = [
                  'Bank Transfer'      => ['bi-arrow-right','debit'],
                  'Loan'               => ['bi-cash-stack','credit'],
                  'Card'               => ['bi-credit-card','neutral'],
                  'Crypto Withdrawal'  => ['bi-currency-bitcoin','debit'],
                  'Paypal Withdrawal'  => ['bi-paypal','debit'],
                  'Skrill Withdrawal'  => ['bi-wallet2','debit'],
                  'Deposit'            => ['bi-file-earmark-check','credit'],
                ];
                $iconData  = $iconMap[$details->transaction] ?? ['bi-receipt','neutral'];
                $iconClass = $iconData[0];
                $colorClass= $iconData[1];
              @endphp

              <div class="txn-row"
                   role="button"
                   data-bs-toggle="modal"
                   data-bs-target="#txnDetailModal"
                   data-txn-id="{{ $details->transaction_id ?? 'N/A' }}"
                   data-txn-ref="{{ $details->transaction_ref ?? 'N/A' }}"
                   data-txn-category="{{ $details->transaction }}"
                   data-txn-type="{{ $details->transaction_type ?? 'N/A' }}"
                   data-txn-description="{{ $details->transaction_description }}"
                   data-txn-amount="{{ Auth::user()->currency }}{{ number_format($details->transaction_amount, 2) }}"
                   data-txn-sign="{{ $isDebit ? '-' : '+' }}"
                   data-txn-status="{{ $statusLabel }}"
                   data-txn-status-class="{{ $statusClass }}"
                   data-txn-date="{{ $details->created_at->format('M d, Y · h:i A') }}"
                   data-txn-sender="{{ $details->sender_name ?? '' }}"
                   data-txn-sender-account="{{ $details->sender_account ?? '' }}"
                   data-txn-bank="{{ $details->bank_name ?? '' }}"
                   data-txn-wallet-type="{{ $details->wallet_type ?? '' }}"
                   data-txn-wallet-address="{{ $details->wallet_address ?? '' }}"
                   data-txn-icon="{{ $iconClass }}">

                <div class="txn-icon {{ $colorClass }}">
                  <i class="bi {{ $iconClass }}"></i>
                </div>

                <div class="flex-grow-1">
                  <div class="txn-desc">{{ Str::limit($details->transaction_description, 35) }}</div>
                  <div class="txn-date">{{ $details->created_at->format('M d, Y · h:i A') }}</div>
                </div>

                <div class="text-end">
                  <div class="txn-amount {{ $isDebit ? 'debit' : 'credit' }}">
                    @if($isDebit)
                      -{{ Auth::user()->currency }}{{ number_format($details->transaction_amount, 2) }}
                    @elseif($isLoan || $details->transaction == 'Deposit')
                      +{{ Auth::user()->currency }}{{ number_format($details->transaction_amount, 2) }}
                    @else
                      {{ Auth::user()->currency }}{{ number_format($details->transaction_amount, 2) }}
                    @endif
                  </div>
                  <span class="badge-status {{ $statusClass }}">{{ $statusLabel }}</span>
                </div>

                <i class="bi bi-chevron-right txn-arrow"></i>
              </div>
            @endforeach

            <button class="btn-load-more mt-2">Load More</button>
          @endif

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
        <a href="{{route('bank')}}" class="qa-card qa-transfer">
          <div class="qa-icon"><i class="bi bi-arrow-left-right"></i></div>
          <span class="qa-label">Bank Transfer</span>
          <i class="bi bi-chevron-right qa-arr"></i>
        </a>
        <a href="{{route('cfx')}}" class="qa-card qa-fx">
          <div class="qa-icon"><i class="bi bi-bar-chart-line"></i></div>
          <span class="qa-label">FX Trading</span>
          <i class="bi bi-chevron-right qa-arr"></i>
        </a>
      </div>
    </div>

  </div>
</div>

<!-- Transaction Detail Modal -->
<div class="modal fade" id="txnDetailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-icon-wrap" id="modalIconWrap">
          <i class="bi bi-receipt" id="modalIcon"></i>
        </div>
        <div class="modal-txn-amount" id="modalAmount"></div>
        <span class="badge-status" id="modalStatusBadge"></span>
      </div>
      <div class="modal-body">
        <div class="detail-row">
          <span class="detail-label"><i class="bi bi-tag"></i> Category</span>
          <span class="detail-value" id="modalCategory"></span>
        </div>
        <div class="detail-row">
          <span class="detail-label"><i class="bi bi-arrow-left-right"></i> Type</span>
          <span class="detail-value" id="modalType"></span>
        </div>
        <div class="detail-row">
          <span class="detail-label"><i class="bi bi-file-text"></i> Description</span>
          <span class="detail-value" id="modalDescription"></span>
        </div>
        <div class="detail-row">
          <span class="detail-label"><i class="bi bi-hash"></i> Transaction ID</span>
          <span class="detail-value" id="modalTxnId" style="font-family:'Courier New',monospace;font-size:.82rem"></span>
        </div>
        <div class="detail-row">
          <span class="detail-label"><i class="bi bi-bookmark"></i> Reference</span>
          <span class="detail-value" id="modalRef" style="font-family:'Courier New',monospace;font-size:.82rem"></span>
        </div>
        <div class="detail-row" id="senderNameRow" style="display:none">
          <span class="detail-label"><i class="bi bi-person"></i> Sender Name</span>
          <span class="detail-value" id="modalSenderName"></span>
        </div>
        <div class="detail-row" id="senderAccountRow" style="display:none">
          <span class="detail-label"><i class="bi bi-wallet2"></i> Sender Account</span>
          <span class="detail-value" id="modalSenderAccount"></span>
        </div>
        <div class="detail-row" id="bankNameRow" style="display:none">
          <span class="detail-label"><i class="bi bi-bank"></i> Bank Name</span>
          <span class="detail-value" id="modalBankName"></span>
        </div>
        <div class="detail-row" id="walletTypeRow" style="display:none">
          <span class="detail-label"><i class="bi bi-currency-bitcoin"></i> Wallet Type</span>
          <span class="detail-value" id="modalWalletType"></span>
        </div>
        <div class="detail-row" id="walletAddressRow" style="display:none">
          <span class="detail-label"><i class="bi bi-wallet2"></i> Wallet Address</span>
          <span class="detail-value" id="modalWalletAddress" style="font-family:'Courier New',monospace;font-size:.78rem;word-break:break-all"></span>
        </div>
        <div class="detail-row">
          <span class="detail-label"><i class="bi bi-check-circle"></i> Status</span>
          <span class="detail-value" id="modalStatusRow"></span>
        </div>
        <div class="detail-row">
          <span class="detail-label"><i class="bi bi-calendar3"></i> Date</span>
          <span class="detail-value" id="modalDate"></span>
        </div>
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

    // Populate transaction detail modal
    const txnModal = document.getElementById('txnDetailModal');
    if (txnModal) {
      txnModal.addEventListener('show.bs.modal', function (event) {
        const row = event.relatedTarget;

        const category    = row.getAttribute('data-txn-category');
        const sign        = row.getAttribute('data-txn-sign');
        const amount      = row.getAttribute('data-txn-amount');
        const status      = row.getAttribute('data-txn-status');
        const statusClass = row.getAttribute('data-txn-status-class');
        const icon        = row.getAttribute('data-txn-icon');

        const iconMap = {
          'Bank Transfer':     'bi-arrow-right',
          'Loan':              'bi-cash-stack',
          'Card':              'bi-credit-card',
          'Crypto Withdrawal': 'bi-currency-bitcoin',
          'Paypal Withdrawal': 'bi-paypal',
          'Skrill Withdrawal': 'bi-wallet2',
          'Deposit':           'bi-file-earmark-check',
        };

        document.getElementById('modalIcon').className = 'bi ' + (iconMap[category] || 'bi-receipt');
        document.getElementById('modalAmount').textContent = sign + amount;

        const badge = document.getElementById('modalStatusBadge');
        badge.textContent = status;
        badge.className = 'badge-status ' + statusClass;

        document.getElementById('modalCategory').textContent    = category || 'N/A';
        document.getElementById('modalType').textContent        = row.getAttribute('data-txn-type') || 'N/A';
        document.getElementById('modalDescription').textContent = row.getAttribute('data-txn-description');
        document.getElementById('modalTxnId').textContent       = row.getAttribute('data-txn-id');
        document.getElementById('modalRef').textContent         = row.getAttribute('data-txn-ref');

        const senderName    = row.getAttribute('data-txn-sender');
        const senderAccount = row.getAttribute('data-txn-sender-account');
        const bankName      = row.getAttribute('data-txn-bank');
        const walletType    = row.getAttribute('data-txn-wallet-type');
        const walletAddress = row.getAttribute('data-txn-wallet-address');

        const senderNameRow    = document.getElementById('senderNameRow');
        const senderAccountRow = document.getElementById('senderAccountRow');
        const bankNameRow      = document.getElementById('bankNameRow');
        const walletTypeRow    = document.getElementById('walletTypeRow');
        const walletAddressRow = document.getElementById('walletAddressRow');

        senderNameRow.style.display    = senderName    ? 'flex' : 'none';
        senderAccountRow.style.display = senderAccount ? 'flex' : 'none';
        bankNameRow.style.display      = bankName      ? 'flex' : 'none';
        walletTypeRow.style.display    = walletType    ? 'flex' : 'none';
        walletAddressRow.style.display = walletAddress ? 'flex' : 'none';

        if (senderName)    document.getElementById('modalSenderName').textContent    = senderName;
        if (senderAccount) document.getElementById('modalSenderAccount').textContent = senderAccount;
        if (bankName)      document.getElementById('modalBankName').textContent      = bankName;
        if (walletType)    document.getElementById('modalWalletType').textContent    = walletType;
        if (walletAddress) document.getElementById('modalWalletAddress').textContent = walletAddress;

        document.getElementById('modalStatusRow').innerHTML = `<span class="badge-status ${statusClass}">${status}</span>`;
        document.getElementById('modalDate').textContent    = row.getAttribute('data-txn-date');
      });
    }
  });
</script>
</body>
</html>
