<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Employee;
use App\Models\Patient;
use App\Models\Supplier;
use App\Models\Medicine;
use App\Models\InventoryTransaction;
use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\Vital;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\LabTest;
use App\Models\LabTestResult;
use App\Models\Bill;
use App\Models\BillItem;
use App\Models\Payment;
use App\Models\Attendance;
use App\Models\Shift;
use App\Models\Payroll;
use App\Models\Notification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

/**
 * Adds realistic demo/FYP-presentation data on top of whatever already exists.
 * Every entity is created via firstOrCreate/updateOrCreate keyed on a natural
 * unique identifier, so running this seeder multiple times never duplicates
 * or corrupts data — existing records (including your own manual test data)
 * are left untouched.
 */
class DemoDataSeeder extends Seeder
{
    private array $employees = []; // employee_id => Employee model
    private array $patients = [];  // index => Patient model
    private array $doctors = [];   // list of doctor Users

    public function run(): void
    {
        $this->seedStaff();
        $this->seedPatients();
        $this->seedSuppliers();
        $this->seedMedicines();
        $this->seedAppointments();
        $this->seedMedicalRecords();
        $this->seedVitals();
        $this->seedPrescriptions();
        $this->seedLabTests();
        $this->seedBilling();
        $this->seedAttendance();
        $this->seedShifts();
        $this->seedPayroll();
        $this->seedNotifications();
    }

    // ---------------------------------------------------------------
    private function nextSeq(iterable $existingCodes, string $prefix): int
    {
        $max = 0;
        foreach ($existingCodes as $code) {
            $n = (int) substr($code, strlen($prefix));
            if ($n > $max) $max = $n;
        }
        return $max + 1;
    }

    // ---------------------------------------------------------------
    private function seedStaff(): void
    {
        $newStaff = [
            ['email' => 'nurse2@hospital.com', 'name' => 'Nurse Aina Rahman', 'role' => 'Nurse', 'dept' => 'Nursing', 'pos' => 'Staff Nurse', 'salary' => 3800],
            ['email' => 'nurse3@hospital.com', 'name' => 'Nurse Kavitha Ravi', 'role' => 'Nurse', 'dept' => 'Nursing', 'pos' => 'Senior Nurse', 'salary' => 4500],
            ['email' => 'pharmacist2@hospital.com', 'name' => 'Pharmacist Tan Wei Ming', 'role' => 'Pharmacist', 'dept' => 'Pharmacy', 'pos' => 'Pharmacist', 'salary' => 5200],
            ['email' => 'pharmacist3@hospital.com', 'name' => 'Pharmacist Nurul Ain', 'role' => 'Pharmacist', 'dept' => 'Pharmacy', 'pos' => 'Senior Pharmacist', 'salary' => 6300],
            ['email' => 'receptionist2@hospital.com', 'name' => 'Receptionist Farah Mahmud', 'role' => 'Receptionist', 'dept' => 'Front Desk', 'pos' => 'Receptionist', 'salary' => 2400],
            ['email' => 'receptionist3@hospital.com', 'name' => 'Receptionist Lim Mei Ling', 'role' => 'Receptionist', 'dept' => 'Front Desk', 'pos' => 'Front Desk Officer', 'salary' => 2600],
            ['email' => 'hr2@hospital.com', 'name' => 'HR Executive Suresh Kumar', 'role' => 'HR Staff', 'dept' => 'Human Resources', 'pos' => 'HR Executive', 'salary' => 3900],
        ];

        foreach ($newStaff as $i => $s) {
            $user = User::firstOrCreate(
                ['email' => $s['email']],
                ['name' => $s['name'], 'password' => Hash::make('demo12345')]
            );
            if (! $user->hasRole($s['role'])) {
                $user->assignRole($s['role']);
            }
        }

        // Existing users (from AdminSeeder) that don't have an Employee profile yet
        $existingProfiles = [
            'doctor@hospital.com'       => ['dept' => 'Medical', 'pos' => 'General Practitioner', 'salary' => 9500],
            'doctorlucas@gmail.com'     => ['dept' => 'Medical', 'pos' => 'Medical Officer', 'salary' => 8800],
            'nurse@hospital.com'        => ['dept' => 'Nursing', 'pos' => 'Staff Nurse', 'salary' => 3600],
            'pharmacist@hospital.com'   => ['dept' => 'Pharmacy', 'pos' => 'Pharmacist', 'salary' => 5000],
            'receptionist@hospital.com' => ['dept' => 'Front Desk', 'pos' => 'Receptionist', 'salary' => 2300],
            'hr@hospital.com'           => ['dept' => 'Human Resources', 'pos' => 'HR Manager', 'salary' => 5500],
        ];
        foreach ($newStaff as $s) {
            $existingProfiles[$s['email']] = ['dept' => $s['dept'], 'pos' => $s['pos'], 'salary' => $s['salary']];
        }

        $seq = $this->nextSeq(Employee::withTrashed()->pluck('employee_id'), 'EMP');
        $joinOffsets = [-1400, -900, -700, -500, -365, -300, -200, -150, -90, -60, -30, -20, -10];
        $j = 0;

        foreach ($existingProfiles as $email => $profile) {
            $user = User::where('email', $email)->first();
            if (! $user) continue;

            $employee = Employee::withTrashed()->firstOrCreate(
                ['user_id' => $user->id],
                [
                    'employee_id'   => 'EMP' . str_pad($seq, 4, '0', STR_PAD_LEFT),
                    'department'    => $profile['dept'],
                    'position'      => $profile['pos'],
                    'phone'         => '011' . str_pad((string) (20000000 + $seq), 8, '0', STR_PAD_LEFT),
                    'join_date'     => now()->addDays($joinOffsets[$j % count($joinOffsets)])->format('Y-m-d'),
                    'basic_salary'  => $profile['salary'],
                    'status'        => 'Active',
                ]
            );
            if ($employee->wasRecentlyCreated) $seq++;
            $j++;

            $this->employees[$employee->employee_id] = $employee;
        }

        // Include any employees that already existed before this seeder ran too,
        // so Attendance/Shifts/Payroll cover the complete staff roster.
        foreach (Employee::all() as $e) {
            $this->employees[$e->employee_id] = $e;
        }

        $this->doctors = User::role('Doctor')->get()->all();
    }

    // ---------------------------------------------------------------
    private function seedPatients(): void
    {
        $names = [
            ['Ahmad Faiz bin Rahman', 'Male'], ['Muhammad Hafiz bin Ismail', 'Male'], ['Mohd Ridzuan bin Yaakob', 'Male'],
            ['Amirul Hakim bin Zulkifli', 'Male'], ['Ismail bin Hassan', 'Male'], ['Zulkifli bin Osman', 'Male'],
            ['Hafizul bin Aziz', 'Male'], ['Faizal bin Kamarudin', 'Male'], ['Rosli bin Ahmad', 'Male'],
            ['Azman bin Yusof', 'Male'], ['Tan Wei Ming', 'Male'], ['Lim Chong Wei', 'Male'], ['Wong Kah Wai', 'Male'],
            ['Lee Kok Seng', 'Male'], ['Chan Wei Loon', 'Male'], ['Ng Boon Huat', 'Male'], ['Goh Chin Aik', 'Male'],
            ['Chong Wei Xiang', 'Male'], ['Suresh Kumar a/l Muthu', 'Male'], ['Rajesh Nair a/l Krishnan', 'Male'],
            ['Anand a/l Vijay', 'Male'], ['Muthu Samy a/l Raman', 'Male'],
            ['Siti Nurhaliza binti Ahmad', 'Female'], ['Nurul Ain binti Zainal', 'Female'], ['Aminah binti Ismail', 'Female'],
            ['Fatimah binti Zahra', 'Female'], ['Noraini binti Yaakob', 'Female'], ['Zainab binti Hussin', 'Female'],
            ['Nur Ashikin binti Rahman', 'Female'], ['Farah binti Mahmud', 'Female'], ['Kalsom binti Salleh', 'Female'],
            ['Lim Mei Ling', 'Female'], ['Tan Siew Fong', 'Female'], ['Wong Li Wei', 'Female'], ['Chong Ai Lin', 'Female'],
            ['Ooi Su Yin', 'Female'], ['Yee Mei Ling', 'Female'], ['Chew Poh Lin', 'Female'],
            ['Priya a/p Devan', 'Female'], ['Kavitha a/p Ravi', 'Female'], ['Lakshmi a/p Nair', 'Female'],
        ];

        $bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        $states = ['Selangor', 'Kuala Lumpur', 'Penang', 'Johor', 'Perak', 'Melaka'];
        $insurers = ['Great Eastern', 'AIA', 'Prudential', 'Allianz', null, null];
        $seq = $this->nextSeq(Patient::withTrashed()->pluck('patient_id'), 'P');

        foreach ($names as $i => [$name, $gender]) {
            $ageYears = 5 + ($i * 2) % 70; // spread ages 5-74 deterministically
            $dob = now()->subYears($ageYears)->subDays(($i * 37) % 365);
            $icPrefix = $dob->format('ymd');
            $icState = str_pad((string) (10 + ($i % 16)), 2, '0', STR_PAD_LEFT);
            $icSuffix = str_pad((string) (1000 + $i), 4, '0', STR_PAD_LEFT);
            $ic = "{$icPrefix}-{$icState}-{$icSuffix}";

            $patient = Patient::withTrashed()->firstOrCreate(
                ['ic_number' => $ic],
                [
                    'patient_id'   => 'P' . str_pad($seq, 4, '0', STR_PAD_LEFT),
                    'full_name'    => $name,
                    'gender'       => $gender,
                    'date_of_birth' => $dob->format('Y-m-d'),
                    'phone'        => '01' . (($i % 9) + 1) . str_pad((string) (2000000 + $i * 137), 7, '0', STR_PAD_LEFT),
                    'email'        => strtolower(str_replace([' ', '/', 'binti', 'bin'], ['', '', '', ''], $name)) . $i . '@example-demo.test',
                    'address'      => "No. " . (10 + $i) . ", Jalan Demo " . (1 + $i % 20) . ", Taman Sejahtera, " . $states[$i % count($states)],
                    'blood_type'   => $bloodTypes[$i % count($bloodTypes)],
                    'emergency_contact_name'  => 'Emergency Contact ' . ($i + 1),
                    'emergency_contact_phone' => '019' . str_pad((string) (3000000 + $i), 7, '0', STR_PAD_LEFT),
                    'insurance_provider' => $insurers[$i % count($insurers)],
                    'insurance_number'   => $insurers[$i % count($insurers)] ? 'INS' . (100000 + $i) : null,
                    'status'       => 'Active',
                    'patient_type' => 'Outpatient',
                ]
            );
            if ($patient->wasRecentlyCreated) $seq++;
            $this->patients[] = $patient;
        }

        // include pre-existing patients too so appointments/bills/etc. can reference the full pool
        foreach (Patient::all() as $p) {
            if (! collect($this->patients)->firstWhere('id', $p->id)) {
                $this->patients[] = $p;
            }
        }
    }

    // ---------------------------------------------------------------
    private function seedSuppliers(): void
    {
        $suppliers = [
            ['name' => 'MediPharm Supplies Sdn Bhd', 'contact_person' => 'Encik Razman Idris', 'phone' => '03-79001234', 'email' => 'sales@medipharm-demo.test'],
            ['name' => 'CarePlus Distributors', 'contact_person' => 'Ms. Angeline Ho', 'phone' => '03-56502345', 'email' => 'orders@careplus-demo.test'],
            ['name' => 'HealWell Pharmaceuticals', 'contact_person' => 'Mr. Vikram Singh', 'phone' => '04-2203456', 'email' => 'contact@healwell-demo.test'],
            ['name' => 'Pantai Medical Supplies', 'contact_person' => 'Puan Rosnah Ibrahim', 'phone' => '07-3304567', 'email' => 'info@pantaimedsupply-demo.test'],
            ['name' => 'Vital Health Trading', 'contact_person' => 'Mr. Daniel Teo', 'phone' => '05-2405678', 'email' => 'sales@vitalhealth-demo.test'],
        ];

        foreach ($suppliers as $s) {
            Supplier::firstOrCreate(['name' => $s['name']], $s + ['address' => 'Lot ' . rand(10, 99) . ', Kawasan Perindustrian, Malaysia']);
        }
    }

    // ---------------------------------------------------------------
    private function seedMedicines(): void
    {
        $suppliers = Supplier::all();
        $seq = $this->nextSeq(Medicine::withTrashed()->pluck('medicine_code'), 'MED');

        // [name, category, unit, price, stock, reorder, expiryDaysFromNow]
        $medicines = [
            ['Azithromycin', 'Antibiotics', 'Tablet', 2.50, 15, 30, 400],   // low stock
            ['Ciprofloxacin', 'Antibiotics', 'Tablet', 1.80, 20, 30, 500],  // low stock
            ['Salbutamol Inhaler', 'Asthma', 'Box', 18.00, 8, 15, 20],     // low stock + near expiry
            ['Insulin Glargine', 'Diabetes', 'Vial', 45.00, 6, 10, 15],     // low stock + near expiry
            ['Losartan', 'Blood Pressure', 'Tablet', 0.90, 10, 25, 300],   // low stock
            ['Simvastatin', 'Blood Pressure', 'Tablet', 1.10, 120, 30, 600],
            ['Diclofenac Gel', 'Pain Relief', 'Tube', 9.50, 60, 20, 25],    // near expiry
            ['Tramadol', 'Pain Relief', 'Tablet', 3.20, 90, 30, 500],
            ['Domperidone', 'Gastrointestinal', 'Tablet', 0.70, 110, 30, 450],
            ['Ranitidine', 'Gastrointestinal', 'Tablet', 0.60, 70, 30, 10], // near expiry
            ['Chlorpheniramine', 'Allergy', 'Tablet', 0.40, 130, 30, 700],
            ['Vitamin B Complex', 'Vitamin', 'Tablet', 0.80, 150, 30, 800],
        ];

        foreach ($medicines as $i => [$name, $category, $unit, $price, $stock, $reorder, $expiryDays]) {
            $medicine = Medicine::withTrashed()->firstOrCreate(
                ['name' => $name],
                [
                    'medicine_code'  => 'MED' . str_pad($seq, 4, '0', STR_PAD_LEFT),
                    'category'       => $category,
                    'unit'           => $unit,
                    'price'          => $price,
                    'stock_quantity' => $stock,
                    'reorder_level'  => $reorder,
                    'expiry_date'    => now()->addDays($expiryDays)->format('Y-m-d'),
                    'supplier_id'    => $suppliers[$i % max($suppliers->count(), 1)]->id ?? null,
                    'description'    => "{$name} — demo inventory item.",
                    'status'         => 'Active',
                ]
            );
            if ($medicine->wasRecentlyCreated) $seq++;
        }
    }

    // ---------------------------------------------------------------
    private function seedAppointments(): void
    {
        if (empty($this->doctors)) return;
        $patients = $this->patients;
        $purposes = ['General Checkup', 'Follow-up', 'Fever & Cough', 'Diabetes Review', 'Hypertension Review', 'Consultation', 'Vaccination', 'Skin Rash', 'Back Pain', 'Annual Health Screening'];

        $pastOffsets = range(-178, -3, 4);       // spread across ~6 months back
        $nearOffsets = [-2, -1, -1, 0, 0, 1, 2, 3, 5, 7, 10, 14];
        $offsets = array_merge($pastOffsets, $nearOffsets);

        $times = ['09:00', '09:30', '10:00', '10:30', '11:00', '14:00', '14:30', '15:00', '15:30', '16:00'];

        foreach ($offsets as $i => $offset) {
            $patient = $patients[$i % count($patients)];
            $doctor = $this->doctors[$i % count($this->doctors)];
            $date = now()->addDays($offset)->format('Y-m-d');
            $time = $times[$i % count($times)];

            if ($offset < -1) {
                $status = ($i % 6 === 0) ? 'Cancelled' : 'Completed';
            } elseif ($offset <= 0) {
                $status = 'Confirmed';
            } else {
                $status = ($i % 2 === 0) ? 'Confirmed' : 'Pending';
            }

            Appointment::firstOrCreate(
                ['patient_id' => $patient->id, 'user_id' => $doctor->id, 'appointment_date' => $date, 'appointment_time' => $time],
                ['purpose' => $purposes[$i % count($purposes)], 'status' => $status]
            );
        }

        // Guarantee at least one appointment today for the live reminder-command demo
        Appointment::firstOrCreate(
            ['patient_id' => $patients[0]->id, 'user_id' => $this->doctors[0]->id, 'appointment_date' => now()->format('Y-m-d'), 'appointment_time' => '17:00'],
            ['purpose' => 'Demo Reminder Appointment', 'status' => 'Confirmed']
        );
    }

    // ---------------------------------------------------------------
    private function seedMedicalRecords(): void
    {
        $diagnoses = [
            ['Cough, fever, sore throat', 'Upper Respiratory Tract Infection', 'Rest, hydration, paracetamol 500mg TDS for 5 days'],
            ['Headache, dizziness', 'Hypertension (uncontrolled)', 'Amlodipine 5mg OD, lifestyle modification, follow-up in 2 weeks'],
            ['Increased thirst, frequent urination', 'Type 2 Diabetes Mellitus', 'Metformin 500mg BD, dietary counselling, HbA1c monitoring'],
            ['Diarrhoea, abdominal cramps', 'Acute Gastroenteritis', 'Oral rehydration, loperamide PRN, light diet'],
            ['Unilateral throbbing headache, photophobia', 'Migraine', 'Ibuprofen 400mg PRN, avoid triggers, follow-up if persistent'],
            ['High fever, joint pain, rash', 'Suspected Dengue Fever', 'Paracetamol for fever, hydration, FBC and NS1 monitoring'],
            ['Burning micturition, frequency', 'Urinary Tract Infection', 'Ciprofloxacin 500mg BD for 5 days, increase fluid intake'],
            ['Wheezing, shortness of breath', 'Asthma Exacerbation', 'Salbutamol inhaler PRN, montelukast nightly'],
            ['Lower back pain radiating to leg', 'Mechanical Lower Back Pain', 'Diclofenac gel topical, physiotherapy referral'],
            ['Sneezing, itchy eyes, runny nose', 'Allergic Rhinitis', 'Cetirizine 10mg OD, avoid allergens'],
            ['Productive cough, chest discomfort', 'Acute Bronchitis', 'Dextromethorphan syrup, rest, review in 1 week'],
            ['Joint stiffness, knee pain on movement', 'Osteoarthritis of Knee', 'Tramadol PRN, weight management advice, physiotherapy'],
            ['Palpitations, poor sleep, worry', 'Generalised Anxiety Disorder', 'Counselling referral, lifestyle advice, review in 2 weeks'],
            ['Epigastric pain, bloating', 'Gastritis', 'Omeprazole 20mg OD, avoid spicy food and NSAIDs'],
            ['Red itchy skin patches', 'Allergic Dermatitis', 'Chlorpheniramine, topical emollient, avoid irritant'],
        ];

        $completed = Appointment::where('status', 'Completed')->with('patient')->orderBy('appointment_date')->get();

        foreach ($completed as $i => $appt) {
            $d = $diagnoses[$i % count($diagnoses)];
            MedicalRecord::firstOrCreate(
                ['patient_id' => $appt->patient_id, 'user_id' => $appt->user_id, 'visit_date' => $appt->appointment_date],
                [
                    'symptoms'       => $d[0],
                    'diagnosis'      => $d[1],
                    'treatment_plan' => $d[2],
                    'doctor_notes'   => 'Patient counselled on condition and treatment plan. Advised to return if symptoms worsen.',
                    'status'         => $i % 5 === 0 ? 'Follow-up' : 'Resolved',
                ]
            );
        }
    }

    // ---------------------------------------------------------------
    private function seedVitals(): void
    {
        $completed = Appointment::where('status', 'Completed')->get();
        $recorder = User::role('Nurse')->first() ?? User::role('Admin')->first();

        foreach ($completed as $i => $appt) {
            if ($i % 3 === 2) continue; // leave some appointments without vitals, realistic

            $heightCm = 150 + ($i * 3) % 40;
            $weightKg = 45 + ($i * 2) % 45;
            $bmi = round($weightKg / (($heightCm / 100) ** 2), 1);

            Vital::firstOrCreate(
                ['appointment_id' => $appt->id],
                [
                    'patient_id' => $appt->patient_id,
                    'recorded_by' => $recorder->id,
                    'blood_pressure_systolic'  => 100 + ($i % 35),   // 100-134
                    'blood_pressure_diastolic' => 65 + ($i % 25),    // 65-89
                    'temperature'   => round(36.3 + (($i % 12) / 10), 1), // 36.3-37.4
                    'heart_rate'    => 65 + ($i % 30),               // 65-94
                    'weight'        => $weightKg,
                    'height'        => $heightCm,
                    'bmi'           => $bmi,
                    'oxygen_saturation' => 95 + ($i % 5),            // 95-99
                    'status'        => 'Done',
                ]
            );
        }
    }

    // ---------------------------------------------------------------
    private function seedPrescriptions(): void
    {
        $records = MedicalRecord::with('patient')->get();
        $medicines = Medicine::where('stock_quantity', '>', 20)->get();
        if ($medicines->isEmpty()) return;

        $dosages = ['1 tablet', '2 tablets', '1 capsule', '1 sachet', '5ml'];
        $frequencies = ['Once daily', 'Twice daily', 'Three times daily', 'As needed'];
        $durations = ['3 days', '5 days', '7 days', '14 days'];
        $pharmacist = User::role('Pharmacist')->first();

        $count = 0;
        foreach ($records as $i => $record) {
            if ($i % 3 === 1) continue; // not every visit needs a prescription
            if ($count >= 28) break;

            $prescription = Prescription::firstOrCreate(
                ['medical_record_id' => $record->id],
                [
                    'user_id' => $record->user_id,
                    'prescribed_date' => $record->visit_date,
                    'notes' => 'Take as directed. Return if symptoms persist.',
                    'status' => 'Active',
                ]
            );
            if (! $prescription->wasRecentlyCreated) continue;

            $itemCount = 1 + ($i % 2);
            for ($k = 0; $k < $itemCount; $k++) {
                $medicine = $medicines[($i + $k) % $medicines->count()];
                PrescriptionItem::create([
                    'prescription_id' => $prescription->id,
                    'medicine_id'     => $medicine->id,
                    'quantity'        => 2 + ($k * 2),
                    'dosage'          => $dosages[$i % count($dosages)],
                    'frequency'       => $frequencies[$i % count($frequencies)],
                    'duration'        => $durations[$i % count($durations)],
                ]);
            }

            // Dispense roughly half — via the same stock/inventory logic the app itself uses
            if ($pharmacist && $i % 2 === 0) {
                $prescription->load('items.medicine');
                $enoughStock = $prescription->items->every(fn ($item) => $item->medicine->stock_quantity >= $item->quantity);
                if ($enoughStock) {
                    foreach ($prescription->items as $item) {
                        $item->medicine->decrement('stock_quantity', $item->quantity);
                        InventoryTransaction::create([
                            'medicine_id' => $item->medicine_id,
                            'user_id'     => $pharmacist->id,
                            'type'        => 'Stock Out',
                            'quantity'    => $item->quantity,
                            'reason'      => 'Dispensed prescription #' . $prescription->id,
                        ]);
                    }
                    $prescription->update(['status' => 'Completed']);
                }
            }

            $count++;
        }
    }

    // ---------------------------------------------------------------
    private function seedLabTests(): void
    {
        $records = MedicalRecord::with('patient')->get();
        $testNames = ['Full Blood Count (FBC)', 'Blood Glucose (Fasting)', 'Lipid Panel', 'Renal Function Test (RFT)', 'Urine FEME', 'Dengue NS1'];
        $typeFor = fn ($name) => str_contains($name, 'Urine') ? 'Urine Test' : (str_contains($name, 'Dengue') ? 'Other' : 'Blood Test');
        $nurse = User::role('Nurse')->first();

        $count = 0;
        foreach ($records as $i => $record) {
            if ($i % 2 === 1) continue;
            if ($count >= 22) break;

            $testName = $testNames[$i % count($testNames)];
            $labTest = LabTest::firstOrCreate(
                ['patient_id' => $record->patient_id, 'medical_record_id' => $record->id, 'test_name' => $testName],
                [
                    'requested_by'   => $record->user_id,
                    'test_type'      => $typeFor($testName),
                    'clinical_notes' => 'Requested as part of routine work-up for ' . $record->diagnosis,
                    'requested_date' => $record->visit_date,
                    'status'         => 'Pending',
                ]
            );
            if (! $labTest->wasRecentlyCreated) continue;

            foreach (LabTest::getDefaultParameters($testName) as $param) {
                LabTestResult::create([
                    'lab_test_id'     => $labTest->id,
                    'parameter'       => $param['parameter'],
                    'value'           => '',
                    'unit'            => $param['unit'],
                    'reference_range' => $param['reference_range'],
                    'status'          => 'Normal',
                ]);
            }

            // Complete ~60% of them, with plausible normal-range values, so the
            // "Lab Result Ready" notification and Analytics have real completed data
            if ($i % 5 !== 4) {
                foreach ($labTest->results as $result) {
                    $result->update(['value' => $this->plausibleLabValue($result), 'status' => 'Normal']);
                }
                $labTest->update([
                    'status'         => 'Completed',
                    'processed_by'   => $nurse->id ?? $record->user_id,
                    'completed_date' => $record->visit_date,
                ]);
            }

            $count++;
        }
    }

    private function plausibleLabValue(LabTestResult $result): string
    {
        // Pick the lower bound of the reference range where numeric, else echo the range text itself
        if (preg_match('/(-?\d+(\.\d+)?)/', $result->reference_range, $m)) {
            return $m[1];
        }
        return str_starts_with($result->reference_range, '<') || str_starts_with($result->reference_range, '>')
            ? 'Normal'
            : $result->reference_range;
    }

    // ---------------------------------------------------------------
    private function seedBilling(): void
    {
        $completed = Appointment::where('status', 'Completed')->get();
        $receptionist = User::role('Receptionist')->first() ?? User::role('Admin')->first();
        $methods = ['Cash', 'Card', 'Online'];
        $seq = $this->nextSeq(Bill::pluck('bill_number'), 'BILL');

        $count = 0;
        foreach ($completed as $i => $appt) {
            if ($count >= 22) break;

            $billNumber = 'BILL' . str_pad($seq, 5, '0', STR_PAD_LEFT);
            $consultFee = 50;
            $medFee = 20 + ($i % 5) * 10;
            $subtotal = $consultFee + $medFee;
            $tax = round($subtotal * 0.06, 2);
            $grandTotal = $subtotal + $tax;

            $bill = Bill::firstOrCreate(
                ['patient_id' => $appt->patient_id, 'appointment_id' => $appt->id],
                [
                    'bill_number'   => $billNumber,
                    'user_id'       => $receptionist->id,
                    'total_amount'  => $subtotal,
                    'discount'      => 0,
                    'tax'           => $tax,
                    'grand_total'   => $grandTotal,
                    'payment_method' => $methods[$i % 3],
                    'status'        => 'Unpaid',
                ]
            );
            if (! $bill->wasRecentlyCreated) continue;
            $seq++;

            // created_at isn't mass-assignable — backdate it directly so Analytics'
            // revenue trend (which groups bills by created_at) spreads across 6 months.
            $bill->timestamps = false;
            $bill->created_at = Carbon::parse($appt->appointment_date);
            $bill->updated_at = Carbon::parse($appt->appointment_date);
            $bill->save();

            BillItem::create(['bill_id' => $bill->id, 'description' => 'Consultation', 'type' => 'Consultation', 'quantity' => 1, 'unit_price' => $consultFee, 'subtotal' => $consultFee]);
            BillItem::create(['bill_id' => $bill->id, 'description' => 'Medicine & Procedure Fee', 'type' => 'Other', 'quantity' => 1, 'unit_price' => $medFee, 'subtotal' => $medFee]);

            // Distribute payment states: ~45% Paid, ~20% partially paid (still Unpaid),
            // ~10% Cancelled, rest fully outstanding.
            $mod = $i % 10;
            if ($mod < 4) {
                Payment::create(['bill_id' => $bill->id, 'amount_paid' => $grandTotal, 'payment_method' => $methods[$i % 3], 'paid_at' => Carbon::parse($appt->appointment_date)->addHours(2), 'reference_number' => 'REF' . (10000 + $i)]);
                $bill->update(['status' => 'Paid']);
            } elseif ($mod < 6) {
                Payment::create(['bill_id' => $bill->id, 'amount_paid' => round($grandTotal * 0.5, 2), 'payment_method' => $methods[$i % 3], 'paid_at' => Carbon::parse($appt->appointment_date)->addHours(2), 'reference_number' => 'REF' . (10000 + $i)]);
                // stays Unpaid — partially paid, outstanding balance remains
            } elseif ($mod == 6) {
                $bill->update(['status' => 'Cancelled']);
            }
            // else: left fully Unpaid, no payment

            $count++;
        }
    }

    // ---------------------------------------------------------------
    private function seedAttendance(): void
    {
        $workdayOffsets = [];
        for ($d = 1; $d <= 18 && count($workdayOffsets) < 10; $d++) {
            $date = now()->subDays($d);
            if (! $date->isWeekend()) $workdayOffsets[] = -$d;
        }

        foreach (array_values($this->employees) as $ei => $employee) {
            foreach ($workdayOffsets as $di => $offset) {
                $roll = ($ei + $di) % 10;
                $date = now()->addDays($offset)->format('Y-m-d');

                if ($roll < 7) {
                    $status = 'Present'; $clockIn = '08:25:00'; $clockOut = '17:30:00';
                } elseif ($roll < 8) {
                    $status = 'Late'; $clockIn = '09:15:00'; $clockOut = '17:30:00';
                } elseif ($roll < 9) {
                    $status = 'Absent'; $clockIn = null; $clockOut = null;
                } else {
                    $status = 'Leave'; $clockIn = null; $clockOut = null;
                }

                Attendance::firstOrCreate(
                    ['employee_id' => $employee->id, 'date' => $date],
                    ['clock_in' => $clockIn, 'clock_out' => $clockOut, 'status' => $status]
                );
            }
        }
    }

    // ---------------------------------------------------------------
    private function seedShifts(): void
    {
        // DB enum only supports Morning/Afternoon/Night (no "Off" row is stored —
        // a day with no shift is simply the absence of a row, matching the app's
        // own behaviour when the shift-grid dropdown is left blank).
        $types = ['Morning', 'Afternoon', 'Night'];
        $times = ['Morning' => ['08:00', '16:00'], 'Afternoon' => ['14:00', '22:00'], 'Night' => ['22:00', '06:00']];

        foreach (array_values($this->employees) as $ei => $employee) {
            for ($d = 0; $d < 14; $d++) {
                if (($ei + $d) % 4 === 3) continue; // every 4th day: no shift assigned (day off)

                $date = now()->addDays($d)->format('Y-m-d');
                $type = $types[($ei + $d) % 3];

                Shift::firstOrCreate(
                    ['employee_id' => $employee->id, 'shift_date' => $date],
                    ['shift_type' => $type, 'start_time' => $times[$type][0], 'end_time' => $times[$type][1]]
                );
            }
        }
    }

    // ---------------------------------------------------------------
    private function seedPayroll(): void
    {
        $months = [
            ['month' => (int) now()->subMonthNoOverflow()->format('n'), 'year' => (int) now()->subMonthNoOverflow()->format('Y'), 'status' => 'Paid'],
            ['month' => (int) now()->format('n'), 'year' => (int) now()->format('Y'), 'status' => 'Pending'],
        ];

        foreach (array_values($this->employees) as $ei => $employee) {
            foreach ($months as $mi => $m) {
                $overtime = ($ei % 3 === 0) ? 150 : 0;
                $absences = Attendance::where('employee_id', $employee->id)
                    ->whereMonth('date', $m['month'])->whereYear('date', $m['year'])
                    ->where('status', 'Absent')->count();
                $deduction = round($employee->basic_salary / 26 * $absences, 2);
                $net = max(0, $employee->basic_salary + $overtime - $deduction);

                Payroll::firstOrCreate(
                    ['employee_id' => $employee->id, 'month' => $m['month'], 'year' => $m['year']],
                    [
                        'basic_salary' => $employee->basic_salary,
                        'overtime_pay' => $overtime,
                        'deductions'   => $deduction,
                        'net_salary'   => $net,
                        'status'       => $m['status'],
                    ]
                );
            }
        }
    }

    // ---------------------------------------------------------------
    private function seedNotifications(): void
    {
        $admin = User::role('Admin')->first();
        $receptionist = User::role('Receptionist')->first();
        $pharmacistUsers = User::permission('view inventory')->get();
        $doctor = $this->doctors[0] ?? User::role('Doctor')->first();
        $lowStockMedicine = Medicine::whereColumn('stock_quantity', '<=', 'reorder_level')->first();
        $outstandingBill = Bill::where('status', 'Unpaid')->latest()->first();
        $completedLabTest = LabTest::where('status', 'Completed')->latest()->first();
        $recentAppointment = Appointment::whereIn('status', ['Confirmed', 'Pending'])->latest('appointment_date')->first();

        $examples = [];

        if ($lowStockMedicine) {
            foreach ($pharmacistUsers as $u) {
                $examples[] = [$u->id, 'Low Stock Alert', "{$lowStockMedicine->name} ({$lowStockMedicine->medicine_code}) has reached low stock: {$lowStockMedicine->stock_quantity} {$lowStockMedicine->unit}(s) left (reorder level: {$lowStockMedicine->reorder_level}).", 'Inventory', 1];
            }
        }
        if ($outstandingBill && $admin) {
            $examples[] = [$admin->id, 'Outstanding Payment', "Bill {$outstandingBill->bill_number} for {$outstandingBill->patient->full_name} is outstanding: RM " . number_format($outstandingBill->grand_total, 2) . '.', 'Billing', 2];
        }
        if ($outstandingBill && $receptionist) {
            $examples[] = [$receptionist->id, 'Outstanding Payment', "Bill {$outstandingBill->bill_number} for {$outstandingBill->patient->full_name} is outstanding: RM " . number_format($outstandingBill->grand_total, 2) . '.', 'Billing', 2];
        }
        if ($completedLabTest && $completedLabTest->requested_by) {
            $examples[] = [$completedLabTest->requested_by, 'Lab Result Ready', "{$completedLabTest->test_name} results for {$completedLabTest->patient->full_name} are ready.", 'System', 1];
        }
        if ($recentAppointment) {
            $examples[] = [$recentAppointment->user_id, 'New Appointment', "Appointment with {$recentAppointment->patient->full_name} scheduled on " . Carbon::parse($recentAppointment->appointment_date)->format('d M Y') . ' at ' . Carbon::parse($recentAppointment->appointment_time)->format('h:i A') . '.', 'Appointment', 0];
        }

        foreach ($examples as [$userId, $title, $message, $type, $daysAgo]) {
            $notification = Notification::firstOrCreate(
                ['user_id' => $userId, 'title' => $title, 'message' => $message],
                ['type' => $type, 'is_read' => false]
            );
            if ($notification->wasRecentlyCreated && $daysAgo > 0) {
                // created_at isn't mass-assignable — backdate the older examples
                // slightly so they don't all look like they fired in the same instant.
                $notification->timestamps = false;
                $notification->created_at = now()->subDays($daysAgo);
                $notification->updated_at = now()->subDays($daysAgo);
                $notification->save();
            }
        }
    }
}
