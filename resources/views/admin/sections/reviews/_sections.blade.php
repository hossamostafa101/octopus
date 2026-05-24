{{-- resources/views/admin/sections/reviews/_sections.blade.php --}}
@php
  $sections = $review->relationLoaded('sections')
      ? $review->sections
      : ($review->sections ?? collect());
@endphp

<div class="card mb-3">
  <div class="card-header d-flex align-items-center justify-content-between">
    <strong>المحتوى التفصيلي (Sections)</strong>
    <div class="btn-group">
      <button type="button" class="btn btn-sm btn-outline-secondary" data-add-section="heading">+ عنوان</button>
      <button type="button" class="btn btn-sm btn-outline-secondary" data-add-section="text">+ نص</button>
      <button type="button" class="btn btn-sm btn-outline-secondary" data-add-section="image">+ صورة</button>
      <button type="button" class="btn btn-sm btn-outline-secondary" data-add-section="video">+ يوتيوب</button>
      <button type="button" class="btn btn-sm btn-primary"           data-add-section="table">+ جدول</button>
    </div>
  </div>

  <div class="card-body">
    <div id="sectionsWrap" class="vstack gap-3">
      @php $secs = old('sections', $sections?->toArray() ?? []); @endphp
      @foreach($secs as $i => $s)
        @include('admin.sections.reviews._sections_item', ['idx' => $i, 'sec' => $s])
      @endforeach
    </div>

    <div class="small text-muted mt-2">
      يمكنك إعادة الترتيب بالسهمين ↑ ↓، أو حذف القسم. سيتم الحفظ حسب ترتيب الظهور.
    </div>
  </div>
</div>

{{-- Template لقسم جديد --}}
<template id="tpl-section">
  @include('admin.sections.reviews._sections_item', ['idx' => '__IDX__', 'sec' => []])
</template>



@push('head')
<style>
    .sec-item{ border:1px solid #e9ecef; border-radius:.5rem; padding:.75rem }
  .sec-head{ display:flex; gap:.5rem; align-items:center; }
  .sec-type{ width:140px }
  .sec-actions{ margin-inline-start:auto; display:flex; gap:.25rem }
  .sec-body{ margin-top:.6rem }
  .sec-body textarea{ min-height: 120px }
  .sec-preview{ max-width:100%; border:1px solid #e9ecef; border-radius:.5rem }
  .sec-move{ width:30px }
  
  .section-item{ border-radius:.5rem; }
  .section-item .card-header{ background:#f8f9fa; }
  .table-builder input{ font-size:.8rem; }
</style>
@endpush

@push('scripts')
<script>
// (function(){
//   if (window.__rvSectionsInited) return;   // يمنع الربط المزدوج
//   window.__rvSectionsInited = true;
//   const wrap = document.getElementById('sectionsWrap');
//   if(!wrap) return;

//   // إضافة قسم جديد
//   document.querySelectorAll('[data-add-section]').forEach(btn=>{
//     btn.addEventListener('click', ()=>{
//       const type = btn.getAttribute('data-add-section');
//       const idx  = Date.now(); // مؤقت
//       const html = `
//         <div class="card section-item" data-type="${type}">
//           <div class="card-header d-flex align-items-center justify-content-between">
//             <div class="d-flex align-items-center gap-2">
//               <span class="badge text-bg-light">${type.toUpperCase()}</span>
//               <input name="sections[${idx}][type]" type="hidden" value="${type}">
//               <input name="sections[${idx}][sort]" type="hidden" value="${idx}">
//               <input name="sections[${idx}][title]" class="form-control form-control-sm" placeholder="عنوان القسم (اختياري)" style="min-width:260px">
//             </div>
//             <div class="d-flex gap-2">
//               <button type="button" class="btn btn-sm btn-outline-secondary" data-move-up>↑</button>
//               <button type="button" class="btn btn-sm btn-outline-secondary" data-move-down>↓</button>
//               <button type="button" class="btn btn-sm btn-outline-danger" data-remove>&times;</button>
//             </div>
//           </div>
//           <div class="card-body">
//             ${ type==='heading' ? `
//               <div class="text-muted small">قسم عنوان فقط.</div>
//             ` : type==='text' ? `
//               <textarea name="sections[${idx}][text]" rows="5" class="form-control" placeholder="نص القسم…"></textarea>
//             ` : type==='image' ? `
//               <input type="file" name="sections[${idx}][image]" accept="image/*" class="form-control">
//             ` : type==='video' ? `
//               <input name="sections[${idx}][video_url]" class="form-control" dir="ltr" placeholder="https://youtube.com/...">
//             ` : type==='table' ? `
//               <input type="hidden" name="sections[${idx}][table_json]" class="table-json"
//                      value='${JSON.stringify({columns:["البند","القيمة"],rows:[["",""],["",""]]})}'>
//               <div class="d-flex justify-content-between align-items-center mb-2">
//                 <div class="fw-semibold">محرّر الجدول</div>
//                 <div class="btn-group">
//                   <button type="button" class="btn btn-sm btn-outline-secondary" data-add-col>+ عمود</button>
//                   <button type="button" class="btn btn-sm btn-outline-secondary" data-add-row>+ صف</button>
//                 </div>
//               </div>
//               <div class="table-builder border rounded p-2" dir="rtl"></div>
//             ` : ``}
//           </div>
//         </div>`;
//       const holder = document.createElement('div');
//       holder.innerHTML = html.trim();
//       const el = holder.firstElementChild;
//       wrap.appendChild(el);
//       if (type==='table') initTableBuilder(el);
//       renumber();
//     });
//   });

//   // حذف/تحريك + إعادة الترقيم
//   wrap.addEventListener('click', (e)=>{
//     const card = e.target.closest('.section-item');
//     if(!card) return;

//     if (e.target.matches('[data-remove]')) {
//       card.remove();
//       renumber();
//       return;
//     }
//     if (e.target.matches('[data-move-up]')) {
//       const prev = card.previousElementSibling;
//       if(prev){ wrap.insertBefore(card, prev); renumber(); }
//       return;
//     }
//     if (e.target.matches('[data-move-down]')) {
//       const next = card.nextElementSibling;
//       if(next){ wrap.insertBefore(next, card); renumber(); }
//       return;
//     }
//   });

//   function renumber(){
//     [...wrap.querySelectorAll('.section-item')].forEach((el,i)=>{
//       const sort = el.querySelector('input[name$="[sort]"]');
//       if(sort) sort.value = (i+1)*10;
//     });
//   }

//   // ==== Table Builder (يحفظ JSON لا HTML) ====
//   function initTableBuilder(card){
//     const hidden = card.querySelector('.table-json');
//     const host   = card.querySelector('.table-builder');
//     if(!hidden || !host) return;

//     function load(){ try{ return JSON.parse(hidden.value||'null')||{columns:["البند","القيمة"],rows:[["",""],["",""]]}; }catch{ return {columns:["البند","القيمة"],rows:[["",""],["",""]]}; } }
//     function sync(d){ hidden.value = JSON.stringify(d); }

//     function render(){
//       const d = load();
//       host.innerHTML='';

//       // الأعمدة
//       const head = document.createElement('div');
//       head.className='d-flex flex-wrap gap-2 mb-2';
//       d.columns.forEach((c,ci)=>{
//         const g=document.createElement('div'); g.className='d-flex align-items-center gap-1';
//         const inp=document.createElement('input');
//         inp.className='form-control form-control-sm'; inp.style.maxWidth='220px';
//         inp.placeholder=`عمود ${ci+1}`; inp.value=c||'';
//         inp.addEventListener('input',()=>{ const t=load(); t.columns[ci]=inp.value; sync(t); });
//         const del=document.createElement('button');
//         del.type='button'; del.className='btn btn-sm btn-outline-danger'; del.textContent='حذف عمود';
//         del.addEventListener('click',()=>{ const t=load(); if(t.columns.length<=1) return;
//           t.columns.splice(ci,1); t.rows.forEach(r=>r.splice(ci,1)); sync(t); render(); });
//         g.appendChild(inp); g.appendChild(del); head.appendChild(g);
//       });
//       host.appendChild(head);

//       // الصفوف
//       const body=document.createElement('div'); body.className='vstack gap-2';
//       d.rows.forEach((row,ri)=>{
//         const line=document.createElement('div'); line.className='d-flex flex-wrap gap-2 align-items-center';
//         row.forEach((cell,ci)=>{
//           const inp=document.createElement('input'); inp.className='form-control form-control-sm'; inp.style.minWidth='160px';
//           inp.placeholder=d.columns[ci]||'قيمة'; inp.value=cell||'';
//           inp.addEventListener('input',()=>{ const t=load(); t.rows[ri][ci]=inp.value; sync(t); });
//           line.appendChild(inp);
//         });
//         const del=document.createElement('button'); del.type='button'; del.className='btn btn-sm btn-outline-danger'; del.textContent='حذف صف';
//         del.addEventListener('click',()=>{ const t=load(); if(t.rows.length<=1) return; t.rows.splice(ri,1); sync(t); render(); });
//         line.appendChild(del); body.appendChild(line);
//       });
//       host.appendChild(body);

//       // أزرار عامة
//       const bar=document.createElement('div'); bar.className='d-flex gap-2 mt-2';
//       const addR=document.createElement('button'); addR.type='button'; addR.className='btn btn-sm btn-outline-secondary'; addR.textContent='+ صف';
//       addR.addEventListener('click',()=>{ const t=load(); t.rows.push(new Array(t.columns.length).fill('')); sync(t); render(); });
//       const addC=document.createElement('button'); addC.type='button'; addC.className='btn btn-sm btn-outline-secondary'; addC.textContent='+ عمود';
//       addC.addEventListener('click',()=>{ const t=load(); t.columns.push(''); t.rows.forEach(r=>r.push('')); sync(t); render(); });
//       bar.appendChild(addR); bar.appendChild(addC); host.appendChild(bar);
//     }

//     render();
//   }

//   // فعّل المُحرّر للأقسام الموجودة عند التحميل
//   wrap.querySelectorAll('.section-item[data-type="table"]').forEach(initTableBuilder);
// })();







(function(){
  if (window.__rvSectionsInited) return;
  window.__rvSectionsInited = true;

  const wrap = document.getElementById('sectionsWrap');
  const tplEl = document.getElementById('tpl-section');
  if (!wrap || !tplEl) return;
  const tplHtml = tplEl.innerHTML.trim();

  // إنشاء سكشن جديد من الـ template
  function addSection(type){
    const idx = Date.now(); // index مؤقت
    let html = tplHtml.replace(/__IDX__/g, idx);
    const holder = document.createElement('div');
    holder.innerHTML = html;
    const card = holder.firstElementChild;

    // ضبط النوع
    card.dataset.type = type;
    const typeInput = card.querySelector('.sec-type-input');
    const typeLabel = card.querySelector('.sec-type-label');
    if (typeInput) typeInput.value = type;
    if (typeLabel) typeLabel.textContent = type.toUpperCase();

    toggleFields(card);
    initTables(card);
    initTableBuilder(card);

    wrap.appendChild(card);
    renumber();
  }

  // إظهار/إخفاء الحقول حسب النوع
  function toggleFields(card){
    const typeInput = card.querySelector('.sec-type-input');
    const type = (card.dataset.type || (typeInput ? typeInput.value : '') || 'text').trim();

    card.dataset.type = type;
    if (typeInput) typeInput.value = type;

    card.querySelectorAll('[data-for]').forEach(el => {
      const list = (el.dataset.for || '').split(',').map(s => s.trim());
      el.style.display = list.includes(type) ? '' : 'none';
    });

    if (type === 'table') initTableBuilder(card);
  }

  // ترقيم sort
  function renumber(){
    wrap.querySelectorAll('.section-item').forEach((card, i) => {
      const sort = card.querySelector('.sec-sort-input');
      if (sort) sort.value = (i+1)*10;
    });
  }

  // Table builders (لكل لغة داخل الكارت)
  function initTables(card){
    card.querySelectorAll('.table-builder').forEach(builder => {
      if (builder.dataset.inited === '1') return;
      const locale = builder.dataset.locale;
      const hidden = card.querySelector('.table-json-lang[data-locale="'+locale+'"]');
      if (!hidden) return;
      builder.dataset.inited = '1';

      function load(){
        try {
          return JSON.parse(hidden.value || 'null') || {columns:["البند","القيمة"],rows:[["",""],["",""]]};
        } catch(e){
          return {columns:["البند","القيمة"],rows:[["",""],["",""]]};
        }
      }
      function sync(d){ hidden.value = JSON.stringify(d); }

      function render(){
        const d = load();
        builder.innerHTML = '';

        // الأعمدة
        const head = document.createElement('div');
        head.className = 'd-flex flex-wrap gap-2 mb-2';
        d.columns.forEach((c,ci)=>{
          const group = document.createElement('div');
          group.className = 'd-flex align-items-center gap-1';

          const inp = document.createElement('input');
          inp.className = 'form-control form-control-sm';
          inp.style.maxWidth = '200px';
          inp.placeholder = 'عمود ' + (ci+1);
          inp.value = c || '';
          inp.addEventListener('input', ()=>{
            const x = load(); x.columns[ci] = inp.value; sync(x);
          });

          const del = document.createElement('button');
          del.type = 'button';
          del.className = 'btn btn-sm btn-outline-danger';
          del.textContent = '✕';
          del.addEventListener('click', ()=>{
            const x = load();
            if (x.columns.length <= 1) return;
            x.columns.splice(ci,1);
            x.rows.forEach(r=>r.splice(ci,1));
            sync(x); render();
          });

          group.appendChild(inp);
          group.appendChild(del);
          head.appendChild(group);
        });
        builder.appendChild(head);

        // الصفوف
        const body = document.createElement('div');
        body.className = 'vstack gap-2';
        d.rows.forEach((row,ri)=>{
          const line = document.createElement('div');
          line.className = 'd-flex flex-wrap gap-2 align-items-center';
          row.forEach((cell,ci)=>{
            const inp = document.createElement('input');
            inp.className = 'form-control form-control-sm';
            inp.style.minWidth = '140px';
            inp.placeholder = d.columns[ci] || 'قيمة';
            inp.value = cell || '';
            inp.addEventListener('input', ()=>{
              const x = load(); x.rows[ri][ci] = inp.value; sync(x);
            });
            line.appendChild(inp);
          });
          const del = document.createElement('button');
          del.type = 'button';
          del.className = 'btn btn-sm btn-outline-danger';
          del.textContent = '✕';
          del.addEventListener('click', ()=>{
            const x = load();
            if (x.rows.length <= 1) return;
            x.rows.splice(ri,1); sync(x); render();
          });
          line.appendChild(del);
          body.appendChild(line);
        });
        builder.appendChild(body);

        // أزرار إضافة
        const bar = document.createElement('div');
        bar.className = 'd-flex gap-2 mt-2';
        const addRow = document.createElement('button');
        addRow.type = 'button';
        addRow.className = 'btn btn-sm btn-outline-secondary';
        addRow.textContent = '+ صف';
        addRow.addEventListener('click', ()=>{
          const x = load();
          x.rows.push(new Array(x.columns.length).fill(''));
          sync(x); render();
        });
        const addCol = document.createElement('button');
        addCol.type = 'button';
        addCol.className = 'btn btn-sm btn-outline-secondary';
        addCol.textContent = '+ عمود';
        addCol.addEventListener('click', ()=>{
          const x = load();
          x.columns.push('');
          x.rows.forEach(r=>r.push(''));
          sync(x); render();
        });
        bar.appendChild(addRow);
        bar.appendChild(addCol);
        builder.appendChild(bar);
      }

      render();
    });
  }

  function initTableBuilder(card){
  const hidden = card.querySelector('.table-json');
  const host   = card.querySelector('.table-builder');
  if (!hidden || !host) return;

  function defaultTable(){
    return {columns: ["البند","القيمة"], rows: [["",""],["",""]]};
  }

  function load(){
    const raw = (hidden.value || '').trim();
    if (!raw) return defaultTable();

    try {
      let data = JSON.parse(raw);

      // لو طلع سترينج جواه JSON (الحالات القديمة / الـ double-encode)
      if (typeof data === 'string') {
        try {
          data = JSON.parse(data);
        } catch (e) {
          return defaultTable();
        }
      }

      if (!data || typeof data !== 'object') return defaultTable();
      if (!Array.isArray(data.columns) || !Array.isArray(data.rows)) return defaultTable();

      return data;
    } catch (e) {
      return defaultTable();
    }
  }

  function sync(d){
    hidden.value = JSON.stringify(d);
  }

  function render(){
    const d = load();
    host.innerHTML = '';

    // ===== الأعمدة =====
    const head = document.createElement('div');
    head.className = 'd-flex flex-wrap gap-2 mb-2';
    d.columns.forEach((c, ci) => {
      const g   = document.createElement('div');
      g.className = 'd-flex align-items-center gap-1';

      const inp = document.createElement('input');
      inp.className = 'form-control form-control-sm';
      inp.style.maxWidth = '220px';
      inp.placeholder = `عمود ${ci+1}`;
      inp.value = c || '';
      inp.addEventListener('input', () => {
        const t = load();
        t.columns[ci] = inp.value;
        sync(t);
      });

      const del = document.createElement('button');
      del.type = 'button';
      del.className = 'btn btn-sm btn-outline-danger';
      del.textContent = 'حذف';
      del.addEventListener('click', () => {
        const t = load();
        if (t.columns.length <= 1) return;
        t.columns.splice(ci,1);
        t.rows.forEach(r => r.splice(ci,1));
        sync(t);
        render();
      });

      g.appendChild(inp);
      g.appendChild(del);
      head.appendChild(g);
    });
    host.appendChild(head);

    // ===== الصفوف =====
    const body = document.createElement('div');
    body.className = 'vstack gap-2';
    d.rows.forEach((row, ri) => {
      const line = document.createElement('div');
      line.className = 'd-flex flex-wrap gap-2 align-items-center';

      row.forEach((cell, ci) => {
        const inp = document.createElement('input');
        inp.className = 'form-control form-control-sm';
        inp.style.minWidth = '160px';
        inp.placeholder = d.columns[ci] || 'قيمة';
        inp.value = cell || '';
        inp.addEventListener('input', () => {
          const t = load();
          t.rows[ri][ci] = inp.value;
          sync(t);
        });
        line.appendChild(inp);
      });

      const del = document.createElement('button');
      del.type = 'button';
      del.className = 'btn btn-sm btn-outline-danger';
      del.textContent = 'حذف صف';
      del.addEventListener('click', () => {
        const t = load();
        if (t.rows.length <= 1) return;
        t.rows.splice(ri,1);
        sync(t);
        render();
      });

      line.appendChild(del);
      body.appendChild(line);
    });
    host.appendChild(body);

    // ===== أزرار عامة =====
    const bar = document.createElement('div');
    bar.className = 'd-flex gap-2 mt-2';

    const addR = document.createElement('button');
    addR.type = 'button';
    addR.className = 'btn btn-sm btn-outline-secondary';
    addR.textContent = '+ صف';
    addR.addEventListener('click', () => {
      const t = load();
      t.rows.push(new Array(t.columns.length).fill(''));
      sync(t);
      render();
    });

    const addC = document.createElement('button');
    addC.type = 'button';
    addC.className = 'btn btn-sm btn-outline-secondary';
    addC.textContent = '+ عمود';
    addC.addEventListener('click', () => {
      const t = load();
      t.columns.push('');
      t.rows.forEach(r => r.push(''));
      sync(t);
      render();
    });

    bar.appendChild(addR);
    bar.appendChild(addC);
    host.appendChild(bar);
  }

  render();
}


  // أزرار إضافة سكشن
  document.querySelectorAll('[data-add-section]').forEach(btn => {
    btn.addEventListener('click', () => {
      addSection(btn.dataset.addSection || 'text');
    });
  });

  // سكشنات موجودة من قبل
  wrap.querySelectorAll('.section-item').forEach(card => {
    toggleFields(card);
    initTables(card);
  });

  // حذف / تحريك
  wrap.addEventListener('click', e => {
    const card = e.target.closest('.section-item');
    if (!card) return;

    if (e.target.matches('[data-remove]')) {
      card.remove();
      renumber();
    }
    if (e.target.matches('[data-move-up]')) {
      const prev = card.previousElementSibling;
      if (prev) { wrap.insertBefore(card, prev); renumber(); }
    }
    if (e.target.matches('[data-move-down]')) {
      const next = card.nextElementSibling;
      if (next) { wrap.insertBefore(next, card.nextElementSibling); renumber(); }
    }
  });

})();

</script>
@endpush

