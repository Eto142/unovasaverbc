@include('admin.header')
@include('admin.navbar')

<style>
/* ── Index page ─────────────────────────────────────── */
.w-page { padding: 28px; }

/* Page title bar */
.w-title-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 28px;
    padding-bottom: 20px;
    border-bottom: 2px solid #f0f0f0;
}
.w-title-bar h4 {
    margin: 0;
    font-size: 1.3rem;
    font-weight: 800;
    color: #0b0c10;
    display: flex;
    align-items: center;
    gap: 10px;
}
.w-title-bar h4 .ti {
    width: 38px; height: 38px;
    border-radius: 10px;
    background: linear-gradient(135deg, #e51c24, #ac39d4);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 1rem;
}
.w-title-bar h4 small {
    font-size: .78rem;
    font-weight: 500;
    color: #999;
    display: block;
    margin-top: 2px;
}

/* Stats row */
.w-stats { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 28px; }
.w-stat {
    flex: 1; min-width: 140px;
    background: #fff;
    border: 1px solid #eee;
    border-radius: 12px;
    padding: 16px 20px;
    display: flex; align-items: center; gap: 14px;
}
.w-stat .ws-icon {
    width: 44px; height: 44px; border-radius: 11px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem; color: #fff; flex-shrink: 0;
}
.ws-icon.red   { background: linear-gradient(135deg, #e51c24, #a51c24); }
.ws-icon.green { background: linear-gradient(135deg, #28a745, #1a7a3a); }
.ws-icon.grey  { background: linear-gradient(135deg, #6c757d, #495057); }
.w-stat .ws-label { font-size: .75rem; color: #888; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; }
.w-stat .ws-val   { font-size: 1.5rem; font-weight: 800; color: #0b0c10; line-height: 1.1; }

/* Grid */
.w-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}
@media(max-width:1100px){ .w-grid{ grid-template-columns: repeat(2,1fr); } }
@media(max-width:680px){  .w-grid{ grid-template-columns: 1fr; } }

/* Wallet card */
.wcard {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 14px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: box-shadow .2s, transform .2s;
}
.wcard:hover { box-shadow: 0 6px 24px rgba(0,0,0,.09); transform: translateY(-2px); }
.wcard-top {
    padding: 18px 20px 14px;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
    border-bottom: 1px solid #f5f5f5;
}
.wcard-left { display: flex; align-items: center; gap: 13px; }
.wcard-icon {
    width: 48px; height: 48px;
    border-radius: 13px;
    background: linear-gradient(135deg, #e51c24, #ac39d4);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: .72rem; font-weight: 800;
    letter-spacing: .4px; flex-shrink: 0;
    text-transform: uppercase;
}
.wcard-icon.off { background: linear-gradient(135deg, #adb5bd, #6c757d); }
.wcard-name { font-size: .95rem; font-weight: 800; color: #0b0c10; line-height: 1.2; }
.wcard-type {
    display: inline-block; margin-top: 3px;
    background: rgba(229,28,36,.1); color: #e51c24;
    font-size: .68rem; font-weight: 700; letter-spacing: .7px;
    padding: 2px 8px; border-radius: 20px; text-transform: uppercase;
}
.wcard-badge {
    font-size: .72rem; font-weight: 700; padding: 4px 10px; border-radius: 20px; white-space: nowrap; flex-shrink: 0;
}
.wcard-badge.on  { background: #e6f9ee; color: #1a7a45; }
.wcard-badge.off { background: #fff0f0; color: #c0392b; }

/* Address */
.wcard-body { padding: 14px 20px; flex: 1; }
.wcard-lbl { font-size: .68rem; font-weight: 700; color: #aaa; text-transform: uppercase; letter-spacing: .7px; margin-bottom: 5px; }
.wcard-addr-box {
    position: relative;
    background: #fafafa;
    border: 1px solid #eee;
    border-radius: 9px;
    padding: 10px 72px 10px 12px;
    font-family: 'Courier New', monospace;
    font-size: .77rem;
    color: #333;
    word-break: break-all;
    line-height: 1.6;
    margin-bottom: 12px;
}
.wcard-copy {
    position: absolute; top: 50%; right: 8px; transform: translateY(-50%);
    background: #e51c24; color: #fff;
    border: none; border-radius: 6px;
    padding: 3px 9px; font-size: .68rem; font-weight: 700; cursor: pointer;
    transition: background .2s;
    white-space: nowrap;
}
.wcard-copy:hover { background: #a51c24; }
.wcard-copy.copied { background: #28a745; }

/* QR */
.wcard-qr { display: flex; align-items: center; gap: 10px; }
.wcard-qr img {
    width: 52px; height: 52px; border-radius: 8px;
    border: 1px solid #eee; cursor: pointer; object-fit: cover;
    transition: transform .2s;
}
.wcard-qr img:hover { transform: scale(1.1); }
.wcard-qr-hint { font-size: .75rem; color: #aaa; }
.wcard-no-qr { font-size: .75rem; color: #ccc; font-style: italic; }

/* Footer / actions */
.wcard-foot {
    padding: 12px 20px;
    background: #fafafa;
    border-top: 1px solid #f0f0f0;
    display: flex; gap: 8px; flex-wrap: wrap; align-items: center;
}
.wbtn {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: .78rem; font-weight: 700;
    padding: 6px 13px; border-radius: 8px;
    border: 1.5px solid transparent;
    cursor: pointer; text-decoration: none;
    transition: all .18s ease;
    white-space: nowrap;
}
.wbtn-edit    { background:#fff; border-color:#e51c24; color:#e51c24; }
.wbtn-edit:hover    { background:#e51c24; color:#fff; }
.wbtn-disable { background:#fff; border-color:#f59e0b; color:#d97706; }
.wbtn-disable:hover { background:#f59e0b; color:#fff; }
.wbtn-enable  { background:#fff; border-color:#28a745; color:#1a7a45; }
.wbtn-enable:hover  { background:#28a745; color:#fff; }
.wbtn-delete  { background:#fff; border-color:#dc3545; color:#dc3545; margin-left:auto; }
.wbtn-delete:hover  { background:#dc3545; color:#fff; }

/* Empty */
.w-empty {
    text-align: center; padding: 60px 20px; color: #ccc;
    background: #fff; border: 1px solid #eee; border-radius: 14px;
}
.w-empty i { font-size: 3rem; display: block; margin-bottom: 14px; }
.w-empty p { font-size: .9rem; color: #aaa; margin: 0; }

/* Alert */
.w-alert {
    display: flex; align-items: center; gap: 10px;
    padding: 13px 18px; border-radius: 10px;
    font-weight: 600; font-size: .88rem; margin-bottom: 22px;
}
.w-alert.ok  { background:#e6f9ee; color:#1a7a45; border-left:4px solid #28a745; }
.w-alert.err { background:#fff0f0; color:#c0392b; border-left:4px solid #e51c24; }

/* QR modal */
.qr-m-addr {
    font-family: 'Courier New', monospace; font-size: .78rem;
    word-break: break-all; background:#fafafa; border:1px solid #eee;
    border-radius: 8px; padding: 10px 14px; margin-top: 12px; text-align: left; color:#555;
}
</style>

<!-- Sidebar wrapper end -->
<div class="content-wrapper-scroll">
    <div class="content-wrapper">
    <div class="w-page">

    @if(session('error'))
        <div class="w-alert err"><i class="bi bi-x-circle-fill"></i>{{ session('error') }}</div>
    @elseif(session('status'))
        <div class="w-alert ok"><i class="bi bi-check-circle-fill"></i>{{ session('status') }}</div>
    @endif

        {{-- Title bar --}}
        <div class="w-title-bar">
            <h4>
                <span class="ti"><i class="bi bi-wallet2"></i></span>
                <span>
                    Manage Wallets
                    <small>Crypto deposit wallets shown to users</small>
                </span>
            </h4>
            <a href="{{ route('admin.wallets.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Add New Wallet
            </a>
        </div>

        {{-- Stats row --}}
        @php
            $total    = $wallets->count();
            $active   = $wallets->where('is_active', true)->count();
            $inactive = $wallets->where('is_active', false)->count();
        @endphp
        <div class="w-stats">
            <div class="w-stat">
                <div class="ws-icon red"><i class="bi bi-wallet2"></i></div>
                <div><div class="ws-label">Total Wallets</div><div class="ws-val">{{ $total }}</div></div>
            </div>
            <div class="w-stat">
                <div class="ws-icon green"><i class="bi bi-check-circle"></i></div>
                <div><div class="ws-label">Active</div><div class="ws-val">{{ $active }}</div></div>
            </div>
            <div class="w-stat">
                <div class="ws-icon grey"><i class="bi bi-pause-circle"></i></div>
                <div><div class="ws-label">Inactive</div><div class="ws-val">{{ $inactive }}</div></div>
            </div>
        </div>

        {{-- Cards --}}
        @if($wallets->isEmpty())
            <div class="w-empty">
                <i class="bi bi-wallet2"></i>
                <p>No wallets yet.<br>Click <strong>Add New Wallet</strong> to get started.</p>
            </div>
        @else
            <div class="w-grid">
                @foreach($wallets as $wallet)
                <div class="wcard">
                    {{-- Header --}}
                    <div class="wcard-top">
                        <div class="wcard-left">
                            <div class="wcard-icon {{ $wallet->is_active ? '' : 'off' }}">
                                {{ strtoupper(substr($wallet->wallet_type,0,4)) }}
                            </div>
                            <div>
                                <div class="wcard-name">{{ $wallet->wallet_name }}</div>
                                <span class="wcard-type">{{ strtoupper($wallet->wallet_type) }}</span>
                            </div>
                        </div>
                        <span class="wcard-badge {{ $wallet->is_active ? 'on' : 'off' }}">
                            <i class="bi bi-{{ $wallet->is_active ? 'check-circle-fill' : 'x-circle-fill' }} me-1"></i>
                            {{ $wallet->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>

                    {{-- Body --}}
                    <div class="wcard-body">
                        <div class="wcard-lbl">Wallet Address</div>
                        <div class="wcard-addr-box">
                            {{ $wallet->wallet_address }}
                            <button class="wcard-copy" onclick="wCopy(this,'{{ addslashes($wallet->wallet_address) }}')">
                                <i class="bi bi-copy"></i> Copy
                            </button>
                        </div>

                        @if($wallet->wallet_image)
                            <div class="wcard-lbl">QR Code</div>
                            <div class="wcard-qr">
                                <img src="{{ asset('admin/uploads/wallets/'.$wallet->wallet_image) }}"
                                     alt="QR"
                                     data-bs-toggle="modal" data-bs-target="#qrM{{ $wallet->id }}" />
                                <span class="wcard-qr-hint">Click to preview full QR</span>
                            </div>
                        @else
                            <div class="wcard-lbl">QR Code</div>
                            <span class="wcard-no-qr"><i class="bi bi-image me-1"></i>No QR uploaded</span>
                        @endif
                    </div>

                    {{-- Actions --}}
                    <div class="wcard-foot">
                        <a href="{{ route('admin.wallets.edit', $wallet->id) }}" class="wbtn wbtn-edit">
                            <i class="bi bi-pencil"></i> Edit
                        </a>

                        <form action="{{ route('admin.wallets.toggle', $wallet->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="wbtn {{ $wallet->is_active ? 'wbtn-disable' : 'wbtn-enable' }}">
                                <i class="bi bi-{{ $wallet->is_active ? 'pause-circle' : 'play-circle' }}"></i>
                                {{ $wallet->is_active ? 'Disable' : 'Enable' }}
                            </button>
                        </form>

                        <form action="{{ route('admin.wallets.destroy', $wallet->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete {{ addslashes($wallet->wallet_name) }}? This cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="wbtn wbtn-delete">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>

                {{-- QR Modal --}}
                @if($wallet->wallet_image)
                <div class="modal fade" id="qrM{{ $wallet->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-sm">
                        <div class="modal-content" style="border:none;border-radius:16px;overflow:hidden;">
                            <div class="modal-header" style="background:linear-gradient(135deg,#e51c24,#ac39d4);border:none;padding:16px 20px;">
                                <h6 class="modal-title text-white fw-bold mb-0 fs-6">
                                    <i class="bi bi-qr-code me-2"></i>{{ $wallet->wallet_name }}
                                </h6>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-center" style="padding:22px">
                                <img src="{{ asset('admin/uploads/wallets/'.$wallet->wallet_image) }}"
                                     alt="QR" class="img-fluid" style="max-width:240px;border-radius:10px;border:1px solid #eee;"/>
                                <div class="qr-m-addr">{{ $wallet->wallet_address }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @endforeach
            </div>
        @endif

    </div>{{-- w-page --}}
    </div>{{-- content-wrapper --}}
</div>{{-- content-wrapper-scroll --}}

<script>
function wCopy(btn, addr) {
    navigator.clipboard.writeText(addr).then(function() {
        var orig = btn.innerHTML;
        btn.classList.add('copied');
        btn.innerHTML = '<i class="bi bi-check2"></i> Copied!';
        setTimeout(function(){ btn.classList.remove('copied'); btn.innerHTML = orig; }, 2200);
    });
}
</script>

@include('admin.footer')
