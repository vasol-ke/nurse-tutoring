<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Service catalog built from "U.S. Nursing Pathways, Exams & Credentials".
 * Safe to re-run: rows are matched on slug and updated, prices set in the
 * admin screen are kept.
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        foreach (self::catalog() as $c => $category) {
            $model = Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                ['name' => $category['name'], 'description' => $category['description'], 'sort_order' => $c],
            );

            foreach ($category['services'] as $s => [$code, $name, $description, $tier]) {
                Service::updateOrCreate(
                    ['slug' => Str::slug($code)],
                    [
                        'category_id' => $model->id,
                        'code' => $code,
                        'name' => $name,
                        'description' => $description,
                        'tier' => $tier,
                        'sort_order' => $s,
                    ],
                );
            }
        }
    }

    /** @return array<int, array{name: string, description: string, services: array<int, array{0: string, 1: string, 2: string, 3: string}>}> */
    public static function catalog(): array
    {
        return [
            [
                'name' => 'Entrance and prerequisite exams',
                'description' => 'Get ready for the tests that open the door to nursing and vocational programs.',
                'services' => [
                    ['GED', 'General Educational Development', 'High school equivalency prerequisite for entry-level programs.', 'foundation'],
                    ['TABE', 'Test of Adult Basic Education', 'Basic skills entrance assessment for vocational programs.', 'foundation'],
                    ['ATI TEAS', 'Test of Essential Academic Skills', 'Standardized nursing school entrance exam.', 'foundation'],
                    ['HESI A2', 'HESI Admission Assessment', 'Health Education Systems, Inc. nursing school entrance exam.', 'foundation'],
                    ['NLN PAX', 'NLN Pre-Admission Examination', 'National League for Nursing standardized nursing entrance test.', 'foundation'],
                ],
            ],
            [
                'name' => 'Nurse aide and allied health',
                'description' => 'Support for entry-level certificates and state competency exams.',
                'services' => [
                    ['CNA', 'Certified Nursing Assistant', 'Entry-level nursing aide certificate.', 'foundation'],
                    ['NNAAP', 'National Nurse Aide Assessment Program', 'State competency exam for CNA certification.', 'foundation'],
                    ['CMA / CCMA', 'Certified Medical Assistant / Certified Clinical Medical Assistant', 'Outpatient clinical support credential.', 'foundation'],
                    ['PCT / CPCT', 'Patient Care Technician / Certified Patient Care Technician', 'Acute-care hospital support credential.', 'foundation'],
                    ['HHA', 'Home Health Aide', 'Certified in-home personal and basic clinical care provider.', 'foundation'],
                ],
            ],
            [
                'name' => 'Licensure and NCLEX',
                'description' => 'Practical and registered nurse licensure, NCLEX and end-of-program predictor exams.',
                'services' => [
                    ['LPN / LVN', 'Licensed Practical / Vocational Nurse', 'Vocational nursing diploma coursework.', 'licensure'],
                    ['NCLEX-PN', 'NCLEX for Practical Nurses', 'National LPN/LVN licensure exam.', 'licensure'],
                    ['NCLEX-RN', 'NCLEX for Registered Nurses', 'National RN licensing exam.', 'licensure'],
                    ['HESI Exit (E2)', 'HESI Exit Exam', 'Comprehensive nursing program exit exam predicting NCLEX readiness.', 'licensure'],
                    ['ATI Comprehensive', 'ATI RN Comprehensive Predictor', 'End-of-program NCLEX-RN readiness assessment.', 'licensure'],
                ],
            ],
            [
                'name' => 'Degree and bridge programs',
                'description' => 'Course support from associate degree through master\'s and doctoral programs.',
                'services' => [
                    ['ADN', 'Associate Degree in Nursing', '2-year pre-licensure Registered Nurse degree.', 'licensure'],
                    ['BSN', 'Bachelor of Science in Nursing', '4-year pre-licensure Registered Nurse degree.', 'licensure'],
                    ['ABSN', 'Accelerated BSN', 'Fast-track second-degree BSN program.', 'licensure'],
                    ['LPN-to-RN', 'LPN-to-RN Bridge Program', 'Accelerated ADN or BSN pathway for licensed practical nurses.', 'licensure'],
                    ['RN-to-BSN', 'RN-to-BSN Bridge Program', 'Post-licensure bachelor\'s completion for ADN-prepared RNs.', 'licensure'],
                    ['MSN', 'Master of Science in Nursing', 'Graduate nursing degree for leadership, education, or APRN prep.', 'advanced'],
                    ['RN-to-MSN', 'RN-to-MSN Bridge Program', 'Direct pathway from ADN/diploma RN to a Master of Science in Nursing.', 'advanced'],
                    ['Direct-Entry MSN', 'Direct-Entry Master of Science in Nursing', 'Graduate entry pathway for non-nursing bachelor\'s holders.', 'advanced'],
                    ['CNL', 'Clinical Nurse Leader', 'Master\'s-educated nurse coordinating care outcomes at the microsystem level.', 'advanced'],
                    ['DNP', 'Doctor of Nursing Practice', 'Terminal clinical practice doctorate in nursing.', 'doctoral'],
                    ['BSN-to-DNP', 'BSN-to-DNP Pathway', 'Integrated doctoral track advancing BSN-prepared RNs directly to DNP practice.', 'doctoral'],
                    ['PhD in Nursing', 'Doctor of Philosophy in Nursing', 'Terminal academic and clinical research doctorate.', 'doctoral'],
                ],
            ],
            [
                'name' => 'Advanced practice (APRN)',
                'description' => 'Nurse practitioner, midwifery, clinical specialist and anesthesia tracks and boards.',
                'services' => [
                    ['NP', 'Nurse Practitioner', 'Advanced practice tracks including FNP, PMHNP, AGNP, PNP, and WHNP.', 'advanced'],
                    ['FNP', 'Family Nurse Practitioner', 'Primary care APRN credential serving patients across the lifespan.', 'advanced'],
                    ['PMHNP', 'Psychiatric-Mental Health Nurse Practitioner', 'APRN specialist in psychiatric diagnosis and therapy.', 'advanced'],
                    ['AGACNP / AGPCNP', 'Adult-Gerontology Acute / Primary Care NP', 'APRN adult and geriatric care credentials.', 'advanced'],
                    ['PNP-PC / PNP-AC', 'Pediatric Nurse Practitioner (Primary / Acute Care)', 'APRN specialist in pediatric healthcare.', 'advanced'],
                    ['NNP', 'Neonatal Nurse Practitioner', 'APRN specialist managing critically ill and premature newborns.', 'advanced'],
                    ['WHNP', 'Women\'s Health Nurse Practitioner', 'APRN specialist in gynecological, reproductive, and prenatal care.', 'advanced'],
                    ['CNM', 'Certified Nurse-Midwife', 'Advanced practice gynecological and obstetric care provider.', 'advanced'],
                    ['CNS', 'Clinical Nurse Specialist', 'Advanced practice expert clinical consultant and systems leader.', 'advanced'],
                    ['CRNA', 'Certified Registered Nurse Anesthetist', 'Doctoral-level perioperative anesthesia specialist.', 'advanced'],
                ],
            ],
            [
                'name' => 'Specialty and life support certifications',
                'description' => 'Resuscitation courses and specialty board certifications for practicing nurses.',
                'services' => [
                    ['BLS', 'Basic Life Support', 'Foundational CPR and emergency airway certification for healthcare providers.', 'licensure'],
                    ['ACLS', 'Advanced Cardiovascular Life Support', 'Emergency cardiac arrest and arrhythmia management certification.', 'licensure'],
                    ['PALS', 'Pediatric Advanced Life Support', 'Emergency pediatric assessment and resuscitation certification.', 'licensure'],
                    ['NRP', 'Neonatal Resuscitation Program', 'Evidence-based newborn resuscitation certification.', 'licensure'],
                    ['TNCC', 'Trauma Nursing Core Course', 'Standardized emergency trauma assessment and intervention course.', 'licensure'],
                    ['CCRN', 'Critical Care Registered Nurse', 'Specialty board certification for ICU and acute-care nurses.', 'advanced'],
                    ['CEN', 'Certified Emergency Nurse', 'Specialty board certification for emergency and trauma nursing.', 'advanced'],
                    ['CNOR', 'Certified Perioperative Nurse', 'Specialty board certification for operating room nurses.', 'advanced'],
                    ['OCN', 'Oncology Certified Nurse', 'Specialty board certification for adult oncology nursing care.', 'advanced'],
                    ['CMSRN / MEDSURG-BC', 'Certified Medical-Surgical Registered Nurse', 'Board certification for adult medical-surgical nursing.', 'advanced'],
                    ['RNC-OB / RNC-NIC', 'Registered Nurse Certified (Inpatient Obstetric / Neonatal Intensive Care)', 'Perinatal certifications.', 'advanced'],
                    ['CNE', 'Certified Nurse Educator', 'NLN board certification for academic nursing faculty.', 'advanced'],
                    ['NE-BC / CENP', 'Nurse Executive Board Certified / Certified in Executive Nursing Practice', 'Nursing leadership credentials.', 'advanced'],
                ],
            ],
        ];
    }
}
