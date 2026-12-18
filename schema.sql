-- Student Project Proposal Portal - database setup
-- On XAMPP: open phpMyAdmin, run the two lines below first.
-- On the hosting site the database already exists, so skip them,
-- select your database and import only the CREATE TABLE part.

-- CREATE DATABASE IF NOT EXISTS proposaldb;
-- USE proposaldb;

CREATE TABLE IF NOT EXISTS proposals (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    leader_name       VARCHAR(100)  NOT NULL,
    usn               VARCHAR(10)   NOT NULL,
    email             VARCHAR(100)  NOT NULL,
    phone             VARCHAR(10)   NOT NULL,
    department        VARCHAR(60)   NOT NULL,
    semester          TINYINT       NOT NULL,
    team_members      TEXT,
    project_title     VARCHAR(150)  NOT NULL,
    domain            VARCHAR(50)   NOT NULL,
    technologies      VARCHAR(255)  NOT NULL,   -- multiple checkboxes, stored comma-separated
    abstract          TEXT          NOT NULL,
    guide_name        VARCHAR(100)  NOT NULL,
    document_path     VARCHAR(255)  NOT NULL,   -- path of the uploaded file inside uploads/
    original_filename VARCHAR(255)  NOT NULL,
    submitted_at      TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
);
