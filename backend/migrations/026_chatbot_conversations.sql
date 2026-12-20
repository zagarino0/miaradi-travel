CREATE TABLE IF NOT EXISTS miaradi_chatbot_conversations (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  channel ENUM('web','whatsapp') NOT NULL DEFAULT 'web',
  visitor_key CHAR(64) NOT NULL,
  prospect_name VARCHAR(180) NULL,
  prospect_phone VARCHAR(40) NULL,
  prospect_email VARCHAR(254) NULL,
  desired_departure_date DATE NULL,
  desired_return_date DATE NULL,
  traveler_count SMALLINT UNSIGNED NULL,
  circuit_id BIGINT UNSIGNED NULL,
  status ENUM('open','qualified','handed_off','closed') NOT NULL DEFAULT 'open',
  consent_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_chatbot_visitor_key (visitor_key),
  KEY idx_chatbot_status_updated (status, updated_at),
  KEY idx_chatbot_phone (prospect_phone)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS miaradi_chatbot_messages (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  conversation_id BIGINT UNSIGNED NOT NULL,
  role ENUM('user','assistant','system') NOT NULL,
  content TEXT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_chatbot_messages_conversation (conversation_id, id),
  CONSTRAINT fk_chatbot_messages_conversation
    FOREIGN KEY (conversation_id) REFERENCES miaradi_chatbot_conversations(id)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
