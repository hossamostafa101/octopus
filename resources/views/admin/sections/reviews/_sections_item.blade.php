{{-- resources/views/admin/sections/reviews/_sections_item.blade.php --}}

@php
  $langs = ['ar'=>'العربية','en'=>'English','fr'=>'Français'];

  $type  = $sec['type'] ?? 'text';
  $id    = $sec['id']   ?? null;
  $sort  = (int)($sec['sort'] ?? 0);

  $title_i18n   = $sec['title_i18n']   ?? [];
  $content_i18n = $sec['content_i18n'] ?? [];
  $table_i18n   = $sec['table_i18n']   ?? [];

  $img   = $sec['image_path'] ?? null;
  $video = $sec['video_url']  ?? null;
@endphp

<div class="card section-item mb-2" data-type="{{ $type }}" data-index="{{ $idx }}">
  <div class="card-header d-flex align-items-center justify-content-between py-1">
    <div class="d-flex align-items-center gap-2">
      <span class="badge text-bg-dark text-uppercase">{{ $type }}</span>
      <input type="hidden" name="sections[{{ $idx }}][id]"   value="{{ $id }}">
      <input type="hidden" name="sections[{{ $idx }}][type]" value="{{ $type }}">
      <input type="hidden" name="sections[{{ $idx }}][sort]" value="{{ $sort }}">
    </div>
    <div class="d-flex gap-1">
      <button type="button" class="btn btn-sm btn-outline-secondary" data-move-up>↑</button>
      <button type="button" class="btn btn-sm btn-outline-secondary" data-move-down>↓</button>
      <button type="button" class="btn btn-sm btn-outline-danger" data-remove>&times;</button>
    </div>
  </div>

  <div class="card-body pt-2">

    {{-- تبويبات اللغات --}}
    <ul class="nav nav-tabs nav-tabs-sm mb-2" role="tablist">
      @foreach($langs as $lc => $lbl)
        <li class="nav-item" role="presentation">
          <button class="nav-link @if($loop->first) active @endif"
                  data-bs-toggle="tab"
                  data-bs-target="#sec-{{ $idx }}-{{ $lc }}"
                  type="button">
            {{ $lbl }}
          </button>
        </li>
      @endforeach
    </ul>

    <div class="tab-content">
      @foreach($langs as $lc => $lbl)
        @php
          $tVal = $title_i18n[$lc]
              ?? ($lc === 'ar' ? ($sec['title'] ?? '') : '');
          $cVal = $content_i18n[$lc]
              ?? ($lc === 'ar' ? ($sec['content'] ?? '') : '');
          $tbl  = $table_i18n[$lc] ?? null;
        @endphp

        <div class="tab-pane fade @if($loop->first) show active @endif"
             id="sec-{{ $idx }}-{{ $lc }}">

          {{-- عنوان القسم --}}
          <input type="text"
                 name="sections[{{ $idx }}][title][{{ $lc }}]"
                 class="form-control form-control-sm mb-2"
                 placeholder="عنوان القسم ({{ $lbl }})"
                 value="{{ $tVal }}">

          {{-- نص للقسم حسب النوع --}}
          @if($type === 'text')
            <textarea name="sections[{{ $idx }}][content][{{ $lc }}]"
                      rows="4"
                      class="form-control"
                      placeholder="نص القسم ({{ $lbl }})">{{ $cVal }}</textarea>

          @elseif($type === 'heading')
            {{-- عنوان فقط، لا شيء إضافي --}}

          @elseif(in_array($type, ['image','video']))
            {{-- وصف للصورة/الفيديو (اختياري) --}}
            <textarea name="sections[{{ $idx }}][content][{{ $lc }}]"
                      rows="3"
                      class="form-control"
                      placeholder="وصف القسم ({{ $lbl }})">{{ $cVal }}</textarea>

          @elseif($type === 'table')
            {{-- جدول خاص بكل لغة --}}
            <input type="hidden"
                   name="sections[{{ $idx }}][table_json][{{ $lc }}]"
                   class="table-json"
                   value='@json($tbl)'>
            <div class="table-builder border rounded p-2 mt-1"
                 data-locale="{{ $lc }}"></div>
          @endif

        </div>
      @endforeach
    </div>

    {{-- حقول مشتركة غير مترجمة --}}
    @if($type === 'image')
      <div class="mt-3">
        <input type="file" name="sections[{{ $idx }}][image]" accept="image/*" class="form-control">
        @if($img)
          <div class="mt-2">
            <img src="{{ asset($img) }}" class="img-fluid rounded border">
            <input type="hidden" name="sections[{{ $idx }}][image_existing]" value="{{ $img }}">
          </div>
        @endif
      </div>
    @endif

    @if($type === 'video')
      <div class="mt-3">
        <input type="text"
               name="sections[{{ $idx }}][video_url]"
               class="form-control"
               dir="ltr"
               value="{{ $video }}"
               placeholder="https://www.youtube.com/...">
        <div class="form-text small">يدعم watch?v= أو youtu.be أو /embed/.</div>
      </div>
    @endif

  </div>
</div>
