<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
        $cats = [
            ['Seminar & Workshop', 'seminar-workshop', 'bi-easel', 'Seminar, workshop, dan pelatihan'],
            ['Konser & Pertunjukan', 'konser-pertunjukan', 'bi-music-note-beamed', 'Konser musik, teater, dan pertunjukan'],
            ['Pendidikan', 'pendidikan', 'bi-mortarboard', 'Kegiatan pendidikan dan akademik'],
            ['Festival & Pameran', 'festival-pameran', 'bi-balloon', 'Festival, expo, dan pameran'],
            ['Komunitas', 'komunitas', 'bi-people', 'Meetup dan kegiatan komunitas'],
        ];
        foreach ($cats as [$n, $s, $i, $d]) {
            $this->db->table('event_categories')->insert(['category_name' => $n, 'slug' => $s, 'icon' => $i, 'description' => $d, 'created_at' => $now]);
        }

        $d = static fn (int $days) => date('Y-m-d', strtotime("+{$days} days"));
        $events = [
            // organizer, category, name, slug, days, start, end, venue, city, address, desc, tickets[name, price, quota, max]
            [2, 2, 'Konser Harmoni Nusantara 2027', 'konser-harmoni-nusantara-2027', 30, '19:00', '23:00', 'Istora Senayan', 'Jakarta', 'Jl. Pintu Satu Senayan, Gelora, Tanah Abang, Jakarta Pusat',
                'Malam penuh musik dari musisi lintas generasi Indonesia. Nikmati penampilan orkestra, band, dan penyanyi solo dengan tata cahaya spektakuler.',
                [['Early Bird', 150000, 100, 4], ['Regular', 200000, 300, 5], ['VIP', 250000, 50, 2]]],
            [2, 1, 'Workshop Laravel & CodeIgniter untuk Pemula', 'workshop-php-framework-pemula', 14, '09:00', '16:00', 'Gedung Cyber Lt. 3', 'Jakarta', 'Jl. Kuningan Barat No. 8, Jakarta Selatan',
                'Workshop praktik membangun aplikasi web dengan framework PHP modern. Peserta membawa laptop sendiri. Termasuk sertifikat, makan siang, dan materi.',
                [['Pelajar/Mahasiswa', 75000, 40, 2], ['Umum', 125000, 40, 3]]],
            [3, 3, 'Seminar Nasional Pendidikan Digital', 'seminar-nasional-pendidikan-digital', 21, '08:00', '15:00', 'Auditorium Universitas Gadjah Mada', 'Yogyakarta', 'Bulaksumur, Sleman, D.I. Yogyakarta',
                'Seminar nasional yang membahas transformasi pendidikan di era kecerdasan buatan bersama akademisi dan praktisi.',
                [['Peserta', 50000, 200, 5], ['Peserta + Sertifikat Cetak', 85000, 100, 5]]],
            [2, 4, 'Festival Kuliner & Kriya Bandung', 'festival-kuliner-kriya-bandung', 45, '10:00', '22:00', 'Lapangan Gasibu', 'Bandung', 'Jl. Diponegoro, Citarum, Bandung Wetan, Kota Bandung',
                'Festival tiga hari yang menghadirkan lebih dari 150 tenant kuliner dan kriya lokal, live music, dan workshop kerajinan.',
                [['Daily Pass', 25000, 1000, 10], ['3-Day Pass', 60000, 300, 5]]],
            [3, 5, 'Meetup Komunitas Developer Surabaya', 'meetup-developer-surabaya', 10, '18:30', '21:30', 'Coworking Space Koridor', 'Surabaya', 'Jl. Tunjungan No. 1-3, Genteng, Surabaya',
                'Meetup bulanan komunitas developer: lightning talk, networking, dan sesi tanya jawab.',
                [['Free Pass', 0, 80, 1], ['Supporter', 50000, 20, 2]]],
            [2, 1, 'Seminar UI/UX Design Fundamental', 'seminar-ui-ux-design-fundamental', 60, '13:00', '17:00', 'Hotel Santika', 'Semarang', 'Jl. Pandanaran No. 116, Semarang',
                'Belajar dasar riset pengguna, wireframing, dan prototyping bersama desainer produk berpengalaman.',
                [['Regular', 100000, 120, 4]]],
        ];
        foreach ($events as [$org, $cat, $name, $slug, $days, $st, $en, $venue, $city, $addr, $desc, $tickets]) {
            $this->db->table('events')->insert([
                'organizer_id' => $org + 0, 'category_id' => $cat, 'event_name' => $name, 'slug' => $slug, 'description' => $desc,
                'event_date' => $d($days), 'start_time' => $st, 'end_time' => $en, 'venue' => $venue, 'city' => $city, 'address' => $addr,
                'status' => 'published', 'created_at' => $now, 'updated_at' => $now,
            ]);
            $eventId = $this->db->insertID();
            foreach ($tickets as [$tn, $price, $quota, $max]) {
                $this->db->table('ticket_categories')->insert([
                    'event_id' => $eventId, 'ticket_name' => $tn, 'price' => $price, 'quota' => $quota, 'max_per_order' => $max,
                    'sale_start' => date('Y-m-d H:i:s', strtotime('-7 days')), 'sale_end' => $d($days - 1) . ' 23:59:59',
                    'status' => 'active', 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }
        // Satu event draft menunggu persetujuan admin
        $this->db->table('events')->insert([
            'organizer_id' => 3, 'category_id' => 5, 'event_name' => 'Hackathon Kampus 2027', 'slug' => 'hackathon-kampus-2027',
            'description' => 'Kompetisi membangun produk digital selama 24 jam.', 'event_date' => $d(75), 'start_time' => '08:00', 'end_time' => '20:00',
            'venue' => 'Gedung Serbaguna ITS', 'city' => 'Surabaya', 'address' => 'Kampus ITS Sukolilo, Surabaya', 'status' => 'pending',
            'created_at' => $now, 'updated_at' => $now,
        ]);

        // Petugas (user id 4) ditugaskan ke event 1, 2, 5
        foreach ([1, 2, 5] as $eid) {
            $this->db->table('event_officers')->insert(['event_id' => $eid, 'officer_id' => 4, 'assigned_at' => $now]);
        }
    }
}
