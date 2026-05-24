@php
  // $news موجود في edit. في create أنشئ كائن فارغ
  $model = $news ?? new \App\Models\NewsArticle();
@endphp

@csrf

<div class="row g-3">
  <div class="col-md-8">
    <label class="form-label">العنوان</label>
    <input name="title" class="form-control" value="{{ old('title',$model->title) }}" required>
  </div>
  <div class="col-md-4">
    <label class="form-label">Slug</label>
    <input name="slug" class="form-control" value="{{ old('slug',$model->slug) }}" placeholder="اختياري">
  </div>

  <div class="col-md-8">
    <label class="form-label">العنوان الفرعي</label>
    <input name="subtitle" class="form-control" value="{{ old('subtitle',$model->subtitle) }}">
  </div>
  <div class="col-md-4">
    <label class="form-label">صورة الغلاف (رابط/مسار)</label>
    <input name="cover_image" class="form-control" value="{{ old('cover_image',$model->cover_image) }}">
  </div>

  <div class="col-12">
    <label class="form-label">ملخص قصير</label>
    <textarea name="excerpt" rows="2" class="form-control">{{ old('excerpt',$model->excerpt) }}</textarea>
  </div>

  <div class="col-12">
    <label class="form-label">المحتوى</label>
    <textarea name="body" rows="10" class="form-control">{{ old('body',$model->body) }}</textarea>
  </div>

  {{-- in create/edit view --}}
@include('admin.partials.seo_fields', ['model' => $model])  {{-- or $article / $review / $news --}}


  <div class="col-md-4">
    <label class="form-label">الحالة</label>
    <select name="status" class="form-select">
      @foreach(['draft'=>'مسودة','published'=>'منشور','hidden'=>'مخفي'] as $v=>$t)
        <option value="{{ $v }}" @selected(old('status',$model->status ?? 'draft')===$v)>{{ $t }}</option>
      @endforeach
    </select>
  </div>

  <div class="col-md-4">
    <label class="form-label">تاريخ/وقت النشر</label>
    <input name="published_at" type="datetime-local" class="form-control"
           value="{{ old('published_at', optional($model->published_at)->format('Y-m-d\TH:i')) }}">
  </div>

  <div class="col-md-4 form-check mt-4 pt-2">
    <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured"
           value="1" @checked(old('is_featured',$model->is_featured))>
    <label class="form-check-label" for="is_featured">مميز</label>
  </div>

  {{-- Lookup: Brand --}}
  <div class="col-md-6">
    <label class="form-label">البراند (بحث)</label>
    <div class="position-relative" id="brandLookup">
      <input id="brand_input" class="form-control" autocomplete="off"
             value="{{ old('brand_name',$model->brand?->name) }}" placeholder="ابحث عن براند…">
      <input type="hidden" id="brand_id" name="brand_id" value="{{ old('brand_id',$model->brand_id) }}">
      <div class="dropdown-menu w-100"></div>
    </div>
  </div>

  {{-- Lookup: Device --}}
  <div class="col-md-6">
    <label class="form-label">الجهاز (بحث)</label>
    <div class="position-relative" id="deviceLookup">
      <input id="device_input" class="form-control" autocomplete="off"
             value="{{ old('device_name',$model->device?->name) }}" placeholder="ابحث عن جهاز…">
      <input type="hidden" id="device_id" name="device_id" value="{{ old('device_id',$model->device_id) }}">
      <div class="dropdown-menu w-100"></div>
    </div>
  </div>

  {{-- Tags chips --}}
  <div class="col-12">
    <label class="form-label">وسوم (اكتب ثم Enter)</label>
    <div id="tagsWrap" class="form-control p-2" style="min-height: 42px;">
      <div class="d-inline-flex flex-wrap gap-1 align-items-center" id="tagsChips"></div>
      <input id="tagsInput" class="border-0" style="outline:none;width:180px" placeholder="اكتب و اضغط Enter">
    </div>
    <input type="hidden" name="tags" id="tagsField"
           value="{{ old('tags', $model->tags?->pluck('name')->implode(', ')) }}">
    <div class="dropdown-menu w-100 mt-1" id="tagsSuggest"></div>
    <small class="text-muted">يمكنك كتابة أسماء جديدة، أو اختيار اقتراحات موجودة.</small>
  </div>

  <div class="col-12">
    <label class="form-label">مصدر الخبر (رابط)</label>
    <input name="source_url" class="form-control" value="{{ old('source_url',$model->source_url) }}">
  </div>
</div>

@push('head')
<style>
  .dropdown-menu.show{ display:block; visibility:visible; opacity:1; transform:none }
  .dropdown-menu{ display:block; visibility:hidden; opacity:0; transform:translateY(-6px);
    transition:.15s; z-index:2000; max-height:60vh; overflow:auto; }
  #tagsWrap{ position:relative }
</style>
@endpush

@push('scripts')
<script>
(function(){
  const ENDPOINT = "{{ route('admin.ajax.devices') }}"; // أو route('ajax.devices.public')

  const input = document.getElementById('cmpSearch');
  const menu  = document.getElementById('cmpSuggest');
  if(!input || !menu) return;

  let t, hideTimer=null;
  const deb = (fn,ms=220)=>{ clearTimeout(t); t=setTimeout(fn,ms); };

  function buildItem(d){
    const img = d.img ? `<img class="ss-thumb" src="${d.img}" alt="">` : `<i class="bi bi-phone"></i>`;
    return `<button type="button" class="dropdown-item d-flex align-items-center gap-2" data-id="${d.id}">
              ${img}
              <span class="flex-grow-1">${d.name}${d.brand?`<small class="text-muted d-block">${d.brand}</small>`:''}</span>
            </button>`;
  }

  function render(q, data){
    const arr   = Array.isArray(data) ? data : (data.devices || []); // <-- أهم تعديل
    const items = arr.map(buildItem).join('');
    menu.innerHTML = `
      <div class="ss-head">
        <span class="q-badge">${q||'...'}</span>
        <div class="ms-auto d-flex gap-1">
          <a class="btn btn-sm btn-outline-secondary" href="{{ url('/devices') }}?q=${encodeURIComponent(q)}">الكل</a>
        </div>
      </div>
      ${ items || `<div class="p-3 text-center text-muted small">لا توجد نتائج</div>` }
    `;
    menu.classList.add('show');
  }

  async function fetchAndShow(){
    const q = input.value.trim();
    if(!q){ menu.classList.remove('show'); return; }
    menu.innerHTML = `<div class="p-3 text-center text-muted small">جارٍ البحث…</div>`;
    menu.classList.add('show');
    try{
      const res = await fetch(ENDPOINT + "?q=" + encodeURIComponent(q), { headers:{'X-Requested-With':'XMLHttpRequest'} });
      render(q, await res.json());
    }catch(e){
      menu.innerHTML = `<div class="p-3 text-danger small">تعذّر جلب النتائج</div>`;
    }
  }

  input.addEventListener('input', ()=>deb(fetchAndShow,220));
  input.addEventListener('focus', ()=>deb(fetchAndShow,0));
  input.addEventListener('blur', ()=>{ hideTimer=setTimeout(()=>menu.classList.remove('show'),150); });
  menu.addEventListener('mouseenter', ()=>clearTimeout(hideTimer));
  menu.addEventListener('mouseleave', ()=>{ hideTimer=setTimeout(()=>menu.classList.remove('show'),150); });

  // إضافة الجهاز إلى بارامترات ?d[]
  menu.addEventListener('mousedown', e=>{
    const it = e.target.closest('.dropdown-item');
    if(!it) return;
    e.preventDefault();
    const id = it.dataset.id;
    const url = new URL(location.href);
    const cur = url.searchParams.getAll('d[]').concat(url.searchParams.getAll('d'));
    if(cur.length >= 4) { alert('يمكن مقارنة 4 أجهزة كحد أقصى'); return; }
    if(!cur.includes(id)) url.searchParams.append('d[]', id);
    url.searchParams.delete('page');
    location.href = url.toString();
  });
})();
</script>

@endpush
