-- MIARADI-TRAVEL: paramètres publics modifiables depuis l'administration.
-- À exécuter après sauvegarde et vérification de la base existante.
CREATE TABLE IF NOT EXISTS miaradi_site_settings (
  setting_key VARCHAR(100) NOT NULL,
  setting_value TEXT NOT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
