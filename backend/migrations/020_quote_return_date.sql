-- Add an optional return date to quote requests.
-- Existing requests remain valid and keep a NULL return date until updated.
ALTER TABLE miaradi_quote_requests
    ADD COLUMN desired_return_date DATE DEFAULT NULL AFTER desired_departure_date;
