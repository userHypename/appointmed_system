<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop old views that reference non-existent columns
        DB::statement('DROP VIEW IF EXISTS vw_appointment_summary');
        DB::statement('DROP VIEW IF EXISTS vw_doctor_performance');
        DB::statement('DROP VIEW IF EXISTS vw_patient_visit_history');

        // ── VIEW 1: Appointment Summary View (Updated for normalized structure) ──
        // Uses user_contacts for contact info since patient.contact_number no longer exists
        DB::statement("
            CREATE VIEW vw_appointment_summary AS
            SELECT
                a.id                                        AS appointment_id,
                a.appointment_date,
                a.appointment_time,
                a.status,
                a.notes,
                a.created_at                               AS booked_at,

                -- Patient Info
                p.id                                       AS patient_id,
                CONCAT(p.first_name, ' ', p.last_name)     AS patient_name,
                p.gender                                   AS patient_gender,
                u_patient.id                               AS patient_age,
                uc_patient.contact_number                  AS patient_contact,

                -- Doctor Info
                d.id                                       AS doctor_id,
                CONCAT('Dr. ', d.first_name, ' ', d.last_name) AS doctor_name,
                d.specialty                                AS doctor_specialty
            FROM appointments a
            JOIN patients  p ON a.patient_id = p.id
            LEFT JOIN users u_patient ON p.user_id = u_patient.id
            LEFT JOIN user_contacts uc_patient ON u_patient.id = uc_patient.user_id
            JOIN doctors   d ON a.doctor_id  = d.id
        ");

        // ── VIEW 2: Doctor Performance View (No changes needed) ──
        DB::statement("
            CREATE VIEW vw_doctor_performance AS
            SELECT
                d.id                                            AS doctor_id,
                CONCAT('Dr. ', d.first_name, ' ', d.last_name) AS doctor_name,
                d.specialty,

                COUNT(a.id)                                     AS total_appointments,
                SUM(CASE WHEN a.status = 'completed'   THEN 1 ELSE 0 END) AS completed,
                SUM(CASE WHEN a.status = 'pending'     THEN 1 ELSE 0 END) AS pending,
                SUM(CASE WHEN a.status = 'confirmed'   THEN 1 ELSE 0 END) AS confirmed,
                SUM(CASE WHEN a.status = 'cancelled'   THEN 1 ELSE 0 END) AS cancelled,
                SUM(CASE WHEN a.status = 'rescheduled' THEN 1 ELSE 0 END) AS rescheduled,

                COUNT(DISTINCT a.patient_id)                    AS unique_patients
            FROM doctors d
            LEFT JOIN appointments a ON d.id = a.doctor_id
            GROUP BY d.id, d.first_name, d.last_name, d.specialty
        ");

        // ── VIEW 3: Patient Visit History View (Removed age dependency) ──
        DB::statement("
            CREATE VIEW vw_patient_visit_history AS
            SELECT
                p.id                                        AS patient_id,
                CONCAT(p.first_name, ' ', p.last_name)     AS patient_name,
                p.gender,
                0                                           AS patient_age,

                COUNT(a.id)                                 AS total_visits,
                SUM(CASE WHEN a.status = 'completed'   THEN 1 ELSE 0 END) AS completed_visits,
                SUM(CASE WHEN a.status = 'cancelled'   THEN 1 ELSE 0 END) AS cancelled_visits,
                SUM(CASE WHEN a.status = 'pending'     THEN 1 ELSE 0 END) AS pending_visits,

                MAX(a.appointment_date)                     AS last_visit_date,
                MIN(a.appointment_date)                     AS first_visit_date
            FROM patients p
            LEFT JOIN appointments a ON p.id = a.patient_id
            GROUP BY p.id, p.first_name, p.last_name, p.gender
        ");
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS vw_appointment_summary');
        DB::statement('DROP VIEW IF EXISTS vw_doctor_performance');
        DB::statement('DROP VIEW IF EXISTS vw_patient_visit_history');
    }
};
