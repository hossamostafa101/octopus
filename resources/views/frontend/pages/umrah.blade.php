@extends('frontend.layout.site')

@section('title','برامج العمرة')
@section('body_class','tours-page')

@section('content')

  {{-- Page Title --}}
  <div class="page-title dark-background" data-aos="fade"
       style="background-image: url({{ asset('assets/img/travel/showcase-8.webp') }});">
    <div class="container position-relative" dir="rtl">
      <h1>برامج العمرة</h1>
      <p>اختر برنامج العمرة الذي يناسبك مع أفضل خدمات السفر والإقامة والتنقل بين مكة والمدينة.</p>
      <nav class="breadcrumbs">
        <ol>
          <li><a href="{{ url('/') }}">الرئيسية</a></li>
          <li class="current">برامج العمرة</li>
        </ol>
      </nav>
    </div>
  </div>

  {{-- Travel Tours Section --}}
  <section id="travel-tours" class="travel-tours section" dir="rtl">

    <div class="container" data-aos="fade-up" data-aos-delay="100">

      {{-- فلاتر + زر PDF --}}
      <section class="container my-4" data-aos="fade-up" data-aos-delay="100">
        <div class="row mb-4 align-items-center">
          <div class="col-lg-9 col-md-8">
            <div class="tour-filters">
              <div class="row g-2">
                <div class="col-lg-3 col-md-6">
                  <select class="form-select" id="filter-level">
                    <option value="">مستوى البرنامج</option>
                    <option value="VIP">VIP</option>
                    <option value="فاخر">فاخر</option>
                    <option value="اقتصادي">اقتصادي</option>
                  </select>
                </div>
                <div class="col-lg-3 col-md-6">
                  <input type="date" class="form-control" id="filter-date">
                </div>
                <div class="col-lg-3 col-md-6">
                  <select class="form-select" id="filter-duration">
                    <option value="">مدة الرحلة</option>
                    <option value="3">3 أيام</option>
                    <option value="5">5 أيام</option>
                    <option value="7">7 أيام</option>
                    <option value="10">10 أيام</option>
                  </select>
                </div>
                <div class="col-lg-3 col-md-6">
                  <select class="form-select" id="filter-price">
                    <option value="">السعر</option>
                    <option value="10000">أقل من 10,000</option>
                    <option value="20000">10,000 - 20,000</option>
                    <option value="20001">أكثر من 20,000</option>
                  </select>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-md-4 text-end mt-2 mt-md-0">
            <button class="btn btn-outline-primary w-100" onclick="generatePDF()">
              <i class="bi bi-file-earmark-pdf"></i> تحميل البرامج PDF
            </button>
          </div>
        </div>
      </section>

      {{-- Featured Tours Slider --}}
      <div class="row mb-5" data-aos="fade-up" data-aos-delay="300">
        <div class="col-12">
          <h3 class="section-subtitle mb-4 text-end">برامج عمرة مميزة</h3>

          @if($slider->isEmpty())
            <div class="alert alert-info text-end">لا توجد برامج مميزة حالياً.</div>
          @else
            <div class="featured-tours-slider swiper init-swiper">
              <script type="application/json" class="swiper-config">
              {
                "loop": true,
                "speed": 600,
                "autoplay": { "delay": 5000 },
                "slidesPerView": 1,
                "spaceBetween": 30,
                "pagination": { "el": ".swiper-pagination", "type": "bullets", "clickable": true },
                "breakpoints": { "768": { "slidesPerView": 2 }, "1200": { "slidesPerView": 3 } }
              }
              </script>

              <div class="swiper-wrapper">
                @foreach($slider as $al)
                  <div class="swiper-slide">
                    <div class="featured-tour-card border rounded-3 overflow-hidden shadow-sm">
                      <div class="tour-image position-relative">
                        <img src="{{ $al->cover }}" alt="{{ $al->title }}" class="img-fluid">
                        <div class="tour-badge position-absolute top-0 end-0 m-2 bg-primary text-white px-2 py-1 small rounded">
                          {{ $al->level }}
                        </div>
                      </div>
                      <div class="tour-content p-3 text-end">
                        <h4 class="fw-bold mb-2">{{ $al->title }}</h4>
                        <p class="small text-muted mb-3">
                          يشمل الإقامة {{ $al->nights ?: '—' }} ليلة بين مكة والمدينة.
                        </p>
                        <div class="tour-meta d-flex justify-content-between align-items-center mb-2">
                          <span class="duration"><i class="bi bi-clock"></i> {{ $al->nights ?: '—' }} أيام</span>
                          <span class="price fw-bold text-primary">
                            {{ $al->min_price ? number_format($al->min_price,0) : '—' }}
                            {{ $al->currency }}
                          </span>
                        </div>
                        <div class="d-flex justify-content-between">
                          <a href="{{ route('program.show', $al->program_id ?? 0) }}" class="btn btn-sm btn-outline-primary">
                            عرض التفاصيل
                          </a>
                          <a href="{{ route('program.show', $al->program_id ?? 0) }}#book" class="btn btn-sm btn-primary">
                            احجز الآن
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>

              <div class="swiper-pagination"></div>
            </div>
          @endif

        </div>
      </div>

      {{-- Grid of Programs --}}
      <section class="container mb-5" data-aos="fade-up" data-aos-delay="200" dir="rtl">
        <div class="row gy-4" id="programsGrid">
          @forelse($grid as $al)
            <div class="col-lg-4 col-md-6"
                 data-level="{{ $al->level }}"
                 data-duration="{{ $al->nights }}"
                 data-price="{{ (int)($al->min_price ?? 0) }}">
              <div class="featured-tour-card border rounded-3 overflow-hidden shadow-sm h-100">
                <div class="tour-image position-relative">
                  <img src="{{ $al->cover }}" alt="{{ $al->title }}" class="img-fluid">
                  <div class="tour-badge position-absolute top-0 end-0 m-2 bg-secondary text-white px-2 py-1 small rounded">
                    {{ $al->level }}
                  </div>
                </div>
                <div class="tour-content p-3 text-end">
                  <h4 class="fw-bold mb-2">{{ $al->title }}</h4>
                  <p class="small text-muted mb-3">
                    إقامة {{ $al->nights ?: '—' }} ليلة ({{ $al->makkah_nights ?? 0 }} مكة / {{ $al->madinah_nights ?? 0 }} المدينة)
                  </p>
                  <div class="tour-meta d-flex justify-content-between align-items-center mb-2">
                    <span class="duration"><i class="bi bi-clock"></i> {{ $al->nights ?: '—' }} أيام</span>
                    <span class="price fw-bold text-primary">
                      {{ $al->min_price ? number_format($al->min_price,0) : '—' }} {{ $al->currency }}
                    </span>
                  </div>
                  <div class="d-flex justify-content-between">
                    <a href="{{ route('program.show', $al->program_id ?? 0) }}" class="btn btn-sm btn-outline-primary">
                      عرض التفاصيل
                    </a>
                    <a href="{{ route('program.show', $al->program_id ?? 0) }}#book" class="btn btn-sm btn-primary">
                      احجز الآن
                    </a>
                  </div>
                </div>
              </div>
            </div>
          @empty
            <div class="col-12">
              <div class="alert alert-info text-end">لا توجد برامج متاحة حالياً.</div>
            </div>
          @endforelse
        </div>
      </section>

      {{-- Hidden Table for PDF --}}
      <div id="pdfContainer" style="position: absolute; left: -9999px; top: -9999px; width: 210mm;">
        <div class="pdf-header">برامج العمرة المتاحة</div>
        <table id="pdfTable" style="width:100%; border-collapse: collapse; direction: rtl; text-align: right;">
          <thead>
            <tr>
              <th style="border:1px solid #333; padding:8px">اسم البرنامج</th>
              <th style="border:1px solid #333; padding:8px">المستوى</th>
              <th style="border:1px solid #333; padding:8px">المدة</th>
              <th style="border:1px solid #333; padding:8px">السعر</th>
            </tr>
          </thead>
          <tbody id="pdfTableBody"></tbody>
        </table>
      </div>

    </div>
  </section>

 

@endsection
@section('scripts')
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
 {{-- سكربتات الصفحة (تعتمد على مكتبات اللِياوت) --}}
  <script>
    // بيانات البرامج للـ PDF والفلتر من السيرفر
    window.programsData = @json($programsForJs);

    function populateTable() {
      const tbody = document.getElementById('pdfTableBody');
      tbody.innerHTML = '';
      (window.programsData || []).forEach(p => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td style="border:1px solid #333; padding:8px">${p.name}</td>
          <td style="border:1px solid #333; padding:8px">${p.level}</td>
          <td style="border:1px solid #333; padding:8px">${p.duration}</td>
          <td style="border:1px solid #333; padding:8px">${p.price}</td>`;
        tbody.appendChild(tr);
      });
    }

    async function generatePDF() {
      try {
        populateTable();

        const btn = document.querySelector('button[onclick="generatePDF()"]');
        const old = btn.innerHTML;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>جاري التحميل...';
        btn.disabled = true;

        const pdfContainer = document.getElementById('pdfContainer');
        pdfContainer.style.position = 'static';
        pdfContainer.style.left = 'auto';
        pdfContainer.style.top = 'auto';
        pdfContainer.style.backgroundColor = 'white';
        pdfContainer.style.padding = '20px';

        await new Promise(r => setTimeout(r, 100));

        const canvas = await html2canvas(pdfContainer, { scale: 2, useCORS: true, backgroundColor: '#fff' });
        pdfContainer.style.position = 'absolute';
        pdfContainer.style.left = '-9999px';
        pdfContainer.style.top = '-9999px';

        const imgData = canvas.toDataURL('image/png');
        const pdf = new jspdf.jsPDF('p','mm','a4');
        const imgWidth = 210, pageHeight = 295;
        const imgHeight = (canvas.height * imgWidth) / canvas.width;
        let heightLeft = imgHeight, position = 0;

        pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
        heightLeft -= pageHeight;

        while (heightLeft >= 0) {
          position = heightLeft - imgHeight;
          pdf.addPage();
          pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
          heightLeft -= pageHeight;
        }

        const currentDate = new Date().toLocaleDateString('ar-EG');
        pdf.save(`برامج_العمرة_${currentDate}.pdf`);

        btn.innerHTML = old;
        btn.disabled = false;
      } catch (e) {
        alert('حدث خطأ أثناء توليد ملف PDF');
        const btn = document.querySelector('button[onclick="generatePDF()"]');
        btn.innerHTML = '<i class="bi bi-file-earmark-pdf"></i> تحميل البرامج PDF';
        btn.disabled = false;
        console.error(e);
      }
    }

    // فلاتر بسيطة على الجريد
    function initializeFilters() {
      const levelFilter = document.getElementById('filter-level');
      const durationFilter = document.getElementById('filter-duration');
      const priceFilter = document.getElementById('filter-price');
      const dateFilter = document.getElementById('filter-date'); // جاهز لو أضفنا تاريخ لاحقاً

      function applyFilters() {
        const cards = document.querySelectorAll('#programsGrid .col-lg-4');
        const lv = levelFilter.value, du = durationFilter.value, pr = priceFilter.value;

        cards.forEach(card => {
          let show = true;

          if (lv && card.getAttribute('data-level') !== lv) show = false;
          if (du && card.getAttribute('data-duration') !== du) show = false;

          if (pr) {
            const p = parseInt(card.getAttribute('data-price') || '0', 10);
            if (pr === '10000' && p >= 10000) show = false;
            else if (pr === '20000' && (p < 10000 || p > 20000)) show = false;
            else if (pr === '20001' && p <= 20000) show = false;
          }

          card.style.display = show ? 'block' : 'none';
        });
      }

      levelFilter.addEventListener('change', applyFilters);
      durationFilter.addEventListener('change', applyFilters);
      priceFilter.addEventListener('change', applyFilters);
      dateFilter.addEventListener('change', applyFilters);
    }

    document.addEventListener('DOMContentLoaded', function(){
      initializeFilters();
      populateTable();
    });
  </script>
@endsection
