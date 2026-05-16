-- =========================================================================
-- Ivor Paine Memorial Hospital Database System 
-- CS204 Database Systems - SP26 Lab Project
-- Ammar Bin Omar - Haris Zahid Abbasi - Hassaan Amin - Shahmeer Jadoon
--     i240500    -       i240643      -   i240880    -     i240879
-- =========================================================================

USE master;
GO

IF EXISTS (SELECT name FROM sys.databases WHERE name = N'IvorPaineHospital')
    DROP DATABASE IvorPaineHospital;
GO

CREATE DATABASE IvorPaineHospital;
GO

USE IvorPaineHospital;
GO

-- TABLE: SPECIALTY
CREATE TABLE SPECIALTY (
    SName       VARCHAR(50)     NOT NULL,
    CONSTRAINT PK_SPECIALTY PRIMARY KEY (SName)
);
GO

-- TABLE: WARD
CREATE TABLE WARD (
    WName       VARCHAR(50)     NOT NULL,
    SName       VARCHAR(50)     NOT NULL,
    CONSTRAINT PK_WARD PRIMARY KEY (WName),
    CONSTRAINT FK_Ward_Specialty FOREIGN KEY (SName) REFERENCES SPECIALTY(SName)
);
GO

-- TABLE: BED
CREATE TABLE BED (
    BNo         INT             NOT NULL,
    WName       VARCHAR(50)     NOT NULL,
    CONSTRAINT PK_BED PRIMARY KEY (BNo, WName),
    CONSTRAINT FK_Bed_Ward FOREIGN KEY (WName) REFERENCES WARD(WName)
);
GO

-- TABLE: DOCTOR
CREATE TABLE DOCTOR (
    DNo             INT             NOT NULL    IDENTITY(1,1),
    Doctor_Name     VARCHAR(100)    NOT NULL,
    DOJ             DATE            NOT NULL,
    Position        VARCHAR(50)     NOT NULL,
    ConsultantDNo   INT             NULL,
    CONSTRAINT PK_DOCTOR PRIMARY KEY (DNo),
    CONSTRAINT FK_Doctor_Consultant FOREIGN KEY (ConsultantDNo) REFERENCES DOCTOR(DNo)
);
GO

-- TABLE: DOCTOR_PhoneNo  (multi-valued attribute of DOCTOR)
CREATE TABLE DOCTOR_PhoneNo (
    DNo         INT             NOT NULL,
    PhoneNo     VARCHAR(20)     NOT NULL,
    CONSTRAINT PK_DOCTOR_PhoneNo PRIMARY KEY (DNo, PhoneNo),
    CONSTRAINT FK_DPhoneNo_Doctor FOREIGN KEY (DNo) REFERENCES DOCTOR(DNo)
);
GO

-- TABLE: PExperience  (multi-valued composite attribute of DOCTOR)
CREATE TABLE PExperience (
    DNo             INT             NOT NULL,
    Position        VARCHAR(100)    NOT NULL,
    FromDate        DATE            NOT NULL,
    ToDate          DATE            NULL,
    Establishment   VARCHAR(150)    NOT NULL,
    CONSTRAINT PK_PExperience PRIMARY KEY (DNo, Position, FromDate),
    CONSTRAINT FK_PExp_Doctor FOREIGN KEY (DNo) REFERENCES DOCTOR(DNo)
);
GO

-- TABLE: PERFORMANCE_RECORD  (weak entity of DOCTOR)
CREATE TABLE PERFORMANCE_RECORD (
    DNo         INT             NOT NULL,
    Grade       VARCHAR(5)      NOT NULL,
    Date        DATE            NOT NULL,
    CONSTRAINT PK_PERF_RECORD PRIMARY KEY (DNo, Date),
    CONSTRAINT FK_PerfRec_Doctor FOREIGN KEY (DNo) REFERENCES DOCTOR(DNo)
);
GO

-- TABLE: NURSE
CREATE TABLE NURSE (
    NID             INT             NOT NULL    IDENTITY(1,1),
    NName           VARCHAR(100)    NOT NULL,
    Address         VARCHAR(200)    NOT NULL,
    Qualification   VARCHAR(100)    NOT NULL,
    WName           VARCHAR(50)     NOT NULL,
    CONSTRAINT PK_NURSE PRIMARY KEY (NID),
    CONSTRAINT FK_Nurse_Ward FOREIGN KEY (WName) REFERENCES WARD(WName)
);
GO

-- TABLE: NURSE_PhoneNo  (multi-valued attribute of NURSE)
CREATE TABLE NURSE_PhoneNo (
    NID         INT             NOT NULL,
    PhoneNo     VARCHAR(20)     NOT NULL,
    CONSTRAINT PK_NURSE_PhoneNo PRIMARY KEY (NID, PhoneNo),
    CONSTRAINT FK_NPhoneNo_Nurse FOREIGN KEY (NID) REFERENCES NURSE(NID)
);
GO

-- TABLE: DAY_SISTER  (subtype of NURSE)
CREATE TABLE DAY_SISTER (
    NID         INT             NOT NULL,
    DSNo        INT             NOT NULL    UNIQUE,
    CONSTRAINT PK_DAY_SISTER PRIMARY KEY (NID),
    CONSTRAINT FK_DaySister_Nurse FOREIGN KEY (NID) REFERENCES NURSE(NID)
);
GO

-- TABLE: NIGHT_SISTER  (subtype of NURSE)
CREATE TABLE NIGHT_SISTER (
    NID         INT             NOT NULL,
    NSNo        INT             NOT NULL    UNIQUE,
    CONSTRAINT PK_NIGHT_SISTER PRIMARY KEY (NID),
    CONSTRAINT FK_NightSister_Nurse FOREIGN KEY (NID) REFERENCES NURSE(NID)
);
GO

-- TABLE: STAFF_NURSE  (subtype of NURSE)
CREATE TABLE STAFF_NURSE (
    NID         INT             NOT NULL,
    SNo         INT             NOT NULL    UNIQUE,
    CONSTRAINT PK_STAFF_NURSE PRIMARY KEY (NID),
    CONSTRAINT FK_StaffNurse_Nurse FOREIGN KEY (NID) REFERENCES NURSE(NID)
);
GO

-- TABLE: NON_REG_NURSE  (subtype of NURSE)
CREATE TABLE NON_REG_NURSE (
    NID         INT             NOT NULL,
    NRNo        INT             NOT NULL    UNIQUE,
    CONSTRAINT PK_NON_REG_NURSE PRIMARY KEY (NID),
    CONSTRAINT FK_NonRegNurse_Nurse FOREIGN KEY (NID) REFERENCES NURSE(NID)
);
GO

-- TABLE: CARE_UNIT
CREATE TABLE CARE_UNIT (
    CUNo            VARCHAR(20)     NOT NULL,
    WName           VARCHAR(50)     NOT NULL,
    NID_Incharge    INT             NULL,
    CONSTRAINT PK_CARE_UNIT PRIMARY KEY (CUNo),
    CONSTRAINT FK_CareUnit_Ward       FOREIGN KEY (WName)        REFERENCES WARD(WName),
    CONSTRAINT FK_CareUnit_StaffNurse FOREIGN KEY (NID_Incharge) REFERENCES STAFF_NURSE(NID)
);
GO

-- TABLE: PATIENT
CREATE TABLE PATIENT (
    PNo             INT             NOT NULL    IDENTITY(1,1),
    Patient_Name    VARCHAR(100)    NOT NULL,
    DOB             DATE            NOT NULL,
    BNo             INT             NOT NULL,
    WName           VARCHAR(50)     NOT NULL,
    CUNo            VARCHAR(20)     NULL,
    DNo             INT             NULL,
    CONSTRAINT PK_PATIENT PRIMARY KEY (PNo),
    CONSTRAINT FK_Patient_Bed      FOREIGN KEY (BNo, WName) REFERENCES BED(BNo, WName),
    CONSTRAINT FK_Patient_CareUnit FOREIGN KEY (CUNo)       REFERENCES CARE_UNIT(CUNo),
    CONSTRAINT FK_Patient_Doctor   FOREIGN KEY (DNo)        REFERENCES DOCTOR(DNo)
);
GO

-- TABLE: PATIENT_PhoneNo  (multi-valued attribute of PATIENT)
CREATE TABLE PATIENT_PhoneNo (
    PNo         INT             NOT NULL,
    PhoneNo     VARCHAR(20)     NOT NULL,
    CONSTRAINT PK_PATIENT_PhoneNo PRIMARY KEY (PNo, PhoneNo),
    CONSTRAINT FK_PPhoneNo_Patient FOREIGN KEY (PNo) REFERENCES PATIENT(PNo)
);
GO

-- TABLE: PATIENT_DOCTOR  (M:N)
CREATE TABLE PATIENT_DOCTOR (
    PNo         INT             NOT NULL,
    DNo         INT             NOT NULL,
    CONSTRAINT PK_PATIENT_DOCTOR PRIMARY KEY (PNo, DNo),
    CONSTRAINT FK_PDDoc_Patient FOREIGN KEY (PNo) REFERENCES PATIENT(PNo),
    CONSTRAINT FK_PDDoc_Doctor  FOREIGN KEY (DNo) REFERENCES DOCTOR(DNo)
);
GO

-- TABLE: COMPLAINT
CREATE TABLE COMPLAINT (
    CCode           INT             NOT NULL    IDENTITY(1,1),
    Description     VARCHAR(300)    NOT NULL,
    CONSTRAINT PK_COMPLAINT PRIMARY KEY (CCode)
);
GO

-- TABLE: TREATMENT
CREATE TABLE TREATMENT (
    TCode           INT             NOT NULL    IDENTITY(1,1),
    Description     VARCHAR(300)    NOT NULL,
    CONSTRAINT PK_TREATMENT PRIMARY KEY (TCode)
);
GO

-- TABLE: MedicalHistory
CREATE TABLE MedicalHistory (
    PNo             INT             NOT NULL,
    StartDate       DATE            NOT NULL,
    EndDate         DATE            NULL,
    DNo_Oversees    INT             NOT NULL,
    CCode           INT             NOT NULL,
    TCode           INT             NOT NULL,
    CONSTRAINT PK_MedicalHistory PRIMARY KEY (PNo, StartDate),
    CONSTRAINT FK_MH_Patient   FOREIGN KEY (PNo)          REFERENCES PATIENT(PNo),
    CONSTRAINT FK_MH_Doctor    FOREIGN KEY (DNo_Oversees) REFERENCES DOCTOR(DNo),
    CONSTRAINT FK_MH_Complaint FOREIGN KEY (CCode)        REFERENCES COMPLAINT(CCode),
    CONSTRAINT FK_MH_Treatment FOREIGN KEY (TCode)        REFERENCES TREATMENT(TCode)
);
GO

-- TABLE: DOC_ASSIGNED
CREATE TABLE DOC_ASSIGNED (
    DNo         INT             NOT NULL,
    DCon        VARCHAR(100)    NULL,
    Specialty   VARCHAR(50)     NULL,
    PNo         INT             NULL,
    CONSTRAINT PK_DOC_ASSIGNED PRIMARY KEY (DNo),
    CONSTRAINT FK_DA_Doctor    FOREIGN KEY (DNo)      REFERENCES DOCTOR(DNo),
    CONSTRAINT FK_DA_Patient   FOREIGN KEY (PNo)      REFERENCES PATIENT(PNo),
    CONSTRAINT FK_DA_Specialty FOREIGN KEY (Specialty) REFERENCES SPECIALTY(SName)
);
GO

PRINT '============================================================';
PRINT 'All tables and constraints created successfully.';
PRINT '============================================================';
GO