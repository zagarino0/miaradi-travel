-- Store the phone / WhatsApp number attached to new quote requests.
-- Existing records receive an empty string and remain visible in the administration panel.
ALTER TABLE miaradi_quote_requests
    ADD COLUMN phone VARCHAR(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' AFTER email;
