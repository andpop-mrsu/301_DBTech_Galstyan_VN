PRAGMA foreign_keys = ON;

-- Справочник специализаций (Терапевт, Хирург и т.д.)
CREATE TABLE specializations (
    id INTEGER PRIMARY KEY,
    name TEXT UNIQUE NOT NULL
);

-- Справочник категорий услуг (Имплантация, Терапия и т.д.)
CREATE TABLE categories (
    id INTEGER PRIMARY KEY,
    name TEXT UNIQUE NOT NULL
);

-- Услуги
CREATE TABLE services (
    id INTEGER PRIMARY KEY,
    category_id INTEGER NOT NULL,
    name TEXT NOT NULL,
    duration_minutes INTEGER CHECK(duration_minutes > 0),
    price DECIMAL(10, 2) CHECK(price >= 0),
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Сотрудники (Врачи). Обрати внимание на is_active и fire_date!
CREATE TABLE doctors (
    id INTEGER PRIMARY KEY,
    full_name TEXT NOT NULL,
    specialization_id INTEGER NOT NULL,
    salary_percent DECIMAL(5, 2) DEFAULT 20.0 CHECK(salary_percent >= 0 AND salary_percent <= 100),
    hire_date DATE DEFAULT (DATE('now')),
    fire_date DATE DEFAULT NULL,
    is_active INTEGER DEFAULT 1 CHECK(is_active IN (0, 1)), -- 1 = работает, 0 = уволен
    FOREIGN KEY (specialization_id) REFERENCES specializations(id)
);

-- Записи на прием
CREATE TABLE appointments (
    id INTEGER PRIMARY KEY,
    doctor_id INTEGER NOT NULL,
    service_id INTEGER NOT NULL,
    patient_name TEXT NOT NULL,
    start_time DATETIME NOT NULL,
    status TEXT DEFAULT 'scheduled' CHECK(status IN ('scheduled', 'completed', 'cancelled')),
    FOREIGN KEY (doctor_id) REFERENCES doctors(id),
    FOREIGN KEY (service_id) REFERENCES services(id)
);

-- ЗАПОЛНЕНИЕ ТЕСТОВЫМИ ДАННЫМИ

INSERT INTO specializations (name) VALUES ('Терапевт'), ('Хирург'), ('Ортодонт');
INSERT INTO categories (name) VALUES ('Имплантация'), ('Терапевтическая стоматология'), ('Хирургическая стоматология');

INSERT INTO services (category_id, name, duration_minutes, price) VALUES 
(1, 'Имплант Straumann', 60, 45000.00),
(2, 'Лечение кариеса', 45, 5000.00),
(3, 'Удаление зуба', 30, 3500.00);

-- 3 врача: 2 работают, 1 уволен
INSERT INTO doctors (full_name, specialization_id, salary_percent, hire_date, fire_date, is_active) VALUES 
('Иванов Иван (Терапевт)', 1, 25.0, '2020-01-15', NULL, 1),
('Петров Петр (Хирург)', 2, 30.0, '2019-05-10', NULL, 1),
('Сидоров Сидор (Уволен)', 3, 20.0, '2018-03-20', '2023-12-31', 0);

-- Записи на прием
INSERT INTO appointments (doctor_id, service_id, patient_name, start_time, status) VALUES 
(1, 2, 'Пациент А.', '2026-12-01 10:00:00', 'completed'),
(2, 3, 'Пациент Б.', '2026-12-01 11:30:00', 'completed'),
(1, 2, 'Пациент В.', '2026-12-05 14:00:00', 'scheduled');