@php
  $a = $article ?? null;
  $dt = old('published_at') ?: optional($a->published_at)->format('Y-m-d\TH:i');
@endphp

<div class="row g-3">
  <div class="col-12 col-lg-8">
    <div class="card mb-3">
      <div class="card-body">
        <div class="mb-2">
          <label class="form-label">العنوان *</label>
          <input name="title" class="form-control" required
                 value="{{ old('title',$a->title) }}">
        </div>

        <div class="mb-2">
          <label class="form-label">الرابط (Slug)</label>
          <input name="slug" class="form-control" dir="ltr"
                 value="{{ old('slug',$a->slug) }}">
          <div class="form-text">يُولّد تلقائيًا لو تُرك فارغًا.</div>
        </div>

        <div class="mb-2">
          <label class="form-label">العنوان الفرعي</label>
          <input name="subtitle" class="form-control"
                 value="{{ old('subtitle',$a->subtitle) }}">
        </div>

        <div class="mb-3">
  <label class="form-label">الوسوم</label>

  <div class="mb-3">
  <label class="form-label">التصنيفات</label>
  <select name="categories[]" class="form-select" multiple>
    @foreach($allCats as $c)
      <option value="{{ $c->id }}"
        @selected( isset($cats) && in_array($c->id, (array)$cats) )>
        {{ $c->name }}
      </option>
    @endforeach
  </select>
  <div class="form-text">يمكن اختيار أكثر من تصنيف.</div>
</div>


  <div class="position-relative">
    <input id="articleTagInput" type="text" class="form-control" placeholder="اكتب للبحث عن وسم…">
    <div id="articleTagMenu" class="dropdown-menu w-100 mt-1"></div>
  </div>

  <div id="articleTagChosen" class="d-flex flex-wrap gap-2 mt-2">
    @isset($tags)
      @foreach(explode(',', $tags) as $t)
        @php $t = trim($t); @endphp
        @if($t !== '')
          <span class="badge bg-secondary">
            {{ $t }}
            <button type="button" class="btn-close btn-close-white btn-close-sm ms-1" data-remove-tag aria-label="remove"></button>
            <input type="hidden" name="tag_names[]" value="{{ $t }}">
          </span>
        @endif
      @endforeach
    @endisset
  </div>

  <div class="form-text">اضغط Enter لإضافة كلمة كوسم جديد إن لم يظهر في النتائج.</div>
</div>

        <div class="mb-2">
          <label class="form-label">وصف مختصر (Excerpt)</label>
          <textarea name="excerpt" class="form-control" rows="3">{{ old('excerpt',$a->excerpt) }}</textarea>
        </div>

        <div class="mb-2">
          <label class="form-label">المحتوى</label>
          <textarea name="body" class="form-control" rows="12">{{ old('body',$a->body) }}</textarea>
        </div>
{{-- in create/edit view --}}
@include('admin.partials.seo_fields', ['model' => $article])  {{-- or $article / $review / $news --}}

      </div>
    </div>
  </div>
  <div class="col-12 col-lg-4">
    <div class="card mb-3">
      <div class="card-body">
        <div class="mb-2">
          <label class="form-label">حالة النشر *</label>
          <select name="status" class="form-select" required>
            @php $st = old('status',$a->status ?? 'draft'); @endphp
            <option value="draft"     {{ $st==='draft'?'selected':'' }}>مسودة</option>
            <option value="published" {{ $st==='published'?'selected':'' }}>منشور</option>
          </select>
        </div>

        <div class="mb-2">
          <label class="form-label">تاريخ/وقت النشر</label>
          <input type="datetime-local" name="published_at" class="form-control"
                 value="{{ $dt }}">
          <div class="form-text">يُضبط تلقائيًا الآن (UTC) إذا الحالة منشور ولم تُحدده.</div>
        </div>

        <div class="mb-2 form-check">
          <input type="checkbox" name="is_featured" id="is_featured" class="form-check-input"
                 value="1" {{ old('is_featured',$a->is_featured ?? false)?'checked':'' }}>
          <label for="is_featured" class="form-check-label">مقال مميّز</label>
        </div>

        <div class="mb-2">
          <label class="form-label">رابط صورة الغلاف</label>
          <input name="cover_image" class="form-control" dir="ltr"
                 value="{{ old('cover_image',$a->cover_image) }}">
          <div class="mt-2">
            @php
              $prev = old('cover_image',$a->cover_image) ?: null;
              if(!$prev && $a?->device?->image_url) $prev = $a->device->image_url;
            @endphp
            @if($prev)
              <img src="{{ $prev }}" class="rounded border" style="width:100%;max-height:180px;object-fit:cover">
            @endif
          </div>
        </div>

        <div class="mb-2">
          <label class="form-label">رابط المصدر (اختياري)</label>
          <input name="source_url" class="form-control" dir="ltr"
                 value="{{ old('source_url',$a->source_url) }}">
        </div>

        <div class="mb-2">
          <label class="form-label">وسوم (مفصولة بفواصل)</label>
          <input name="tags" class="form-control" value="{{ old('tags',$tags ?? '') }}">
        </div>
      </div>
    </div>

    <div class="card mb-3">
      <div class="card-body">
        {{-- Device lookup --}}
        <div class="mb-3">
          <label class="form-label">الجهاز المرتبط (اختياري)</label>
          <input type="hidden" name="device_id" id="device_id" value="{{ old('device_id',$a->device_id) }}">
          <div class="position-relative">
            <input id="device_search" class="form-control" autocomplete="off"
                   value="{{ old('device_name', $a->device->name ?? '') }}"
                   placeholder="ابحث عن جهاز…">
            <div id="device_suggest" class="dropdown-menu w-100 mt-1"></div>
          </div>
          @if($a?->device)
            <div class="small text-muted mt-1">مختار: {{ $a->device->name }}</div>
          @endif
        </div>

        {{-- Brand lookup (اختياري — فعّل endpoint للبراندات) --}}
        <div class="mb-2">
          <label class="form-label">البراند (اختياري)</label>
          <input type="hidden" name="brand_id" id="brand_id" value="{{ old('brand_id',$a->brand_id) }}">
          <div class="position-relative">
            <input id="brand_search" class="form-control" autocomplete="off"
                   value="{{ old('brand_name', $a->brand->name ?? '') }}"
                   placeholder="ابحث عن براند…">
            <div id="brand_suggest" class="dropdown-menu w-100 mt-1"></div>
          </div>
        </div>

      </div>
    </div>

    <div class="d-grid gap-2">
      <button class="btn btn-success btn-lg">حفظ</button>
    </div>
  </div>
</div>

{{-- ===== Suggest dropdown CSS (خفيف) ===== --}}
<style>
  .dropdown-menu.show{ display:block; }
  .ad-suggest .item{ display:flex; align-items:center; gap:.5rem; padding:.45rem .6rem; }
  .ad-suggest .thumb{ width:34px; height:34px; object-fit:contain; background:#f8f9fa; border:1px solid #eef0f2; border-radius:.35rem }
  .ad-suggest .title{ font-weight:600; font-size:.9rem }
  .ad-suggest .meta{ color:#6c757d; font-size:.8rem }
</style>

{{-- ===== AJAX lookup (Devices + Brands) ===== --}}
<script>
(function(){
  @push('scripts')
<script>
(function(){
  const ENDPOINT = "{{ route('admin.ajax.article-tags') }}";
  const inp  = document.getElementById('articleTagInput');
  const menu = document.getElementById('articleTagMenu');
  const box  = document.getElementById('articleTagChosen');
  if(!inp || !menu || !box) return;

  let t, hideTimer=null;
  const deb = (fn,ms=220)=>{ clearTimeout(t); t=setTimeout(fn,ms); };

  function addTag(name){
    name = (name||'').trim(); if(!name) return;
    // منع التكرار
    const exists = Array.from(box.querySelectorAll('input[name="tag_names[]"]'))
      .some(i => i.value.toLowerCase() === name.toLowerCase());
    if(exists) return;

    const pill = document.createElement('span');
    pill.className = 'badge bg-secondary';
    pill.innerHTML =
      `${name} <button type="button" class="btn-close btn-close-white btn-close-sm ms-1" data-remove-tag aria-label="remove"></button>` +
      `<input type="hidden" name="tag_names[]" value="${name}">`;
    box.appendChild(pill);
    inp.value = ''; menu.classList.remove('show');
  }

  function render(list){
    menu.innerHTML = list.length
      ? list.map(it=>`<button type="button" class="dropdown-item" data-name="${it.name}">${it.name}</button>`).join('')
      : `<div class="dropdown-item text-muted">لا نتائج</div>`;
    menu.classList.add('show');
  }

  async function search(){
    const q = inp.value.trim();
    if(!q){ menu.classList.remove('show'); return; }
    menu.innerHTML = `<div class="dropdown-item text-muted">جارٍ البحث…</div>`;
    menu.classList.add('show');
    try{
      const r = await fetch(ENDPOINT+'?q='+encodeURIComponent(q),{headers:{'X-Requested-With':'XMLHttpRequest'}});
      render(r.ok ? await r.json() : []);
    }catch{ render([]); }
  }

  inp.addEventListener('input', ()=>deb(search,220));
  inp.addEventListener('focus', ()=>deb(search,0));
  inp.addEventListener('keydown', e=>{
    if(e.key === 'Enter'){
      e.preventDefault();
      addTag(inp.value);
    }
  });

  menu.addEventListener('mousedown', e=>{
    const it = e.target.closest('.dropdown-item'); if(!it) return;
    e.preventDefault(); addTag(it.dataset.name);
  });

  inp.addEventListener('blur', ()=>{ hideTimer=setTimeout(()=>menu.classList.remove('show'),150); });
  menu.addEventListener('mouseenter', ()=>clearTimeout(hideTimer));
  menu.addEventListener('mouseleave', ()=>{ hideTimer=setTimeout(()=>menu.classList.remove('show'),150); });

  box.addEventListener('click', e=>{
    if(e.target.matches('[data-remove-tag]')) e.target.closest('.badge').remove();
  });
})();
</script>
@endpush
</script>
