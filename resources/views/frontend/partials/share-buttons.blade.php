@php
    $url = $shareUrl ?? url()->current();
    $title = $shareTitle ?? ($prodi->name ?? 'Teknik Informatika UMMI');
    $encodedUrl = urlencode($url);
    $encodedText = urlencode($title . ' — ' . $url);
    $encodedTitle = urlencode($title);
@endphp

<div class="prodi-share-box d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 mt-4 rounded-4" style="background: #f8fbff; border: 1px solid #dbeafe;">
    <div class="d-flex align-items-center gap-2 fw-bold" style="color: #0D47A1; font-size: 14px;">
        <i class="fa-solid fa-share-nodes"></i>
        <span>Bagikan:</span>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="https://wa.me/?text={{ $encodedText }}" target="_blank" rel="noopener"
           class="btn btn-sm rounded-pill d-inline-flex align-items-center gap-1 px-3 py-2 fw-semibold"
           style="background: #e8f8ee; color: #15803d; border: 1px solid #bbf7d0; font-size: 13px;"
           title="Bagikan ke WhatsApp">
            <i class="fab fa-whatsapp"></i> <span>WhatsApp</span>
        </a>
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $encodedUrl }}" target="_blank" rel="noopener"
           class="btn btn-sm rounded-pill d-inline-flex align-items-center gap-1 px-3 py-2 fw-semibold"
           style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; font-size: 13px;"
           title="Bagikan ke Facebook">
            <i class="fab fa-facebook-f"></i> <span>Facebook</span>
        </a>
        <a href="https://twitter.com/intent/tweet?url={{ $encodedUrl }}&text={{ $encodedTitle }}" target="_blank" rel="noopener"
           class="btn btn-sm rounded-pill d-inline-flex align-items-center gap-1 px-3 py-2 fw-semibold"
           style="background: #f1f5f9; color: #0f172a; border: 1px solid #cbd5e1; font-size: 13px;"
           title="Bagikan ke X">
            <i class="fab fa-x-twitter"></i> <span>X</span>
        </a>
        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $encodedUrl }}" target="_blank" rel="noopener"
           class="btn btn-sm rounded-pill d-inline-flex align-items-center gap-1 px-3 py-2 fw-semibold"
           style="background: #eef6ff; color: #0a66c2; border: 1px solid #bfdbfe; font-size: 13px;"
           title="Bagikan ke LinkedIn">
            <i class="fab fa-linkedin-in"></i> <span>LinkedIn</span>
        </a>
        <a href="https://t.me/share/url?url={{ $encodedUrl }}&text={{ $encodedTitle }}" target="_blank" rel="noopener"
           class="btn btn-sm rounded-pill d-inline-flex align-items-center gap-1 px-3 py-2 fw-semibold"
           style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-size: 13px;"
           title="Bagikan ke Telegram">
            <i class="fab fa-telegram-plane"></i> <span>Telegram</span>
        </a>
        <button type="button"
                class="btn btn-sm rounded-pill d-inline-flex align-items-center gap-1 px-3 py-2 fw-semibold"
                style="background: linear-gradient(135deg, #0D47A1 0%, #1976D2 100%); color: #ffffff; border: none; font-size: 13px;"
                data-copy-url="{{ $url }}"
                onclick="copyShareLink(this)">
            <i class="fa-regular fa-copy"></i> <span>Salin Link</span>
        </button>
    </div>
</div>

@once
    @push('scripts')
        <script>
            function copyShareLink(btn) {
                var url = btn.getAttribute('data-copy-url') || window.location.href;
                var label = btn.querySelector('span');
                var icon = btn.querySelector('i');
                var done = function () {
                    if (label) label.textContent = 'Tersalin!';
                    if (icon) icon.className = 'fa-solid fa-check';
                    btn.style.background = '#16a34a';
                    setTimeout(function () {
                        if (label) label.textContent = 'Salin Link';
                        if (icon) icon.className = 'fa-regular fa-copy';
                        btn.style.background = 'linear-gradient(135deg, #0D47A1 0%, #1976D2 100%)';
                    }, 2000);
                };

                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(url).then(done).catch(done);
                } else {
                    var tmp = document.createElement('input');
                    tmp.value = url;
                    document.body.appendChild(tmp);
                    tmp.select();
                    document.execCommand('copy');
                    document.body.removeChild(tmp);
                    done();
                }
            }
        </script>
    @endpush
@endonce
