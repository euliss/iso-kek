<?php

/*
|--------------------------------------------------------------------------
| Konten halaman depan (microsite) yang bisa diedit lewat CMS
|--------------------------------------------------------------------------
|
| Nilai di file ini adalah TEKS AWAL. CMS (menu "Tampilan Depan") hanya
| menyimpan perubahan di database; kolom yang dikosongkan kembali ke teks awal.
|
| - groups : pengelompokan teks per section di halaman CMS
| - texts  : teks tunggal. type: text (default) | textarea | url | email | youtube
|            bilingual=false berarti hanya satu isian (berlaku untuk ID & EN)
| - lists  : daftar yang bisa ditambah/hapus/diurutkan (narasumber, agenda, FAQ)
|
*/

return [

    'groups' => [
        'hero' => 'Hero & info singkat',
        'about' => 'Tentang acara',
        'speakers' => 'Narasumber (judul section)',
        'agenda' => 'Agenda (judul section)',
        'kek' => '25 KEK & video',
        'venue' => 'Lokasi & peta',
        'register' => 'Pendaftaran (3 kartu)',
        'faq' => 'Tanya jawab (judul section)',
        'contact' => 'Kontak panitia',
        'general' => 'Menu, top bar & footer',
    ],

    'texts' => [
        // Hero & info singkat
        'hero_subhead' => ['group' => 'hero', 'label' => 'Sub-judul hero', 'type' => 'textarea',
            'id' => 'Unlocking Economic Value, Accelerating Investment & Strengthening Strategic Partnership',
            'en' => 'Unlocking Economic Value, Accelerating Investment & Strengthening Strategic Partnership'],
        'hero_city_date' => ['group' => 'hero', 'label' => 'Kota & tanggal di bawah sub-judul',
            'id' => 'Jakarta, 21 Desember 2026', 'en' => 'Jakarta, 21 December 2026'],
        'btn_register' => ['group' => 'hero', 'label' => 'Tombol daftar (hero & header)',
            'id' => 'Daftar Sekarang', 'en' => 'Register Now'],
        'btn_explore' => ['group' => 'hero', 'label' => 'Tombol kedua hero',
            'id' => 'Lihat agenda', 'en' => 'See the agenda'],
        'meta_date_label' => ['group' => 'hero', 'label' => 'Strip info: label tanggal',
            'id' => 'Tanggal Acara', 'en' => 'Event Date'],
        'meta_date_val' => ['group' => 'hero', 'label' => 'Strip info: tanggal',
            'id' => 'Senin, 21 Desember 2026', 'en' => 'Monday, 21 December 2026'],
        'meta_venue_label' => ['group' => 'hero', 'label' => 'Strip info: label lokasi',
            'id' => 'Lokasi', 'en' => 'Venue'],
        'meta_venue_val' => ['group' => 'hero', 'label' => 'Strip info: lokasi',
            'id' => 'Hotel Borobudur Jakarta', 'en' => 'Hotel Borobudur Jakarta'],
        'meta_venue_sub' => ['group' => 'hero', 'label' => 'Strip info: kota',
            'id' => 'Flores Ballroom, Jakarta Pusat', 'en' => 'Flores Ballroom, Central Jakarta'],
        'meta_org_label' => ['group' => 'hero', 'label' => 'Strip info: label penyelenggara',
            'id' => 'Penyelenggara', 'en' => 'Organized by'],
        'meta_org_val' => ['group' => 'hero', 'label' => 'Strip info: penyelenggara',
            'id' => 'Sekretariat Jenderal Dewan Nasional KEK', 'en' => 'Secretariat General of the National Council for SEZs'],

        // Tentang acara
        'sec1_title' => ['group' => 'about', 'label' => 'Judul section',
            'id' => 'Prospek ekonomi dan investasi KEK menuju 2027.', 'en' => 'The economic and investment outlook for SEZs in 2027.'],
        'sec1_desc' => ['group' => 'about', 'label' => 'Deskripsi di samping judul', 'type' => 'textarea',
            'id' => 'Forum strategis yang menampilkan perkembangan, capaian, peluang investasi, serta prospek pengembangan Kawasan Ekonomi Khusus (KEK) di Indonesia.',
            'en' => 'A strategic forum showcasing the progress, achievements, investment opportunities, and development prospects of Indonesia\'s Special Economic Zones (SEZs).'],
        'sec1_highlight' => ['group' => 'about', 'label' => 'Kotak sorotan biru', 'type' => 'textarea',
            'id' => 'Dalam mengejar target pertumbuhan ekonomi nasional 8% menuju 2029, KEK memegang peran strategis dalam memperkuat daya saing investasi dan pemerataan ekonomi di luar Jawa.',
            'en' => 'As Indonesia pursues its target of 8% national economic growth by 2029, SEZs play a strategic role in strengthening investment competitiveness and balanced development.'],
        'sec1_p1' => ['group' => 'about', 'label' => 'Paragraf 1', 'type' => 'textarea',
            'id' => 'Indonesia SEZ Outlook 2027 diselenggarakan oleh Sekretariat Jenderal Dewan Nasional Kawasan Ekonomi Khusus untuk memperkuat peran KEK sebagai instrumen percepatan investasi, peningkatan daya saing industri, dan penggerak pertumbuhan ekonomi nasional.',
            'en' => 'Indonesia SEZ Outlook 2027 is convened by the Secretariat General of the National Council for Special Economic Zones, recognizing the strategic role of SEZs in attracting investment, advancing industrial transformation, and driving sustainable economic growth.'],
        'sec1_p2' => ['group' => 'about', 'label' => 'Paragraf 2', 'type' => 'textarea',
            'id' => 'Forum tingkat tinggi ini membahas prospek ekonomi dan investasi Indonesia tahun 2027, menghadirkan pandangan para menteri mengenai investasi dan pertumbuhan ekonomi, serta penandatanganan kemitraan strategis untuk memperkuat kolaborasi dan mendorong realisasi peluang investasi di berbagai KEK.',
            'en' => 'This high-level forum provides insights into Indonesia\'s economic and investment outlook for 2027, features ministerial perspectives on investment and economic growth, and hosts strategic partnership signings to strengthen collaboration and advance investment opportunities across SEZs.'],
        'pill_1_title' => ['group' => 'about', 'label' => 'Kartu 1: judul',
            'id' => 'Pandangan Para Menteri', 'en' => 'Ministerial Perspectives'],
        'pill_1_desc' => ['group' => 'about', 'label' => 'Kartu 1: isi', 'type' => 'textarea',
            'id' => 'Para menteri menyampaikan pandangan mengenai investasi dan pertumbuhan ekonomi Indonesia tahun 2027.',
            'en' => 'Ministers share their perspectives on investment and economic growth in Indonesia for 2027.'],
        'pill_2_title' => ['group' => 'about', 'label' => 'Kartu 2: judul',
            'id' => 'Penandatanganan Kemitraan Strategis', 'en' => 'Strategic Partnership Signings'],
        'pill_2_desc' => ['group' => 'about', 'label' => 'Kartu 2: isi', 'type' => 'textarea',
            'id' => 'Kemitraan strategis untuk memperkuat kolaborasi dan mendorong realisasi peluang investasi di KEK.',
            'en' => 'Strategic partnerships to strengthen collaboration and advance investment opportunities in SEZs.'],
        'pill_3_title' => ['group' => 'about', 'label' => 'Kartu 3: judul',
            'id' => 'Networking Sessions', 'en' => 'Networking Sessions'],
        'pill_3_desc' => ['group' => 'about', 'label' => 'Kartu 3: isi', 'type' => 'textarea',
            'id' => 'Mempertemukan pemerintah, pengelola KEK, calon investor, dan mitra strategis untuk menjajaki kerja sama.',
            'en' => 'Connecting government, SEZ developers and operators, prospective investors, and strategic partners to explore cooperation.'],

        // Narasumber
        'sec2_title' => ['group' => 'speakers', 'label' => 'Judul section',
            'id' => 'Opening Remarks dan Dua Sesi Investment Forum', 'en' => 'Opening Remarks and Two Investment Forum Sessions'],
        'sec2_desc' => ['group' => 'speakers', 'label' => 'Deskripsi', 'type' => 'textarea',
            'id' => 'Delapan BUPP KEK memaparkan kesiapan kawasan dan peluang investasi, dipandu moderator dari Setjen Dewan Nasional KEK atau Kemenko Perekonomian. Susunan narasumber masih bersifat tentatif dan dapat berubah.',
            'en' => 'Eight SEZ developers present their zones\' readiness and investment opportunities, moderated by the Secretariat General of the National Council for SEZs or the Coordinating Ministry for Economic Affairs. The speaker line-up is tentative and subject to change.'],

        'session1_title' => ['group' => 'speakers', 'label' => 'Sesi 1: judul panel',
            'id' => 'Sesi 1: Industrial Sector', 'en' => 'Session 1: Industrial Sector'],
        'session1_subtitle' => ['group' => 'speakers', 'label' => 'Sesi 1: tema panel',
            'id' => 'Building an Integrated Supply Chain Ecosystem in SEZs', 'en' => 'Building an Integrated Supply Chain Ecosystem in SEZs'],
        'session2_title' => ['group' => 'speakers', 'label' => 'Sesi 2: judul panel',
            'id' => 'Sesi 2: Emerging Growth Sectors', 'en' => 'Session 2: Emerging Growth Sectors'],
        'session2_subtitle' => ['group' => 'speakers', 'label' => 'Sesi 2: tema panel',
            'id' => 'Unlocking New Growth Engines: Digital, Health, Tourism & Education', 'en' => 'Unlocking New Growth Engines: Digital, Health, Tourism & Education'],

        // Agenda
        'sec3_title' => ['group' => 'agenda', 'label' => 'Judul section',
            'id' => 'Agenda Senin, 21 Desember 2026.', 'en' => 'Agenda for Monday, 21 December 2026.'],
        'sec3_desc' => ['group' => 'agenda', 'label' => 'Deskripsi', 'type' => 'textarea',
            'id' => 'Susunan acara lengkap segera diumumkan. Acara dimulai pukul 09.00 WIB.',
            'en' => 'The full programme will be announced soon. The event starts at 09.00 WIB (UTC+7).'],

        // 25 KEK & video
        'sec4_title' => ['group' => 'kek', 'label' => 'Judul section',
            'id' => '25 Kawasan Ekonomi Khusus di Indonesia.', 'en' => '25 Special Economic Zones across Indonesia.'],
        'sec4_desc' => ['group' => 'kek', 'label' => 'Deskripsi', 'type' => 'textarea',
            'id' => 'Informasi lengkap dan profil potensi 25 Kawasan Ekonomi Khusus yang tersebar di wilayah strategis Indonesia.',
            'en' => 'Get to know the profiles and key information of Indonesia\'s 25 Special Economic Zones.'],
        'sec4_video' => ['group' => 'kek', 'label' => 'Link video YouTube', 'type' => 'youtube', 'bilingual' => false,
            'id' => 'https://www.youtube.com/watch?v=yYtU1Z_wDhs'],
        'sec4_box_count' => ['group' => 'kek', 'label' => 'Angka besar di kotak', 'bilingual' => false,
            'id' => '25'],
        'sec4_box_count_label' => ['group' => 'kek', 'label' => 'Teks di samping angka',
            'id' => 'Kawasan Ekonomi Khusus', 'en' => 'Special Economic Zones'],
        'sec4_box_title' => ['group' => 'kek', 'label' => 'Judul kotak',
            'id' => 'Profil, sektor, dan insentif setiap KEK.', 'en' => 'Profiles, sectors and incentives of every SEZ.'],
        'sec4_box_desc' => ['group' => 'kek', 'label' => 'Isi kotak', 'type' => 'textarea',
            'id' => 'Pelajari fokus sektor, fasilitas insentif fiskal, masterplan kawasan, dan infrastruktur penunjang dari setiap KEK.',
            'en' => 'Browse each zone\'s focus sectors, fiscal incentives, and infrastructure readiness.'],
        'sec4_box_link' => ['group' => 'kek', 'label' => 'Teks link',
            'id' => 'Buka Direktori Resmi KEK', 'en' => 'Open Official SEZ Directory'],
        'sec4_box_url' => ['group' => 'kek', 'label' => 'Alamat link', 'type' => 'url', 'bilingual' => false,
            'id' => 'https://kek.go.id'],

        // Lokasi & peta
        'sec5_title' => ['group' => 'venue', 'label' => 'Judul section',
            'id' => 'Flores Ballroom, Hotel Borobudur Jakarta.', 'en' => 'Flores Ballroom, Hotel Borobudur Jakarta.'],
        'sec5_desc' => ['group' => 'venue', 'label' => 'Deskripsi', 'type' => 'textarea',
            'id' => 'Indonesia SEZ Outlook 2027 akan diselenggarakan di Flores Ballroom, Hotel Borobudur Jakarta.',
            'en' => 'Indonesia SEZ Outlook 2027 will take place at the Flores Ballroom, Hotel Borobudur Jakarta.'],
        'venue_name' => ['group' => 'venue', 'label' => 'Nama tempat', 'bilingual' => false,
            'id' => 'Hotel Borobudur Jakarta, Flores Ballroom'],
        'venue_address' => ['group' => 'venue', 'label' => 'Alamat', 'type' => 'textarea', 'bilingual' => false,
            'id' => 'Jl. Lapangan Banteng Selatan No. 1, Ps. Baru, Sawah Besar, Jakarta Pusat'],
        'venue_map_query' => ['group' => 'venue', 'label' => 'Kata kunci Google Maps', 'bilingual' => false,
            'help' => 'Ditulis seperti saat mencari di Google Maps, mis. "Hotel Borobudur Jakarta".',
            'id' => 'Hotel Borobudur Jakarta'],

        // Pendaftaran
        'sec6_title' => ['group' => 'register', 'label' => 'Judul section',
            'id' => 'Pendaftaran investor, media, dan umum.', 'en' => 'Registration for investors, media and the public.'],
        'sec6_desc' => ['group' => 'register', 'label' => 'Deskripsi', 'type' => 'textarea',
            'id' => 'Pilih kategori yang paling sesuai dengan profil Anda sebelum melanjutkan ke formulir pendaftaran resmi.',
            'en' => 'Select the category that best describes you before continuing to the corresponding registration form.'],
        'cat_investor_title' => ['group' => 'register', 'label' => 'Kartu Investor: judul', 'id' => 'Investor', 'en' => 'Investor'],
        'cat_investor_desc' => ['group' => 'register', 'label' => 'Kartu Investor: isi', 'type' => 'textarea',
            'id' => 'Investor domestik dan asing yang ingin menjajaki peluang investasi di Kawasan Ekonomi Khusus Indonesia.',
            'en' => 'Domestic and foreign investors exploring investment opportunities in Indonesia\'s Special Economic Zones.'],
        'btn_reg_investor' => ['group' => 'register', 'label' => 'Kartu Investor: tombol',
            'id' => 'Daftar sebagai Investor', 'en' => 'Register as Investor'],
        'cat_media_title' => ['group' => 'register', 'label' => 'Kartu Media: judul', 'id' => 'Media', 'en' => 'Media'],
        'cat_media_desc' => ['group' => 'register', 'label' => 'Kartu Media: isi', 'type' => 'textarea',
            'id' => 'Jurnalis dan perwakilan media cetak, online, TV, dan radio yang akan meliput acara.',
            'en' => 'Journalists and representatives of print, online, TV, and radio media covering the event.'],
        'btn_reg_media' => ['group' => 'register', 'label' => 'Kartu Media: tombol',
            'id' => 'Daftar sebagai Media', 'en' => 'Register as Media'],
        'cat_general_title' => ['group' => 'register', 'label' => 'Kartu Umum: judul', 'id' => 'Umum', 'en' => 'General'],
        'cat_general_desc' => ['group' => 'register', 'label' => 'Kartu Umum: isi', 'type' => 'textarea',
            'id' => 'Masyarakat, praktisi, akademisi, dan mahasiswa.',
            'en' => 'The public, practitioners, academics, and students.'],
        'btn_reg_general' => ['group' => 'register', 'label' => 'Kartu Umum: tombol',
            'id' => 'Daftar sebagai Peserta Umum', 'en' => 'Register as General Attendee'],

        // Tanya jawab
        'sec7_title' => ['group' => 'faq', 'label' => 'Judul section',
            'id' => 'Informasi penting sebelum Anda hadir.', 'en' => 'Good to know before you go.'],
        'sec7_desc' => ['group' => 'faq', 'label' => 'Deskripsi', 'type' => 'textarea',
            'id' => 'Rincian informasi untuk membantu persiapan kehadiran Anda di Indonesia SEZ Outlook 2027.',
            'en' => 'Details to help you prepare for Indonesia SEZ Outlook 2027.'],

        // Kontak panitia
        'contact_tag' => ['group' => 'contact', 'label' => 'Label kecil', 'id' => 'Kontak Panitia', 'en' => 'Contact the organizers'],
        'contact_title' => ['group' => 'contact', 'label' => 'Judul',
            'id' => 'Ada pertanyaan seputar acara atau investasi KEK?', 'en' => 'Questions about the event or Indonesia\'s SEZs?'],
        'contact_desc' => ['group' => 'contact', 'label' => 'Baris kontak',
            'id' => 'Email: businessforum@kek.go.id | Telepon: (021) 3912491',
            'en' => 'Email: businessforum@kek.go.id | Phone: (021) 3912491'],
        'contact_btn' => ['group' => 'contact', 'label' => 'Tombol', 'id' => 'Hubungi Panitia', 'en' => 'Contact Organizers'],
        'contact_email' => ['group' => 'contact', 'label' => 'Email tujuan tombol', 'type' => 'email', 'bilingual' => false,
            'id' => 'businessforum@kek.go.id'],

        // Menu, top bar & footer
        'top_bar_title' => ['group' => 'general', 'label' => 'Bar paling atas',
            'id' => 'Sekretariat Jenderal Dewan Nasional Kawasan Ekonomi Khusus',
            'en' => 'Secretariat General of the National Council for Special Economic Zones'],
        'nav_about' => ['group' => 'general', 'label' => 'Menu: tentang', 'id' => 'Tentang Acara', 'en' => 'About'],
        'nav_speakers' => ['group' => 'general', 'label' => 'Menu: narasumber', 'id' => 'Narasumber', 'en' => 'Speakers'],
        'nav_agenda' => ['group' => 'general', 'label' => 'Menu: agenda', 'id' => 'Agenda', 'en' => 'Agenda'],
        'nav_venue' => ['group' => 'general', 'label' => 'Menu: lokasi', 'id' => 'Lokasi', 'en' => 'Venue'],
        'nav_faq' => ['group' => 'general', 'label' => 'Menu: tanya jawab', 'id' => 'Tanya Jawab', 'en' => 'FAQ'],
        'footer_org' => ['group' => 'general', 'label' => 'Footer',
            'id' => 'Diselenggarakan oleh Sekretariat Jenderal Dewan Nasional KEK',
            'en' => 'Organized by the Secretariat General of the National Council for SEZs'],
    ],

    'lists' => [
        'speakers' => [
            'label' => 'Narasumber',
            'singular' => 'narasumber',
            'photo' => true,
            'title_field' => 'name',
            'fields' => [
                'badge' => ['label' => 'Label (mis. Keynote, Sesi 1)', 'required' => true, 'max' => 40],
                'name' => ['label' => 'Nama', 'bilingual' => false, 'required' => true, 'max' => 120],
                'role' => ['label' => 'Jabatan / instansi', 'max' => 160],
                'topic' => ['label' => 'Topik paparan', 'type' => 'textarea', 'max' => 300],
                'description' => ['label' => 'Deskripsi singkat (opsional)', 'type' => 'textarea', 'max' => 600],
                'photo_url' => ['label' => 'Link foto (opsional, kalau tidak upload)', 'type' => 'url', 'bilingual' => false, 'max' => 500],
                'section' => ['label' => 'Tampil di bagian', 'type' => 'select', 'bilingual' => false, 'required' => true,
                    'options' => [
                        'opening' => 'Opening Remarks (paling atas, foto besar)',
                        'sesi1' => 'Sesi 1 (baris di bawah judul panel Sesi 1)',
                        'sesi2' => 'Sesi 2 (baris di bawah judul panel Sesi 2)',
                        'closing' => 'Closing Remarks (paling bawah, foto besar)',
                    ]],
            ],
            'defaults' => [
                ['section' => 'opening', 'badge' => ['id' => 'Opening Remarks', 'en' => 'Opening Remarks'], 'name' => 'Airlangga Hartarto',
                    'role' => ['id' => 'Menteri Koordinator Bidang Perekonomian', 'en' => 'Coordinating Minister for Economic Affairs'],
                    'topic' => ['id' => 'Indonesia Economic Outlook: KEK as a Strategic Engine of National Economic Growth', 'en' => 'Indonesia Economic Outlook: SEZs as a Strategic Engine of National Economic Growth'],
                    'photo_url' => 'https://upload.wikimedia.org/wikipedia/commons/c/cf/Airlangga_Hartarto%2C_Menko_Perekonomian_2026_Official_Portrait.jpg'],
                ['section' => 'sesi1', 'badge' => ['id' => 'Pembicara', 'en' => 'Speaker'], 'name' => 'Nama',
                    'role' => ['id' => 'KEK Sei Mangkei', 'en' => 'Sei Mangkei SEZ']],
                ['section' => 'sesi1', 'badge' => ['id' => 'Pembicara', 'en' => 'Speaker'], 'name' => 'Nama',
                    'role' => ['id' => 'KEK Kendal', 'en' => 'Kendal SEZ']],
                ['section' => 'sesi1', 'badge' => ['id' => 'Pembicara', 'en' => 'Speaker'], 'name' => 'Nama',
                    'role' => ['id' => 'KEK Gresik', 'en' => 'Gresik SEZ']],
                ['section' => 'sesi1', 'badge' => ['id' => 'Pembicara', 'en' => 'Speaker'], 'name' => 'Nama',
                    'role' => ['id' => 'KEK Industropolis Batang', 'en' => 'Industropolis Batang SEZ']],
                ['section' => 'sesi1', 'badge' => ['id' => 'Moderator', 'en' => 'Moderator'], 'name' => 'Nama',
                    'role' => ['id' => '', 'en' => '']],
                ['section' => 'sesi2', 'badge' => ['id' => 'Pembicara', 'en' => 'Speaker'], 'name' => 'Nama',
                    'role' => ['id' => 'KEK Nongsa', 'en' => 'Nongsa SEZ']],
                ['section' => 'sesi2', 'badge' => ['id' => 'Pembicara', 'en' => 'Speaker'], 'name' => 'Nama',
                    'role' => ['id' => 'KEK ETKI Banten', 'en' => 'ETKI Banten SEZ']],
                ['section' => 'sesi2', 'badge' => ['id' => 'Pembicara', 'en' => 'Speaker'], 'name' => 'Nama',
                    'role' => ['id' => 'KEK Singhasari', 'en' => 'Singhasari SEZ']],
                ['section' => 'sesi2', 'badge' => ['id' => 'Pembicara', 'en' => 'Speaker'], 'name' => 'Nama',
                    'role' => ['id' => 'KEK Kura Kura Bali', 'en' => 'Kura Kura Bali SEZ']],
                ['section' => 'sesi2', 'badge' => ['id' => 'Moderator', 'en' => 'Moderator'], 'name' => 'Nama',
                    'role' => ['id' => '', 'en' => '']],
                ['section' => 'closing', 'badge' => ['id' => 'Closing Remarks', 'en' => 'Closing Remarks'], 'name' => 'Sekretaris Jenderal Dewan Nasional KEK',
                    'role' => ['id' => 'Sekretariat Jenderal Dewan Nasional Kawasan Ekonomi Khusus', 'en' => 'Secretariat General of the National Council for Special Economic Zones']],
            ],
        ],

        'agenda' => [
            'label' => 'Agenda',
            'singular' => 'agenda',
            'photo' => false,
            'title_field' => 'title',
            'fields' => [
                'time' => ['label' => 'Waktu (mis. 09:30 – 09:35)', 'required' => true, 'max' => 40],
                'title' => ['label' => 'Judul', 'required' => true, 'max' => 200],
                'description' => ['label' => 'Keterangan (opsional)', 'type' => 'textarea', 'max' => 600],
                'highlighted' => ['label' => 'Sorot dengan warna kuning', 'type' => 'checkbox'],
            ],
            /*
             * Kosong sampai susunan acara Indonesia SEZ Outlook 2027 final; isi lewat CMS Tampilan Depan.
             * Selama kosong, halaman depan hanya menampilkan judul dan deskripsi section agenda.
             */
            'defaults' => [],
        ],

        'faqs' => [
            'label' => 'Tanya Jawab',
            'singular' => 'pertanyaan',
            'photo' => false,
            'title_field' => 'question',
            'fields' => [
                'question' => ['label' => 'Pertanyaan', 'required' => true, 'max' => 200],
                'answer' => ['label' => 'Jawaban', 'type' => 'textarea', 'required' => true, 'max' => 2000],
            ],
            'defaults' => [
                ['question' => ['id' => 'Apa itu Indonesia SEZ Outlook 2027?', 'en' => 'What is Indonesia SEZ Outlook 2027?'],
                    'answer' => ['id' => 'Indonesia SEZ Outlook 2027 adalah forum tingkat tinggi yang menampilkan perkembangan, capaian, peluang investasi, dan prospek pengembangan KEK di Indonesia, menghadirkan pandangan para menteri mengenai investasi dan pertumbuhan ekonomi, serta penandatanganan kemitraan strategis. Diselenggarakan oleh Sekretariat Jenderal Dewan Nasional KEK.', 'en' => 'Indonesia SEZ Outlook 2027 is a high-level forum that showcases the progress, achievements, investment opportunities, and prospects of Indonesia\'s SEZs, featuring ministerial perspectives on investment and economic growth as well as strategic partnership signings. Organized by the Secretariat General of the National Council for SEZs.']],
                ['question' => ['id' => 'Kapan dan di mana acara berlangsung?', 'en' => 'When and where will the event take place?'],
                    'answer' => ['id' => 'Acara berlangsung pada Senin, 21 Desember 2026, mulai pukul 09.00 WIB hingga selesai di Flores Ballroom, Hotel Borobudur Jakarta.', 'en' => 'The event takes place on Monday, 21 December 2026, from 09.00 WIB (UTC+7) at the Flores Ballroom, Hotel Borobudur Jakarta.']],
                ['question' => ['id' => 'Bahasa apa yang digunakan selama acara?', 'en' => 'What language will the event be held in?'],
                    'answer' => ['id' => 'Bahasa pengantar acara adalah Bahasa Inggris.', 'en' => 'The event will be conducted in English.']],
                ['question' => ['id' => 'Bagaimana cara mendaftar?', 'en' => 'How can I register for the event?'],
                    'answer' => ['id' => 'Pilih kategori Investor, Media, atau Umum, lalu isi formulirnya. Tanda terima langsung dikirim ke email Anda, lalu panitia memverifikasi pendaftaran dan mengirim email konfirmasi setelah disetujui. Tamu undangan mendaftar melalui link pada surat undangan.', 'en' => 'Choose Investor, Media, or General, then complete the form. A receipt is emailed to you right away; the committee then verifies your registration and emails a confirmation once it is approved. Invited guests register through the link in their invitation letter.']],
                ['question' => ['id' => 'Bagaimana jika email saya sudah terdaftar sebelumnya?', 'en' => 'What happens if my email is already registered?'],
                    'answer' => ['id' => 'Anda tidak perlu mendaftar lagi. Sistem tidak membuat data ganda dan akan mengirim ulang konfirmasi ke email tersebut.', 'en' => 'There is no need to register again. The system will not create a duplicate and will resend the confirmation to that email.']],
                ['question' => ['id' => 'Apakah dapat mengikuti acara secara online (daring)?', 'en' => 'Can I attend the event online?'],
                    'answer' => ['id' => 'Ya, pada formulir registrasi tersedia opsi kehadiran Daring (Online). Akses live streaming interaktif akan dikirimkan ke email terdaftar.', 'en' => 'If an online attendance option is available for your registration category, you may select it during registration. Interactive streaming info will be emailed to you.']],
            ],
        ],
    ],

];
