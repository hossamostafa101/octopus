{{-- تنبيه مانع الإعلانات --}}
<div class="position-fixed bottom-0 start-0 p-3" style="z-index: 3000">
  <div id="adblockToast" class="toast text-bg-warning border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="false">
    <div class="toast-header">
      <i class="bi bi-shield-exclamation text-warning-emphasis me-2"></i>
      <strong class="me-auto">هل تستخدم مانع إعلانات؟</strong>
      <button type="button" class="btn-close ms-2 mb-1" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body">
      يبدو أن مانع الإعلانات فعّال لديك. نحن نستخدم الإعلانات لدعم المحتوى.
      برجاء إلغاء الحجب لموقع <strong>قارنلي</strong> أو إضافته إلى <em>القائمة البيضاء</em>.
      شكراً لدعمك ❤️
      <div class="mt-2 d-flex gap-2">
        <button id="adblockDismiss" class="btn btn-sm btn-dark" data-bs-dismiss="toast">حسنًا</button>
        <a class="btn btn-sm btn-outline-dark" href="{{ url('/support-us') }}">كيف أسمح بالإعلانات؟</a>
      </div>
    </div>
  </div>
</div>

<style>
  /* طُعم يتم إزالته / إخفاؤه غالباً بواسطة Ad-block */
  .ad-bait,
  .adsbygoogle,
  .ad-banner,
  .ad_slot,
  [class*="ad-"], [id*="ad-"] {
    height: 90px; width: 728px;
    position: absolute; left: -2000px; top: -2000px;
    background: #eee; border: 1px solid #ddd;
  }
</style>

<script>
(function(){
  // لا تزعج المستخدم إذا رفض الإعلانات عبر GDPR
  function getConsent(){
    try{
      var m = document.cookie.match(/(?:^|;\s*)gdpr_consent=([^;]+)/);
      if(!m) return null;
      return JSON.parse(decodeURIComponent(m[1]));
    }catch(e){ return null; }
  }

  function alreadyDismissed(){
    try{
      var v = localStorage.getItem('abp_dismissed_until');
      if(!v) return false;
      return Date.now() < parseInt(v,10); // لسه داخل المدة
    }catch(e){ return false; }
  }

  function rememberDismiss(days){
    try{
      var until = Date.now() + (days*24*60*60*1000);
      localStorage.setItem('abp_dismissed_until', String(until));
    }catch(e){}
  }

  // كشف مبسّط: عنصر طُعم + فحص نمط العرض
  function detectAdblock(){
    return new Promise(function(resolve){
      try{
        var bait = document.createElement('div');
        bait.className = 'ad-bait adsbygoogle ad-banner ad_slot';
        document.body.appendChild(bait);

        // مهلة صغيرة ثم فحص
        setTimeout(function(){
          var removed = !document.body.contains(bait);
          var style   = removed ? null : window.getComputedStyle(bait);
          var hidden  = removed || !style || style.display === 'none' || style.visibility === 'hidden' || bait.offsetHeight === 0;
          if (bait && bait.parentNode) bait.parentNode.removeChild(bait);
          resolve(hidden);
        }, 80);
      }catch(e){ resolve(false); }
    });
  }

  function showToast(){
    var el = document.getElementById('adblockToast');
    if(!el) return;
    var t = bootstrap.Toast.getOrCreateInstance(el);
    t.show();
    document.getElementById('adblockDismiss')?.addEventListener('click', function(){
      rememberDismiss(30); // ما نعرضوش تاني لمدة 30 يوم
    });
  }

  window.addEventListener('load', function(){
    // 1) لو المستخدم رافض إعلانات في GDPR، لا نعرض التنبيه
    var c = getConsent();
    if (c && c.ads === false) return;

    // 2) لو سبق وأغلق التنبيه مؤخرًا، لا نعرضه
    if (alreadyDismissed()) return;

    // 3) نفّذ الكشف
    detectAdblock().then(function(isOn){
      if (isOn) showToast();
    });
  });
})();
</script>
