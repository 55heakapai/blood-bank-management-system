-- CREATE TABLE donor_details (
--   donor_id NUMBER PRIMARY KEY,
--   donor_name VARCHAR2(50) NOT NULL,
--   donor_number VARCHAR2(10) NOT NULL,
--   donor_mail VARCHAR2(50),
--   donor_age NUMBER(3) NOT NULL,
--   donor_gender VARCHAR2(10) NOT NULL,
--   donor_blood VARCHAR2(10) NOT NULL,
--   donor_address VARCHAR2(100) NOT NULL
-- );

-- CREATE SEQUENCE donor_seq START WITH 1 INCREMENT BY 1;

-- CREATE OR REPLACE TRIGGER trg_donor_id
-- BEFORE INSERT ON donor_details
-- FOR EACH ROW
-- BEGIN
--   SELECT donor_seq.NEXTVAL INTO :NEW.donor_id FROM dual;
-- END;
-- /
-- -- Switch to your schema
-- ALTER SESSION SET CURRENT_SCHEMA = blood_donation;

-- -- DONOR DETAILS TABLE
-- CREATE TABLE donor_details (
--   donor_id NUMBER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
--   donor_name VARCHAR2(50) NOT NULL,
--   donor_number VARCHAR2(10) NOT NULL,
--   donor_mail VARCHAR2(50),
--   donor_age NUMBER(3) NOT NULL,
--   donor_gender VARCHAR2(10) NOT NULL,
--   donor_blood VARCHAR2(10) NOT NULL,
--   donor_address VARCHAR2(100) NOT NULL
-- );

-- -- ADMIN INFO
-- CREATE TABLE admin_info (
--   admin_id NUMBER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
--   admin_name VARCHAR2(50) NOT NULL,
--   admin_username VARCHAR2(50) NOT NULL UNIQUE,
--   admin_password VARCHAR2(50) NOT NULL
-- );

-- INSERT INTO admin_info (admin_name, admin_username, admin_password)
-- VALUES ('Varun', 'varunsardana004', '123');

-- -- BLOOD TABLE
-- CREATE TABLE blood (
--   blood_id NUMBER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
--   blood_group VARCHAR2(10) NOT NULL
-- );

-- INSERT INTO blood (blood_group) VALUES ('B+');
-- INSERT INTO blood (blood_group) VALUES ('B-');
-- INSERT INTO blood (blood_group) VALUES ('A+');
-- INSERT INTO blood (blood_group) VALUES ('O+');
-- INSERT INTO blood (blood_group) VALUES ('O-');
-- INSERT INTO blood (blood_group) VALUES ('A-');
-- INSERT INTO blood (blood_group) VALUES ('AB+');
-- INSERT INTO blood (blood_group) VALUES ('AB-');

-- -- CONTACT INFO
-- CREATE TABLE contact_info (
--   contact_id NUMBER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
--   contact_address VARCHAR2(100) NOT NULL,
--   contact_mail VARCHAR2(50) NOT NULL,
--   contact_phone VARCHAR2(100) NOT NULL
-- );

-- INSERT INTO contact_info (contact_address, contact_mail, contact_phone)
-- VALUES ('Hisar, Haryana(125001)', 'bloodbank@gmail.com', '7056550477');

-- -- PAGES
-- CREATE TABLE pages (
--   page_id NUMBER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
--   page_name VARCHAR2(255) NOT NULL,
--   page_type VARCHAR2(50) UNIQUE NOT NULL,
--   page_data CLOB NOT NULL
-- );

-- -- CONTACT QUERY
-- CREATE TABLE contact_query (
--   query_id NUMBER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
--   query_name VARCHAR2(100) NOT NULL,
--   query_mail VARCHAR2(120) NOT NULL,
--   query_number VARCHAR2(11) NOT NULL,
--   query_message CLOB NOT NULL,
--   query_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
--   query_status NUMBER(1)
-- );

-- -- QUERY STATUS TABLE
-- CREATE TABLE query_stat (
--   id NUMBER PRIMARY KEY,
--   query_type VARCHAR2(45) NOT NULL
-- );

-- INSERT INTO query_stat VALUES (1, 'Read');
-- INSERT INTO query_stat VALUES (2, 'Pending');
-- Drop old tables if they exist
-- TABLE: ADMIN_INFO
-- ===========================================
-- BLOOD BANK DATABASE (Oracle Compatible)
-- ===========================================

-- ===========================================
-- BLOOD BANK DATABASE (Oracle Compatible)
-- ===========================================

ALTER SESSION SET NLS_DATE_FORMAT = 'DD-MM-YYYY';

--------------------------------------------------------
-- ADMIN TABLE
--------------------------------------------------------
CREATE TABLE admin_info (
  admin_id NUMBER PRIMARY KEY,
  admin_name VARCHAR2(100),
  admin_username VARCHAR2(50),
  admin_password VARCHAR2(50)
);

CREATE SEQUENCE admin_seq START WITH 1 INCREMENT BY 1;

CREATE OR REPLACE TRIGGER admin_trigger
BEFORE INSERT ON admin_info
FOR EACH ROW
BEGIN
  :NEW.admin_id := admin_seq.NEXTVAL;
END;
/

INSERT INTO admin_info (admin_name, admin_username, admin_password)
VALUES ('Admin', 'admin', 'admin');

--------------------------------------------------------
-- BLOOD TABLE
--------------------------------------------------------
CREATE TABLE blood (
  blood_id NUMBER PRIMARY KEY,
  blood_group VARCHAR2(10)
);

CREATE SEQUENCE blood_seq START WITH 1 INCREMENT BY 1;

CREATE OR REPLACE TRIGGER blood_trigger
BEFORE INSERT ON blood
FOR EACH ROW
BEGIN
  :NEW.blood_id := blood_seq.NEXTVAL;
END;
/

INSERT INTO blood (blood_group) VALUES ('A+');
INSERT INTO blood (blood_group) VALUES ('A-');
INSERT INTO blood (blood_group) VALUES ('B+');
INSERT INTO blood (blood_group) VALUES ('B-');
INSERT INTO blood (blood_group) VALUES ('O+');
INSERT INTO blood (blood_group) VALUES ('O-');
INSERT INTO blood (blood_group) VALUES ('AB+');
INSERT INTO blood (blood_group) VALUES ('AB-');

--------------------------------------------------------
-- DONOR DETAILS
--------------------------------------------------------
CREATE TABLE donor_details (
  donor_id NUMBER PRIMARY KEY,
  donor_name VARCHAR2(100),
  donor_blood NUMBER REFERENCES blood(blood_id),
  donor_number VARCHAR2(15),
  donor_gender VARCHAR2(10),
  donor_age NUMBER,
  donor_address VARCHAR2(200)
);

CREATE SEQUENCE donor_seq START WITH 1 INCREMENT BY 1;

CREATE OR REPLACE TRIGGER donor_trigger
BEFORE INSERT ON donor_details
FOR EACH ROW
BEGIN
  :NEW.donor_id := donor_seq.NEXTVAL;
END;
/

INSERT INTO donor_details (donor_name, donor_blood, donor_number, donor_gender, donor_age, donor_address)
VALUES ('Ravi Kumar', 1, '9876543210', 'Male', 29, 'Nagpur');

INSERT INTO donor_details (donor_name, donor_blood, donor_number, donor_gender, donor_age, donor_address)
VALUES ('Sneha Patil', 2, '9123456780', 'Female', 25, 'Pune');

--------------------------------------------------------
-- CONTACT INFO
--------------------------------------------------------
CREATE TABLE contact_info (
  contact_id NUMBER PRIMARY KEY,
  contact_address VARCHAR2(200),
  contact_mail VARCHAR2(100),
  contact_phone VARCHAR2(15)
);

CREATE SEQUENCE contact_seq START WITH 1 INCREMENT BY 1;

CREATE OR REPLACE TRIGGER contact_trigger
BEFORE INSERT ON contact_info
FOR EACH ROW
BEGIN
  :NEW.contact_id := contact_seq.NEXTVAL;
END;
/

INSERT INTO contact_info (contact_address, contact_mail, contact_phone)
VALUES ('Nagpur Blood Bank', 'info@bloodbank.org', '9876543210');

--------------------------------------------------------
-- PAGES TABLE
--------------------------------------------------------
CREATE TABLE pages (
  page_id NUMBER PRIMARY KEY,
  page_type VARCHAR2(50),
  page_data CLOB
);

CREATE SEQUENCE page_seq START WITH 1 INCREMENT BY 1;

CREATE OR REPLACE TRIGGER page_trigger
BEFORE INSERT ON pages
FOR EACH ROW
BEGIN
  :NEW.page_id := page_seq.NEXTVAL;
END;
/

INSERT INTO pages (page_type, page_data)
VALUES ('needforblood', 'Every 2 seconds someone needs blood.');

INSERT INTO pages (page_type, page_data)
VALUES ('bloodtips', 'Eat healthy and stay hydrated before donating.');

INSERT INTO pages (page_type, page_data)
VALUES ('whoyouhelp', q'[Every blood donor is a lifesaver. Your donation can help:

 Accident and trauma victims who lose large amounts of blood.
 Cancer patients undergoing chemotherapy.
 Mothers suffering complications during childbirth.
 Children with severe anemia and thalassemia.
 Patients undergoing major surgeries and transplants.

Your small act of kindness gives someone a second chance at life.
Donate blood. Save lives.]');

UPDATE pages
SET page_data = q'[Every blood donor is a lifesaver. Your donation can help:

 Accident and trauma victims who lose large amounts of blood.
 Cancer patients undergoing chemotherapy.
 Mothers suffering complications during childbirth.
 Children with severe anemia and thalassemia.
 Patients undergoing major surgeries and transplants.

Your small act of kindness gives someone a second chance at life.
Donate blood. Save lives.]'
WHERE page_type = 'whoyouhelp';

COMMIT;

--------------------------------------------------------
-- QUERY STATUS
--------------------------------------------------------
CREATE TABLE query_stat (
  query_id NUMBER PRIMARY KEY,
  query_status VARCHAR2(50)
);

INSERT INTO query_stat VALUES (1, 'Read');
INSERT INTO query_stat VALUES (2, 'Pending');

COMMIT;
