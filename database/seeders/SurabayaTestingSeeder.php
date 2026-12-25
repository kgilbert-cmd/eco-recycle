<?php

namespace Database\Seeders;

use App\Models\Pickup;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SurabayaTestingSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');
        $today = Carbon::today();

        // 1. 5 AKUN MITRA KURIR (MASING-MASING ZONA + NAMA SUPIR)
        User::updateOrCreate(
            ['email' => 'kurir.barat@ecorecycle.id'],
            ['name' => 'Pak Hendra Wijaya (Surabaya Barat)', 'password' => $password, 'role' => 'mitra_kurir', 'points' => 0]
        );
        User::updateOrCreate(
            ['email' => 'kurir.pusat@ecorecycle.id'],
            ['name' => 'Pak Agus Santoso (Surabaya Pusat)', 'password' => $password, 'role' => 'mitra_kurir', 'points' => 0]
        );
        User::updateOrCreate(
            ['email' => 'kurir.timur@ecorecycle.id'],
            ['name' => 'Mas Rizky Pratama (Surabaya Timur)', 'password' => $password, 'role' => 'mitra_kurir', 'points' => 0]
        );
        User::updateOrCreate(
            ['email' => 'kurir.selatan@ecorecycle.id'],
            ['name' => 'Pak Slamet Riyadi (Surabaya Selatan)', 'password' => $password, 'role' => 'mitra_kurir', 'points' => 0]
        );
        User::updateOrCreate(
            ['email' => 'kurir.utara@ecorecycle.id'],
            ['name' => 'Mas Dani Kurniawan (Surabaya Utara)', 'password' => $password, 'role' => 'mitra_kurir', 'points' => 0]
        );

        // 2. 15 AKUN CUSTOMER WARGA SURABAYA (3 CUSTOMER PER ZONA)
        $customersByZone = [
            'Pusat' => [
                User::updateOrCreate(['email' => 'budi.pusat@ecorecycle.id'], ['name' => 'Budi Santoso', 'password' => $password, 'role' => 'pribadi', 'points' => 1500]),
                User::updateOrCreate(['email' => 'siti.pusat@ecorecycle.id'], ['name' => 'Siti Aminah', 'password' => $password, 'role' => 'pribadi', 'points' => 5200]),
                User::updateOrCreate(['email' => 'andi.pusat@ecorecycle.id'], ['name' => 'Andi Wijaya', 'password' => $password, 'role' => 'pribadi', 'points' => 800]),
            ],
            'Timur' => [
                User::updateOrCreate(['email' => 'rina.timur@ecorecycle.id'], ['name' => 'Rina Kusuma', 'password' => $password, 'role' => 'pribadi', 'points' => 2400]),
                User::updateOrCreate(['email' => 'dedi.timur@ecorecycle.id'], ['name' => 'Dedi Pratama', 'password' => $password, 'role' => 'pribadi', 'points' => 1350]),
                User::updateOrCreate(['email' => 'tari.timur@ecorecycle.id'], ['name' => 'Tari Lestari', 'password' => $password, 'role' => 'pribadi', 'points' => 1900]),
            ],
            'Barat' => [
                User::updateOrCreate(['email' => 'dimas.barat@ecorecycle.id'], ['name' => 'Dimas Pratama', 'password' => $password, 'role' => 'pribadi', 'points' => 3100]),
                User::updateOrCreate(['email' => 'nadia.barat@ecorecycle.id'], ['name' => 'Nadia Utami', 'password' => $password, 'role' => 'pribadi', 'points' => 950]),
                User::updateOrCreate(['email' => 'bagas.barat@ecorecycle.id'], ['name' => 'Bagas Putra', 'password' => $password, 'role' => 'pribadi', 'points' => 1700]),
            ],
            'Selatan' => [
                User::updateOrCreate(['email' => 'maya.selatan@ecorecycle.id'], ['name' => 'Maya Putri', 'password' => $password, 'role' => 'pribadi', 'points' => 1100]),
                User::updateOrCreate(['email' => 'rizky.selatan@ecorecycle.id'], ['name' => 'Rizky Hidayat', 'password' => $password, 'role' => 'pribadi', 'points' => 600]),
                User::updateOrCreate(['email' => 'linda.selatan@ecorecycle.id'], ['name' => 'Linda Sari', 'password' => $password, 'role' => 'pribadi', 'points' => 2800]),
            ],
            'Utara' => [
                User::updateOrCreate(['email' => 'dewi.utara@ecorecycle.id'], ['name' => 'Dewi Anggraini', 'password' => $password, 'role' => 'pribadi', 'points' => 2100]),
                User::updateOrCreate(['email' => 'fajar.utara@ecorecycle.id'], ['name' => 'Fajar Nugroho', 'password' => $password, 'role' => 'pribadi', 'points' => 750]),
                User::updateOrCreate(['email' => 'eko.utara@ecorecycle.id'], ['name' => 'Eko Saputra', 'password' => $password, 'role' => 'pribadi', 'points' => 1600]),
            ],
        ];

        // 3. DAFTAR ALAMAT & KOORDINAT GPS ASLI PER ZONA
        $locationsByZone = [
            'Pusat' => [
                ['address' => 'Jl. Basuki Rahmat No. 45, Kec. Tegalsari, Surabaya Pusat', 'gps' => '-7.265512,112.741820'],
                ['address' => 'Jl. Tunjungan No. 88, Kec. Genteng, Surabaya Pusat', 'gps' => '-7.258410,112.738950'],
                ['address' => 'Jl. Semarang No. 12, Kec. Bubutan, Surabaya Pusat', 'gps' => '-7.250890,112.732110'],
                ['address' => 'Jl. Embong Malang No. 21, Kec. Genteng, Surabaya Pusat', 'gps' => '-7.261200,112.735400'],
                ['address' => 'Jl. Pemuda No. 30, Kec. Genteng, Surabaya Pusat', 'gps' => '-7.263450,112.747890'],
                ['address' => 'Jl. Pahlawan No. 104, Kec. Bubutan, Surabaya Pusat', 'gps' => '-7.246980,112.737610'],
            ],
            'Timur' => [
                ['address' => 'Jl. Arif Rahman Hakim No. 102, Kec. Sukolilo, Surabaya Timur', 'gps' => '-7.288950,112.781420'],
                ['address' => 'Jl. Rungkut Asri Timur No. 22, Kec. Rungkut, Surabaya Timur', 'gps' => '-7.321450,112.778920'],
                ['address' => 'Jl. Kertajaya Indah Tengah No. 14, Kec. Mulyorejo, Surabaya Timur', 'gps' => '-7.278500,112.776200'],
                ['address' => 'Jl. Merr Kalijudan No. 55, Kec. Mulyorejo, Surabaya Timur', 'gps' => '-7.269800,112.784100'],
                ['address' => 'Jl. Dharmahusada Indah No. 8, Kec. Mulyorejo, Surabaya Timur', 'gps' => '-7.268120,112.770450'],
                ['address' => 'Jl. Gebang Lor No. 17, Kec. Sukolilo, Surabaya Timur', 'gps' => '-7.283400,112.790120'],
            ],
            'Barat' => [
                ['address' => 'Jl. Raya Lontar Permai No. 33, Kec. Sambikerep, Surabaya Barat', 'gps' => '-7.279120,112.671340'],
                ['address' => 'Jl. Taman Golf Barat No. 11, Citraland, Surabaya Barat', 'gps' => '-7.291200,112.654320'],
                ['address' => 'Jl. HR Muhammad No. 78, Kec. Sukomanunggal, Surabaya Barat', 'gps' => '-7.283410,112.695210'],
                ['address' => 'Jl. Raya Darmo Permai No. 19, Kec. Sukomanunggal, Surabaya Barat', 'gps' => '-7.281050,112.698700'],
                ['address' => 'Jl. Manukan Tama No. 40, Kec. Tandes, Surabaya Barat', 'gps' => '-7.258740,112.668120'],
                ['address' => 'Jl. Bukit Darmo Boulevard No. 5, Kec. Dukuh Pakis, Surabaya Barat', 'gps' => '-7.287650,112.679800'],
            ],
            'Selatan' => [
                ['address' => 'Jl. Ketintang Baru III No. 19, Kec. Gayungan, Surabaya Selatan', 'gps' => '-7.314500,112.728900'],
                ['address' => 'Jl. Ahmad Yani No. 140, Kec. Gayungan, Surabaya Selatan', 'gps' => '-7.326780,112.731240'],
                ['address' => 'Jl. Diponegoro No. 67, Kec. Wonokromo, Surabaya Selatan', 'gps' => '-7.289120,112.734560'],
                ['address' => 'Jl. Jemursari Raya No. 82, Kec. Wonocolo, Surabaya Selatan', 'gps' => '-7.318900,112.749800'],
                ['address' => 'Jl. Karah Agung No. 15, Kec. Jambangan, Surabaya Selatan', 'gps' => '-7.312340,112.717890'],
                ['address' => 'Jl. Margorejo Indah No. 24, Kec. Wonocolo, Surabaya Selatan', 'gps' => '-7.320450,112.738900'],
            ],
            'Utara' => [
                ['address' => 'Jl. Kenjeran No. 210, Kec. Bulak, Surabaya Utara', 'gps' => '-7.235610,112.771230'],
                ['address' => 'Jl. Pegirian No. 88, Kec. Semampir, Surabaya Utara', 'gps' => '-7.224560,112.746780'],
                ['address' => 'Jl. Kapasan No. 42, Kec. Simokerto, Surabaya Utara', 'gps' => '-7.238900,112.749120'],
                ['address' => 'Jl. Rajawali No. 17, Kec. Krembangan, Surabaya Utara', 'gps' => '-7.234120,112.735670'],
                ['address' => 'Jl. Tanah Kali Kedinding No. 9, Kec. Kenjeran, Surabaya Utara', 'gps' => '-7.221980,112.768910'],
                ['address' => 'Jl. Perak Timur No. 112, Kec. Pabean Cantian, Surabaya Utara', 'gps' => '-7.218700,112.733450'],
            ],
        ];

        $wasteTypes = ['Plastik', 'Kertas & Kardus', 'Logam & Kaleng', 'Kaca'];
        $sessions = [
            'Sesi Pagi (08:00 - 11:00)',
            'Sesi Sore (13:30 - 16:30)',
        ];
        $notesList = [
            'Titip di pos satpam',
            'Kardus & kaleng sudah diikat rapi',
            'Rumah pagar hijau',
            'Botol sirup dalam krat',
            'Sebelah minimarket',
            'Titip di depan garasi',
            'Sudah dipilah per kategori',
            'Hubungi WA kalau sudah sampai',
        ];

        // 3.5 BERSIHKAN PICKUP LAMA DARI 15 AKUN DUMMY AGAR TIDAK DUPLIKAT
        $dummyCustomerIds = collect($customersByZone)->flatten()->pluck('id');
        Pickup::whereIn('user_id', $dummyCustomerIds)->delete();


        // 4. GENERATE PICKUP MASSAL UNTUK 31 HARI (HARI INI S/D 30 HARI KE DEPAN)
        // Setiap hari, setiap zona punya jadwal Sesi Pagi DAN Sesi Sore!
        for ($day = 0; $day <= 30; $day++) {
            $pickupDate = $today->copy()->addDays($day)->toDateString();

            foreach ($customersByZone as $zone => $customers) {
                $locations = $locationsByZone[$zone];

                foreach ($sessions as $sIndex => $sessionLabel) {
                    $customer = $customers[($day + $sIndex) % count($customers)];
                    $loc = $locations[($day + ($sIndex * 3)) % count($locations)];
                    $waste = $wasteTypes[($day + $sIndex) % count($wasteTypes)];
                    $noteText = $notesList[($day + $sIndex) % count($notesList)];
                    $weight = rand(35, 160) / 10; // 3.5 kg sampai 16.0 kg

                    Pickup::create([
                        'user_id'          => $customer->id,
                        'pickup_date'      => $pickupDate,
                        'address'          => $loc['address'],
                        'waste_type'       => $waste,
                        'estimated_weight' => $weight, // sudah pasti 3.5 - 16.0 kg (di bawah 20 kg)
                        'status'           => 'pending',
                        'notes'            => "{$sessionLabel} | GPS:{$loc['gps']} | {$noteText}",
                    ]);
                }
            }
        }
    }
}