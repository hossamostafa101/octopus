@php $d = $device ?? null; @endphp

@if ($errors->any())
  <div class="alert alert-danger">
    <div class="fw-bold mb-1">تحقق من الأخطاء:</div>
    <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  </div>
@endif

<div class="row g-3">

  {{-- ========= Basic ========= --}}
  <div class="col-md-4">
    <label class="form-label">العلامة</label>
    <select name="brand_id" class="form-select" required>
      <option value="">— اختر —</option>
      @foreach($brands as $b)
        <option value="{{ $b->id }}" @selected(old('brand_id', $d->brand_id ?? '')==$b->id)>{{ $b->name }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-5">
    <label class="form-label">اسم الجهاز</label>
    <input name="name" value="{{ old('name', $d->name ?? '') }}" class="form-control" required>
  </div>
  <div class="col-md-3">
    <label class="form-label">كود الموديل</label>
    <input name="model_code" value="{{ old('model_code', $d->model_code ?? '') }}" class="form-control">
  </div>

  <div class="col-md-3">
    <label class="form-label">سنة الإعلان</label>
    <input type="number" name="announced" value="{{ old('announced', $d->announced ?? '') }}" class="form-control">
  </div>
  <div class="col-md-3">
    <label class="form-label">الحالة</label>
    <input name="status" value="{{ old('status', $d->status ?? '') }}" class="form-control" placeholder="Available / Canceled / Rumored">
  </div>

  {{-- ========= General (new) ========= --}}
  <div class="col-12"><hr class="my-2"><div class="fw-bold">بيانات عامة</div></div>
  <div class="col-md-3">
    <label class="form-label">الفئة</label>
    <input name="category" value="{{ old('category', $d->category ?? '') }}" class="form-control" placeholder="Smartphone / Tablet">
  </div>
  <div class="col-md-3">
    <label class="form-label">تاريخ الإصدار</label>
    <input type="date" name="released_at" value="{{ old('released_at', optional($d->released_at ?? null)->format('Y-m-d')) }}" class="form-control">
  </div>
  <div class="col-md-3">
    <label class="form-label">الأسواق (مناطق)</label>
    <input type="text" class="form-control to-array" data-array-name="market_regions"
           placeholder="مثال: الصين, الهند"
           value="{{ old('market_regions') ? implode(', ', (array)old('market_regions')) : (isset($d)? implode(', ', (array)$d->market_regions ?? []) : '') }}">
  </div>
  <div class="col-md-3">
    <label class="form-label">الأسواق (دول)</label>
    <input type="text" class="form-control to-array" data-array-name="market_countries"
           placeholder="مثال: China, India"
           value="{{ old('market_countries') ? implode(', ', (array)old('market_countries')) : (isset($d)? implode(', ', (array)$d->market_countries ?? []) : '') }}">
  </div>
  <div class="col-md-6">
    <label class="form-label">الألوان</label>
    <input type="text" class="form-control to-array" data-array-name="colors"
           placeholder="أسود, أزرق, أخضر"
           value="{{ old('colors') ? implode(', ', (array)old('colors')) : (isset($d)? implode(', ', (array)$d->colors ?? []) : '') }}">
  </div>

  {{-- ========= Display ========= --}}
  <div class="col-12"><hr class="my-2"><div class="fw-bold">الشاشة</div></div>
  <div class="col-md-3">
    <label class="form-label">المقاس (")</label>
    <input type="number" step="0.01" name="display_size_in" value="{{ old('display_size_in', $d->display_size_in ?? '') }}" class="form-control">
  </div>
  <div class="col-md-3">
    <label class="form-label">التردد (Hz)</label>
    <input type="number" name="display_refresh_hz" value="{{ old('display_refresh_hz', $d->display_refresh_hz ?? '') }}" class="form-control">
  </div>
  <div class="col-md-6">
    <label class="form-label">الدقة</label>
    <input name="display_resolution" value="{{ old('display_resolution', $d->display_resolution ?? '') }}" class="form-control" placeholder="1080x2400">
  </div>

  {{-- Display (new extras) --}}
  <div class="col-md-3"><label class="form-label">نوع الشاشة</label><input name="display_type" value="{{ old('display_type', $d->display_type ?? '') }}" class="form-control" placeholder="AMOLED / IPS / LTPO…"></div>
  <div class="col-md-3"><label class="form-label">الأبعاد (نسبة)</label><input name="display_aspect_ratio" value="{{ old('display_aspect_ratio', $d->display_aspect_ratio ?? '') }}" class="form-control" placeholder="19.5:9"></div>
  <div class="col-md-3"><label class="form-label">نسبة الشاشة للجسم %</label><input type="number" step="0.01" name="display_coverage_pct" value="{{ old('display_coverage_pct', $d->display_coverage_pct ?? '') }}" class="form-control"></div>
  <div class="col-md-3"><label class="form-label">كثافة البيكسلات (ppi)</label><input type="number" name="display_ppi" value="{{ old('display_ppi', $d->display_ppi ?? '') }}" class="form-control"></div>
  <div class="col-md-3"><label class="form-label">السطوع الأقصى (nits)</label><input type="number" name="display_brightness_peak_nits" value="{{ old('display_brightness_peak_nits', $d->display_brightness_peak_nits ?? '') }}" class="form-control"></div>
  <div class="col-md-3"><label class="form-label">معدل الوميض PWM (Hz)</label><input type="number" name="display_pwm_hz" value="{{ old('display_pwm_hz', $d->display_pwm_hz ?? '') }}" class="form-control"></div>
  <div class="col-md-3"><label class="form-label">معدل اللمس (Hz)</label><input type="number" name="touch_sampling_hz" value="{{ old('touch_sampling_hz', $d->touch_sampling_hz ?? '') }}" class="form-control"></div>
  <div class="col-md-3"><label class="form-label">طبقة الحماية</label><input name="display_protection" value="{{ old('display_protection', $d->display_protection ?? '') }}" class="form-control" placeholder="Gorilla Glass Victus…"></div>
  <div class="col-md-12">
    <label class="form-label">وظائف/خيارات الشاشة</label>
    <input type="text" class="form-control to-array" data-array-name="display_extras"
           placeholder="Always-on, HDR10+, Dolby Vision…"
           value="{{ old('display_extras') ? implode(', ', (array)old('display_extras')) : (isset($d)? implode(', ', (array)$d->display_extras ?? []) : '') }}">
  </div>

  {{-- ========= Platform ========= --}}
  <div class="col-12"><hr class="my-2"><div class="fw-bold">المنصة</div></div>
  <div class="col-md-3"><label class="form-label">النظام</label><input name="os" value="{{ old('os', $d->os ?? '') }}" class="form-control"></div>
  <div class="col-md-3"><label class="form-label">واجهة النظام</label><input name="ui_skin" value="{{ old('ui_skin', $d->ui_skin ?? '') }}" class="form-control" placeholder="HyperOS / OneUI…"></div>
  <div class="col-md-3"><label class="form-label">الشيبست</label><input name="chipset" value="{{ old('chipset', $d->chipset ?? '') }}" class="form-control"></div>
  <div class="col-md-3"><label class="form-label">CPU</label><input name="cpu" value="{{ old('cpu', $d->cpu ?? '') }}" class="form-control"></div>
  <div class="col-md-3"><label class="form-label">GPU</label><input name="gpu" value="{{ old('gpu', $d->gpu ?? '') }}" class="form-control"></div>

  {{-- Platform (new extras) --}}
  <div class="col-md-2"><label class="form-label">دقة التصنيع (nm)</label><input type="number" name="process_nm" value="{{ old('process_nm', $d->process_nm ?? '') }}" class="form-control"></div>
  <div class="col-md-2"><label class="form-label">عدد الأنوية</label><input type="number" name="cpu_cores" value="{{ old('cpu_cores', $d->cpu_cores ?? '') }}" class="form-control"></div>
  <div class="col-md-2"><label class="form-label">تردد أقصى (GHz)</label><input type="number" step="0.01" name="cpu_max_ghz" value="{{ old('cpu_max_ghz', $d->cpu_max_ghz ?? '') }}" class="form-control"></div>
  <div class="col-md-3"><label class="form-label">نوع الرام</label><input name="ram_type" value="{{ old('ram_type', $d->ram_type ?? '') }}" class="form-control" placeholder="LPDDR5x…"></div>
  <div class="col-md-3"><label class="form-label">نوع التخزين</label><input name="storage_type" value="{{ old('storage_type', $d->storage_type ?? '') }}" class="form-control" placeholder="UFS 4.1 / eMMC 5.1"></div>

  {{-- ========= Memory / Battery (existing) ========= --}}
  <div class="col-12"><hr class="my-2"><div class="fw-bold">الذاكرة/البطارية</div></div>
  <div class="col-md-3"><label class="form-label">RAM (MB)</label><input type="number" name="ram_mb" value="{{ old('ram_mb', $d->ram_mb ?? '') }}" class="form-control"></div>
  <div class="col-md-3"><label class="form-label">Storage (GB)</label><input type="number" name="storage_gb" value="{{ old('storage_gb', $d->storage_gb ?? '') }}" class="form-control"></div>
  <div class="col-md-3"><label class="form-label">بطاقة ذاكرة خارجية</label>
    <select name="external_sd" class="form-select">
      <option value="">—</option>
      <option value="1" @selected(old('external_sd', $d->external_sd ?? null)==='1' || old('external_sd', $d->external_sd ?? null)===1)>يدعم</option>
      <option value="0" @selected(old('external_sd', $d->external_sd ?? null)==='0' || old('external_sd', $d->external_sd ?? null)===0)>لا يدعم</option>
    </select>
  </div>
  <div class="col-md-3"><label class="form-label">Battery (mAh)</label><input type="number" name="battery_mah" value="{{ old('battery_mah', $d->battery_mah ?? '') }}" class="form-control"></div>

  {{-- ========= Cameras ========= --}}
  <div class="col-12"><hr class="my-2"><div class="fw-bold">الكاميرات</div></div>
  <div class="col-md-3"><label class="form-label">الكاميرا الخلفية (MP)</label><input name="camera_main_mp" value="{{ old('camera_main_mp', $d->camera_main_mp ?? '') }}" class="form-control" placeholder="مثال: 50+12+10"></div>
  <div class="col-md-2"><label class="form-label">عدد الخلفيات</label><input type="number" name="rear_cams_count" value="{{ old('rear_cams_count', $d->rear_cams_count ?? '') }}" class="form-control"></div>
  <div class="col-md-2"><label class="form-label">عدد السيلفي</label><input type="number" name="selfie_cams_count" value="{{ old('selfie_cams_count', $d->selfie_cams_count ?? '') }}" class="form-control"></div>
  <div class="col-md-2"><label class="form-label">سيلفي (MP)</label><input name="camera_selfie_mp" value="{{ old('camera_selfie_mp', $d->camera_selfie_mp ?? '') }}" class="form-control"></div>
  <div class="col-md-3"><label class="form-label">زووم بصري (x)</label><input type="number" step="0.1" name="rear_optical_zoom_x" value="{{ old('rear_optical_zoom_x', $d->rear_optical_zoom_x ?? '') }}" class="form-control"></div>

  <div class="col-md-3"><label class="form-label">OIS</label>
    <select name="rear_ois" class="form-select">
      <option value="">—</option>
      <option value="1" @selected(old('rear_ois', $d->rear_ois ?? null)==='1' || old('rear_ois', $d->rear_ois ?? null)===1)>نعم</option>
      <option value="0" @selected(old('rear_ois', $d->rear_ois ?? null)==='0' || old('rear_ois', $d->rear_ois ?? null)===0)>لا</option>
    </select>
  </div>
  <div class="col-md-3"><label class="form-label">EIS</label>
    <select name="rear_eis" class="form-select">
      <option value="">—</option>
      <option value="1" @selected(old('rear_eis', $d->rear_eis ?? null)==='1' || old('rear_eis', $d->rear_eis ?? null)===1)>نعم</option>
      <option value="0" @selected(old('rear_eis', $d->rear_eis ?? null)==='0' || old('rear_eis', $d->rear_eis ?? null)===0)>لا</option>
    </select>
  </div>
  <div class="col-md-3"><label class="form-label">فيديو (خلفي)</label><input name="video_rear" value="{{ old('video_rear', $d->video_rear ?? '') }}" class="form-control" placeholder="8K@30 / 4K@60 / 1080p…"></div>
  <div class="col-md-3"><label class="form-label">فيديو (سيلفي)</label><input name="video_selfie" value="{{ old('video_selfie', $d->video_selfie ?? '') }}" class="form-control"></div>
  <div class="col-md-6">
    <label class="form-label">مزايا الخلفية</label>
    <input type="text" class="form-control to-array" data-array-name="rear_features"
           placeholder="AF, OIS, Night mode, Panorama…"
           value="{{ old('rear_features') ? implode(', ', (array)old('rear_features')) : (isset($d)? implode(', ', (array)$d->rear_features ?? []) : '') }}">
  </div>
  <div class="col-md-6">
    <label class="form-label">مزايا السيلفي</label>
    <input type="text" class="form-control to-array" data-array-name="selfie_features"
           placeholder="HDR, Beauty, Timer…"
           value="{{ old('selfie_features') ? implode(', ', (array)old('selfie_features')) : (isset($d)? implode(', ', (array)$d->selfie_features ?? []) : '') }}">
  </div>

  {{-- ========= Audio ========= --}}
  <div class="col-12"><hr class="my-2"><div class="fw-bold">الصوت</div></div>
  <div class="col-md-3"><label class="form-label">سماعات ستيريو</label>
    <select name="stereo_speakers" class="form-select">
      <option value="">—</option>
      <option value="1" @selected(old('stereo_speakers', $d->stereo_speakers ?? null)==='1' || old('stereo_speakers', $d->stereo_speakers ?? null)===1)>نعم</option>
      <option value="0" @selected(old('stereo_speakers', $d->stereo_speakers ?? null)==='0' || old('stereo_speakers', $d->stereo_speakers ?? null)===0)>لا</option>
    </select>
  </div>
  <div class="col-md-3"><label class="form-label">منفذ 3.5مم</label>
    <select name="jack_3_5mm" class="form-select">
      <option value="">—</option>
      <option value="1" @selected(old('jack_3_5mm', $d->jack_3_5mm ?? null)==='1' || old('jack_3_5mm', $d->jack_3_5mm ?? null)===1)>نعم</option>
      <option value="0" @selected(old('jack_3_5mm', $d->jack_3_5mm ?? null)==='0' || old('jack_3_5mm', $d->jack_3_5mm ?? null)===0)>لا</option>
    </select>
  </div>
  <div class="col-md-3"><label class="form-label">راديو FM</label>
    <select name="fm_radio" class="form-select">
      <option value="">—</option>
      <option value="1" @selected(old('fm_radio', $d->fm_radio ?? null)==='1' || old('fm_radio', $d->fm_radio ?? null)===1)>نعم</option>
      <option value="0" @selected(old('fm_radio', $d->fm_radio ?? null)==='0' || old('fm_radio', $d->fm_radio ?? null)===0)>لا</option>
    </select>
  </div>
  <div class="col-md-3">
    <label class="form-label">خصائص صوت إضافية</label>
    <input type="text" class="form-control to-array" data-array-name="audio_features"
           placeholder="Dolby Atmos, Hi-Res…"
           value="{{ old('audio_features') ? implode(', ', (array)old('audio_features')) : (isset($d)? implode(', ', (array)$d->audio_features ?? []) : '') }}">
  </div>

  {{-- ========= Connectivity ========= --}}
  <div class="col-12"><hr class="my-2"><div class="fw-bold">الاتصالات</div></div>
  <div class="col-md-3"><label class="form-label">Wi-Fi</label><input name="wifi_version" value="{{ old('wifi_version', $d->wifi_version ?? '') }}" class="form-control" placeholder="Wi-Fi 7 / 6E / 5"></div>
  <div class="col-md-3"><label class="form-label">Bluetooth</label><input name="bluetooth_version" value="{{ old('bluetooth_version', $d->bluetooth_version ?? '') }}" class="form-control" placeholder="5.4 / 5.3 …"></div>
  <div class="col-md-2"><label class="form-label">GPS</label>
    <select name="gps" class="form-select">
      <option value="">—</option>
      <option value="1" @selected(old('gps', $d->gps ?? null)==='1' || old('gps', $d->gps ?? null)===1)>نعم</option>
      <option value="0" @selected(old('gps', $d->gps ?? null)==='0' || old('gps', $d->gps ?? null)===0)>لا</option>
    </select>
  </div>
  <div class="col-md-2"><label class="form-label">NFC</label>
    <select name="nfc" class="form-select">
      <option value="">—</option>
      <option value="1" @selected(old('nfc', $d->nfc ?? null)==='1' || old('nfc', $d->nfc ?? null)===1)>يدعم</option>
      <option value="0" @selected(old('nfc', $d->nfc ?? null)==='0' || old('nfc', $d->nfc ?? null)===0)>لا</option>
    </select>
  </div>
  <div class="col-md-2"><label class="form-label">IR Blaster</label>
    <select name="ir_blaster" class="form-select">
      <option value="">—</option>
      <option value="1" @selected(old('ir_blaster', $d->ir_blaster ?? null)==='1' || old('ir_blaster', $d->ir_blaster ?? null)===1)>يدعم</option>
      <option value="0" @selected(old('ir_blaster', $d->ir_blaster ?? null)==='0' || old('ir_blaster', $d->ir_blaster ?? null)===0)>لا</option>
    </select>
  </div>
  <div class="col-md-3"><label class="form-label">منفذ USB</label><input name="usb_type" value="{{ old('usb_type', $d->usb_type ?? '') }}" class="form-control" placeholder="USB-C 3.2 / 2.0"></div>

  {{-- ========= Networks / SIM (new) ========= --}}
  <div class="col-12"><hr class="my-2"><div class="fw-bold">الشبكات والشرائح</div></div>
  @foreach(['net_2g'=>'2G','net_3g'=>'3G','net_4g'=>'4G','net_5g'=>'5G','gprs'=>'GPRS','edge'=>'EDGE'] as $k=>$label)
  <div class="col-md-2">
    <label class="form-label">{{ $label }}</label>
    <select name="{{ $k }}" class="form-select">
      <option value="">—</option>
      <option value="1" @selected(old($k, $d->$k ?? null)==='1' || old($k, $d->$k ?? null)===1)>يدعم</option>
      <option value="0" @selected(old($k, $d->$k ?? null)==='0' || old($k, $d->$k ?? null)===0)>لا</option>
    </select>
  </div>
  @endforeach
  <div class="col-md-3"><label class="form-label">نوع الشريحة</label><input name="sim_type" value="{{ old('sim_type', $d->sim_type ?? '') }}" class="form-control" placeholder="Nano / eSIM"></div>
  <div class="col-md-2"><label class="form-label">عدد الشرائح</label><input type="number" name="sim_count" value="{{ old('sim_count', $d->sim_count ?? '') }}" class="form-control"></div>
  <div class="col-md-2"><label class="form-label">Hybrid</label>
    <select name="sim_hybrid" class="form-select">
      <option value="">—</option>
      <option value="1" @selected(old('sim_hybrid', $d->sim_hybrid ?? null)==='1' || old('sim_hybrid', $d->sim_hybrid ?? null)===1)>نعم</option>
      <option value="0" @selected(old('sim_hybrid', $d->sim_hybrid ?? null)==='0' || old('sim_hybrid', $d->sim_hybrid ?? null)===0)>لا</option>
    </select>
  </div>
  <div class="col-md-3"><label class="form-label">سرعة تنزيل 4G (Mbps)</label><input type="number" step="0.1" name="dl_4g_mbps" value="{{ old('dl_4g_mbps', $d->dl_4g_mbps ?? '') }}" class="form-control"></div>
  <div class="col-md-2"><label class="form-label">سرعة تنزيل 5G (Gbps)</label><input type="number" step="0.1" name="dl_5g_gbps" value="{{ old('dl_5g_gbps', $d->dl_5g_gbps ?? '') }}" class="form-control"></div>

  {{-- ========= Body ========= --}}
  <div class="col-12"><hr class="my-2"><div class="fw-bold">الأبعاد والهيكل</div></div>
  <div class="col-md-3"><label class="form-label">الوزن (جم)</label><input type="number" step="0.1" name="weight_g" value="{{ old('weight_g', $d->weight_g ?? '') }}" class="form-control"></div>
  <div class="col-md-3"><label class="form-label">الطول (مم)</label><input type="number" step="0.01" name="length_mm" value="{{ old('length_mm', $d->length_mm ?? '') }}" class="form-control"></div>
  <div class="col-md-3"><label class="form-label">العرض (مم)</label><input type="number" step="0.01" name="width_mm" value="{{ old('width_mm', $d->width_mm ?? '') }}" class="form-control"></div>
  <div class="col-md-3"><label class="form-label">السُمك (مم)</label><input type="number" step="0.01" name="thickness_mm" value="{{ old('thickness_mm', $d->thickness_mm ?? '') }}" class="form-control"></div>
  <div class="col-md-6"><label class="form-label">الإطار</label><input name="build_frame" value="{{ old('build_frame', $d->build_frame ?? '') }}" class="form-control" placeholder="Aluminum / Plastic…"></div>
  <div class="col-md-6"><label class="form-label">الخامات الخلفية</label><input name="build_back" value="{{ old('build_back', $d->build_back ?? '') }}" class="form-control" placeholder="Glass / Plastic…"></div>
  <div class="col-md-12"><label class="form-label">الأبعاد (نص كامل)</label><input name="dimensions_mm" value="{{ old('dimensions_mm', $d->dimensions_mm ?? '') }}" class="form-control" placeholder='مثال: 161.1 × 75.4 × 8.3 مم'></div>

  {{-- ========= Security / Durability ========= --}}
  <div class="col-12"><hr class="my-2"><div class="fw-bold">الحماية</div></div>
  <div class="col-md-3"><label class="form-label">البصمة</label>
    <select name="fingerprint" class="form-select">
      <option value="">—</option>
      @foreach(['rear'=>'خلفية','side'=>'جانبية','under_display'=>'تحت الشاشة','front'=>'أمامية','none'=>'بدون'] as $val=>$txt)
        <option value="{{ $val }}" @selected(old('fingerprint', $d->fingerprint ?? '')==$val)>{{ $txt }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-3"><label class="form-label">فتح بالوجه</label>
    <select name="face_unlock" class="form-select">
      <option value="">—</option>
      <option value="1" @selected(old('face_unlock', $d->face_unlock ?? null)==='1' || old('face_unlock', $d->face_unlock ?? null)===1)>نعم</option>
      <option value="0" @selected(old('face_unlock', $d->face_unlock ?? null)==='0' || old('face_unlock', $d->face_unlock ?? null)===0)>لا</option>
    </select>
  </div>
  <div class="col-md-3"><label class="form-label">تصنيف IP</label><input name="ip_rating" value="{{ old('ip_rating', $d->ip_rating ?? '') }}" class="form-control" placeholder="IP68 / IP69…"></div>
  <div class="col-md-3"><label class="form-label">معيار MIL-STD</label>
    <select name="mil_std" class="form-select">
      <option value="">—</option>
      <option value="1" @selected(old('mil_std', $d->mil_std ?? null)==='1' || old('mil_std', $d->mil_std ?? null)===1)>نعم</option>
      <option value="0" @selected(old('mil_std', $d->mil_std ?? null)==='0' || old('mil_std', $d->mil_std ?? null)===0)>لا</option>
    </select>
  </div>

  {{-- ========= Charging / Battery (new extras) ========= --}}
  <div class="col-12"><hr class="my-2"><div class="fw-bold">الشحن والبطارية</div></div>
  <div class="col-md-3"><label class="form-label">نوع البطارية</label><input name="battery_type" value="{{ old('battery_type', $d->battery_type ?? '') }}" class="form-control" placeholder="Li-Po / Silicon Carbon…"></div>
  <div class="col-md-3"><label class="form-label">سلكي (W)</label><input type="number" name="chg_wired_w" value="{{ old('chg_wired_w', $d->chg_wired_w ?? '') }}" class="form-control"></div>
  <div class="col-md-3"><label class="form-label">لاسلكي (W)</label><input type="number" name="chg_wireless_w" value="{{ old('chg_wireless_w', $d->chg_wireless_w ?? '') }}" class="form-control"></div>
  <div class="col-md-3"><label class="form-label">عكسي (W)</label><input type="number" name="chg_reverse_w" value="{{ old('chg_reverse_w', $d->chg_reverse_w ?? '') }}" class="form-control"></div>
  <div class="col-md-3"><label class="form-label">قابلة للإزالة</label>
    <select name="battery_removable" class="form-select">
      <option value="">—</option>
      <option value="1" @selected(old('battery_removable', $d->battery_removable ?? null)==='1' || old('battery_removable', $d->battery_removable ?? null)===1)>نعم</option>
      <option value="0" @selected(old('battery_removable', $d->battery_removable ?? null)==='0' || old('battery_removable', $d->battery_removable ?? null)===0)>لا</option>
    </select>
  </div>

  {{-- ========= Performance ========= --}}
  <div class="col-12"><hr class="my-2"><div class="fw-bold">الأداء</div></div>
  <div class="col-md-3"><label class="form-label">AnTuTu إصدار</label><input type="number" name="antutu_v" value="{{ old('antutu_v', $d->antutu_v ?? '') }}" class="form-control"></div>
  <div class="col-md-3"><label class="form-label">AnTuTu نقاط</label><input type="number" name="antutu_score" value="{{ old('antutu_score', $d->antutu_score ?? '') }}" class="form-control"></div>

  {{-- ========= Images ========= --}}
  <div class="col-12"><hr class="my-2"><div class="fw-bold">الصور</div></div>
  <div class="col-md-6">
    <label class="form-label">رابط الصورة (image_url)</label>
    <input name="image_url" value="{{ old('image_url', $d->image_url ?? '') }}" class="form-control">
  </div>
  <div class="col-md-6">
    <label class="form-label">أو ارفع صورة</label>
    <input type="file" name="image_file" class="form-control">
  </div>
  @if(!empty($d?->image_url))
    <div class="col-12">
      <img src="{{ $d->image_url }}" class="img-thumbnail mt-2" style="max-height:120px">
    </div>
  @endif

  {{-- ========= In-box ========= --}}
  <div class="col-12"><hr class="my-2"><div class="fw-bold">محتويات العلبة</div></div>
  <div class="col-12">
    <input type="text" class="form-control to-array" data-array-name="in_box"
           placeholder="الهاتف, شاحن 67W, كابل USB-C, كفر, دبوس…"
           value="{{ old('in_box') ? implode(', ', (array)old('in_box')) : (isset($d)? implode(', ', (array)$d->in_box ?? []) : '') }}">
  </div>

{{-- ========= AKA & specs ========= --}}
<div class="col-12"><hr class="my-2"><div class="fw-bold">أسماء بديلة</div></div>
@php
  // Show old submitted text if available; otherwise build from the model (array or string)
  $aka_val = old('aka_text');
  if ($aka_val === null) {
      $aka_src = $d?->aka ?? null;                 // $d may be null on create
      $aka_val = is_array($aka_src) ? implode(', ', $aka_src) : ($aka_src ?? '');
  }
@endphp
<div class="col-12">
  <textarea name="aka_text" rows="2" class="form-control"
            placeholder="افصل بين الأسماء بفاصلة أو سطر جديد">{{ $aka_val }}</textarea>
</div>

<div class="col-12"><hr class="my-2"><div class="fw-bold">ملاحظات (Specs JSON اختياري)</div></div>
<div class="col-12">
  <textarea name="specs[notes]" rows="2" class="form-control" placeholder="ملاحظات">
    {{ old('specs.notes', $d->specs['notes'] ?? '') }}
  </textarea>
</div>

{{-- ===== Affiliate / Prices ===== --}}
<div class="col-12"><hr class="my-2"><div class="fw-bold">الأسعار / روابط الشراء</div></div>

<div class="col-md-3">
  <label class="form-label">Amazon ASIN</label>
  <input name="amazon_asin" class="form-control"
         value="{{ old('amazon_asin', $d->amazon_asin ?? '') }}"
         placeholder="B0CXXXXXXX">
</div>

<div class="col-md-3">
  <label class="form-label">سوق أمازون</label>
  <select name="amazon_market" class="form-select">
    @php $mk = old('amazon_market', $d->amazon_market ?? 'us'); @endphp
    @foreach(['us'=>'US','uk'=>'UK','de'=>'DE','fr'=>'FR','it'=>'IT','es'=>'ES','ae'=>'AE','sa'=>'SA','eg'=>'EG','in'=>'IN','jp'=>'JP','ca'=>'CA'] as $k=>$v)
      <option value="{{ $k }}" @selected($mk==$k)>{{ $v }}</option>
    @endforeach
  </select>
</div>

<div class="col-md-3">
  <label class="form-label">رابط مخصص (اختياري)</label>
  <input name="amazon_url" class="form-control"
         value="{{ old('amazon_url', $d->amazon_url ?? '') }}"
         placeholder="https://www.amazon....">
  <div class="form-text">يُبنى تلقائيًا من ASIN + السوق + الوسم إذا تركته فارغًا.</div>
</div>

<div class="col-md-1">
  <label class="form-label">العملة</label>
  <input name="amazon_currency" class="form-control text-uppercase"
         value="{{ old('amazon_currency', $d->amazon_currency ?? '') }}"
         placeholder="USD">
</div>

<div class="col-md-2">
  <label class="form-label">السعر</label>
  <input type="number" step="0.01" name="amazon_price"
         value="{{ old('amazon_price', isset($d)? ($d->amazon_price_cents? $d->amazon_price_cents/100 : '') : '') }}"
         class="form-control" placeholder="499.99">
</div>

{{-- ===== Gaming (PUBG) ===== --}}
<div class="col-12"><hr class="my-2"><div class="fw-bold">أداء الألعاب</div></div>
<div class="col-md-2">
  <label class="form-label">PUBG FPS</label>
  <input type="number" name="game_pubg_fps"
         value="{{ old('game_pubg_fps', $d->game_pubg_fps ?? '') }}"
         class="form-control" placeholder="90">
</div>
<div class="col-md-4">
  <label class="form-label">إعدادات PUBG</label>
  <input name="game_pubg_settings"
         value="{{ old('game_pubg_settings', $d->game_pubg_settings ?? '') }}"
         class="form-control" placeholder="Smooth + Extreme / Ultra HD 90fps">
</div>

{{-- in create/edit view --}}
@include('admin.partials.seo_fields', ['model' => $device])  {{-- or $article / $review / $news --}}



{{-- === helper: convert comma/newline lists into arrays on submit === --}}
@push('scripts')
<script>
(function(){
  const form = document.getElementById('deviceForm');
  if(!form) return;

  function splitList(val){
    return (val||'')
      .split(/[\n,،]+/)
      .map(s => s.trim())
      .filter(Boolean);
  }

  form.addEventListener('submit', function(){
    // remove any previous hidden clones
    form.querySelectorAll('input.__arrclone').forEach(el => el.remove());

    form.querySelectorAll('.to-array').forEach(inp=>{
      const name = inp.dataset.arrayName;
      const values = splitList(inp.value);
      // create hidden inputs name="field[]" for each value
      values.forEach(v=>{
        const h = document.createElement('input');
        h.type = 'hidden';
        h.name = name + '[]';
        h.value = v;
        h.className = '__arrclone';
        form.appendChild(h);
      });
      // keep the text field but do NOT submit it under data name
      // (it has no name attribute so it's just UI)
    });
  });

  document.addEventListener('input', function(){
  const asin = document.querySelector('input[name="amazon_asin"]').value.trim();
  const market = document.querySelector('select[name="amazon_market"]').value;
  const manual = document.querySelector('input[name="amazon_url"]');
  if (!manual.value && asin) {
     const tld = {us:'com',uk:'co.uk',de:'de',fr:'fr',it:'it',es:'es',ae:'ae',sa:'sa',eg:'eg',in:'in',jp:'co.jp',ca:'ca'}[market] || 'com';
     manual.placeholder = `https://www.amazon.${tld}/dp/${asin}`;
  }
});
})();
</script>
@endpush
