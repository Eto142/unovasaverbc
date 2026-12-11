<?php

namespace App\Http\Controllers;

use DB;
use App\Models\Nft;
use App\Models\Card;
use App\Models\Loan;
use App\Models\User;
use App\Models\Debit;
use App\Models\Credit;
use App\Models\Trade;
use GuzzleHttp\Client;
use App\Models\Deposit;
use App\Mail\DebitEmail;
use App\Models\Transfer;
use App\Mail\CreditEmail;
use App\Mail\approveLoanEmail;
use App\Mail\approveTransactionEmail;
use App\Mail\declineTransactionEmail;
use App\Mail\approveEmail;
use App\Mail\approveDepositEmail;
use App\Mail\declineDepositEmail;
use App\Mail\declineLoanEmail;
use App\Mail\approveCardEmail;
use App\Mail\declineCardEmail;
use App\Mail\sendUserEmail;
use App\Mail\nftUserEmail;
use App\Mail\KycApprovedMail;
use App\Mail\KycRejectedMail;
use App\Models\Transaction;
use App\Models\SentEmail;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{



  public function admindashboard()
{
    // Get totals
    $totalDeposits = Deposit::count();
    $totalLoans = Loan::count();
    $totalTransactions = Transaction::count();
    $totalTrades = Trade::count();
    $totalUsers = User::count();
    $totalCards = Card::count();

    // Fetch all users (better to use User model here for consistency)
    $result = User::paginate(10); // paginate users instead of get()
    // Return view with data
    return view('admin.home', compact(
        'result',
        'totalDeposits',
        'totalLoans',
        'totalTransactions',
        'totalTrades',
        'totalUsers',
        'totalCards'
    ));
}





public function ManageUsers()
{
    // Fetch all users, you can paginate if needed
   $result = User::all();


    

    // Return the manage users view, passing the users data
    return view('admin.manage_users', compact('result'));
}



    public function users()
    {  if (Auth::user()->user_type == '1') {
            $result      = DB::table('users')->where('usertype', '0')->get();
            return view('admin.users', compact('result'));
        } else {
            return redirect()->route('home');
        }
    }
    
  
   


    
    public function usersTransaction()
    {
        $user_transactions = Transaction::orderBy('id','desc')->get();
        return view('admin.transactions', compact('user_transactions'));
    }
    
    
    

     public function userInvestment()
    {
        $user_investment = Trade::orderBy('id','desc')->get();
        return view('admin.manage_investments', compact('user_investment'));
    }

    public function userCards()
    {
        $user_cards = Card::orderBy('id','desc')->get();
        return view('admin.manage_cards', compact('user_cards'));
    }


    
    
        public function usersLoans()
    {
        $user_loans = Loan::orderBy('id','desc')->get();
        return view('admin.loans', compact('user_loans'));
    }
    
    
    
    
    
        public function deleteUser($id)
{
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->back()->with('success', 'User deleted successfully.');
}

    
    

    
        public function userProfile($id)
    {   
             
 

       // $data['credit_transfers']= Transaction::where('user_id',Auth::user()->id)->where('transaction_status','1')->sum('transaction_amount');
        // $data['debit_transfers']= Transaction::where('user_id',Auth::user()->id)->where('transaction_status','1')->sum('transaction_amount');
         $userProfile      = DB::table('users')->where('id', $id)->first();
         $data['credit_transfers']= Transaction::where('user_id',$id)->where('transaction_status','1')->where('transaction_type', 'Credit') ->sum('transaction_amount');
        $data['debit_transfers'] = Transaction::where('user_id',$id)->where('transaction_status', '1') ->where('transaction_type', 'Debit')  ->sum('transaction_amount');// Include only debit transactions->sum('transaction_amount');
        $data['user_deposits']= Deposit::where('user_id',$id)->where('status','1')->sum('amount');
        $data['user_loans']= Loan::where('user_id',$id)->where('status','1')->sum('amount');
        $data['loan'] =  Loan::where('user_id', $id)->orderBy('id', 'desc')->get();
        $data['usercards'] =  Card::where('user_id', $id)->orderBy('id', 'desc')->get();
        $data['user_card']= Card::where('user_id',$id)->sum('amount');
        $data['user_credit']= Credit::where('user_id',$id)->where('status','1')->sum('amount');
        $data['user_debit']= Debit::where('user_id',$id)->where('status','1')->sum('amount');
        $userProfile = DB::table('users')->where('id',$id)->first();
        $userdeposits = Deposit::where('user_id',$id)->orderBy('id','desc')->get();
        $userloans = Loan::where('user_id',$id)->orderBy('id','desc')->get();
        $usercards = Card::where('user_id',$id)->orderBy('id','desc')->get();
        $user_transactions = Transaction::where('user_id',$id)->orderBy('id','desc')->get();
       
   
        $data['balance'] = $data['user_deposits'] + $data['credit_transfers']+ $data['user_loans'] - $data['debit_transfers']- $data['user_card'];         
         return view('admin.user', $data, compact('userProfile','user_transactions','userloans', 'userdeposits'));
     
    }
    
   
    
        public function impersonate($id)
    {
        $user = User::findOrFail($id);

        // Store admin ID in session so we can return later
        Session::put('impersonating_from_admin', Auth::guard('admin')->id());

        // Log out admin guard and log into user guard
        Auth::guard('admin')->logout();
        Auth::guard('web')->login($user);

        return redirect()->route('dashboard');
    }

        public function adminChangePassword()
    {
        return view('admin.change_password');
    }
    
     public function adminUpdatePassword(Request $request)
{
        # Validation
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed',
        ]);


        #Match The Old Password
        if(!Hash::check($request->old_password, auth()->user()->password)){
             $data['message'] = 'old password not correct';
            return back()->with("error", "Old Password Doesn't match! Please input your correct old password");
        }


        #Update the new Password
        User::whereId(auth()->user()->id)->update([
            'password' => Hash::make($request->new_password)
        ]);
    Session::flush();
    Auth::guard('web')->logout();
    return redirect('login')->with('status', 'Password Updated Successfully, Please login with your new password');

}

public function ApproveId(Request $request, $id)
{
    


    
    $user = array();
    $user['id_card_status'] = $request->status;
    $update = DB::table('users')->where('id',$id)->update($user);

   
   
    return back()->with('status', 'Kyc Details Updated Successfully');  
    
}

public function creditUser(Request $request)
{
    
    $ref = rand(76503737, 12344994);
    $credit = new Credit;
    $credit->user_id = $request['id'];
    $credit->amount =  $request['amount'];
    $credit->description =  $request['description'];
    $credit->sender_name = $request['sender_name'];
    $credit->sender_account = $request['sender_account'];
    $credit->bank_name = $request['bank_name'];
    $credit->status = 1;
    $credit->save();

    $transactionDate = Carbon::parse($request['transaction_date']);

    $transaction = new Transaction;
    $transaction->user_id = $request['id'];
    $transaction->transaction_id = $credit->id;
    $ref = $transaction->transaction_ref = "CD".$ref;
    $transaction->transaction_type = "Credit";
    $transaction->transaction = "Bank Transfer";
    $transaction->transaction_amount = $request['amount'];
    $transaction->transaction_description = $request['description'];
    $transaction->sender_name = $request['sender_name'];
    $transaction->sender_account = $request['sender_account'];
    $transaction->bank_name = $request['bank_name'];
    $transaction->transaction_status = 1;
    $transaction->save();

    // Override created_at to the admin-specified date
    $transaction->timestamps = false;
    $transaction->created_at = $transactionDate;
    $transaction->save();
    $credit->timestamps = false;
    $credit->created_at = $transactionDate;
    $credit->save();

    $full_name = $request['name'];  
    $email =  $request['email'];
    $amount = $request->input('amount');
    $date = $transactionDate;
    $balance =  $request['balance'] + $request['amount'];
    $description =  $request['description'];
    $a_number =  $request['a_number'];
    $currency =  $request['currency'];
    $sender_name = $request['sender_name'];
    $sender_account = $request['sender_account'];
    $bank_name = $request['bank_name'];
      
    $user = [

      'account_number' => $a_number,
      'account_name' => $full_name,
      'full_name' => $full_name,
      'description' => $description,
      'amount' => $amount,
      'date' => $date->format('D, d M Y g:i A'),
      'balance' => $balance,
      'currency' => $currency,
      'ref' => $ref,
      'sender_name' => $sender_name,
      'sender_account' => $sender_account,
      'bank_name' => $bank_name,
     ];
    
    Mail::to($email)->send(new CreditEmail ($user));

    

    return back()->with('status', 'User account credit successfully');
}


public function debitUser(Request $request)
{
    


   
    $ref = rand(76503737, 12344994);
    $debit = new Debit;
    $debit->user_id = $request['id'];
    $debit->amount =  $request['amount'];
    $debit->description =  $request['description'];
    $debit->status = 1;
    $debit->save();

    $transactionDate = Carbon::parse($request['transaction_date']);

    $transaction = new Transaction;
    $transaction->user_id = $request['id'];
    $transaction->transaction_id = $debit->id;
    $ref = $transaction->transaction_ref = "DB".$ref;
    $transaction->transaction_type = "Debit";
    $transaction->transaction = "Debit";
    $transaction->transaction_amount = $request['amount'];
    $transaction->transaction_description = "Debit Transaction";
    $transaction->transaction_status = 1;
    $transaction->save();

    // Override created_at to the admin-specified date
    $transaction->timestamps = false;
    $transaction->created_at = $transactionDate;
    $transaction->save();
    $debit->timestamps = false;
    $debit->created_at = $transactionDate;
    $debit->save();

    $full_name = $request['name'];  
    $email =  $request['email'];
    $amount = $request->input('amount');
    $date = $transactionDate;
    $balance =  $request['balance'] - $request['amount'];
    $description =  $request['description'];
    $a_number =  $request['a_number'];
    $currency =  $request['currency'];
      
    $user = [

      'account_number' => $a_number,
      'account_name' => $full_name,
      'full_name' => $full_name,
      'description' => $description,
      'amount' => $amount,
      'date' => $date->format('D, d M Y g:i A'),
      'balance' => $balance,
      'currency' => $currency,
      'ref' => $ref,
     ];
    
    Mail::to($email)->send(new DebitEmail ($user));

    return back()->with('status', 'User account debit successfully');
}

public function verifyUser($id)
{
    
 
    $user = array();
    $user['user_status'] = 1;
    $update = DB::table('users')->where('id',$id)->update($user);
   
    return back()->with('status', 'Account Freezed Successfully');  
    
}

public function UnfreezeUser($id)
{
    
 
    $user = array();
    $user['user_status'] = 0;
    $update = DB::table('users')->where('id',$id)->update($user);
   
    return back()->with('status', 'Account Unfreezed Successfully');  
    
}



public function UserActivity($id)
{
    
 
    $user = array();
    $user['user_activity'] = 1;
    $update = DB::table('users')->where('id',$id)->update($user);
   
    return back()->with('status', 'Money Laundering Activated');  
    
}



public function iUserActivity($id)
{
    
 
    $user = array();
    $user['user_activity'] = 0;
    $update = DB::table('users')->where('id',$id)->update($user);
   
    return back()->with('status', 'Money Laundering Deactivated');  
    
}



public function UserBlock($id)
{
    
 
    $user = array();
    $user['user_block'] = 1;
    $update = DB::table('users')->where('id',$id)->update($user);
   
    return back()->with('status', 'User Blocked');  
    
}



public function iUserBlock($id)
{
    
 
    $user = array();
    $user['user_block'] = 0;
    $update = DB::table('users')->where('id',$id)->update($user);
   
    return back()->with('status', 'Account UnBlocked!');  
    
}



public function updateOtp(Request $request, $id)
{
    


    
    $user = array();
    $user['otp'] = $request->otp;
    $update = DB::table('users')->where('id',$id)->update($user);

   
   
    return back()->with('status', 'user TAC Code Updated Successfully');  
    
}





public function updateEligibleLoan(Request $request, $id)
{
    


    
    $user = array();
    $user['eligible_loan'] = $request->eligible_loan;
    $update = DB::table('users')->where('id',$id)->update($user);

   
   
    return back()->with('status', 'user Loan Eligible Amount Updated Successfully');  
    
}


public function updateEmail(Request $request, $id)
{
    

    $user = array();
    $user['email'] = $request->email;
    $update = DB::table('users')->where('id',$id)->update($user);

   
   
    return back()->with('status', 'user Email Updated Successfully');  
    
}







public function updateSsn(Request $request, $id)
{
    


    
    $user = array();
    $user['ssn'] = $request->ssn;
    $update = DB::table('users')->where('id',$id)->update($user);
   
    return back()->with('status', 'user SSN Updated Successfully');  
    
}



// public function approveLoan(Request $request, $id)
// {
//     $user_id = $request->user_id;
//     $transaction = Loan::where('user_id', $user_id)->first();
//     $transaction_id = $transaction->transaction_id;

//     $loanUpdateData = ['status' => 1]; // Update loan status to approved

//     // Update loan status in 'loans' table
//     $loanUpdate = DB::table('loans')->where('id', $id)->update($loanUpdateData);

//     // Update transaction status in 'transactions' table
//     $transactionUpdate = DB::table('transactions')
//         ->where('transaction_id', $transaction_id)
//         ->update(['transaction_status' => 1]); // Set transaction_status to 1 (approved)

//     $email = $request->email;
//     $amount = $request->amount;
//     $reason = $request->reason;

//     $data = "Your $" . $amount . " " . $reason . " Loan has been approved successfully";

//     return redirect()->back()->with('message', 'Loan Has Been Approved Successfully');
// }


   public function sendTestMail(Request $request)
    {
        return view('admin.send_test_mail', [
            'prefillEmail' => $request->query('email', ''),
        ]);
    }



public function sendUserMail($userId)
{
    // Retrieve the user's email based on the provided ID
    $userEmail = DB::table('users')->where('id', $userId)->value('email');

    if (!$userEmail) {
        // Handle the case where the user with the provided ID doesn't exist
        abort(404, 'User not found');
    }

    return redirect()->route('admin.user.mail', ['email' => $userEmail]);
}




     public function sendUserEmail(Request $request)

    {

        $email = $request->input('email');
        //$subject = $request->input('subject');
        $data = [
            'subject' => $request->subject,
            'message' => $request->message,
        ];




        Mail::to($email)->send(new sendUserEmail($data));

        return back()->with('status', 'Email Successfully sent');
    }


    public function sendMail(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'attachment' => 'nullable|file|max:10240',
        ]);

        $attachmentName = null;
        $attachmentMime = null;
        $attachmentDataRaw = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentName = $file->getClientOriginalName();
            $attachmentMime = $file->getMimeType();
            $attachmentDataRaw = file_get_contents($file->getRealPath());
        }

        Mail::to($validated['email'])->send(new sendUserEmail([
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'attachment_name' => $attachmentName,
            'attachment_mime' => $attachmentMime,
            'attachment_data' => $attachmentDataRaw,
        ]));

        SentEmail::create([
            'recipient' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'attachment_name' => $attachmentName,
            'attachment_mime' => $attachmentMime,
            'attachment_data' => $attachmentDataRaw !== null ? base64_encode($attachmentDataRaw) : null,
        ]);

        return redirect()->route('admin.user.mail')->with('status', 'Email Successfully sent');
    }

    public function sentEmails()
    {
        $sentEmails = SentEmail::latest()->paginate(20);

        return view('admin.sent_emails', compact('sentEmails'));
    }

    public function sentEmailAttachment($id)
    {
        $sentEmail = SentEmail::findOrFail($id);

        if (! $sentEmail->hasAttachment()) {
            abort(404);
        }

        $binary = base64_decode($sentEmail->attachment_data);

        $headers = ['Content-Type' => $sentEmail->attachment_mime ?: 'application/octet-stream'];

        if ($sentEmail->isImageAttachment()) {
            $headers['Content-Disposition'] = 'inline; filename="'.$sentEmail->attachment_name.'"';
        } else {
            $headers['Content-Disposition'] = 'attachment; filename="'.$sentEmail->attachment_name.'"';
        }

        return response($binary, 200, $headers);
    }

    public function destroySentEmail($id)
    {
        SentEmail::findOrFail($id)->delete();

        return redirect()->route('admin.sent.mails')->with('status', 'Email record deleted');
    }

    public function clearSentEmails()
    {
        SentEmail::query()->delete();

        return redirect()->route('admin.sent.mails')->with('status', 'Sent email history cleared');
    }





    public function acceptKyc($id)
    {
        $user = User::findOrFail($id);
        $user->kyc_status = '1';
        $user->save();

        Mail::to($user->email)->send(new KycApprovedMail($user));

        return back()->with('message', 'Kyc Approved Successfully');
    }


    public function rejectKyc($id)
    {
        $user = User::findOrFail($id);
        $user->kyc_status = '2';
        $user->save();

        Mail::to($user->email)->send(new KycRejectedMail($user));

        return back()->with('message', 'Kyc Rejected Successfully');
    }







    public function approveDeposit(Request $request, $id)
{
    // Get the deposit with the given ID
    $deposit = Deposit::findOrFail($id);

    // Update the status of the deposit
    $deposit->status = 1;
    $deposit->save();

    // Update the status of the corresponding transaction
    Transaction::where('transaction_id', $deposit->transaction_id)->update(['transaction_status' => 1]);

     $email = $deposit->email; 
     $amount = $deposit->amount;
     $deposit_type = $deposit->deposit_type;

   $data = "Your check has been approved successfully!";

   Mail::to($email)->send(new approveDepositEmail($data));
    return redirect()->back()->with('message', 'Your check Has Been Approved Successfully');
}




public function DeclineDeposit(Request $request, $id)
{
    // Get the deposit with the given ID
    $deposit = Deposit::findOrFail($id);

    // Update the status of the deposit
    $deposit->status = 2;
    $deposit->save();

    // Update the status of the corresponding transaction
    Transaction::where('transaction_id', $deposit->transaction_id)->update(['transaction_status' => 2]);
     $email = $deposit->email; 
     $amount = $deposit->amount;
     $reason = $deposit->reason;
    

    $data = "Your $" . $amount ." check has been declined!";

    Mail::to($email)->send(new declineDepositEmail($data));
    return redirect()->back()->with('message', 'Deposit Has Been Declined Successfully');
}
















public function deleteDeposit($id)
{
    $deposit = Deposit::findOrFail($id);
    Transaction::where('transaction_id', $deposit->transaction_id)->delete();
    $deposit->delete();
    return redirect()->back()->with('message', 'Deposit deleted successfully');
}

public function deleteTransaction($id)
{
    $transaction = Transaction::findOrFail($id);

    $txnId   = $transaction->transaction_id;   // numeric FK into the parent table
    $txnType = $transaction->transaction_type; // "Credit" | "Debit"
    $txnCat  = $transaction->transaction;      // "Bank Transfer" | "Loan" | "Deposit" | "Card" | "Trade" | …

    // Delete the parent record that originated this transaction entry
    if ($txnType === 'Credit') {
        Credit::where('id', $txnId)->delete();
    } elseif ($txnType === 'Debit') {
        Debit::where('id', $txnId)->delete();
        // Bank transfers also create a transfers row keyed by the same id
        if ($txnCat === 'Bank Transfer') {
            Transfer::where('id', $txnId)->delete();
        }
    }

    // For transactions that belong to a named sub-type (Deposit, Loan, Card, Trade)
    // the transaction_id column is a string UUID/ref stored on the child table
    if ($txnCat === 'Deposit' || str_contains((string) $txnCat, 'Deposit')) {
        Deposit::where('transaction_id', $txnId)->delete();
    }
    if ($txnCat === 'Loan') {
        Loan::where('transaction_id', $txnId)->delete();
    }
    if ($txnCat === 'Card') {
        Card::where('transaction_id', $txnId)->delete();
    }
    if ($txnCat === 'Trade') {
        Trade::where('transaction_id', $txnId)->delete();
    }

    // Finally delete the transaction row itself
    $transaction->delete();

    return redirect()->back()->with('message', 'Transaction and all related records deleted successfully');
}

public function clearAllTransactions(Request $request, $userId)
{
    if ($request->isMethod('get')) {
        return redirect()->route('admin.manage.users');
    }

    $transactions = Transaction::where('user_id', $userId)->get();

    foreach ($transactions as $transaction) {
        $txnId  = $transaction->transaction_id;
        $txnType = $transaction->transaction_type;
        $txnCat  = $transaction->transaction;

        if ($txnType === 'Credit') {
            Credit::where('id', $txnId)->delete();
        } elseif ($txnType === 'Debit') {
            Debit::where('id', $txnId)->delete();
            if ($txnCat === 'Bank Transfer') {
                Transfer::where('id', $txnId)->delete();
            }
        }

        if ($txnCat === 'Deposit' || str_contains((string) $txnCat, 'Deposit')) {
            Deposit::where('transaction_id', $txnId)->delete();
        }
        if ($txnCat === 'Loan') {
            Loan::where('transaction_id', $txnId)->delete();
        }
        if ($txnCat === 'Card') {
            Card::where('transaction_id', $txnId)->delete();
        }
        if ($txnCat === 'Trade') {
            Trade::where('transaction_id', $txnId)->delete();
        }
    }

    Transaction::where('user_id', $userId)->delete();

    return redirect()->back()->with('message', 'All transactions and related records have been cleared');
}

public function approveLoan(Request $request, $id)
{
    // Get the deposit with the given ID
    $loan = Loan::findOrFail($id);

    // Update the status of the deposit
    $loan->status = 1;
    $loan->save();

    // Update the status of the corresponding transaction
    Transaction::where('transaction_id', $loan->transaction_id)->update(['transaction_status' => 1]);

     $email = $loan->email; 
     $amount = $loan->amount;
     $reason = $loan->reason;
    

    $data = "Your $" . $amount ." Loan has been approved successfully!";

    Mail::to($email)->send(new approveLoanEmail($data));
    return redirect()->back()->with('message', 'Loan Has Been Approved Successfully');
}







public function DeclineLoan(Request $request, $id)
{
    // Get the deposit with the given ID
    $loan = Loan::findOrFail($id);

    // Update the status of the deposit
    $loan->status = 2;
    $loan->save();

    // Update the status of the corresponding transaction
    Transaction::where('transaction_id', $loan->transaction_id)->update(['transaction_status' => 2]);
     $email = $loan->email; 
     $amount = $loan->amount;
     $reason = $loan->reason;
    

    $data = "Your $" . $amount ." Loan request has been declined!";

    Mail::to($email)->send(new declineLoanEmail($data));
    return redirect()->back()->with('message', 'Loan Has Been Declined Successfully');
}







public function approveCard(Request $request, $id)
{
    // Get the deposit with the given ID
    $card = Card::findOrFail($id);

    // Update the status of the deposit
    $card->status = 1;
    $card->save();

    // Update the status of the corresponding transaction
    Transaction::where('transaction_id', $card->transaction_id)->update(['transaction_status' => 1]);

     $email = $card->email; // Assuming there's a user relationship in Deposit model
     $amount = $card->amount;
     $card_no = $card->card_number;

     $data = "Your Card has been approved successfully";

     Mail::to($email)->send(new approveCardEmail($data));
    return redirect()->back()->with('message', 'Card Has Been Approved Successfully');
}





public function DeclineCard(Request $request, $id)
{
      // Get the deposit with the given ID
      $card = Card::findOrFail($id);

      // Update the status of the deposit
      $card->status = 2;
      $card->save();
  
      // Update the status of the corresponding transaction
      Transaction::where('transaction_id', $card->transaction_id)->update(['transaction_status' => 2]);
  
   
     $email = $card->email; // Assuming there's a user relationship in Deposit model
     $amount = $card->amount;
     $card_no = $card->card_number;

     $data = "Your Card has been delined successfully";

     Mail::to($email)->send(new declineCardEmail($data));
      return redirect()->back()->with('message', 'Card Has Been Declined Successfully');
  }

  public function deleteCard($id)
  {
      $card = Card::findOrFail($id);
      Transaction::where('transaction_id', $card->transaction_id)->delete();
      $card->delete();
      return redirect()->back()->with('message', 'Card deleted successfully');
  }
  












   public function approveTransaction(Request $request, $id){
    // Fetch the transaction from the database
    $transaction = DB::table('transactions')->where('id', $id)->first();

    // Check if the transaction exists
    if (!$transaction) {
        return redirect()->back()->with('error', 'Transaction not found');
    }

    // Update the transaction status
    $update = DB::table('transactions')->where('id', $id)->update(['transaction_status' => $request->transaction_status]);

    if (!$update) {
        return redirect()->back()->with('error', 'Failed to update transaction status');
    }

    // Get the user's email, transaction amount, and transaction type
    $email = $transaction->email; // Assuming there's a user relationship in the transactions table
    $amount = $transaction->transaction_amount;
    $transactionType = $transaction->transaction; // Assuming this is the correct property name
    $transactionId = $transaction->transaction_id; // Assuming this is the correct property name

    // Compose the email message
    $data = "Your $" . $amount . " for " . $transactionType . " with the transaction ID " . $transactionId . " has been approved successfully!";

    // Send the email notification
    Mail::to($email)->send(new approveTransactionEmail($data));

    return redirect()->back()->with('message', 'Transaction has been approved successfully');
}







public function DeclineTransaction(Request $request, $id)
{
    // Fetch the transaction from the database
    $transaction = DB::table('transactions')->where('id', $id)->first();

    // Check if the transaction exists
    if (!$transaction) {
        return redirect()->back()->with('error', 'Transaction not found');
    }

    // Update the transaction status
    $update = DB::table('transactions')->where('id', $id)->update(['transaction_status' => $request->transaction_status]);

    // Get the user's email, transaction amount, and transaction type
    $email = $transaction->email; // Assuming there's a user relationship in the transactions table
    $amount = $transaction->transaction_amount;
    $currency = $request->currency; // Make sure this is coming from the request
    $transactionType = $transaction->transaction; // Assuming this is the correct property name
    $transactionId = $transaction->transaction_id; // Assuming this is the correct property name

    // Compose the email message
    $data = "Your " . $currency . " " . number_format($amount, 2) . " for " . $transactionType . " with the transaction ID " . $transactionId . " has been declined.";

    // Send the email notification
    Mail::to($email)->send(new declineTransactionEmail($data));

    return redirect()->back()->with('message', 'Transaction has been declined successfully');
}





public function updateTransactionDate(Request $request, $id)
{
    // Validate input
    $request->validate([
        'new_date' => 'required|date',
    ]);

    // Find the transaction
    $transaction = Transaction::find($id);

    if (!$transaction) {
        return redirect()->back()->with('error', 'Transaction not found.');
    }

    // Parse and update date
    $transaction->created_at = Carbon::parse($request->input('new_date'));
    $transaction->save();

    return redirect()->back()->with('message', 'Transaction date updated successfully.');
}




 public function updateWallet()
    {

        return view('admin.update_wallet');
    }

    public function saveWallet(Request $request)
    {


        $update = Auth::user();
        $update->eth_address = $request['eth_address'];
        $update->btc_address = $request['btc_address'];
        $update->usdt_address = $request['usdt_address'];

        $update->save();
        return back()->with('status', 'Wallet Details Updated Successfully');
    }





    public function chooseWallet(Request $request)
    {
        $method = $request->input('method');

        if ($method == 'btc') {

            return view('admin.payment.btc');
        } elseif ($method == 'eth') {

            return view('admin.payment.eth');
        } elseif ($method == 'usdt') {

            return view('admin.payment.usdt');
        } else {
            return back()->with('status', 'You have not chose a wallet');
        }
    }

    public function updateTrc(Request $request)
    {


        $update = Auth::user();
        $update->usdt_address = $request['usdt_address'];
        if ($request->hasFile('image')) {
            $file = $request->file('image');

            $ext = $file->getClientOriginalExtension();
            $filename = time() . '.' . $ext;
            $file->move('admin/uploads/admin', $filename);
            $update->usdtImage =  $filename;
        }

        $update->save();
        return redirect('admin/update-wallet')->with('status', 'USDT Details Updated Successfully');
    }

    public function updateBtc(Request $request)
    {


        $update = Auth::user();
        $update->btc_address = $request['btc_address'];
        if ($request->hasFile('image')) {
            $file = $request->file('image');

            $ext = $file->getClientOriginalExtension();
            $filename = time() . '.' . $ext;
            $file->move('admin/uploads/admin', $filename);
            $update->btcImage =  $filename;
        }

        $update->save();
       return redirect('admin/update-wallet')->with('status', 'Btc Details Updated Successfully');

    }
    public function updateEth(Request $request)
    {


        $update = Auth::user();
        $update->eth_address = $request['eth_address'];
        if ($request->hasFile('image')) {
            $file = $request->file('image');

            $ext = $file->getClientOriginalExtension();
            $filename = time() . '.' . $ext;
            $file->move('admin/uploads/admin', $filename);
            $update->ethImage =  $filename;
        }


        $update->save();
        return redirect('admin/update-wallet')->with('status', 'Eth Details Updated Successfully');
    }

    public function updateBank(Request $request)
    {

        $update = Auth::user();
        $update['bankName'] = $request->bank_name;
        $update['accountName'] = $request->account_name;
        $update['accountNumber'] = $request->account_number;
        $update->update();


        return redirect('admin/update-wallett')->with('status', 'Bank Details Updated Successfully');
    }

    // ─── Dynamic Wallet Management ───────────────────────────────────────────

    public function walletIndex()
    {
        $wallets = Wallet::latest()->get();
        return view('admin.wallets.index', compact('wallets'));
    }

    public function walletCreate()
    {
        return view('admin.wallets.create');
    }

    public function walletStore(Request $request)
    {
        $request->validate([
            'wallet_name'    => 'required|string|max:100',
            'wallet_type'    => 'required|string|max:50',
            'wallet_address' => 'required|string|max:255',
            'wallet_image'   => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'is_active'      => 'nullable|boolean',
        ]);

        $data = $request->only(['wallet_name', 'wallet_type', 'wallet_address']);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('wallet_image')) {
            $file = $request->file('wallet_image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('admin/uploads/wallets'), $filename);
            $data['wallet_image'] = $filename;
        }

        Wallet::create($data);

        return redirect()->route('admin.wallets.index')
            ->with('status', 'Wallet added successfully.');
    }

    public function walletEdit($id)
    {
        $wallet = Wallet::findOrFail($id);
        return view('admin.wallets.edit', compact('wallet'));
    }

    public function walletUpdate(Request $request, $id)
    {
        $wallet = Wallet::findOrFail($id);

        $request->validate([
            'wallet_name'    => 'required|string|max:100',
            'wallet_type'    => 'required|string|max:50',
            'wallet_address' => 'required|string|max:255',
            'wallet_image'   => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'is_active'      => 'nullable|boolean',
        ]);

        $data = $request->only(['wallet_name', 'wallet_type', 'wallet_address']);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('wallet_image')) {
            // Remove old image if present
            if ($wallet->wallet_image && file_exists(public_path('admin/uploads/wallets/' . $wallet->wallet_image))) {
                unlink(public_path('admin/uploads/wallets/' . $wallet->wallet_image));
            }
            $file = $request->file('wallet_image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('admin/uploads/wallets'), $filename);
            $data['wallet_image'] = $filename;
        } elseif ($request->boolean('remove_image') && $wallet->wallet_image) {
            if (file_exists(public_path('admin/uploads/wallets/' . $wallet->wallet_image))) {
                unlink(public_path('admin/uploads/wallets/' . $wallet->wallet_image));
            }
            $data['wallet_image'] = null;
        }

        $wallet->update($data);

        return redirect()->route('admin.wallets.index')
            ->with('status', 'Wallet updated successfully.');
    }

    public function walletDestroy($id)
    {
        $wallet = Wallet::findOrFail($id);

        if ($wallet->wallet_image && file_exists(public_path('admin/uploads/wallets/' . $wallet->wallet_image))) {
            unlink(public_path('admin/uploads/wallets/' . $wallet->wallet_image));
        }

        $wallet->delete();

        return redirect()->route('admin.wallets.index')
            ->with('status', 'Wallet deleted successfully.');
    }

    public function walletToggle($id)
    {
        $wallet = Wallet::findOrFail($id);
        $wallet->is_active = !$wallet->is_active;
        $wallet->save();

        return redirect()->route('admin.wallets.index')
            ->with('status', 'Wallet status updated.');
    }









}
