<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Alerts | {{env('APP_NAME')}}</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    *{box-sizing:border-box}
    body{margin:0;background:#f5f6fa;font-family:'Inter',system-ui,-apple-system,sans-serif;color:#1a1426;padding-bottom:80px}
    .page-wrap{max-width:1100px;margin:0 auto;padding:24px 20px 0}

    /* Page header */
    .page-header{margin-bottom:28px}
    .page-header h1{font-size:1.65rem;font-weight:800;color:#1a1426;margin:0 0 4px}
    .page-header p{margin:0;color:#777;font-size:.92rem}

    /* Banner */
    .balance-banner{background:linear-gradient(135deg,#1a1426 0%,#e51c24 60%,#AC39D4 100%);border-radius:18px;padding:28px 28px;color:#fff;position:relative;overflow:hidden;margin-bottom:24px}
    .balance-banner::before{content:'';position:absolute;width:260px;height:260px;border-radius:50%;background:rgba(255,255,255,.06);top:-80px;right:-60px}
    .balance-banner::after{content:'';position:absolute;width:140px;height:140px;border-radius:50%;background:rgba(255,255,255,.04);bottom:-40px;left:30px}
    .balance-banner *{position:relative;z-index:1}
    .bb-title{font-size:1.3rem;font-weight:800;margin-bottom:4px}
    .bb-sub{font-size:.88rem;opacity:.75}

    /* Section card */
    .section-card{background:#fff;border-radius:16px;border:1px solid #eee;overflow:hidden;margin-bottom:24px}
    .section-card .sc-head{padding:20px 24px;border-bottom:1px solid #f0f0f0;display:flex;align-items:center;gap:12px}
    .section-card .sc-head .sc-icon{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:#fff;flex-shrink:0}
    .section-card .sc-head h3{font-size:1.05rem;font-weight:700;margin:0;color:#1a1426}
    .section-card .sc-head p{font-size:.82rem;color:#999;margin:0}
    .section-card .sc-body{padding:0}

    /* Notification items */
    .notif-item{display:flex;align-items:flex-start;gap:16px;padding:18px 24px;border-bottom:1px solid #f5f5f5;transition:background .2s ease}
    .notif-item:last-child{border-bottom:none}
    .notif-item:hover{background:#fafafa}
    .notif-item.unread{background:#fffbf5}
    .notif-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0}
    .notif-icon.info{background:#e8f4fd;color:#0d6efd}
    .notif-icon.success{background:#eafaf0;color:#1d7a3a}
    .notif-icon.warning{background:#fff8e6;color:#d97706}
    .notif-icon.danger{background:#fff0f0;color:#c41e1e}
    .notif-body{flex:1;min-width:0}
    .notif-title{font-size:.95rem;font-weight:700;color:#1a1426;margin-bottom:3px}
    .notif-text{font-size:.85rem;color:#666;line-height:1.5;margin-bottom:4px}
    .notif-time{font-size:.75rem;color:#aaa;font-weight:500}
    .notif-dot{width:8px;height:8px;border-radius:50%;background:#e51c24;flex-shrink:0;margin-top:6px}

    /* Empty state */
    .empty-state{text-align:center;padding:60px 24px}
    .empty-state i{font-size:3.5rem;color:#ddd;margin-bottom:16px;display:block}
    .empty-state h5{font-size:1.1rem;font-weight:700;color:#aaa;margin-bottom:6px}
    .empty-state p{font-size:.88rem;color:#bbb;margin:0}

    /* Quick actions */
    .quick-actions{display:flex;flex-direction:column;gap:14px}
    .qa-card{border-radius:14px;padding:18px 20px;color:#fff;text-decoration:none;display:flex;align-items:center;gap:14px;transition:all .25s ease;position:relative;overflow:hidden}
    .qa-card:hover{transform:translateY(-3px);box-shadow:0 10px 24px rgba(0,0,0,.15);color:#fff}
    .qa-card::before{content:'';position:absolute;top:0;right:0;width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,.1);transform:translate(20px,-20px)}
    .qa-card .qa-icon{width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0}
    .qa-card .qa-label{font-size:.95rem;font-weight:600;position:relative}
    .qa-card .qa-arr{margin-left:auto;opacity:.6;font-size:1rem;position:relative}
    .qa-home{background:linear-gradient(135deg,#e51c24,#AC39D4)}
    .qa-support{background:linear-gradient(135deg,#1dab56,#2BC155)}

    /* Bottom nav */
    .bottom-nav{border-top:1px solid #e5e7eb}
    .bottom-nav .nav-link{color:#999;font-size:13px;font-weight:500}
    .bottom-nav .nav-link.active{color:#e51c24;font-weight:700}

    @media(max-width:767px){.page-wrap{padding:16px 14px 0}.side-col{margin-top:8px}}
  </style>
</head>
<body>

<div class="page-wrap">

  <div class="page-header">
    <h1>Alerts &amp; Notifications</h1>
    <p>Stay up to date with your account activity</p>
  </div>

  <div class="row g-4">

    {{-- ── Main column ─────────────────────────────────────────── --}}
    <div class="col-lg-8">

      {{-- Banner --}}
      <div class="balance-banner">
        <div class="bb-title"><i class="bi bi-bell-fill me-2"></i>Your Notifications</div>
        <div class="bb-sub">Account alerts, updates, and activity for {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</div>
      </div>

      {{-- Account Status Notifications --}}
      <div class="section-card">
        <div class="sc-head">
          <div class="sc-icon" style="background:linear-gradient(135deg,#e51c24,#AC39D4)">
            <i class="bi bi-shield-check"></i>
          </div>
          <div>
            <h3>Account Status</h3>
            <p>Important alerts about your account</p>
          </div>
        </div>
        <div class="sc-body">

          @if(Auth::user()->user_block == 1)
            <div class="notif-item unread">
              <div class="notif-icon danger"><i class="bi bi-lock-fill"></i></div>
              <div class="notif-body">
                <div class="notif-title">Account Blocked</div>
                <div class="notif-text">Your account has been blocked. Please clear your outstanding tax obligations to restore full access.</div>
                <div class="notif-time"><i class="bi bi-clock me-1"></i>Active restriction</div>
              </div>
              <div class="notif-dot"></div>
            </div>
          @endif

          @if(Auth::user()->user_activity == 1)
            <div class="notif-item unread">
              <div class="notif-icon warning"><i class="bi bi-exclamation-triangle-fill"></i></div>
              <div class="notif-body">
                <div class="notif-title">Suspicious Activity Detected</div>
                <div class="notif-text">Your account has been flagged for potential suspicious activity. Please contact support immediately.</div>
                <div class="notif-time"><i class="bi bi-clock me-1"></i>Active flag</div>
              </div>
              <div class="notif-dot"></div>
            </div>
          @endif

          @if(Auth::user()->user_status == 0)
            <div class="notif-item unread">
              <div class="notif-icon warning"><i class="bi bi-hourglass-split"></i></div>
              <div class="notif-body">
                <div class="notif-title">Account Verification Pending</div>
                <div class="notif-text">Your account is currently under review. Some features may be restricted until verification is complete.</div>
                <div class="notif-time"><i class="bi bi-clock me-1"></i>Pending</div>
              </div>
              <div class="notif-dot"></div>
            </div>
          @endif

          @if(Auth::user()->user_block != 1 && Auth::user()->user_activity != 1 && Auth::user()->user_status != 0)
            <div class="notif-item">
              <div class="notif-icon success"><i class="bi bi-check-circle-fill"></i></div>
              <div class="notif-body">
                <div class="notif-title">Account in Good Standing</div>
                <div class="notif-text">Your account is active and fully verified. All features are available to you.</div>
                <div class="notif-time"><i class="bi bi-clock me-1"></i>Up to date</div>
              </div>
            </div>
          @endif

        </div>
      </div>

      {{-- General Notifications --}}
      <div class="section-card">
        <div class="sc-head">
          <div class="sc-icon" style="background:linear-gradient(135deg,#e51c24,#AC39D4)">
            <i class="bi bi-bell"></i>
          </div>
          <div>
            <h3>General Notifications</h3>
            <p>Recent updates from {{env('APP_NAME')}}</p>
          </div>
        </div>
        <div class="sc-body">
          <div class="notif-item">
            <div class="notif-icon info"><i class="bi bi-info-circle-fill"></i></div>
            <div class="notif-body">
              <div class="notif-title">Welcome to {{env('APP_NAME')}}</div>
              <div class="notif-text">Thank you for banking with us. Explore all features available on your dashboard including transfers, deposits, and more.</div>
              <div class="notif-time"><i class="bi bi-clock me-1"></i>Account creation</div>
            </div>
          </div>
          <div class="notif-item">
            <div class="notif-icon info"><i class="bi bi-shield-lock-fill"></i></div>
            <div class="notif-body">
              <div class="notif-title">Security Reminder</div>
              <div class="notif-text">Never share your transaction PIN or account credentials with anyone. {{env('APP_NAME')}} will never ask for your PIN.</div>
              <div class="notif-time"><i class="bi bi-clock me-1"></i>Security tip</div>
            </div>
          </div>
          <div class="notif-item">
            <div class="notif-icon success"><i class="bi bi-graph-up-arrow"></i></div>
            <div class="notif-body">
              <div class="notif-title">Investment Opportunities</div>
              <div class="notif-text">Explore our investment and trading features to grow your savings. Visit the FX or Crypto section to get started.</div>
              <div class="notif-time"><i class="bi bi-clock me-1"></i>Feature update</div>
            </div>
          </div>
        </div>
      </div>

    </div>

    {{-- ── Sidebar ──────────────────────────────────────────────── --}}
    <div class="col-lg-4 side-col">

      {{-- Account summary card --}}
      <div class="section-card mb-4">
        <div class="sc-head">
          <div class="sc-icon" style="background:linear-gradient(135deg,#e51c24,#AC39D4)">
            <i class="bi bi-person-circle"></i>
          </div>
          <div>
            <h3>Account Info</h3>
            <p>Your account at a glance</p>
          </div>
        </div>
        <div class="sc-body" style="padding:20px 24px">
          <div class="d-flex flex-column gap-3">
            <div>
              <div style="font-size:.72rem;text-transform:uppercase;letter-spacing:1.2px;color:#999;font-weight:700;margin-bottom:4px">Account Holder</div>
              <div style="font-size:1rem;font-weight:700">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</div>
            </div>
            <div>
              <div style="font-size:.72rem;text-transform:uppercase;letter-spacing:1.2px;color:#999;font-weight:700;margin-bottom:4px">Account Number</div>
              <div style="font-size:1rem;font-weight:700;font-family:'Courier New',monospace;letter-spacing:1.5px">{{ Auth::user()->a_number }}</div>
            </div>
            <div>
              <div style="font-size:.72rem;text-transform:uppercase;letter-spacing:1.2px;color:#999;font-weight:700;margin-bottom:4px">Account Type</div>
              <div style="font-size:1rem;font-weight:700">{{ Auth::user()->account_type }}</div>
            </div>
            <div>
              <div style="font-size:.72rem;text-transform:uppercase;letter-spacing:1.2px;color:#999;font-weight:700;margin-bottom:4px">Status</div>
              @if(Auth::user()->user_block == 1)
                <span class="badge" style="background:#fff0f0;color:#c41e1e;font-size:.82rem;padding:5px 10px;border-radius:8px"><i class="bi bi-lock-fill me-1"></i>Blocked</span>
              @elseif(Auth::user()->user_activity == 1)
                <span class="badge" style="background:#fff8e6;color:#d97706;font-size:.82rem;padding:5px 10px;border-radius:8px"><i class="bi bi-exclamation-triangle-fill me-1"></i>Flagged</span>
              @else
                <span class="badge" style="background:#eafaf0;color:#1d7a3a;font-size:.82rem;padding:5px 10px;border-radius:8px"><i class="bi bi-check-circle-fill me-1"></i>Active</span>
              @endif
            </div>
          </div>
        </div>
      </div>

      <div class="quick-actions">
        <a href="{{ route('dashboard') }}" class="qa-card qa-home">
          <div class="qa-icon"><i class="bi bi-house-door"></i></div>
          <span class="qa-label">Back to Home</span>
          <i class="bi bi-chevron-right qa-arr"></i>
        </a>
        <a href="{{ route('ticket') }}" class="qa-card qa-support">
          <div class="qa-icon"><i class="bi bi-headset"></i></div>
          <span class="qa-label">Contact Support</span>
          <i class="bi bi-chevron-right qa-arr"></i>
        </a>
      </div>
    </div>

  </div>
</div>

@include('dashboard.footer')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
