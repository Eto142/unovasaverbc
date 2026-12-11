@include('admin.header', ['title' => trim($userProfile->first_name.' '.$userProfile->last_name)])
@include('admin.navbar')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css">
<style>
.content-wrapper{padding-bottom:90px}
/* hero */
.u-hero{background:linear-gradient(135deg,#0b0c10 0%,#1c1f27 55%,#2a1a2e 100%);border-radius:.85rem;padding:1.5rem 1.75rem;color:#fff;position:relative;overflow:hidden}
.u-hero::before{content:'';position:absolute;top:-50px;right:-50px;width:200px;height:200px;border-radius:50%;background:rgba(229,28,36,.13);pointer-events:none}
.u-hero::after{content:'';position:absolute;bottom:-35px;left:30px;width:130px;height:130px;border-radius:50%;background:rgba(172,57,212,.11);pointer-events:none}
.u-avatar{width:76px;height:76px;object-fit:cover;border-radius:50%;border:3px solid rgba(255,255,255,.22);box-shadow:0 4px 18px rgba(0,0,0,.35);flex-shrink:0}
.u-name{font-size:1.3rem;font-weight:700;line-height:1.2}
.u-sub{font-size:.8rem;opacity:.6;margin-top:.2rem}
.u-pill{display:inline-flex;align-items:center;gap:.3rem;padding:.22rem .6rem;border-radius:20px;font-size:.7rem;font-weight:600}
.u-pill.ok  {background:rgba(25,135,84,.25);color:#75f5b0;border:1px solid rgba(25,135,84,.35)}
.u-pill.bad {background:rgba(229,28,36,.25);color:#ff9fa3;border:1px solid rgba(229,28,36,.35)}
.u-pill.warn{background:rgba(255,193,7,.2);color:#ffe082;border:1px solid rgba(255,193,7,.3)}
.u-pill.info{background:rgba(13,110,253,.25);color:#90c8ff;border:1px solid rgba(13,110,253,.35)}
.h-chip{background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.14);border-radius:.55rem;padding:.5rem .9rem;min-width:115px}
.h-chip .lbl{font-size:.63rem;opacity:.5;text-transform:uppercase;letter-spacing:.5px}
.h-chip .val{font-size:1rem;font-weight:700;margin-top:.1rem;white-space:nowrap}
/* financial summary */
.fin-row{display:grid;grid-template-columns:repeat(4,1fr);gap:.85rem;margin-bottom:1.1rem}
@media(max-width:991px){.fin-row{grid-template-columns:repeat(2,1fr)}}
@media(max-width:479px){.fin-row{grid-template-columns:1fr 1fr}}
.fin-card{background:#fff;border-radius:.75rem;border:1px solid #e9ecef;padding:.9rem 1rem;display:flex;align-items:center;gap:.8rem;box-shadow:0 1px 6px rgba(0,0,0,.05)}
.fin-icon{width:44px;height:44px;border-radius:.55rem;display:flex;align-items:center;justify-content:center;font-size:1.15rem;flex-shrink:0}
.fc-lbl{font-size:.68rem;color:#6c757d;text-transform:uppercase;letter-spacing:.4px;font-weight:600}
.fc-val{font-size:1.05rem;font-weight:700;color:#212529;white-space:nowrap}
.fc-sub{font-size:.7rem;color:#adb5bd;margin-top:.1rem}
/* two col layout */
.page-cols{display:grid;grid-template-columns:255px 1fr;gap:1rem;align-items:start}
@media(max-width:991px){.page-cols{grid-template-columns:1fr}}
/* info panel */
.info-panel{background:#f8f9fa;border-radius:.75rem;padding:.9rem 1rem}
.ip-title{font-size:.67rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#adb5bd;margin:0 0 .4rem}
.ip-row{display:flex;justify-content:space-between;align-items:flex-start;gap:.5rem;padding:.35rem 0;border-bottom:1px solid rgba(0,0,0,.05);font-size:.81rem}
.ip-row:last-child{border-bottom:0}
.ip-row .lbl{color:#6c757d;font-weight:500;display:flex;align-items:center;gap:.35rem;white-space:nowrap;flex-shrink:0}
.ip-row .val{font-weight:600;color:#212529;text-align:right;word-break:break-word}
/* action cards */
.act-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:.85rem;margin-bottom:1rem}
@media(max-width:767px){.act-grid{grid-template-columns:1fr 1fr}}
@media(max-width:479px){.act-grid{grid-template-columns:1fr}}
.act-card{border:none;border-radius:.75rem;box-shadow:0 2px 10px rgba(0,0,0,.07);overflow:hidden}
.ac-head{padding:.6rem .9rem;display:flex;align-items:center;gap:.45rem;font-size:.8rem;font-weight:700}
.ac-body{padding:.85rem .9rem;display:grid;gap:.5rem}
/* tabs */
.u-tabs{border-bottom:2px solid #e9ecef;display:flex;flex-wrap:wrap;list-style:none;padding:0;margin:0;gap:0}
.u-tabs li button{background:none;border:none;outline:none;padding:.6rem .9rem;font-size:.82rem;font-weight:600;color:#6c757d;border-bottom:2px solid transparent;margin-bottom:-2px;cursor:pointer;transition:all .18s;white-space:nowrap}
.u-tabs li button:hover{color:#212529;background:rgba(0,0,0,.03)}
.u-tabs li button.active{color:#e51c24;border-bottom-color:#e51c24}
.tab-wrap{border:1px solid #e9ecef;border-top:none;border-radius:0 0 .75rem .75rem;background:#fff}
.t-pane{display:none;padding:1.1rem}
.t-pane.active{display:block}
/* table */
.u-tbl{width:100%;border-collapse:collapse}
.u-tbl thead th{background:#f8f9fa;padding:.6rem .8rem;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#6c757d;border-bottom:2px solid #e9ecef;white-space:nowrap}
.u-tbl tbody td{padding:.62rem .8rem;font-size:.83rem;border-bottom:1px solid #f1f3f5;vertical-align:middle}
.u-tbl tbody tr:last-child td{border-bottom:0}
.u-tbl tbody tr:hover{background:#fafbfc}
.td-amt{font-weight:700;font-size:.92rem;color:#212529;white-space:nowrap}
/* soft badges */
.b-ok  {background:#d1f5e0;color:#0a6632;border:1px solid #a3e6c3;padding:.2rem .5rem;border-radius:.35rem;font-size:.72rem;font-weight:600;white-space:nowrap}
.b-pend{background:#fff3cd;color:#856404;border:1px solid #ffd970;padding:.2rem .5rem;border-radius:.35rem;font-size:.72rem;font-weight:600;white-space:nowrap}
.b-fail{background:#fde8ea;color:#9d1b25;border:1px solid #f5b0b5;padding:.2rem .5rem;border-radius:.35rem;font-size:.72rem;font-weight:600;white-space:nowrap}
.b-type{background:#f0f2f5;color:#495057;border:1px solid #dee2e6;padding:.2rem .5rem;border-radius:.35rem;font-size:.72rem;font-weight:600;white-space:nowrap}
/* date form */
.d-form{display:flex;align-items:center;gap:.35rem;flex-wrap:wrap}
.d-form input{font-size:.76rem;padding:.27rem .45rem;min-width:150px;border:1px solid #dee2e6;border-radius:.35rem}
.d-form button{font-size:.76rem;padding:.27rem .5rem;white-space:nowrap}
/* btn cluster */
.btn-cl{display:flex;gap:.3rem;flex-wrap:wrap;align-items:center}
.btn-cl .btn{padding:.27rem .5rem;font-size:.79rem}
/* empty */
.empty-st{text-align:center;color:#ced4da;padding:2.5rem 1rem}
.empty-st i{font-size:2rem;display:block;margin-bottom:.4rem}
/* mobile table */
@media(max-width:768px){
  .u-tbl{border:0}
  .u-tbl thead{display:none}
  .u-tbl tbody tr{display:block;margin-bottom:1rem;border:1px solid #dee2e6;border-radius:.6rem;overflow:hidden}
  .u-tbl tbody td{display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #f0f0f0;padding:.5rem .8rem}
  .u-tbl tbody td::before{content:attr(data-label);font-weight:700;font-size:.74rem;color:#6c757d;margin-right:.5rem;flex-shrink:0}
  .u-tbl tbody td:last-child{border-bottom:0}
  .btn-cl{justify-content:flex-end}
}
</style>

<div class="content-wrapper">

{{-- $args[0].Value -replace '[^\x00-\x7F]', '-' --}}
<div class="d-flex align-items-center gap-2 mb-3">
  <a href="{{ route('admin.manage.users') }}" class="btn btn-sm btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i>All Users
  </a>
  <span class="text-muted small">/</span>
  <span class="text-muted small">{{ $userProfile->first_name }} {{ $userProfile->last_name }}</span>
</div>

{{-- $args[0].Value -replace '[^\x00-\x7F]', '-' --}}
<div class="u-hero mb-3">
  <div class="d-flex flex-wrap align-items-center gap-3">
    <img src="{{ $userProfile->display_picture ? asset('uploads/display/'.$userProfile->display_picture) : asset('assets/images/avatar.jpg') }}"
         alt="Avatar" class="u-avatar">
    <div class="flex-grow-1" style="position:relative;z-index:1;min-width:0">
      <div class="u-name">{{ $userProfile->first_name }} {{ $userProfile->last_name }}</div>
      <div class="u-sub">{{ $userProfile->email }} &nbsp;&middot;&nbsp; Acct #{{ $userProfile->a_number }}</div>
      <div class="d-flex flex-wrap gap-2 mt-2">
        @if($userProfile->user_status==='0')
          <span class="u-pill ok"><i class="bi bi-check-circle-fill"></i> Active</span>
        @else
          <span class="u-pill bad"><i class="bi bi-lock-fill"></i> Frozen</span>
        @endif
        @if($userProfile->user_block==='1')
          <span class="u-pill warn"><i class="bi bi-person-x-fill"></i> Blocked</span>
        @endif
        @if($userProfile->kyc_status=='1')
          <span class="u-pill info"><i class="bi bi-patch-check-fill"></i> KYC Verified</span>
        @elseif($userProfile->kyc_status=='2')
          <span class="u-pill bad"><i class="bi bi-x-circle-fill"></i> KYC Declined</span>
        @elseif($userProfile->id_card || $userProfile->passport || $userProfile->driver_license)
          <span class="u-pill warn"><i class="bi bi-hourglass-split"></i> KYC Pending</span>
        @endif
        @if($userProfile->user_activity==='1')
          <span class="u-pill warn"><i class="bi bi-activity"></i> ML Active</span>
        @endif
      </div>
    </div>
    <div class="d-flex flex-wrap gap-2" style="position:relative;z-index:1">
      <div class="h-chip">
        <div class="lbl">Balance</div>
        <div class="val">{{ $userProfile->currency }}{{ number_format($balance,2) }}</div>
      </div>
      <div class="h-chip">
        <div class="lbl">Loan Limit</div>
        <div class="val">{{ $userProfile->currency }}{{ number_format($userProfile->eligible_loan,2) }}</div>
      </div>
      <div class="h-chip">
        <div class="lbl">Country</div>
        <div class="val" style="font-size:.88rem">{{ $userProfile->country ?: '&mdash;' }}</div>
      </div>
    </div>
  </div>
</div>

{{-- $args[0].Value -replace '[^\x00-\x7F]', '-' --}}
@php
  $totalCredits  = $user_transactions->where('transaction_type','Credit')->sum('transaction_amount');
  $totalDebits   = $user_transactions->where('transaction_type','Debit')->sum('transaction_amount');
  $totalDeposits = $userdeposits->where('status','1')->sum('amount');
  $totalLoans    = $loan->where('status','1')->sum('amount');
  $pendingTx     = $user_transactions->where('transaction_status','0')->count();
  $pendingDep    = $userdeposits->where('status','0')->count();
  $pendingLoans  = $loan->where('status','0')->count();
  $pendingCards  = $usercards->where('status','0')->count();
@endphp

<div class="fin-row">
  <div class="fin-card">
    <div class="fin-icon" style="background:#d1f5e0;color:#0a6632"><i class="bi bi-arrow-down-circle-fill"></i></div>
    <div>
      <div class="fc-lbl">Total Credits</div>
      <div class="fc-val">{{ $userProfile->currency }}{{ number_format($totalCredits,2) }}</div>
      <div class="fc-sub">{{ $user_transactions->where('transaction_type','Credit')->count() }} credit tx &bull; {{ $pendingTx }} pending</div>
    </div>
  </div>
  <div class="fin-card">
    <div class="fin-icon" style="background:#fde8ea;color:#9d1b25"><i class="bi bi-arrow-up-circle-fill"></i></div>
    <div>
      <div class="fc-lbl">Total Debits</div>
      <div class="fc-val">{{ $userProfile->currency }}{{ number_format($totalDebits,2) }}</div>
      <div class="fc-sub">{{ $user_transactions->where('transaction_type','Debit')->count() }} debit tx</div>
    </div>
  </div>
  <div class="fin-card">
    <div class="fin-icon" style="background:#cfe2ff;color:#0a4a9e"><i class="bi bi-cash-stack"></i></div>
    <div>
      <div class="fc-lbl">Approved Deposits</div>
      <div class="fc-val">{{ $userProfile->currency }}{{ number_format($totalDeposits,2) }}</div>
      <div class="fc-sub">{{ $pendingDep }} pending &bull; {{ $userdeposits->count() }} total</div>
    </div>
  </div>
  <div class="fin-card">
    <div class="fin-icon" style="background:#ede3ff;color:#5a1fa5"><i class="bi bi-currency-exchange"></i></div>
    <div>
      <div class="fc-lbl">Approved Loans</div>
      <div class="fc-val">{{ $userProfile->currency }}{{ number_format($totalLoans,2) }}</div>
      <div class="fc-sub">{{ $pendingLoans }} pending &bull; {{ $loan->count() }} total</div>
    </div>
  </div>
</div>

{{-- TWO-COLUMN LAYOUT --}}
<div class="page-cols mb-3">

  {{-- $args[0].Value -replace '[^\x00-\x7F]', '-' --}}
  <div class="info-panel">
    <p class="ip-title"><i class="bi bi-person-lines-fill me-1"></i>Profile</p>
    <div class="ip-row"><span class="lbl"><i class="bi bi-envelope"></i>Email</span><span class="val">{{ $userProfile->email }}</span></div>
    <div class="ip-row"><span class="lbl"><i class="bi bi-credit-card"></i>Acct #</span><span class="val">{{ $userProfile->a_number }}</span></div>
    <div class="ip-row"><span class="lbl"><i class="bi bi-phone"></i>Phone</span><span class="val">{{ $userProfile->phone_number ?: '&mdash;' }}</span></div>
    <div class="ip-row"><span class="lbl"><i class="bi bi-globe"></i>Country</span><span class="val">{{ $userProfile->country ?: '&mdash;' }}</span></div>
    <div class="ip-row"><span class="lbl"><i class="bi bi-key"></i>Acct Pin</span><span class="val">{{ $userProfile->account_pin ?: '&mdash;' }}</span></div>
    <div class="ip-row"><span class="lbl"><i class="bi bi-shield-lock"></i>TAC</span><span class="val">{{ $userProfile->otp ?: '&mdash;' }}</span></div>
    <div class="ip-row">
      <span class="lbl"><i class="bi bi-wallet2"></i>Balance</span>
      <span class="val" style="color:#157347;font-size:.95rem">{{ $userProfile->currency }}{{ number_format($balance,2) }}</span>
    </div>
    <div class="ip-row">
      <span class="lbl"><i class="bi bi-cash-coin"></i>Loan Limit</span>
      <span class="val">{{ $userProfile->currency }}{{ number_format($userProfile->eligible_loan,2) }}</span>
    </div>
    <p class="ip-title mt-3"><i class="bi bi-truck me-1"></i>Delivery</p>
    <div class="ip-row"><span class="lbl"><i class="bi bi-person"></i>Name</span><span class="val">{{ $userProfile->fname ?: '&mdash;' }}</span></div>
    <div class="ip-row"><span class="lbl"><i class="bi bi-geo-alt"></i>Address</span><span class="val">{{ $userProfile->delivery_address ?: '&mdash;' }}</span></div>
    <div class="ip-row"><span class="lbl"><i class="bi bi-phone"></i>Phone</span><span class="val">{{ $userProfile->delivery_phone ?: '&mdash;' }}</span></div>
    <div class="ip-row"><span class="lbl"><i class="bi bi-envelope"></i>Email</span><span class="val">{{ $userProfile->emailAddress ?: '&mdash;' }}</span></div>
  </div>

  {{-- $args[0].Value -replace '[^\x00-\x7F]', '-' --}}
  <div class="act-grid">

    {{-- $args[0].Value -replace '[^\x00-\x7F]', '-' --}}
    <div class="act-card">
      <div class="ac-head" style="background:#1c1f27;color:#fff"><i class="bi bi-shield-lock"></i> Account Status</div>
      <div class="ac-body">
        @if($userProfile->user_status==="0")
          <a href="{{route('admin.verify_user',$userProfile->id)}}" class="btn btn-outline-danger btn-sm"
             onclick="return confirm('Freeze this account?')"><i class="bi bi-lock"></i> Freeze Account</a>
        @else
          <a href="{{route('admin.unfreeze_user',$userProfile->id)}}" class="btn btn-outline-success btn-sm">
            <i class="bi bi-unlock"></i> Unfreeze Account</a>
        @endif
        @if($userProfile->user_block==="0")
          <a href="{{route('admin.user_block',$userProfile->id)}}" class="btn btn-outline-warning btn-sm"
             onclick="return confirm('Block this user?')"><i class="bi bi-person-x"></i> Block User</a>
        @else
          <a href="{{route('admin.iuser_block',$userProfile->id)}}" class="btn btn-outline-success btn-sm">
            <i class="bi bi-person-check"></i> Unblock User</a>
        @endif
        @if($userProfile->user_activity==="0")
          <a href="{{route('admin.user_activity',$userProfile->id)}}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-activity"></i> Activate ML</a>
        @else
          <a href="{{route('admin.iuser_activity',$userProfile->id)}}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-eye-slash"></i> Deactivate ML</a>
        @endif
        <a href="{{route('admin.impersonate',$userProfile->id)}}" class="btn btn-dark btn-sm"
           onclick="return confirm('Log in as this user?')"><i class="bi bi-box-arrow-in-right"></i> Access Account</a>
      </div>
    </div>

    {{-- $args[0].Value -replace '[^\x00-\x7F]', '-' --}}
    <div class="act-card">
      <div class="ac-head" style="background:#157347;color:#fff"><i class="bi bi-cash-coin"></i> Financial</div>
      <div class="ac-body">
        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#creditModal">
          <i class="bi bi-plus-circle"></i> Credit Account</button>
        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#debitModal">
          <i class="bi bi-dash-circle"></i> Debit Account</button>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#loanModal">
          <i class="bi bi-currency-dollar"></i> Update Loan Limit</button>
      </div>
    </div>

    {{-- $args[0].Value -replace '[^\x00-\x7F]', '-' --}}
    <div class="act-card">
      <div class="ac-head" style="background:#b08500;color:#fff"><i class="bi bi-key"></i> Security</div>
      <div class="ac-body">
        <button class="btn btn-outline-dark btn-sm" data-bs-toggle="modal" data-bs-target="#tacModal">
          <i class="bi bi-shield-lock"></i> Update TAC Code</button>
        <button class="btn btn-outline-dark btn-sm" data-bs-toggle="modal" data-bs-target="#emailModal">
          <i class="bi bi-envelope"></i> Update Email</button>
      </div>
    </div>

  </div>{{-- /act-grid --}}
</div>{{-- /page-cols --}}

{{-- $args[0].Value -replace '[^\x00-\x7F]', '-' --}}
<ul class="u-tabs" id="uTabs">
  <li><button class="active" data-tab="tx">
    <i class="bi bi-list-check me-1"></i>Transactions
    @if($user_transactions->count())<span class="badge bg-secondary ms-1" style="font-size:.62rem">{{$user_transactions->count()}}</span>@endif
  </button></li>
  <li><button data-tab="dep">
    <i class="bi bi-cash-stack me-1"></i>Deposits
    @if($userdeposits->count())<span class="badge bg-secondary ms-1" style="font-size:.62rem">{{$userdeposits->count()}}</span>@endif
  </button></li>
  <li><button data-tab="loans">
    <i class="bi bi-currency-exchange me-1"></i>Loans
    @if($loan->count())<span class="badge bg-secondary ms-1" style="font-size:.62rem">{{$loan->count()}}</span>@endif
  </button></li>
  <li><button data-tab="kyc">
    <i class="bi bi-person-badge me-1"></i>KYC
    @if($userProfile->kyc_status=='0' && ($userProfile->id_card || $userProfile->passport || $userProfile->driver_license))
      <span class="badge bg-warning text-dark ms-1" style="font-size:.62rem">!</span>
    @endif
  </button></li>
  <li><button data-tab="cards">
    <i class="bi bi-credit-card me-1"></i>Cards
    @if($usercards->count())<span class="badge bg-secondary ms-1" style="font-size:.62rem">{{$usercards->count()}}</span>@endif
  </button></li>
</ul>

<div class="tab-wrap">

{{-- $args[0].Value -replace '[^\x00-\x7F]', '-' --}}
<div class="t-pane active" id="tab-tx">
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
      <h6 class="mb-0 fw-bold">Transaction History</h6>
      <span class="text-muted" style="font-size:.8rem">
        Credits: <strong>{{$userProfile->currency}}{{number_format($totalCredits,2)}}</strong> &nbsp;|&nbsp;
        Debits: <strong>{{$userProfile->currency}}{{number_format($totalDebits,2)}}</strong> &nbsp;|&nbsp;
        Pending: <strong>{{$pendingTx}}</strong>
      </span>
    </div>
    <form action="{{ route('admin.clear-all-transactions', $userProfile->id) }}" method="POST"
          onsubmit="return confirm('Delete ALL transactions for this user?')">
      @csrf @method('DELETE')
      <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash3 me-1"></i>Clear All</button>
    </form>
  </div>
  <div class="table-responsive">
    <table class="u-tbl">
      <thead>
        <tr><th>Ref</th><th>Type</th><th>Description</th><th>Amount</th><th>Status</th><th>Date</th><th>Actions</th></tr>
      </thead>
      <tbody>
      @forelse($user_transactions as $tx)
        <tr>
          <td data-label="Ref"><code style="font-size:.74rem;color:#6c757d">{{$tx->transaction_ref}}</code></td>
          <td data-label="Type"><span class="b-type">{{$tx->transaction_type}}</span></td>
          <td data-label="Description" style="max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="{{$tx->transaction_description}}">{{$tx->transaction_description}}</td>
          <td data-label="Amount" class="td-amt">{{$userProfile->currency}}{{number_format($tx->transaction_amount,2)}}</td>
          <td data-label="Status">
            @if($tx->transaction_status=='1')<span class="b-ok">Completed</span>
            @elseif($tx->transaction_status=='0')<span class="b-pend">Pending</span>
            @else<span class="b-fail">Failed</span>@endif
          </td>
          <td data-label="Date">
            <form action="{{ route('admin.update-transaction-date', $tx->id) }}" method="POST" class="d-form">
              @csrf
              <input type="datetime-local" name="new_date" value="{{ $tx->created_at->format('Y-m-d\TH:i') }}">
              <button type="submit" class="btn btn-sm btn-outline-primary">Save</button>
            </form>
          </td>
          <td data-label="Actions">
            <div class="btn-cl">
              <form action="{{route('admin.approve-transaction',$tx->id)}}" method="POST">
                @csrf
                <input type="hidden" name="transaction_status" value="1">
                <input type="hidden" name="user_id" value="{{$tx->user_id}}">
                <input type="hidden" name="currency" value="{{$userProfile->currency}}">
                <button class="btn btn-sm btn-success" title="Approve">&#10003;</button>
              </form>
              <form action="{{route('admin.decline-transaction',$tx->id)}}" method="POST">
                @csrf
                <input type="hidden" name="transaction_status" value="2">
                <input type="hidden" name="user_id" value="{{$tx->user_id}}">
                <input type="hidden" name="email" value="{{$tx->email}}">
                <input type="hidden" name="amount" value="{{$tx->amount}}">
                <input type="hidden" name="currency" value="{{$userProfile->currency}}">
                <button class="btn btn-sm btn-danger" title="Decline">&#10005;</button>
              </form>
              <form action="{{route('admin.delete-transaction',$tx->id)}}" method="POST"
                    onsubmit="return confirm('Delete permanently?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-dark" title="Delete"><i class="bi bi-trash3"></i></button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="7"><div class="empty-st"><i class="bi bi-inbox"></i>No transactions yet.</div></td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- $args[0].Value -replace '[^\x00-\x7F]', '-' --}}
<div class="t-pane" id="tab-dep">
  <div class="mb-3">
    <h6 class="mb-0 fw-bold">Deposit Records</h6>
    <span class="text-muted" style="font-size:.8rem">
      Approved Total: <strong>{{$userProfile->currency}}{{number_format($totalDeposits,2)}}</strong> &nbsp;|&nbsp;
      Pending: <strong>{{$pendingDep}}</strong> &nbsp;|&nbsp;
      Total Records: <strong>{{$userdeposits->count()}}</strong>
    </span>
  </div>
  <div class="table-responsive">
    <table class="u-tbl">
      <thead>
        <tr><th>#</th><th>Amount</th><th>Type</th><th>Proof</th><th>Status</th><th>Date</th><th>Actions</th></tr>
      </thead>
      <tbody>
      @forelse($userdeposits as $dep)
        <tr>
          <td data-label="#" class="text-muted" style="font-size:.78rem">{{$dep->id}}</td>
          <td data-label="Amount" class="td-amt">{{$userProfile->currency}}{{number_format($dep->amount,2)}}</td>
          <td data-label="Type"><span class="b-type">{{$dep->deposit_type}}</span></td>
          <td data-label="Proof">
            <a href="{{asset('uploads/cheque/'.$dep->front_cheque)}}" data-lightbox="dep-{{$dep->id}}">
              <img src="{{asset('uploads/cheque/'.$dep->front_cheque)}}" width="42" height="42"
                   style="object-fit:cover;border-radius:.35rem;border:1px solid #dee2e6">
            </a>
          </td>
          <td data-label="Status">
            @if($dep->status=='1')<span class="b-ok">Approved</span>
            @elseif($dep->status=='0')<span class="b-pend">Pending</span>
            @else<span class="b-fail">Declined</span>@endif
          </td>
          <td data-label="Date" style="font-size:.78rem;white-space:nowrap;color:#6c757d">
            {{ \Carbon\Carbon::parse($dep->created_at)->format('M j, Y g:i A') }}
          </td>
          <td data-label="Actions">
            <div class="btn-cl">
              <form action="{{ route('admin.approve-deposit',$dep->id) }}" method="POST">
                @csrf
                <input type="hidden" name="status" value="1">
                <input type="hidden" name="user_id" value="{{$userProfile->id}}">
                <input type="hidden" name="email" value="{{$userProfile->email}}">
                <input type="hidden" name="amount" value="{{$dep->amount}}">
                <input type="hidden" name="deposit_type" value="{{$dep->deposit_type}}">
                <button class="btn btn-sm btn-success" title="Approve">&#10003;</button>
              </form>
              <form action="{{ route('admin.decline-deposit',$dep->id) }}" method="POST">
                @csrf
                <input type="hidden" name="status" value="2">
                <input type="hidden" name="user_id" value="{{$userProfile->id}}">
                <input type="hidden" name="email" value="{{$userProfile->email}}">
                <input type="hidden" name="amount" value="{{$dep->amount}}">
                <input type="hidden" name="deposit_type" value="{{$dep->deposit_type}}">
                <button class="btn btn-sm btn-danger" title="Decline">&#10005;</button>
              </form>
              <form action="{{ route('admin.delete-deposit',$dep->id) }}" method="POST"
                    onsubmit="return confirm('Delete this deposit permanently?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-dark" title="Delete"><i class="bi bi-trash3"></i></button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="7"><div class="empty-st"><i class="bi bi-inbox"></i>No deposits yet.</div></td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- $args[0].Value -replace '[^\x00-\x7F]', '-' --}}
<div class="t-pane" id="tab-loans">
  <div class="mb-3">
    <h6 class="mb-0 fw-bold">Loan Applications</h6>
    <span class="text-muted" style="font-size:.8rem">
      Approved Total: <strong>{{$userProfile->currency}}{{number_format($totalLoans,2)}}</strong> &nbsp;|&nbsp;
      Pending: <strong>{{$pendingLoans}}</strong> &nbsp;|&nbsp;
      Total Records: <strong>{{$loan->count()}}</strong>
    </span>
  </div>
  <div class="table-responsive">
    <table class="u-tbl">
      <thead>
        <tr><th>#</th><th>Amount</th><th>Reason</th><th>Docs</th><th>SSN</th><th>Credit Score</th><th>Status</th><th>Date</th><th>Actions</th></tr>
      </thead>
      <tbody>
      @forelse($loan as $ln)
        <tr>
          <td data-label="#" class="text-muted" style="font-size:.78rem">{{$ln->id}}</td>
          <td data-label="Amount" class="td-amt">{{$userProfile->currency}}{{number_format($ln->amount,2)}}</td>
          <td data-label="Reason" style="max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="{{$ln->reason}}">{{$ln->reason}}</td>
          <td data-label="Docs">
            <div class="dropdown">
              <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-files me-1"></i>Docs
              </button>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{asset('uploads/loan/'.$ln->license)}}" target="_blank"><i class="bi bi-card-heading me-2"></i>License</a></li>
                <li><a class="dropdown-item" href="{{asset('uploads/loan/'.$ln->photoID)}}" target="_blank"><i class="bi bi-person-badge me-2"></i>Photo ID</a></li>
                <li><a class="dropdown-item" href="{{asset('uploads/loan/'.$ln->selfie)}}" target="_blank"><i class="bi bi-camera me-2"></i>Selfie</a></li>
              </ul>
            </div>
          </td>
          <td data-label="SSN" style="font-size:.78rem;color:#6c757d">{{$ln->ssn}}</td>
          <td data-label="Credit Score">
            <span style="background:#ede3ff;color:#5a1fa5;border:1px solid #d1b3ff;padding:.2rem .5rem;border-radius:.35rem;font-size:.72rem;font-weight:600">
              {{$ln->credit_score}}
            </span>
          </td>
          <td data-label="Status">
            @if($ln->status=='1')<span class="b-ok">Approved</span>
            @elseif($ln->status=='0')<span class="b-pend">Pending</span>
            @else<span class="b-fail">Declined</span>@endif
          </td>
          <td data-label="Date" style="font-size:.78rem;white-space:nowrap;color:#6c757d">
            {{ \Carbon\Carbon::parse($ln->created_at)->format('M j, Y g:i A') }}
          </td>
          <td data-label="Actions">
            <div class="btn-cl">
              <form action="{{route('admin.approve-loan',$ln->id)}}" method="POST">
                @csrf
                <input type="hidden" name="status" value="1">
                <input type="hidden" name="user_id" value="{{$userProfile->id}}">
                <input type="hidden" name="email" value="{{$userProfile->email}}">
                <input type="hidden" name="amount" value="{{$ln->amount}}">
                <input type="hidden" name="reason" value="{{$ln->reason}}">
                <button class="btn btn-sm btn-success" title="Approve">&#10003;</button>
              </form>
              <form action="{{route('admin.decline-loan',$ln->id)}}" method="POST">
                @csrf
                <input type="hidden" name="status" value="2">
                <input type="hidden" name="user_id" value="{{$userProfile->id}}">
                <input type="hidden" name="email" value="{{$userProfile->email}}">
                <input type="hidden" name="amount" value="{{$ln->amount}}">
                <input type="hidden" name="reason" value="{{$ln->reason}}">
                <button class="btn btn-sm btn-danger" title="Decline">&#10005;</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="9"><div class="empty-st"><i class="bi bi-inbox"></i>No loan applications yet.</div></td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- $args[0].Value -replace '[^\x00-\x7F]', '-' --}}
<div class="t-pane" id="tab-kyc">
  @if(session('message'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="bi bi-check-circle me-2"></i>{{ session('message') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  <div class="alert mb-4
    @if($userProfile->kyc_status=='1') alert-success
    @elseif($userProfile->kyc_status=='2') alert-danger
    @else alert-warning @endif d-flex align-items-center gap-2" role="alert">
    @if($userProfile->kyc_status=='1')
      <i class="bi bi-patch-check-fill fs-5"></i><strong>KYC Approved</strong> &mdash; Identity verified.
    @elseif($userProfile->kyc_status=='2')
      <i class="bi bi-x-octagon-fill fs-5"></i><strong>KYC Declined</strong> &mdash; Documents were rejected.
    @elseif($userProfile->id_card || $userProfile->passport || $userProfile->driver_license)
      <i class="bi bi-hourglass-split fs-5"></i><strong>Pending Review</strong> &mdash; Documents submitted, awaiting approval.
    @else
      <i class="bi bi-exclamation-triangle-fill fs-5"></i><strong>No Documents</strong> &mdash; User has not uploaded any ID yet.
    @endif
  </div>

  <div class="row g-3 mb-4">
    @foreach([
      ['field'=>'driver_license','label'=>"Driver's License",'icon'=>'bi-card-heading',           'color'=>'primary'],
      ['field'=>'id_card',       'label'=>'ID Card / Reverse','icon'=>'bi-credit-card-2-front',   'color'=>'success'],
      ['field'=>'passport',      'label'=>'Passport',         'icon'=>'bi-journal-bookmark-fill', 'color'=>'info'],
    ] as $doc)
    @php $file=$userProfile->{$doc['field']}; $ext=$file?strtolower(pathinfo($file,PATHINFO_EXTENSION)):''; @endphp
    <div class="col-md-4">
      <div class="card h-100 border-2 {{ $file ? 'border-'.$doc['color'] : 'border-secondary' }}">
        <div class="card-header d-flex align-items-center gap-2 {{ $file ? 'bg-'.$doc['color'].' text-white' : 'bg-light text-muted' }}">
          <i class="bi {{ $doc['icon'] }}"></i> {{ $doc['label'] }}
          <span class="badge ms-auto {{ $file ? 'bg-white text-'.$doc['color'] : 'bg-secondary' }}">
            {{ $file ? 'Uploaded' : 'Not uploaded' }}
          </span>
        </div>
        <div class="card-body d-flex align-items-center justify-content-center" style="min-height:170px">
          @if($file)
            @if(in_array($ext,['jpg','jpeg','png','gif','webp']))
              <a href="{{ asset('uploads/kyc/'.$file) }}" target="_blank">
                <img src="{{ asset('uploads/kyc/'.$file) }}" class="img-fluid rounded"
                     style="max-height:150px;cursor:zoom-in" alt="{{ $doc['label'] }}">
              </a>
            @else
              <a href="{{ asset('uploads/kyc/'.$file) }}" target="_blank" class="btn btn-outline-{{ $doc['color'] }}">
                <i class="bi bi-file-earmark-pdf me-2"></i>View PDF
              </a>
            @endif
          @else
            <div class="text-center text-muted">
              <i class="bi bi-image fs-1 d-block mb-2 opacity-25"></i>No document uploaded
            </div>
          @endif
        </div>
      </div>
    </div>
    @endforeach
  </div>

  @if($userProfile->id_card || $userProfile->passport || $userProfile->driver_license)
    <div class="d-flex gap-3 flex-wrap">
      <form action="{{ route('admin.accept-kyc',$userProfile->id) }}" method="POST">
        @csrf
        <button class="btn btn-success px-4" @if($userProfile->kyc_status=='1') disabled @endif>
          <i class="bi bi-check-circle-fill me-2"></i>{{ $userProfile->kyc_status=='1' ? 'Already Approved' : 'Approve KYC' }}
        </button>
      </form>
      <form action="{{ route('admin.decline-kyc',$userProfile->id) }}" method="POST">
        @csrf
        <button class="btn btn-danger px-4"
                @if($userProfile->kyc_status=='2') disabled @endif
                onclick="return confirm('Decline KYC? User will be notified by email.')">
          <i class="bi bi-x-circle-fill me-2"></i>{{ $userProfile->kyc_status=='2' ? 'Already Declined' : 'Decline KYC' }}
        </button>
      </form>
    </div>
  @else
    <div class="alert alert-secondary">
      <i class="bi bi-info-circle me-2"></i>No documents submitted yet. Actions appear once the user uploads their ID.
    </div>
  @endif
</div>

{{-- $args[0].Value -replace '[^\x00-\x7F]', '-' --}}
<div class="t-pane" id="tab-cards">
  <div class="mb-3">
    <h6 class="mb-0 fw-bold">Issued Cards</h6>
    <span class="text-muted" style="font-size:.8rem">
      Total: <strong>{{$usercards->count()}}</strong> &nbsp;|&nbsp;
      Pending: <strong>{{$pendingCards}}</strong>
    </span>
  </div>
  <div class="table-responsive">
    <table class="u-tbl">
      <thead>
        <tr><th>Card Number</th><th>CVC</th><th>Status</th><th>Date</th><th>Actions</th></tr>
      </thead>
      <tbody>
      @forelse($usercards as $card)
        <tr>
          <td data-label="Card Number"><code style="font-size:.82rem">{{$card->card_number}}</code></td>
          <td data-label="CVC" style="color:#6c757d">{{$card->card_cvc}}</td>
          <td data-label="Status">
            @if($card->status=='1')<span class="b-ok">Active</span>
            @elseif($card->status=='0')<span class="b-pend">Pending</span>
            @else<span class="b-fail">Declined</span>@endif
          </td>
          <td data-label="Date" style="font-size:.78rem;white-space:nowrap;color:#6c757d">
            {{ \Carbon\Carbon::parse($card->created_at)->format('M j, Y g:i A') }}
          </td>
          <td data-label="Actions">
            <div class="btn-cl">
              <form action="{{route('admin.approve-card',$card->id)}}" method="POST">
                @csrf
                <input type="hidden" name="status" value="1">
                <input type="hidden" name="user_id" value="{{$userProfile->id}}">
                <input type="hidden" name="email" value="{{$userProfile->email}}">
                <input type="hidden" name="amount" value="{{$card->amount}}">
                <input type="hidden" name="card_number" value="{{$card->card_number}}">
                <button class="btn btn-sm btn-success" title="Approve">&#10003;</button>
              </form>
              <form action="{{route('admin.decline-card',$card->id)}}" method="POST">
                @csrf
                <input type="hidden" name="status" value="2">
                <input type="hidden" name="user_id" value="{{$userProfile->id}}">
                <input type="hidden" name="email" value="{{$userProfile->email}}">
                <input type="hidden" name="amount" value="{{$card->amount}}">
                <input type="hidden" name="card_number" value="{{$card->card_number}}">
                <button class="btn btn-sm btn-danger" title="Decline">&#10005;</button>
              </form>
              <form action="{{ route('admin.delete-card',$card->id) }}" method="POST"
                    onsubmit="return confirm('Delete this card permanently?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-dark" title="Delete"><i class="bi bi-trash3"></i></button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="5"><div class="empty-st"><i class="bi bi-inbox"></i>No cards yet.</div></td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>

</div>{{-- /tab-wrap --}}
</div>{{-- /content-wrapper --}}

{{-- $args[0].Value -replace '[^\x00-\x7F]', '-' --}}

{{-- $args[0].Value -replace '[^\x00-\x7F]', '-' --}}
<div class="modal fade" id="creditModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Credit {{ $userProfile->first_name }}'s Account</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{route('admin.credit.user')}}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="alert alert-success py-2 mb-3 d-flex align-items-center gap-2">
            <i class="bi bi-wallet2"></i>
            <span>Current Balance: <strong>{{ $userProfile->currency }}{{ number_format($balance,2) }}</strong></span>
          </div>
          <input type="hidden" name="email"    value="{{$userProfile->email}}">
          <input type="hidden" name="name"     value="{{$userProfile->first_name}} {{$userProfile->last_name}}">
          <input type="hidden" name="id"       value="{{$userProfile->id}}">
          <input type="hidden" name="balance"  value="{{$balance}}">
          <input type="hidden" name="a_number" value="{{$userProfile->a_number}}">
          <input type="hidden" name="currency" value="{{$userProfile->currency}}">
          <div class="mb-3">
            <label class="form-label fw-semibold">Amount ({{ $userProfile->currency }})</label>
            <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Sender Name</label>
            <input type="text" name="sender_name" class="form-control" placeholder="Enter sender name" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Sender Account Number</label>
            <input type="text" name="sender_account" class="form-control" placeholder="Enter account number" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Bank Name</label>
            <input type="text" name="bank_name" class="form-control" placeholder="Enter bank name" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Transaction Date</label>
            <input type="datetime-local" name="transaction_date" id="credit_transaction_date" class="form-control" required>
          </div>
          <div class="mb-0">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="3" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success"><i class="bi bi-plus-circle me-1"></i>Credit Account</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- $args[0].Value -replace '[^\x00-\x7F]', '-' --}}
<div class="modal fade" id="debitModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title"><i class="bi bi-dash-circle me-2"></i>Debit {{ $userProfile->first_name }}'s Account</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{route('admin.debit.user')}}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="alert alert-danger py-2 mb-3 d-flex align-items-center gap-2">
            <i class="bi bi-wallet2"></i>
            <span>Current Balance: <strong>{{ $userProfile->currency }}{{ number_format($balance,2) }}</strong></span>
          </div>
          <input type="hidden" name="email"    value="{{$userProfile->email}}">
          <input type="hidden" name="name"     value="{{$userProfile->first_name}} {{$userProfile->last_name}}">
          <input type="hidden" name="id"       value="{{$userProfile->id}}">
          <input type="hidden" name="balance"  value="{{$balance}}">
          <input type="hidden" name="a_number" value="{{$userProfile->a_number}}">
          <input type="hidden" name="currency" value="{{$userProfile->currency}}">
          <div class="mb-3">
            <label class="form-label fw-semibold">Amount ({{ $userProfile->currency }})</label>
            <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Transaction Date</label>
            <input type="datetime-local" name="transaction_date" id="debit_transaction_date" class="form-control" required>
          </div>
          <div class="mb-0">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="3" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-danger"><i class="bi bi-dash-circle me-1"></i>Debit Account</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- $args[0].Value -replace '[^\x00-\x7F]', '-' --}}
<div class="modal fade" id="loanModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="bi bi-currency-dollar me-2"></i>Update Loan Eligibility</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{route('admin.update.eligible',$userProfile->id)}}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="alert alert-primary py-2 mb-3 d-flex align-items-center gap-2">
            <i class="bi bi-currency-exchange"></i>
            <span>Current Loan Limit: <strong>{{ $userProfile->currency }}{{ number_format($userProfile->eligible_loan,2) }}</strong></span>
          </div>
          <input type="hidden" name="id" value="{{$userProfile->id}}">
          <div class="mb-0">
            <label class="form-label fw-semibold">New Loan Eligibility Amount ({{ $userProfile->currency }})</label>
            <input type="number" name="eligible_loan" class="form-control" value="{{$userProfile->eligible_loan}}" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Update Limit</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- $args[0].Value -replace '[^\x00-\x7F]', '-' --}}
<div class="modal fade" id="tacModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background:#b08500;color:#fff">
        <h5 class="modal-title"><i class="bi bi-shield-lock me-2"></i>Update TAC Code</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{route('admin.update.otp',$userProfile->id)}}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="alert alert-warning py-2 mb-3 d-flex align-items-center gap-2">
            <i class="bi bi-shield-lock"></i>
            <span>Current TAC Code: <strong>{{ $userProfile->otp ?: '&mdash;' }}</strong></span>
          </div>
          <input type="hidden" name="id" value="{{$userProfile->id}}">
          <div class="mb-0">
            <label class="form-label fw-semibold">New TAC Code</label>
            <input type="number" name="otp" class="form-control" value="{{$userProfile->otp}}" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-warning text-dark">Update TAC Code</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- $args[0].Value -replace '[^\x00-\x7F]', '-' --}}
<div class="modal fade" id="emailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title"><i class="bi bi-envelope me-2"></i>Update Email Address</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{route('admin.update.email',$userProfile->id)}}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="alert alert-secondary py-2 mb-3 d-flex align-items-center gap-2">
            <i class="bi bi-envelope"></i>
            <span>Current Email: <strong>{{ $userProfile->email }}</strong></span>
          </div>
          <input type="hidden" name="id" value="{{$userProfile->id}}">
          <div class="mb-0">
            <label class="form-label fw-semibold">New Email Address</label>
            <input type="email" name="email" class="form-control" value="{{$userProfile->email}}" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-dark">Update Email</button>
        </div>
      </form>
    </div>
  </div>
</div>

@include('admin.footer')

<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
<script>
// Set datetime inputs to now
(function(){
  var now = new Date();
  now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
  var val = now.toISOString().slice(0,16);
  var c = document.getElementById('credit_transaction_date');
  var d = document.getElementById('debit_transaction_date');
  if(c) c.value = val;
  if(d) d.value = val;
})();

// Tab switching
document.querySelectorAll('#uTabs button').forEach(function(btn){
  btn.addEventListener('click', function(){
    document.querySelectorAll('#uTabs button').forEach(function(b){ b.classList.remove('active'); });
    document.querySelectorAll('.t-pane').forEach(function(p){ p.classList.remove('active'); });
    btn.classList.add('active');
    var target = document.getElementById('tab-' + btn.getAttribute('data-tab'));
    if(target) target.classList.add('active');
  });
});

// data-label for mobile card tables
document.querySelectorAll('.u-tbl').forEach(function(tbl){
  var headers = tbl.querySelectorAll('thead th');
  tbl.querySelectorAll('tbody td').forEach(function(td, i){
    var col = i % headers.length;
    if(headers[col]) td.setAttribute('data-label', headers[col].textContent.trim());
  });
});
</script>
