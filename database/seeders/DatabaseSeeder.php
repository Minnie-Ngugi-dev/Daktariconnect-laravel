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

        // ── Hospital Admins ───────────────────────────────────────
        $hospitalAdmins = [
            ['name' => 'KNH Admin',           'email' => 'hospital@daktariconnect.co.ke', 'phone' => '+254700000002'],
            ['name' => 'Nairobi West Admin',   'email' => 'nwh@daktariconnect.co.ke',      'phone' => '+254700000003'],
            ['name' => 'Aga Khan Admin',       'email' => 'akh@daktariconnect.co.ke',      'phone' => '+254700000004'],
            ['name' => 'MTRH Admin',           'email' => 'mtrh@daktariconnect.co.ke',     'phone' => '+254700000005'],
            ['name' => 'Coast General Admin',  'email' => 'coast@daktariconnect.co.ke',    'phone' => '+254700000006'],
        ];

        $createdAdmins = [];
        foreach ($hospitalAdmins as $ha) {
            $createdAdmins[] = User::firstOrCreate(
                ['email' => $ha['email']],
                array_merge($ha, [
                    'password' => Hash::make('Hospital@1234'),
                    'role'     => 'hospital_admin',
                    'status'   => 'active',
                ])
            );
        }

        // ── 30 Patients ───────────────────────────────────────────
        $patientData = [
            ['name' => 'Amina Hassan',      'email' => 'amina@demo.co.ke',      'phone' => '+254710000001', 'sha' => 'active'],
            ['name' => 'John Kariuki',      'email' => 'john@demo.co.ke',       'phone' => '+254710000002', 'sha' => 'active'],
            ['name' => 'Mary Wambui',       'email' => 'mary@demo.co.ke',       'phone' => '+254710000003', 'sha' => 'active'],
            ['name' => 'Peter Ochieng',     'email' => 'peter@demo.co.ke',      'phone' => '+254710000004', 'sha' => null],
            ['name' => 'Faith Njoki',       'email' => 'faith@demo.co.ke',      'phone' => '+254710000005', 'sha' => 'active'],
            ['name' => 'Salim Hassan',      'email' => 'salim@demo.co.ke',      'phone' => '+254710000006', 'sha' => null],
            ['name' => 'Grace Muthoni',     'email' => 'grace@demo.co.ke',      'phone' => '+254710000007', 'sha' => 'active'],
            ['name' => 'Brian Otieno',      'email' => 'brian@demo.co.ke',      'phone' => '+254710000008', 'sha' => 'active'],
            ['name' => 'Lydia Achieng',     'email' => 'lydia@demo.co.ke',      'phone' => '+254710000009', 'sha' => null],
            ['name' => 'James Mwangi',      'email' => 'james@demo.co.ke',      'phone' => '+254710000010', 'sha' => 'active'],
            ['name' => 'Christine Wanjiru', 'email' => 'christine@demo.co.ke',  'phone' => '+254710000011', 'sha' => 'active'],
            ['name' => 'David Kamau',       'email' => 'david@demo.co.ke',      'phone' => '+254710000012', 'sha' => null],
            ['name' => 'Naomi Chebet',      'email' => 'naomi@demo.co.ke',      'phone' => '+254710000013', 'sha' => 'active'],
            ['name' => 'Kevin Mutua',       'email' => 'kevin@demo.co.ke',      'phone' => '+254710000014', 'sha' => 'active'],
            ['name' => 'Esther Moraa',      'email' => 'esther@demo.co.ke',     'phone' => '+254710000015', 'sha' => null],
            ['name' => 'Samuel Kipchoge',   'email' => 'samuel@demo.co.ke',     'phone' => '+254710000016', 'sha' => 'active'],
            ['name' => 'Ruth Njambi',       'email' => 'ruth@demo.co.ke',       'phone' => '+254710000017', 'sha' => 'active'],
            ['name' => 'George Ouma',       'email' => 'george@demo.co.ke',     'phone' => '+254710000018', 'sha' => null],
            ['name' => 'Agnes Wanjiku',     'email' => 'agnes@demo.co.ke',      'phone' => '+254710000019', 'sha' => 'active'],
            ['name' => 'Moses Kiprotich',   'email' => 'moses@demo.co.ke',      'phone' => '+254710000020', 'sha' => 'active'],
            ['name' => 'Beatrice Adhiambo', 'email' => 'beatrice@demo.co.ke',   'phone' => '+254710000021', 'sha' => null],
            ['name' => 'Francis Njoroge',   'email' => 'francis@demo.co.ke',    'phone' => '+254710000022', 'sha' => 'active'],
            ['name' => 'Mercy Akinyi',      'email' => 'mercy@demo.co.ke',      'phone' => '+254710000023', 'sha' => 'active'],
            ['name' => 'Patrick Kimani',    'email' => 'patrick@demo.co.ke',    'phone' => '+254710000024', 'sha' => null],
            ['name' => 'Josephine Wafula',  'email' => 'josephine@demo.co.ke',  'phone' => '+254710000025', 'sha' => 'active'],
            ['name' => 'Charles Abuor',     'email' => 'charles@demo.co.ke',    'phone' => '+254710000026', 'sha' => 'active'],
            ['name' => 'Alice Munyua',      'email' => 'alice@demo.co.ke',      'phone' => '+254710000027', 'sha' => null],
            ['name' => 'Henry Mwenda',      'email' => 'henry@demo.co.ke',      'phone' => '+254710000028', 'sha' => 'active'],
            ['name' => 'Winnie Atieno',     'email' => 'winnie@demo.co.ke',     'phone' => '+254710000029', 'sha' => 'active'],
            ['name' => 'Robert Kamotho',    'email' => 'robert@demo.co.ke',     'phone' => '+254710000030', 'sha' => null],
        ];

        User::firstOrCreate(
            ['email' => 'patient@daktariconnect.co.ke'],
            [
                'name'       => 'Amina Hassan',
                'password'   => Hash::make('Patient@1234'),
                'role'       => 'patient',
                'status'     => 'active',
                'phone'      => '+254712345678',
                'sha_status' => 'active',
            ]
        );

        $patients = [];
        foreach ($patientData as $p) {
            $patients[] = User::firstOrCreate(
                ['email' => $p['email']],
                [
                    'name'       => $p['name'],
                    'password'   => Hash::make('password'),
                    'role'       => 'patient',
                    'status'     => 'active',
                    'phone'      => $p['phone'],
                    'sha_status' => $p['sha'],
                ]
            );
        }

        // ── 5 Hospitals ───────────────────────────────────────────
        // FIX: specialty values now match what the frontend dropdown sends
        // e.g. "Cardiology" not "Cardiology & Cardiac Surgery"
        $hospitalData = [
            [
                'admin_index' => 0,
                'name'        => 'Kenyatta National Hospital',
                'address'     => 'Hospital Road, Upper Hill, Nairobi',
                'county'      => 'Nairobi',
                'sub_county'  => 'Starehe',
                'sha_status'  => 'active',
                'sha_code'    => 'SHA-KNH-001',
                'level'       => '6',
                'type'        => 'public',
                // FIX: use same specialty names as the dropdown
                'specialty'   => 'General',
                'email'       => 'info@knh.or.ke',
                'phone'       => '+254202726300',
                'description' => "Kenya's largest national referral and teaching hospital.",
                'rating'      => 4.5,
            ],
            [
                'admin_index' => 1,
                'name'        => 'Nairobi West Hospital',
                'address'     => 'Nairobi West Estate, Nairobi',
                'county'      => 'Nairobi',
                'sub_county'  => 'Langata',
                'sha_status'  => 'active',
                'sha_code'    => 'SHA-NWH-002',
                'level'       => '5',
                'type'        => 'public',
                'specialty'   => 'General',
                'email'       => 'info@nairobiwesthospital.co.ke',
                'phone'       => '+254202606000',
                'description' => 'Level 5 referral hospital serving Nairobi West.',
                'rating'      => 4.2,
            ],
            [
                'admin_index' => 2,
                'name'        => 'Aga Khan University Hospital',
                'address'     => '3rd Parklands Avenue, Nairobi',
                'county'      => 'Nairobi',
                'sub_county'  => 'Westlands',
                'sha_status'  => 'active',
                'sha_code'    => 'SHA-AKH-003',
                'level'       => '5',
                'type'        => 'private',
                'specialty'   => 'Cardiology',
                'email'       => 'info@aku.edu',
                'phone'       => '+254203662000',
                'description' => 'Premier private teaching hospital with world-class care.',
                'rating'      => 4.8,
            ],
            [
                'admin_index' => 3,
                'name'        => 'Moi Teaching & Referral Hospital',
                'address'     => 'Nandi Road, Eldoret',
                'county'      => 'Uasin Gishu',
                'sub_county'  => 'Eldoret',
                'sha_status'  => 'active',
                'sha_code'    => 'SHA-MTRH-004',
                'level'       => '5',
                'type'        => 'public',
                'specialty'   => 'Teaching',
                'email'       => 'info@mtrh.go.ke',
                'phone'       => '+254532033471',
                'description' => 'Western Kenya largest referral and teaching hospital.',
                'rating'      => 4.3,
            ],
            [
                'admin_index' => 4,
                'name'        => 'Coast General Teaching Hospital',
                'address'     => 'Msanifu Kombo Street, Mombasa',
                'county'      => 'Mombasa',
                'sub_county'  => 'Mombasa CBD',
                'sha_status'  => 'suspended',
                'sha_code'    => 'SHA-CGH-005',
                'level'       => '5',
                'type'        => 'public',
                'specialty'   => 'General',
                'email'       => 'info@coastgeneral.go.ke',
                'phone'       => '+254412222000',
                'description' => 'Mombasa County main referral hospital. SHA status suspended.',
                'rating'      => 3.9,
            ],
        ];

        $hospitals = [];
        foreach ($hospitalData as $hd) {
            $adminUser = $createdAdmins[$hd['admin_index']];
            $hospital  = Hospital::firstOrCreate(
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

        // ── 30 Doctors (6 per hospital) ───────────────────────────
        // FIX: specialty values match the frontend dropdown options
        $doctorTemplates = [
            ['name' => 'Dr. James Odhiambo',  'specialty' => 'Cardiology',     'fee' => 2500, 'qual' => 'MBChB, MMed (Cardiology)',    'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['name' => 'Dr. Grace Wanjiru',    'specialty' => 'Gynaecology',    'fee' => 2000, 'qual' => 'MBChB, MMed (O&G)',           'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday']],
            ['name' => 'Dr. David Kamau',      'specialty' => 'Paediatrics',    'fee' => 1500, 'qual' => 'MBChB, MMed (Paediatrics)',   'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['name' => 'Dr. Amina Hassan',     'specialty' => 'General',        'fee' => 3500, 'qual' => 'MBChB, MMed (Surgery)',       'days' => ['Tuesday','Thursday','Friday']],
            ['name' => 'Dr. Peter Mwangi',     'specialty' => 'General',        'fee' => 1000, 'qual' => 'MBChB',                       'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday']],
            ['name' => 'Dr. Lucy Njeri',       'specialty' => 'Eye',            'fee' => 2200, 'qual' => 'MBChB, MMed (Ophthalmology)', 'days' => ['Wednesday','Thursday','Friday']],
            ['name' => 'Dr. Waweru Maina',     'specialty' => 'Oncology',       'fee' => 3500, 'qual' => 'MBChB, MMed (Oncology)',      'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['name' => 'Dr. Beatrice Otieno',  'specialty' => 'Maternity',      'fee' => 2000, 'qual' => 'MBChB, MMed (O&G)',           'days' => ['Monday','Wednesday','Friday']],
            ['name' => 'Dr. Hassan Abdi',      'specialty' => 'Orthopaedics',   'fee' => 3000, 'qual' => 'MBChB, MMed (Ortho)',         'days' => ['Monday','Tuesday','Thursday','Friday']],
            ['name' => 'Dr. Rose Muthee',      'specialty' => 'Dental',         'fee' => 1200, 'qual' => 'BDS, MDS',                    'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['name' => 'Dr. Alex Omondi',      'specialty' => 'Eye',            'fee' => 2000, 'qual' => 'MBChB, MMed (Ophthalmology)', 'days' => ['Monday','Wednesday','Thursday','Friday']],
            ['name' => 'Dr. Cynthia Aoko',     'specialty' => 'General',        'fee' => 1500, 'qual' => 'MBChB',                       'days' => ['Tuesday','Thursday','Friday']],
            ['name' => 'Dr. Ibrahim Mwenda',   'specialty' => 'Oncology',       'fee' => 4000, 'qual' => 'MBChB, MMed (Oncology)',      'days' => ['Monday','Wednesday','Friday']],
            ['name' => 'Dr. Agnes Chebet',     'specialty' => 'Paediatrics',    'fee' => 1800, 'qual' => 'MBChB, MMed (Paediatrics)',   'days' => ['Monday','Tuesday','Thursday','Friday']],
            ['name' => 'Dr. Vincent Oduor',    'specialty' => 'Cardiology',     'fee' => 3200, 'qual' => 'MBChB, MMed (Cardiology)',    'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['name' => 'Dr. Tabitha Wangari',  'specialty' => 'Gynaecology',    'fee' => 2800, 'qual' => 'MBChB, MMed (O&G)',           'days' => ['Tuesday','Wednesday','Thursday']],
            ['name' => 'Dr. Philip Simiyu',    'specialty' => 'General',        'fee' => 1200, 'qual' => 'MBChB',                       'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['name' => 'Dr. Fatuma Ali',       'specialty' => 'Maternity',      'fee' => 1800, 'qual' => 'MBChB, MMed (O&G)',           'days' => ['Monday','Tuesday','Thursday','Saturday']],
            ['name' => 'Dr. Kelvin Mutai',     'specialty' => 'General',        'fee' => 1500, 'qual' => 'MBChB',                       'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday']],
            ['name' => 'Dr. Stella Oduya',     'specialty' => 'Orthopaedics',   'fee' => 2600, 'qual' => 'MBChB, MMed (Ortho)',         'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['name' => 'Dr. Emmanuel Koech',   'specialty' => 'Cardiology',     'fee' => 3000, 'qual' => 'MBChB, MMed (Cardiology)',    'days' => ['Tuesday','Thursday','Friday']],
            ['name' => 'Dr. Winifred Mugo',    'specialty' => 'Paediatrics',    'fee' => 2200, 'qual' => 'MBChB, MMed (Paediatrics)',   'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['name' => 'Dr. Joseph Langat',    'specialty' => 'Orthopaedics',   'fee' => 4500, 'qual' => 'MBChB, MMed (Ortho)',         'days' => ['Monday','Wednesday','Friday']],
            ['name' => 'Dr. Irene Mulwa',      'specialty' => 'General',        'fee' => 2000, 'qual' => 'MBChB',                       'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['name' => 'Dr. Thomas Kimani',    'specialty' => 'Dental',         'fee' => 1200, 'qual' => 'BDS',                         'days' => ['Tuesday','Thursday','Saturday']],
            ['name' => 'Dr. Rebecca Nyoike',   'specialty' => 'Oncology',       'fee' => 3000, 'qual' => 'MBChB, MMed (Oncology)',      'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['name' => 'Dr. Stephen Arogo',    'specialty' => 'Gynaecology',    'fee' => 2500, 'qual' => 'MBChB, MMed (O&G)',           'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
            ['name' => 'Dr. Caroline Kihara',  'specialty' => 'Maternity',      'fee' => 2000, 'qual' => 'MBChB, MMed (O&G)',           'days' => ['Monday','Wednesday','Friday']],
            ['name' => 'Dr. Martin Onyango',   'specialty' => 'General',        'fee' => 1200, 'qual' => 'MBChB',                       'days' => ['Tuesday','Thursday','Friday']],
            ['name' => 'Dr. Diana Cheruiyot',  'specialty' => 'Dental',         'fee' => 1200, 'qual' => 'BDS, MDS',                    'days' => ['Monday','Tuesday','Wednesday','Thursday','Friday']],
        ];

        $allDoctors = [];
        foreach ($hospitals as $hIdx => $hospital) {
            $slice = array_slice($doctorTemplates, $hIdx * 6, 6);
            foreach ($slice as $i => $dt) {
                $email  = strtolower(str_replace(['Dr. ', ' '], ['', '.'], $dt['name']))
                        . '@' . Str::slug($hospital->name) . '.ke';
                $doctor = Doctor::firstOrCreate(
                    ['hospital_id' => $hospital->id, 'name' => $dt['name']],
                    [
                        'email'                 => substr($email, 0, 80),
                        'phone'                 => '07' . str_pad(($hIdx * 6 + $i + 10000000), 8, '0', STR_PAD_LEFT),
                        'specialty'             => $dt['specialty'],
                        'qualification'         => $dt['qual'],
                        'bio'                   => $dt['specialty'] . ' specialist with extensive clinical experience.',
                        'consultation_fee'      => $dt['fee'],
                        'schedule_days'         => $dt['days'],
                        'schedule_start'        => '08:00',
                        'schedule_end'          => '17:00',
                        'slot_duration_minutes' => 30,
                        'status'                => 'active',
                        'added_by'              => $createdAdmins[$hIdx]->id,
                    ]
                );
                $allDoctors[] = $doctor;
            }
        }

        // ── 30 Appointments ───────────────────────────────────────
        $statuses    = ['pending','confirmed','checked_in','completed','completed','completed','cancelled'];
        $payStatuses = ['unpaid','unpaid','paid','paid'];
        $reasons     = [
            'Routine checkup','Fever and cough','Follow-up visit','Headache and dizziness',
            'Back pain','Skin rash','General consultation','Child vaccination',
            'Antenatal care','Dental pain','Eye checkup','Chest pain',
            'Diabetes management','Hypertension follow-up','Knee pain',
        ];
        $times = ['08:00','08:30','09:00','09:30','10:00','10:30','11:00','11:30','14:00','14:30','15:00','15:30'];

        $createdAppointments = [];
        $usedSlots           = [];

        for ($i = 0; $i < 30; $i++) {
            $patient  = $patients[$i % count($patients)];
            $doctor   = $allDoctors[$i % count($allDoctors)];
            $daysOff  = rand(-15, 14);
            $date     = now()->addDays($daysOff)->toDateString();
            $time     = $times[$i % count($times)];
            $slotKey  = "{$doctor->id}-{$date}-{$time}";

            if (isset($usedSlots[$slotKey])) {
                $time    = $times[($i + 3) % count($times)];
                $slotKey = "{$doctor->id}-{$date}-{$time}";
            }
            $usedSlots[$slotKey] = true;

            $status    = $statuses[$i % count($statuses)];
            $payStatus = ($status === 'completed') ? 'paid' : ($status === 'cancelled' ? 'unpaid' : $payStatuses[$i % count($payStatuses)]);
            $sha       = $patient->sha_status === 'active' ? 'yes' : 'no';

            if (Appointment::where('user_id', $patient->id)
                ->where('doctor_id', $doctor->id)
                ->where('appointment_date', $date)
                ->where('appointment_time', $time)
                ->exists()) continue;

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
                'queue_position'   => ($i % 10) + 1,
                'sha_covered'      => $sha,
                'appointment_ref'  => 'DC-' . strtoupper(Str::random(8)),
                'confirmed_at'     => in_array($status, ['confirmed','checked_in','completed']) ? now()->subDays(rand(1,5)) : null,
                'completed_at'     => $status === 'completed' ? now()->subDays(rand(1,10)) : null,
                'cancelled_at'     => $status === 'cancelled'  ? now()->subDays(rand(1,3)) : null,
            ]);

            $createdAppointments[] = $appt;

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
                    'paid_at'                   => now()->subDays(rand(1,10)),
                ]);
                $appt->update(['payment_status' => 'paid']);
            }

            if ($sha === 'yes' && $status === 'completed') {
                $claimStatuses = ['draft','submitted','under_review','approved','paid','rejected'];
                $cs            = $claimStatuses[$i % count($claimStatuses)];
                Claim::firstOrCreate(
                    ['appointment_id' => $appt->id],
                    [
                        'hospital_id'       => $doctor->hospital_id,
                        'claim_ref'         => 'CLM-' . strtoupper(Str::random(10)),
                        'icd10_code'        => ['J06.9','K29.7','M54.5','I10','E11.9','J18.1'][$i % 6],
                        'icd10_description' => ['Acute URI','Gastritis','Back pain','Hypertension','Diabetes','Pneumonia'][$i % 6],
                        'treatment_notes'   => 'Patient treated and discharged in stable condition.',
                        'amount_claimed'    => $doctor->consultation_fee,
                        'amount_approved'   => in_array($cs, ['approved','paid']) ? $doctor->consultation_fee : null,
                        'amount_paid'       => $cs === 'paid' ? $doctor->consultation_fee : null,
                        'status'            => $cs,
                        'sha_reference'     => 'SHA-REF-' . strtoupper(Str::random(8)),
                        'submitted_at'      => $cs !== 'draft' ? now()->subDays(rand(1,20)) : null,
                        'approved_at'       => in_array($cs, ['approved','paid']) ? now()->subDays(rand(1,10)) : null,
                        'paid_at'           => $cs === 'paid' ? now()->subDays(rand(1,5)) : null,
                        'rejected_at'       => $cs === 'rejected' ? now()->subDays(rand(1,5)) : null,
                        'rejection_reason'  => $cs === 'rejected' ? 'Insufficient documentation.' : null,
                    ]
                );
            }
        }

        // ── 30 Notifications ──────────────────────────────────────
        $notifTypes = [
            ['title' => 'Appointment Booked',    'msg' => 'Your appointment has been booked successfully.',         'type' => 'success'],
            ['title' => 'Appointment Confirmed', 'msg' => 'Your appointment has been confirmed by the hospital.',   'type' => 'success'],
            ['title' => 'Payment Received',      'msg' => 'Payment of KES 1,500 received. Receipt: RCP1234567.',   'type' => 'success'],
            ['title' => 'Appointment Reminder',  'msg' => 'You have an appointment tomorrow at 09:00 AM.',          'type' => 'info'],
            ['title' => 'Visit Complete',        'msg' => 'Your visit is complete. Please rate your experience.',   'type' => 'info'],
            ['title' => 'Payment Failed',        'msg' => 'Your M-Pesa payment failed. Please try again.',         'type' => 'error'],
            ['title' => 'SHA Claim Submitted',   'msg' => 'Your SHA claim has been submitted for review.',          'type' => 'info'],
            ['title' => 'Claim Approved',        'msg' => 'Your SHA claim has been approved.',                      'type' => 'success'],
            ['title' => 'Appointment Cancelled', 'msg' => 'Your appointment has been cancelled.',                   'type' => 'warning'],
            ['title' => 'SHA Status Update',     'msg' => 'Your SHA status has been updated to active.',            'type' => 'success'],
        ];

        foreach ($patients as $i => $patient) {
            $n = $notifTypes[$i % count($notifTypes)];
            Notification::firstOrCreate(
                ['user_id' => $patient->id, 'title' => $n['title']],
                [
                    'message' => $n['msg'],
                    'type'    => $n['type'],
                    'read_at' => $i % 3 === 0 ? now()->subHours(rand(1, 48)) : null,
                ]
            );
        }

        foreach ($createdAdmins as $ha) {
            Notification::firstOrCreate(
                ['user_id' => $ha->id, 'title' => 'New Appointment'],
                [
                    'message' => 'A new appointment has been booked at your facility.',
                    'type'    => 'info',
                    'read_at' => null,
                ]
            );
        }

        // ── Reviews ───────────────────────────────────────────────
        $comments = [
            'Excellent service! Very professional.',
            'Good experience overall. Reasonable waiting time.',
            'Clean facility with helpful staff.',
            'Doctor explained everything clearly.',
            'Average experience. Could improve on waiting times.',
            'Very professional staff. Highly recommend.',
            'Good service but parking was difficult.',
            'Doctor was very thorough.',
            'Great hospital with modern equipment.',
            'Staff were courteous and helpful.',
        ];

        $reviewCount = 0;
        foreach ($createdAppointments as $i => $appt) {
            if ($appt->status === 'completed' && $reviewCount < 30) {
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
            $hospital->update(['rating' => round($avg ?? $hospital->rating, 2), 'total_ratings' => $cnt]);
        }

        // ── Disputes ──────────────────────────────────────────────
        $allClaims    = Claim::whereIn('status', ['submitted','under_review','rejected'])->get();
        $disputeTexts = [
            'Amount claimed not fully reimbursed despite full SHA coverage.',
            'Claim rejected without valid reason. Requesting review.',
            'Service fully SHA-covered but claim only partially approved.',
            'Documentation was complete. Rejection reason is invalid.',
            'ICD-10 code was correct. Requesting reconsideration.',
        ];

        $disputeCount = 0;
        foreach ($allClaims as $i => $claim) {
            if ($disputeCount >= 15) break;
            $adminUser = Hospital::find($claim->hospital_id)?->user;
            if (!$adminUser) continue;

            Dispute::firstOrCreate(
                ['claim_id' => $claim->id],
                [
                    'raised_by'         => $adminUser->id,
                    'dispute_ref'       => 'DSP-' . strtoupper(Str::random(8)),
                    'issue_description' => $disputeTexts[$i % count($disputeTexts)],
                    'status'            => ['open','under_review','resolved'][$i % 3],
                    'resolution_notes'  => ($i % 3 === 2) ? 'Reviewed and resolved. Partial payment approved.' : null,
                    'resolved_by'       => ($i % 3 === 2) ? $admin->id : null,
                    'resolved_at'       => ($i % 3 === 2) ? now()->subDays(rand(1,5)) : null,
                ]
            );
            $disputeCount++;
        }

        $this->command->info('');
        $this->command->info('✅ Seeding complete!');
        $this->command->info('');
        $this->command->info('📊 Summary:');
        $this->command->info('   Users:        ' . User::count());
        $this->command->info('   Hospitals:    ' . Hospital::count());
        $this->command->info('   Doctors:      ' . Doctor::count());
        $this->command->info('   Appointments: ' . Appointment::count());
        $this->command->info('   Payments:     ' . Payment::count());
        $this->command->info('   Claims:       ' . Claim::count());
        $this->command->info('   Disputes:     ' . Dispute::count());
        $this->command->info('   Reviews:      ' . Review::count());
        $this->command->info('   Notifications:' . Notification::count());
        $this->command->info('');
        $this->command->info('🔑 Login:');
        $this->command->info('   admin@daktariconnect.co.ke   / Admin@1234');
        $this->command->info('   hospital@daktariconnect.co.ke / Hospital@1234');
        $this->command->info('   patient@daktariconnect.co.ke  / Patient@1234');
        $this->command->info('');
    }
}