/*
 * DATA PORTOFOLIO - EDIT BAGIAN YANG DIBUTUHKAN SAJA
 *
 * Menu data dipisahkan berdasarkan properti: profile, education, skills,
 * experience, projects, dan certificates. Setiap item memakai satu object.
 * Untuk menambah item array, salin object contoh lalu ubah isinya.
 * Contoh pengalaman: { title: 'Jabatan', company: 'Perusahaan', years: 'Periode', detail: 'Tugas' }
 */
window.portfolioData = {
  // 1. PROFIL: identitas, kontak, ringkasan, dan tautan sosial.
  profile: {
    name: 'Musa Umbu Hiwa Jurumana',
    // Isi otomatis dari Admin Editor, atau masukkan URL foto di sini.
    photo: '',
    role: 'IT Support / Staff IT',
    description: 'Kandidat IT Support dengan pengalaman kerja tujuh bulan di toko komputer dan enam bulan Praktik Kerja Lapangan (PKL) di Global Teknik. Berpengalaman dalam pengoperasian, pemeriksaan, dan perbaikan komputer serta dukungan jaringan. Bertanggung jawab, disiplin, mampu bekerja sama dalam tim, dan siap terus mengembangkan kemampuan di bidang teknologi informasi.',
    birth: '',
    address: 'Malang, Jawa Timur, Indonesia',
    email: '',
    phone: '',
    languages: 'Bahasa Indonesia (bahasa utama), Bahasa Inggris (50%)',
    personality: 'Bertanggung jawab, disiplin, mau belajar, dan dapat bekerja sama dalam tim.',
    careerGoal: 'Berkontribusi sebagai IT Staff yang mampu membantu menyelesaikan masalah komputer dan jaringan secara cepat dan tepat.',
    vision: 'Mengembangkan kemampuan teknologi informasi melalui pengalaman praktik dan lingkungan kerja profesional.',
    mission: 'Memberikan dukungan teknis yang rapi, teliti, dan dapat diandalkan sambil terus belajar hal baru.',
    cv: '',
    socials: { github: '', linkedin: '', instagram: '', facebook: '' }
  },
  // 2. PENDIDIKAN: salin satu object untuk menambah riwayat pendidikan.
  education: [
    { school: 'Sekolah Menengah Kejuruan (SMK)', major: 'Pendidikan kejuruan', years: 'Lulus 2023', detail: '' },
    { school: 'Sekolah Menengah Pertama (SMP)', major: 'Pendidikan menengah pertama', years: 'Lulus 2020', detail: '' },
    { school: 'Sekolah Dasar (SD)', major: 'Pendidikan dasar', years: 'Lulus 2017', detail: '' }
  ],
  // 3. KEAHLIAN TEKNIS: kemampuan yang disebutkan di CV.
  skills: [
    { name: 'Pengoperasian Komputer', icon: '\u{1F5A5}\u{FE0F}' },
    { name: 'Pemecahan Masalah Komputer', icon: '\u{1F527}' },
    { name: 'Pemeriksaan dan Perbaikan Perangkat Keras', icon: '\u{1F6E0}\u{FE0F}' },
    { name: 'Instalasi Jaringan', icon: '\u{1F310}' },
    { name: 'Pemecahan Masalah Jaringan', icon: '\u{1F4E1}' },
    { name: 'Perancangan dan Penyiapan Topologi Jaringan', icon: '\u{1F5FA}\u{FE0F}' },
  ],
  // KETERAMPILAN NONTEKNIS yang tercantum pada CV.
  softSkills: [
    { name: 'Bertanggung jawab', icon: '\u2713' },
    { name: 'Disiplin', icon: '\u23F1' },
    { name: 'Kerja sama tim', icon: '\u{1F465}' },
    { name: 'Kemauan untuk terus belajar', icon: '\u{1F4D8}' },
  ],
  // MINAT KARIER sesuai tujuan lamaran yang diminta.
  careerInterests: ['IT Support', 'Staff IT', 'Teknisi Komputer', 'Teknisi Jaringan'],
  // 4. PENGALAMAN: jabatan, perusahaan, periode, dan deskripsi.
  experience: [
    { title: 'Karyawan Toko Komputer', company: 'Toko Komputer, Bali, Indonesia', years: '7 bulan', detail: 'Mengenal berbagai perangkat, komponen, dan aksesori komputer. Mengoperasikan komputer, membantu menangani masalah komputer, serta mengembangkan keterampilan teknis melalui pekerjaan sehari-hari.' },
    { title: 'Peserta Praktik Kerja Lapangan (PKL)', company: 'Global Teknik', years: '6 bulan', detail: 'Memperoleh pengalaman praktik di lingkungan kerja teknis, mengembangkan pengetahuan dan keterampilan terkait komputer, serta mendapatkan sertifikat PKL.' }
  ],
  // 5. PROYEK: isi gambar jika aset proyek sudah tersedia.
  projects: [
    {
      title: 'UniTalk – Event UI/UX Design',
      type: 'UI/UX Design',
      category: 'Desain antarmuka dan pengalaman pengguna',
      description: 'Proyek desain UI/UX aplikasi UniTalk yang berfokus pada tampilan antarmuka dan pengalaman pengguna untuk kebutuhan informasi serta kegiatan event.',
      tech: ['Figma'],
      icon: 'UI',
      image: 'https://images.unsplash.com/photo-1559028012-481c04fa702d?auto=format&fit=crop&w=1200&q=85',
      linkLabel: 'View Figma Design',
      link: 'https://www.figma.com/design/gFbTAA9N8tna3RA4M356u1/UniTalk---Event-UI-UX?node-id=255-1392&t=VK9e9IPeaqZmpSct-1'
    },
    {
      title: 'Aurelia Motors – Luxury Car Website',
      type: 'Web Development',
      category: 'Website penjualan mobil mewah',
      description: 'Proyek pengembangan website penjualan mobil mewah dengan desain modern, elegan, dan profesional yang menampilkan koleksi mobil beserta informasi produk.',
      tech: ['HTML', 'CSS', 'JavaScript'],
      icon: 'CAR',
      image: 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=85'
    },
    {
      title: 'Website Penjualan Makanan Khas Nusantara',
      type: 'Web Development & E-Commerce',
      category: 'Platform digital makanan tradisional Indonesia',
      description: 'Proyek pembuatan website penjualan makanan khas Nusantara yang memperkenalkan berbagai makanan tradisional Indonesia melalui platform digital.',
      tech: [],
      icon: 'FOOD',
      image: 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=1200&q=85'
    },
    {
      title: 'Website Kuliner Khas Nusa Tenggara Timur – Sei Babi',
      type: 'Web Development & Kuliner Daerah',
      category: 'Promosi kuliner Nusa Tenggara Timur',
      description: 'Proyek website yang memperkenalkan dan mempromosikan kuliner khas Nusa Tenggara Timur, khususnya Sei Babi, sebagai salah satu makanan tradisional daerah.',
      tech: [],
      icon: 'SEI',
      image: 'https://images.unsplash.com/photo-1515003197210-e0cd71810b5f?auto=format&fit=crop&w=1200&q=85'
    },
    {
      title: 'Game Kolaboratif Tim UB UM',
      type: 'Game Development',
      category: 'Pengembangan game kolaboratif',
      description: 'Proyek pengembangan game kolaboratif yang mengutamakan interaksi, kerja sama, dan pengalaman bermain bersama dalam tim UB dan UM.',
      tech: [],
      icon: 'GAME',
      image: 'https://images.unsplash.com/photo-1493711662062-fa541adb3fc8?auto=format&fit=crop&w=1200&q=85'
    }
  ],
  // 6. SERTIFIKAT: judul, penerbit, tahun, dan gambar.
  certificates: [
    { title: 'Sertifikat Kolaborasi ICCF 2025 Nusantara – Umak Kipa Ilakes', issuer: 'ICCF / ICCN', year: '2025', image: 'assets/certificates/sertifikat-umak-kipa.jpg' },
    { title: 'Seminar Wawasan Kebangsaan – Bijak Bermedia, Satukan Bangsa', issuer: 'Institut Teknologi dan Bisnis Asia Malang', year: '6 Desember 2025', image: 'assets/certificates/seminar-wawasan-kebangsaan.jpg' },
    { title: 'Sertifikat Apresiasi Workshop Gemini Canvas', issuer: 'Komunitas AI & Gaming', year: '28 November 2025', image: 'assets/certificates/apresiasi-workshop-gemini-canvas.jpg' },
    { title: 'Public Speaking Master Your Voice Batch 32', issuer: 'Motiva Center', year: '4 Oktober 2025', image: 'assets/certificates/public-speaking-master-your-voice.jpg' },
    { title: 'Sertifikat UI/UX Design', issuer: 'Institut Teknologi dan Bisnis Asia Malang', year: '12 Maret 2026', image: 'assets/certificates/ui-ux-design-asia-malang.jpeg' },
    { title: 'AI Upskilling Program', issuer: 'Remote Skills Academy', year: 'Juni–November 2025', image: 'assets/certificates/ai-upskilling-program.jpg' },
    { title: 'Hour of Code – AI for Oceans', issuer: 'Code.org', year: 'Certificate of Completion', image: 'assets/certificates/hour-of-code.jpg' },
    { title: 'PKKMB Asia 2025', issuer: 'Institut Teknologi dan Bisnis Asia Malang', year: '2025', image: 'assets/certificates/pkkmb-asia-2025.jpg' }
  ]
};
