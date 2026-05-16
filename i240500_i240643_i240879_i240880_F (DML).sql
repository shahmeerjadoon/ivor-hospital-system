-- =========================================================================
-- Ivor Paine Memorial Hospital Database System 
-- Data Insertion Script (SQL Server / SSMS Compatible)
-- CS204 Database Systems - SP26 Lab Project
-- Ammar Bin Omar - Haris Zahid Abbasi - Hassaan Amin - Shahmeer Jadoon
--     i240500    -       i240643      -   i240880    -     i240879
-- =========================================================================
USE IvorPaineHospital;
GO

-- STEP 1: SPECIALTY 
INSERT INTO SPECIALTY (SName) VALUES
('General Medicine'),
('General Surgery'),
('Cardiology'),
('Pediatrics'),
('Orthopedics'),
('Neurology'),
('Intensive Care'),
('Obstetrics'),
('Oncology'),
('Psychiatry');
GO

-- STEP 2: WARD (depends on SPECIALTY)
INSERT INTO WARD (WName, SName) VALUES
('General Ward A',   'General Medicine'),
('General Ward B',   'General Surgery'),
('Cardiology Ward',  'Cardiology'),
('Pediatrics Ward',  'Pediatrics'),
('Orthopedics Ward', 'Orthopedics'),
('Neurology Ward',   'Neurology'),
('ICU Ward',         'Intensive Care'),
('Maternity Ward',   'Obstetrics'),
('Oncology Ward',    'Oncology'),
('Psychiatry Ward',  'Psychiatry');
GO

-- STEP 3: BED (depends on WARD)
INSERT INTO BED (BNo, WName) VALUES
(1, 'General Ward A'),  (2, 'General Ward A'),  (3, 'General Ward A'),
(4, 'General Ward A'),  (5, 'General Ward A'),
(1, 'General Ward B'),  (2, 'General Ward B'),  (3, 'General Ward B'),
(4, 'General Ward B'),  (5, 'General Ward B'),
(1, 'Cardiology Ward'), (2, 'Cardiology Ward'), (3, 'Cardiology Ward'),
(1, 'Pediatrics Ward'), (2, 'Pediatrics Ward'), (3, 'Pediatrics Ward'),
(1, 'Orthopedics Ward'),(2, 'Orthopedics Ward'),(3, 'Orthopedics Ward'),
(1, 'Neurology Ward'),  (2, 'Neurology Ward'),
(1, 'ICU Ward'),        (2, 'ICU Ward'),        (3, 'ICU Ward'),
(1, 'Maternity Ward'),  (2, 'Maternity Ward'),
(1, 'Oncology Ward'),   (2, 'Oncology Ward'),
(1, 'Psychiatry Ward'), (2, 'Psychiatry Ward');
GO

-- ============================================================
-- STEP 4: DOCTOR (recursive ConsultantDNo - insert top-level first)
SET IDENTITY_INSERT DOCTOR ON;

-- Top-level consultants first (ConsultantDNo = NULL)
INSERT INTO DOCTOR (DNo, Doctor_Name, DOJ, Position, ConsultantDNo) VALUES
(1,  'Dr. James Harrington',  '2010-03-15', 'Consultant',          NULL),
(3,  'Dr. Michael O''Brien',  '2008-11-20', 'Consultant',          NULL),
(5,  'Dr. Robert Kaminski',   '2009-06-05', 'Consultant',          NULL),
(7,  'Dr. Carlos Mendez',     '2013-04-22', 'Consultant',          NULL),
(9,  'Dr. Ethan Clarke',      '2011-08-14', 'Consultant',          NULL),
(11, 'Dr. Thomas Adeyemi',    '2016-10-07', 'Consultant',          NULL);

-- Junior doctors referencing a consultant
INSERT INTO DOCTOR (DNo, Doctor_Name, DOJ, Position, ConsultantDNo) VALUES
(2,  'Dr. Aisha Patel',       '2012-07-01', 'Registrar',           1),
(4,  'Dr. Sara Nguyen',       '2015-02-10', 'Senior House Officer', 3),
(6,  'Dr. Linda Osei',        '2018-09-12', 'Registrar',           5),
(8,  'Dr. Fatima Al-Hassan',  '2017-01-30', 'Senior House Officer', 7),
(10, 'Dr. Priya Sharma',      '2019-05-18', 'Registrar',           9),
(12, 'Dr. Maria Costa',       '2020-03-25', 'Senior House Officer', 11);

SET IDENTITY_INSERT DOCTOR OFF;
GO

-- STEP 5: DOCTOR_PhoneNo
INSERT INTO DOCTOR_PhoneNo (DNo, PhoneNo) VALUES
(1,  '555-D001'), (1,  '555-D002'),
(2,  '555-D021'),
(3,  '555-D031'), (3,  '555-D032'),
(4,  '555-D041'),
(5,  '555-D051'),
(6,  '555-D061'),
(7,  '555-D071'), (7,  '555-D072'),
(8,  '555-D081'),
(9,  '555-D091'), (9,  '555-D092'),
(10, '555-D101'),
(11, '555-D111'),
(12, '555-D121');
GO

-- STEP 6: PExperience
INSERT INTO PExperience (DNo, Position, FromDate, ToDate, Establishment) VALUES
(1,  'Junior Doctor',       '2005-01-15', '2009-12-31', 'City General Hospital'),
(1,  'Registrar',           '2010-01-01', '2013-06-30', 'St. Mary''s Medical Center'),
(2,  'Intern',              '2010-06-01', '2012-05-31', 'Riverside Community Hospital'),
(3,  'Senior Registrar',    '2004-03-01', '2008-10-31', 'National Health Institute'),
(4,  'Intern',              '2013-07-01', '2015-01-31', 'Valley Medical Hospital'),
(5,  'Registrar',           '2004-01-01', '2009-05-31', 'Heart Care Center'),
(6,  'Intern',              '2015-09-01', '2018-08-31', 'Lakeside Clinic'),
(7,  'Junior Consultant',   '2009-04-01', '2013-03-31', 'Metro General Hospital'),
(8,  'Intern',              '2014-02-01', '2017-01-31', 'Highland Medical Center'),
(9,  'Registrar',           '2006-08-01', '2011-07-31', 'Westside Hospital'),
(10, 'Senior Intern',       '2017-05-01', '2019-04-30', 'Northview Clinic'),
(11, 'Registrar',           '2011-10-01', '2016-09-30', 'Sunridge Medical Center'),
(12, 'Intern',              '2018-03-01', '2020-02-29', 'Downtown Health Clinic');
GO

-- STEP 7: PERFORMANCE_RECORD
INSERT INTO PERFORMANCE_RECORD (DNo, Grade, Date) VALUES
(1,  'A',   '2023-01-15'),
(1,  'A+',  '2024-01-15'),
(2,  'B+',  '2023-02-20'),
(2,  'A-',  '2024-02-20'),
(3,  'A',   '2023-03-10'),
(4,  'B',   '2023-04-05'),
(5,  'A+',  '2023-05-12'),
(5,  'A+',  '2024-05-12'),
(6,  'B+',  '2023-06-18'),
(7,  'A',   '2023-07-22'),
(8,  'C+',  '2023-08-30'),
(9,  'A+',  '2023-09-14'),
(9,  'A',   '2024-09-14'),
(10, 'B',   '2023-10-19'),
(11, 'A',   '2023-11-25'),
(12, 'B+',  '2023-12-05');
GO

-- STEP 8: NURSE (depends on WARD)
-- NIDs 1-2  : DAY_SISTER
-- NIDs 3-4  : NIGHT_SISTER
-- NIDs 5-14 : STAFF_NURSE  <-- these will be incharge of CARE_UNITs
-- NIDs 15-20: NON_REG_NURSE
SET IDENTITY_INSERT NURSE ON;

INSERT INTO NURSE (NID, NName, Address, Qualification, WName) VALUES
(1,  'Nurse Emily Watson',    '12 Oak Street, Springfield',        'BSc Nursing',     'General Ward A'),
(2,  'Nurse Grace Kim',       '34 Maple Ave, Shelbyville',         'MSc Nursing',     'General Ward A'),
(3,  'Nurse Hannah Lopez',    '56 Pine Road, Ogdenville',          'Diploma Nursing', 'General Ward B'),
(4,  'Nurse Isla Brown',      '78 Cedar Lane, Capital City',       'BSc Nursing',     'General Ward B'),
(5,  'Nurse Jennifer Taylor', '90 Elm Street, Shelbyville',        'MSc Nursing',     'Cardiology Ward'),
(6,  'Nurse Karen White',     '11 Birch Blvd, Springfield',        'BSc Nursing',     'Cardiology Ward'),
(7,  'Nurse Laura Green',     '22 Walnut Way, North Haverbrook',   'Diploma Nursing', 'Pediatrics Ward'),
(8,  'Nurse Megan Hall',      '33 Spruce St, Shelbyville',         'BSc Nursing',     'Pediatrics Ward'),
(9,  'Nurse Natalie Young',   '44 Ash Ave, Springfield',           'MSc Nursing',     'Orthopedics Ward'),
(10, 'Nurse Olivia Scott',    '55 Poplar Pl, Ogdenville',          'BSc Nursing',     'Neurology Ward'),
(11, 'Nurse Patricia Adams',  '66 Willow Ct, Capital City',        'Diploma Nursing', 'ICU Ward'),
(12, 'Nurse Rachel Nelson',   '77 Sycamore Sq, Springfield',       'MSc Nursing',     'ICU Ward'),
(13, 'Nurse Samantha Carter', '88 Chestnut Dr, Shelbyville',       'BSc Nursing',     'Maternity Ward'),
(14, 'Nurse Tina Mitchell',   '99 Magnolia Rd, North Haverbrook',  'BSc Nursing',     'Oncology Ward'),
(15, 'Nurse Uma Johnson',     '101 Cypress Ave, Springfield',      'Diploma Nursing', 'Psychiatry Ward'),
(16, 'Nurse Victoria Baker',  '202 Dogwood Ln, Capital City',      'BSc Nursing',     'General Ward A'),
(17, 'Nurse Wendy Parker',    '303 Redwood Blvd, Shelbyville',     'MSc Nursing',     'General Ward B'),
(18, 'Nurse Xena Turner',     '404 Sequoia St, Ogdenville',        'Diploma Nursing', 'Cardiology Ward'),
(19, 'Nurse Yvonne Evans',    '505 Palm Pl, Springfield',          'BSc Nursing',     'Orthopedics Ward'),
(20, 'Nurse Zara Collins',    '606 Fir Ct, Capital City',          'MSc Nursing',     'Neurology Ward');

SET IDENTITY_INSERT NURSE OFF;
GO

-- STEP 9: NURSE_PhoneNo
INSERT INTO NURSE_PhoneNo (NID, PhoneNo) VALUES
(1,  '555-N001'),
(2,  '555-N021'), (2, '555-N022'),
(3,  '555-N031'),
(4,  '555-N041'),
(5,  '555-N051'),
(6,  '555-N061'),
(7,  '555-N071'),
(8,  '555-N081'),
(9,  '555-N091'),
(10, '555-N101'),
(11, '555-N111'),
(12, '555-N121'),
(13, '555-N131'),
(14, '555-N141'),
(15, '555-N151'),
(16, '555-N161'),
(17, '555-N171'),
(18, '555-N181'),
(19, '555-N191'),
(20, '555-N201');
GO

-- STEP 10: NURSE SUBTYPES
INSERT INTO DAY_SISTER (NID, DSNo) VALUES
(1, 101),
(2, 102);
GO

INSERT INTO NIGHT_SISTER (NID, NSNo) VALUES
(3, 201),
(4, 202);
GO

-- Staff nurses (NIDs 5-14) - these are referenced by CARE_UNIT
INSERT INTO STAFF_NURSE (NID, SNo) VALUES
(5,  301),
(6,  302),
(7,  303),
(8,  304),
(9,  305),
(10, 306),
(11, 307),
(12, 308),
(13, 309),
(14, 310);
GO

INSERT INTO NON_REG_NURSE (NID, NRNo) VALUES
(15, 401),
(16, 402),
(17, 403),
(18, 404),
(19, 405),
(20, 406);
GO

-- STEP 11: CARE_UNIT
INSERT INTO CARE_UNIT (CUNo, WName, NID_Incharge) VALUES
('CU-001', 'General Ward A',   5),
('CU-002', 'General Ward B',   6),
('CU-003', 'Cardiology Ward',  7),
('CU-004', 'Pediatrics Ward',  8),
('CU-005', 'Orthopedics Ward', 9),
('CU-006', 'Neurology Ward',   10),
('CU-007', 'ICU Ward',         11),
('CU-008', 'Maternity Ward',   12),
('CU-009', 'Oncology Ward',    13),
('CU-010', 'Psychiatry Ward',  14);
GO

-- STEP 12: PATIENT (35 patients, depends on WARD, BED, CARE_UNIT, DOCTOR)
SET IDENTITY_INSERT PATIENT ON;

INSERT INTO PATIENT (PNo, Patient_Name, DOB, WName, BNo, CUNo, DNo) VALUES
(1,  'Alice Johnson',       '1985-04-12', 'General Ward A',   1, 'CU-001', 1),
(2,  'Brian Smith',         '1990-07-23', 'General Ward A',   2, 'CU-001', 1),
(3,  'Catherine Lee',       '1978-11-05', 'General Ward B',   1, 'CU-002', 3),
(4,  'David Brown',         '2000-02-18', 'Cardiology Ward',  1, 'CU-003', 5),
(5,  'Eleanor White',       '1965-09-30', 'Cardiology Ward',  2, 'CU-003', 5),
(6,  'Frank Harris',        '1992-03-14', 'General Ward A',   3, 'CU-001', 2),
(7,  'Grace Martin',        '2008-06-25', 'Pediatrics Ward',  1, 'CU-004', 7),
(8,  'Henry Thompson',      '2010-01-11', 'Pediatrics Ward',  2, 'CU-004', 7),
(9,  'Isabella Garcia',     '1973-08-07', 'Orthopedics Ward', 1, 'CU-005', 9),
(10, 'Jack Wilson',         '1988-12-19', 'Neurology Ward',   1, 'CU-006', 9),
(11, 'Karen Martinez',      '1995-05-03', 'ICU Ward',         1, 'CU-007', 11),
(12, 'Liam Anderson',       '1980-10-22', 'General Ward B',   2, 'CU-002', 3),
(13, 'Mia Taylor',          '2015-03-16', 'Pediatrics Ward',  3, 'CU-004', 7),
(14, 'Noah Thomas',         '1960-07-08', 'Oncology Ward',    1, 'CU-009', 11),
(15, 'Olivia Jackson',      '1998-11-27', 'Maternity Ward',   1, 'CU-008', 6),
(16, 'Paul White',          '1975-04-05', 'Neurology Ward',   2, 'CU-006', 10),
(17, 'Quinn Harris',        '1983-09-14', 'General Ward B',   3, 'CU-002', 4),
(18, 'Rachel Clark',        '2002-02-28', 'Cardiology Ward',  3, 'CU-003', 5),
(19, 'Samuel Lewis',        '1958-06-15', 'Oncology Ward',    2, 'CU-009', 11),
(20, 'Tina Robinson',       '1991-01-09', 'Psychiatry Ward',  1, 'CU-010', 3),
(21, 'Uriah Walker',        '1969-12-31', 'General Ward A',   4, 'CU-001', 1),
(22, 'Vera Hall',           '1986-08-17', 'Orthopedics Ward', 2, 'CU-005', 9),
(23, 'William Allen',       '2005-03-22', 'Pediatrics Ward',  1, 'CU-004', 7),
(24, 'Xena Young',          '1977-07-04', 'ICU Ward',         2, 'CU-007', 11),
(25, 'Yvonne King',         '1993-10-10', 'Maternity Ward',   2, 'CU-008', 6),
(26, 'Zachary Wright',      '1963-05-28', 'Psychiatry Ward',  2, 'CU-010', 3),
(27, 'Amy Scott',           '2001-09-06', 'General Ward B',   4, 'CU-002', 4),
(28, 'Benjamin Green',      '1979-04-19', 'Cardiology Ward',  1, 'CU-003', 5),
(29, 'Chloe Adams',         '1996-12-08', 'General Ward A',   5, 'CU-001', 2),
(30, 'Daniel Baker',        '1971-03-25', 'Neurology Ward',   1, 'CU-006', 10),
(31, 'Emily Carter',        '1989-07-13', 'General Ward B',   5, 'CU-002', 4),
(32, 'Felix Evans',         '2003-11-02', 'Orthopedics Ward', 3, 'CU-005', 9),
(33, 'Georgia Foster',      '1966-06-20', 'Oncology Ward',    1, 'CU-009', 11),
(34, 'Henry Graham',        '1984-02-14', 'Psychiatry Ward',  1, 'CU-010', 3),
(35, 'Iris Hughes',         '1999-08-30', 'ICU Ward',         3, 'CU-007', 11);

SET IDENTITY_INSERT PATIENT OFF;
GO

-- STEP 13: PATIENT_PhoneNo
INSERT INTO PATIENT_PhoneNo (PNo, PhoneNo) VALUES
(1,  '555-0101'), (1,  '555-0102'),
(2,  '555-0201'),
(3,  '555-0301'),
(4,  '555-0401'), (4,  '555-0402'),
(5,  '555-0501'),
(6,  '555-0601'),
(7,  '555-0701'),
(8,  '555-0801'),
(9,  '555-0901'),
(10, '555-1001'),
(11, '555-1101'), (11, '555-1102'),
(12, '555-1201'),
(13, '555-1301'),
(14, '555-1401'),
(15, '555-1501'),
(16, '555-1601'),
(17, '555-1701'),
(18, '555-1801'),
(19, '555-1901'),
(20, '555-2001'),
(21, '555-2101'),
(22, '555-2201'),
(23, '555-2301'),
(24, '555-2401'),
(25, '555-2501'),
(26, '555-2601'),
(27, '555-2701'),
(28, '555-2801'),
(29, '555-2901'),
(30, '555-3001'),
(31, '555-3101'),
(32, '555-3201'),
(33, '555-3301'),
(34, '555-3401'),
(35, '555-3501');
GO

-- STEP 14: COMPLAINT
SET IDENTITY_INSERT COMPLAINT ON;

INSERT INTO COMPLAINT (CCode, Description) VALUES
(1,  'Chest pain and shortness of breath'),
(2,  'High fever with chills'),
(3,  'Severe abdominal pain'),
(4,  'Persistent cough and fatigue'),
(5,  'Headache and dizziness'),
(6,  'Lower back pain radiating to leg'),
(7,  'Skin rash and itching'),
(8,  'Nausea, vomiting and diarrhea'),
(9,  'Joint pain and swelling'),
(10, 'Loss of consciousness episodes'),
(11, 'Palpitations and irregular heartbeat'),
(12, 'Difficulty breathing at night'),
(13, 'Unexplained weight loss and fatigue'),
(14, 'Seizures and confusion'),
(15, 'Depression and severe anxiety disorder'),
(16, 'Fracture of left femur'),
(17, 'Pregnancy complications and preeclampsia'),
(18, 'Post-operative wound infection'),
(19, 'Hypertensive crisis'),
(20, 'Diabetic ketoacidosis');

SET IDENTITY_INSERT COMPLAINT OFF;
GO

-- STEP 15: TREATMENT
SET IDENTITY_INSERT TREATMENT ON;

INSERT INTO TREATMENT (TCode, Description) VALUES
(1,  'ECG monitoring and beta-blocker therapy'),
(2,  'Antipyretics and intravenous fluids'),
(3,  'Laparoscopic surgery and pain management'),
(4,  'Chest physiotherapy and antibiotic course'),
(5,  'MRI scan, analgesics and bed rest'),
(6,  'Physiotherapy and epidural steroid injection'),
(7,  'Antihistamines and topical corticosteroids'),
(8,  'Oral rehydration and anti-emetic medication'),
(9,  'NSAIDs and joint aspiration'),
(10, 'Neurological assessment and anti-seizure medication'),
(11, 'Holter monitor and cardiac rhythm management'),
(12, 'CPAP therapy and sleep study'),
(13, 'Oncological assessment and chemotherapy initiation'),
(14, 'Anti-epileptic medication and brain imaging'),
(15, 'Cognitive behavioral therapy and antidepressants'),
(16, 'Surgical fixation and post-op rehabilitation'),
(17, 'Obstetric monitoring and emergency C-section'),
(18, 'Wound debridement and broad-spectrum antibiotics'),
(19, 'IV antihypertensives and cardiac monitoring'),
(20, 'Insulin infusion and electrolyte replacement');

SET IDENTITY_INSERT TREATMENT OFF;
GO

-- STEP 16: MedicalHistory
INSERT INTO MedicalHistory (PNo, StartDate, EndDate, DNo_Oversees, CCode, TCode) VALUES
(1,  '2024-01-10', '2024-01-20', 1,  1,  1),
(2,  '2024-02-05', '2024-02-12', 1,  2,  2),
(3,  '2024-03-01', '2024-03-15', 3,  3,  3),
(4,  '2024-01-15', '2024-01-25', 5,  11, 11),
(5,  '2024-02-20', '2024-03-05', 5,  12, 12),
(6,  '2024-03-10', '2024-03-18', 2,  4,  4),
(7,  '2024-04-01', '2024-04-10', 7,  2,  2),
(8,  '2024-04-15', '2024-04-22', 7,  7,  7),
(9,  '2024-05-01', '2024-05-20', 9,  6,  6),
(10, '2024-05-10', '2024-05-25', 9,  5,  5),
(11, '2024-06-01', NULL,         11, 19, 19),
(12, '2024-06-15', '2024-06-28', 3,  18, 18),
(13, '2024-07-01', '2024-07-08', 7,  2,  2),
(14, '2024-07-10', NULL,         11, 13, 13),
(15, '2024-07-20', '2024-07-30', 6,  17, 17),
(16, '2024-08-01', '2024-08-12', 10, 10, 10),
(17, '2024-08-15', '2024-08-22', 4,  8,  8),
(18, '2024-09-01', '2024-09-10', 5,  1,  1),
(19, '2024-09-15', NULL,         11, 13, 13),
(20, '2024-10-01', '2024-10-15', 3,  15, 15),
(21, '2024-10-10', '2024-10-18', 1,  19, 19),
(22, '2024-11-01', '2024-11-14', 9,  9,  9),
(23, '2024-11-05', '2024-11-12', 7,  2,  2),
(24, '2024-11-20', NULL,         11, 20, 20),
(25, '2024-12-01', '2024-12-10', 6,  17, 17),
(26, '2024-12-05', '2024-12-19', 3,  15, 15),
(27, '2025-01-10', '2025-01-18', 4,  3,  3),
(28, '2025-01-15', '2025-01-25', 5,  11, 11),
(29, '2025-02-01', '2025-02-10', 2,  4,  4),
(30, '2025-02-15', '2025-02-26', 10, 14, 14),
(31, '2025-03-01', '2025-03-10', 4,  8,  8),
(32, '2025-03-15', '2025-03-30', 9,  16, 16),
(33, '2025-04-01', NULL,         11, 13, 13),
(34, '2025-04-10', '2025-04-22', 3,  15, 15),
(35, '2025-04-20', NULL,         11, 19, 19);
GO

-- STEP 17: PATIENT_DOCTOR (M:N consulting relationships)
INSERT INTO PATIENT_DOCTOR (PNo, DNo) VALUES
(1,  1),  (1,  2),
(2,  1),
(3,  3),  (3,  4),
(4,  5),  (4,  6),
(5,  5),
(6,  2),  (6,  1),
(7,  7),
(8,  7),  (8,  8),
(9,  9),
(10, 9),  (10, 10),
(11, 11), (11, 12),
(12, 3),
(13, 7),
(14, 11),
(15, 6),
(16, 10), (16, 9),
(17, 4),
(18, 5),
(19, 11),
(20, 3),
(21, 1),
(22, 9),
(23, 7),
(24, 11), (24, 12),
(25, 6),
(26, 3),
(27, 4),
(28, 5),
(29, 2),
(30, 10),
(31, 4),
(32, 9),
(33, 11),
(34, 3),
(35, 11), (35, 12);
GO

-- STEP 18: DOC_ASSIGNED
INSERT INTO DOC_ASSIGNED (DNo, DCon, Specialty, PNo) VALUES
(1,  'General monitoring',       'General Medicine', 1),
(2,  'Routine check-ups',        'General Medicine', 6),
(3,  'Post-operative care',      'General Surgery',  3),
(4,  'Outpatient consultations', 'General Surgery',  17),
(5,  'Cardiac care',             'Cardiology',       4),
(6,  'Obstetric monitoring',     'Obstetrics',       15),
(7,  'Pediatric rounds',         'Pediatrics',       7),
(8,  'On-call duties',           'Intensive Care',   11),
(9,  'Orthopedic consultations', 'Orthopedics',      9),
(10, 'Neurological assessments', 'Neurology',        10),
(11, 'Oncology ward rounds',     'Oncology',         14),
(12, 'ICU critical care',        'Intensive Care',   35);
GO

PRINT '============================================================';
PRINT 'All data inserted successfully!';
PRINT '  SPECIALTY:          10 records';
PRINT '  WARD:               10 records';
PRINT '  BED:                30 records';
PRINT '  DOCTOR:             12 records (recursive ConsultantDNo)';
PRINT '  DOCTOR_PhoneNo:     15 records';
PRINT '  PExperience:        13 records';
PRINT '  PERFORMANCE_RECORD: 16 records';
PRINT '  NURSE:              20 records';
PRINT '  NURSE_PhoneNo:      21 records';
PRINT '  DAY_SISTER:          2 records';
PRINT '  NIGHT_SISTER:        2 records';
PRINT '  STAFF_NURSE:        10 records';
PRINT '  NON_REG_NURSE:       6 records';
PRINT '  CARE_UNIT:          10 records (FK -> STAFF_NURSE)';
PRINT '  PATIENT:            35 records';
PRINT '  PATIENT_PhoneNo:    37 records';
PRINT '  COMPLAINT:          20 records';
PRINT '  TREATMENT:          20 records';
PRINT '  MedicalHistory:     35 records';
PRINT '  PATIENT_DOCTOR:     42 records';
PRINT '  DOC_ASSIGNED:       12 records';
PRINT '============================================================';
GO
