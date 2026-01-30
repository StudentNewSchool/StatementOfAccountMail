<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ManagementController extends Controller
{
    public function soaGeneration()
    {
        $accounts = $this->getAccountsForSOA();

        return view('soa.index', [
            'accounts' => $accounts
        ]);
    }

    public function generateAllSOAs()
    {
        $accounts = $this->getAccountsForSOA();

        foreach ($accounts as $index => $account) {
            Log::info("Generating SOA for Account ID: {$account->id}, Account Number: {$account->account_number}");

            $mail = new \App\Mail\StatementOfAccountMail($account);

            // Queue with small delays to prevent collisions
            Mail::to($account->customer->email)
                ->later(now()->addSeconds(10 * $index), $mail);
        }

        return redirect()->route('soa.index')
            ->with('status', 'All SOAs have been generated successfully.');
    }

    private function getAccountsForSOA()
    {
        // Example: accounts starting on day 12
        return Account::whereDay('start_date', 12)->get();
    }
}
