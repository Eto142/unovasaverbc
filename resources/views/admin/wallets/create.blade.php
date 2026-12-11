@include('admin.header')
@include('admin.navbar')

<style>
/* ── Shared form page styles ──────────────────────── */
.wf-page { padding: 28px; }

.wf-title-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 28px;
    padding-bottom: 20px;
    border-bottom: 2px solid #f0f0f0;
}
.wf-title-bar h4 {
    margin: 0; font-size: 1.25rem; font-weight: 800; color: #0b0c10;
    display: flex; align-items: center; gap: 10px;
}
.wf-title-bar h4 .ti {
    width: 38px; height: 38px; border-radius: 10px;
    background: linear-gradient(135deg, #e51c24, #ac39d4);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 1rem;
}

/* Two-col layout */
.wf-layout {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 24px;
    align-items: start;
}
@media(max-width:960px){ .wf-layout{ grid-template-columns:1fr; } }

/* Form card */
.wf-card {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 14px;
    overflow: hidden;
}
.wf-card-head {
    padding: 16px 22px;
    border-bottom: 1px solid #f0f0f0;
    display: flex; align-items: center; gap: 10px;
}
.wf-card-head .ch-icon {
    width: 34px; height: 34px; border-radius: 9px;
    background: linear-gradient(135deg, #e51c24, #ac39d4);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: .9rem; flex-shrink: 0;
}
.wf-card-head h6 { margin: 0; font-size: .95rem; font-weight: 800; color: #0b0c10; }
.wf-card-head p  { margin: 0; font-size: .78rem; color: #999; }
.wf-card-body { padding: 22px; }

/* Field */
.wf-field { margin-bottom: 20px; }
.wf-label {
    display: block; font-size: .78rem; font-weight: 700;
    color: #555; text-transform: uppercase; letter-spacing: .6px;
    margin-bottom: 7px;
}
.wf-label .req { color: #e51c24; margin-left: 2px; }
.wf-input {
    width: 100%;
    border: 1.5px solid #e0e0e0;
    border-radius: 9px;
    padding: 11px 14px;
    font-size: .9rem;
    color: #0b0c10;
    background: #fafafa;
    transition: border-color .2s, box-shadow .2s;
    outline: none;
}
.wf-input:focus {
    border-color: #e51c24;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(229,28,36,.1);
}
.wf-input.mono { font-family: 'Courier New', monospace; font-size: .84rem; }
.wf-input.is-invalid { border-color: #dc3545; }
.wf-hint { font-size: .75rem; color: #aaa; margin-top: 5px; }
.wf-err  { font-size: .78rem; color: #dc3545; margin-top: 4px; font-weight: 600; }

/* File upload zone */
.wf-upload {
    border: 2px dashed #ddd;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    cursor: pointer;
    transition: border-color .2s, background .2s;
    background: #fafafa;
    position: relative;
}
.wf-upload:hover, .wf-upload.drag { border-color: #e51c24; background: #fff8f8; }
.wf-upload.has-file { border-color: #28a745; background: #f0faf4; }
.wf-upload input { display: none; }
.wf-upload i { font-size: 1.8rem; color: #ccc; display: block; margin-bottom: 6px; transition: color .2s; }
.wf-upload.has-file i { color: #28a745; }
.wf-upload span { font-size: .82rem; color: #aaa; font-weight: 500; }
.wf-upload.has-file span { color: #1a7a45; }

/* Toggle switch */
.wf-toggle { display: flex; align-items: center; gap: 12px; padding: 14px 0; }
.wf-toggle .form-check-input { width: 2.4em; height: 1.3em; cursor: pointer; }
.wf-toggle .form-check-input:checked { background-color: #e51c24; border-color: #e51c24; }
.wf-toggle-lbl { font-size: .88rem; font-weight: 600; color: #333; }
.wf-toggle-sub { font-size: .75rem; color: #aaa; }

/* Submit */
.wf-submit-row { display: flex; gap: 10px; align-items: center; padding-top: 4px; }
.wf-btn-save {
    background: linear-gradient(135deg, #e51c24, #a51c24);
    color: #fff; border: none; border-radius: 9px;
    padding: 11px 28px; font-size: .9rem; font-weight: 700;
    cursor: pointer; transition: all .2s;
    display: inline-flex; align-items: center; gap: 7px;
}
.wf-btn-save:hover { opacity: .9; transform: translateY(-1px); box-shadow: 0 4px 14px rgba(229,28,36,.35); }

/* Info sidebar */
.wf-sidebar {
    display: flex; flex-direction: column; gap: 16px;
}
.wf-tip {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 14px;
    overflow: hidden;
}
.wf-tip-head {
    padding: 13px 18px;
    border-bottom: 1px solid #f0f0f0;
    font-size: .82rem; font-weight: 800; color: #0b0c10;
    display: flex; align-items: center; gap: 8px;
}
.wf-tip-head i { color: #e51c24; }
.wf-tip-body { padding: 16px 18px; }
.wf-tip-body ul { margin: 0; padding-left: 18px; }
.wf-tip-body ul li { font-size: .8rem; color: #666; margin-bottom: 8px; line-height: 1.5; }
.wf-tip-body ul li:last-child { margin-bottom: 0; }

.wf-preview {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 14px;
    overflow: hidden;
}
.wf-preview-head {
    padding: 13px 18px;
    border-bottom: 1px solid #f0f0f0;
    font-size: .82rem; font-weight: 800; color: #0b0c10;
    display: flex; align-items: center; gap: 8px;
}
.wf-preview-head i { color: #e51c24; }
.wf-preview-body { padding: 18px; }

/* Live preview card */
.prev-card {
    border: 1.5px dashed #ddd;
    border-radius: 12px; overflow: hidden;
}
.prev-card-top {
    padding: 14px 16px;
    display: flex; align-items: center; gap: 12px;
    border-bottom: 1px solid #f5f5f5;
}
.prev-icon {
    width: 42px; height: 42px; border-radius: 11px;
    background: linear-gradient(135deg, #e51c24, #ac39d4);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: .68rem; font-weight: 800;
    text-transform: uppercase; letter-spacing: .4px; flex-shrink: 0;
    transition: all .2s;
}
.prev-name { font-size: .9rem; font-weight: 800; color: #0b0c10; }
.prev-type {
    display: inline-block; margin-top: 3px;
    background: rgba(229,28,36,.1); color: #e51c24;
    font-size: .66rem; font-weight: 700; letter-spacing: .6px;
    padding: 1px 7px; border-radius: 20px; text-transform: uppercase;
}
.prev-card-body { padding: 12px 16px; }
.prev-addr-lbl { font-size: .66rem; font-weight: 700; color: #aaa; text-transform: uppercase; letter-spacing: .6px; margin-bottom: 4px; }
.prev-addr {
    background: #fafafa; border: 1px solid #eee; border-radius: 8px;
    padding: 8px 12px; font-family: 'Courier New', monospace;
    font-size: .72rem; color: #555; word-break: break-all;
}
.prev-empty { font-size: .78rem; color: #ccc; font-style: italic; }
</style>

<!-- Sidebar wrapper end -->
<div class="content-wrapper-scroll">
<div class="content-wrapper">
<div class="wf-page">

    @if($errors->any())
        <div class="alert box-bdr-red alert-dismissible fade show text-red" role="alert">
            <b>Validation Error</b>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Title --}}
    <div class="wf-title-bar">
        <h4>
            <span class="ti"><i class="bi bi-plus-circle"></i></span>
            Add New Wallet
        </h4>
        <a href="{{ route('admin.wallets.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Wallets
        </a>
    </div>

    {{-- Two-col layout --}}
    <div class="wf-layout">

        {{-- LEFT — Form --}}
        <div>
            <form action="{{ route('admin.wallets.store') }}" method="POST" enctype="multipart/form-data" id="wForm">
                @csrf

                {{-- Section 1: Identity --}}
                <div class="wf-card mb-4">
                    <div class="wf-card-head">
                        <div class="ch-icon"><i class="bi bi-tag"></i></div>
                        <div>
                            <h6>Wallet Identity</h6>
                            <p>Name and symbol shown to users</p>
                        </div>
                    </div>
                    <div class="wf-card-body">
                        <div class="row g-3">
                            <div class="col-md-7">
                                <div class="wf-field">
                                    <label class="wf-label">Wallet Name <span class="req">*</span></label>
                                    <input type="text" name="wallet_name" id="prevName"
                                           class="wf-input @error('wallet_name') is-invalid @enderror"
                                           placeholder="e.g. Bitcoin, USDT TRC-20, Ethereum"
                                           value="{{ old('wallet_name') }}"
                                           oninput="updatePreview()">
                                    @error('wallet_name')<div class="wf-err">{{ $message }}</div>@enderror
                                    <div class="wf-hint">Display name shown to users on the deposit page.</div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="wf-field">
                                    <label class="wf-label">Symbol / Ticker <span class="req">*</span></label>
                                    <input type="text" name="wallet_type" id="prevType"
                                           class="wf-input @error('wallet_type') is-invalid @enderror"
                                           placeholder="e.g. BTC, ETH, USDT"
                                           value="{{ old('wallet_type') }}"
                                           oninput="updatePreview()">
                                    @error('wallet_type')<div class="wf-err">{{ $message }}</div>@enderror
                                    <div class="wf-hint">Short ticker displayed as a badge.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Section 2: Address --}}
                <div class="wf-card mb-4">
                    <div class="wf-card-head">
                        <div class="ch-icon"><i class="bi bi-link-45deg"></i></div>
                        <div>
                            <h6>Deposit Address</h6>
                            <p>The address users send funds to</p>
                        </div>
                    </div>
                    <div class="wf-card-body">
                        <div class="wf-field">
                            <label class="wf-label">Wallet Address <span class="req">*</span></label>
                            <input type="text" name="wallet_address" id="prevAddr"
                                   class="wf-input mono @error('wallet_address') is-invalid @enderror"
                                   placeholder="Paste the full wallet address here"
                                   value="{{ old('wallet_address') }}"
                                   oninput="updatePreview()">
                            @error('wallet_address')<div class="wf-err">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                {{-- Section 3: QR + Status --}}
                <div class="wf-card mb-4">
                    <div class="wf-card-head">
                        <div class="ch-icon"><i class="bi bi-qr-code"></i></div>
                        <div>
                            <h6>QR Code &amp; Visibility</h6>
                            <p>Upload a QR image and set active status</p>
                        </div>
                    </div>
                    <div class="wf-card-body">
                        <div class="row g-3">
                            <div class="col-md-7">
                                <div class="wf-field">
                                    <label class="wf-label">QR Code Image</label>
                                    <div class="wf-upload" id="uploadZone" onclick="document.getElementById('walletImageInput').click()">
                                        <input type="file" name="wallet_image" id="walletImageInput" accept="image/*">
                                        <i class="bi bi-cloud-arrow-up" id="uploadIcon"></i>
                                        <span id="uploadLabel">Click to upload QR code image</span>
                                    </div>
                                    @error('wallet_image')<div class="wf-err mt-1">{{ $message }}</div>@enderror
                                    <div class="wf-hint">JPG, PNG, GIF or WebP · max 2 MB</div>
                                </div>
                            </div>
                            <div class="col-md-5 d-flex align-items-center">
                                <div class="wf-field w-100">
                                    <label class="wf-label">Status</label>
                                    <div class="wf-toggle form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1"
                                               {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                                        <div>
                                            <div class="wf-toggle-lbl" for="isActive">Active</div>
                                            <div class="wf-toggle-sub">Visible to users on deposit page</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="wf-submit-row">
                    <button type="submit" class="wf-btn-save">
                        <i class="bi bi-save"></i> Save Wallet
                    </button>
                    <a href="{{ route('admin.wallets.index') }}" class="btn btn-light">Cancel</a>
                </div>

            </form>
        </div>

        {{-- RIGHT — Sidebar --}}
        <div class="wf-sidebar">

            {{-- Live preview --}}
            <div class="wf-preview">
                <div class="wf-preview-head"><i class="bi bi-eye"></i> Live Preview</div>
                <div class="wf-preview-body">
                    <p style="font-size:.75rem;color:#aaa;margin-bottom:12px;">How this wallet will look to users on the deposit page.</p>
                    <div class="prev-card">
                        <div class="prev-card-top">
                            <div class="prev-icon" id="prevIcon">—</div>
                            <div>
                                <div class="prev-name" id="prevNameDisplay">Wallet Name</div>
                                <span class="prev-type" id="prevTypeDisplay">TYPE</span>
                            </div>
                        </div>
                        <div class="prev-card-body">
                            <div class="prev-addr-lbl">Address</div>
                            <div class="prev-addr" id="prevAddrDisplay" style="color:#ccc;font-style:italic;">
                                Wallet address will appear here
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tips --}}
            <div class="wf-tip">
                <div class="wf-tip-head"><i class="bi bi-lightbulb"></i> Tips</div>
                <div class="wf-tip-body">
                    <ul>
                        <li><strong>Wallet Name</strong> is what users see, e.g. <em>USDT TRC-20</em> or <em>Bitcoin</em>.</li>
                        <li><strong>Symbol</strong> is the short ticker shown as a badge: <em>BTC</em>, <em>USDT</em>, <em>ETH</em>.</li>
                        <li><strong>Address</strong> must be the exact deposit address — double-check before saving.</li>
                        <li>Upload a <strong>QR code</strong> so users can scan instead of typing the address.</li>
                        <li>Set <strong>Inactive</strong> to hide a wallet from users without deleting it.</li>
                    </ul>
                </div>
            </div>

        </div>

    </div>
</div>
</div>
</div>

<script>
function updatePreview() {
    var name = document.getElementById('prevName').value.trim();
    var type = document.getElementById('prevType').value.trim().toUpperCase();
    var addr = document.getElementById('prevAddr').value.trim();

    document.getElementById('prevIcon').textContent          = type ? type.substring(0,4) : '—';
    document.getElementById('prevNameDisplay').textContent   = name || 'Wallet Name';
    document.getElementById('prevTypeDisplay').textContent   = type || 'TYPE';

    var addrEl = document.getElementById('prevAddrDisplay');
    if (addr) {
        addrEl.textContent   = addr;
        addrEl.style.color   = '#333';
        addrEl.style.fontStyle = 'normal';
    } else {
        addrEl.textContent   = 'Wallet address will appear here';
        addrEl.style.color   = '#ccc';
        addrEl.style.fontStyle = 'italic';
    }
}

// File upload UX
var uploadInput = document.getElementById('walletImageInput');
var uploadZone  = document.getElementById('uploadZone');
var uploadLabel = document.getElementById('uploadLabel');

uploadInput.addEventListener('change', function() {
    if (this.files[0]) {
        uploadLabel.textContent = this.files[0].name;
        uploadZone.classList.add('has-file');
    }
});
uploadZone.addEventListener('dragover', function(e){ e.preventDefault(); uploadZone.classList.add('drag'); });
uploadZone.addEventListener('dragleave', function(){ uploadZone.classList.remove('drag'); });
uploadZone.addEventListener('drop', function(e){
    e.preventDefault(); uploadZone.classList.remove('drag');
    if (e.dataTransfer.files.length){
        uploadInput.files = e.dataTransfer.files;
        uploadLabel.textContent = e.dataTransfer.files[0].name;
        uploadZone.classList.add('has-file');
    }
});
</script>

@include('admin.footer')
