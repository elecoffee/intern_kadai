CREATE TABLE IF NOT EXISTS users (
	id INT(11) NOT NULL AUTO_INCREMENT,
	nickname VARCHAR(64) NOT NULL,
	email VARCHAR(255) NOT NULL,
	password VARCHAR(255) NOT NULL,
	total_score INT(11) NOT NULL DEFAULT 0,
	score_history INT(11) NOT NULL DEFAULT 0,
	current_streak INT(11) NOT NULL DEFAULT 0,
	login_hash VARCHAR(255) NULL,
	PRIMARY KEY (id),
	UNIQUE KEY users_email_unique (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tasks (
	id INT(11) NOT NULL AUTO_INCREMENT,
	user_id INT(11) NOT NULL,
	title VARCHAR(64) NOT NULL,
	memo VARCHAR(255) NULL,
	target_date DATE NOT NULL,
	is_completed TINYINT(1) NOT NULL DEFAULT 0,
	PRIMARY KEY (id),
	KEY tasks_user_date_index (user_id, target_date),
	CONSTRAINT tasks_user_id_fk FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS daily_records (
	id INT(11) NOT NULL AUTO_INCREMENT,
	user_id INT(11) NOT NULL,
	target_date DATE NOT NULL,
	is_completed TINYINT(1) NOT NULL DEFAULT 0,
	PRIMARY KEY (id),
	UNIQUE KEY daily_records_user_date_unique (user_id, target_date),
	CONSTRAINT daily_records_user_id_fk FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
