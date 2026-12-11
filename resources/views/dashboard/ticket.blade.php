<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Support | {{env('APP_NAME')}}</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    *{box-sizing:border-box}
    body{margin:0;background:#f5f6fa;font-family:'Inter',system-ui,-apple-system,sans-serif;color:#1a1426;padding-bottom:80px}
    .page-wrap{max-width:1100px;margin:0 auto;padding:24px 20px 0}

    /* Alerts */
    .alert{border-radius:12px;border:none;font-size:.9rem;font-weight:500;padding:14px 18px}
    .alert-danger{background:#fff0f0;color:#c41e1e}
    .alert-success{background:#eafaf0;color:#1d7a3a}
    .alert-notice{background:#fff8e6;color:#7a5c00;border-radius:10px;font-size:.88rem;font-weight:500;padding:12px 16px}

    /* Page header */
    .page-header{margin-bottom:28px}
    .page-header h1{font-size:1.65rem;font-weight:800;color:#1a1426;margin:0 0 4px}
    .page-header p{margin:0;color:#777;font-size:.92rem}

    /* Banner */
    .balance-banner{background:linear-gradient(135deg,#1a1426 0%,#e51c24 60%,#AC39D4 100%);border-radius:18px;padding:32px 28px;color:#fff;position:relative;overflow:hidden;margin-bottom:24px}
    .balance-banner::before{content:'';position:absolute;width:260px;height:260px;border-radius:50%;background:rgba(255,255,255,.06);top:-80px;right:-60px}
    .balance-banner::after{content:'';position:absolute;width:140px;height:140px;border-radius:50%;background:rgba(255,255,255,.04);bottom:-40px;left:30px}
    .balance-banner *{position:relative;z-index:1}
    .bb-title{font-size:1.3rem;font-weight:800;margin-bottom:4px}
    .bb-sub{font-size:.88rem;opacity:.75;margin-bottom:14px}
    .bb-badges{display:flex;flex-wrap:wrap;gap:10px}
    .bb-badge{display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.15);border-radius:30px;padding:6px 14px;font-size:.8rem;font-weight:600;backdrop-filter:blur(4px)}

    /* Section card */
    .section-card{background:#fff;border-radius:16px;border:1px solid #eee;overflow:hidden;margin-bottom:24px}
    .section-card .sc-head{padding:20px 24px;border-bottom:1px solid #f0f0f0;display:flex;align-items:center;gap:12px}
    .section-card .sc-head .sc-icon{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:#fff;flex-shrink:0}
    .section-card .sc-head h3{font-size:1.05rem;font-weight:700;margin:0;color:#1a1426}
    .section-card .sc-head p{font-size:.82rem;color:#999;margin:0}
    .section-card .sc-body{padding:24px}

    /* Form */
    .form-label{font-size:.82rem;font-weight:700;color:#555;text-transform:uppercase;letter-spacing:.8px;margin-bottom:8px}
    .form-control{border:2px solid #eee;border-radius:12px;padding:12px 16px;font-size:.95rem;font-weight:500;transition:all .2s ease;background:#fafafa}
    .form-control:focus{border-color:#e51c24;background:#fff;box-shadow:0 0 0 4px rgba(229,28,36,.1);outline:none}
    .form-control::placeholder{color:#bbb}
    textarea.form-control{resize:vertical;min-height:130px}
    .form-select{border:2px solid #eee;border-radius:12px;padding:12px 16px;font-size:.95rem;font-weight:500;background:#fafafa;transition:all .2s ease}
    .form-select:focus{border-color:#e51c24;background:#fff;box-shadow:0 0 0 4px rgba(229,28,36,.1);outline:none}

    /* Submit button */
    .btn-support{background:linear-gradient(135deg,#e51c24 0%,#AC39D4 100%);color:#fff;border:none;border-radius:12px;padding:14px;font-size:1rem;font-weight:700;width:100%;transition:all .25s ease;letter-spacing:.3px}
    .btn-support:hover{box-shadow:0 8px 20px rgba(229,28,36,.35);transform:translateY(-2px);color:#fff}
    .btn-support:active{transform:translateY(0)}
    .btn-support:disabled{opacity:.7;transform:none;cursor:not-allowed}

    /* FAQ items */
    .faq-item{padding:18px 0;border-bottom:1px solid #f0f0f0}
    .faq-item:last-child{border-bottom:none}
    .faq-question{font-size:.95rem;font-weight:700;color:#1a1426;margin-bottom:6px;cursor:pointer;display:flex;align-items:center;justify-content:space-between}
    .faq-question i{color:#e51c24;transition:transform .25s ease}
    .faq-answer{font-size:.88rem;color:#666;line-height:1.6}

    /* Contact cards */
    .contact-card{background:#fff;border:1px solid #eee;border-radius:14px;padding:20px;text-align:center;transition:all .25s ease}
    .contact-card:hover{box-shadow:0 6px 18px rgba(0,0,0,.07);transform:translateY(-2px)}
    .contact-card .cc-icon{width:52px;height:52px;border-radius:14px;background:linear-gradient(135deg,#e51c24,#AC39D4);display:flex;align-items:center;justify-content:center;font-size:1.3rem;color:#fff;margin:0 auto 12px}
    .contact-card .cc-label{font-size:.78rem;text-transform:uppercase;letter-spacing:1px;color:#999;font-weight:700;margin-bottom:4px}
    .contact-card .cc-value{font-size:.95rem;font-weight:700;color:#1a1426}

    /* Quick actions */
    .quick-actions{display:flex;flex-direction:column;gap:14px}
    .qa-card{border-radius:14px;padding:18px 20px;color:#fff;text-decoration:none;display:flex;align-items:center;gap:14px;transition:all .25s ease;position:relative;overflow:hidden}
    .qa-card:hover{transform:translateY(-3px);box-shadow:0 10px 24px rgba(0,0,0,.15);color:#fff}
    .qa-card::before{content:'';position:absolute;top:0;right:0;width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,.1);transform:translate(20px,-20px)}
    .qa-card .qa-icon{width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0}
    .qa-card .qa-label{font-size:.95rem;font-weight:600;position:relative}
    .qa-card .qa-arr{margin-left:auto;opacity:.6;font-size:1rem;position:relative}
    .qa-home{background:linear-gradient(135deg,#e51c24,#AC39D4)}
    .qa-transactions{background:linear-gradient(135deg,#1dab56,#2BC155)}

    /* Bottom nav */
    .bottom-nav{border-top:1px solid #e5e7eb}
    .bottom-nav .nav-link{color:#999;font-size:13px;font-weight:500}
    .bottom-nav .nav-link.active{color:#e51c24;font-weight:700}

    @media(max-width:767px){.page-wrap{padding:16px 14px 0}.side-col{margin-top:8px}}
  </style>
</head>
<body>

{{-- Flash messages --}}
@if(session('error'))
  <div class="page-wrap" style="padding-bottom:0">
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <i class="bi bi-exclamation-circle me-2"></i><strong>Error!</strong> {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  </div>
@elseif(session('status'))
  <div class="page-wrap" style="padding-bottom:0">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="bi bi-check-circle me-2"></i><strong>Success!</strong> {{ session('status') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  </div>
@endif

<div class="page-wrap">

  <div class="page-header">
    <h1>Support Centre</h1>
    <p>We're here to help submit a request and we'll respond shortly</p>
  </div>

  <div class="row g-4">

    {{-- ── Main column ─────────────────────────────────────────── --}}
    <div class="col-lg-8">

      {{-- Banner --}}
      <div class="balance-banner">
        <div class="bb-title"><i class="bi bi-headset me-2"></i>How can we help?</div>
        <div class="bb-sub">Our support team is available to assist with any account questions or issues.</div>
        <div class="bb-badges">
          <span class="bb-badge"><i class="bi bi-clock"></i> 24/7 Support</span>
          <span class="bb-badge"><i class="bi bi-envelope"></i> Email Response</span>
          <span class="bb-badge"><i class="bi bi-shield-check"></i> Secure</span>
        </div>
      </div>

      {{-- Contact Form --}}
      <div class="section-card">
        <div class="sc-head">
          <div class="sc-icon" style="background:linear-gradient(135deg,#e51c24,#AC39D4)">
            <i class="bi bi-chat-dots"></i>
          </div>
          <div>
            <h3>Submit a Request</h3>
            <p>Describe your issue and we'll get back to you</p>
          </div>
        </div>
        <div class="sc-body">

          <div class="alert alert-notice mb-4">
            <i class="bi bi-info-circle-fill me-2"></i>
            Responses are sent to your registered email: <strong>{{ Auth::user()->email }}</strong>
          </div>

          <form action="{{ route('send-mail') }}" method="POST" id="supportForm">
            @csrf
            <input type="hidden" name="email" value="{{ Auth::user()->email }}">

            <div class="mb-3">
              <label class="form-label">Category</label>
              <select name="subject" class="form-select" required>
                <option value="" disabled selected>Select a category</option>
                <option value="Account Access Issue">Account Access Issue</option>
                <option value="Transaction Dispute">Transaction Dispute</option>
                <option value="Deposit / Withdrawal Help">Deposit / Withdrawal Help</option>
                <option value="Card Request">Card Request</option>
                <option value="Loan Enquiry">Loan Enquiry</option>
                <option value="KYC / Verification">KYC / Verification</option>
                <option value="Account Blocked / Frozen">Account Blocked / Frozen</option>
                <option value="Technical Issue">Technical Issue</option>
                <option value="Other Enquiry">Other Enquiry</option>
              </select>
            </div>

            <div class="mb-4">
              <label class="form-label">Message</label>
              <textarea name="message" class="form-control" placeholder="Describe your issue in detail..." required></textarea>
            </div>

            <button type="submit" class="btn-support" id="submitBtn">
              <span id="submitText"><i class="bi bi-send me-2"></i>Send Request</span>
              <span id="loadingSpinner" class="spinner-border spinner-border-sm d-none ms-2" role="status" aria-hidden="true"></span>
            </button>
          </form>

        </div>
      </div>

      {{-- FAQ --}}
      <div class="section-card">
        <div class="sc-head">
          <div class="sc-icon" style="background:linear-gradient(135deg,#e51c24,#AC39D4)">
            <i class="bi bi-question-circle"></i>
          </div>
          <div>
            <h3>Frequently Asked Questions</h3>
            <p>Quick answers to common questions</p>
          </div>
        </div>
        <div class="sc-body" style="padding:0 24px">
          <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
              How do I reset my transaction PIN?
              <i class="bi bi-chevron-down"></i>
            </div>
            <div class="faq-answer" style="display:none">
              Contact our support team using the form above, selecting "Account Access Issue". Our team will verify your identity and assist with a PIN reset.
            </div>
          </div>
          <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
              Why is my account blocked?
              <i class="bi bi-chevron-down"></i>
            </div>
            <div class="faq-answer" style="display:none">
              Accounts may be blocked due to outstanding tax obligations or compliance requirements. Submit a request under "Account Blocked / Frozen" and our team will guide you through the resolution process.
            </div>
          </div>
          <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
              How long do withdrawals take?
              <i class="bi bi-chevron-down"></i>
            </div>
            <div class="faq-answer" style="display:none">
              Withdrawal processing times vary by method. Bank transfers may take 1–3 business days. PayPal and Skrill withdrawals are typically processed within 24 hours once approved.
            </div>
          </div>
          <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
              How do I submit my KYC documents?
              <i class="bi bi-chevron-down"></i>
            </div>
            <div class="faq-answer" style="display:none">
              KYC documents can be uploaded from your profile or settings page. Supported documents include government-issued ID, passport, or driver's licence. Processing typically takes 1–2 business days.
            </div>
          </div>
          <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
              Is my account information secure?
              <i class="bi bi-chevron-down"></i>
            </div>
            <div class="faq-answer" style="display:none">
              Yes. All data is encrypted and transmitted over secure HTTPS connections. We will never ask for your password or transaction PIN via email or phone. Enable OTP verification for additional security.
            </div>
          </div>
        </div>
      </div>

    </div>

    {{-- ── Sidebar ──────────────────────────────────────────────── --}}
    <div class="col-lg-4 side-col">

      {{-- Contact channels --}}
      <div class="section-card mb-4">
        <div class="sc-head">
          <div class="sc-icon" style="background:linear-gradient(135deg,#e51c24,#AC39D4)">
            <i class="bi bi-telephone"></i>
          </div>
          <div>
            <h3>Contact Channels</h3>
            <p>Reach us directly</p>
          </div>
        </div>
        <div class="sc-body" style="padding:16px 24px">
          <div class="row g-3">
            <div class="col-12">
              <div class="contact-card">
                <div class="cc-icon"><i class="bi bi-envelope-fill"></i></div>
                <div class="cc-label">Email Support</div>
                <div class="cc-value">support@{{strtolower(env('APP_NAME'))}}.com</div>
              </div>
            </div>
            <div class="col-12">
              <div class="contact-card">
                <div class="cc-icon"><i class="bi bi-clock-fill"></i></div>
                <div class="cc-label">Response Time</div>
                <div class="cc-value">Within 24 hours</div>
              </div>
            </div>
            <div class="col-12">
              <div class="contact-card">
                <div class="cc-icon"><i class="bi bi-calendar-check-fill"></i></div>
                <div class="cc-label">Availability</div>
                <div class="cc-value">Mon – Fri, 9am – 6pm</div>
              </div>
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
        <a href="{{ route('transactions') }}" class="qa-card qa-transactions">
          <div class="qa-icon"><i class="bi bi-clock-history"></i></div>
          <span class="qa-label">Transaction History</span>
          <i class="bi bi-chevron-right qa-arr"></i>
        </a>
      </div>

    </div>

  </div>
</div>

@include('dashboard.footer')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function toggleFaq(el) {
    const answer = el.nextElementSibling;
    const icon   = el.querySelector('i');
    const isOpen = answer.style.display === 'block';
    // close all
    document.querySelectorAll('.faq-answer').forEach(a => a.style.display = 'none');
    document.querySelectorAll('.faq-question i').forEach(i => i.style.transform = '');
    if (!isOpen) {
      answer.style.display = 'block';
      icon.style.transform = 'rotate(180deg)';
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('supportForm');
    if (form) {
      form.addEventListener('submit', function (e) {
        if (!this.checkValidity()) {
          e.preventDefault();
          e.stopPropagation();
          this.classList.add('was-validated');
          return;
        }
        this.classList.add('was-validated');
        const btn     = document.getElementById('submitBtn');
        const text    = document.getElementById('submitText');
        const spinner = document.getElementById('loadingSpinner');
        text.innerHTML = 'Sending...';
        spinner.classList.remove('d-none');
        btn.disabled = true;
      }, false);
    }
  });
</script>
</body>
</html>
