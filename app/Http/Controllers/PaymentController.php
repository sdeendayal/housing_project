<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Carbon\Carbon;
use App\Models\User;

class PaymentController extends Controller
{
    public function dashboard(): View
    {
        $user = Auth::user();

        return view('payment.dashboard', [
            'pageTitle' => 'Payment',
            'displayName' => $user->name ?? 'Citizen',
            'applicationId' => 'HR-MMSAY-2024-211707',
            'totalPropertyCost' => '₹ 1,00,000',
            'amountPaid' => '₹ 77,776',
            'outstandingBalance' => '₹ 22,224',
            'nextInstallmentDue' => '10 Jul 2026',
            'nextInstallmentAmount' => '₹ 2,222',
            'paymentProgress' => 78,
            'paymentHistory' => [
                [
                    'transaction_id' => 'TXN20260415001',
                    'date' => '15 Apr 2026',
                    'amount' => '₹ 2,222',
                    'mode' => 'UPI',
                    'status' => 'Processing',
                ],
                [
                    'transaction_id' => 'TXN20260310002',
                    'date' => '10 Mar 2026',
                    'amount' => '₹ 2,222',
                    'mode' => 'Net Banking',
                    'status' => 'Pending',
                ],
                [
                    'transaction_id' => 'TXN20260210003',
                    'date' => '10 Feb 2026',
                    'amount' => '₹ 2,222',
                    'mode' => 'Debit Card',
                    'status' => 'Processing',
                ],
            ],
        ]);
    }

    public function payForm(): View|RedirectResponse
    {
        $user = Auth::user();
        $purchaser = $this->findPurchaserForUser($user);
        $context = $this->resolveCitizenPaymentContext($purchaser);

        if (!$purchaser || !$context['auction']) {
            return redirect()->route('citizen.payment-status')
                ->with('error', 'No active allotted property found for payment.');
        }

        if (!$this->isInMmsayEligibleTable($purchaser)) {
            return redirect()->route('citizen.payment-status')
                ->with('error', 'You are not eligible to make online payment.');
        }

        if ($context['maxAllowedAmount'] <= 0) {
            return redirect()->route('citizen.payment-status')
                ->with('warning', 'You have already completed the maximum allowed payment of ₹1,00,000.');
        }

        if ($context['flatCost'] > 0 && $context['outstanding'] <= 0) {
            return redirect()->route('citizen.payment-status')
                ->with('warning', 'Your property payment is already complete.');
        }

        if ($context['amountToPay'] <= 0) {
            return redirect()->route('citizen.payment-status')
                ->with('warning', 'No payable installment balance is currently due.');
        }

        if ($pendingTx = $this->findPendingTransactionForAsset($user->id, (int) $context['auction']->AssetId)) {
            return $this->pendingTransactionRedirectResponse($pendingTx);
        }

        $submittedAt = $purchaser->CreateDate ? Carbon::parse($purchaser->CreateDate) : null;
        $applicationNo = $purchaser->ApplicationNo;
        $applicationId = $applicationNo
            ? 'HR-MMSAY-'.($submittedAt?->format('Y') ?? now()->format('Y')).'-'.$applicationNo
            : ($purchaser->PPPId ?? '—');

        $displayEmail = !empty($user->email)
            ? $user->email
            : (!empty($user->mobile) ? ($user->mobile . '@hfa.haryana.gov.in') : 'citizen.hfa@haryana.gov.in');

        return view('payment.pay', [
            'pageTitle' => 'Secure Payment',
            'displayName' => $user->name ?? 'Citizen',
            'applicationId' => $applicationId,
            'applicantName' => $purchaser->PrivatePurchaserName ?? ($user->name ?? 'Citizen'),
            'plotNumber' => $purchaser->Flat_Id ?? '—',
            'mobile' => $user->mobile ?? ($purchaser->MobileNo ?? '—'),
            'email' => $displayEmail,
            'amountToPay' => number_format($context['amountToPay'], 2, '.', ''),
            'amountRaw' => number_format($context['amountToPay'], 2, '.', ''),
            'minAmountToPay' => $context['minAmountToPay'],
            'merchantOrderId' => 'MMSAY-ORD-'.now()->format('YmdHis'),
            'assetId' => $context['auction']->AssetId,
            'isLastInstallment' => $context['isLastInstallment'],
            'maxAllowedAmount' => $context['maxAllowedAmount'],
        ]);
    }

    public function paySubmit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'asset_id' => 'required|integer|gt:0',
            'amount_raw' => 'required|numeric|gt:0',
        ]);

        $user = Auth::user();
        $purchaser = $this->findPurchaserForUser($user);
        $assetId = (int) $validated['asset_id'];
        $amountRaw = (float) $validated['amount_raw'];

        $context = $this->resolveCitizenPaymentContext($purchaser, $assetId);
        if (!$purchaser || !$context['auction']) {
            return redirect()->route('citizen.payment-status')
                ->with('error', 'Invalid property or no active allotment found.');
        }

        if (!$this->isInMmsayEligibleTable($purchaser)) {
            return redirect()->route('citizen.payment-status')
                ->with('error', 'You are not eligible to make online payment.');
        }

        $maxAllowedAmount = $context['maxAllowedAmount'];
        if ($maxAllowedAmount <= 0) {
            return redirect()->route('citizen.payment-status')
                ->with('error', 'You have already reached the ₹1,00,000 maximum payment limit.');
        }

        if ($context['flatCost'] > 0 && $context['outstanding'] <= 0) {
            return redirect()->route('citizen.payment-status')
                ->with('warning', 'Your property payment is already complete.');
        }

        $minAmountToPay = $context['minAmountToPay'];
        if ($context['isLastInstallment']) {
            $amountRaw = $maxAllowedAmount;
        } else {
            if (round($amountRaw, 2) < round($minAmountToPay, 2)) {
                return redirect()->back()
                    ->with('error', 'Payment amount cannot be less than the minimum required installment of ₹' . number_format($minAmountToPay, 2));
            }
            if (round($amountRaw, 2) > round($maxAllowedAmount, 2)) {
                return redirect()->back()
                    ->with('error', 'Payment amount cannot exceed the ₹1,00,000 total limit. Maximum allowed amount is ₹' . number_format($maxAllowedAmount, 2));
            }
        }

        if ($amountRaw <= 0) {
            return redirect()->back()->with('error', 'Payment amount must be greater than zero.');
        }

        $phiConfig = $this->resolvePhiCommerceConfig();
        if ($phiConfig['mid'] === '' || $phiConfig['secret_key'] === '' || $phiConfig['url'] === '') {
            Log::error('PhiCommerce payment initiation blocked: missing gateway configuration', [
                'env' => app()->environment(),
                'has_mid' => $phiConfig['mid'] !== '',
                'has_secret' => $phiConfig['secret_key'] !== '',
                'has_url' => $phiConfig['url'] !== '',
            ]);
            return redirect()->back()->with('error', 'Payment gateway is not configured for this environment. Please contact support.');
        }

        // Block new payment initiation whenever a PENDING transaction exists for this user & asset;
        // citizen must verify it first so bank confirms FAIL/REJ before initiating another payment.
        if ($pendingTx = $this->findPendingTransactionForAsset($user->id, $assetId)) {
            return $this->pendingTransactionRedirectResponse($pendingTx);
        }

        $amount = number_format((float)$amountRaw, 2, '.', '');
        
        // PhiCommerce requirement: strictly alphanumeric, max 20 characters
        $merchantTxnNo = 'MSY' . now()->format('ymdHis') . sprintf('%05d', random_int(0, 99999));
        $currencyCode = '356'; // INR
        $payType = '0';
        // Customer details with smart fallbacks (does not modify database records)
        $customerEmailID = !empty($user->email) ? $user->email : (!empty($user->mobile) ? ($user->mobile . '@hfa.haryana.gov.in') : 'citizen.hfa@haryana.gov.in');
        $transactionType = 'SALE';
        $returnURL = route('citizen.payment.callback');
        $txnDate = now()->format('YmdHis');
        $rawMobile = !empty($user->mobile) ? $user->mobile : (!empty($purchaser->MobileNo) ? $purchaser->MobileNo : '');
        $digitsMobile = preg_replace('/\D/', '', (string) $rawMobile);
        $customerMobileNo = strlen($digitsMobile) >= 10 ? substr($digitsMobile, -10) : '9999999999';

        // Strip out any non-alphanumeric chars for name and normalize whitespace/length for gateway limits
        $cleanName = trim((string) preg_replace('/\s+/', ' ', (string) preg_replace('/[^A-Za-z0-9 ]/', '', $purchaser->PrivatePurchaserName ?? ($user->name ?? 'Citizen'))));
        $customerName = Str::limit($cleanName ?: 'Citizen', 50, '');
        
        // Context parameters to help preserve state in webhook/callback
        $addlParam1 = (string)$assetId;
        $addlParam2 = (string)$user->id;

        $params = [
            'merchantId' => $phiConfig['mid'],
            'merchantTxnNo' => $merchantTxnNo,
            'amount' => $amount,
            'currencyCode' => $currencyCode,
            'payType' => $payType,
            'customerEmailID' => $customerEmailID,
            'transactionType' => $transactionType,
            'returnURL' => $returnURL,
            'txnDate' => $txnDate,
            'customerMobileNo' => $customerMobileNo,
            'customerName' => $customerName,
            'addlParam1' => $addlParam1,
            'addlParam2' => $addlParam2,
        ];

        // Sort keys case-sensitively (ASCII order)
        ksort($params);

        // Concatenate values
        $hashText = '';
        foreach ($params as $k => $v) {
            if (is_bool($v)) {
                $hashText .= $v ? 'true' : 'false';
            } else {
                $hashText .= (string)$v;
            }
        }

        $secureHash = hash_hmac('sha256', $hashText, $phiConfig['secret_key']);
        
        $params['secureHash'] = $secureHash;

        // Log transaction initiation in DB
        DB::table('payment_transactions')->insert([
            'user_id' => $user->id,
            'asset_id' => $assetId,
            'merchant_txn_no' => $merchantTxnNo,
            'amount' => (float)$amount,
            'status' => 'PENDING',
            'request_payload_dump' => json_encode($params),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Log::info('Initiating Phicommerce Payment request', [
            'url' => $phiConfig['url'],
            'txn' => $merchantTxnNo,
            'asset_id' => $assetId,
            'amount' => $amount,
        ]);

        try {
            $response = Http::timeout(30)->withHeaders([
                'Content-Type' => 'application/json',
                'secureHash' => $secureHash
            ])->post($phiConfig['url'], $params);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['redirectURI']) && isset($data['tranCtx'])) {
                    $separator = str_contains((string) $data['redirectURI'], '?') ? '&' : '?';
                    $redirectUrl = $data['redirectURI'] . $separator . 'tranCtx=' . $data['tranCtx'];
                    return redirect()->away($redirectUrl);
                }
                
                Log::error('Phicommerce response missing redirectURI or tranCtx', ['response' => $data]);
                DB::table('payment_transactions')
                    ->where('merchant_txn_no', $merchantTxnNo)
                    ->update([
                        'status' => 'FAIL',
                        'response_code' => $this->truncateString($data['responseCode'] ?? 'INIT_FAIL', 100),
                        'response_description' => $this->truncateString($data['respDescription'] ?? 'Gateway initiation failed (missing redirect URL)'),
                        'response_payload_dump' => json_encode($data),
                        'updated_at' => now(),
                    ]);
                return redirect()->back()->with('error', 'Unable to initiate payment: ' . ($data['respDescription'] ?? 'Gateway redirection error.'));
            }

            Log::error('Phicommerce initiation API error', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            DB::table('payment_transactions')
                ->where('merchant_txn_no', $merchantTxnNo)
                ->update([
                    'status' => 'FAIL',
                    'response_code' => 'GATEWAY_ERROR_' . $response->status(),
                    'response_description' => $this->truncateString('Payment gateway connection error (' . $response->status() . ')'),
                    'updated_at' => now(),
                ]);
            
            return redirect()->back()->with('error', 'Gateway error. Please try again later.');

        } catch (\Exception $e) {
            Log::error('Phicommerce request exception', ['message' => $e->getMessage()]);
            DB::table('payment_transactions')
                ->where('merchant_txn_no', $merchantTxnNo)
                ->update([
                    'status' => 'FAIL',
                    'response_code' => 'CONNECTION_EXCEPTION',
                    'response_description' => $this->truncateString($e->getMessage()),
                    'updated_at' => now(),
                ]);
            return redirect()->back()->with('error', 'Payment gateway connection failed.');
        }
    }

    public function payCallback(Request $request): RedirectResponse
    {
        Log::info('Phicommerce Payment Callback received', $request->all());

        $responseParams = $request->all();

        if (!$responseParams || !isset($responseParams['secureHash'])) {
            Log::error('Phicommerce callback secureHash missing', ['params' => $responseParams]);
            return redirect()->route('citizen.payment.result', [
                'status' => 'FAIL',
                'message' => 'Invalid callback hash.',
                'txn_id' => $responseParams['txnID'] ?? 'N/A',
                'order_id' => $responseParams['merchantTxnNo'] ?? 'N/A',
                'amount' => '₹ ' . number_format((float)($responseParams['amount'] ?? 0), 2),
                'mode' => $responseParams['paymentMode'] ?? 'N/A',
            ]);
        }

        $verification = $this->verifyPhiCommerceHash($responseParams);
        $cleanParams = $verification['params'];

        if (!$verification['valid']) {
            Log::error('Phicommerce Callback secureHash verification failed', [
                'calculated' => $verification['calculated'],
                'received' => $verification['received'],
                'hashText' => $verification['hashText'],
                'merchantTxnNo' => $cleanParams['merchantTxnNo'] ?? null,
            ]);

            return redirect()->route('citizen.payment.result', [
                'status' => 'FAIL',
                'message' => 'Payment signature verification failed.',
                'txn_id' => $cleanParams['txnID'] ?? 'N/A',
                'order_id' => $cleanParams['merchantTxnNo'] ?? 'N/A',
                'amount' => '₹ ' . number_format((float)($cleanParams['amount'] ?? 0), 2),
                'mode' => $cleanParams['paymentMode'] ?? 'N/A',
            ]);
        }

        $status = strtoupper(trim((string) ($cleanParams['status'] ?? $request->input('status', ''))));
        $responseCode = trim((string) ($cleanParams['responseCode'] ?? ''));
        $outcome = $this->classifyGatewayOutcome($status, $responseCode);
        $isSuccess = $outcome['is_success'];
        $isPendingStatus = $outcome['is_pending'];
        $merchantTxnNo = $cleanParams['merchantTxnNo'] ?? null;

        if ($isSuccess) {
            $result = $this->finalizeSuccessfulTransaction(
                $merchantTxnNo,
                null,
                $cleanParams,
                $request->all()
            );

            if (!$result['ok']) {
                return redirect()->route('citizen.payment.result', [
                    'status' => 'PENDING',
                    'message' => 'Payment was authorized at gateway and is being confirmed. Please verify status in your dashboard shortly.',
                    'txn_id' => $cleanParams['txnID'] ?? 'N/A',
                    'order_id' => $merchantTxnNo ?? 'N/A',
                    'amount' => '₹ ' . number_format((float)($cleanParams['amount'] ?? 0), 2),
                    'mode' => $cleanParams['paymentMode'] ?? 'N/A',
                ]);
            }

            $displayAmount = (float) ($cleanParams['amount'] ?? $result['amount'] ?? 0);

            return redirect()->route('citizen.payment.result', [
                'status' => 'SUCCESS',
                'txn_id' => $cleanParams['txnID'] ?? 'N/A',
                'order_id' => $merchantTxnNo ?? 'N/A',
                'amount' => '₹ ' . number_format($displayAmount, 2),
                'mode' => $cleanParams['paymentMode'] ?? 'N/A',
                'date' => $this->formatGatewayDateTime($cleanParams['paymentDateTime'] ?? null),
            ]);
        }

        if ($isPendingStatus) {
            return redirect()->route('citizen.payment.result', [
                'status' => 'PENDING',
                'message' => $cleanParams['respDescription'] ?? 'Transaction is awaiting confirmation from the bank.',
                'txn_id' => $cleanParams['txnID'] ?? 'N/A',
                'order_id' => $merchantTxnNo ?? 'N/A',
                'amount' => '₹ ' . number_format((float)($cleanParams['amount'] ?? 0), 2),
                'mode' => $cleanParams['paymentMode'] ?? 'N/A',
            ]);
        }

        $nonSuccessStatus = $outcome['non_success_status'];

        $this->markTransactionNonSuccess(
            $merchantTxnNo,
            null,
            $nonSuccessStatus,
            $cleanParams['responseCode'] ?? $nonSuccessStatus,
            $cleanParams['respDescription'] ?? ($nonSuccessStatus === 'REJ' ? 'Transaction Rejected / Timeout' : 'Transaction Failed'),
            $cleanParams,
            $request->all()
        );

        return redirect()->route('citizen.payment.result', [
            'status' => 'FAIL',
            'message' => $cleanParams['respDescription'] ?? ($request->input('respDescription') ?? 'Transaction Failed'),
            'txn_id' => $cleanParams['txnID'] ?? 'N/A',
            'order_id' => $merchantTxnNo ?? 'N/A',
            'amount' => '₹ ' . number_format((float)($cleanParams['amount'] ?? 0), 2),
            'mode' => $cleanParams['paymentMode'] ?? 'N/A',
        ]);
    }

    /**
     * Server-to-Server (S2S) Payment Advice / Webhook API from PhiCommerce
     */
    public function webhook(Request $request)
    {
        Log::info('PhiCommerce Payment Advice / Webhook received', $request->all());

        $responseParams = $request->all();

        if (!$responseParams || !isset($responseParams['secureHash'])) {
            Log::error('PhiCommerce Webhook secureHash missing', ['params' => $responseParams]);
            return response()->json([
                'status' => 'FAIL',
                'message' => 'Missing secureHash'
            ], 400);
        }

        $verification = $this->verifyPhiCommerceHash($responseParams);
        $cleanParams = $verification['params'];

        if (!$verification['valid']) {
            Log::error('PhiCommerce Webhook secureHash verification failed', [
                'calculated' => $verification['calculated'],
                'received' => $verification['received'],
            ]);

            return response()->json([
                'status' => 'FAIL',
                'message' => 'Signature verification failed'
            ], 400);
        }

        $merchantTxnNo = $cleanParams['merchantTxnNo'] ?? null;
        $status = strtoupper(trim((string) ($cleanParams['status'] ?? '')));
        $responseCode = trim((string) ($cleanParams['responseCode'] ?? ''));
        $outcome = $this->classifyGatewayOutcome($status, $responseCode);
        $isSuccess = $outcome['is_success'];
        $isPendingStatus = $outcome['is_pending'];

        if ($isSuccess) {
            $result = $this->finalizeSuccessfulTransaction(
                $merchantTxnNo,
                null,
                $cleanParams,
                $request->all()
            );

            if (!$result['ok']) {
                return response()->json([
                    'status' => 'ERROR',
                    'message' => $result['error'] ?? 'Failed to process payment advice',
                ], 500);
            }

            return response()->json([
                'status' => 'SUCCESS',
                'message' => 'Payment Advice processed successfully'
            ], 200);
        }

        if ($isPendingStatus) {
            return response()->json([
                'status' => 'PENDING',
                'message' => 'Payment Advice acknowledged; transaction remains pending'
            ], 200);
        }

        $finalStatus = $outcome['non_success_status'];
        $defaultDesc = $finalStatus === 'REJ'
            ? 'Transaction Rejected / Timeout (AutoRefund handled by PhiCommerce)'
            : 'Transaction Failed';

        try {
            $this->markTransactionNonSuccess(
                $merchantTxnNo,
                null,
                $finalStatus,
                $cleanParams['responseCode'] ?? $finalStatus,
                $cleanParams['respDescription'] ?? $defaultDesc,
                $cleanParams,
                $request->all(),
                true
            );

            return response()->json([
                'status' => 'SUCCESS',
                'message' => 'Rejection / Timeout status updated successfully'
            ], 200);
        } catch (\Throwable $e) {
            Log::error('Webhook payment rejection processing error', ['error' => $e->getMessage()]);
            return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()], 500);
        }
    }

    public function result(Request $request): View
    {
        $user = Auth::user();
        $purchaser = $user ? $this->findPurchaserForUser($user) : null;
        $submittedAt = $purchaser?->CreateDate ? Carbon::parse($purchaser->CreateDate) : null;
        $applicationNo = $purchaser?->ApplicationNo;
        $applicationId = $applicationNo
            ? 'HR-MMSAY-'.($submittedAt?->format('Y') ?? now()->format('Y')).'-'.$applicationNo
            : ($purchaser?->PPPId ?? '—');
        
        $paymentResult = null;
        if ($request->has('status')) {
            $orderId = $request->query('order_id');
            $requestedStatus = strtoupper(trim((string) $request->query('status')));
            $txRow = ($orderId && $orderId !== 'N/A' && $orderId !== '—')
                ? DB::table('payment_transactions')->where('merchant_txn_no', $orderId)->first()
                : null;

            if ($txRow) {
                $dbStatus = match ($txRow->status) {
                    'SUCCESS' => 'SUCCESS',
                    'PENDING' => 'PENDING',
                    default => 'FAIL',
                };
                $paymentResult = [
                    'status' => $dbStatus,
                    'txn_id' => $txRow->gateway_txn_id ?: ($txRow->payment_id ?: ($request->query('txn_id') ?? 'N/A')),
                    'order_id' => $txRow->merchant_txn_no,
                    'amount' => '₹ ' . number_format((float) $txRow->amount, 2),
                    'mode' => $txRow->payment_mode ?: ($request->query('mode') ?? 'Online'),
                    'message' => $dbStatus === 'SUCCESS'
                        ? null
                        : ($txRow->response_description ?: $request->query('message')),
                    'date' => $request->query('date') ?: ($txRow->updated_at ? Carbon::parse($txRow->updated_at)->format('d M Y H:i:s') : null),
                    'applicant' => $purchaser?->PrivatePurchaserName ?? ($user?->name ?? 'Citizen'),
                ];
            } else {
                // Never display a spoofable SUCCESS result without a verified SUCCESS record in payment_transactions
                $safeStatus = $requestedStatus === 'SUCCESS' ? 'FAIL' : $requestedStatus;
                $safeMessage = $requestedStatus === 'SUCCESS'
                    ? 'Unable to verify transaction record. Please check your dashboard.'
                    : $request->query('message');

                $paymentResult = [
                    'status' => $safeStatus,
                    'txn_id' => $request->query('txn_id'),
                    'order_id' => $orderId,
                    'amount' => $request->query('amount'),
                    'mode' => $request->query('mode'),
                    'message' => $safeMessage,
                    'date' => $request->query('date'),
                    'applicant' => $purchaser?->PrivatePurchaserName ?? ($user?->name ?? 'Citizen'),
                ];
            }
        } else {
            $paymentResult = session('payment_result');
        }

        if (!$paymentResult) {
            $paymentResult = [
                'status' => 'FAIL',
                'txn_id' => '—',
                'order_id' => '—',
                'amount' => '₹ 0.00',
                'mode' => 'Online',
                'message' => 'No active payment transaction found.',
                'applicant' => $purchaser?->PrivatePurchaserName ?? ($user?->name ?? 'Citizen'),
            ];
        }

        return view('payment.result', [
            'pageTitle' => 'Payment Status Details',
            'displayName' => $user?->name ?? 'Citizen',
            'applicationId' => $applicationId,
            'payment' => $paymentResult,
        ]);
    }

    public function reconcile($id): RedirectResponse
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $tx = DB::table('payment_transactions')
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$tx) {
            return redirect()->back()->with('error', 'Transaction not found.');
        }

        if ($tx->status === 'SUCCESS') {
            return redirect()->back()->with('info', 'This transaction is already verified and marked as SUCCESS.');
        }

        if (in_array($tx->response_code, ['CAP_EXCEEDED', 'AMOUNT_MISMATCH'], true)) {
            return redirect()->back()->with('error', 'This transaction is flagged for manual review and cannot be re-verified automatically.');
        }

        // Backend Validation: Allow verification after 20 minutes of initiation for all non-SUCCESS statuses in all environments.
        $isUatOrStaging = $this->isUatOrStagingMode();

        $createdAt = $tx->created_at ? Carbon::parse($tx->created_at) : null;
        if ($createdAt) {
            $canVerifyAt = $createdAt->copy()->addMinutes(20);
            if (now()->lessThan($canVerifyAt)) {
                $remTotalSeconds = max(0, (int) now()->diffInSeconds($canVerifyAt, false));
                $remMins = (int) floor($remTotalSeconds / 60);
                $remSecs = (int) ($remTotalSeconds % 60);
                $remTimeStr = $remMins > 0 ? "{$remMins}min {$remSecs}sec" : "{$remSecs}sec";

                return redirect()->back()->with(
                    'warning',
                    "पेमेंट स्टेटस भुगतान प्रयास के 20 minutes बाद ही Verify / Refresh किया जा सकता है। कृपया {$canVerifyAt->format('d M Y, h:i:s A')} के बाद ({$remTimeStr} शेष) पुनः प्रयास करें।"
                );
            }
        }

        $outcome = $this->reconcilePendingTransaction($tx, $isUatOrStaging);

        return redirect()->back()->with($outcome['flash_type'], $outcome['message']);
    }

    /**
     * Reconcile a single PENDING payment transaction against PhiCommerce Status Check API.
     *
     * @return array{flash_type: string, message: string, status: string}
     */
    public function reconcilePendingTransaction(object $tx, bool $isUatOrStaging): array
    {
        $phiConfig = $this->resolvePhiCommerceConfig();
        $commandUrl = $this->resolvePhiCommerceCommandUrl();
        $mid = $phiConfig['mid'];
        $secretKey = $phiConfig['secret_key'];

        if ($mid === '' || $secretKey === '' || $commandUrl === '') {
            Log::error('PhiCommerce status check skipped: missing gateway configuration', [
                'txn_id' => $tx->id,
                'merchant_txn_no' => $tx->merchant_txn_no,
            ]);

            return [
                'flash_type' => 'error',
                'message' => 'Payment gateway status check is not configured for this environment.',
                'status' => 'PENDING',
            ];
        }

        $amountStr = number_format((float)$tx->amount, 2, '.', '');

        $params = [
            'amount' => $amountStr,
            'merchantID' => $mid,
            'merchantTxnNo' => $tx->merchant_txn_no,
            'originalTxnNo' => $tx->merchant_txn_no,
            'transactionType' => 'STATUS',
        ];

        // Sort keys case-sensitively (ASCII order)
        ksort($params);

        // Concatenate values
        $hashText = implode('', $params);
        $secureHash = hash_hmac('sha256', $hashText, $secretKey);

        $params['secureHash'] = $secureHash;

        Log::info('Reconciling payment transaction via Status Check API', [
            'txn_id' => $tx->id,
            'merchant_txn_no' => $tx->merchant_txn_no,
            'amount' => $amountStr,
        ]);

        try {
            $response = Http::timeout(30)->asForm()->post($commandUrl, $params);

            if ($response->successful()) {
                $data = $response->json() ?? [];
                Log::info('Phicommerce Status Check API response received', ['response' => $data]);

                $responseCode = strtoupper(trim((string) ($data['responseCode'] ?? '')));
                $txnStatus = strtoupper(trim((string) ($data['txnStatus'] ?? '')));
                $txnResponseCode = strtoupper(trim((string) ($data['txnResponseCode'] ?? '')));
                $respDescription = $data['respDescription'] ?? '';
                $txnRespDescription = $data['txnRespDescription'] ?? '';

                if ($responseCode === 'P0039') {
                    $this->markTransactionNonSuccess(
                        $tx->merchant_txn_no,
                        $tx->id,
                        'FAIL',
                        'P0039',
                        $respDescription ?: 'Transaction was not initiated with the gateway.',
                        $data,
                        $data
                    );

                    return [
                        'flash_type' => 'error',
                        'message' => 'Transaction was not initiated with the gateway and has been marked as failed.',
                        'status' => 'FAIL',
                    ];
                }

                if (
                    in_array($responseCode, ['P0020'], true)
                    || in_array($txnResponseCode, ['039', 'P0020'], true)
                    || in_array($txnStatus, ['REJ', 'FAIL', 'FAILED', 'ERR', 'CANCELLED', 'REF', 'REFUND', 'AUTOREFUND'], true)
                ) {
                    $finalStatus = ($txnStatus === 'REJ' || $txnResponseCode === '039') ? 'REJ' : 'FAIL';
                    $this->markTransactionNonSuccess(
                        $tx->merchant_txn_no,
                        $tx->id,
                        $finalStatus,
                        $txnResponseCode ?: ($responseCode ?: $finalStatus),
                        $txnRespDescription ?: ($respDescription ?: 'Transaction Cancelled/Rejected'),
                        $data,
                        $data
                    );

                    return [
                        'flash_type' => 'error',
                        'message' => 'Payment check completed. The transaction was cancelled or rejected by the gateway.',
                        'status' => $finalStatus,
                    ];
                }

                // For Status Check API: responseCode 000/0000 only confirms the API request succeeded;
                // txnResponseCode 000/0000 (or txnStatus=SUC with 000/0000) confirms actual transaction success.
                $isTxnSuccessCode = in_array($txnResponseCode, ['000', '0000'], true);
                $isApiSuccessCode = in_array($responseCode, ['000', '0000'], true);
                $isStatusCheckSuccess = ($txnStatus === 'SUC' && ($isTxnSuccessCode || ($txnResponseCode === '' && $isApiSuccessCode)))
                    || ($txnStatus === '' && $isTxnSuccessCode);

                if ($isStatusCheckSuccess) {
                    $resolvedAmount = (isset($data['amount']) && is_numeric($data['amount']) && (float) $data['amount'] > 0)
                        ? $data['amount']
                        : $tx->amount;

                    $normalizedParams = [
                        'merchantTxnNo' => $tx->merchant_txn_no,
                        'amount' => $resolvedAmount,
                        'txnID' => $data['txnID'] ?? null,
                        'paymentID' => $data['paymentID'] ?? null,
                        'paymentMode' => $data['paymentMode'] ?? null,
                        'responseCode' => $txnResponseCode ?: ($responseCode ?: '0000'),
                        'respDescription' => $txnRespDescription ?: 'Transaction successful',
                    ];

                    $result = $this->finalizeSuccessfulTransaction(
                        $tx->merchant_txn_no,
                        $tx->id,
                        $normalizedParams,
                        $data
                    );

                    if (!$result['ok']) {
                        return [
                            'flash_type' => 'error',
                            'message' => 'Error generating cash receipt.',
                            'status' => 'PENDING',
                        ];
                    }

                    return [
                        'flash_type' => 'success',
                        'message' => 'Success! Transaction status resolved, and cash receipt has been generated.',
                        'status' => 'SUCCESS',
                    ];
                }

                // If still pending (P0030 / R1000 / Awaiting user action / REQ)
                $isGatewayPending = $responseCode === ''
                    || in_array($responseCode, ['P0030', 'R1000'], true)
                    || in_array($txnResponseCode, ['P0030', 'R1000'], true)
                    || in_array($txnStatus, ['REQ', 'INI', 'PND', 'PENDING'], true)
                    || ($isApiSuccessCode && $txnResponseCode === '' && $txnStatus === '');

                if (!$isGatewayPending) {
                    Log::warning('Phicommerce status check returned unexpected non-terminal response code', [
                        'merchant_txn_no' => $tx->merchant_txn_no,
                        'responseCode' => $responseCode,
                        'txnStatus' => $txnStatus,
                        'respDescription' => $respDescription,
                    ]);

                    return [
                        'flash_type' => 'warning',
                        'message' => 'Gateway verification returned an unexpected status (' . $responseCode . '). Please try again later.',
                        'status' => 'PENDING',
                    ];
                }

                $createdAt = $tx->created_at ? Carbon::parse($tx->created_at) : null;
                $failEligibleAt = $createdAt ? $createdAt->copy()->addMinutes(20) : null;
                $isOldEnoughToFail = !$failEligibleAt || now()->greaterThanOrEqualTo($failEligibleAt);

                if ($isOldEnoughToFail) {
                    $this->markTransactionNonSuccess(
                        $tx->merchant_txn_no,
                        $tx->id,
                        'FAIL',
                        $txnResponseCode ?: ($responseCode ?: 'INCOMPLETE'),
                        $txnRespDescription ?: ($respDescription ?: 'Payment was not completed within the allowed time limit.'),
                        $data,
                        $data
                    );

                    return [
                        'flash_type' => 'error',
                        'message' => 'Payment was not completed. This transaction has been marked as failed. You can now initiate a new payment.',
                        'status' => 'FAIL',
                    ];
                }

                $remWaitSecs = max(1, (int) now()->diffInSeconds($failEligibleAt, false));

                return [
                    'flash_type' => 'warning',
                    'message' => "This transaction is still awaiting action from the user or bank. If you did not complete the payment, please try verifying again after {$remWaitSecs} seconds.",
                    'status' => 'PENDING',
                ];
            }

            Log::error('Phicommerce status check API failed response', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [
                'flash_type' => 'error',
                'message' => 'Gateway status check server returned an error.',
                'status' => 'PENDING',
            ];
        } catch (\Throwable $e) {
            Log::error('Phicommerce reconcile API check exception', ['message' => $e->getMessage()]);

            return [
                'flash_type' => 'error',
                'message' => 'Connection to gateway failed.',
                'status' => 'PENDING',
            ];
        }
    }

    /**
     * Classify PhiCommerce callback/webhook status safely so non-SUC statuses
     * (REJ, FAIL, REQ) are never promoted to SUCCESS by responseCode=000/0000 alone.
     * For browser redirects and webhooks:
     * - responseCode 000/0000 (or status=SUC) indicates transaction success.
     * - responseCode R1000/P0030 (or status=REQ/INI/PENDING/PND) indicates pending.
     *
     * @return array{is_success: bool, is_pending: bool, non_success_status: string}
     */
    private function classifyGatewayOutcome(string $status, string $responseCode): array
    {
        $status = strtoupper(trim($status));
        $responseCode = strtoupper(trim($responseCode));

        $isSuccessCode = in_array($responseCode, ['000', '0000'], true);
        $isPendingCode = in_array($responseCode, ['P0030', 'R1000'], true);
        $isExplicitFailureStatus = in_array($status, ['REJ', 'FAIL', 'FAILED', 'ERR', 'CANCELLED', 'REF', 'REFUND', 'AUTOREFUND'], true);

        $isSuccess = ($status === 'SUC') || ($status === '' && $isSuccessCode);

        $isPending = !$isSuccess && !$isExplicitFailureStatus && (
            in_array($status, ['REQ', 'INI', 'PENDING', 'PND'], true)
            || $isPendingCode
        );

        $nonSuccessStatus = ($status === 'REJ' || $responseCode === '039') ? 'REJ' : 'FAIL';

        return [
            'is_success' => $isSuccess,
            'is_pending' => $isPending,
            'non_success_status' => $nonSuccessStatus,
        ];
    }

    /**
     * Resolve PhiCommerce credentials & endpoints.
     * In local/testing environments, falls back to UAT defaults for automated tests;
     * in staging/production, requires explicit configuration.
     *
     * @return array{mid: string, secret_key: string, url: string, command_url: string}
     */
    private function resolvePhiCommerceConfig(): array
    {
        $allowUatFallback = app()->environment('local', 'testing');

        $mid = trim((string) config('services.phicommerce.mid', ''));
        $secretKey = trim((string) config('services.phicommerce.secret_key', ''));
        $url = trim((string) config('services.phicommerce.url', ''));
        $commandUrl = trim((string) config('services.phicommerce.command_url', ''));

        if ($allowUatFallback) {
            if ($mid === '') {
                $mid = 'T_88882';
            }
            if ($secretKey === '') {
                $secretKey = 'abc';
            }
            if ($url === '') {
                $url = 'https://uat.stage.phicommerce.com/pg/api/v2/initiateSale';
            }
            if ($commandUrl === '') {
                $commandUrl = 'https://uat.stage.phicommerce.com/pg/api/command';
            }
        }

        return [
            'mid' => $mid,
            'secret_key' => $secretKey,
            'url' => $url,
            'command_url' => $commandUrl,
        ];
    }

    private function isUatOrStagingMode(): bool
    {
        $cfg = $this->resolvePhiCommerceConfig();

        return app()->environment('local', 'staging')
            || str_contains($cfg['url'], 'uat')
            || str_contains($cfg['url'], 'stage');
    }

    /**
     * Resolve PhiCommerce Command (Status Check) URL safely across UAT and Production.
     */
    private function resolvePhiCommerceCommandUrl(): string
    {
        $cfg = $this->resolvePhiCommerceConfig();
        $commandUrl = $cfg['command_url'];
        $initiateUrl = $cfg['url'];

        if ($commandUrl !== '' && !str_contains($commandUrl, 'uat') && !str_contains($commandUrl, 'stage')) {
            return $commandUrl;
        }

        if ($initiateUrl !== '' && !str_contains($initiateUrl, 'uat') && !str_contains($initiateUrl, 'stage')) {
            $parts = parse_url($initiateUrl);
            if (!empty($parts['scheme']) && !empty($parts['host'])) {
                $port = !empty($parts['port']) ? ':' . $parts['port'] : '';
                return $parts['scheme'] . '://' . $parts['host'] . $port . '/pg/api/command';
            }
        }

        return $commandUrl;
    }

    private function findPendingTransactionForAsset(int $userId, int $assetId): ?object
    {
        return DB::table('payment_transactions')
            ->where('user_id', $userId)
            ->where('asset_id', $assetId)
            ->where('status', 'PENDING')
            ->orderByDesc('created_at')
            ->first();
    }

    private function pendingTransactionRedirectResponse(object $pendingTx): RedirectResponse
    {
        $amountFormatted = number_format((float) $pendingTx->amount, 2);

        return redirect()->route('citizen.payment-status')
            ->with('warning_title', 'Pending Payment Verification Required')
            ->with(
                'warning',
                "आपका पिछला भुगतान ({$pendingTx->merchant_txn_no}, ₹{$amountFormatted}) अभी PENDING है। कृपया पहले नीचे Online Transaction Logs में Verify बटन दबाकर बैंक से स्टेटस कन्फर्म करें — पेमेंट फेल/रिजेक्ट होने के बाद ही नया भुगतान किया जा सकेगा। (Please verify your pending payment first; a new payment is allowed only after the bank confirms it failed/rejected.)"
            );
    }

    /**
     * Check whether the purchaser's application number exists in mmsay_eligible_beneficiaries.
     */
    private function isInMmsayEligibleTable(?object $purchaser): bool
    {
        $applicationNo = trim((string) ($purchaser?->ApplicationNo ?? ''));
        if ($applicationNo === '') {
            return false;
        }

        return DB::table('mmsay_eligible_beneficiaries')
            ->where('application_number', $applicationNo)
            ->exists();
    }

    /**
     * Resolve purchaser's active allotment and payment limits for payForm and paySubmit.
     */
    private function resolveCitizenPaymentContext(?object $purchaser, ?int $assetId = null): array
    {
        $auction = null;
        $flatCost = 0.0;
        $outstanding = 0.0;
        $totalPaid = 0.0;
        $maxAllowedAmount = 0.0;
        $minAmountToPay = 0.0;
        $amountToPay = 0.0;
        $isLastInstallment = false;

        if ($purchaser) {
            $query = DB::table('property_auction_detail as pad')
                ->where('pad.PurchaserID', $purchaser->PrivatePurchaserId)
                ->where('pad.IsDeleted', 0)
                ->where('pad.IsActive', 1);

            if ($assetId !== null) {
                $query->where('pad.AssetId', $assetId);
            } else {
                $query->orderByDesc('pad.CreatedDate');
            }

            $auction = $query->first();
        }

        if ($auction) {
            $flatCost = (float) $auction->FlatCost;
            $paymentDetails = $this->getPaymentDetails(
                $auction->AssetId,
                $flatCost,
                (float) ($auction->ReceivedAmount ?? 0)
            );
            $paymentSummary = $this->resolvePaymentSummary(
                $flatCost,
                (float) ($auction->ReceivedAmount ?? 0),
                (float) ($auction->BalanceAmount ?? 0),
                $paymentDetails
            );

            $totalPaid = (float) $paymentSummary['totalPaid'];
            $outstanding = (float) ($paymentSummary['outstanding'] ?? 0.0);
            $schemeCapRemaining = max(0.0, round(100000.00 - $totalPaid, 2));
            $maxAllowedAmount = $flatCost > 0
                ? max(0.0, round(min($schemeCapRemaining, $outstanding), 2))
                : $schemeCapRemaining;

            $firstUnpaid = collect($paymentDetails['installments'])->first(function ($inst) {
                return in_array($inst->status, ['overdue', 'partial', 'upcoming']);
            });

            $lastInstNumber = (int) (collect($paymentDetails['installments'])->max('installment_number') ?? 0);
            $firstUnpaidInstNumber = $firstUnpaid ? (int) $firstUnpaid->installment_number : null;
            $isLastInstallment = ($lastInstNumber > 0 && $firstUnpaidInstNumber === $lastInstNumber);

            if ($maxAllowedAmount > 0) {
                if ($isLastInstallment) {
                    $amountToPay = $maxAllowedAmount;
                    $minAmountToPay = $maxAllowedAmount;
                } else {
                    $floor = $maxAllowedAmount >= 1.0 ? 1.0 : $maxAllowedAmount;
                    if ($flatCost > 0 && $outstanding <= 0) {
                        $amountToPay = 0.0;
                        $minAmountToPay = 0.0;
                    } elseif ($firstUnpaid) {
                        $rawDue = (isset($firstUnpaid->remaining_due) && $firstUnpaid->remaining_due > 0)
                            ? (float) $firstUnpaid->remaining_due
                            : (float) $firstUnpaid->total_due;
                        $amountToPay = max($floor, round(min($rawDue, $maxAllowedAmount), 2));
                        $minAmountToPay = $amountToPay;
                    } else {
                        // No installment schedule (or all scheduled rows paid while balance remains): allow flexible payment from ₹1 up to maxAllowedAmount
                        $amountToPay = max($floor, round(min(2222.00, $maxAllowedAmount), 2));
                        $minAmountToPay = $floor;
                    }
                }

                // TEMPORARY FOR LIVE TESTING: allow minimum ₹10.00 payment (remove/comment out this block after testing to restore original logic)
                if (!($flatCost > 0 && $outstanding <= 0)) {
                    $isLastInstallment = false;
                    $minAmountToPay = min(10.00, $maxAllowedAmount);
                    $amountToPay = $minAmountToPay;
                }
            }
        }

        return [
            'auction' => $auction,
            'flatCost' => $flatCost,
            'totalPaid' => $totalPaid,
            'outstanding' => $outstanding,
            'maxAllowedAmount' => $maxAllowedAmount,
            'minAmountToPay' => $minAmountToPay,
            'amountToPay' => $amountToPay,
            'isLastInstallment' => $isLastInstallment,
        ];
    }

    /**
     * Verify PhiCommerce HMAC-SHA256 signature on incoming callback/webhook payloads.
     *
     * @return array{valid: bool, params: array, calculated: string, received: mixed, hashText: string}
     */
    private function verifyPhiCommerceHash(array $responseParams): array
    {
        $receivedHash = $responseParams['secureHash'] ?? '';
        unset($responseParams['secureHash']);

        ksort($responseParams);

        $hashText = '';
        foreach ($responseParams as $v) {
            if (is_bool($v)) {
                $hashText .= $v ? 'true' : 'false';
            } elseif (is_scalar($v)) {
                $hashText .= (string) $v;
            }
        }

        $phiConfig = $this->resolvePhiCommerceConfig();
        $secretKey = $phiConfig['secret_key'];
        if ($secretKey === '') {
            Log::error('PhiCommerce hash verification rejected: missing secret key');
            return [
                'valid' => false,
                'params' => $responseParams,
                'calculated' => '',
                'received' => $receivedHash,
                'hashText' => $hashText,
            ];
        }

        $calculatedHash = hash_hmac('sha256', $hashText, $secretKey);

        return [
            'valid' => hash_equals(strtolower($calculatedHash), strtolower((string) $receivedHash)),
            'params' => $responseParams,
            'calculated' => $calculatedHash,
            'received' => $receivedHash,
            'hashText' => $hashText,
        ];
    }

    /**
     * Acquire MySQL advisory lock around non-AUTO_INCREMENT cash_receipt_details inserts
     * so concurrent payments from different citizens cannot generate duplicate primary keys.
     */
    private function withCashReceiptLock(callable $callback): mixed
    {
        $driver = DB::connection()->getDriverName();
        if (! in_array($driver, ['mysql', 'mariadb'], true)) {
            return $callback();
        }

        $lockName = 'hfa_cash_receipt_insert_lock';
        $acquired = false;

        try {
            $row = DB::selectOne('SELECT GET_LOCK(?, 10) AS lock_acquired', [$lockName]);
            $acquired = (int) ($row->lock_acquired ?? 0) === 1;

            if (! $acquired) {
                throw new \RuntimeException('Unable to acquire cash receipt lock; please retry.');
            }

            return $callback();
        } finally {
            if ($acquired) {
                try {
                    DB::selectOne('SELECT RELEASE_LOCK(?)', [$lockName]);
                } catch (\Throwable $e) {
                    Log::warning('Failed to release cash receipt advisory lock', ['error' => $e->getMessage()]);
                }
            }
        }
    }

    /**
     * Atomically mark a verified payment SUCCESS, create cash_receipt_details once, and update ledger.
     *
     * @return array{ok: bool, amount: float, error?: string}
     */
    private function finalizeSuccessfulTransaction(
        ?string $merchantTxnNo,
        ?int $txId,
        array $params,
        array $rawPayload
    ): array {
        try {
            return $this->withCashReceiptLock(function () use ($merchantTxnNo, $txId, $params, $rawPayload) {
                DB::beginTransaction();
                try {
                    $txLog = null;
                    if ($txId) {
                        $txLog = DB::table('payment_transactions')
                            ->where('id', $txId)
                            ->lockForUpdate()
                            ->first();
                    } elseif ($merchantTxnNo) {
                        $txLog = DB::table('payment_transactions')
                            ->where('merchant_txn_no', $merchantTxnNo)
                            ->lockForUpdate()
                            ->first();
                    }

                    $alreadySuccess = ($txLog && $txLog->status === 'SUCCESS');
                    $rawParamAmount = $params['amount'] ?? null;
                    $paidAmount = (is_numeric($rawParamAmount) && (float) $rawParamAmount > 0)
                        ? (float) $rawParamAmount
                        : (float) ($txLog->amount ?? 0);

                    $gatewayTxnId = $this->truncateString($this->firstNonEmptyString([$params['txnID'] ?? null]), 250);
                    $paymentId = $this->truncateString($this->firstNonEmptyString([$params['paymentID'] ?? null]), 250);
                    $paymentMode = $this->truncateString($this->firstNonEmptyString([$params['paymentMode'] ?? null]), 100);
                    $respCode = $this->truncateString($this->firstNonEmptyString([$params['responseCode'] ?? null]) ?? '0000', 100);
                    $respDesc = $this->truncateString($this->firstNonEmptyString([$params['respDescription'] ?? null]) ?? 'Success');

                    if (!$txLog) {
                        Log::warning('Gateway success payload received for unknown transaction record', [
                            'merchantTxnNo' => $merchantTxnNo,
                            'txId' => $txId,
                            'amount' => $paidAmount,
                        ]);
                    } elseif (!$alreadySuccess && abs($paidAmount - (float) $txLog->amount) > 0.01) {
                        Log::critical('Payment amount mismatch between initiated transaction and gateway payload', [
                            'merchantTxnNo' => $merchantTxnNo,
                            'txId' => $txId,
                            'initiated_amount' => (float) $txLog->amount,
                            'gateway_amount' => $paidAmount,
                        ]);

                        DB::table('payment_transactions')
                            ->where('id', $txLog->id)
                            ->update([
                                'status' => 'FAIL',
                                'gateway_txn_id' => $gatewayTxnId,
                                'payment_id' => $paymentId,
                                'payment_mode' => $paymentMode,
                                'response_code' => 'AMOUNT_MISMATCH',
                                'response_description' => $this->truncateString("Gateway amount ({$paidAmount}) does not match initiated amount ({$txLog->amount})."),
                                'response_payload_dump' => json_encode($rawPayload),
                                'updated_at' => now(),
                            ]);

                        DB::commit();
                        return ['ok' => false, 'amount' => 0.0, 'error' => 'Payment amount mismatch detected.'];
                    }

                    if (!$alreadySuccess) {
                        $assetId = (int) ($params['addlParam1'] ?? 0) ?: (int) ($txLog->asset_id ?? 0);
                        $userId = (int) ($params['addlParam2'] ?? 0) ?: (int) ($txLog->user_id ?? 0);

                        // Synthetic S2S advice pings (without prior transaction row or assetId) should still acknowledge 200 OK
                        if (!$txLog && $assetId <= 0) {
                            DB::commit();
                            return ['ok' => true, 'amount' => $paidAmount];
                        }

                        if ($assetId <= 0 || $paidAmount <= 0) {
                            DB::rollBack();
                            Log::error('Cannot finalize payment without valid asset_id and positive amount', [
                                'merchantTxnNo' => $merchantTxnNo,
                                'txId' => $txId,
                                'asset_id' => $assetId,
                                'paid_amount' => $paidAmount,
                            ]);
                            return ['ok' => false, 'amount' => 0.0, 'error' => 'Invalid asset or payment amount.'];
                        }

                        $receiptNo = $this->firstNonEmptyString([
                            $this->truncateString($this->firstNonEmptyString([$params['paymentID'] ?? null]), 250),
                            $this->truncateString($this->firstNonEmptyString([$params['txnID'] ?? null]), 250),
                            $merchantTxnNo,
                        ]) ?? ('TXN-' . ($txId ?? uniqid()));
                        if (strlen($receiptNo) > 50) {
                            $receiptNo = substr($receiptNo, 0, 50);
                        }
                        $existingReceipt = DB::table('cash_receipt_details')
                            ->where('receipt_number', $receiptNo)
                            ->lockForUpdate()
                            ->first();

                        $property = null;
                        if (!$existingReceipt) {
                            $property = DB::table('property_registration')
                                ->where('AssetId', $assetId)
                                ->first();

                            if (!$property) {
                                DB::rollBack();
                                Log::error('Property registration not found while creating cash receipt', [
                                    'asset_id' => $assetId,
                                    'merchant_txn_no' => $merchantTxnNo,
                                    'receipt_no' => $receiptNo,
                                ]);
                                return ['ok' => false, 'amount' => 0.0, 'error' => 'Property registration not found for asset.'];
                            }

                            // Re-verify remaining cap under lock so concurrent payments cannot cause overpayment
                            $auction = DB::table('property_auction_detail')
                                ->where('AssetId', $assetId)
                                ->where('IsDeleted', 0)
                                ->where('IsActive', 1)
                                ->orderByDesc('CreatedDate')
                                ->first();

                            if ($auction) {
                                $initialReceived = (float) ($auction->ReceivedAmount ?? 0);
                                $existingReceiptsTotal = (float) DB::table('cash_receipt_details')
                                    ->where('asset_number', $assetId)
                                    ->where('IsDeleted', 0)
                                    ->where('IsActive', 1)
                                    ->sum('total_paid_amount');
                                $alreadyPaidTotal = $initialReceived + $existingReceiptsTotal;
                                $schemeCapRemaining = max(0.0, round(100000.00 - $alreadyPaidTotal, 2));
                                $flatCost = (float) ($auction->FlatCost ?? 0);
                                $remainingCap = $flatCost > 0
                                    ? max(0.0, round(min($schemeCapRemaining, max(0.0, $flatCost - $alreadyPaidTotal)), 2))
                                    : $schemeCapRemaining;

                                if ($paidAmount > ($remainingCap + 0.01)) {
                                    Log::critical('Payment exceeds remaining payable balance/scheme cap; cash receipt blocked for refund review', [
                                        'merchantTxnNo' => $merchantTxnNo,
                                        'txId' => $txId,
                                        'asset_id' => $assetId,
                                        'paid_amount' => $paidAmount,
                                        'remaining_cap' => $remainingCap,
                                    ]);

                                    if ($txLog) {
                                        DB::table('payment_transactions')
                                            ->where('id', $txLog->id)
                                            ->update([
                                                'status' => 'FAIL',
                                                'gateway_txn_id' => $gatewayTxnId,
                                                'payment_id' => $paymentId,
                                                'payment_mode' => $paymentMode,
                                                'response_code' => 'CAP_EXCEEDED',
                                                'response_description' => $this->truncateString('Payment exceeds remaining payable balance; requires refund review.'),
                                                'response_payload_dump' => json_encode($rawPayload),
                                                'updated_at' => now(),
                                            ]);
                                        DB::commit();
                                    } else {
                                        DB::rollBack();
                                    }

                                    return [
                                        'ok' => false,
                                        'amount' => 0.0,
                                        'error' => 'Payment exceeds remaining payable balance. Excess payment has been flagged for refund review.',
                                    ];
                                }
                            }
                        }

                        if ($txId) {
                            DB::table('payment_transactions')
                                ->where('id', $txId)
                                ->update([
                                    'status' => 'SUCCESS',
                                    'gateway_txn_id' => $gatewayTxnId,
                                    'payment_id' => $paymentId,
                                    'payment_mode' => $paymentMode,
                                    'response_code' => $respCode,
                                    'response_description' => $respDesc,
                                    'response_payload_dump' => json_encode($rawPayload),
                                    'updated_at' => now(),
                                ]);
                        } elseif ($merchantTxnNo) {
                            DB::table('payment_transactions')
                                ->where('merchant_txn_no', $merchantTxnNo)
                                ->update([
                                    'status' => 'SUCCESS',
                                    'gateway_txn_id' => $gatewayTxnId,
                                    'payment_id' => $paymentId,
                                    'payment_mode' => $paymentMode,
                                    'response_code' => $respCode,
                                    'response_description' => $respDesc,
                                    'response_payload_dump' => json_encode($rawPayload),
                                    'updated_at' => now(),
                                ]);
                        }

                        if (!$existingReceipt && $property) {
                            $maxId = DB::table('cash_receipt_details')->lockForUpdate()->max('id') ?? 0;
                            $newId = $maxId + 1;

                            DB::table('cash_receipt_details')->insert([
                                'id' => $newId,
                                'asset_number' => $assetId,
                                'total_paid_amount' => $paidAmount,
                                'receipt_number' => $receiptNo,
                                'BranchId' => $property->BranchId,
                                'DistrictId' => $property->DistrictId,
                                'CityId' => $property->CityId,
                                'SectorId' => $property->SectorId,
                                'IsActive' => 1,
                                'IsDeleted' => 0,
                                'created_date' => Carbon::now(),
                                'CreatedBy' => $userId ?: null,
                                'CompanyId' => $property->CompanyId ?? 544,
                            ]);

                            $ledgerUpdated = \App\Services\LedgerService::recordPayment($assetId, $paidAmount);

                            if (! $ledgerUpdated) {
                                Log::critical('Cash receipt created but ledger was not updated (missing ledger/installment schedule row). Manual ledger sync required.', [
                                    'merchantTxnNo' => $merchantTxnNo,
                                    'txId' => $txId,
                                    'receipt_no' => $receiptNo,
                                    'asset_id' => $assetId,
                                    'paid_amount' => $paidAmount,
                                ]);
                            }
                        }
                    }

                    DB::commit();
                    Log::info('Payment finalized successfully in database', [
                        'merchantTxnNo' => $merchantTxnNo,
                        'txId' => $txId,
                        'txn' => $params['txnID'] ?? null,
                    ]);

                    return ['ok' => true, 'amount' => $paidAmount];
                } catch (\Throwable $e) {
                    DB::rollBack();
                    Log::error('Error finalizing successful payment', [
                        'merchantTxnNo' => $merchantTxnNo,
                        'txId' => $txId,
                        'error' => $e->getMessage(),
                    ]);

                    return ['ok' => false, 'amount' => 0.0, 'error' => $e->getMessage()];
                }
            });
        } catch (\Throwable $e) {
            Log::error('Outer error finalizing successful payment', [
                'merchantTxnNo' => $merchantTxnNo,
                'txId' => $txId,
                'error' => $e->getMessage(),
            ]);

            return ['ok' => false, 'amount' => 0.0, 'error' => $e->getMessage()];
        }
    }

    /**
     * Atomically mark a non-success transaction (FAIL/REJ) only if it is not already SUCCESS.
     */
    private function markTransactionNonSuccess(
        ?string $merchantTxnNo,
        ?int $txId,
        string $status,
        ?string $responseCode,
        string $description,
        array $params,
        array $rawPayload,
        bool $rethrow = false
    ): void {
        if (!$txId && !$merchantTxnNo) {
            return;
        }

        DB::beginTransaction();
        try {
            $query = DB::table('payment_transactions');
            if ($txId) {
                $query->where('id', $txId);
            } else {
                $query->where('merchant_txn_no', $merchantTxnNo);
            }

            $txLog = $query->lockForUpdate()->first();
            $alreadySuccess = ($txLog && $txLog->status === 'SUCCESS');

            if ($txLog && !$alreadySuccess) {
                DB::table('payment_transactions')
                    ->where('id', $txLog->id)
                    ->update([
                        'status' => $status,
                        'gateway_txn_id' => $this->truncateString($params['txnID'] ?? $txLog->gateway_txn_id, 250),
                        'payment_id' => $this->truncateString($params['paymentID'] ?? $txLog->payment_id, 250),
                        'payment_mode' => $this->truncateString($params['paymentMode'] ?? $txLog->payment_mode, 100),
                        'response_code' => $this->truncateString($responseCode, 100),
                        'response_description' => $this->truncateString($description),
                        'response_payload_dump' => json_encode($rawPayload),
                        'updated_at' => now(),
                    ]);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Error marking transaction non-success', [
                'merchantTxnNo' => $merchantTxnNo,
                'txId' => $txId,
                'error' => $e->getMessage(),
            ]);

            if ($rethrow) {
                throw $e;
            }
        }
    }

    private function truncateString(mixed $value, int $maxLength = 250): ?string
    {
        if (!is_scalar($value)) {
            return null;
        }

        return Str::limit((string) $value, $maxLength, '...');
    }

    private function firstNonEmptyString(array $candidates): ?string
    {
        foreach ($candidates as $candidate) {
            if (!is_scalar($candidate)) {
                continue;
            }
            $trimmed = trim((string) $candidate);
            if ($trimmed !== '') {
                return $trimmed;
            }
        }

        return null;
    }

    private function formatGatewayDateTime(?string $value): string
    {
        if (empty($value)) {
            return now()->format('d M Y H:i:s');
        }

        try {
            return Carbon::parse($value)->format('d M Y H:i:s');
        } catch (\Throwable) {
            return now()->format('d M Y H:i:s');
        }
    }

    // Helper methods for fetching user-specific outstanding dues (from CitizenAuthController)
    private function findPurchaserForUser(User $user): ?object
    {
        if ($user->private_purchaser_id) {
            return DB::table('property_private_purchasers as ppp')
                ->leftJoin('districts as d', 'ppp.DistrictId', '=', 'd.DistrictId')
                ->where('ppp.PrivatePurchaserId', $user->private_purchaser_id)
                ->select('ppp.*', 'd.DistrictName')
                ->first();
        }

        $mobile = $user->mobile;
        if (!$mobile) {
            return null;
        }

        $variants = array_unique([
            $mobile,
            '91' . $mobile,
            (int) $mobile,
        ]);

        $isMysql = in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true);

        return DB::table('property_private_purchasers as ppp')
            ->leftJoin('districts as d', 'ppp.DistrictId', '=', 'd.DistrictId')
            ->where('ppp.IsActive', 1)
            ->where('ppp.IsDeleted', 0)
            ->where(function ($query) use ($variants, $mobile, $isMysql) {
                $query->whereIn('ppp.MobileNo', $variants);
                if ($isMysql) {
                    $query->orWhereRaw('RIGHT(CAST(ppp.MobileNo AS CHAR), 10) = ?', [$mobile]);
                } else {
                    $query->orWhereRaw('SUBSTR(CAST(ppp.MobileNo AS TEXT), -10) = ?', [$mobile]);
                }
            })
            ->select('ppp.*', 'd.DistrictName')
            ->orderBy('ppp.PrivatePurchaserId')
            ->first();
    }

    private function getPaymentDetails(?int $assetId, float $flatCost = 0.0, float $receivedAmount = 0.0): array
    {
        if (!$assetId) {
            return [
                'installments' => collect(),
                'receipts' => collect(),
                'installmentStats' => ['total' => 0, 'paid' => 0, 'overdue' => 0, 'upcoming' => 0],
                'installmentPaidTotal' => 0.0,
            ];
        }

        $installmentRows = DB::table('installment_due')
            ->where('AssetId', $assetId)
            ->where('IsDeleted', 0)
            ->where('IsActive', 1)
            ->orderBy('InstallmentNumber')
            ->get();

        $lastInstallmentNumber = (int) $installmentRows->max('InstallmentNumber');
        $lastInstallmentTargetEmi = 0.0;
        
        if ($installmentRows->isNotEmpty()) {
            $firstInstallmentsEmiSum = $installmentRows->reject(function ($row) use ($lastInstallmentNumber) {
                return (int) $row->InstallmentNumber === $lastInstallmentNumber;
            })->sum('EMIAmount');
            $lastInstallmentTargetEmi = max(0.0, $flatCost - $receivedAmount - $firstInstallmentsEmiSum);
        }

        $paymentPool = $this->resolveInstallmentPaymentPool($assetId);
        $installmentPaidTotal = $paymentPool['pool'];
        
        $allocations = $this->allocateInstallmentsFromPayments(
            $installmentRows,
            $paymentPool['receiptRows'],
            $lastInstallmentTargetEmi
        );
        $remainingBalance = $this->remainingFlatBalance($flatCost, $receivedAmount, $installmentPaidTotal);

        $installments = $installmentRows->map(function ($row) use (
            $remainingBalance,
            $lastInstallmentNumber,
            $allocations,
            $lastInstallmentTargetEmi
        ) {
            $dueDate = Carbon::parse($row->DueDate);
            $today = Carbon::today();
            $installmentNumber = (int) $row->InstallmentNumber;
            
            $dueAmount = $installmentNumber === $lastInstallmentNumber && $lastInstallmentTargetEmi > 0
                ? $lastInstallmentTargetEmi
                : (float) $row->DueAmount;
                
            $scheduleEmiAmount = (float) $row->EMIAmount;
            $allocation = $allocations[$installmentNumber] ?? [
                'allocated' => 0.0,
                'paid_on' => null,
                'first_payment_on' => null,
                'last_payment_on' => null,
            ];
            $allocated = (float) $allocation['allocated'];

            $status = $this->resolveInstallmentStatus(
                $allocated,
                $dueAmount,
                $installmentNumber === $lastInstallmentNumber && $lastInstallmentTargetEmi > 0 ? $lastInstallmentTargetEmi : $scheduleEmiAmount,
                $installmentNumber === $lastInstallmentNumber,
                $dueDate,
                $today
            );

            $paidOn = match ($status) {
                'paid' => $allocation['paid_on'] ?? $allocation['first_payment_on'] ?? $allocation['last_payment_on'],
                'partial' => $allocation['first_payment_on'] ?? $allocation['last_payment_on'],
                default => null,
            };

            if ($status === 'paid' && !$paidOn && $row->LastSettledDate) {
                $paidOn = Carbon::parse($row->LastSettledDate);
            }

            $emiAmount = $this->emiAmountForInstallment(
                $row,
                $remainingBalance,
                $lastInstallmentNumber,
                $status === 'paid',
                $lastInstallmentTargetEmi
            );
            
            $totalDue = (int) $row->InstallmentNumber === $lastInstallmentNumber
                ? $emiAmount
                : (float) $row->DueAmount;

            $allocationTarget = $this->installmentAllocationAmount($row, $lastInstallmentNumber, $lastInstallmentTargetEmi);
            $remainingDue = max(0.0, round($allocationTarget - $allocated, 2));

            return (object) [
                'installment_number' => (int) $row->InstallmentNumber,
                'due_date_formatted' => $dueDate->format('d M Y'),
                'emi_amount' => $emiAmount,
                'emi_formatted' => $this->formatIndianCurrency($emiAmount),
                'principal' => (float) $row->PrincipleAmount,
                'interest' => (float) $row->InterestAmount,
                'gst' => (float) $row->GSTAmount,
                'total_due' => $totalDue,
                'remaining_due' => $remainingDue,
                'total_due_formatted' => $this->formatIndianCurrency($totalDue),
                'balance_after' => (float) $row->RunningClosingBalance,
                'balance_after_formatted' => $this->formatIndianCurrency((float) $row->RunningClosingBalance),
                'paid_on_formatted' => $paidOn?->format('d M Y') ?? '—',
                'status' => $status,
            ];
        });

        return [
            'installments' => $installments,
            'installmentPaidTotal' => $installmentPaidTotal,
        ];
    }

    private function resolveInstallmentPaymentPool(int $assetId): array
    {
        $receiptRows = DB::table('cash_receipt_details')
            ->where('asset_number', $assetId)
            ->where('IsDeleted', 0)
            ->where('IsActive', 1)
            ->orderBy('created_date')
            ->get(['total_paid_amount', 'created_date']);

        $receiptTotal = (float) $receiptRows->sum(fn ($row) => (float) $row->total_paid_amount);

        return [
            'pool' => $receiptTotal,
            'receiptRows' => $receiptRows,
        ];
    }

    private function allocateInstallmentsFromPayments(
        $installmentRows,
        $receiptRows,
        float $lastInstallmentTargetEmi = 0.0
    ): array {
        $chunks = [];

        foreach ($receiptRows as $receipt) {
            $amount = (float) $receipt->total_paid_amount;
            if ($amount <= 0) continue;

            $chunks[] = [
                'remaining' => $amount,
                'date' => $receipt->created_date ? Carbon::parse($receipt->created_date) : null,
            ];
        }

        $chunkIndex = 0;
        $allocations = [];
        $lastInstallmentNumber = (int) $installmentRows->max('InstallmentNumber');

        foreach ($installmentRows as $row) {
            $installmentNumber = (int) $row->InstallmentNumber;
            $dueAmount = $this->installmentAllocationAmount($row, $lastInstallmentNumber, $lastInstallmentTargetEmi);
            $allocated = 0.0;
            $paidOn = null;
            $firstPaymentOn = null;
            $lastPaymentOn = null;

            while ($allocated < ($dueAmount - 0.01) && $chunkIndex < count($chunks)) {
                $need = $dueAmount - $allocated;
                $take = min($chunks[$chunkIndex]['remaining'], $need);

                if ($take > 0) {
                    $allocated += $take;
                    $chunks[$chunkIndex]['remaining'] -= $take;

                    if ($chunks[$chunkIndex]['date']) {
                        if ($firstPaymentOn === null) {
                            $firstPaymentOn = $chunks[$chunkIndex]['date'];
                        }
                        $lastPaymentOn = $chunks[$chunkIndex]['date'];
                    }

                    if ($allocated >= ($dueAmount - 0.01) && $chunks[$chunkIndex]['date']) {
                        $paidOn = $firstPaymentOn ?? $chunks[$chunkIndex]['date'];
                    }
                }

                if ($chunks[$chunkIndex]['remaining'] <= 0.01) {
                    $chunkIndex++;
                } elseif ($take <= 0) {
                    break;
                }
            }

            $allocations[$installmentNumber] = [
                'allocated' => $allocated,
                'paid_on' => $paidOn,
                'first_payment_on' => $firstPaymentOn,
                'last_payment_on' => $lastPaymentOn,
            ];
        }

        return $allocations;
    }

    private function installmentAllocationAmount(object $row, int $lastInstallmentNumber, float $lastInstallmentTargetEmi = 0.0): float
    {
        if ((int) $row->InstallmentNumber === $lastInstallmentNumber) {
            return $lastInstallmentTargetEmi > 0 ? $lastInstallmentTargetEmi : (float) $row->DueAmount;
        }

        $emiAmount = (float) $row->EMIAmount;
        return $emiAmount > 0 ? $emiAmount : (float) $row->DueAmount;
    }

    private function resolveInstallmentStatus(
        float $allocated,
        float $dueAmount,
        float $emiAmount,
        bool $isLastInstallment,
        Carbon $dueDate,
        Carbon $today
    ): string {
        $target = $isLastInstallment ? $dueAmount : ($emiAmount > 0 ? $emiAmount : $dueAmount);

        if ($isLastInstallment && $emiAmount > 0 && $allocated >= ($emiAmount - 0.01)) {
            return 'paid';
        }

        if ($target > 0 && $allocated >= ($target - 0.01)) {
            return 'paid';
        }

        if ($dueDate->lt($today)) {
            return $allocated > 0 ? 'partial' : 'overdue';
        }

        return $allocated > 0.01 ? 'partial' : 'upcoming';
    }

    private function remainingFlatBalance(float $flatCost, float $receivedAmount, float $receiptsTotal): float
    {
        if ($flatCost <= 0) {
            return 0.0;
        }
        return max(0.0, round($flatCost - $receivedAmount - $receiptsTotal, 2));
    }

    private function emiAmountForInstallment(
        $row,
        float $remainingBalance,
        int $lastInstallmentNumber,
        bool $isPaid,
        float $lastInstallmentTargetEmi = 0.0
    ): float {
        if ((int) $row->InstallmentNumber === $lastInstallmentNumber) {
            return $lastInstallmentTargetEmi;
        }
        return (float) $row->EMIAmount;
    }

    private function resolvePaymentSummary(
        float $flatCost,
        float $fallbackPaid,
        float $fallbackOutstanding,
        array $paymentDetails
    ): array {
        $installments = $paymentDetails['installments'];
        $installmentPayments = (float) ($paymentDetails['installmentPaidTotal'] ?? 0);
        $totalPaid = $fallbackPaid + $installmentPayments;

        if ($flatCost > 0) {
            $outstanding = max(0.0, round($flatCost - $totalPaid, 2));
        } elseif ($installments->isEmpty()) {
            $outstanding = max(0.0, round($fallbackOutstanding - $installmentPayments, 2));
        } else {
            $outstanding = 0.0;
        }

        $paymentProgress = $flatCost > 0 ? (int) min(100, round(($totalPaid / $flatCost) * 100)) : 0;

        return [
            'totalPaid' => $totalPaid,
            'outstanding' => $outstanding,
            'paymentProgress' => $paymentProgress,
        ];
    }

    private function formatIndianCurrency(float $amount): string
    {
        if ($amount <= 0) {
            return '₹ 0.00';
        }

        $amountStr = number_format($amount, 2, '.', '');
        list($integerPart, $decimalPart) = explode('.', $amountStr);

        $lastThree = substr($integerPart, -3);
        $rest = substr($integerPart, 0, -3);
        if ($rest !== '') {
            $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
        }

        return '₹ ' . ($rest ? $rest . ',' : '') . $lastThree . '.' . $decimalPart;
    }
}
