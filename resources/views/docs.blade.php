<x-layouts.base :title="__('Developer Docs')">
    <div class="mx-auto max-w-3xl px-6 py-12">
        <div class="flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-xl font-semibold text-brand-700 dark:text-brand-300">Trx<span class="text-slate-900 dark:text-white">Flow</span></a>
            <x-preferences />
        </div>
        <h1 class="mt-8 text-3xl font-semibold">{{ __('Developer Documentation') }}</h1>
        <p class="mt-3 text-slate-600 dark:text-slate-300">Base URL: <code class="rounded bg-slate-100 px-1 dark:bg-slate-800">{{ url('/api/v1') }}</code>. {{ __('All production traffic must use HTTPS.') }}</p>

        @php
            $pre = 'mt-3 overflow-x-auto rounded-xl bg-slate-900 p-4 text-sm text-slate-100';
        @endphp

        <h2 class="mt-10 text-xl font-semibold">{{ __('1. Authentication') }}</h2>
        <p class="mt-2 text-slate-700 dark:text-slate-200">{{ __('Every request carries your public key and an HMAC-SHA256 signature of the raw request body (empty string for GET) made with your secret key.') }}</p>
        <pre class="{{ $pre }}">X-Api-Key: tf_pk_xxxxxxxx
X-Signature: hex(hmac_sha256(raw_body, secret_key))
Content-Type: application/json</pre>

        <h2 class="mt-10 text-xl font-semibold">{{ __('2. Create a checkout') }}</h2>
        <pre class="{{ $pre }}">POST /api/v1/checkout/create

{
  "amount": 500,
  "order_id": "INV-1001",
  "webhook_url": "https://shop.example.com/trxflow/webhook",
  "redirect_url": "https://shop.example.com/orders/1001",
  "metadata": { "customer_email": "rahim@example.com" }
}</pre>
        <p class="mt-3 text-slate-700 dark:text-slate-200">{{ __('Response 201 (or 200 with the existing checkout if the order_id was already used):') }}</p>
        <pre class="{{ $pre }}">{
  "data": {
    "payment_id": "9b1d...-uuid",
    "order_id": "INV-1001",
    "amount": "500.00",
    "currency": "BDT",
    "status": "pending",
    "checkout_url": "{{ url('/pay') }}/9b1d...",
    "expires_at": "2026-12-11T10:30:00+06:00"
  }
}</pre>
        <p class="mt-3 text-slate-700 dark:text-slate-200">{{ __('Redirect the customer to checkout_url. Errors: 401 bad key/signature, 402 monthly quota reached, 422 validation / no active wallet.') }}</p>

        <h3 class="mt-6 font-semibold">{{ __('PHP example') }}</h3>
        @verbatim
        <pre class="mt-3 overflow-x-auto rounded-xl bg-slate-900 p-4 text-sm text-slate-100">$body = json_encode([
    'amount' => 500,
    'order_id' => 'INV-1001',
    'webhook_url' => 'https://shop.example.com/trxflow/webhook',
    'redirect_url' => 'https://shop.example.com/orders/1001',
]);

$response = Http::withHeaders([
    'X-Api-Key' => env('TRXFLOW_API_KEY'),
    'X-Signature' => hash_hmac('sha256', $body, env('TRXFLOW_SECRET_KEY')),
])->withBody($body, 'application/json')
  ->post('https://trxflow.example/api/v1/checkout/create');

return redirect($response->json('data.checkout_url'));</pre>
        @endverbatim

        <h2 class="mt-10 text-xl font-semibold">{{ __('3. Check a payment') }}</h2>
        <pre class="{{ $pre }}">GET /api/v1/checkout/{payment_id}</pre>

        <h2 class="mt-10 text-xl font-semibold">{{ __('4. Webhooks') }}</h2>
        <p class="mt-2 text-slate-700 dark:text-slate-200">{{ __('When a payment is verified (automatically or by manual approval) we POST JSON to your webhook_url. Respond with any 2xx. Failed deliveries are retried after 1 min, 5 min, 30 min, 2 h and 12 h.') }}</p>
        <pre class="{{ $pre }}">X-TrxFlow-Event: payment.completed
X-TrxFlow-Timestamp: 1765430000
X-TrxFlow-Signature: hex(hmac_sha256("{timestamp}.{raw_body}", secret_key))

{
  "event": "payment.completed",
  "payment_id": "9b1d...",
  "order_id": "INV-1001",
  "amount": "500.00",
  "currency": "BDT",
  "status": "paid",
  "trx_id": "BLA2K3M4N5",
  "gateway": "bkash",
  "customer_number": "01712345678",
  "manually_approved": false,
  "paid_at": "2026-12-11T10:12:00+06:00",
  "metadata": { ... }
}</pre>

        <h3 class="mt-6 font-semibold">{{ __('Verify the signature (PHP)') }}</h3>
        @verbatim
        <pre class="mt-3 overflow-x-auto rounded-xl bg-slate-900 p-4 text-sm text-slate-100">$body = $request->getContent();
$timestamp = $request->header('X-TrxFlow-Timestamp');
$expected = hash_hmac('sha256', $timestamp.'.'.$body, env('TRXFLOW_SECRET_KEY'));

abort_unless(hash_equals($expected, $request->header('X-TrxFlow-Signature')), 401);
abort_if(abs(time() - (int) $timestamp) > 300, 401); // reject replays

// Mark order paid — make this idempotent, webhooks can arrive more than once.</pre>
        @endverbatim

        <h3 class="mt-6 font-semibold">{{ __('Verify the signature (Node.js)') }}</h3>
        @verbatim
        <pre class="mt-3 overflow-x-auto rounded-xl bg-slate-900 p-4 text-sm text-slate-100">const crypto = require('crypto');

app.post('/trxflow/webhook', express.raw({ type: 'application/json' }), (req, res) => {
  const timestamp = req.get('X-TrxFlow-Timestamp');
  const expected = crypto.createHmac('sha256', process.env.TRXFLOW_SECRET_KEY)
    .update(`${timestamp}.${req.body}`).digest('hex');
  const received = req.get('X-TrxFlow-Signature') || '';

  if (expected.length !== received.length ||
      !crypto.timingSafeEqual(Buffer.from(expected), Buffer.from(received))) {
    return res.sendStatus(401);
  }
  const event = JSON.parse(req.body);
  // mark event.order_id as paid (idempotently)
  res.sendStatus(200);
});</pre>
        @endverbatim

        <h2 class="mt-10 text-xl font-semibold">{{ __('5. Customer redirect') }}</h2>
        <p class="mt-2 text-slate-700 dark:text-slate-200">{{ __('After verification the customer is sent to redirect_url?order_id=…&payment_id=…&status=paid. Never trust the redirect alone — confirm with the webhook or GET /checkout/{payment_id}.') }}</p>
    </div>
</x-layouts.base>
