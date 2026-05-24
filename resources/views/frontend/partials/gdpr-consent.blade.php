@php
  // نقدر نرندر البانر دايمًا، ونسلّم قرار إظهاره للـJS عند load
  // أو تسيب الشرط السيرفري لو حابب؛ الاتنين هيشتغلوا.
@endphp

<div id="gdpr-banner" class="gdpr-banner is-init" hidden>
  <div class="gdpr-inner d-flex gap-3 align-items-start">
    <div class="gdpr-icon"><i class="bi bi-shield-check"></i></div>
    <div class="flex-grow-1">
      <div class="fw-semibold mb-1">نحترم خصوصيتك</div>
      <div class="small text-muted">
        نستخدم الكوكيز لتحسين تجربتك. بالضغط على "موافقة" توافق على التحليلات والإعلانات.
        اطلع على <a href="{{ url('/privacy') }}" class="text-decoration-none">سياسة الخصوصية</a>.
      </div>

      <div class="d-flex gap-2 mt-2 flex-wrap">
        <form method="post" action="{{ route('consent.accept') }}">@csrf
          <button class="btn btn-sm btn-success">
            <i class="bi bi-check2"></i> موافقة
          </button>
        </form>
        <form method="post" action="{{ route('consent.decline') }}">@csrf
          <button class="btn btn-sm btn-outline-secondary">رفض غير الضرورية</button>
        </form>
      </div>
    </div>
  </div>
</div>

<style>
  /* موضع وشكل */
  .gdpr-banner{
    position:fixed; inset-inline:16px; bottom:16px; z-index:999999;
    background:#fff; border:1px solid #e9ecef; border-radius:14px;
    padding:14px 16px; max-width:680px;
    opacity:1; transform:translateY(0); transition:opacity .25s ease, transform .25s ease;
  }
  /* حالة أولية قبل العرض */
  .gdpr-banner.is-init{ opacity:0; transform:translateY(8px); }
  /* نخفي العنصر فعليًا قبل الـload لمنع FOUC */
  .gdpr-banner[hidden]{ display:none; }

  .gdpr-icon{
    width:36px;height:36px;border-radius:999px;display:grid;place-items:center;
    background:#e8f7eb;color:#17803d;border:1px solid #d6efdb;font-size:18px;flex:0 0 auto;
  }
  @media (min-width:768px){
    .gdpr-banner{ inset-inline:auto; inset-inline-end:24px; bottom:24px; }
  }
</style>

<script defer>
  // نضمن التنفيذ بعد تحميل كل الموارد
  window.addEventListener('load', function(){
    var banner = document.getElementById('gdpr-banner');
    if (!banner) return;

    // لو الكوكي موجودة، لا نعرضه
    var hasConsent = document.cookie.match(/(?:^|;\s*)gdpr_consent=/);
    if (hasConsent) return; // يفضل نخليه hidden كما هو

    // عرض ناعم بعد التحميل الكامل
    banner.hidden = false;              // أظهر العنصر
    requestAnimationFrame(function(){   // tick لتطبيق الـtransition
      banner.classList.remove('is-init');
    });
  });
</script>
