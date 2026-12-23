
CREATE TABLE users (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name          VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          VARCHAR(20)  NOT NULL DEFAULT 'librarian',
  PRIMARY KEY (id),
  UNIQUE (email),
  CONSTRAINT ck_users_role CHECK (role IN ('librarian', 'manager'))
);


CREATE TABLE categories (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  label       VARCHAR(100) NOT NULL,
  description TEXT,
  PRIMARY KEY (id),
  UNIQUE (label)
);

CREATE TABLE books (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title            VARCHAR(255) NOT NULL,
  author           VARCHAR(150) NOT NULL,
  isbn             CHAR(13)     NOT NULL,
  publication_year SMALLINT,
  total_copies     INT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  UNIQUE (isbn)
);

CREATE TABLE members (
  id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
  last_name         VARCHAR(80)  NOT NULL,
  first_name        VARCHAR(80)  NOT NULL,
  email             VARCHAR(150) NOT NULL,
  telephone         VARCHAR(20),
  registration_date DATE         NOT NULL DEFAULT (CURRENT_DATE),
  status            VARCHAR(10)  NOT NULL DEFAULT 'active',
  PRIMARY KEY (id),
  UNIQUE (email),
  CONSTRAINT ck_members_status CHECK (status IN ('active', 'suspended'))
);

CREATE TABLE loans (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  loan_date   DATE NOT NULL,
  due_date    DATE NOT NULL,
  return_date DATE NULL,
  member_id   INT UNSIGNED NOT NULL,
  book_id     INT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  FOREIGN KEY (member_id) REFERENCES members (id)
    ON DELETE RESTRICT,
  FOREIGN KEY (book_id) REFERENCES books (id)
    ON DELETE RESTRICT
);

CREATE TABLE book_categories (
  book_id     INT UNSIGNED NOT NULL,
  category_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (book_id, category_id),
  FOREIGN KEY (book_id) REFERENCES books (id)
    ON DELETE CASCADE,
  FOREIGN KEY (category_id) REFERENCES categories (id)
    ON DELETE CASCADE
);




INSERT INTO users (name, email, password_hash, role) VALUES
('Manager Test',   'manager@mediatheque.test',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'manager'),
('Librarian Test', 'librarian@mediatheque.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'librarian');



-- CATEGORIES
INSERT INTO categories (label, description) VALUES
('Novel',           'Fiction and literary novels'),
('Science fiction', 'Futuristic and speculative stories'),
('History',         'History and essays on society'),
('Computing',       'Programming and software engineering'),
('Poetry',          'Poems and poetry collections'),
('Youth',           'Books for children and teenagers');

-- BOOKS
INSERT INTO books (title, author, isbn, publication_year, total_copies) VALUES
('Le Petit Prince',                    'Antoine de Saint-Exupéry', '9782070612758', 1943, 3),
('L''Étranger',                        'Albert Camus',             '9782070360024', 1942, 2),
('Les Misérables',                     'Victor Hugo',              '9782253096344', 1862, 2),
('1984',                               'George Orwell',            '9780451524935', 1949, 4),
('Dune',                               'Frank Herbert',            '9780441172719', 1965, 2),
('Sapiens',                            'Yuval Noah Harari',        '9780062316110', 2011, 3),
('Clean Code',                         'Robert C. Martin',         '9780132350884', 2008, 1),
('The Pragmatic Programmer',           'Andrew Hunt',              '9780135957059', 2019, 2),
('Les Fleurs du mal',                  'Charles Baudelaire',       '9782070411436', 1857, 0),
('Harry Potter à l''école des sorciers','J.K. Rowling',            '9782070541270', 1997, 5);

-- MEMBERS
INSERT INTO members (last_name, first_name, email, telephone, registration_date, status) VALUES
('Benali',   'Sara',    'sara.benali@example.com',    '0612345678', '2026-01-10', 'active'),
('El Idrissi','Youssef','youssef.idrissi@example.com','0623456789', '2026-02-03', 'active'),
('Amrani',   'Khadija', 'khadija.amrani@example.com', '0634567890', '2026-03-15', 'active'),
('Tahiri',   'Omar',    'omar.tahiri@example.com',    '0645678901', '2026-05-22', 'active'),
('Alaoui',   'Imane',   'imane.alaoui@example.com',   NULL,         '2026-07-08', 'active'),
('Fassi',    'Hamza',   'hamza.fassi@example.com',    '0667890123', '2026-09-30', 'suspended');

-- BOOK_CATEGORIES (book_id, category_id)
INSERT INTO book_categories (book_id, category_id) VALUES
(1, 1), (1, 6),
(2, 1),
(3, 1), (3, 3),
(4, 1), (4, 2),
(5, 2), (5, 1),
(6, 3),
(7, 4),
(8, 4),
(9, 5),
(10, 6), (10, 1);

-- LOANS (due_date = loan_date + 14 days)
INSERT INTO loans (loan_date, due_date, return_date, member_id, book_id) VALUES
('2026-11-02', '2026-11-16', '2026-11-14', 1, 4),   -- returned on time
('2026-11-10', '2026-11-24', '2026-11-27', 2, 1),   -- returned late
('2026-11-20', '2026-12-04', NULL,         3, 7),   -- OVERDUE, not returned
('2026-12-10', '2026-12-24', NULL,         4, 5),   -- active
('2026-12-15', '2026-12-29', NULL,         1, 10),  -- active
('2026-12-18', '2027-01-01', NULL,         5, 6);   -- active