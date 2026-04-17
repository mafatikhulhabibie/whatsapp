<div class="d-flex mb-3 gap-3">
    <div>
        <span class="badge bg-label-primary rounded-2 p-2">
            <i class="ti ti-link ti-lg"></i>
        </span>
    </div>
    <div>
        <h4 class="mb-0">
            <span class="align-middle">Connection</span>
        </h4>
        <small>API Docs for device linking via QR or phone number</small>
    </div>
</div>

<div id="accordionConnection" class="accordion">
    <div class="card">
        <div class="card-body">
            <p>Use these endpoints to link WhatsApp sessions by QR code or pairing code.</p>

            <div class="card accordion-item mt-3">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" aria-expanded="true" data-bs-target="#connection-qrcode" aria-controls="connection-qrcode">
                        Get QR Code
                    </button>
                </h2>
                <div id="connection-qrcode" class="accordion-collapse collapse show">
                    <div class="accordion-body">
                        <span class="text-info">Endpoint :</span> {!! config('app.base_node') !!}/api/qrcode?api_key={!! $main_device->api_key ?? 'YOUR_API_KEY' !!} <br>
                        <span class="text-info">Method :</span> GET <br>
                        <span class="text-info">Description :</span> Returns latest QR (data URL) for current device session. <br>
                        <pre style="border-radius: 6px;" class="mt-2"><code class="hljs language-bash">curl -X GET \
'{!! config('app.base_node') !!}/api/qrcode?api_key={!! $main_device->api_key ?? 'YOUR_API_KEY' !!}' \
--header 'Accept: application/json'</code></pre>
                    </div>
                </div>
            </div>

            <div class="card accordion-item mt-3">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" aria-expanded="false" data-bs-target="#connection-pairing" aria-controls="connection-pairing">
                        Pair with Phone Number
                    </button>
                </h2>
                <div id="connection-pairing" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <span class="text-info">Endpoint :</span> {!! config('app.base_node') !!}/api/pair-phone <br>
                        <span class="text-info">Method :</span> POST <br>
                        <span class="text-info">Description :</span> Returns pairing code using your phone number. <br>
                        <pre style="border-radius: 6px;" class="mt-2"><code class="hljs language-json">{
  "api_key": "{!! $main_device->api_key ?? 'YOUR_API_KEY' !!}",
  "phone": "62812xxxxxxx"
}</code></pre>
                        <pre style="border-radius: 6px;" class="mt-2"><code class="hljs language-bash">curl -X POST \
'{!! config('app.base_node') !!}/api/pair-phone' \
--header 'Accept: application/json' \
--header 'Content-Type: application/json' \
--data-raw '{
  "api_key": "{!! $main_device->api_key ?? 'YOUR_API_KEY' !!}",
  "phone": "62812xxxxxxx"
}'</code></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
