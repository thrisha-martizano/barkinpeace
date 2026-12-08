
-- TABLE #1: PET OWNERS

CREATE TABLE IF NOT EXISTS pet_owners (

    -- Primary key for the pet owners table
    owner_id INT AUTO_INCREMENT PRIMARY KEY,

    -- Owner details
    owner_first_name VARCHAR(50) NOT NULL,
    owner_last_name VARCHAR(50) NOT NULL,
    owner_contact_number VARCHAR(20) NOT NULL,
    owner_address VARCHAR(255) NOT NULL,

    -- Owner created at timestamp
    owner_created_at TIMESTAMP NOT NULL
    DEFAULT CURRENT_TIMESTAMP

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;

-- TABLE #2: DOGS

CREATE TABLE IF NOT EXISTS dogs (

    -- Primary key for the dogs table
    dog_id INT AUTO_INCREMENT PRIMARY KEY,

    -- Foreign key references
    owner_id INT NOT NULL,

    -- Dog details
    dog_name VARCHAR(50) NOT NULL,
    dog_breed VARCHAR(100) NOT NULL,
    dog_gender ENUM('Male', 'Female') NOT NULL,
    dog_date_of_birth DATE NULL,

    -- Dog created at timestamp
    dog_created_at TIMESTAMP NOT NULL
    DEFAULT CURRENT_TIMESTAMP,

    -- Dogs table constraints and foreign key
    CONSTRAINT fk_dogs_owner
        FOREIGN KEY (owner_id)
        REFERENCES pet_owners(owner_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;

-- TABLE #3: CEMETERY SECTIONS

CREATE TABLE IF NOT EXISTS cemetery_sections (

    -- Primary key for the cemetery sections table
    section_id INT AUTO_INCREMENT PRIMARY KEY,

    -- Section details
    section_name VARCHAR(50) NOT NULL,
    section_description VARCHAR(255) NULL,

    -- Section created at timestamp
    section_created_at TIMESTAMP NOT NULL
    DEFAULT CURRENT_TIMESTAMP

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;



-- TABLE #4: BURIAL PLOTS

CREATE TABLE IF NOT EXISTS burial_plots (

    -- Primary key for the burial plots table
    plot_id INT AUTO_INCREMENT PRIMARY KEY,

    -- Foreign key reference
    section_id INT NOT NULL,

    -- Plot details
    plot_number VARCHAR(50) NOT NULL,
    plot_status ENUM('Available', 'Occupied', 'Reserved')
    NOT NULL DEFAULT 'Available',

    -- Plot created at timestamp
    plot_created_at TIMESTAMP NOT NULL
    DEFAULT CURRENT_TIMESTAMP,

    -- Prevents duplicate plot numbers within a section
    CONSTRAINT unique_section_plot
        UNIQUE (section_id, plot_number),

    -- Burial plots table constraint and foreign key
    CONSTRAINT fk_plots_section
        FOREIGN KEY (section_id)
        REFERENCES cemetery_sections(section_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;


-- TABLE #5: BURIAL RECORDS

CREATE TABLE IF NOT EXISTS burial_records (

    -- Primary key for the burial records table
    burial_id INT AUTO_INCREMENT PRIMARY KEY,

    -- Foreign key references
    dog_id INT NOT NULL,
    plot_id INT NOT NULL,

    -- Burial details
    burial_date DATE NOT NULL,
    burial_status ENUM('Scheduled', 'Completed', 'Cancelled')
    NOT NULL DEFAULT 'Scheduled',

    burial_remarks VARCHAR(255) NULL,

    -- Burial created at timestamp
    burial_created_at TIMESTAMP NOT NULL
    DEFAULT CURRENT_TIMESTAMP,

    -- Prevents one dog or one plot from having multiple
    -- burial records in this simplified system
    CONSTRAINT unique_burial_dog UNIQUE (dog_id),
    CONSTRAINT unique_burial_plot UNIQUE (plot_id),

    -- Burial records table constraints and foreign keys
    CONSTRAINT fk_burial_dog
        FOREIGN KEY (dog_id)
        REFERENCES dogs(dog_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_burial_plot
        FOREIGN KEY (plot_id)
        REFERENCES burial_plots(plot_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;


-- TABLE #6: MEMORIALS

CREATE TABLE IF NOT EXISTS memorials (

    -- Primary key for the memorials table
    memorial_id INT AUTO_INCREMENT PRIMARY KEY,

    -- Foreign key reference
    burial_id INT NOT NULL,

    -- Memorial details
    memorial_message TEXT NOT NULL,
    memorial_photo VARCHAR(255) NULL,

    -- Memorial created at timestamp
    memorial_created_at TIMESTAMP NOT NULL
    DEFAULT CURRENT_TIMESTAMP,

    -- One memorial per burial record
    CONSTRAINT unique_burial_memorial UNIQUE (burial_id),

    -- Memorials table constraint and foreign key
    CONSTRAINT fk_memorial_burial
        FOREIGN KEY (burial_id)
        REFERENCES burial_records(burial_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;


-- SAMPLE PET OWNERS
INSERT INTO pet_owners (
    owner_first_name,
    owner_last_name,
    owner_contact_number,
    owner_address

) VALUES
('MARIA', 'SANTOS', '09123456789', 'Manolo Fortich, Bukidnon'),
('JUAN', 'DELA CRUZ', '09987654321', 'Alae, Manolo Fortich'),
('ANGEL', 'REYES', '09112223344', 'Damilag, Manolo Fortich'),
('CARLO', 'GARCIA', '09223334455', 'Tankulan, Manolo Fortich');


-- SAMPLE DOGS
INSERT INTO dogs (
    owner_id,
    dog_name,
    dog_breed,
    dog_gender,
    dog_date_of_birth
) VALUES
(1, 'BROWNIE', 'Shih Tzu', 'Male', '2020-05-10'),
(1, 'MAX', 'Labrador', 'Male', '2019-03-15'),
(2, 'COOKIE', 'Pomeranian', 'Female', '2021-07-20'),
(3, 'BELLA', 'Golden Retriever', 'Female', '2018-11-05');


-- SAMPLE CEMETERY SECTIONS
INSERT INTO cemetery_sections (
    section_name,
    section_description
) VALUES
('SECTION A', 'Garden Memorial Area'),
('SECTION B', 'Peaceful Resting Area'),
('SECTION C', 'Special Memorial Area');


-- SAMPLE BURIAL PLOTS

INSERT INTO burial_plots (
    section_id,
    plot_number,
    plot_status
) VALUES
(1, 'A-001', 'Occupied'),
(1, 'A-002', 'Available'),
(2, 'B-001', 'Occupied'),
(3, 'C-001', 'Available');


-- SAMPLE BURIAL RECORDS
INSERT INTO burial_records (
    dog_id,
    plot_id,
    burial_date,
    burial_status,
    burial_remarks
) VALUES
(1, 1, '2026-11-20', 'Completed', 'First burial record'),
(3, 3, '2026-11-25', 'Completed', 'Peaceful resting place');


-- SAMPLE MEMORIALS

INSERT INTO memorials (
    burial_id,
    memorial_message,
    memorial_photo
) VALUES
(1, 'Forever in our hearts, Brownie. You will always be remembered.', 'brownie.jpg'),
(2, 'Thank you for the happiness and memories, Cookie.', 'cookie.jpg');

