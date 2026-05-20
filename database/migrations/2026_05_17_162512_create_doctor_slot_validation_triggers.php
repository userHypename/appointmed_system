<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Drop existing triggers if they exist
        DB::unprepared('DROP TRIGGER IF EXISTS trg_prevent_overlapping_slots');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_prevent_past_slots');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_validate_slot_duration');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_prevent_slot_with_bookings');
        
        // ── TRIGGER 1: Prevent overlapping time slots for the same doctor on same date ──
        DB::unprepared("
            CREATE TRIGGER trg_prevent_overlapping_slots
            BEFORE INSERT ON availabilities
            FOR EACH ROW
            BEGIN
                DECLARE overlap_count INT;
                
                SELECT COUNT(*) INTO overlap_count
                FROM availabilities
                WHERE doctor_id = NEW.doctor_id
                  AND available_date = NEW.available_date
                  AND (
                      (start_time < NEW.end_time AND end_time > NEW.start_time)
                  );
                
                IF overlap_count > 0 THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'SLOT_OVERLAP_ERROR';
                END IF;
            END
        ");
        
        // ── TRIGGER 2: Prevent creating slots in the past ──
        DB::unprepared("
            CREATE TRIGGER trg_prevent_past_slots
            BEFORE INSERT ON availabilities
            FOR EACH ROW
            BEGIN
                IF NEW.available_date < CURDATE() THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'PAST_SLOT_ERROR';
                END IF;
            END
        ");
        
        // ── TRIGGER 3: Validate slot duration (minimum 15 minutes, maximum 8 hours) ──
        DB::unprepared("
            CREATE TRIGGER trg_validate_slot_duration
            BEFORE INSERT ON availabilities
            FOR EACH ROW
            BEGIN
                DECLARE duration_minutes INT;
                
                SET duration_minutes = TIMESTAMPDIFF(MINUTE, NEW.start_time, NEW.end_time);
                
                IF duration_minutes < 15 THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'DURATION_TOO_SHORT_ERROR';
                END IF;
                
                IF duration_minutes > 480 THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'DURATION_TOO_LONG_ERROR';
                END IF;
            END
        ");
        
        // ── TRIGGER 4: Prevent deleting/updating slots that have existing bookings ──
        DB::unprepared("
            CREATE TRIGGER trg_prevent_slot_with_bookings
            BEFORE DELETE ON availabilities
            FOR EACH ROW
            BEGIN
                DECLARE booking_count INT;
                
                SELECT COUNT(*) INTO booking_count
                FROM appointments
                WHERE doctor_id = OLD.doctor_id
                  AND appointment_date = OLD.available_date
                  AND appointment_time = OLD.start_time
                  AND status != 'cancelled';
                
                IF booking_count > 0 THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'SLOT_HAS_BOOKINGS_ERROR';
                END IF;
            END
        ");
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_prevent_overlapping_slots');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_prevent_past_slots');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_validate_slot_duration');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_prevent_slot_with_bookings');
    }
};