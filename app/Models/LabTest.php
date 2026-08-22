<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabTest extends Model
{
    protected $fillable = [
        'patient_id', 'medical_record_id', 'requested_by', 'processed_by',
        'test_type', 'test_name', 'clinical_notes', 'status',
        'requested_date', 'completed_date',
    ];

public function patient()
{
    return $this->belongsTo(Patient::class)->withDefault([
        'full_name' => 'Deleted Patient'
    ]);
}

    public function medicalRecord()
    {
        return $this->belongsTo(MedicalRecord::class);
    }

    public function requestedBy()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function results()
    {
        return $this->hasMany(LabTestResult::class);
    }

    // Predefined test panels
    public static function getTestPanels()
    {
        return [
            'Blood Test' => [
                'Full Blood Count (FBC)',
                'Blood Glucose (Fasting)',
                'Blood Glucose (Random)',
                'HbA1c',
                'Lipid Panel',
                'Liver Function Test (LFT)',
                'Renal Function Test (RFT)',
                'Thyroid Function Test (TFT)',
                'Blood Culture',
                'PT/APTT (Clotting)',
            ],
            'Urine Test' => [
                'Urine FEME',
                'Urine Culture & Sensitivity',
                'Urine Pregnancy Test (UPT)',
                'Urine Protein',
                'Urine Creatinine',
            ],
            'X-Ray' => [
                'Chest X-Ray',
                'Abdominal X-Ray',
                'Bone X-Ray',
            ],
            'ECG' => [
                'Standard 12-Lead ECG',
                'Holter Monitor',
            ],
            'Other' => [
                'COVID-19 RTK',
                'COVID-19 PCR',
                'Dengue NS1',
                'Rapid Strep Test',
            ],
        ];
    }

    // Default parameters per test
public static function getDefaultParameters($testName)
{
    $parameters = [
        // ==================== BLOOD TESTS ====================
        'Full Blood Count (FBC)' => [
            ['parameter' => 'Hemoglobin (Hb)',        'unit' => 'g/dL',      'reference_range' => '12.0 - 16.0'],
            ['parameter' => 'White Blood Cell (WBC)', 'unit' => 'x10³/µL',   'reference_range' => '4.0 - 11.0'],
            ['parameter' => 'Platelet',               'unit' => 'x10³/µL',   'reference_range' => '150 - 400'],
            ['parameter' => 'Red Blood Cell (RBC)',   'unit' => 'x10⁶/µL',   'reference_range' => '4.2 - 5.4'],
            ['parameter' => 'Hematocrit (HCT)',       'unit' => '%',          'reference_range' => '36 - 46'],
            ['parameter' => 'MCV',                    'unit' => 'fL',         'reference_range' => '80 - 100'],
            ['parameter' => 'MCH',                    'unit' => 'pg',         'reference_range' => '27 - 33'],
            ['parameter' => 'MCHC',                   'unit' => 'g/dL',       'reference_range' => '32 - 36'],
            ['parameter' => 'Neutrophils',            'unit' => '%',          'reference_range' => '50 - 70'],
            ['parameter' => 'Lymphocytes',            'unit' => '%',          'reference_range' => '20 - 40'],
            ['parameter' => 'Monocytes',              'unit' => '%',          'reference_range' => '2 - 8'],
            ['parameter' => 'Eosinophils',            'unit' => '%',          'reference_range' => '1 - 4'],
            ['parameter' => 'Basophils',              'unit' => '%',          'reference_range' => '0 - 1'],
        ],

        'Blood Glucose (Fasting)' => [
            ['parameter' => 'Fasting Blood Glucose',  'unit' => 'mmol/L',    'reference_range' => '3.9 - 6.1'],
        ],

        'Blood Glucose (Random)' => [
            ['parameter' => 'Random Blood Glucose',   'unit' => 'mmol/L',    'reference_range' => '< 7.8'],
        ],

        'HbA1c' => [
            ['parameter' => 'HbA1c',                  'unit' => '%',          'reference_range' => '< 5.7'],
            ['parameter' => 'Estimated Average Glucose', 'unit' => 'mmol/L', 'reference_range' => '< 7.0'],
        ],

        'Lipid Panel' => [
            ['parameter' => 'Total Cholesterol',      'unit' => 'mmol/L',    'reference_range' => '< 5.2'],
            ['parameter' => 'LDL Cholesterol',        'unit' => 'mmol/L',    'reference_range' => '< 3.4'],
            ['parameter' => 'HDL Cholesterol',        'unit' => 'mmol/L',    'reference_range' => '> 1.0'],
            ['parameter' => 'Triglycerides',          'unit' => 'mmol/L',    'reference_range' => '< 1.7'],
            ['parameter' => 'Total/HDL Ratio',        'unit' => '',           'reference_range' => '< 5.0'],
        ],

        'Liver Function Test (LFT)' => [
            ['parameter' => 'Total Bilirubin',        'unit' => 'µmol/L',    'reference_range' => '3 - 21'],
            ['parameter' => 'Direct Bilirubin',       'unit' => 'µmol/L',    'reference_range' => '0 - 5'],
            ['parameter' => 'ALT (SGPT)',              'unit' => 'U/L',        'reference_range' => '7 - 56'],
            ['parameter' => 'AST (SGOT)',              'unit' => 'U/L',        'reference_range' => '10 - 40'],
            ['parameter' => 'ALP',                    'unit' => 'U/L',        'reference_range' => '44 - 147'],
            ['parameter' => 'GGT',                    'unit' => 'U/L',        'reference_range' => '8 - 61'],
            ['parameter' => 'Total Protein',          'unit' => 'g/L',        'reference_range' => '60 - 83'],
            ['parameter' => 'Albumin',                'unit' => 'g/L',        'reference_range' => '35 - 52'],
            ['parameter' => 'Globulin',               'unit' => 'g/L',        'reference_range' => '20 - 36'],
        ],

        'Renal Function Test (RFT)' => [
            ['parameter' => 'Urea',                   'unit' => 'mmol/L',    'reference_range' => '2.5 - 7.5'],
            ['parameter' => 'Creatinine',             'unit' => 'µmol/L',    'reference_range' => '53 - 115'],
            ['parameter' => 'eGFR',                   'unit' => 'mL/min',    'reference_range' => '> 60'],
            ['parameter' => 'Sodium (Na)',             'unit' => 'mmol/L',    'reference_range' => '136 - 145'],
            ['parameter' => 'Potassium (K)',           'unit' => 'mmol/L',    'reference_range' => '3.5 - 5.1'],
            ['parameter' => 'Chloride (Cl)',           'unit' => 'mmol/L',    'reference_range' => '98 - 107'],
            ['parameter' => 'Bicarbonate (HCO3)',      'unit' => 'mmol/L',    'reference_range' => '22 - 29'],
            ['parameter' => 'Uric Acid',               'unit' => 'µmol/L',   'reference_range' => '200 - 420'],
        ],

        'Thyroid Function Test (TFT)' => [
            ['parameter' => 'TSH',                    'unit' => 'mIU/L',     'reference_range' => '0.4 - 4.0'],
            ['parameter' => 'Free T4 (FT4)',           'unit' => 'pmol/L',    'reference_range' => '9.0 - 25.0'],
            ['parameter' => 'Free T3 (FT3)',           'unit' => 'pmol/L',    'reference_range' => '3.5 - 7.8'],
        ],

        'Blood Culture' => [
            ['parameter' => 'Organism',               'unit' => '',           'reference_range' => 'No Growth'],
            ['parameter' => 'Sensitivity',            'unit' => '',           'reference_range' => '-'],
            ['parameter' => 'Incubation Period',      'unit' => 'days',       'reference_range' => '5'],
        ],

        'PT/APTT (Clotting)' => [
            ['parameter' => 'Prothrombin Time (PT)',  'unit' => 'seconds',    'reference_range' => '11 - 14'],
            ['parameter' => 'INR',                    'unit' => '',           'reference_range' => '0.9 - 1.1'],
            ['parameter' => 'APTT',                   'unit' => 'seconds',    'reference_range' => '25 - 38'],
            ['parameter' => 'APTT Ratio',             'unit' => '',           'reference_range' => '0.8 - 1.2'],
        ],

        // ==================== URINE TESTS ====================
        'Urine FEME' => [
            ['parameter' => 'Colour',                 'unit' => '',           'reference_range' => 'Yellow'],
            ['parameter' => 'Appearance',             'unit' => '',           'reference_range' => 'Clear'],
            ['parameter' => 'pH',                     'unit' => '',           'reference_range' => '4.5 - 8.0'],
            ['parameter' => 'Specific Gravity',       'unit' => '',           'reference_range' => '1.005 - 1.030'],
            ['parameter' => 'Protein',                'unit' => '',           'reference_range' => 'Negative'],
            ['parameter' => 'Glucose',                'unit' => '',           'reference_range' => 'Negative'],
            ['parameter' => 'Ketones',                'unit' => '',           'reference_range' => 'Negative'],
            ['parameter' => 'Blood',                  'unit' => '',           'reference_range' => 'Negative'],
            ['parameter' => 'Nitrite',                'unit' => '',           'reference_range' => 'Negative'],
            ['parameter' => 'Leukocyte Esterase',     'unit' => '',           'reference_range' => 'Negative'],
            ['parameter' => 'Bilirubin',              'unit' => '',           'reference_range' => 'Negative'],
            ['parameter' => 'Urobilinogen',           'unit' => '',           'reference_range' => 'Normal'],
            ['parameter' => 'WBC (Microscopy)',       'unit' => '/HPF',       'reference_range' => '0 - 5'],
            ['parameter' => 'RBC (Microscopy)',       'unit' => '/HPF',       'reference_range' => '0 - 2'],
            ['parameter' => 'Epithelial Cells',       'unit' => '/HPF',       'reference_range' => '< 5'],
            ['parameter' => 'Casts',                  'unit' => '/LPF',       'reference_range' => 'None'],
            ['parameter' => 'Crystals',               'unit' => '',           'reference_range' => 'None'],
            ['parameter' => 'Bacteria',               'unit' => '',           'reference_range' => 'None'],
        ],

        'Urine Culture & Sensitivity' => [
            ['parameter' => 'Colony Count',           'unit' => 'CFU/mL',    'reference_range' => '< 10,000'],
            ['parameter' => 'Organism',               'unit' => '',           'reference_range' => 'No Growth'],
            ['parameter' => 'Ampicillin',             'unit' => '',           'reference_range' => 'Sensitive'],
            ['parameter' => 'Trimethoprim',           'unit' => '',           'reference_range' => 'Sensitive'],
            ['parameter' => 'Nitrofurantoin',         'unit' => '',           'reference_range' => 'Sensitive'],
            ['parameter' => 'Ciprofloxacin',         'unit' => '',           'reference_range' => 'Sensitive'],
        ],

        'Urine Pregnancy Test (UPT)' => [
            ['parameter' => 'hCG',                    'unit' => '',           'reference_range' => 'Negative'],
        ],

        'Urine Protein' => [
            ['parameter' => 'Urine Protein',          'unit' => 'mg/dL',     'reference_range' => '< 14'],
            ['parameter' => 'Urine Creatinine',       'unit' => 'mmol/L',    'reference_range' => '4.4 - 17.7'],
            ['parameter' => 'Protein/Creatinine Ratio', 'unit' => 'mg/mmol', 'reference_range' => '< 15'],
        ],

        'Urine Creatinine' => [
            ['parameter' => 'Urine Creatinine',       'unit' => 'mmol/L',    'reference_range' => '4.4 - 17.7'],
        ],

        // ==================== X-RAY ====================
        'Chest X-Ray' => [
            ['parameter' => 'Heart Size',             'unit' => '',           'reference_range' => 'Normal'],
            ['parameter' => 'Lung Fields',            'unit' => '',           'reference_range' => 'Clear'],
            ['parameter' => 'Costophrenic Angles',    'unit' => '',           'reference_range' => 'Sharp'],
            ['parameter' => 'Mediastinum',            'unit' => '',           'reference_range' => 'Normal'],
            ['parameter' => 'Bony Structures',        'unit' => '',           'reference_range' => 'Normal'],
            ['parameter' => 'Impression',             'unit' => '',           'reference_range' => 'Normal CXR'],
        ],

        'Abdominal X-Ray' => [
            ['parameter' => 'Bowel Gas Pattern',      'unit' => '',           'reference_range' => 'Normal'],
            ['parameter' => 'Calcifications',         'unit' => '',           'reference_range' => 'None'],
            ['parameter' => 'Soft Tissue',            'unit' => '',           'reference_range' => 'Normal'],
            ['parameter' => 'Impression',             'unit' => '',           'reference_range' => 'Normal'],
        ],

        'Bone X-Ray' => [
            ['parameter' => 'Bone Density',           'unit' => '',           'reference_range' => 'Normal'],
            ['parameter' => 'Joint Space',            'unit' => '',           'reference_range' => 'Normal'],
            ['parameter' => 'Fracture',               'unit' => '',           'reference_range' => 'None'],
            ['parameter' => 'Soft Tissue Swelling',   'unit' => '',           'reference_range' => 'None'],
            ['parameter' => 'Impression',             'unit' => '',           'reference_range' => 'Normal'],
        ],

        // ==================== ECG ====================
        'Standard 12-Lead ECG' => [
            ['parameter' => 'Heart Rate',             'unit' => 'bpm',        'reference_range' => '60 - 100'],
            ['parameter' => 'Rhythm',                 'unit' => '',           'reference_range' => 'Sinus Rhythm'],
            ['parameter' => 'PR Interval',            'unit' => 'ms',         'reference_range' => '120 - 200'],
            ['parameter' => 'QRS Duration',           'unit' => 'ms',         'reference_range' => '< 120'],
            ['parameter' => 'QT Interval',            'unit' => 'ms',         'reference_range' => '< 440'],
            ['parameter' => 'QTc',                    'unit' => 'ms',         'reference_range' => '< 440'],
            ['parameter' => 'Axis',                   'unit' => 'degrees',    'reference_range' => '-30 to +90'],
            ['parameter' => 'ST Changes',             'unit' => '',           'reference_range' => 'None'],
            ['parameter' => 'T Wave',                 'unit' => '',           'reference_range' => 'Normal'],
            ['parameter' => 'Impression',             'unit' => '',           'reference_range' => 'Normal ECG'],
        ],

        'Holter Monitor' => [
            ['parameter' => 'Average Heart Rate',     'unit' => 'bpm',        'reference_range' => '60 - 100'],
            ['parameter' => 'Min Heart Rate',         'unit' => 'bpm',        'reference_range' => '40 - 60'],
            ['parameter' => 'Max Heart Rate',         'unit' => 'bpm',        'reference_range' => '< 170'],
            ['parameter' => 'Arrhythmia Episodes',   'unit' => '',           'reference_range' => 'None'],
            ['parameter' => 'ST Changes',             'unit' => '',           'reference_range' => 'None'],
            ['parameter' => 'Impression',             'unit' => '',           'reference_range' => 'Normal'],
        ],

        // ==================== OTHER ====================
        'COVID-19 RTK' => [
            ['parameter' => 'SARS-CoV-2 Antigen',    'unit' => '',           'reference_range' => 'Negative'],
        ],

        'COVID-19 PCR' => [
            ['parameter' => 'SARS-CoV-2 RNA',        'unit' => '',           'reference_range' => 'Not Detected'],
            ['parameter' => 'Ct Value',               'unit' => '',           'reference_range' => '> 35 (Negative)'],
        ],

        'Dengue NS1' => [
            ['parameter' => 'Dengue NS1 Antigen',    'unit' => '',           'reference_range' => 'Negative'],
            ['parameter' => 'Dengue IgM',            'unit' => '',           'reference_range' => 'Negative'],
            ['parameter' => 'Dengue IgG',            'unit' => '',           'reference_range' => 'Negative'],
        ],

        'Rapid Strep Test' => [
            ['parameter' => 'Group A Streptococcus', 'unit' => '',           'reference_range' => 'Negative'],
        ],
    ];

    return $parameters[$testName] ?? [];
}
}