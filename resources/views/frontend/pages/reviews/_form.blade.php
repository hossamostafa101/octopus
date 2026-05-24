@php
  $isEdit = $review?->exists;
@endphp

<div class="row g-3">
  <div class="col-12 col-lg-8">
    <div class="card">
      <div class="card-body">
       {{-- Device picker (Ajax search) --}}
<div class="mb-3">
  <label class="form-label">الجهاز</label>

  {{-- المختار حالياً --}}
  <div id="pickedDevice" class="mb-2" style="display: {{ $review->device ? 'block':'none' }}">
    <span class="badge text-bg-light">
      <i class="bi bi-phone me-1"></i>
      <span id="pickedName">{{ $review->device?->name }}</span>
      <small class="text-muted">#<span id="pickedId">{{ $review->device_id }}</span></small>
    </span>
    <button type="button" class="btn btn-sm btn-outline-danger ms-2" id="clearPick">مسح</button>
  </div>

  {{-- الحقل الفعلي --}}
  <input type="hidden" name="device_id" id="deviceId" value="{{ old('device_id',$review->device_id) }}">

  {{-- حقل البحث --}}
  <div class="position-relative" id="devSearchWrap">
    <input id="devSearch" class="form-control" autocomplete="off"
           placeholder="ابحث باسم الجهاز أو البراند…">
    <div id="devSuggest" class="dropdown-menu w-100 mt-1"></div>
  </div>
  <div class="form-text">اكتب على الأقل حرفين، ثم اختر من القائمة.</div>
</div>


        <div class="mb-3">
          <label class="form-label">العنوان</label>
          <input name="title" value="{{ old('title',$review->title) }}" class="form-control" required>
        </div>

        <div class="row g-2">
          <div class="col-8">
            <label class="form-label">Slug (اختياري)</label>
            <input name="slug" value="{{ old('slug',$review->slug) }}" class="form-control" dir="ltr">
          </div>
          <div class="col-4">
            <label class="form-label">التقييم /10</label>
            <input name="rating" type="number" step="0.1" min="0" max="10"
                   value="{{ old('rating',$review->rating) }}" class="form-control">
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">عنوان فرعي</label>
          <input name="subtitle" value="{{ old('subtitle',$review->subtitle) }}" class="form-control">
        </div>

        <div class="mb-3">
          <label class="form-label">ملخص قصير</label>
          <textarea name="excerpt" rows="3" class="form-control">{{ old('excerpt',$review->excerpt) }}</textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">نص المراجعة</label>
          <textarea name="body" rows="12" class="form-control" placeholder="اكتب هنا...">{{ old('body',$review->body) }}</textarea>
        </div>

        <div class="row g-3">
          <div class="col-12 col-md-6">
            <label class="form-label d-flex align-items-center justify-content-between">
              <span>المزايا (Pros)</span>
              <button class="btn btn-sm btn-outline-secondary" type="button" id="addPros">+ إضافة</button>
            </label>
            <div id="prosWrap" class="vstack gap-2">
              @php $pros = old('pros', (array)$review->pros); @endphp
              @forelse($pros as $p)
                <div class="input-group">
                  <input name="pros[]" value="{{ $p }}" class="form-control" placeholder="ميزة">
                  <button class="btn btn-outline-danger remove-row" type="button">&times;</button>
                </div>
              @empty
                <div class="input-group">
                  <input name="pros[]" class="form-control" placeholder="ميزة">
                  <button class="btn btn-outline-danger remove-row" type="button">&times;</button>
                </div>
              @endforelse
            </div>
          </div>

          <div class="col-12 col-md-6">
            <label class="form-label d-flex align-items-center justify-content-between">
              <span>العيوب (Cons)</span>
              <button class="btn btn-sm btn-outline-secondary" type="button" id="addCons">+ إضافة</button>
            </label>
            <div id="consWrap" class="vstack gap-2">
              @php $cons = old('cons', (array)$review->cons); @endphp
              @forelse($cons as $c)
                <div class="input-group">
                  <input name="cons[]" value="{{ $c }}" class="form-control" placeholder="عيب">
                  <button class="btn btn-outline-danger remove-row" type="button">&times;</button>
                </div>
              @empty
                <div class="input-group">
                  <input name="cons[]" class="form-control" placeholder="عيب">
                  <button class="btn btn-outline-danger remove-row" type="button">&times;</button>
                </div>
              @endforelse
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-4">
    <div class="card mb-3">
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label">حالة النشر</label>
          <select name="status" class="form-select" required>
            @foreach(['draft'=>'مسودّة','published'=>'منشور','hidden'=>'مخفي'] as $k=>$v)
              <option value="{{ $k }}" @selected(old('status',$review->status ?? 'draft')===$k)>{{ $v }}</option>
            @endforeach
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">تاريخ/وقت النشر</label>
          <input type="datetime-local" name="published_at"
                 value="{{ old('published_at', optional($review->published_at)->format('Y-m-d\TH:i')) }}"
                 class="form-control">
        </div>

        <div class="mb-3">
          <label class="form-label">رابط المصدر (اختياري)</label>
          <input name="source_url" value="{{ old('source_url',$review->source_url) }}" class="form-control" dir="ltr">
        </div>

        <div class="mb-3">
          <label class="form-label">غلاف المراجعة</label>
          @if($review->cover_image)
            <div class="mb-2">
              <img src="{{ asset($review->cover_image) }}" class="img-fluid rounded border">
            </div>
          @endif
          <input type="file" name="cover_image" accept="image/*" class="form-control">
          <div class="form-text">يفضل 1200×630 على الأقل (jpg/webp).</div>
        </div>

        <div class="d-grid">
          <button class="btn btn-primary">حفظ</button>
        </div>
      </div>
    </div>

    @if($isEdit)
      {{-- معرض صور المراجعة --}}
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <strong>معرض الصور</strong>
          <label class="btn btn-sm btn-outline-secondary mb-0">
            + رفع صور
            <input id="galInput" type="file" accept="image/*" class="d-none" multiple>
          </label>
        </div>
        <div class="card-body">
          <div id="gallery" class="d-flex flex-wrap gap-2"></div>
          <div class="small text-muted mt-2">اسحب لإعادة الترتيب. انقر 🗑 للحذف.</div>
        </div>
      </div>
    @endif

  </div>
</div>

@push('head')
<style>
#gallery .gitem{position:relative}
#gallery img{width:110px;height:110px;object-fit:cover;border-radius:.5rem;border:1px solid #e9ecef}
#gallery .trash{
  position:absolute; inset:6px auto auto 6px; background:#fff; border:1px solid #dee2e6;
  width:28px;height:28px;border-radius:50%; display:grid; place-items:center;
}
#gallery .gitem[draggable="true"]{ cursor:grab }
#gallery .gitem.dragging{ opacity:.6; }


/* Search */
#devSuggest{ max-height: 60vh; overflow:auto; z-index: 2000; }
#devSuggest .dropdown-item img{ width:38px;height:38px;object-fit:contain;border-radius:.35rem;background:#f8f9fa;border:1px solid #f1f3f5 }
</style>
@endpush

@push('scripts')
<script>
(function(){
  const ENDPOINT = "{{ route('admin.devices.lookup') }}";

  const wrap   = document.getElementById('devSearchWrap');
  const input  = document.getElementById('devSearch');
  const menu   = document.getElementById('devSuggest');
  const hid    = document.getElementById('deviceId');
  const picked = document.getElementById('pickedDevice');
  const pName  = document.getElementById('pickedName');
  const pId    = document.getElementById('pickedId');
  const clear  = document.getElementById('clearPick');

  // لو في قيمة قديمة، نخلي حقل البحث فاضي ونظهر البادج
  if (hid.value) input.value = '';

  function itemRow(d){
    const img = d.img ? `<img src="${d.img}" alt="" class="me-2">` : `<i class="bi bi-phone me-2"></i>`;
    return `<button type="button" class="dropdown-item d-flex align-items-center" data-id="${d.id}" data-name="${d.name}">
              ${img}
              <div class="text-start">
                <div class="fw-semibold">${d.name}</div>
                ${d.brand ? `<div class="small text-muted">${d.brand}</div>` : ``}
              </div>
            </button>`;
  }

  function render(list,q){
    menu.innerHTML = (list.length
      ? `<div class="ss-head px-2 py-1 text-muted small">${q}</div>${list.map(itemRow).join('')}`
      : `<div class="p-3 text-center text-muted small">لا توجد نتائج</div>`
    );
    menu.classList.add('show');
  }

  let t, hideTimer=null;
  const deb = (fn,ms=220)=>{ clearTimeout(t); t=setTimeout(fn,ms); };

  async function fetchAndShow(){
    const q = input.value.trim();
    if(q.length < 2){ menu.classList.remove('show'); return; }
    menu.innerHTML = `<div class="p-3 text-center text-muted small">جارٍ البحث…</div>`;
    menu.classList.add('show');
    try{
      const res = await fetch(ENDPOINT+'?q='+encodeURIComponent(q), {headers:{'X-Requested-With':'XMLHttpRequest'}});
      const data = await res.json();
      render(data, q);
    }catch(e){
      menu.innerHTML = `<div class="p-3 text-danger small">تعذر جلب النتائج</div>`;
    }
  }

  input.addEventListener('input', ()=>deb(fetchAndShow,220));
  input.addEventListener('focus', ()=>deb(fetchAndShow,0));
  input.addEventListener('blur', ()=>{ hideTimer=setTimeout(()=>menu.classList.remove('show'),150); });
  menu.addEventListener('mouseenter', ()=>clearTimeout(hideTimer));
  menu.addEventListener('mouseleave', ()=>{ hideTimer=setTimeout(()=>menu.classList.remove('show'),150); });

  // اختيار عنصر
  menu.addEventListener('mousedown', e=>{
    const it = e.target.closest('.dropdown-item');
    if(!it) return;
    e.preventDefault();
    const id   = it.dataset.id;
    const name = it.dataset.name;
    hid.value  = id;
    pName.textContent = name;
    pId.textContent   = id;
    picked.style.display = 'block';
    input.value = '';
    menu.classList.remove('show');
  });

  // مسح الاختيار
  clear?.addEventListener('click', ()=>{
    hid.value = '';
    picked.style.display = 'none';
    input.focus();
  });

  // Enter -> لو في نص، حمّل نتائج كاملة في صفحة الأجهزة (اختياري)
  input.addEventListener('keydown', (e)=>{
    if(e.key === 'Enter' && input.value.trim().length >= 2){
      e.preventDefault();
      fetchAndShow();
    }
  });
})();
</script>
@endpush
