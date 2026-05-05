-- ============================================================
-- AquaSense DZ — Migration: Switch OTP from Phone to Email
-- Run this SQL in phpMyAdmin on your existing database
-- BEFORE deploying the new api/index.php
-- ============================================================

USE aquasense_dz;

-- Step 1: Add email column to otp_tokens table
ALTER TABLE otp_tokens
    ADD COLUMN email VARCHAR(180) NULL AFTER phone,
    ADD INDEX idx_email_token (email, token);

-- Step 2: Remove the old phone index and make phone optional
ALTER TABLE otp_tokens
    DROP INDEX idx_phone_token,
    MODIFY COLUMN phone VARCHAR(20) NULL;

-- Done! The otp_tokens table now supports email-based OTP.
-- No changes needed to the users table (email column already exists).
