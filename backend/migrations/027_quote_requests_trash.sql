-- Reversible quote-request trash: preserve records and allow restoration.
-- Apply once after confirming a current database backup.
ALTER TABLE miaradi_quote_requests
  ADD COLUMN deleted_at DATETIME NULL DEFAULT NULL,
  ADD KEY idx_quote_requests_deleted_at (deleted_at);
