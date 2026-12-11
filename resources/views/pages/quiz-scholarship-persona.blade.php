@extends('layouts.public')

@section('title', 'AETHER Scholarship Persona | Quiz Aether')
@section('meta_description', 'Jawab 12 pertanyaan untuk menemukan Scholarship Persona yang paling menggambarkan perjalananmu mengejar beasiswa bersama Aether Data Lab.')
@section('meta_keywords', 'scholarship persona, quiz beasiswa, kepribadian beasiswa, aether data lab')

@push('styles')
<style>
  @font-face {
    font-family: 'AetherSans';
    src: url("{{ asset('fonts/aether-sans/500.woff') }}") format('woff');
    font-weight: 500;
    font-style: normal;
    font-display: swap;
  }
  @font-face {
    font-family: 'AetherSans';
    src: url("{{ asset('fonts/aether-sans/700.woff') }}") format('woff');
    font-weight: 700;
    font-style: normal;
    font-display: swap;
  }
  @font-face {
    font-family: 'AetherSans';
    src: url("{{ asset('fonts/aether-sans/800.woff') }}") format('woff');
    font-weight: 800;
    font-style: normal;
    font-display: swap;
  }

  .sp-quiz-section {
    --sp-bg: #E3F2FF;
    --sp-card: #fff;
    --sp-ink: #0B1F4B;
    --sp-blue: #1B2B6B;
    --sp-ice: #BFE3FF;
    --sp-sun: #FFB703;
    --sp-mut: #4a5f86;
    background: var(--sp-bg);
    color: var(--sp-ink);
    font-family: 'AetherSans', 'Plus Jakarta Sans', Inter, system-ui, sans-serif;
    min-height: calc(100vh - 160px);
    padding: 20px 0 48px;
  }

  .sp-quiz-wrap {
    max-width: 560px;
    margin: 0 auto;
    padding: 12px 18px 24px;
    text-align: center;
  }

  .sp-quiz-wrap .sp-brand {
    display: inline-flex;
    justify-content: center;
    margin: 2px 0 4px;
    padding: 4px 10px;
    border-radius: 24px;
  }

  .sp-quiz-wrap .sp-brand img {
    height: 84px;
    width: auto;
    display: block;
  }

  .sp-quiz-wrap h1 {
    font-size: 2.1rem;
    font-weight: 800;
    line-height: 1.1;
    margin: 14px 0 6px;
    color: var(--sp-ink);
  }

  .sp-quiz-wrap p {
    color: var(--sp-mut);
    margin: 6px 0;
  }

  .sp-quiz-wrap .sp-chips {
    display: flex;
    gap: 8px;
    justify-content: center;
    flex-wrap: wrap;
    margin: 14px 0;
  }

  .sp-quiz-wrap .sp-chips span {
    background: var(--sp-card);
    border: 3px solid #0B1F4B;
    border-radius: 20px;
    padding: 4px 12px;
    font-size: .85rem;
    font-weight: 500;
    color: var(--sp-ink);
  }

  .sp-quiz-wrap button {
    font: inherit;
    cursor: pointer;
  }

  .sp-quiz-wrap a.sp-btn {
    display: inline-block;
    text-decoration: none;
  }

  .sp-quiz-wrap .sp-btn {
    background: var(--sp-sun);
    color: #0B1F4B;
    border: 3px solid #0B1F4B;
    border-radius: 18px;
    padding: 12px 26px;
    font-weight: 700;
    font-size: 1.05rem;
    box-shadow: 0 5px 0 #0B1F4B;
    margin: 8px 4px;
    transition: transform 0.1s ease, box-shadow 0.1s ease;
  }

  .sp-quiz-wrap .sp-btn:active {
    transform: translateY(3px);
    box-shadow: 0 2px 0 #0B1F4B;
  }

  .sp-quiz-wrap .sp-btn.b {
    background: #1B2B6B;
    color: #fff;
  }

  .sp-quiz-wrap .sp-btn.g {
    background: var(--sp-card);
    color: var(--sp-ink);
  }

  .sp-quiz-wrap .sp-bar {
    height: 12px;
    background: var(--sp-card);
    border: 3px solid #0B1F4B;
    border-radius: 10px;
    overflow: hidden;
    margin: 6px 0 16px;
  }

  .sp-quiz-wrap .sp-bar i {
    display: block;
    height: 100%;
    background: #FFC93C;
    transition: width .3s;
  }

  .sp-quiz-wrap .sp-q {
    background: var(--sp-card);
    border: 3px solid #0B1F4B;
    border-radius: 22px;
    padding: 18px;
    box-shadow: 0 7px 0 #0B1F4B;
    text-align: left;
  }

  .sp-quiz-wrap .sp-q small {
    color: var(--sp-blue);
    font-weight: 600;
    letter-spacing: 1px;
    font-size: .8rem;
  }

  .sp-quiz-wrap .sp-q h2 {
    font-size: 1.15rem;
    font-weight: 700;
    margin: 6px 0 14px;
    line-height: 1.35;
    color: var(--sp-ink);
  }

  .sp-quiz-wrap .sp-o {
    display: flex;
    gap: 10px;
    width: 100%;
    text-align: left;
    background: var(--sp-bg);
    color: var(--sp-ink);
    border: 2px solid #0B1F4B;
    border-radius: 14px;
    padding: 10px 12px;
    margin: 8px 0;
    font-size: .95rem;
    line-height: 1.35;
    transition: background 0.15s ease;
  }

  .sp-quiz-wrap .sp-o:hover,
  .sp-quiz-wrap .sp-o:focus-visible {
    background: var(--sp-ice);
    color: #0B1F4B;
  }

  .sp-quiz-wrap .sp-o b {
    flex: none;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: #1B2B6B;
    color: #fff;
    display: grid;
    place-items: center;
    font-size: .85rem;
  }

  .sp-quiz-wrap #sp-res {
    width: 100%;
    max-width: 440px;
    border-radius: 18px;
    border: 3px solid #0B1F4B;
    box-shadow: 0 7px 0 #0B1F4B;
    margin: 14px auto;
    display: block;
  }

  .sp-quiz-wrap .sp-hide {
    display: none;
  }

  .sp-quiz-wrap .sp-q.sp-info {
    margin-top: 18px;
    padding: 14px 16px;
    font-size: .85rem;
  }

  .sp-quiz-wrap .sp-ab {
    font-size: .88rem;
    line-height: 1.5;
    color: var(--sp-ink);
    margin: 8px 0 10px;
  }

  .sp-quiz-wrap .sp-note {
    display: flex;
    gap: 10px;
    align-items: flex-start;
    background: var(--sp-bg);
    border: 2px solid #0B1F4B;
    border-radius: 14px;
    padding: 10px 12px;
    font-size: .8rem;
    line-height: 1.45;
    color: var(--sp-mut);
  }

  .sp-quiz-wrap .sp-note .t {
    display: block;
    font-weight: 700;
    color: var(--sp-ink);
    font-size: .85rem;
    margin-bottom: 2px;
  }

  .sp-quiz-wrap .sp-note b {
    color: var(--sp-ink);
  }

  .sp-quiz-wrap .sp-bd {
    flex: none;
    background: #FFC93C;
    color: #0B1F4B;
    border-radius: 10px;
    padding: 5px 10px;
    font-weight: 800;
    font-size: .8rem;
    border: 2px solid #0B1F4B;
    white-space: nowrap;
  }

  .sp-quiz-wrap #sp-msg {
    min-height: 1.4em;
    color: var(--sp-blue);
    font-weight: 500;
    margin: 6px 0;
  }

  .sp-quiz-wrap .sp-chips.l {
    justify-content: flex-start;
    margin: 8px 0 12px;
  }

  .sp-quiz-wrap .sp-chips.l span {
    font-size: .8rem;
    padding: 4px 11px;
  }

  .sp-quiz-wrap .sp-q h3 {
    font-size: 1.05rem;
    font-weight: 700;
    margin: 4px 0 6px;
    line-height: 1.3;
    color: var(--sp-ink);
  }

  .sp-quiz-wrap .sp-q p.s {
    font-size: .85rem;
    line-height: 1.5;
    margin: 6px 0 10px;
    color: var(--sp-mut);
  }
</style>
@endpush

@section('content')
<section class="sp-quiz-section" id="spQuizRoot">
  <div class="sp-quiz-wrap">
    <div class="sp-brand" id="sp-brand"><img id="sp-logo" alt="AETHER"></div>

    <section id="sp-intro">
      <div style="display:flex;justify-content:center;align-items:flex-end;margin:6px 0 2px">
        <img id="sp-h1" alt="" style="width:34%;transform:rotate(-5deg)">
        <img id="sp-h2" alt="" style="width:34%;margin:0 -4%;transform:translateY(-6px)">
        <img id="sp-h3" alt="" style="width:34%;transform:rotate(5deg)">
      </div>
      <h1>Discover Your<br>Scholarship Persona</h1>
      <p>Every scholarship journey begins with a different story.</p>
      <div class="sp-chips"><span>12 pertanyaan</span><span>5 persona</span><span>Personality quiz</span></div>
      <p>Jawab 12 pertanyaan untuk menemukan persona yang paling menggambarkan perjalananmu mengejar beasiswa. Tidak ada jawaban benar atau salah, dan tanpa registrasi.</p>
      <button class="sp-btn" id="sp-go" type="button">Discover My Scholarship Persona ❄️</button>
    </section>

    <section id="sp-quiz" class="sp-hide">
      <div style="display:flex;justify-content:space-between;color:var(--sp-mut)">
        <span id="sp-cnt"></span>
        <button id="sp-back" type="button" style="background:none;border:0;color:var(--sp-blue);font-weight:600">← Kembali</button>
      </div>
      <div class="sp-bar"><i id="sp-pg"></i></div>
      <div class="sp-q">
        <small id="sp-qt"></small>
        <h2 id="sp-qp"></h2>
        <div id="sp-qo"></div>
      </div>
    </section>

    <section id="sp-result" class="sp-hide">
      <img id="sp-res" alt="Hasil AETHER Scholarship Persona">
      <div id="sp-msg"></div>
      <div>
        <button class="sp-btn" id="sp-sv" type="button">⬇ Simpan Gambar</button>
        <button class="sp-btn b" id="sp-sh" type="button">↗ Bagikan</button>
        <button class="sp-btn g" id="sp-re" type="button">↺ Ulangi</button>
      </div>
      <div class="sp-q sp-info">
        <small>TENTANG PERSONAMU</small>
        <p id="sp-about" class="sp-ab"></p>
        <small>KEKUATANMU</small>
        <div class="sp-chips l" id="sp-str"></div>
        <div class="sp-note">
          <span class="sp-bd">Growth</span>
          <span><span class="t">Tantangan berikutnya</span><span id="sp-gr"></span></span>
        </div>
      </div>
      <div class="sp-q sp-info">
        <small>AETHER RECOMMENDS</small>
        <p class="s" style="margin:6px 0 0"><b id="sp-dev"></b></p>
        <h3 id="sp-rn"></h3>
        <p class="s" id="sp-rd"></p>
        <a class="sp-btn" id="sp-rcta" target="_blank" rel="noopener" style="font-size:.9rem;padding:9px 16px;margin-left:0"></a>
      </div>
      <div class="sp-q sp-info" style="text-align:center">
        <small>YOUR SCHOLARSHIP JOURNEY STARTS HERE</small>
        <p class="s" style="margin:8px 0">Butuh teman diskusi menyiapkan beasiswa? Tim AETHER siap membantu sesuai kebutuhanmu.</p>
        <a class="sp-btn b" id="sp-lwa" target="_blank" rel="noopener" style="font-size:.95rem;padding:10px 18px">💬 Konsultasikan Persiapan Beasiswamu</a><br>
        <a class="sp-btn" id="sp-lig" target="_blank" rel="noopener" style="font-size:.9rem;padding:9px 16px">📸 Instagram</a>
        <a class="sp-btn g" id="sp-lweb" target="_blank" rel="noopener" style="font-size:.9rem;padding:9px 16px">🌐 Website</a>
      </div>
      <p style="margin-top:14px;font-size:.82rem">Hasil menunjukkan kecenderungan relatif jawabanmu, bukan penilaian kemampuan atau peluang kelolosan beasiswa.</p>
    </section>
  </div>
</section>

<script>
(function() {
  const ST = {
    p_bino: "{{ asset('images/scholarship-persona/p_bino.png') }}",
    p_write: "{{ asset('images/scholarship-persona/p_write.png') }}",
    p_magn: "{{ asset('images/scholarship-persona/p_magn.png') }}",
    p_read: "{{ asset('images/scholarship-persona/p_read.png') }}",
    p_trophy: "{{ asset('images/scholarship-persona/p_trophy.png') }}",
    p_cheer: "{{ asset('images/scholarship-persona/p_cheer.png') }}",
    p_bulb: "{{ asset('images/scholarship-persona/p_bulb.png') }}",
    h_woman_bulb: "{{ asset('images/scholarship-persona/h_woman_bulb.png') }}",
    h_man_check: "{{ asset('images/scholarship-persona/h_man_check.png') }}",
    h_man_magn: "{{ asset('images/scholarship-persona/h_man_magn.png') }}",
    h_woman_write: "{{ asset('images/scholarship-persona/h_woman_write.png') }}",
    h_pair_cheer: "{{ asset('images/scholarship-persona/h_pair_cheer.png') }}",
    h_man_bulb: "{{ asset('images/scholarship-persona/h_man_bulb.png') }}",
    cap: "{{ asset('images/scholarship-persona/cap.png') }}",
    logo: "{{ asset('images/scholarship-persona/logo.png') }}"
  };

  const NAVY = '#0B1F4B';
  const LINKS = {
    wa: 'https://wa.me/6285196976282',
    ig: 'https://instagram.com/aetheredutech.official',
    web: "{{ url('/') }}"
  };

  const P = [
    {
      n: 'Dream Chaser', sh: 'Dream', q: '“I Know Where I Want to Be.”', col: '#FFB703',
      tags: ['Ambitious', 'Visionary', 'Goal-oriented'],
      d: 'Kamu memiliki impian besar dan melihat pendidikan sebagai salah satu jalan untuk membangun masa depan yang lebih baik. Kamu punya motivasi kuat, tetapi perjalanan menuju beasiswa membutuhkan lebih dari sekadar cita-cita.',
      s: ['Memiliki tujuan jangka panjang.', 'Berani menetapkan target besar.', 'Termotivasi untuk terus berkembang.'],
      g: 'Mengubah impian menjadi pilihan program studi, target universitas, dan rencana aplikasi yang realistis.',
      m: ['Tentukan bidang studi yang paling relevan dengan tujuan kariermu.', 'Buat daftar 3–5 program beasiswa yang sesuai.', 'Susun study plan yang menjelaskan hubungan antara pendidikan dan rencana masa depanmu.'],
      rn: 'Study Plan & Scholarship Direction Mentoring',
      rd: 'Jika masih bingung menerjemahkan impian menjadi rencana studi yang meyakinkan, AETHER dapat membantu mengembangkan arah studi, menyusun kerangka study plan, dan mengevaluasi kesesuaiannya dengan tujuan beasiswa.',
      rc: 'Explore Study Plan Mentoring', dev: 'Build Your Study Direction'
    },
    {
      n: 'Knowledge Seeker', sh: 'Knowledge', q: '“Learning Is My Greatest Investment.”', col: '#1E7BFF',
      tags: ['Curious', 'Dedicated', 'Detail-minded'],
      d: 'Kamu memiliki rasa ingin tahu tinggi dan kecintaan terhadap ilmu pengetahuan. Kamu menikmati proses belajar, tetapi perlu memastikan pencapaian akademikmu dapat terlihat dan dipahami oleh panel seleksi.',
      s: ['Memiliki semangat belajar tinggi.', 'Tertarik pada riset dan pengembangan ilmu.', 'Teliti dalam memahami suatu bidang.'],
      g: 'Mengubah pengalaman akademik menjadi profil kandidat yang kuat dan terstruktur.',
      m: ['Inventarisasi prestasi akademik, penelitian, publikasi, dan pelatihan.', 'Identifikasi pengalaman yang paling relevan dengan program tujuan.', 'Susun CV akademik yang menonjolkan kompetensi dan pencapaian.'],
      rn: 'Academic CV & Research Profile Development',
      rd: 'AETHER dapat membantu menyusun CV akademik, mengoptimalkan narasi pencapaian penelitian, dan mengidentifikasi pengalaman yang perlu ditonjolkan.',
      rc: 'Build Your Academic Profile', dev: 'Showcase Your Academic Potential'
    },
    {
      n: 'Impact Maker', sh: 'Impact', q: '“My Education Must Mean Something.”', col: '#FF6B6B',
      tags: ['Caring', 'Purposeful', 'Change-maker'],
      d: 'Bagimu, pendidikan bukan hanya tentang gelar. Kamu ingin ilmu yang diperoleh dapat memberikan manfaat bagi orang lain dan lingkungan sekitar.',
      s: ['Memiliki kepedulian sosial.', 'Berorientasi pada kontribusi.', 'Tertarik pada solusi atas permasalahan nyata.'],
      g: 'Menjelaskan kontribusi secara konkret, bukan hanya menyampaikan keinginan untuk membuat perubahan.',
      m: ['Petakan pengalaman organisasi, kepemimpinan, atau kegiatan sosial.', 'Identifikasi masalah yang ingin kamu bantu selesaikan.', 'Hubungkan pengalaman dan rencana kontribusimu dalam motivation letter.'],
      rn: 'Motivation Letter & Impact Narrative Mentoring',
      rd: 'AETHER dapat membantu mengembangkan cerita personal, menghubungkan pengalaman dengan tujuan studi, serta menyusun narasi kontribusi yang lebih kuat dan autentik.',
      rc: 'Develop Your Impact Story', dev: 'Tell Your Impact Story'
    },
    {
      n: 'Global Explorer', sh: 'Global', q: '“The World Is My Classroom.”', col: '#12B5A6',
      tags: ['Open-minded', 'Adaptable', 'Curious'],
      d: 'Kamu tertarik pada pengalaman lintas budaya, lingkungan internasional, dan perspektif baru. Kamu melihat beasiswa sebagai kesempatan untuk memperluas wawasan dan mengembangkan diri.',
      s: ['Terbuka terhadap pengalaman baru.', 'Adaptif terhadap lingkungan berbeda.', 'Memiliki rasa ingin tahu terhadap dunia.'],
      g: 'Memastikan pilihan universitas dan program beasiswa bukan hanya menarik, tetapi benar-benar sesuai dengan tujuan akademikmu.',
      m: ['Tentukan negara dan universitas berdasarkan bidang studi.', 'Bandingkan persyaratan dan karakteristik program beasiswa.', 'Buat daftar dokumen dan persyaratan untuk setiap target.'],
      rn: 'Scholarship Research & Application Planning',
      rd: 'AETHER dapat membantu memetakan pilihan program, membandingkan persyaratan, dan menyusun prioritas aplikasi sesuai profil serta tujuan studi.',
      rc: 'Explore Your Scholarship Options', dev: 'Find Your Global Opportunity'
    },
    {
      n: 'Scholarship Strategist', sh: 'Strategy', q: '“Preparation Turns Chances into Opportunities.”', col: '#A855F7',
      tags: ['Organized', 'Meticulous', 'Prepared'],
      d: 'Kamu memahami bahwa mendapatkan beasiswa membutuhkan persiapan. Kamu cenderung menyukai keteraturan, perencanaan, dan evaluasi sebelum mengambil keputusan.',
      s: ['Terorganisasi dan sistematis.', 'Teliti dalam mempersiapkan dokumen.', 'Mampu menyusun prioritas.'],
      g: 'Jangan sampai terlalu lama menyempurnakan persiapan hingga kehilangan kesempatan untuk mendaftar.',
      m: ['Buat kalender persiapan dan tenggat aplikasi.', 'Periksa kelengkapan dokumen dan persyaratan.', 'Lakukan evaluasi CV, study plan, dan motivation letter sebelum pendaftaran.'],
      rn: 'Scholarship Application Readiness Review',
      rd: 'AETHER dapat membantu mengevaluasi kesiapan dokumen, memberikan masukan perbaikan, dan menyusun prioritas persiapan aplikasi.',
      rc: 'Review Your Application', dev: 'Master Your Application Strategy'
    }
  ];

  const SPR = [
    ['p_bulb', 'h_woman_bulb'],
    ['p_read', 'h_woman_write'],
    ['p_cheer', 'h_pair_cheer'],
    ['p_bino', 'h_man_magn'],
    ['p_write', 'h_man_check']
  ];

  const EX = [
    { role: 'Pemburu Mimpi Besar', st: 62, ram: 'Lolos sambil nulis mimpi baru', steps: ['Pilih bidang studi', 'Daftar 3–5 beasiswa', 'Susun study plan'], bp: [4, 1] },
    { role: 'Kutu Buku Berprestasi', st: 48, ram: 'Lolos, jurnalmu sudah antre', steps: ['Rekap prestasi akademik', 'Pilih pengalaman terbaik', 'Rapikan CV akademik'], bp: [0, 2] },
    { role: 'Pembawa Perubahan', st: 55, ram: 'Lolos, dampakmu menyusul', steps: ['Petakan kegiatan sosial', 'Tentukan masalah favoritmu', 'Tulis motivation letter'], bp: [1, 3] },
    { role: 'Penjelajah Dunia', st: 58, ram: 'Lolos dan paspor sudah siap', steps: ['Pilih negara & kampus', 'Bandingkan persyaratan', 'Buat daftar dokumen'], bp: [4, 0] },
    { role: 'Perencana Handal', st: 71, ram: 'Lolos, checklist tercentang semua', steps: ['Buat kalender tenggat', 'Cek kelengkapan dokumen', 'Review CV & letter'], bp: [3, 1] }
  ];
  EX.forEach((e, i) => Object.assign(P[i], e));

  const BR = [
    ['Mengubah mimpimu jadi rencana nyata', 'Memperkuat mimpi dengan ilmu'],
    ['Memberi arah untuk ilmumu', 'Menghubungkan ilmu dengan dampak'],
    ['Membekali misimu dengan ilmu', 'Memperluas dampakmu ke dunia'],
    ['Merapikan rencana petualanganmu', 'Menjaga tujuanmu tetap jelas'],
    ['Menambah pilihan di rencanamu', 'Menguatkan isi dokumenmu']
  ];

  const MAP = [
    [0, 1, 2, 3, 4], [1, 2, 3, 0, 4], [4, 1, 0, 2, 3], [1, 3, 0, 2, 4],
    [0, 1, 2, 3, 4], [1, 3, 2, 4, 0], [4, 3, 0, 1, 2], [1, 3, 4, 2, 0],
    [0, 1, 2, 3, 4], [0, 1, 2, 3, 4], [1, 0, 2, 3, 4], [0, 1, 2, 3, 4]
  ];

  const Q = [
    ['Apa alasan terbesarmu ingin mendapatkan beasiswa?', ['Aku ingin membuka kesempatan untuk mencapai masa depan yang lebih besar.', 'Aku ingin memperdalam ilmu dan mengembangkan kemampuan akademikku.', 'Aku ingin menggunakan pendidikan untuk memberikan dampak nyata.', 'Aku ingin merasakan pengalaman belajar di lingkungan dan budaya yang berbeda.', 'Aku ingin membuktikan bahwa persiapan dan strategi yang tepat bisa membawaku lolos seleksi.']],
    ['Jika mendapatkan kesempatan kuliah dengan beasiswa, hal pertama yang terlintas dalam pikiranmu adalah …', ['Kesempatan untuk belajar lebih banyak dan menjadi ahli di bidang yang kusukai.', 'Bagaimana pengalaman ini bisa membantuku memberikan kontribusi lebih besar.', 'Negara, universitas, dan lingkungan baru yang bisa aku jelajahi.', 'Bagaimana kesempatan ini bisa mendekatkanku pada cita-cita jangka panjang.', 'Apa saja persyaratan dan langkah yang harus segera kupersiapkan.']],
    ['Ketika melihat teman berhasil mendapatkan beasiswa, bagaimana reaksimu?', ['Aku ikut termotivasi dan mulai menyusun strategi agar bisa mengikuti jejaknya.', 'Aku penasaran dengan pengalaman akademik dan proses belajarnya.', 'Aku membayangkan kesempatan besar yang mungkin bisa kuraih juga.', 'Aku ingin tahu bagaimana pengalaman tersebut mengubah kehidupan dan kontribusinya.', 'Aku tertarik mengetahui pengalaman hidup dan lingkungan baru yang didapatkannya.']],
    ['Apa yang paling membuatmu tertarik ketika melihat sebuah program beasiswa?', ['Kesempatan mengembangkan ilmu, melakukan riset, dan belajar dari para ahli.', 'Kesempatan memperluas jaringan internasional dan mengenal perspektif baru.', 'Peluang untuk mewujudkan rencana masa depan yang selama ini kuimpikan.', 'Kesempatan membangun solusi dan memberikan manfaat bagi masyarakat.', 'Kejelasan program, persyaratan, fasilitas, dan peluang keberhasilannya.']],
    ['Apa yang biasanya kamu lakukan ketika memiliki target besar?', ['Membayangkan hasil akhir dan menjadikannya motivasi untuk terus maju.', 'Mencari informasi, membaca, dan mempelajari hal-hal yang berkaitan dengan target tersebut.', 'Memikirkan siapa saja yang akan mendapatkan manfaat dari keberhasilanku.', 'Mencari berbagai pengalaman dan peluang baru yang bisa mendukung targetku.', 'Membuat tahapan kerja, tenggat waktu, dan daftar prioritas.']],
    ['Menurutmu, apa yang paling menggambarkan kelebihan dirimu?', ['Aku memiliki rasa ingin tahu dan semangat belajar yang tinggi.', 'Aku punya keberanian untuk mencoba peluang yang belum pernah kucoba.', 'Aku mampu melihat persoalan dari sudut pandang yang lebih luas dan berorientasi pada dampak.', 'Aku cukup teliti dalam menyusun rencana dan mengambil keputusan.', 'Aku memiliki tujuan hidup yang jelas dan selalu berusaha mendekatinya.']],
    ['Jika harus menghadapi kegagalan dalam seleksi beasiswa, apa yang kemungkinan kamu lakukan?', ['Mengevaluasi kekurangan, memperbaiki persiapan, lalu mencoba lagi.', 'Mencari program atau negara lain yang mungkin memberikan kesempatan berbeda.', 'Mengingat kembali tujuan besarku agar tetap termotivasi.', 'Memperdalam kompetensi dan memperkuat kualitas akademikku.', 'Mengingat bahwa tujuan akhirnya bukan hanya lolos, tetapi juga bisa memberikan kontribusi.']],
    ['Kamu mendapatkan waktu satu tahun sebelum mendaftar beasiswa. Apa yang paling ingin kamu lakukan?', ['Memperkuat kemampuan akademik, membaca literatur, atau mengembangkan riset.', 'Mencari pengalaman baru, membangun relasi, dan mengeksplorasi berbagai peluang.', 'Menyusun target, jadwal, dan strategi persiapan secara sistematis.', 'Mengembangkan proyek atau kegiatan yang memberikan dampak bagi lingkungan.', 'Mematangkan tujuan studi dan menentukan masa depan yang ingin dicapai.']],
    ['Hal apa yang paling ingin kamu tunjukkan kepada panel seleksi beasiswa?', ['Aku memiliki visi yang kuat dan tahu apa yang ingin kucapai.', 'Aku memiliki kapasitas akademik dan kesungguhan untuk terus belajar.', 'Aku punya pengalaman yang menunjukkan bahwa aku mampu membawa perubahan.', 'Aku memiliki keterbukaan untuk belajar dari lingkungan dan perspektif baru.', 'Aku adalah kandidat yang serius, terencana, dan memahami tujuan studiku.']],
    ['Ketika memilih universitas atau program studi, apa yang paling kamu pertimbangkan?', ['Kesesuaiannya dengan impian dan tujuan karier jangka panjangku.', 'Kualitas akademik, kurikulum, dan reputasi risetnya.', 'Potensi ilmu yang dipelajari untuk menyelesaikan persoalan nyata.', 'Pengalaman internasional dan kesempatan memperluas wawasan.', 'Kesesuaian persyaratan, peluang beasiswa, dan kesiapan dokumen.']],
    ['Apa yang paling membuatmu merasa perjalanan beasiswamu bermakna?', ['Ketika aku berhasil mengembangkan pengetahuan dan menjadi lebih kompeten.', 'Ketika aku berhasil melampaui batas diriku dan meraih kesempatan yang sebelumnya terasa jauh.', 'Ketika ilmu yang kudapatkan bisa memberikan manfaat bagi orang lain.', 'Ketika aku bisa mengenal dunia, budaya, dan perspektif yang lebih luas.', 'Ketika setiap tahapan persiapan berjalan sesuai rencana dan membawaku semakin dekat dengan tujuan.']],
    ['Jika perjalanan beasiswamu adalah sebuah cerita, judul apa yang paling menggambarkan dirimu?', ['The Journey to My Biggest Dream', 'A Lifetime of Learning', 'Education for a Greater Impact', 'Beyond Borders, Beyond Limits', 'A Strategic Step to Success']]
  ];

  const $ = id => document.getElementById(id);
  let ans = [], cur = 0, blob = null, shareTxt = '';
  const IM = {};

  const imgReady = Promise.all(Object.entries(ST).map(([k, u]) => {
    const i = new Image();
    i.src = u;
    IM[k] = i;
    return i.decode().catch(() => {});
  }));

  const fontsReady = Promise.all(
    [500, 700, 800].map(w => document.fonts.load(`${w} 16px AetherSans`).catch(() => {}))
  );

  const sparkle = (c, x, y, r, f = '#FFC93C') => {
    c.beginPath();
    for (let i = 0; i < 8; i++) {
      const a = i * Math.PI / 4, d = i % 2 ? r * .28 : r;
      c.lineTo(x + Math.cos(a) * d, y + Math.sin(a) * d);
    }
    c.closePath();
    c.fillStyle = f;
    c.fill();
  };

  const pers = i => MAP[i][ans[i]];
  function score() {
    const s = [0, 0, 0, 0, 0];
    ans.forEach((a, i) => s[MAP[i][a]]++);
    return s;
  }
  function pick(c) {
    if (c.length < 2) return c;
    const a = pers(11);
    if (c.includes(a)) return [a];
    const b = pers(0);
    if (c.includes(b)) return [b];
    return c;
  }
  function compute() {
    const s = score(), all = [0, 1, 2, 3, 4], mx = Math.max(...s), top = pick(all.filter(i => s[i] === mx));
    const Pm = top[0], co = top.length > 1;
    let S = co ? top[1] : null;
    if (S === null) {
      const rest = all.filter(i => i !== Pm), m2 = Math.max(...rest.map(i => s[i]));
      S = pick(rest.filter(i => s[i] === m2))[0];
    }
    return { s, P: Pm, S, co };
  }

  async function card(r) {
    try { await fontsReady; await imgReady; } catch (e) {}
    const W = 1080, H = 2300, cv = document.createElement('canvas');
    cv.width = W; cv.height = H;
    const c = cv.getContext('2d');
    const F = 'AetherSans, Inter, Arial, sans-serif', t = P[r.P], GOLD = '#FFC93C', MUT = '#6B7FA8', ICE = '#CFE0FF';
    const font = (w, z) => c.font = `${w} ${z}px ${F}`;
    const rr = (x, y, w, h, R, f, st, lw = 3) => {
      c.beginPath(); c.roundRect(x, y, w, h, R);
      if (f) { c.fillStyle = f; c.fill(); }
      if (st) { c.lineWidth = lw; c.strokeStyle = st; c.stroke(); }
    };
    const fit = (txt, w, z, wt = 800) => { font(wt, z); while (c.measureText(txt).width > w && z > 14) font(wt, --z); };
    const wrap = (txt, x, y, w, lh) => {
      let l = '';
      for (const wd of txt.split(' ')) {
        const q = l ? l + ' ' + wd : wd;
        if (c.measureText(q).width > w && l) { c.fillText(l, x, y); y += lh; l = wd; }
        else l = q;
      }
      c.fillText(l, x, y);
    };
    const white = (x, y, w, h) => {
      c.save(); c.shadowColor = 'rgba(11,31,75,.16)'; c.shadowBlur = 30; c.shadowOffsetY = 10;
      rr(x, y, w, h, 28, '#fff'); c.restore();
      rr(x + 16, y + 22, 7, h - 44, 4, t.col);
    };
    const label = (txt, x, y) => {
      font(700, 18); c.fillStyle = MUT; c.textAlign = 'left'; c.letterSpacing = '2px';
      c.fillText(txt, x, y); c.letterSpacing = '0px';
    };

    const bg = c.createLinearGradient(0, 0, 0, H);
    bg.addColorStop(0, '#D6E7FF'); bg.addColorStop(1, '#F7FAFF');
    c.fillStyle = bg; c.fillRect(0, 0, W, H);
    [[920, 200, 300, 'rgba(255,255,255,.75)'], [80, 1050, 320, 'rgba(27,43,107,.06)'], [1010, 1550, 280, 'rgba(255,201,60,.22)'], [60, 1800, 260, 'rgba(255,255,255,.7)']].forEach(([x, y, R, f]) => {
      c.beginPath(); c.arc(x, y, R, 0, 7); c.fillStyle = f; c.fill();
    });

    {
      const lg = IM.logo, lh = 128, lw = lh * lg.naturalWidth / lg.naturalHeight;
      c.drawImage(lg, (W - lw) / 2, 12, lw, lh);
      c.textAlign = 'center'; font(700, 19); c.fillStyle = NAVY; c.letterSpacing = '6px';
      c.fillText('SCHOLARSHIP PERSONA', W / 2 + 3, 172); c.letterSpacing = '0px';
    }

    const A0 = [31, 50, 144], B0 = [14, 27, 77], pc = (y, a = 1) => {
      const f = Math.min(1, Math.max(0, (y - 330) / 620));
      return `rgba(${A0.map((v, i) => Math.round(v + (B0[i] - v) * f)).join(',')},${a})`;
    };
    const pg = c.createLinearGradient(0, 330, 0, 950);
    pg.addColorStop(0, pc(330)); pg.addColorStop(1, pc(950));
    c.save(); c.shadowColor = 'rgba(11,31,75,.35)'; c.shadowBlur = 40; c.shadowOffsetY = 16; rr(40, 330, 1000, 620, 52, pg); c.restore();
    c.save(); c.beginPath(); c.roundRect(40, 330, 1000, 620, 52); c.clip();
    c.beginPath(); c.arc(540, 520, 300, 0, 7); c.strokeStyle = 'rgba(255,201,60,.22)'; c.lineWidth = 3; c.setLineDash([3, 16]); c.lineCap = 'round'; c.stroke(); c.setLineDash([]);
    const gl = c.createRadialGradient(540, 500, 0, 540, 500, 330);
    gl.addColorStop(0, 'rgba(120,160,255,.35)'); gl.addColorStop(1, 'rgba(120,160,255,0)');
    c.fillStyle = gl; c.fillRect(40, 330, 1000, 620); c.restore();

    const SP = SPR[r.P];
    const hI = IM[SP[1]], pI = IM[SP[0]];
    let sh = 410;
    const wd = h => [h * hI.naturalWidth / hI.naturalHeight, h * pI.naturalWidth / pI.naturalHeight];
    let [hw, pw] = wd(sh);
    if (hw + pw - 30 > 780) { sh *= 780 / (hw + pw - 30);[hw, pw] = wd(sh); }
    const hx = W / 2 - (hw + pw - 30) / 2, px = hx + hw - 30;
    const put = (img, x, y, w, h, rot) => {
      c.save(); c.shadowColor = 'rgba(0,0,0,.32)'; c.shadowBlur = 26; c.shadowOffsetY = 14;
      c.translate(x + w / 2, y + h / 2); c.rotate(rot); c.drawImage(img, -w / 2, -h / 2, w, h); c.restore();
    };
    put(hI, hx, 190, hw, sh, -.05); put(pI, px, 220, pw, sh, .04);
    sparkle(c, 150, 420, 22); sparkle(c, 935, 470, 16); sparkle(c, 200, 560, 12, '#fff'); sparkle(c, 890, 330, 12, '#fff');

    c.save(); c.translate(962, 222); c.rotate(.18); c.beginPath(); c.arc(0, 0, 76, 0, 7);
    c.fillStyle = GOLD; c.fill(); c.lineWidth = 6; c.strokeStyle = '#fff'; c.stroke();
    c.textAlign = 'center'; c.fillStyle = NAVY; font(800, 48); c.fillText(Math.round(r.s[r.P] / 12 * 100) + '%', 0, 12);
    font(700, 18); c.letterSpacing = '3px'; c.fillText('MATCH', 3, 40); c.letterSpacing = '0px'; c.restore();

    c.textAlign = 'center'; font(700, 22); c.fillStyle = GOLD; c.letterSpacing = '9px'; c.fillText('KAMU ADALAH', 544, 665); c.letterSpacing = '0px';
    const [w1, ...rs] = t.n.split(' '), w2 = rs.join(' ');
    fit(w1, 900, 96); c.fillStyle = '#fff'; c.fillText(w1, W / 2, 752);
    fit(w2, 900, 96); c.fillStyle = GOLD; c.fillText(w2, W / 2, 846);
    font(500, 26); c.fillStyle = ICE; wrap(t.q, 540, 896, 860, 34);

    font(700, 25);
    const ws = t.tags.map(x => c.measureText(x).width + 60), tot = ws.reduce((a, b) => a + b) + 28;
    let tx = (W - tot) / 2;
    t.tags.forEach((tg, i) => {
      c.save(); c.shadowColor = 'rgba(11,31,75,.14)'; c.shadowBlur = 14; c.shadowOffsetY = 5;
      rr(tx, 985, ws[i], 50, 25, '#fff'); c.restore();
      c.beginPath(); c.arc(tx + 25, 1010, 8, 0, 7); c.fillStyle = t.col; c.fill();
      c.fillStyle = NAVY; c.textAlign = 'left'; font(700, 25); c.fillText(tg, tx + 42, 1019);
      tx += ws[i] + 14;
    });
    const sty = r.co ? `Co-persona · ${t.n} + ${P[r.S].n}` : `Sisi lainmu · ${P[r.S].n}`;
    font(700, 27);
    const sw = c.measureText(sty).width + 70;
    rr((W - sw) / 2, 1058, sw, 56, 28, NAVY);
    c.fillStyle = '#fff'; c.textAlign = 'center'; c.fillText(sty, W / 2, 1095);

    white(40, 1140, 500, 365); label('PERSONA MIX', 74, 1182);
    const cx = 290, cy = 1352, Rd = 92, pt = i => { const a = -Math.PI / 2 + i * 2 * Math.PI / 5; return [Math.cos(a), Math.sin(a)]; };
    [.33, .66, 1].forEach(k => {
      c.beginPath();
      for (let i = 0; i < 5; i++) { const [a, b] = pt(i); c[i ? 'lineTo' : 'moveTo'](cx + a * Rd * k, cy + b * Rd * k); }
      c.closePath(); c.lineWidth = 2; c.strokeStyle = '#D5E2F5'; c.stroke();
    });
    for (let i = 0; i < 5; i++) { const [a, b] = pt(i); c.beginPath(); c.moveTo(cx, cy); c.lineTo(cx + a * Rd, cy + b * Rd); c.stroke(); }
    const mx = Math.max(...r.s, 1);
    c.beginPath();
    r.s.forEach((v, i) => { const [a, b] = pt(i), k = .12 + .88 * v / mx; c[i ? 'lineTo' : 'moveTo'](cx + a * Rd * k, cy + b * Rd * k); });
    c.closePath(); c.fillStyle = t.col + '66'; c.fill(); c.lineWidth = 5; c.strokeStyle = t.col; c.lineJoin = 'round'; c.stroke();
    r.s.forEach((v, i) => {
      const [a, b] = pt(i), k = .12 + .88 * v / mx;
      c.beginPath(); c.arc(cx + a * Rd * k, cy + b * Rd * k, 8, 0, 7); c.fillStyle = P[i].col; c.fill();
      c.lineWidth = 3; c.strokeStyle = '#fff'; c.stroke();
      c.textAlign = 'center'; font(700, 20); c.fillStyle = NAVY;
      c.fillText(P[i].sh, cx + a * (Rd + 46), cy + b * (Rd + 46) - 2);
      font(800, 23); c.fillText(Math.round(v / 12 * 100) + '%', cx + a * (Rd + 46), cy + b * (Rd + 46) + 23);
    });

    const stat = (y, lab) => { white(560, y, 480, 111); label(lab, 594, y + 36); c.textAlign = 'left'; };
    stat(1140, 'GAYA BURU BEASISWA'); fit(t.role, 420, 34, 700); c.fillStyle = NAVY; c.fillText(t.role, 594, 1140 + 82);
    stat(1271, 'TINGKAT PANIK DEADLINE');
    c.beginPath(); c.moveTo(594, 1271 + 82); c.lineTo(626, 1271 + 82); c.lineTo(610, 1271 + 52); c.closePath();
    c.fillStyle = NAVY; c.fill(); font(800, 42); c.fillText(t.st + '%', 640, 1271 + 82);
    rr(790, 1271 + 58, 220, 22, 11, '#DCE9FA'); rr(790, 1271 + 58, Math.max(22, 220 * t.st / 100), 22, 11, t.col);
    stat(1402, 'RAMALAN PENGUMUMAN'); font(700, 24); c.fillStyle = NAVY; wrap(t.ram, 594, 1402 + 68, 420, 29);

    white(40, 1540, 1000, 200); label('LANGKAH BERIKUTNYA', 74, 1578);
    const B = IM.p_cheer, bh = 140, bw = bh * B.naturalWidth / B.naturalHeight;
    c.drawImage(B, 64, 1592, bw, bh);
    const sx = 64 + bw + 34;
    t.steps.forEach((x, i) => {
      const cy2 = 1622 + i * 48;
      c.beginPath(); c.arc(sx + 16, cy2, 16, 0, 7); c.fillStyle = GOLD; c.fill();
      c.fillStyle = NAVY; font(800, 18); c.textAlign = 'center'; c.fillText(i + 1, sx + 16, cy2 + 6);
      c.textAlign = 'left'; fit(x, 1010 - (sx + 46), 28, 600); c.fillStyle = NAVY; c.fillText(x, sx + 46, cy2 + 10);
    });

    white(40, 1764, 1000, 190); label('BESTIES BEASISWA KAMU', 74, 1804);
    t.bp.forEach((pi, k) => {
      const ex = 64 + k * 490, [pk, hk] = SPR[pi], Pi = IM[pk], Hm = IM[hk];
      let h2 = 98;
      const dim = h => [h * Hm.naturalWidth / Hm.naturalHeight, h * Pi.naturalWidth / Pi.naturalHeight];
      let [a, b] = dim(h2);
      if (a + b - 14 > 225) { h2 *= 225 / (a + b - 14); [a, b] = dim(h2); }
      put(Hm, ex, 1825 + (98 - h2) / 2, a, h2, -.05); put(Pi, ex + a - 14, 1838 + (98 - h2) / 2, b, h2, .05);
      const tx3 = ex + 236; fit(P[pi].n, 225, 24, 800); c.fillStyle = NAVY; c.textAlign = 'left'; c.fillText(P[pi].n, tx3, 1856);
      font(500, 20); c.fillStyle = MUT; wrap(BR[r.P][k], tx3, 1884, 225, 25);
    });

    c.save(); c.shadowColor = 'rgba(11,31,75,.3)'; c.shadowBlur = 30; c.shadowOffsetY = 12;
    const rg = c.createLinearGradient(40, 0, 1040, 0);
    rg.addColorStop(0, '#1F3290'); rg.addColorStop(1, '#0E1B4D');
    rr(40, 1978, 1000, 200, 32, rg); c.restore();
    c.textAlign = 'left'; font(700, 18); c.fillStyle = GOLD; c.letterSpacing = '3px'; c.fillText('AETHER RECOMMENDS', 74, 2018); c.letterSpacing = '0px';
    font(500, 20); c.fillStyle = ICE; c.fillText('Fokus · ' + t.dev, 74, 2046);
    font(800, 31); c.fillStyle = '#fff'; wrap(t.rn, 74, 2090, 640, 37);
    font(700, 23); c.fillStyle = GOLD; c.fillText(t.rc, 74, 2160);
    const rw = c.measureText(t.rc).width;
    c.beginPath(); c.moveTo(74 + rw + 14, 2144); c.lineTo(74 + rw + 30, 2153); c.lineTo(74 + rw + 14, 2162); c.closePath(); c.fill();
    const cp = IM.cap;
    put(cp, 820, 2006, cp.naturalWidth / cp.naturalHeight * 140, 140, .07);
    sparkle(c, 990, 2030, 15); sparkle(c, 790, 2150, 10, '#fff');

    rr(100, 2202, 880, 56, 28, GOLD);
    const ft = 'Temukan persona beasiswamu di AETHER · aetheredutech.com';
    fit(ft, 820, 25, 700); c.fillStyle = NAVY; c.textAlign = 'center'; c.fillText(ft, 540, 2239);
    font(500, 20); c.fillStyle = MUT; c.fillText('@aetheredutech.official', 540, 2284);
    return cv;
  }

  function show(id) {
    $('sp-brand').style.display = id === 'sp-result' ? 'none' : 'inline-flex';
    ['sp-intro', 'sp-quiz', 'sp-result'].forEach(x => $(x).classList.toggle('sp-hide', x !== id));
    const root = $('spQuizRoot');
    if (root) {
      const y = root.getBoundingClientRect().top + window.scrollY - 140;
      window.scrollTo({ top: Math.max(0, y), behavior: 'smooth' });
    }
  }

  function render() {
    const q = Q[cur];
    $('sp-cnt').textContent = `Pertanyaan ${cur + 1} / 12`;
    $('sp-pg').style.width = (cur / 12 * 100) + '%';
    $('sp-qt').textContent = `QUESTION ${String(cur + 1).padStart(2, '0')}`;
    $('sp-qp').textContent = q[0];
    $('sp-back').style.visibility = cur ? 'visible' : 'hidden';
    const o = $('sp-qo');
    o.textContent = '';
    q[1].forEach((tx, i) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'sp-o';
      const l = document.createElement('b');
      l.textContent = 'ABCDE'[i];
      const sp = document.createElement('span');
      sp.textContent = tx;
      b.append(l, sp);
      b.onclick = () => {
        ans[cur] = i;
        if (cur < 11) { cur++; render(); }
        else finish();
      };
      o.append(b);
    });
  }

  async function finish() {
    show('sp-result');
    $('sp-res').removeAttribute('src');
    $('sp-msg').textContent = 'Menyusun hasilmu… ❄️';
    const r = compute(), t = P[r.P], cv = await card(r);
    $('sp-res').src = cv.toDataURL('image/png');
    blob = await new Promise(ok => cv.toBlob(ok, 'image/png'));
    shareTxt = `Scholarship Persona-ku: The ${t.n}! ${t.q} Cek punyamu di AETHER ❄️`;
    $('sp-msg').textContent = '';
    $('sp-about').textContent = t.d;
    $('sp-dev').textContent = 'Fokus: ' + t.dev;
    $('sp-gr').textContent = t.g;
    $('sp-str').textContent = '';
    t.s.forEach(x => {
      const sp = document.createElement('span');
      sp.textContent = x.replace(/\.$/, '');
      $('sp-str').append(sp);
    });
    $('sp-rn').textContent = t.rn;
    $('sp-rd').textContent = t.rd;
    $('sp-rcta').textContent = t.rc + ' →';
    const wa = LINKS.wa + '?text=' + encodeURIComponent('Halo AETHER! Hasil Scholarship Persona saya: The ' + t.n + '. Saya tertarik dengan ' + t.rn + '. Boleh konsultasi awal?');
    $('sp-rcta').href = wa;
    $('sp-lwa').href = wa;
    $('sp-lig').href = LINKS.ig;
    $('sp-lweb').href = LINKS.web;
  }

  $('sp-go').onclick = () => { ans = []; cur = 0; show('sp-quiz'); render(); };
  $('sp-back').onclick = () => { if (cur) { cur--; render(); } };
  $('sp-re').onclick = () => { ans = []; cur = 0; show('sp-intro'); };

  $('sp-sv').onclick = () => {
    if (!blob) return;
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'aether-scholarship-persona.png';
    document.body.appendChild(a);
    a.click();
    a.remove();
    setTimeout(() => URL.revokeObjectURL(url), 1000);
    $('sp-msg').textContent = 'Gambar berhasil diunduh! 🎉';
  };

  $('sp-sh').onclick = async () => {
    try {
      const f = new File([blob], 'aether-scholarship-persona.png', { type: 'image/png' });
      if (navigator.canShare && navigator.canShare({ files: [f] })) await navigator.share({ files: [f], text: shareTxt });
      else if (navigator.share) await navigator.share({ text: shareTxt });
      else {
        await navigator.clipboard.writeText(shareTxt);
        $('sp-msg').textContent = 'Teks disalin! Simpan gambarnya lalu tempel saat membagikan.';
      }
    } catch (e) {
      if (!e || e.name !== 'AbortError') $('sp-msg').textContent = 'Simpan gambarnya dulu, lalu bagikan secara manual.';
    }
  };

  $('sp-h1').src = ST.h_woman_bulb;
  $('sp-h2').src = ST.p_bulb;
  $('sp-h3').src = ST.h_man_bulb;
  $('sp-logo').src = ST.logo;
})();
</script>
@endsection
