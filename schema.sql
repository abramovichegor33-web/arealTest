-- Отделы
CREATE TABLE IF NOT EXISTS departments (
    id   INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE
);

-- Должности
CREATE TABLE IF NOT EXISTS positions (
    id   INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE
);

-- Сотрудники
CREATE TABLE IF NOT EXISTS employees (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    full_name     TEXT    NOT NULL,                 -- ФИО
    birth_date    TEXT    NOT NULL,                 -- дата рождения, формат ГГГГ-ММ-ДД
    passport      TEXT    NOT NULL UNIQUE,          -- серия и номер, формат "1234 567890"
    phone         TEXT    NOT NULL,                 -- контакты, формат "+7 (999) 123-45-67"
    address       TEXT    NOT NULL,                 -- адрес проживания
    department_id INTEGER NOT NULL,                 -- отдел
    position_id   INTEGER NOT NULL,                 -- должность
    salary        REAL    NOT NULL CHECK (salary >= 0), -- размер зарплаты
    hire_date     TEXT    NOT NULL,                 -- дата принятия на работу, формат ГГГГ-ММ-ДД
    is_fired      INTEGER NOT NULL DEFAULT 0 CHECK (is_fired IN (0, 1)), -- 1 = уволен
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE RESTRICT,
    FOREIGN KEY (position_id)   REFERENCES positions(id)   ON DELETE RESTRICT
);

-- Индексы для фильтрации и поиска
CREATE INDEX IF NOT EXISTS idx_employees_full_name  ON employees(full_name);
CREATE INDEX IF NOT EXISTS idx_employees_department ON employees(department_id);
CREATE INDEX IF NOT EXISTS idx_employees_position   ON employees(position_id);
