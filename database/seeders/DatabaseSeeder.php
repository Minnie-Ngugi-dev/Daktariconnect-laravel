<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Claim;
use App\Models\Dispute;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // ── System Admin ─────────────────────────────────────────
        $admin = User::firstOrCreate(
            ['email' => 'admin@daktariconnect.co.ke'],
            [
                'name'     => 'System Admin',
                'password' => Hash::make('Admin@1234'),
                'role'     => 'system_admin',
                'status'   => 'active',
                'phone'    => '+254700000001',
            ]
        );

        // ── Hospital Admins (50 hospitals = 50 admins) ─────────────────
        $hospitalAdminNames = [
            'KNH Admin', 'Nairobi West Admin', 'Aga Khan Admin', 'MTRH Admin', 'Coast General Admin',
            'Kisumu Med Admin', 'Kenyatta Admin', 'Nakuru Admin', 'Machakos Admin', 'Embu Admin',
            'Meru Admin', 'Nyeri Admin', 'Thika Admin', 'Eldoret Admin', 'Kitale Admin',
            'Kakamega Admin', 'Bungoma Admin', 'Busia Admin', 'Kisii Admin', 'Migori Admin',
            'Homa Bay Admin', 'Siaya Admin', 'Vihiga Admin', 'Trans Nzoia Admin', 'Uasin Gishu Admin',
            'Elgeyo Admin', 'Baringo Admin', 'Laikipia Admin', 'Samburu Admin', 'Isiolo Admin',
            'Marsabit Admin', 'Garissa Admin', 'Wajir Admin', 'Mandera Admin', 'Tana River Admin',
            'Lamu Admin', 'Kilifi Admin', 'Kwale Admin', 'Mombasa Admin', 'Taita Taveta Admin',
            'Makueni Admin', 'Kitui Admin', 'Kajiado Admin', 'Narok Admin', 'Kericho Admin',
            'Bomet Admin', 'Nyamira Admin', 'Muranga Admin', 'Kiambu Admin', 'Kirinyaga Admin'
        ];
        
        $hospitalAdminEmails = [
            'hospital@daktariconnect.co.ke', 'nwh@daktariconnect.co.ke', 'akh@daktariconnect.co.ke', 
            'mtrh@daktariconnect.co.ke', 'coast@daktariconnect.co.ke', 'kisumu@daktariconnect.co.ke',
            'kenyatta@daktariconnect.co.ke', 'nakuru@daktariconnect.co.ke', 'machakos@daktariconnect.co.ke',
            'embu@daktariconnect.co.ke', 'meru@daktariconnect.co.ke', 'nyeri@daktariconnect.co.ke',
            'thika@daktariconnect.co.ke', 'eldoret@daktariconnect.co.ke', 'kitale@daktariconnect.co.ke',
            'kakamega@daktariconnect.co.ke', 'bungoma@daktariconnect.co.ke', 'busia@daktariconnect.co.ke',
            'kisii@daktariconnect.co.ke', 'migori@daktariconnect.co.ke', 'homabay@daktariconnect.co.ke',
            'siaya@daktariconnect.co.ke', 'vihiga@daktariconnect.co.ke', 'transnzoia@daktariconnect.co.ke',
            'uasin@daktariconnect.co.ke', 'elgeyo@daktariconnect.co.ke', 'baringo@daktariconnect.co.ke',
            'laikipia@daktariconnect.co.ke', 'samburu@daktariconnect.co.ke', 'isiolo@daktariconnect.co.ke',
            'marsabit@daktariconnect.co.ke', 'garissa@daktariconnect.co.ke', 'wajir@daktariconnect.co.ke',
            'mandera@daktariconnect.co.ke', 'tanariver@daktariconnect.co.ke', 'lamu@daktariconnect.co.ke',
            'kilifi@daktariconnect.co.ke', 'kwale@daktariconnect.co.ke', 'mombasa2@daktariconnect.co.ke',
            'taita@daktariconnect.co.ke', 'makueni@daktariconnect.co.ke', 'kitui@daktariconnect.co.ke',
            'kajiado@daktariconnect.co.ke', 'narok@daktariconnect.co.ke', 'kericho@daktariconnect.co.ke',
            'bomet@daktariconnect.co.ke', 'nyamira@daktariconnect.co.ke', 'muranga@daktariconnect.co.ke',
            'kiambu@daktariconnect.co.ke', 'kirinyaga@daktariconnect.co.ke'
        ];

        $createdAdmins = [];
        for ($i = 0; $i < 50; $i++) {
            $name = $hospitalAdminNames[$i % count($hospitalAdminNames)];
            $email = $hospitalAdminEmails[$i % count($hospitalAdminEmails)];
            $phone = '+2547000' . str_pad($i + 2, 5, '0', STR_PAD_LEFT);
            
            $adminUser = User::firstOrCreate(
                ['email' => $email],
                [
                    'name'     => $name,
                    'password' => Hash::make('Hospital@1234'),
                    'role'     => 'hospital_admin',
                    'status'   => 'active',
                    'phone'    => $phone,
                ]
            );
            $createdAdmins[] = $adminUser;
        }

        // ── 50 Patients ───────────────────────────────────────────
        $patientNames = [
            'Amina Hassan', 'John Kariuki', 'Mary Wambui', 'Peter Ochieng', 'Faith Njoki',
            'Salim Hassan', 'Grace Muthoni', 'Brian Otieno', 'Lydia Achieng', 'James Mwangi',
            'Christine Wanjiru', 'David Kamau', 'Naomi Chebet', 'Kevin Mutua', 'Esther Moraa',
            'Samuel Kipchoge', 'Ruth Njambi', 'George Ouma', 'Agnes Wanjiku', 'Moses Kiprotich',
            'Beatrice Adhiambo', 'Francis Njoroge', 'Mercy Akinyi', 'Patrick Kimani', 'Josephine Wafula',
            'Charles Abuor', 'Alice Munyua', 'Henry Mwenda', 'Winnie Atieno', 'Robert Kamotho',
            'Caroline Mueni', 'Victor Omondi', 'Peninah Wanjiku', 'Dennis Otieno', 'Lucy Mwende',
            'Edwin Kipkorir', 'Catherine Wangari', 'Stephen Muchiri', 'Patricia Chepchumba', 'Alex Munene',
            'Jane Wairimu', 'Michael Ngugi', 'Sarah Adhiambo', 'Timothy Kemboi', 'Rose Muthoni',
            'Joseph Njoroge', 'Esther Chebet', 'Daniel Omondi', 'Phyllis Nyokabi', 'Kennedy Ochieng'
        ];
        
        $patientEmails = [
            'amina@demo.co.ke', 'john@demo.co.ke', 'mary@demo.co.ke', 'peter@demo.co.ke', 'faith@demo.co.ke',
            'salim@demo.co.ke', 'grace@demo.co.ke', 'brian@demo.co.ke', 'lydia@demo.co.ke', 'james@demo.co.ke',
            'christine@demo.co.ke', 'david@demo.co.ke', 'naomi@demo.co.ke', 'kevin@demo.co.ke', 'esther@demo.co.ke',
            'samuel@demo.co.ke', 'ruth@demo.co.ke', 'george@demo.co.ke', 'agnes@demo.co.ke', 'moses@demo.co.ke',
            'beatrice@demo.co.ke', 'francis@demo.co.ke', 'mercy@demo.co.ke', 'patrick@demo.co.ke', 'josephine@demo.co.ke',
            'charles@demo.co.ke', 'alice@demo.co.ke', 'henry@demo.co.ke', 'winnie@demo.co.ke', 'robert@demo.co.ke',
            'caroline@demo.co.ke', 'victor@demo.co.ke', 'peninah@demo.co.ke', 'dennis@demo.co.ke', 'lucy@demo.co.ke',
            'edwin@demo.co.ke', 'catherine@demo.co.ke', 'stephen@demo.co.ke', 'patricia@demo.co.ke', 'alex@demo.co.ke',
            'jane@demo.co.ke', 'michael@demo.co.ke', 'sarah@demo.co.ke', 'timothy@demo.co.ke', 'rose@demo.co.ke',
            'joseph@demo.co.ke', 'esther2@demo.co.ke', 'daniel@demo.co.ke', 'phyllis@demo.co.ke', 'kennedy@demo.co.ke'
        ];

        // Demo patient (easy login)
        User::firstOrCreate(
            ['email' => 'patient@daktariconnect.co.ke'],
            [
                'name'       => 'Demo Patient',
                'password'   => Hash::make('Patient@1234'),
                'role'       => 'patient',
                'status'     => 'active',
                'phone'      => '+254712345678',
                'sha_status' => 'active',
            ]
        );

        $patients = [];
        for ($i = 0; $i < 50; $i++) {
            $name = $patientNames[$i];
            $email = $patientEmails[$i];
            $phone = '+25471' . str_pad($i, 7, '0', STR_PAD_LEFT);
            $shaStatus = ($i % 3 === 0) ? 'active' : null;
            
            $patient = User::firstOrCreate(
                ['email' => $email],
                [
                    'name'       => $name,
                    'password'   => Hash::make('password'),
                    'role'       => 'patient',
                    'status'     => 'active',
                    'phone'      => $phone,
                    'sha_status' => $shaStatus,
                ]
            );
            $patients[] = $patient;
        }

        // ── 50 Hospitals ───────────────────────────────────────────
        $hospitalData = [];
        for ($i = 0; $i < 50; $i++) {
            $counties = [
                'Nairobi', 'Kiambu', 'Kisumu', 'Mombasa', 'Nakuru', 'Uasin Gishu', 'Kakamega', 
                'Machakos', 'Meru', 'Nyeri', 'Kitui', 'Embu', 'Tharaka Nithi', 'Kirinyaga', 
                'Muranga', 'Nyandarua', 'Laikipia', 'Samburu', 'Isiolo', 'Marsabit'
            ];
            $hospitalTypes = ['public', 'private', 'mission', 'faith-based'];
            $levels = ['3', '4', '5', '6'];
            $specialties = [
                'General Medicine', 'Cardiology', 'Pediatrics', 'Obstetrics & Gynae', 
                'Orthopedics', 'Neurology', 'Oncology', 'Psychiatry'
            ];
            
            $hospitalData[] = [
                'admin_index' => $i % 50,
                'name'        => $hospitalNames[$i] ?? 'Hospital ' . ($i + 1),
                'address'     => $addresses[$i] ?? "Medical District, {$counties[$i % count($counties)]}",
                'county'      => $counties[$i % count($counties)],
                'sub_county'  => 'Sub-County ' . ($i + 1),
                'sha_status'  => ($i % 5 === 0) ? 'suspended' : 'active',
                'sha_code'    => 'SHA-' . strtoupper(Str::random(4)) . '-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'level'       => $levels[$i % count($levels)],
                'type'        => $hospitalTypes[$i % count($hospitalTypes)],
                'specialty'   => $specialties[$i % count($specialties)],
                'email'       => "hospital{$i}@daktariconnect.co.ke",
                'phone'       => '+2547' . rand(10000000, 99999999),
                'description' => "This is a {$hospitalTypes[$i % count($hospitalTypes)]} hospital in {$counties[$i % count($counties)]} offering {$specialties[$i % count($specialties)]} services.",
                'rating'      => rand(30, 50) / 10,
            ];
        }

        $hospitalNames = [
            'Kenyatta National Hospital', 'Nairobi West Hospital', 'Aga Khan University Hospital', 
            'Moi Teaching & Referral Hospital', 'Coast General Teaching Hospital', 'Kisumu County Hospital',
            'Kenyatta University Hospital', 'Nakuru Level 5 Hospital', 'Machakos Level 5 Hospital', 
            'Embu Level 5 Hospital', 'Meru Level 5 Hospital', 'Nyeri Level 5 Hospital', 'Thika Level 5 Hospital',
            'Eldoret Hospital', 'Kitale Hospital', 'Kakamega General Hospital', 'Bungoma County Hospital',
            'Busia County Hospital', 'Kisii Teaching Hospital', 'Migori County Hospital', 'Homa Bay Hospital',
            'Siaya County Hospital', 'Vihiga Hospital', 'Trans Nzoia Hospital', 'Uasin Gishu Hospital',
            'Elgeyo Marakwet Hospital', 'Baringo County Hospital', 'Laikipia Hospital', 'Samburu Hospital',
            'Isiolo Hospital', 'Marsabit Hospital', 'Garissa Hospital', 'Wajir Hospital', 'Mandera Hospital',
            'Tana River Hospital', 'Lamu Hospital', 'Kilifi Hospital', 'Kwale Hospital', 'Mombasa Hospital',
            'Taita Taveta Hospital', 'Makueni Hospital', 'Kitui Hospital', 'Kajiado Hospital', 'Narok Hospital',
            'Kericho Hospital', 'Bomet Hospital', 'Nyamira Hospital', 'Muranga Hospital', 'Kiambu Hospital',
            'Kirinyaga Hospital'
        ];
        
        $addresses = [
            'Hospital Road, Upper Hill, Nairobi', 'Nairobi West Estate, Nairobi', '3rd Parklands Avenue, Nairobi',
            'Nandi Road, Eldoret', 'Msanifu Kombo Street, Mombasa', 'Oginga Odinga Road, Kisumu',
            'Thika Road, Nairobi', 'P.O. Box 123, Nakuru', 'Kitui Road, Machakos', 'Embu Town, Embu',
            'Meru Town, Meru', 'Nyeri Town, Nyeri', 'Thika Town, Kiambu', 'Eldoret Town, Uasin Gishu',
            'Kitale Town, Trans Nzoia', 'Kakamega Town, Kakamega', 'Bungoma Town, Bungoma',
            'Busia Town, Busia', 'Kisii Town, Kisii', 'Migori Town, Migori', 'Homa Bay Town, Homa Bay',
            'Siaya Town, Siaya', 'Vihiga Town, Vihiga', 'Kitale Town, Trans Nzoia', 'Eldoret Town, Uasin Gishu'
        ];

        $hospitals = [];
        foreach ($hospitalData as $idx => $hd) {
            // Use index modulo 50 to get admin, but ensure we have enough admins
            $adminIndex = $idx % count($createdAdmins);
            $adminUser = $createdAdmins[$adminIndex];
            
            $hospital = Hospital::firstOrCreate(
                ['user_id' => $adminUser->id],
                [
                    'name'        => $hd['name'],
                    'slug'        => Str::slug($hd['name']) . '-' . Str::random(4),
                    'address'     => $hd['address'],
                    'county'      => $hd['county'],
                    'sub_county'  => $hd['sub_county'],
                    'sha_status'  => $hd['sha_status'],
                    'sha_code'    => $hd['sha_code'],
                    'level'       => $hd['level'],
                    'type'        => $hd['type'],
                    'status'      => 'active',
                    'specialty'   => $hd['specialty'],
                    'email'       => $hd['email'],
                    'phone'       => $hd['phone'],
                    'description' => $hd['description'],
                    'rating'      => $hd['rating'],
                ]
            );
            $hospitals[] = $hospital;
        }

        // ── 150 Doctors (3 per hospital for 50 hospitals = 150) ───────
        $doctorTemplates = [
            ['specialty' => 'Cardiology',           'fee' => 2500, 'qual' => 'MBChB, MMed (Cardiology)',      'start' => '08:00', 'end' => '16:00', 'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['specialty' => 'Obstetrics & Gynae',   'fee' => 2000, 'qual' => 'MBChB, MMed (O&G)',             'start' => '08:00', 'end' => '16:00', 'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday']],
            ['specialty' => 'Paediatrics',          'fee' => 1500, 'qual' => 'MBChB, MMed (Paediatrics)',     'start' => '09:00', 'end' => '17:00', 'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['specialty' => 'General Surgery',      'fee' => 3500, 'qual' => 'MBChB, MMed (Surgery)',         'start' => '07:00', 'end' => '15:00', 'days' => ['Tuesday','Thursday','Friday']],
            ['specialty' => 'General Practice',     'fee' => 1000, 'qual' => 'MBChB',                         'start' => '08:00', 'end' => '18:00', 'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday']],
            ['specialty' => 'Dermatology',          'fee' => 2200, 'qual' => 'MBChB, MMed (Dermatology)',     'start' => '10:00', 'end' => '18:00', 'days' => ['Wednesday','Thursday','Friday']],
            ['specialty' => 'Neurology',            'fee' => 3500, 'qual' => 'MBChB, MMed (Neurology)',       'start' => '08:00', 'end' => '16:00', 'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['specialty' => 'Oncology',             'fee' => 4000, 'qual' => 'MBChB, MMed (Oncology)',        'start' => '09:00', 'end' => '15:00', 'days' => ['Monday','Wednesday','Friday']],
            ['specialty' => 'Orthopaedics',         'fee' => 3000, 'qual' => 'MBChB, MMed (Ortho)',           'start' => '07:00', 'end' => '15:00', 'days' => ['Monday','Tuesday','Thursday','Friday']],
            ['specialty' => 'ENT',                  'fee' => 1800, 'qual' => 'MBChB, MMed (ENT)',             'start' => '08:00', 'end' => '17:00', 'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['specialty' => 'Ophthalmology',        'fee' => 2000, 'qual' => 'MBChB, MMed (Ophthalmology)',   'start' => '09:00', 'end' => '17:00', 'days' => ['Monday','Wednesday','Thursday','Friday']],
            ['specialty' => 'Psychiatry',           'fee' => 2500, 'qual' => 'MBChB, MMed (Psychiatry)',      'start' => '09:00', 'end' => '16:00', 'days' => ['Tuesday','Thursday','Friday']],
            ['specialty' => 'Urology',              'fee' => 3200, 'qual' => 'MBChB, MMed (Urology)',         'start' => '07:00', 'end' => '15:00', 'days' => ['Monday','Wednesday','Friday']],
            ['specialty' => 'Endocrinology',        'fee' => 2800, 'qual' => 'MBChB, MMed (Endocrinology)',   'start' => '09:00', 'end' => '17:00', 'days' => ['Monday','Tuesday','Thursday','Friday']],
            ['specialty' => 'Gastroenterology',     'fee' => 3000, 'qual' => 'MBChB, MMed (Gastro)',          'start' => '08:00', 'end' => '16:00', 'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['specialty' => 'Rheumatology',         'fee' => 2800, 'qual' => 'MBChB, MMed (Rheumatology)',    'start' => '08:00', 'end' => '16:00', 'days' => ['Tuesday','Wednesday','Thursday']],
            ['specialty' => 'Nephrology',           'fee' => 3000, 'qual' => 'MBChB, MMed (Nephrology)',      'start' => '08:00', 'end' => '17:00', 'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['specialty' => 'Maternity',            'fee' => 1800, 'qual' => 'MBChB, MMed (O&G)',             'start' => '08:00', 'end' => '14:00', 'days' => ['Monday','Tuesday','Thursday','Saturday']],
            ['specialty' => 'Emergency Medicine',   'fee' => 1500, 'qual' => 'MBChB, MMed (Emergency)',       'start' => '07:00', 'end' => '19:00', 'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday']],
            ['specialty' => 'Pulmonology',          'fee' => 2600, 'qual' => 'MBChB, MMed (Pulmonology)',     'start' => '08:00', 'end' => '16:00', 'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['specialty' => 'Haematology',          'fee' => 2800, 'qual' => 'MBChB, MMed (Haematology)',     'start' => '09:00', 'end' => '17:00', 'days' => ['Tuesday','Thursday','Friday']],
            ['specialty' => 'Neonatology',          'fee' => 2200, 'qual' => 'MBChB, MMed (Paediatrics)',     'start' => '08:00', 'end' => '16:00', 'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['specialty' => 'Plastic Surgery',      'fee' => 4500, 'qual' => 'MBChB, MMed (Surgery)',         'start' => '09:00', 'end' => '15:00', 'days' => ['Monday','Wednesday','Friday']],
            ['specialty' => 'Infectious Disease',   'fee' => 2000, 'qual' => 'MBChB, MMed (ID)',              'start' => '08:00', 'end' => '16:00', 'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['specialty' => 'Sports Medicine',      'fee' => 2500, 'qual' => 'MBChB, MSc (Sports Med)',       'start' => '10:00', 'end' => '18:00', 'days' => ['Tuesday','Thursday','Saturday']],
            ['specialty' => 'Radiology',            'fee' => 3000, 'qual' => 'MBChB, MMed (Radiology)',       'start' => '08:00', 'end' => '16:00', 'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['specialty' => 'Anaesthesiology',      'fee' => 3500, 'qual' => 'MBChB, MMed (Anaesth)',         'start' => '07:00', 'end' => '15:00', 'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['specialty' => 'Pathology',            'fee' => 2000, 'qual' => 'MBChB, MMed (Pathology)',       'start' => '09:00', 'end' => '17:00', 'days' => ['Monday','Wednesday','Friday']],
            ['specialty' => 'Geriatrics',           'fee' => 2200, 'qual' => 'MBChB, MMed (Geriatrics)',      'start' => '09:00', 'end' => '17:00', 'days' => ['Tuesday','Thursday','Friday']],
            ['specialty' => 'Dentistry',            'fee' => 1200, 'qual' => 'BDS, MDS',                      'start' => '08:00', 'end' => '17:00', 'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
        ];

        $doctorNames = [
            'Dr. James Odhiambo', 'Dr. Grace Wanjiru', 'Dr. David Kamau', 'Dr. Amina Hassan', 'Dr. Peter Mwangi',
            'Dr. Lucy Njeri', 'Dr. Waweru Maina', 'Dr. Beatrice Otieno', 'Dr. Hassan Abdi', 'Dr. Rose Muthee',
            'Dr. Alex Omondi', 'Dr. Cynthia Aoko', 'Dr. Ibrahim Mwenda', 'Dr. Agnes Chebet', 'Dr. Vincent Oduor',
            'Dr. Tabitha Wangari', 'Dr. Philip Simiyu', 'Dr. Fatuma Ali', 'Dr. Kelvin Mutai', 'Dr. Stella Oduya',
            'Dr. Emmanuel Koech', 'Dr. Winifred Mugo', 'Dr. Joseph Langat', 'Dr. Irene Mulwa', 'Dr. Thomas Kimani'
        ];

        $allDoctors = [];
        // 3 doctors per hospital = 150 total
        foreach ($hospitals as $hIdx => $hospital) {
            for ($j = 0; $j < 3; $j++) {
                $templateIdx = ($hIdx * 3 + $j) % count($doctorTemplates);
                $nameIdx = ($hIdx * 3 + $j) % count($doctorNames);
                $dt = $doctorTemplates[$templateIdx];
                $name = $doctorNames[$nameIdx] ?? "Dr. Specialist " . ($hIdx * 3 + $j + 1);
                
                $email = strtolower(str_replace(['Dr. ', ' '], ['', '.'], $name))
                       . '@' . Str::slug($hospital->name) . '.ke';
                $email = substr($email, 0, 80); // Ensure email length is valid
                
                $doctor = Doctor::firstOrCreate(
                    ['hospital_id' => $hospital->id, 'name' => $name],
                    [
                        'email'                 => $email,
                        'phone'                 => '07' . str_pad($hIdx * 3 + $j + 10000000, 8, '0', STR_PAD_LEFT),
                        'specialty'             => $dt['specialty'],
                        'qualification'         => $dt['qual'],
                        'bio'                   => $dt['specialty'] . ' specialist with extensive clinical experience.',
                        'consultation_fee'      => $dt['fee'],
                        'schedule_days'         => $dt['days'],
                        'schedule_start'        => $dt['start'],
                        'schedule_end'          => $dt['end'],
                        'slot_duration_minutes' => 30,
                        'status'                => 'active',
                        'added_by'              => $createdAdmins[$hIdx % count($createdAdmins)]->id,
                    ]
                );
                $allDoctors[] = $doctor;
            }
        }

        // ── 200 Appointments (spread across 50 patients and 150 doctors) ──
        $statuses     = ['pending','confirmed','checked_in','completed','completed','completed','cancelled'];
        $payStatuses  = ['unpaid','unpaid','paid','paid'];
        $reasons      = [
            'Routine checkup', 'Fever and cough', 'Follow-up visit', 'Headache and dizziness',
            'Back pain', 'Skin rash', 'General consultation', 'Child vaccination',
            'Antenatal care', 'Dental pain', 'Eye checkup', 'Chest pain',
            'Diabetes management', 'Hypertension follow-up', 'Knee pain', 'Annual physical',
            'COVID-19 test', 'Blood pressure check', 'Vaccination', 'Wound dressing'
        ];
        $times = ['08:00','08:30','09:00','09:30','10:00','10:30','11:00','11:30','14:00','14:30','15:00','15:30'];

        $createdAppointments = [];
        $usedSlots = [];

        for ($i = 0; $i < 200; $i++) {
            $patient  = $patients[$i % count($patients)];
            $doctor   = $allDoctors[$i % count($allDoctors)];
            $daysOff  = rand(-30, 30);
            $date     = now()->addDays($daysOff)->toDateString();
            $time     = $times[$i % count($times)];
            $slotKey  = "{$doctor->id}-{$date}-{$time}";

            // avoid duplicate slot
            if (isset($usedSlots[$slotKey])) {
                $time    = $times[($i + 3) % count($times)];
                $slotKey = "{$doctor->id}-{$date}-{$time}";
            }
            $usedSlots[$slotKey] = true;

            $status     = $statuses[$i % count($statuses)];
            $payStatus  = ($status === 'completed') ? 'paid' : ($status === 'cancelled' ? 'unpaid' : $payStatuses[$i % count($payStatuses)]);
            $shaCovered = $patient->sha_status === 'active' ? 'yes' : 'no';

            if (Appointment::where('user_id', $patient->id)
                ->where('doctor_id', $doctor->id)
                ->where('appointment_date', $date)
                ->where('appointment_time', $time)
                ->exists()) {
                continue;
            }

            $appt = Appointment::create([
                'user_id'          => $patient->id,
                'hospital_id'      => $doctor->hospital_id,
                'doctor_id'        => $doctor->id,
                'appointment_date' => $date,
                'appointment_time' => $time,
                'reason'           => $reasons[$i % count($reasons)],
                'status'           => $status,
                'payment_status'   => $payStatus,
                'amount_due'       => $doctor->consultation_fee,
                'queue_position'   => ($i % 20) + 1,
                'sha_covered'      => $shaCovered,
                'appointment_ref'  => 'DC-' . strtoupper(Str::random(8)),
                'confirmed_at'     => in_array($status, ['confirmed','checked_in','completed']) ? now()->subDays(rand(1, 10)) : null,
                'completed_at'     => $status === 'completed' ? now()->subDays(rand(1, 15)) : null,
                'cancelled_at'     => $status === 'cancelled' ? now()->subDays(rand(1, 5)) : null,
            ]);

            $createdAppointments[] = $appt;

            // Auto-create payment for paid appointments
            if ($payStatus === 'paid') {
                Payment::create([
                    'appointment_id'            => $appt->id,
                    'user_id'                   => $patient->id,
                    'mpesa_checkout_request_id' => 'ws_CO_' . strtoupper(Str::random(20)),
                    'mpesa_merchant_request_id' => strtoupper(Str::random(16)),
                    'mpesa_receipt_number'      => 'RCP' . strtoupper(Str::random(7)),
                    'phone'                     => ltrim($patient->phone, '+'),
                    'amount'                    => $doctor->consultation_fee,
                    'status'                    => 'completed',
                    'result_code'               => 0,
                    'result_description'        => 'The service request is processed successfully.',
                    'paid_at'                   => now()->subDays(rand(1, 15)),
                ]);

                $appt->update(['payment_status' => 'paid']);
            }

            // Auto-create SHA claim for SHA-covered completed appointments
            if ($shaCovered === 'yes' && $status === 'completed') {
                $claimStatuses = ['draft','submitted','under_review','approved','paid','rejected'];
                $claimStatus   = $claimStatuses[$i % count($claimStatuses)];
                Claim::firstOrCreate(
                    ['appointment_id' => $appt->id],
                    [
                        'hospital_id'       => $doctor->hospital_id,
                        'claim_ref'         => 'CLM-' . strtoupper(Str::random(10)),
                        'icd10_code'        => ['J06.9','K29.7','M54.5','I10','E11.9','J18.1'][$i % 6],
                        'icd10_description' => ['Acute URI','Gastritis','Back pain','Hypertension','Type 2 Diabetes','Pneumonia'][$i % 6],
                        'treatment_notes'   => 'Patient treated and discharged in stable condition.',
                        'amount_claimed'    => $doctor->consultation_fee,
                        'amount_approved'   => in_array($claimStatus, ['approved','paid']) ? $doctor->consultation_fee : null,
                        'amount_paid'       => $claimStatus === 'paid' ? $doctor->consultation_fee : null,
                        'status'            => $claimStatus,
                        'sha_reference'     => 'SHA-REF-' . strtoupper(Str::random(8)),
                        'submitted_at'      => $claimStatus !== 'draft' ? now()->subDays(rand(1, 20)) : null,
                        'approved_at'       => in_array($claimStatus, ['approved','paid']) ? now()->subDays(rand(1, 10)) : null,
                        'paid_at'           => $claimStatus === 'paid' ? now()->subDays(rand(1, 5)) : null,
                        'rejected_at'       => $claimStatus === 'rejected' ? now()->subDays(rand(1, 5)) : null,
                        'rejection_reason'  => $claimStatus === 'rejected' ? 'Insufficient documentation provided.' : null,
                    ]
                );
            }
        }

        // ── 50 Notifications per user type (patients and admins) ──
        $notifTypes = [
            ['title' => 'Appointment Booked',    'msg' => 'Your appointment has been booked successfully.',            'type' => 'success'],
            ['title' => 'Appointment Confirmed', 'msg' => 'Your appointment has been confirmed by the hospital.',      'type' => 'success'],
            ['title' => 'Payment Received',      'msg' => 'Payment of KES 1,500 received. Receipt: RCP1234567.',      'type' => 'success'],
            ['title' => 'Appointment Reminder',  'msg' => 'You have an appointment tomorrow at 09:00 AM.',             'type' => 'info'],
            ['title' => 'Visit Complete',        'msg' => 'Your visit has been marked complete. Please rate.',         'type' => 'info'],
            ['title' => 'Payment Failed',        'msg' => 'Your M-Pesa payment failed. Please try again.',            'type' => 'error'],
            ['title' => 'SHA Claim Submitted',   'msg' => 'Your SHA claim has been submitted for review.',             'type' => 'info'],
            ['title' => 'Claim Approved',        'msg' => 'SHA claim CLM-XXXX has been approved.',                    'type' => 'success'],
            ['title' => 'Appointment Cancelled', 'msg' => 'Your appointment has been cancelled.',                      'type' => 'warning'],
            ['title' => 'SHA Status Update',     'msg' => 'Your SHA status has been updated to active.',               'type' => 'success'],
        ];

        // 50 notifications for patients
        foreach ($patients as $i => $patient) {
            $notif = $notifTypes[$i % count($notifTypes)];
            Notification::create([
                'user_id'  => $patient->id,
                'title'    => $notif['title'],
                'message'  => $notif['msg'],
                'type'     => $notif['type'],
                'read_at'  => $i % 3 === 0 ? now()->subHours(rand(1, 48)) : null,
            ]);
        }

        // 50 notifications for hospital admins
        foreach ($createdAdmins as $i => $ha) {
            $notif = $notifTypes[$i % count($notifTypes)];
            Notification::create([
                'user_id' => $ha->id,
                'title'   => 'Hospital Alert: ' . $notif['title'],
                'message' => $notif['msg'],
                'type'    => $notif['type'],
                'read_at' => null,
            ]);
        }

        // ── 50 Reviews ────────────────────────────────────────────
        $comments = [
            'Excellent service! The doctor was very attentive and professional.',
            'Good experience overall. Waiting time was reasonable.',
            'The facility is clean and staff are friendly.',
            'Doctor explained everything clearly. Very satisfied.',
            'Average experience. Could improve on waiting times.',
            'Very professional staff. Highly recommend this hospital.',
            'Good service but parking was difficult to find.',
            'Doctor was very thorough and took time to listen.',
            'Great hospital with modern equipment.',
            'Staff were courteous and helpful throughout.',
            'Fast and efficient service. Will definitely come back.',
            'The doctor was very knowledgeable and patient.'
        ];

        $reviewCount = 0;
        foreach ($createdAppointments as $i => $appt) {
            if ($appt->status === 'completed' && $reviewCount < 50) {
                Review::firstOrCreate(
                    ['user_id' => $appt->user_id, 'appointment_id' => $appt->id],
                    [
                        'hospital_id'  => $appt->hospital_id,
                        'rating'       => rand(3, 5),
                        'comment'      => $comments[$i % count($comments)],
                        'is_anonymous' => ($i % 5 === 0),
                    ]
                );
                $reviewCount++;
            }
        }

        // Update hospital ratings
        foreach ($hospitals as $hospital) {
            $avg = Review::where('hospital_id', $hospital->id)->avg('rating');
            $cnt = Review::where('hospital_id', $hospital->id)->count();
            $hospital->update(['rating' => round($avg ?? 0, 2), 'total_ratings' => $cnt]);
        }

        // ── 50 Disputes ───────────────────────────────────────────
        $allClaims    = Claim::whereIn('status', ['submitted','under_review','rejected'])->get();
        $disputeCount = 0;
        $disputeTexts = [
            'The amount claimed was not fully reimbursed despite full SHA coverage.',
            'Claim was rejected without valid reason. Requesting review.',
            'Service was fully SHA-covered but claim was partially approved.',
            'Documentation was complete. Rejection reason is not valid.',
            'ICD-10 code was correct. Requesting reconsideration.',
            'Treatment was provided but payment delayed for over 30 days.',
            'Claim amount reduced without explanation.',
            'Patient confirmed SHA coverage but claim was rejected.',
        ];

        foreach ($allClaims as $i => $claim) {
            if ($disputeCount >= 50) break;
            $hospitalAdminUser = Hospital::find($claim->hospital_id)?->user;
            if (!$hospitalAdminUser) continue;

            Dispute::firstOrCreate(
                ['claim_id' => $claim->id],
                [
                    'raised_by'         => $hospitalAdminUser->id,
                    'dispute_ref'       => 'DSP-' . strtoupper(Str::random(8)),
                    'issue_description' => $disputeTexts[$i % count($disputeTexts)],
                    'status'            => ['open','under_review','resolved'][$i % 3],
                    'resolution_notes'  => ($i % 3 === 2) ? 'Reviewed and resolved. Partial payment approved.' : null,
                    'resolved_by'       => ($i % 3 === 2) ? $admin->id : null,
                    'resolved_at'       => ($i % 3 === 2) ? now()->subDays(rand(1, 5)) : null,
                ]
            );
            $disputeCount++;
        }

        $this->command->info('');
        $this->command->info('✅ Seeding complete!');
        $this->command->info('');
        $this->command->info('📊 Summary:');
        $this->command->info('   👥 Users:        ' . User::count() . ' (1 system admin, 50 hospital admins, ' . (count($patients) + 1) . ' patients)');
        $this->command->info('   🏥 Hospitals:    ' . Hospital::count());
        $this->command->info('   👨‍⚕️ Doctors:      ' . Doctor::count());
        $this->command->info('   📅 Appointments: ' . Appointment::count());
        $this->command->info('   💳 Payments:     ' . Payment::count());
        $this->command->info('   📋 Claims:       ' . Claim::count());
        $this->command->info('   ⚖️  Disputes:     ' . Dispute::count());
        $this->command->info('   ⭐ Reviews:      ' . Review::count());
        $this->command->info('   🔔 Notifications:' . Notification::count());
        $this->command->info('');
        $this->command->info('🔑 Login Credentials:');
        $this->command->info('   👑 System Admin:   admin@daktariconnect.co.ke   / Admin@1234');
        $this->command->info('   🏥 Hospital Admin: hospital@daktariconnect.co.ke / Hospital@1234');
        $this->command->info('   👤 Patient:        patient@daktariconnect.co.ke  / Patient@1234');
        $this->command->info('');
    }
}