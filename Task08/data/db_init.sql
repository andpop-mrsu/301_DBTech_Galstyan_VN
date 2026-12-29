PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS specialties (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS doctors (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    last_name TEXT NOT NULL,
    first_name TEXT NOT NULL,
    middle_name TEXT,
    specialty_id INTEGER NOT NULL,
    FOREIGN KEY (specialty_id) REFERENCES specialties(id)
);

CREATE TABLE IF NOT EXISTS schedules (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    doctor_id INTEGER NOT NULL,
    day_of_week TEXT NOT NULL,
    start_time TEXT NOT NULL,
    end_time TEXT NOT NULL,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS services (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    doctor_id INTEGER NOT NULL,
    service_name TEXT NOT NULL,
    service_date TEXT NOT NULL,
    cost REAL NOT NULL CHECK(cost >= 0),
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
);

INSERT INTO specialties (name) VALUES
    ('Терапевт'),
    ('Хирург'),
    ('Кардиолог'),
    ('Невролог');

INSERT INTO doctors (last_name, first_name, middle_name, specialty_id) VALUES
    ('Иванов', 'Иван', 'Иванович', 1),
    ('Петров', 'Пётр', 'Петрович', 2),
    ('Сидорова', 'Анна', 'Сергеевна', 3);

INSERT INTO schedules (doctor_id, day_of_week, start_time, end_time) VALUES
    (1, 'Понедельник', '09:00', '18:00'),
    (1, 'Среда',       '09:00', '18:00'),
    (2, 'Вторник',     '10:00', '19:00'),
    (3, 'Четверг',     '08:00', '17:00');

INSERT INTO services (doctor_id, service_name, service_date, cost) VALUES
    (1, 'Консультация',         '2026-12-01', 2500.00),
    (1, 'ЭКГ',                  '2026-12-03', 1800.00),
    (2, 'Операция по удалению', '2026-12-02', 15000.00),
    (3, 'Осмотр кардиолога',    '2026-12-05', 3500.00);
