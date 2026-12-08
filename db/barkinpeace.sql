

-- TABLE #1: USERS

CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,

    user_email VARCHAR(100) NOT NULL UNIQUE,
    user_username VARCHAR(50) NOT NULL UNIQUE,
    user_password VARCHAR(255) NOT NULL,

    user_role ENUM('admin', 'manager', 'user')
        NOT NULL DEFAULT 'user',

    user_created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    user_updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);


-- TABLE #2: ACTIVITY LOGS

CREATE TABLE IF NOT EXISTS activity_logs (
    activity_log_id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT,
    user_email VARCHAR(100),

    activity_log_action VARCHAR(100) NOT NULL,

    activity_log_status ENUM('success', 'failed')
        DEFAULT 'success',

    -- Client Parameters
    activity_log_ip_address VARCHAR(45),
    activity_log_user_agent VARCHAR(255),

    -- Timestamp
    activity_log_created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
);

-- TABLE #3: PET OWNERS

CREATE TABLE IF NOT EXISTS pet_owners (
    owner_id INT AUTO_INCREMENT PRIMARY KEY,

    owner_first_name VARCHAR(100) NOT NULL,
    owner_last_name VARCHAR(100) NOT NULL,
    owner_contact_number VARCHAR(20),
    owner_email VARCHAR(100),
    owner_address TEXT,

    owner_created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    owner_updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

-- TABLE #4: DOGS

CREATE TABLE IF NOT EXISTS dogs (
    dog_id INT AUTO_INCREMENT PRIMARY KEY,

    owner_id INT NOT NULL,

    dog_name VARCHAR(100) NOT NULL,
    dog_breed VARCHAR(100),

    dog_gender ENUM('male', 'female', 'unknown')
        DEFAULT 'unknown',

    dog_date_of_birth DATE,
    dog_photo VARCHAR(255),

    dog_created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (owner_id)
        REFERENCES pet_owners(owner_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

-- TABLE #5: CEMETERY SECTIONS

CREATE TABLE IF NOT EXISTS cemetery_sections (
    section_id INT AUTO_INCREMENT PRIMARY KEY,

    section_name VARCHAR(100) NOT NULL UNIQUE,
    section_description TEXT,

    section_created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- TABLE #6: BURIAL PLOTS

CREATE TABLE IF NOT EXISTS burial_plots (
    plot_id INT AUTO_INCREMENT PRIMARY KEY,

    section_id INT NOT NULL,

    plot_number VARCHAR(50) NOT NULL,

    plot_status ENUM('available', 'occupied', 'reserved')
        DEFAULT 'available',

    plot_created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE (section_id, plot_number),

    FOREIGN KEY (section_id)
        REFERENCES cemetery_sections(section_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

-- TABLE #7: BURIAL RECORDS

CREATE TABLE IF NOT EXISTS burial_records (
    burial_id INT AUTO_INCREMENT PRIMARY KEY,

    dog_id INT NOT NULL,
    plot_id INT NOT NULL,

    burial_date DATE NOT NULL,

    burial_status ENUM('scheduled', 'completed', 'cancelled')
        DEFAULT 'scheduled',

    burial_remarks TEXT,

    burial_created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE (dog_id),
    UNIQUE (plot_id),

    FOREIGN KEY (dog_id)
        REFERENCES dogs(dog_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    FOREIGN KEY (plot_id)
        REFERENCES burial_plots(plot_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

-- TABLE #8: MEMORIALS

CREATE TABLE IF NOT EXISTS memorials (
    memorial_id INT AUTO_INCREMENT PRIMARY KEY,

    burial_id INT NOT NULL UNIQUE,

    memorial_message TEXT,
    memorial_photo VARCHAR(255),

    memorial_created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    memorial_updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (burial_id)
        REFERENCES burial_records(burial_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- TABLE #9: PAYMENTS

CREATE TABLE IF NOT EXISTS payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,

    burial_id INT NOT NULL,

    payment_amount DECIMAL(10,2) NOT NULL,

    payment_method ENUM('cash', 'gcash', 'bank_transfer')
        DEFAULT 'cash',

    payment_status ENUM('pending', 'paid', 'cancelled')
        DEFAULT 'pending',

    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (burial_id)
        REFERENCES burial_records(burial_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

INSERT INTO users (
    user_email,
    user_username,
    user_password,
    user_role
)
VALUES
(
    'admin@example.com',
    'admin',
    '$2y$10$HNfhClczEWBxcFuJwP53iu2Y75Tba7IEtmX8vX.1tp0dZ5EVt9CbO',
    'admin'
),
(
    'manager@example.com',
    'manager',
    '$2y$10$HNfhClczEWBxcFuJwP53iu2Y75Tba7IEtmX8vX.1tp0dZ5EVt9CbO',
    'manager'
),
(
    'user@example.com',
    'user',
    '$2y$10$HNfhClczEWBxcFuJwP53iu2Y75Tba7IEtmX8vX.1tp0dZ5EVt9CbO',
    'user'
);