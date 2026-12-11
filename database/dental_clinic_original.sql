-- ============================================================
--  Dental Clinic Appointment System
--  Compatible : MariaDB / MySQL
--  EERD Design: Total Disjoint Generalization/Specialization
--
--  USER (superclass)
--   ├── PATIENT       (Patient_ID = PK + FK → USER.User_ID)
--   └── STAFF         (Staff_ID   = PK + FK → USER.User_ID)
--        ├── DENTIST              (Staff_ID = PK + FK → STAFF)
--        └── ADMINISTRATIVE_STAFF (Staff_ID = PK + FK → STAFF)
-- ============================================================

CREATE DATABASE IF NOT EXISTS dental_clinic;
USE dental_clinic;

-- ============================================================
-- DROP TABLES (reverse dependency order)
-- ============================================================
DROP TABLE IF EXISTS REMINDER;
DROP TABLE IF EXISTS INVOICE;
DROP TABLE IF EXISTS PRESCRIPTION;
DROP TABLE IF EXISTS TREATMENT_PROCEDURE;
DROP TABLE IF EXISTS TREATMENT_PLAN;
DROP TABLE IF EXISTS MEDICAL_RECORD;
DROP TABLE IF EXISTS APPOINTMENT;
DROP TABLE IF EXISTS AVAILABILITY_SLOT;
DROP TABLE IF EXISTS ADMINISTRATIVE_STAFF;
DROP TABLE IF EXISTS DENTIST;
DROP TABLE IF EXISTS STAFF;
DROP TABLE IF EXISTS PATIENT;
DROP TABLE IF EXISTS `USER`;

-- ============================================================
-- 1. USER  (superclass – Total, Disjoint → PATIENT or STAFF)
-- ============================================================
CREATE TABLE `USER` (
    User_ID       INT          NOT NULL AUTO_INCREMENT,
    Username      VARCHAR(50)  NOT NULL UNIQUE,
    Password_Hash VARCHAR(255) NOT NULL,
    Role          VARCHAR(10)  NOT NULL,
    CONSTRAINT PK_USER       PRIMARY KEY (User_ID),
    CONSTRAINT CHK_USER_Role CHECK (Role IN ('Patient','Staff'))
);

-- ============================================================
-- 2. PATIENT  (subclass of USER)
--    Patient_ID is BOTH PK and FK → USER.User_ID  (PK,FK in EERD)
--    No separate auto-increment — shares the same ID as USER
-- ============================================================
CREATE TABLE PATIENT (
    Patient_ID        INT          NOT NULL,   -- PK + FK = USER.User_ID
    First_Name        VARCHAR(50)  NOT NULL,
    Last_Name         VARCHAR(50)  NOT NULL,
    DOB               DATE         NOT NULL,
    Phone             VARCHAR(20)  NOT NULL,
    Email             VARCHAR(100),
    Emergency_Contact VARCHAR(150) NOT NULL,   -- BR14: mandatory
    CONSTRAINT PK_PATIENT      PRIMARY KEY (Patient_ID),
    CONSTRAINT FK_PATIENT_USER FOREIGN KEY (Patient_ID)
        REFERENCES `USER`(User_ID) ON DELETE CASCADE ON UPDATE CASCADE
);

-- ============================================================
-- 3. STAFF  (subclass of USER)
--    Staff_ID is BOTH PK and FK → USER.User_ID  (PK,FK in EERD)
-- ============================================================
CREATE TABLE STAFF (
    Staff_ID   INT           NOT NULL,         -- PK + FK = USER.User_ID
    First_Name VARCHAR(50)   NOT NULL,
    Last_Name  VARCHAR(50)   NOT NULL,
    Email      VARCHAR(100),
    Hire_Date  DATE          NOT NULL,
    Salary     DECIMAL(10,2) NOT NULL,
    CONSTRAINT PK_STAFF        PRIMARY KEY (Staff_ID),
    CONSTRAINT FK_STAFF_USER   FOREIGN KEY (Staff_ID)
        REFERENCES `USER`(User_ID) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT CHK_STAFF_Salary CHECK (Salary > 0)
);

-- ============================================================
-- 4. DENTIST  (subclass of STAFF – BR2, BR13)
--    Staff_ID is BOTH PK and FK → STAFF.Staff_ID  (PK,FK in EERD)
-- ============================================================
CREATE TABLE DENTIST (
    Staff_ID         INT         NOT NULL,     -- PK + FK = STAFF.Staff_ID
    License_Number   VARCHAR(50) NOT NULL UNIQUE,
    Specialization   VARCHAR(50) NOT NULL,
    Experience_Years INT         NOT NULL DEFAULT 0,
    Status           VARCHAR(10) NOT NULL DEFAULT 'Active',
    Notes            TEXT,
    CONSTRAINT PK_DENTIST         PRIMARY KEY (Staff_ID),
    CONSTRAINT FK_DENTIST_STAFF   FOREIGN KEY (Staff_ID)
        REFERENCES STAFF(Staff_ID) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT CHK_DENTIST_Spec   CHECK (Specialization IN
        ('General Dentist','Orthodontist','Endodontist','Periodontist')),
    CONSTRAINT CHK_DENTIST_Exp    CHECK (Experience_Years >= 0),
    CONSTRAINT CHK_DENTIST_Status CHECK (Status IN ('Active','Inactive'))
);

-- ============================================================
-- 5. ADMINISTRATIVE_STAFF  (subclass of STAFF – BR2)
--    Staff_ID is BOTH PK and FK → STAFF.Staff_ID  (PK,FK in EERD)
-- ============================================================
CREATE TABLE ADMINISTRATIVE_STAFF (
    Staff_ID   INT          NOT NULL,          -- PK + FK = STAFF.Staff_ID
    Shift_Type VARCHAR(20)  NOT NULL,
    Job_Title  VARCHAR(100) NOT NULL,
    CONSTRAINT PK_ADMIN_STAFF        PRIMARY KEY (Staff_ID),
    CONSTRAINT FK_ADMIN_STAFF_PARENT FOREIGN KEY (Staff_ID)
        REFERENCES STAFF(Staff_ID) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT CHK_ADMIN_Shift CHECK (Shift_Type IN ('Morning','Evening','Night'))
);

-- ============================================================
-- 6. AVAILABILITY_SLOT  (BR5, BR12)
-- ============================================================
CREATE TABLE AVAILABILITY_SLOT (
    Slot_ID    INT     NOT NULL AUTO_INCREMENT,
    Dentist_ID INT     NOT NULL,
    Work_Date  DATE    NOT NULL,
    Start_Time TIME    NOT NULL,
    End_Time   TIME    NOT NULL,
    Is_Booked  BOOLEAN NOT NULL DEFAULT FALSE,
    CONSTRAINT PK_AVAIL_SLOT         PRIMARY KEY (Slot_ID),
    CONSTRAINT FK_AVAIL_SLOT_DENTIST FOREIGN KEY (Dentist_ID)
        REFERENCES DENTIST(Staff_ID) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT CHK_SLOT_Times CHECK (End_Time > Start_Time)
);

-- ============================================================
-- 7. APPOINTMENT  (BR3, BR4, BR5, BR15)
-- ============================================================
CREATE TABLE APPOINTMENT (
    Appointment_ID INT         NOT NULL AUTO_INCREMENT,
    Patient_ID     INT         NOT NULL,
    Dentist_ID     INT         NOT NULL,
    Slot_ID        INT         NOT NULL UNIQUE,  -- 1-to-1 with slot (BR5)
    Appt_Date      DATE        NOT NULL,
    Start_Time     TIME        NOT NULL,
    End_Time       TIME        NOT NULL,
    Status         VARCHAR(15) NOT NULL DEFAULT 'Scheduled',
    Notes          TEXT,
    CONSTRAINT PK_APPOINTMENT  PRIMARY KEY (Appointment_ID),
    CONSTRAINT FK_APPT_PATIENT FOREIGN KEY (Patient_ID)
        REFERENCES PATIENT(Patient_ID)        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT FK_APPT_DENTIST FOREIGN KEY (Dentist_ID)
        REFERENCES DENTIST(Staff_ID)          ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT FK_APPT_SLOT    FOREIGN KEY (Slot_ID)
        REFERENCES AVAILABILITY_SLOT(Slot_ID) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT CHK_APPT_Status CHECK (Status IN ('Scheduled','Confirmed','Completed','Cancelled')),
    CONSTRAINT CHK_APPT_Times  CHECK (End_Time > Start_Time)
);

-- ============================================================
-- 8. INVOICE  (BR6)
-- ============================================================
CREATE TABLE INVOICE (
    Invoice_ID     INT           NOT NULL AUTO_INCREMENT,
    Appointment_ID INT           NOT NULL UNIQUE,
    Total_Amt      DECIMAL(10,2) NOT NULL,
    Status         VARCHAR(20)   NOT NULL DEFAULT 'Unpaid',
    CONSTRAINT PK_INVOICE         PRIMARY KEY (Invoice_ID),
    CONSTRAINT FK_INVOICE_APPT    FOREIGN KEY (Appointment_ID)
        REFERENCES APPOINTMENT(Appointment_ID) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT CHK_INVOICE_Amt    CHECK (Total_Amt > 0),
    CONSTRAINT CHK_INVOICE_Status CHECK (Status IN ('Unpaid','Paid','Partial'))
);

-- ============================================================
-- 9. REMINDER  (BR7) – weak entity, composite PK
-- ============================================================
CREATE TABLE REMINDER (
    Reminder_ID     INT         NOT NULL AUTO_INCREMENT,
    Appointment_ID  INT         NOT NULL,
    Reminder_Type   VARCHAR(10) NOT NULL,
    Schedule_Time   DATETIME    NOT NULL,
    Sent_Time       DATETIME,
    Delivery_Status VARCHAR(10) NOT NULL DEFAULT 'Pending',
    CONSTRAINT PK_REMINDER        PRIMARY KEY (Reminder_ID, Appointment_ID),
    CONSTRAINT FK_REMINDER_APPT   FOREIGN KEY (Appointment_ID)
        REFERENCES APPOINTMENT(Appointment_ID) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT CHK_REMINDER_Type   CHECK (Reminder_Type   IN ('SMS','Email')),
    CONSTRAINT CHK_REMINDER_Status CHECK (Delivery_Status IN ('Pending','Sent','Failed'))
);

-- ============================================================
-- 10. MEDICAL_RECORD  (BR8)
--     Columns match EERD + X_File_References kept per requirement
--     Patient_ID FK kept for direct access per BR8 business rule
-- ============================================================
CREATE TABLE MEDICAL_RECORD (
    Record_ID         INT  NOT NULL AUTO_INCREMENT,
    Appointment_ID    INT  NOT NULL UNIQUE,
    Dentist_ID        INT  NOT NULL,
    Patient_ID        INT  NOT NULL,
    Visit_Date        DATE NOT NULL,
    Clinical_Notes    TEXT,
    X_File_References TEXT,             -- kept per project requirement (BR11 note)
    CONSTRAINT PK_MEDICAL_RECORD  PRIMARY KEY (Record_ID),
    CONSTRAINT FK_MED_REC_APPT    FOREIGN KEY (Appointment_ID)
        REFERENCES APPOINTMENT(Appointment_ID) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT FK_MED_REC_DENTIST FOREIGN KEY (Dentist_ID)
        REFERENCES DENTIST(Staff_ID)           ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT FK_MED_REC_PATIENT FOREIGN KEY (Patient_ID)
        REFERENCES PATIENT(Patient_ID)         ON DELETE RESTRICT ON UPDATE CASCADE
);

-- ============================================================
-- 11. TREATMENT_PLAN  (BR9)
-- ============================================================
CREATE TABLE TREATMENT_PLAN (
    Plan_ID       INT         NOT NULL AUTO_INCREMENT,
    Record_ID     INT         NOT NULL,
    Diagnosis     TEXT        NOT NULL,
    Status        VARCHAR(20) NOT NULL DEFAULT 'Pending',
    Creation_Date DATE        NOT NULL DEFAULT CURRENT_DATE,
    CONSTRAINT PK_TREATMENT_PLAN  PRIMARY KEY (Plan_ID),
    CONSTRAINT FK_PLAN_MED_RECORD FOREIGN KEY (Record_ID)
        REFERENCES MEDICAL_RECORD(Record_ID) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT CHK_PLAN_Status CHECK (Status IN ('Pending','In Progress','Completed','Cancelled'))
);

-- ============================================================
-- 12. TREATMENT_PROCEDURE  (BR10) – weak entity, composite PK
-- ============================================================
CREATE TABLE TREATMENT_PROCEDURE (
    Plan_ID        INT           NOT NULL,
    Procedure_Code VARCHAR(20)   NOT NULL,
    Procedure_Name VARCHAR(100)  NOT NULL,
    Cost           DECIMAL(10,2) NOT NULL,
    Tooth_Number   INT,
    CONSTRAINT PK_TREATMENT_PROC PRIMARY KEY (Plan_ID, Procedure_Code),
    CONSTRAINT FK_PROC_PLAN      FOREIGN KEY (Plan_ID)
        REFERENCES TREATMENT_PLAN(Plan_ID) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT CHK_PROC_Cost  CHECK (Cost >= 0),
    CONSTRAINT CHK_PROC_Tooth CHECK (Tooth_Number BETWEEN 1 AND 32)
);

-- ============================================================
-- 13. PRESCRIPTION  (BR11)
-- ============================================================
CREATE TABLE PRESCRIPTION (
    Prescription_ID    INT          NOT NULL AUTO_INCREMENT,
    Record_ID          INT          NOT NULL,
    Medication_Name    VARCHAR(100) NOT NULL,
    Dosage_Instruction TEXT         NOT NULL,
    Duration_Days      INT          NOT NULL,
    Issue_Date         DATE         NOT NULL,
    CONSTRAINT PK_PRESCRIPTION  PRIMARY KEY (Prescription_ID),
    CONSTRAINT FK_RX_MED_RECORD FOREIGN KEY (Record_ID)
        REFERENCES MEDICAL_RECORD(Record_ID) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT CHK_RX_Duration CHECK (Duration_Days > 0)
    -- BR11: Issue_Date must not be future; enforced by trigger trg_rx_issue_date
);


-- ============================================================
-- TRIGGERS
-- ============================================================
DELIMITER $$

-- BR5: block booking an already-booked slot
CREATE TRIGGER trg_slot_check_before_appt
BEFORE INSERT ON APPOINTMENT
FOR EACH ROW
BEGIN
    DECLARE v_booked BOOLEAN;
    SELECT Is_Booked INTO v_booked
    FROM AVAILABILITY_SLOT WHERE Slot_ID = NEW.Slot_ID;
    IF v_booked = TRUE THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Slot is already booked. Choose another slot.';
    END IF;
END$$

-- BR5: auto-mark slot as booked after appointment insert
CREATE TRIGGER trg_slot_mark_booked
AFTER INSERT ON APPOINTMENT
FOR EACH ROW
BEGIN
    UPDATE AVAILABILITY_SLOT SET Is_Booked = TRUE WHERE Slot_ID = NEW.Slot_ID;
END$$

-- BR5: release slot when appointment is cancelled
CREATE TRIGGER trg_slot_release_on_cancel
AFTER UPDATE ON APPOINTMENT
FOR EACH ROW
BEGIN
    IF NEW.Status = 'Cancelled' AND OLD.Status != 'Cancelled' THEN
        UPDATE AVAILABILITY_SLOT SET Is_Booked = FALSE WHERE Slot_ID = NEW.Slot_ID;
    END IF;
END$$

-- BR15: enforce valid appointment status lifecycle
--   Scheduled → Confirmed → Completed | Cancelled
CREATE TRIGGER trg_appt_status_lifecycle
BEFORE UPDATE ON APPOINTMENT
FOR EACH ROW
BEGIN
    IF OLD.Status = 'Cancelled' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Cannot change status of a Cancelled appointment.';
    END IF;
    IF OLD.Status = 'Completed' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Cannot change status of a Completed appointment.';
    END IF;
    IF OLD.Status = 'Scheduled' AND NEW.Status NOT IN ('Confirmed','Cancelled') THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Scheduled can only move to Confirmed or Cancelled.';
    END IF;
    IF OLD.Status = 'Confirmed' AND NEW.Status NOT IN ('Completed','Cancelled') THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Confirmed can only move to Completed or Cancelled.';
    END IF;
END$$

-- BR6: invoice only allowed for Completed appointments
CREATE TRIGGER trg_invoice_only_completed
BEFORE INSERT ON INVOICE
FOR EACH ROW
BEGIN
    DECLARE v_status VARCHAR(15);
    SELECT Status INTO v_status
    FROM APPOINTMENT WHERE Appointment_ID = NEW.Appointment_ID;
    IF v_status != 'Completed' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Invoice can only be created for a Completed appointment.';
    END IF;
END$$

-- BR7: reminder must be scheduled before the appointment date/time
CREATE TRIGGER trg_reminder_before_appt
BEFORE INSERT ON REMINDER
FOR EACH ROW
BEGIN
    DECLARE v_appt_dt DATETIME;
    SELECT TIMESTAMP(Appt_Date, Start_Time) INTO v_appt_dt
    FROM APPOINTMENT WHERE Appointment_ID = NEW.Appointment_ID;
    IF NEW.Schedule_Time >= v_appt_dt THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Reminder must be scheduled before the appointment date/time.';
    END IF;
END$$

-- BR11: Prescription Issue_Date must not be a future date
CREATE TRIGGER trg_rx_issue_date
BEFORE INSERT ON PRESCRIPTION
FOR EACH ROW
BEGIN
    IF NEW.Issue_Date > CURRENT_DATE THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Prescription Issue_Date cannot be a future date.';
    END IF;
END$$

-- BR1: USER Role must be 'Patient' before inserting into PATIENT
CREATE TRIGGER trg_user_role_patient
BEFORE INSERT ON PATIENT
FOR EACH ROW
BEGIN
    DECLARE v_role VARCHAR(10);
    SELECT Role INTO v_role FROM `USER` WHERE User_ID = NEW.Patient_ID;
    IF v_role != 'Patient' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'User Role must be Patient to register as PATIENT.';
    END IF;
END$$

-- BR1: USER Role must be 'Staff' before inserting into STAFF
CREATE TRIGGER trg_user_role_staff
BEFORE INSERT ON STAFF
FOR EACH ROW
BEGIN
    DECLARE v_role VARCHAR(10);
    SELECT Role INTO v_role FROM `USER` WHERE User_ID = NEW.Staff_ID;
    IF v_role != 'Staff' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'User Role must be Staff to register as STAFF.';
    END IF;
END$$

DELIMITER ;


-- ============================================================
-- SAMPLE DATA
-- ============================================================

-- USER (auto-generates User_ID 1-7)
INSERT INTO `USER` (Username, Password_Hash, Role) VALUES
('ali.raza',       SHA2('pass123',256), 'Patient'),  -- User_ID = 1
('fatima.khan',    SHA2('pass123',256), 'Patient'),  -- User_ID = 2
('zainab.hussain', SHA2('pass123',256), 'Patient'),  -- User_ID = 3
('dr.tariq',       SHA2('pass123',256), 'Staff'),    -- User_ID = 4
('dr.sara',        SHA2('pass123',256), 'Staff'),    -- User_ID = 5
('admin.john',     SHA2('pass123',256), 'Staff'),    -- User_ID = 6
('admin.maria',    SHA2('pass123',256), 'Staff');    -- User_ID = 7

-- PATIENT (Patient_ID = User_ID — same value, no separate sequence)
INSERT INTO PATIENT (Patient_ID, First_Name, Last_Name, DOB, Phone, Email, Emergency_Contact) VALUES
(1, 'Ali',    'Raza',    '1990-03-15', '03001234567', 'ali.raza@email.com',    'Amina Raza – 03009876543'),
(2, 'Fatima', 'Khan',    '1995-07-22', '03112345678', 'fatima.khan@email.com', 'Bilal Khan – 03111234567'),
(3, 'Zainab', 'Hussain', '2015-11-05', '03221234567', 'zainab@email.com',      'Nida Hussain – 03219876543');

-- STAFF (Staff_ID = User_ID — same value)
INSERT INTO STAFF (Staff_ID, First_Name, Last_Name, Email, Hire_Date, Salary) VALUES
(4, 'Tariq', 'Mehmood',  'tariq@clinic.com',  '2018-01-15', 120000.00),  -- Dentist
(5, 'Sara',  'Ahmed',    'sara@clinic.com',   '2019-06-01', 110000.00),  -- Dentist
(6, 'John',  'Malik',    'john@clinic.com',   '2020-03-10',  55000.00),  -- Admin
(7, 'Maria', 'Siddiqui', 'maria@clinic.com',  '2021-09-01',  50000.00); -- Admin

-- DENTIST (Staff_ID = 4 and 5)
INSERT INTO DENTIST (Staff_ID, License_Number, Specialization, Experience_Years, Status) VALUES
(4, 'LIC-10045', 'Endodontist',  8, 'Active'),
(5, 'LIC-20088', 'Orthodontist', 5, 'Active');

-- ADMINISTRATIVE_STAFF (Staff_ID = 6 and 7)
INSERT INTO ADMINISTRATIVE_STAFF (Staff_ID, Shift_Type, Job_Title) VALUES
(6, 'Morning', 'Receptionist'),
(7, 'Evening', 'Office Manager');

-- AVAILABILITY_SLOT
INSERT INTO AVAILABILITY_SLOT (Dentist_ID, Work_Date, Start_Time, End_Time, Is_Booked) VALUES
(4, '2026-06-10', '09:00', '09:30', FALSE),
(4, '2026-06-10', '10:00', '10:30', FALSE),
(4, '2026-06-11', '09:00', '09:30', FALSE),
(5, '2026-06-10', '11:00', '11:45', FALSE),
(5, '2026-06-12', '14:00', '14:45', FALSE);

-- APPOINTMENT (triggers auto-mark slots as booked)
INSERT INTO APPOINTMENT (Patient_ID, Dentist_ID, Slot_ID, Appt_Date, Start_Time, End_Time, Status, Notes) VALUES
(1, 4, 1, '2026-06-10', '09:00', '09:30', 'Scheduled', 'Root canal follow-up'),
(2, 5, 4, '2026-06-10', '11:00', '11:45', 'Scheduled', 'Braces tightening'),
(3, 4, 3, '2026-06-11', '09:00', '09:30', 'Scheduled', 'Extraction consultation');

-- Advance appointment 1 through lifecycle for demo
UPDATE APPOINTMENT SET Status = 'Confirmed' WHERE Appointment_ID = 1;
UPDATE APPOINTMENT SET Status = 'Completed' WHERE Appointment_ID = 1;

-- INVOICE (only for completed appointment 1)
INSERT INTO INVOICE (Appointment_ID, Total_Amt, Status) VALUES
(1, 8500.00, 'Paid');

-- REMINDER
INSERT INTO REMINDER (Appointment_ID, Reminder_Type, Schedule_Time, Delivery_Status) VALUES
(2, 'SMS',   '2026-06-09 10:00:00', 'Pending'),
(2, 'Email', '2026-06-09 12:00:00', 'Pending'),
(3, 'SMS',   '2026-06-10 08:00:00', 'Pending');

-- MEDICAL_RECORD
INSERT INTO MEDICAL_RECORD (Appointment_ID, Dentist_ID, Patient_ID, Visit_Date, Clinical_Notes, X_File_References) VALUES
(1, 4, 1, '2026-06-10', 'Root canal completed on tooth 16. No complications.',
 'xrays/ali_raza_periapical_2026.jpg');

-- TREATMENT_PLAN
INSERT INTO TREATMENT_PLAN (Record_ID, Diagnosis, Status, Creation_Date) VALUES
(1, 'Periapical abscess on tooth 16 requiring root canal treatment.', 'Completed', '2026-06-01');

-- TREATMENT_PROCEDURE (composite PK: Plan_ID + Procedure_Code)
INSERT INTO TREATMENT_PROCEDURE (Plan_ID, Procedure_Code, Procedure_Name, Cost, Tooth_Number) VALUES
(1, 'RCT-001', 'Root Canal Treatment',   7000.00, 16),
(1, 'CAP-001', 'Porcelain Crown Fitting', 1500.00, 16);

-- PRESCRIPTION
INSERT INTO PRESCRIPTION (Record_ID, Medication_Name, Dosage_Instruction, Duration_Days, Issue_Date) VALUES
(1, 'Amoxicillin', '500mg – three times daily after meals', 5, '2026-06-01'),
(1, 'Ibuprofen',   '400mg – twice daily with food',         3, '2026-06-01');


-- ============================================================
-- QUERIES
-- ============================================================

-- Q1: All patients with emergency contacts
SELECT
    p.Patient_ID,
    CONCAT(p.First_Name, ' ', p.Last_Name) AS Patient_Name,
    p.DOB, p.Phone, p.Email, p.Emergency_Contact
FROM PATIENT p
ORDER BY p.Last_Name, p.First_Name;

-- Q2: Upcoming scheduled/confirmed appointments
SELECT
    a.Appointment_ID,
    CONCAT(p.First_Name, ' ', p.Last_Name) AS Patient_Name,
    CONCAT(s.First_Name, ' ', s.Last_Name) AS Dentist_Name,
    d.Specialization, a.Appt_Date, a.Start_Time, a.End_Time, a.Status
FROM APPOINTMENT a
JOIN PATIENT p ON a.Patient_ID = p.Patient_ID
JOIN DENTIST d ON a.Dentist_ID = d.Staff_ID
JOIN STAFF   s ON d.Staff_ID   = s.Staff_ID
WHERE a.Status IN ('Scheduled','Confirmed')
ORDER BY a.Appt_Date, a.Start_Time;

-- Q3: Revenue per dentist (completed appointments only)
SELECT
    CONCAT(s.First_Name, ' ', s.Last_Name) AS Dentist_Name,
    d.Specialization,
    COUNT(DISTINCT a.Appointment_ID)        AS Total_Appointments,
    SUM(tp.Cost)                            AS Total_Revenue
FROM DENTIST d
JOIN STAFF              s   ON d.Staff_ID       = s.Staff_ID
JOIN APPOINTMENT        a   ON d.Staff_ID       = a.Dentist_ID AND a.Status = 'Completed'
JOIN MEDICAL_RECORD     mr  ON a.Appointment_ID = mr.Appointment_ID
JOIN TREATMENT_PLAN     tpl ON mr.Record_ID     = tpl.Plan_ID
JOIN TREATMENT_PROCEDURE tp  ON tpl.Plan_ID     = tp.Plan_ID
GROUP BY d.Staff_ID, s.First_Name, s.Last_Name, d.Specialization
ORDER BY Total_Revenue DESC;

-- Q4: Unpaid or partial invoices
SELECT
    CONCAT(p.First_Name, ' ', p.Last_Name) AS Patient_Name,
    p.Phone, i.Invoice_ID, i.Total_Amt, i.Status
FROM INVOICE i
JOIN APPOINTMENT a ON i.Appointment_ID = a.Appointment_ID
JOIN PATIENT     p ON a.Patient_ID     = p.Patient_ID
WHERE i.Status IN ('Unpaid','Partial')
ORDER BY i.Total_Amt DESC;

-- Q5: Full appointment history for Patient 1
SELECT
    a.Appointment_ID, a.Appt_Date, a.Start_Time, a.Status,
    mr.Clinical_Notes,
    tp.Procedure_Code, tp.Procedure_Name, tp.Cost,
    pr.Medication_Name, pr.Dosage_Instruction, pr.Duration_Days
FROM APPOINTMENT a
LEFT JOIN MEDICAL_RECORD     mr  ON a.Appointment_ID = mr.Appointment_ID
LEFT JOIN TREATMENT_PLAN     tpl ON mr.Record_ID      = tpl.Plan_ID
LEFT JOIN TREATMENT_PROCEDURE tp  ON tpl.Plan_ID      = tp.Plan_ID
LEFT JOIN PRESCRIPTION       pr  ON mr.Record_ID      = pr.Record_ID
WHERE a.Patient_ID = 1
ORDER BY a.Appt_Date;

-- Q6: Open availability slots with dentist name
SELECT
    CONCAT(s.First_Name, ' ', s.Last_Name) AS Dentist_Name,
    d.Specialization,
    av.Slot_ID, av.Work_Date, av.Start_Time, av.End_Time,
    IF(av.Is_Booked, 'YES', 'NO')           AS Is_Booked
FROM AVAILABILITY_SLOT av
JOIN DENTIST d ON av.Dentist_ID = d.Staff_ID
JOIN STAFF   s ON d.Staff_ID    = s.Staff_ID
WHERE av.Is_Booked = FALSE
ORDER BY av.Work_Date, av.Start_Time;

-- Q7: All prescriptions with patient and treating dentist
SELECT
    a.Appointment_ID,
    CONCAT(p.First_Name, ' ', p.Last_Name) AS Patient_Name,
    CONCAT(s.First_Name, ' ', s.Last_Name) AS Dentist_Name,
    a.Appt_Date, pr.Medication_Name, pr.Dosage_Instruction,
    pr.Duration_Days, pr.Issue_Date
FROM PRESCRIPTION pr
JOIN MEDICAL_RECORD mr ON pr.Record_ID      = mr.Record_ID
JOIN APPOINTMENT    a  ON mr.Appointment_ID = a.Appointment_ID
JOIN PATIENT        p  ON a.Patient_ID      = p.Patient_ID
JOIN DENTIST        d  ON mr.Dentist_ID     = d.Staff_ID
JOIN STAFF          s  ON d.Staff_ID        = s.Staff_ID
ORDER BY a.Appt_Date;

-- Q8: Treatment procedure statistics
SELECT
    Procedure_Name,
    COUNT(*)  AS Times_Performed,
    AVG(Cost) AS Avg_Cost,
    MIN(Cost) AS Min_Cost,
    MAX(Cost) AS Max_Cost,
    SUM(Cost) AS Total_Revenue
FROM TREATMENT_PROCEDURE
GROUP BY Procedure_Name
ORDER BY Total_Revenue DESC;

-- Q9: Pending reminders
SELECT
    r.Reminder_ID, r.Appointment_ID,
    CONCAT(p.First_Name, ' ', p.Last_Name) AS Patient_Name,
    p.Phone, p.Email,
    a.Appt_Date, a.Start_Time,
    r.Reminder_Type, r.Schedule_Time, r.Delivery_Status
FROM REMINDER r
JOIN APPOINTMENT a ON r.Appointment_ID = a.Appointment_ID
JOIN PATIENT     p ON a.Patient_ID     = p.Patient_ID
WHERE r.Delivery_Status = 'Pending'
ORDER BY r.Schedule_Time;

-- Q10: Treatment plans with procedures per medical record
SELECT
    mr.Record_ID,
    CONCAT(p.First_Name, ' ', p.Last_Name) AS Patient_Name,
    tpl.Plan_ID, tpl.Diagnosis, tpl.Status AS Plan_Status,
    tp.Procedure_Code, tp.Procedure_Name, tp.Cost, tp.Tooth_Number
FROM MEDICAL_RECORD      mr
JOIN PATIENT             p   ON mr.Patient_ID = p.Patient_ID
JOIN TREATMENT_PLAN      tpl ON mr.Record_ID  = tpl.Plan_ID
JOIN TREATMENT_PROCEDURE tp  ON tpl.Plan_ID   = tp.Plan_ID
ORDER BY mr.Record_ID, tpl.Plan_ID, tp.Procedure_Code;

-- Q11: Dentist workload summary
SELECT
    CONCAT(s.First_Name, ' ', s.Last_Name)                  AS Dentist_Name,
    d.Specialization, d.License_Number,
    COUNT(a.Appointment_ID)                                  AS Total_Appointments,
    SUM(CASE WHEN a.Status='Completed' THEN 1 ELSE 0 END)   AS Completed,
    SUM(CASE WHEN a.Status='Cancelled' THEN 1 ELSE 0 END)   AS Cancelled
FROM DENTIST d
JOIN STAFF s ON d.Staff_ID = s.Staff_ID
LEFT JOIN APPOINTMENT a ON d.Staff_ID = a.Dentist_ID
GROUP BY d.Staff_ID, s.First_Name, s.Last_Name, d.Specialization, d.License_Number
ORDER BY Total_Appointments DESC;

-- Q12: Monthly appointment and revenue summary
SELECT
    YEAR(a.Appt_Date)                                        AS Year,
    MONTH(a.Appt_Date)                                       AS Month,
    COUNT(a.Appointment_ID)                                  AS Total_Appointments,
    SUM(CASE WHEN a.Status='Completed' THEN 1 ELSE 0 END)   AS Completed,
    SUM(CASE WHEN a.Status='Cancelled' THEN 1 ELSE 0 END)   AS Cancelled,
    IFNULL(SUM(i.Total_Amt), 0)                             AS Monthly_Revenue
FROM APPOINTMENT a
LEFT JOIN INVOICE i ON a.Appointment_ID = i.Appointment_ID
GROUP BY YEAR(a.Appt_Date), MONTH(a.Appt_Date)
ORDER BY Year, Month;

-- Q13: X-ray file references per patient
SELECT
    CONCAT(p.First_Name, ' ', p.Last_Name) AS Patient_Name,
    a.Appt_Date, mr.X_File_References, mr.Clinical_Notes
FROM MEDICAL_RECORD mr
JOIN PATIENT     p ON mr.Patient_ID     = p.Patient_ID
JOIN APPOINTMENT a ON mr.Appointment_ID = a.Appointment_ID
WHERE mr.X_File_References IS NOT NULL
ORDER BY a.Appt_Date DESC;
