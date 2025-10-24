<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
        // Seed provinces first
        // $this->seedProvinces();

        // Then seed cities
        // $this->seedCities();

        // $this->command->info('Indonesia location data seeded successfully!');

        DB::table('users')->insert([
            'nama' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }

    private function seedProvinces()
    {
        $provinces = [
            ['kode' => '11', 'nama' => 'ACEH'],
            ['kode' => '12', 'nama' => 'SUMATERA UTARA'],
            ['kode' => '13', 'nama' => 'SUMATERA BARAT'],
            ['kode' => '14', 'nama' => 'RIAU'],
            ['kode' => '15', 'nama' => 'JAMBI'],
            ['kode' => '16', 'nama' => 'SUMATERA SELATAN'],
            ['kode' => '17', 'nama' => 'BENGKULU'],
            ['kode' => '18', 'nama' => 'LAMPUNG'],
            ['kode' => '19', 'nama' => 'KEPULAUAN BANGKA BELITUNG'],
            ['kode' => '21', 'nama' => 'KEPULAUAN RIAU'],
            ['kode' => '31', 'nama' => 'DKI JAKARTA'],
            ['kode' => '32', 'nama' => 'JAWA BARAT'],
            ['kode' => '33', 'nama' => 'JAWA TENGAH'],
            ['kode' => '34', 'nama' => 'DI YOGYAKARTA'],
            ['kode' => '35', 'nama' => 'JAWA TIMUR'],
            ['kode' => '36', 'nama' => 'BANTEN'],
            ['kode' => '51', 'nama' => 'BALI'],
            ['kode' => '52', 'nama' => 'NUSA TENGGARA BARAT'],
            ['kode' => '53', 'nama' => 'NUSA TENGGARA TIMUR'],
            ['kode' => '61', 'nama' => 'KALIMANTAN BARAT'],
            ['kode' => '62', 'nama' => 'KALIMANTAN TENGAH'],
            ['kode' => '63', 'nama' => 'KALIMANTAN SELATAN'],
            ['kode' => '64', 'nama' => 'KALIMANTAN TIMUR'],
            ['kode' => '65', 'nama' => 'KALIMANTAN UTARA'],
            ['kode' => '71', 'nama' => 'SULAWESI UTARA'],
            ['kode' => '72', 'nama' => 'SULAWESI TENGAH'],
            ['kode' => '73', 'nama' => 'SULAWESI SELATAN'],
            ['kode' => '74', 'nama' => 'SULAWESI TENGGARA'],
            ['kode' => '75', 'nama' => 'GORONTALO'],
            ['kode' => '76', 'nama' => 'SULAWESI BARAT'],
            ['kode' => '81', 'nama' => 'MALUKU'],
            ['kode' => '82', 'nama' => 'MALUKU UTARA'],
            ['kode' => '91', 'nama' => 'PAPUA BARAT'],
            ['kode' => '94', 'nama' => 'PAPUA'],
        ];

        foreach ($provinces as $province) {
            DB::table('provinces')->updateOrInsert(
                ['kode' => $province['kode']],
                [
                    'nama' => $province['nama'],
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );
        }

        $this->command->info('Provinces seeded successfully!');
    }

    private function seedCities()
    {
        $this->seedCitiesForProvince('11', [
            ['kode' => '1101', 'nama' => 'KABUPATEN SIMEULUE'],
            ['kode' => '1102', 'nama' => 'KABUPATEN ACEH SINGKIL'],
            ['kode' => '1103', 'nama' => 'KABUPATEN ACEH SELATAN'],
            ['kode' => '1104', 'nama' => 'KABUPATEN ACEH TENGGARA'],
            ['kode' => '1105', 'nama' => 'KABUPATEN ACEH TIMUR'],
            ['kode' => '1106', 'nama' => 'KABUPATEN ACEH TENGAH'],
            ['kode' => '1107', 'nama' => 'KABUPATEN ACEH BARAT'],
            ['kode' => '1108', 'nama' => 'KABUPATEN ACEH BESAR'],
            ['kode' => '1109', 'nama' => 'KABUPATEN PIDIE'],
            ['kode' => '1110', 'nama' => 'KABUPATEN BIREUEN'],
            ['kode' => '1111', 'nama' => 'KABUPATEN ACEH UTARA'],
            ['kode' => '1112', 'nama' => 'KABUPATEN ACEH BARAT DAYA'],
            ['kode' => '1113', 'nama' => 'KABUPATEN GAYO LUES'],
            ['kode' => '1114', 'nama' => 'KABUPATEN ACEH TAMIANG'],
            ['kode' => '1115', 'nama' => 'KABUPATEN NAGAN RAYA'],
            ['kode' => '1116', 'nama' => 'KABUPATEN ACEH JAYA'],
            ['kode' => '1117', 'nama' => 'KABUPATEN BENER MERIAH'],
            ['kode' => '1118', 'nama' => 'KABUPATEN PIDIE JAYA'],
            ['kode' => '1171', 'nama' => 'KOTA BANDA ACEH'],
            ['kode' => '1172', 'nama' => 'KOTA SABANG'],
            ['kode' => '1173', 'nama' => 'KOTA LANGSA'],
            ['kode' => '1174', 'nama' => 'KOTA LHOKSEUMAWE'],
            ['kode' => '1175', 'nama' => 'KOTA SUBULUSSALAM']
        ]);

        $this->seedCitiesForProvince('12', [
            ['kode' => '1201', 'nama' => 'KABUPATEN NIAS'],
            ['kode' => '1202', 'nama' => 'KABUPATEN MANDAILING NATAL'],
            ['kode' => '1203', 'nama' => 'KABUPATEN TAPANULI SELATAN'],
            ['kode' => '1204', 'nama' => 'KABUPATEN TAPANULI TENGAH'],
            ['kode' => '1205', 'nama' => 'KABUPATEN TAPANULI UTARA'],
            ['kode' => '1206', 'nama' => 'KABUPATEN TOBA SAMOSIR'],
            ['kode' => '1207', 'nama' => 'KABUPATEN LABUHAN BATU'],
            ['kode' => '1208', 'nama' => 'KABUPATEN ASAHAN'],
            ['kode' => '1209', 'nama' => 'KABUPATEN SIMALUNGUN'],
            ['kode' => '1210', 'nama' => 'KABUPATEN DAIRI'],
            ['kode' => '1211', 'nama' => 'KABUPATEN KARO'],
            ['kode' => '1212', 'nama' => 'KABUPATEN DELI SERDANG'],
            ['kode' => '1213', 'nama' => 'KABUPATEN LANGKAT'],
            ['kode' => '1214', 'nama' => 'KABUPATEN NIAS SELATAN'],
            ['kode' => '1215', 'nama' => 'KABUPATEN HUMBANG HASUNDUTAN'],
            ['kode' => '1216', 'nama' => 'KABUPATEN PAKPAK BHARAT'],
            ['kode' => '1217', 'nama' => 'KABUPATEN SAMOSIR'],
            ['kode' => '1218', 'nama' => 'KABUPATEN SERDANG BEDAGAI'],
            ['kode' => '1219', 'nama' => 'KABUPATEN BATU BARA'],
            ['kode' => '1220', 'nama' => 'KABUPATEN PADANG LAWAS UTARA'],
            ['kode' => '1221', 'nama' => 'KABUPATEN PADANG LAWAS'],
            ['kode' => '1222', 'nama' => 'KABUPATEN LABUHAN BATU SELATAN'],
            ['kode' => '1223', 'nama' => 'KABUPATEN LABUHAN BATU UTARA'],
            ['kode' => '1224', 'nama' => 'KABUPATEN NIAS UTARA'],
            ['kode' => '1225', 'nama' => 'KABUPATEN NIAS BARAT'],
            ['kode' => '1271', 'nama' => 'KOTA SIBOLGA'],
            ['kode' => '1272', 'nama' => 'KOTA TANJUNG BALAI'],
            ['kode' => '1273', 'nama' => 'KOTA PEMATANG SIANTAR'],
            ['kode' => '1274', 'nama' => 'KOTA TEBING TINGGI'],
            ['kode' => '1275', 'nama' => 'KOTA MEDAN'],
            ['kode' => '1276', 'nama' => 'KOTA BINJAI'],
            ['kode' => '1277', 'nama' => 'KOTA PADANGSIDIMPUAN'],
            ['kode' => '1278', 'nama' => 'KOTA GUNUNGSITOLI']
        ]);

        $this->seedCitiesForProvince('13', [
            ['kode' => '1301', 'nama' => 'KABUPATEN KEPULAUAN MENTAWAI'],
            ['kode' => '1302', 'nama' => 'KABUPATEN PESISIR SELATAN'],
            ['kode' => '1303', 'nama' => 'KABUPATEN SOLOK'],
            ['kode' => '1304', 'nama' => 'KABUPATEN SIJUNJUNG'],
            ['kode' => '1305', 'nama' => 'KABUPATEN TANAH DATAR'],
            ['kode' => '1306', 'nama' => 'KABUPATEN PADANG PARIAMAN'],
            ['kode' => '1307', 'nama' => 'KABUPATEN AGAM'],
            ['kode' => '1308', 'nama' => 'KABUPATEN LIMA PULUH KOTA'],
            ['kode' => '1309', 'nama' => 'KABUPATEN PASAMAN'],
            ['kode' => '1310', 'nama' => 'KABUPATEN SOLOK SELATAN'],
            ['kode' => '1311', 'nama' => 'KABUPATEN DHARMASRAYA'],
            ['kode' => '1312', 'nama' => 'KABUPATEN PASAMAN BARAT'],
            ['kode' => '1371', 'nama' => 'KOTA PADANG'],
            ['kode' => '1372', 'nama' => 'KOTA SOLOK'],
            ['kode' => '1373', 'nama' => 'KOTA SAWAH LUNTO'],
            ['kode' => '1374', 'nama' => 'KOTA PADANG PANJANG'],
            ['kode' => '1375', 'nama' => 'KOTA BUKITTINGGI'],
            ['kode' => '1376', 'nama' => 'KOTA PAYAKUMBUH'],
            ['kode' => '1377', 'nama' => 'KOTA PARIAMAN']
        ]);

        $this->seedCitiesForProvince('14', [
            ['kode' => '1401', 'nama' => 'KABUPATEN KUANTAN SINGINGI'],
            ['kode' => '1402', 'nama' => 'KABUPATEN INDRAGIRI HULU'],
            ['kode' => '1403', 'nama' => 'KABUPATEN INDRAGIRI HILIR'],
            ['kode' => '1404', 'nama' => 'KABUPATEN PELALAWAN'],
            ['kode' => '1405', 'nama' => 'KABUPATEN S I A K'],
            ['kode' => '1406', 'nama' => 'KABUPATEN KAMPAR'],
            ['kode' => '1407', 'nama' => 'KABUPATEN ROKAN HULU'],
            ['kode' => '1408', 'nama' => 'KABUPATEN BENGKALIS'],
            ['kode' => '1409', 'nama' => 'KABUPATEN ROKAN HILIR'],
            ['kode' => '1410', 'nama' => 'KABUPATEN KEPULAUAN MERANTI'],
            ['kode' => '1471', 'nama' => 'KOTA PEKANBARU'],
            ['kode' => '1473', 'nama' => 'KOTA D U M A I']
        ]);

        $this->seedCitiesForProvince('15', [
            ['kode' => '1501', 'nama' => 'KABUPATEN KERINCI'],
            ['kode' => '1502', 'nama' => 'KABUPATEN MERANGIN'],
            ['kode' => '1503', 'nama' => 'KABUPATEN SAROLANGUN'],
            ['kode' => '1504', 'nama' => 'KABUPATEN BATANG HARI'],
            ['kode' => '1505', 'nama' => 'KABUPATEN MUARO JAMBI'],
            ['kode' => '1506', 'nama' => 'KABUPATEN TANJUNG JABUNG TIMUR'],
            ['kode' => '1507', 'nama' => 'KABUPATEN TANJUNG JABUNG BARAT'],
            ['kode' => '1508', 'nama' => 'KABUPATEN TEBO'],
            ['kode' => '1509', 'nama' => 'KABUPATEN BUNGO'],
            ['kode' => '1571', 'nama' => 'KOTA JAMBI'],
            ['kode' => '1572', 'nama' => 'KOTA SUNGAI PENUH']
        ]);

        $this->seedCitiesForProvince('16', [
            ['kode' => '1601', 'nama' => 'KABUPATEN OGAN KOMERING ULU'],
            ['kode' => '1602', 'nama' => 'KABUPATEN OGAN KOMERING ILIR'],
            ['kode' => '1603', 'nama' => 'KABUPATEN MUARA ENIM'],
            ['kode' => '1604', 'nama' => 'KABUPATEN LAHAT'],
            ['kode' => '1605', 'nama' => 'KABUPATEN MUSI RAWAS'],
            ['kode' => '1606', 'nama' => 'KABUPATEN MUSI BANYUASIN'],
            ['kode' => '1607', 'nama' => 'KABUPATEN BANYU ASIN'],
            ['kode' => '1608', 'nama' => 'KABUPATEN OGAN KOMERING ULU SELATAN'],
            ['kode' => '1609', 'nama' => 'KABUPATEN OGAN KOMERING ULU TIMUR'],
            ['kode' => '1610', 'nama' => 'KABUPATEN OGAN ILIR'],
            ['kode' => '1611', 'nama' => 'KABUPATEN EMPAT LAWANG'],
            ['kode' => '1612', 'nama' => 'KABUPATEN PENUKAL ABAB LEMATANG ILIR'],
            ['kode' => '1613', 'nama' => 'KABUPATEN MUSI RAWAS UTARA'],
            ['kode' => '1671', 'nama' => 'KOTA PALEMBANG'],
            ['kode' => '1672', 'nama' => 'KOTA PRABUMULIH'],
            ['kode' => '1673', 'nama' => 'KOTA PAGAR ALAM'],
            ['kode' => '1674', 'nama' => 'KOTA LUBUKLINGGAU']
        ]);

        $this->seedCitiesForProvince('17', [
            ['kode' => '1701', 'nama' => 'KABUPATEN BENGKULU SELATAN'],
            ['kode' => '1702', 'nama' => 'KABUPATEN REJANG LEBONG'],
            ['kode' => '1703', 'nama' => 'KABUPATEN BENGKULU UTARA'],
            ['kode' => '1704', 'nama' => 'KABUPATEN KAUR'],
            ['kode' => '1705', 'nama' => 'KABUPATEN SELUMA'],
            ['kode' => '1706', 'nama' => 'KABUPATEN MUKOMUKO'],
            ['kode' => '1707', 'nama' => 'KABUPATEN LEBONG'],
            ['kode' => '1708', 'nama' => 'KABUPATEN KEPAHIANG'],
            ['kode' => '1709', 'nama' => 'KABUPATEN BENGKULU TENGAH'],
            ['kode' => '1771', 'nama' => 'KOTA BENGKULU']
        ]);

        $this->seedCitiesForProvince('18', [
            ['kode' => '1801', 'nama' => 'KABUPATEN LAMPUNG BARAT'],
            ['kode' => '1802', 'nama' => 'KABUPATEN TANGGAMUS'],
            ['kode' => '1803', 'nama' => 'KABUPATEN LAMPUNG SELATAN'],
            ['kode' => '1804', 'nama' => 'KABUPATEN LAMPUNG TIMUR'],
            ['kode' => '1805', 'nama' => 'KABUPATEN LAMPUNG TENGAH'],
            ['kode' => '1806', 'nama' => 'KABUPATEN LAMPUNG UTARA'],
            ['kode' => '1807', 'nama' => 'KABUPATEN WAY KANAN'],
            ['kode' => '1808', 'nama' => 'KABUPATEN TULANGBAWANG'],
            ['kode' => '1809', 'nama' => 'KABUPATEN PESAWARAN'],
            ['kode' => '1810', 'nama' => 'KABUPATEN PRINGSEWU'],
            ['kode' => '1811', 'nama' => 'KABUPATEN MESUJI'],
            ['kode' => '1812', 'nama' => 'KABUPATEN TULANG BAWANG BARAT'],
            ['kode' => '1813', 'nama' => 'KABUPATEN PESISIR BARAT'],
            ['kode' => '1871', 'nama' => 'KOTA BANDAR LAMPUNG'],
            ['kode' => '1872', 'nama' => 'KOTA METRO']
        ]);

        $this->seedCitiesForProvince('19', [
            ['kode' => '1901', 'nama' => 'KABUPATEN BANGKA'],
            ['kode' => '1902', 'nama' => 'KABUPATEN BELITUNG'],
            ['kode' => '1903', 'nama' => 'KABUPATEN BANGKA BARAT'],
            ['kode' => '1904', 'nama' => 'KABUPATEN BANGKA TENGAH'],
            ['kode' => '1905', 'nama' => 'KABUPATEN BANGKA SELATAN'],
            ['kode' => '1906', 'nama' => 'KABUPATEN BELITUNG TIMUR'],
            ['kode' => '1971', 'nama' => 'KOTA PANGKAL PINANG']
        ]);

        $this->seedCitiesForProvince('21', [
            ['kode' => '2101', 'nama' => 'KABUPATEN KARIMUN'],
            ['kode' => '2102', 'nama' => 'KABUPATEN BINTAN'],
            ['kode' => '2103', 'nama' => 'KABUPATEN NATUNA'],
            ['kode' => '2104', 'nama' => 'KABUPATEN LINGGA'],
            ['kode' => '2105', 'nama' => 'KABUPATEN KEPULAUAN ANAMBAS'],
            ['kode' => '2171', 'nama' => 'KOTA B A T A M'],
            ['kode' => '2172', 'nama' => 'KOTA TANJUNG PINANG']
        ]);

        $this->seedCitiesForProvince('31', [
            ['kode' => '3101', 'nama' => 'KABUPATEN KEPULAUAN SERIBU'],
            ['kode' => '3171', 'nama' => 'KOTA JAKARTA SELATAN'],
            ['kode' => '3172', 'nama' => 'KOTA JAKARTA TIMUR'],
            ['kode' => '3173', 'nama' => 'KOTA JAKARTA PUSAT'],
            ['kode' => '3174', 'nama' => 'KOTA JAKARTA BARAT'],
            ['kode' => '3175', 'nama' => 'KOTA JAKARTA UTARA']
        ]);

        $this->seedCitiesForProvince('32', [
            ['kode' => '3201', 'nama' => 'KABUPATEN BOGOR'],
            ['kode' => '3202', 'nama' => 'KABUPATEN SUKABUMI'],
            ['kode' => '3203', 'nama' => 'KABUPATEN CIANJUR'],
            ['kode' => '3204', 'nama' => 'KABUPATEN BANDUNG'],
            ['kode' => '3205', 'nama' => 'KABUPATEN GARUT'],
            ['kode' => '3206', 'nama' => 'KABUPATEN TASIKMALAYA'],
            ['kode' => '3207', 'nama' => 'KABUPATEN CIAMIS'],
            ['kode' => '3208', 'nama' => 'KABUPATEN KUNINGAN'],
            ['kode' => '3209', 'nama' => 'KABUPATEN CIREBON'],
            ['kode' => '3210', 'nama' => 'KABUPATEN MAJALENGKA'],
            ['kode' => '3211', 'nama' => 'KABUPATEN SUMEDANG'],
            ['kode' => '3212', 'nama' => 'KABUPATEN INDRAMAYU'],
            ['kode' => '3213', 'nama' => 'KABUPATEN SUBANG'],
            ['kode' => '3214', 'nama' => 'KABUPATEN PURWAKARTA'],
            ['kode' => '3215', 'nama' => 'KABUPATEN KARAWANG'],
            ['kode' => '3216', 'nama' => 'KABUPATEN BEKASI'],
            ['kode' => '3217', 'nama' => 'KABUPATEN BANDUNG BARAT'],
            ['kode' => '3218', 'nama' => 'KABUPATEN PANGANDARAN'],
            ['kode' => '3271', 'nama' => 'KOTA BOGOR'],
            ['kode' => '3272', 'nama' => 'KOTA SUKABUMI'],
            ['kode' => '3273', 'nama' => 'KOTA BANDUNG'],
            ['kode' => '3274', 'nama' => 'KOTA CIREBON'],
            ['kode' => '3275', 'nama' => 'KOTA BEKASI'],
            ['kode' => '3276', 'nama' => 'KOTA DEPOK'],
            ['kode' => '3277', 'nama' => 'KOTA CIMAHI'],
            ['kode' => '3278', 'nama' => 'KOTA TASIKMALAYA'],
            ['kode' => '3279', 'nama' => 'KOTA BANJAR']
        ]);

        $this->seedCitiesForProvince('33', [
            ['kode' => '3301', 'nama' => 'KABUPATEN CILACAP'],
            ['kode' => '3302', 'nama' => 'KABUPATEN BANYUMAS'],
            ['kode' => '3303', 'nama' => 'KABUPATEN PURBALINGGA'],
            ['kode' => '3304', 'nama' => 'KABUPATEN BANJARNEGARA'],
            ['kode' => '3305', 'nama' => 'KABUPATEN KEBUMEN'],
            ['kode' => '3306', 'nama' => 'KABUPATEN PURWOREJO'],
            ['kode' => '3307', 'nama' => 'KABUPATEN WONOSOBO'],
            ['kode' => '3308', 'nama' => 'KABUPATEN MAGELANG'],
            ['kode' => '3309', 'nama' => 'KABUPATEN BOYOLALI'],
            ['kode' => '3310', 'nama' => 'KABUPATEN KLATEN'],
            ['kode' => '3311', 'nama' => 'KABUPATEN SUKOHARJO'],
            ['kode' => '3312', 'nama' => 'KABUPATEN WONOGIRI'],
            ['kode' => '3313', 'nama' => 'KABUPATEN KARANGANYAR'],
            ['kode' => '3314', 'nama' => 'KABUPATEN SRAGEN'],
            ['kode' => '3315', 'nama' => 'KABUPATEN GROBOGAN'],
            ['kode' => '3316', 'nama' => 'KABUPATEN BLORA'],
            ['kode' => '3317', 'nama' => 'KABUPATEN REMBANG'],
            ['kode' => '3318', 'nama' => 'KABUPATEN PATI'],
            ['kode' => '3319', 'nama' => 'KABUPATEN KUDUS'],
            ['kode' => '3320', 'nama' => 'KABUPATEN JEPARA'],
            ['kode' => '3321', 'nama' => 'KABUPATEN DEMAK'],
            ['kode' => '3322', 'nama' => 'KABUPATEN SEMARANG'],
            ['kode' => '3323', 'nama' => 'KABUPATEN TEMANGGUNG'],
            ['kode' => '3324', 'nama' => 'KABUPATEN KENDAL'],
            ['kode' => '3325', 'nama' => 'KABUPATEN BATANG'],
            ['kode' => '3326', 'nama' => 'KABUPATEN PEKALONGAN'],
            ['kode' => '3327', 'nama' => 'KABUPATEN PEMALANG'],
            ['kode' => '3328', 'nama' => 'KABUPATEN TEGAL'],
            ['kode' => '3329', 'nama' => 'KABUPATEN BREBES'],
            ['kode' => '3371', 'nama' => 'KOTA MAGELANG'],
            ['kode' => '3372', 'nama' => 'KOTA SURAKARTA'],
            ['kode' => '3373', 'nama' => 'KOTA SALATIGA'],
            ['kode' => '3374', 'nama' => 'KOTA SEMARANG'],
            ['kode' => '3375', 'nama' => 'KOTA PEKALONGAN'],
            ['kode' => '3376', 'nama' => 'KOTA TEGAL'],
        ]);

        $this->seedCitiesForProvince('34', [
            ['kode' => '3401', 'nama' => 'KABUPATEN KULON PROGO'],
            ['kode' => '3402', 'nama' => 'KABUPATEN BANTUL'],
            ['kode' => '3403', 'nama' => 'KABUPATEN GUNUNG KIDUL'],
            ['kode' => '3404', 'nama' => 'KABUPATEN SLEMAN'],
            ['kode' => '3471', 'nama' => 'KOTA YOGYAKARTA']
        ]);

        $this->seedCitiesForProvince('35', [
            ['kode' => '3501', 'nama' => 'KABUPATEN PACITAN'],
            ['kode' => '3502', 'nama' => 'KABUPATEN PONOROGO'],
            ['kode' => '3503', 'nama' => 'KABUPATEN TRENGGALEK'],
            ['kode' => '3504', 'nama' => 'KABUPATEN TULUNGAGUNG'],
            ['kode' => '3505', 'nama' => 'KABUPATEN BLITAR'],
            ['kode' => '3506', 'nama' => 'KABUPATEN KEDIRI'],
            ['kode' => '3507', 'nama' => 'KABUPATEN MALANG'],
            ['kode' => '3508', 'nama' => 'KABUPATEN LUMAJANG'],
            ['kode' => '3509', 'nama' => 'KABUPATEN JEMBER'],
            ['kode' => '3510', 'nama' => 'KABUPATEN BANYUWANGI'],
            ['kode' => '3511', 'nama' => 'KABUPATEN BONDOWOSO'],
            ['kode' => '3512', 'nama' => 'KABUPATEN SITUBONDO'],
            ['kode' => '3513', 'nama' => 'KABUPATEN PROBOLINGGO'],
            ['kode' => '3514', 'nama' => 'KABUPATEN PASURUAN'],
            ['kode' => '3515', 'nama' => 'KABUPATEN SIDOARJO'],
            ['kode' => '3516', 'nama' => 'KABUPATEN MOJOKERTO'],
            ['kode' => '3517', 'nama' => 'KABUPATEN JOMBANG'],
            ['kode' => '3518', 'nama' => 'KABUPATEN NGANJUK'],
            ['kode' => '3519', 'nama' => 'KABUPATEN MADIUN'],
            ['kode' => '3520', 'nama' => 'KABUPATEN MAGETAN'],
            ['kode' => '3521', 'nama' => 'KABUPATEN NGAWI'],
            ['kode' => '3522', 'nama' => 'KABUPATEN BOJONEGORO'],
            ['kode' => '3523', 'nama' => 'KABUPATEN TUBAN'],
            ['kode' => '3524', 'nama' => 'KABUPATEN LAMONGAN'],
            ['kode' => '3525', 'nama' => 'KABUPATEN GRESIK'],
            ['kode' => '3526', 'nama' => 'KABUPATEN BANGKALAN'],
            ['kode' => '3527', 'nama' => 'KABUPATEN SAMPANG'],
            ['kode' => '3528', 'nama' => 'KABUPATEN PAMEKASAN'],
            ['kode' => '3529', 'nama' => 'KABUPATEN SUMENEP'],
            ['kode' => '3571', 'nama' => 'KOTA KEDIRI'],
            ['kode' => '3572', 'nama' => 'KOTA BLITAR'],
            ['kode' => '3573', 'nama' => 'KOTA MALANG'],
            ['kode' => '3574', 'nama' => 'KOTA PROBOLINGGO'],
            ['kode' => '3575', 'nama' => 'KOTA PASURUAN'],
            ['kode' => '3576', 'nama' => 'KOTA MOJOKERTO'],
            ['kode' => '3577', 'nama' => 'KOTA MADIUN'],
            ['kode' => '3578', 'nama' => 'KOTA SURABAYA'],
            ['kode' => '3579', 'nama' => 'KOTA BATU']
        ]);

        $this->seedCitiesForProvince('36', [
            ['kode' => '3601', 'nama' => 'KABUPATEN PANDEGLANG'],
            ['kode' => '3602', 'nama' => 'KABUPATEN LEBAK'],
            ['kode' => '3603', 'nama' => 'KABUPATEN TANGERANG'],
            ['kode' => '3604', 'nama' => 'KABUPATEN SERANG'],
            ['kode' => '3671', 'nama' => 'KOTA TANGERANG'],
            ['kode' => '3672', 'nama' => 'KOTA CILEGON'],
            ['kode' => '3673', 'nama' => 'KOTA SERANG'],
            ['kode' => '3674', 'nama' => 'KOTA TANGERANG SELATAN']
        ]);

        $this->seedCitiesForProvince('51', [
            ['kode' => '5101', 'nama' => 'KABUPATEN JEMBRANA'],
            ['kode' => '5102', 'nama' => 'KABUPATEN TABANAN'],
            ['kode' => '5103', 'nama' => 'KABUPATEN BADUNG'],
            ['kode' => '5104', 'nama' => 'KABUPATEN GIANYAR'],
            ['kode' => '5105', 'nama' => 'KABUPATEN KLUNGKUNG'],
            ['kode' => '5106', 'nama' => 'KABUPATEN BANGLI'],
            ['kode' => '5107', 'nama' => 'KABUPATEN KARANG ASEM'],
            ['kode' => '5108', 'nama' => 'KABUPATEN BULELENG'],
            ['kode' => '5171', 'nama' => 'KOTA DENPASAR']
        ]);

        $this->seedCitiesForProvince('52', [
            ['kode' => '5201', 'nama' => 'KABUPATEN LOMBOK BARAT'],
            ['kode' => '5202', 'nama' => 'KABUPATEN LOMBOK TENGAH'],
            ['kode' => '5203', 'nama' => 'KABUPATEN LOMBOK TIMUR'],
            ['kode' => '5204', 'nama' => 'KABUPATEN SUMBAWA'],
            ['kode' => '5205', 'nama' => 'KABUPATEN DOMPU'],
            ['kode' => '5206', 'nama' => 'KABUPATEN BIMA'],
            ['kode' => '5207', 'nama' => 'KABUPATEN SUMBAWA BARAT'],
            ['kode' => '5208', 'nama' => 'KABUPATEN LOMBOK UTARA'],
            ['kode' => '5271', 'nama' => 'KOTA MATARAM'],
            ['kode' => '5272', 'nama' => 'KOTA BIMA']
        ]);

        $this->seedCitiesForProvince('53', [
            ['kode' => '5301', 'nama' => 'KABUPATEN SUMBA BARAT'],
            ['kode' => '5302', 'nama' => 'KABUPATEN SUMBA TIMUR'],
            ['kode' => '5303', 'nama' => 'KABUPATEN KUPANG'],
            ['kode' => '5304', 'nama' => 'KABUPATEN TIMOR TENGAH SELATAN'],
            ['kode' => '5305', 'nama' => 'KABUPATEN TIMOR TENGAH UTARA'],
            ['kode' => '5306', 'nama' => 'KABUPATEN BELU'],
            ['kode' => '5307', 'nama' => 'KABUPATEN ALOR'],
            ['kode' => '5308', 'nama' => 'KABUPATEN LEMBATA'],
            ['kode' => '5309', 'nama' => 'KABUPATEN FLORES TIMUR'],
            ['kode' => '5310', 'nama' => 'KABUPATEN SIKKA'],
            ['kode' => '5311', 'nama' => 'KABUPATEN ENDE'],
            ['kode' => '5312', 'nama' => 'KABUPATEN NGADA'],
            ['kode' => '5313', 'nama' => 'KABUPATEN MANGGARAI'],
            ['kode' => '5314', 'nama' => 'KABUPATEN ROTE NDAO'],
            ['kode' => '5315', 'nama' => 'KABUPATEN MANGGARAI BARAT'],
            ['kode' => '5316', 'nama' => 'KABUPATEN SUMBA TENGAH'],
            ['kode' => '5317', 'nama' => 'KABUPATEN SUMBA BARAT DAYA'],
            ['kode' => '5318', 'nama' => 'KABUPATEN NAGEKEO'],
            ['kode' => '5319', 'nama' => 'KABUPATEN MANGGARAI TIMUR'],
            ['kode' => '5320', 'nama' => 'KABUPATEN SABU RAIJUA'],
            ['kode' => '5321', 'nama' => 'KABUPATEN MALAKA'],
            ['kode' => '5371', 'nama' => 'KOTA KUPANG']
        ]);

        $this->seedCitiesForProvince('61', [
            ['kode' => '6101', 'nama' => 'KABUPATEN SAMBAS'],
            ['kode' => '6102', 'nama' => 'KABUPATEN BENGKAYANG'],
            ['kode' => '6103', 'nama' => 'KABUPATEN LANDAK'],
            ['kode' => '6104', 'nama' => 'KABUPATEN MEMPAWAH'],
            ['kode' => '6105', 'nama' => 'KABUPATEN SANGGAU'],
            ['kode' => '6106', 'nama' => 'KABUPATEN KETAPANG'],
            ['kode' => '6107', 'nama' => 'KABUPATEN SINTANG'],
            ['kode' => '6108', 'nama' => 'KABUPATEN KAPUAS HULU'],
            ['kode' => '6109', 'nama' => 'KABUPATEN SEKADAU'],
            ['kode' => '6110', 'nama' => 'KABUPATEN MELAWI'],
            ['kode' => '6111', 'nama' => 'KABUPATEN KAYONG UTARA'],
            ['kode' => '6112', 'nama' => 'KABUPATEN KUBU RAYA'],
            ['kode' => '6171', 'nama' => 'KOTA PONTIANAK'],
            ['kode' => '6172', 'nama' => 'KOTA SINGKAWANG']
        ]);

        $this->seedCitiesForProvince('62', [
            ['kode' => '6201', 'nama' => 'KABUPATEN KOTAWARINGIN BARAT'],
            ['kode' => '6202', 'nama' => 'KABUPATEN KOTAWARINGIN TIMUR'],
            ['kode' => '6203', 'nama' => 'KABUPATEN KAPUAS'],
            ['kode' => '6204', 'nama' => 'KABUPATEN BARITO SELATAN'],
            ['kode' => '6205', 'nama' => 'KABUPATEN BARITO UTARA'],
            ['kode' => '6206', 'nama' => 'KABUPATEN SUKAMARA'],
            ['kode' => '6207', 'nama' => 'KABUPATEN LAMANDAU'],
            ['kode' => '6208', 'nama' => 'KABUPATEN SERUYAN'],
            ['kode' => '6209', 'nama' => 'KABUPATEN KATINGAN'],
            ['kode' => '6210', 'nama' => 'KABUPATEN PULANG PISAU'],
            ['kode' => '6211', 'nama' => 'KABUPATEN GUNUNG MAS'],
            ['kode' => '6212', 'nama' => 'KABUPATEN BARITO TIMUR'],
            ['kode' => '6213', 'nama' => 'KABUPATEN MURUNG RAYA'],
            ['kode' => '6271', 'nama' => 'KOTA PALANGKA RAYA']
        ]);

        $this->seedCitiesForProvince('63', [
            ['kode' => '6301', 'nama' => 'KABUPATEN TANAH LAUT'],
            ['kode' => '6302', 'nama' => 'KABUPATEN KOTA BARU'],
            ['kode' => '6303', 'nama' => 'KABUPATEN BANJAR'],
            ['kode' => '6304', 'nama' => 'KABUPATEN BARITO KUALA'],
            ['kode' => '6305', 'nama' => 'KABUPATEN TAPIN'],
            ['kode' => '6306', 'nama' => 'KABUPATEN HULU SUNGAI SELATAN'],
            ['kode' => '6307', 'nama' => 'KABUPATEN HULU SUNGAI TENGAH'],
            ['kode' => '6308', 'nama' => 'KABUPATEN HULU SUNGAI UTARA'],
            ['kode' => '6309', 'nama' => 'KABUPATEN TABALONG'],
            ['kode' => '6310', 'nama' => 'KABUPATEN TANAH BUMBU'],
            ['kode' => '6311', 'nama' => 'KABUPATEN BALANGAN'],
            ['kode' => '6371', 'nama' => 'KOTA BANJARMASIN'],
            ['kode' => '6372', 'nama' => 'KOTA BANJAR BARU']
        ]);

        $this->seedCitiesForProvince('64', [
            ['kode' => '6401', 'nama' => 'KABUPATEN PASER'],
            ['kode' => '6402', 'nama' => 'KABUPATEN KUTAI BARAT'],
            ['kode' => '6403', 'nama' => 'KABUPATEN KUTAI KARTANEGARA'],
            ['kode' => '6404', 'nama' => 'KABUPATEN KUTAI TIMUR'],
            ['kode' => '6405', 'nama' => 'KABUPATEN BERAU'],
            ['kode' => '6409', 'nama' => 'KABUPATEN PENAJAM PASER UTARA'],
            ['kode' => '6411', 'nama' => 'KABUPATEN MAHAKAM HULU'],
            ['kode' => '6471', 'nama' => 'KOTA BALIKPAPAN'],
            ['kode' => '6472', 'nama' => 'KOTA SAMARINDA'],
            ['kode' => '6474', 'nama' => 'KOTA BONTANG']
        ]);

        $this->seedCitiesForProvince('65', [
            ['kode' => '6501', 'nama' => 'KABUPATEN MALINAU'],
            ['kode' => '6502', 'nama' => 'KABUPATEN BULUNGAN'],
            ['kode' => '6503', 'nama' => 'KABUPATEN TANA TIDUNG'],
            ['kode' => '6504', 'nama' => 'KABUPATEN NUNUKAN'],
            ['kode' => '6571', 'nama' => 'KOTA TARAKAN']
        ]);

        $this->seedCitiesForProvince('71', [
            ['kode' => '7101', 'nama' => 'KABUPATEN BOLAANG MONGONDOW'],
            ['kode' => '7102', 'nama' => 'KABUPATEN MINAHASA'],
            ['kode' => '7103', 'nama' => 'KABUPATEN KEPULAUAN SANGIHE'],
            ['kode' => '7104', 'nama' => 'KABUPATEN KEPULAUAN TALAUD'],
            ['kode' => '7105', 'nama' => 'KABUPATEN MINAHASA SELATAN'],
            ['kode' => '7106', 'nama' => 'KABUPATEN MINAHASA UTARA'],
            ['kode' => '7107', 'nama' => 'KABUPATEN BOLAANG MONGONDOW UTARA'],
            ['kode' => '7108', 'nama' => 'KABUPATEN SIAU TAGULANDANG BIARO'],
            ['kode' => '7109', 'nama' => 'KABUPATEN MINAHASA TENGGARA'],
            ['kode' => '7110', 'nama' => 'KABUPATEN BOLAANG MONGONDOW SELATAN'],
            ['kode' => '7111', 'nama' => 'KABUPATEN BOLAANG MONGONDOW TIMUR'],
            ['kode' => '7171', 'nama' => 'KOTA MANADO'],
            ['kode' => '7172', 'nama' => 'KOTA BITUNG'],
            ['kode' => '7173', 'nama' => 'KOTA TOMOHON'],
            ['kode' => '7174', 'nama' => 'KOTA KOTAMOBAGU']
        ]);

        $this->seedCitiesForProvince('72', [
            ['kode' => '7201', 'nama' => 'KABUPATEN BANGGAI KEPULAUAN'],
            ['kode' => '7202', 'nama' => 'KABUPATEN BANGGAI'],
            ['kode' => '7203', 'nama' => 'KABUPATEN MOROWALI'],
            ['kode' => '7204', 'nama' => 'KABUPATEN POSO'],
            ['kode' => '7205', 'nama' => 'KABUPATEN DONGGALA'],
            ['kode' => '7206', 'nama' => 'KABUPATEN TOLI-TOLI'],
            ['kode' => '7207', 'nama' => 'KABUPATEN BUOL'],
            ['kode' => '7208', 'nama' => 'KABUPATEN PARIGI MOUTONG'],
            ['kode' => '7209', 'nama' => 'KABUPATEN TOJO UNA-UNA'],
            ['kode' => '7210', 'nama' => 'KABUPATEN SIGI'],
            ['kode' => '7211', 'nama' => 'KABUPATEN BANGGAI LAUT'],
            ['kode' => '7212', 'nama' => 'KABUPATEN MOROWALI UTARA'],
            ['kode' => '7271', 'nama' => 'KOTA PALU']
        ]);

        $this->seedCitiesForProvince('73', [
            ['kode' => '7301', 'nama' => 'KABUPATEN KEPULAUAN SELAYAR'],
            ['kode' => '7302', 'nama' => 'KABUPATEN BULUKUMBA'],
            ['kode' => '7303', 'nama' => 'KABUPATEN BANTAENG'],
            ['kode' => '7304', 'nama' => 'KABUPATEN JENEPONTO'],
            ['kode' => '7305', 'nama' => 'KABUPATEN TAKALAR'],
            ['kode' => '7306', 'nama' => 'KABUPATEN GOWA'],
            ['kode' => '7307', 'nama' => 'KABUPATEN SINJAI'],
            ['kode' => '7308', 'nama' => 'KABUPATEN MAROS'],
            ['kode' => '7309', 'nama' => 'KABUPATEN PANGKAJENE DAN KEPULAUAN'],
            ['kode' => '7310', 'nama' => 'KABUPATEN BARRU'],
            ['kode' => '7311', 'nama' => 'KABUPATEN BONE'],
            ['kode' => '7312', 'nama' => 'KABUPATEN SOPPENG'],
            ['kode' => '7313', 'nama' => 'KABUPATEN WAJO'],
            ['kode' => '7314', 'nama' => 'KABUPATEN SIDENRENG RAPPANG'],
            ['kode' => '7315', 'nama' => 'KABUPATEN PINRANG'],
            ['kode' => '7316', 'nama' => 'KABUPATEN ENREKANG'],
            ['kode' => '7317', 'nama' => 'KABUPATEN LUWU'],
            ['kode' => '7318', 'nama' => 'KABUPATEN TANA TORAJA'],
            ['kode' => '7322', 'nama' => 'KABUPATEN LUWU UTARA'],
            ['kode' => '7325', 'nama' => 'KABUPATEN LUWU TIMUR'],
            ['kode' => '7326', 'nama' => 'KABUPATEN TORAJA UTARA'],
            ['kode' => '7371', 'nama' => 'KOTA MAKASSAR'],
            ['kode' => '7372', 'nama' => 'KOTA PAREPARE'],
            ['kode' => '7373', 'nama' => 'KOTA PALOPO']
        ]);

        $this->seedCitiesForProvince('74', [
            ['kode' => '7401', 'nama' => 'KABUPATEN BUTON'],
            ['kode' => '7402', 'nama' => 'KABUPATEN MUNA'],
            ['kode' => '7403', 'nama' => 'KABUPATEN KONAWE'],
            ['kode' => '7404', 'nama' => 'KABUPATEN KOLAKA'],
            ['kode' => '7405', 'nama' => 'KABUPATEN KONAWE SELATAN'],
            ['kode' => '7406', 'nama' => 'KABUPATEN BOMBANA'],
            ['kode' => '7407', 'nama' => 'KABUPATEN WAKATOBI'],
            ['kode' => '7408', 'nama' => 'KABUPATEN KOLAKA UTARA'],
            ['kode' => '7409', 'nama' => 'KABUPATEN BUTON UTARA'],
            ['kode' => '7410', 'nama' => 'KABUPATEN KONAWE UTARA'],
            ['kode' => '7411', 'nama' => 'KABUPATEN KOLAKA TIMUR'],
            ['kode' => '7412', 'nama' => 'KABUPATEN KONAWE KEPULAUAN'],
            ['kode' => '7413', 'nama' => 'KABUPATEN MUNA BARAT'],
            ['kode' => '7414', 'nama' => 'KABUPATEN BUTON TENGAH'],
            ['kode' => '7415', 'nama' => 'KABUPATEN BUTON SELATAN'],
            ['kode' => '7471', 'nama' => 'KOTA KENDARI'],
            ['kode' => '7472', 'nama' => 'KOTA BAUBAU']
        ]);

        $this->seedCitiesForProvince('75', [
            ['kode' => '7501', 'nama' => 'KABUPATEN BOALEMO'],
            ['kode' => '7502', 'nama' => 'KABUPATEN GORONTALO'],
            ['kode' => '7503', 'nama' => 'KABUPATEN POHUWATO'],
            ['kode' => '7504', 'nama' => 'KABUPATEN BONE BOLANGO'],
            ['kode' => '7505', 'nama' => 'KABUPATEN GORONTALO UTARA'],
            ['kode' => '7571', 'nama' => 'KOTA GORONTALO']
        ]);

        $this->seedCitiesForProvince('76', [
            ['kode' => '7601', 'nama' => 'KABUPATEN MAJENE'],
            ['kode' => '7602', 'nama' => 'KABUPATEN POLEWALI MANDAR'],
            ['kode' => '7603', 'nama' => 'KABUPATEN MAMASA'],
            ['kode' => '7604', 'nama' => 'KABUPATEN MAMUJU'],
            ['kode' => '7605', 'nama' => 'KABUPATEN MAMUJU UTARA'],
            ['kode' => '7606', 'nama' => 'KABUPATEN MAMUJU TENGAH']
        ]);

        $this->seedCitiesForProvince('81', [
            ['kode' => '8101', 'nama' => 'KABUPATEN MALUKU TENGGARA BARAT'],
            ['kode' => '8102', 'nama' => 'KABUPATEN MALUKU TENGGARA'],
            ['kode' => '8103', 'nama' => 'KABUPATEN MALUKU TENGAH'],
            ['kode' => '8104', 'nama' => 'KABUPATEN BURU'],
            ['kode' => '8105', 'nama' => 'KABUPATEN KEPULAUAN ARU'],
            ['kode' => '8106', 'nama' => 'KABUPATEN SERAM BAGIAN BARAT'],
            ['kode' => '8107', 'nama' => 'KABUPATEN SERAM BAGIAN TIMUR'],
            ['kode' => '8108', 'nama' => 'KABUPATEN MALUKU BARAT DAYA'],
            ['kode' => '8109', 'nama' => 'KABUPATEN BURU SELATAN'],
            ['kode' => '8171', 'nama' => 'KOTA AMBON'],
            ['kode' => '8172', 'nama' => 'KOTA TUAL']
        ]);

        $this->seedCitiesForProvince('82', [
            ['kode' => '8201', 'nama' => 'KABUPATEN HALMAHERA BARAT'],
            ['kode' => '8202', 'nama' => 'KABUPATEN HALMAHERA TENGAH'],
            ['kode' => '8203', 'nama' => 'KABUPATEN KEPULAUAN SULA'],
            ['kode' => '8204', 'nama' => 'KABUPATEN HALMAHERA SELATAN'],
            ['kode' => '8205', 'nama' => 'KABUPATEN HALMAHERA UTARA'],
            ['kode' => '8206', 'nama' => 'KABUPATEN HALMAHERA TIMUR'],
            ['kode' => '8207', 'nama' => 'KABUPATEN PULAU MOROTAI'],
            ['kode' => '8208', 'nama' => 'KABUPATEN PULAU TALIABU'],
            ['kode' => '8271', 'nama' => 'KOTA TERNATE'],
            ['kode' => '8272', 'nama' => 'KOTA TIDORE KEPULAUAN']
        ]);

        $this->seedCitiesForProvince('91', [
            ['kode' => '9101', 'nama' => 'KABUPATEN FAKFAK'],
            ['kode' => '9102', 'nama' => 'KABUPATEN KAIMANA'],
            ['kode' => '9103', 'nama' => 'KABUPATEN TELUK WONDAMA'],
            ['kode' => '9104', 'nama' => 'KABUPATEN TELUK BINTUNI'],
            ['kode' => '9105', 'nama' => 'KABUPATEN MANOKWARI'],
            ['kode' => '9106', 'nama' => 'KABUPATEN SORONG SELATAN'],
            ['kode' => '9107', 'nama' => 'KABUPATEN SORONG'],
            ['kode' => '9108', 'nama' => 'KABUPATEN RAJA AMPAT'],
            ['kode' => '9109', 'nama' => 'KABUPATEN TAMBRAUW'],
            ['kode' => '9110', 'nama' => 'KABUPATEN MAYBRAT'],
            ['kode' => '9111', 'nama' => 'KABUPATEN MANOKWARI SELATAN'],
            ['kode' => '9112', 'nama' => 'KABUPATEN PEGUNUNGAN ARFAK'],
            ['kode' => '9171', 'nama' => 'KOTA SORONG']
        ]);

        $this->seedCitiesForProvince('94', [
            ['kode' => '9401', 'nama' => 'KABUPATEN MERAUKE'],
            ['kode' => '9402', 'nama' => 'KABUPATEN JAYAWIJAYA'],
            ['kode' => '9403', 'nama' => 'KABUPATEN JAYAPURA'],
            ['kode' => '9404', 'nama' => 'KABUPATEN NABIRE'],
            ['kode' => '9408', 'nama' => 'KABUPATEN KEPULAUAN YAPEN'],
            ['kode' => '9409', 'nama' => 'KABUPATEN BIAK NUMFOR'],
            ['kode' => '9410', 'nama' => 'KABUPATEN PANIAI'],
            ['kode' => '9411', 'nama' => 'KABUPATEN PUNCAK JAYA'],
            ['kode' => '9412', 'nama' => 'KABUPATEN MIMIKA'],
            ['kode' => '9413', 'nama' => 'KABUPATEN BOVEN DIGOEL'],
            ['kode' => '9414', 'nama' => 'KABUPATEN MAPPI'],
            ['kode' => '9415', 'nama' => 'KABUPATEN ASMAT'],
            ['kode' => '9416', 'nama' => 'KABUPATEN YAHUKIMO'],
            ['kode' => '9417', 'nama' => 'KABUPATEN PEGUNUNGAN BINTANG'],
            ['kode' => '9418', 'nama' => 'KABUPATEN TOLIKARA'],
            ['kode' => '9419', 'nama' => 'KABUPATEN SARMI'],
            ['kode' => '9420', 'nama' => 'KABUPATEN KEEROM'],
            ['kode' => '9426', 'nama' => 'KABUPATEN WAROPEN'],
            ['kode' => '9427', 'nama' => 'KABUPATEN SUPIORI'],
            ['kode' => '9428', 'nama' => 'KABUPATEN MAMBERAMO RAYA'],
            ['kode' => '9429', 'nama' => 'KABUPATEN NDUGA'],
            ['kode' => '9430', 'nama' => 'KABUPATEN LANNY JAYA'],
            ['kode' => '9431', 'nama' => 'KABUPATEN MAMBERAMO TENGAH'],
            ['kode' => '9432', 'nama' => 'KABUPATEN YALIMO'],
            ['kode' => '9433', 'nama' => 'KABUPATEN PUNCAK'],
            ['kode' => '9434', 'nama' => 'KABUPATEN DOGIYAI'],
            ['kode' => '9435', 'nama' => 'KABUPATEN INTAN JAYA'],
            ['kode' => '9436', 'nama' => 'KABUPATEN DEIYAI'],
            ['kode' => '9471', 'nama' => 'KOTA JAYAPURA']
        ]);
    }

    private function seedCitiesForProvince($provinceKode, $cities)
    {
        $provinceId = DB::table('provinces')
            ->where('kode', $provinceKode)
            ->value('id');

        if (!$provinceId) {
            $this->command->error("Province with kode {$provinceKode} not found!");
            return;
        }

        foreach ($cities as $city) {
            DB::table('cities')->updateOrInsert(
                ['kode' => $city['kode']],
                [
                    'province_id' => $provinceId,
                    'nama' => $city['nama'],
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );
        }

        $provinceNama = DB::table('provinces')
            ->where('kode', $provinceKode)
            ->value('nama');

        $this->command->info("Seeded " . count($cities) . " cities for {$provinceNama}");
    }
}
