CREATE TABLE IF NOT EXISTS miaradi_site_settings (
  setting_key VARCHAR(100) NOT NULL,
  setting_value TEXT NOT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO miaradi_site_settings (setting_key, setting_value) VALUES
('agency_name', 'MIARADI-TRAVEL'),
('address', ''),
('city', 'Mahajanga'),
('country', 'Madagascar'),
('public_email', ''),
('quote_email', ''),
('phone', ''),
('whatsapp', ''),
('default_language', 'fr'),
('enabled_languages', '[\"fr\",\"en\"]'),
('facebook_url', ''),
('instagram_url', ''),
('linkedin_url', ''),
('footer_text', '© MIARADI-TRAVEL')
ON DUPLICATE KEY UPDATE setting_key = VALUES(setting_key);
