@include('dashboard.header')
<div class="main-content">

<div class="page-content">
    <div class="container-fluid">
        @if(session('status'))
            <div class="alert alert-success mb-2">{{ session('status') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger mb-2">{{ session('error') }}</div>
        @endif
        @if(session('message'))
            <div class="alert alert-success mb-2">{{ session('message') }}</div>
        @endif

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-15">Make Deposit</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0"></ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Deposit Amount</h4>
                        <form method="post" action="{{ route('make.deposit') }}">
                            {{ csrf_field() }}
                            <input type="hidden" name="email" value="{{ Auth::user()->email }}">

                            <div class="row mb-4">
                                <label for="amount" class="col-sm-3 col-form-label">Amount</label>
                                <div class="col-sm-9">
                                    <input class="form-control" id="amount" name="amount"
                                           placeholder="Amount"
                                           onkeyup="showHint(this.value)"
                                           oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                                           type="number" min="1" step="0.01" maxlength="15" required>
                                    <p id="txtHint" class="text-muted small mt-1">&nbsp;</p>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="transaction_pin" class="col-sm-3 col-form-label">Transaction PIN</label>
                                <div class="col-sm-9">
                                    <input class="form-control" id="transaction_pin" name="transaction_pin"
                                           type="password" maxlength="4" placeholder="4-digit PIN" required
                                           style="letter-spacing:4px;text-align:center">
                                </div>
                            </div>

                            <div class="row justify-content-end">
                                <div class="col-sm-9">
                                    <button class="btn btn-primary btn-rounded waves-effect waves-light" type="submit">
                                        Submit Deposit
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- end card body -->
                </div>
                <!-- end card -->
            </div>
        </div>

    </div>
</div>
</div>

<script>
function showHint(value) {
    var hint = document.getElementById('txtHint');
    if (!hint) return;
    if (!value || isNaN(value) || Number(value) <= 0) {
        hint.textContent = '';
        return;
    }
    var num = parseFloat(value);
    hint.textContent = 'You are depositing: ' + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}
</script>

@include('dashboard.footer')
