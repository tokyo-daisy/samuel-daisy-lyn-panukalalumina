-- PanukalaLumina database schema and repeatable demo data
-- Import into a database named panukalalumina.
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS approvals;
DROP TABLE IF EXISTS proposals;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS organizations;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE organizations (
 id INT AUTO_INCREMENT PRIMARY KEY,
 organization_name VARCHAR(120) NOT NULL UNIQUE,
 description TEXT NULL,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(120) NOT NULL,
 username VARCHAR(60) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('org_officer','adviser','student_affairs','dean') NOT NULL,
 organization_id INT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_users_org FOREIGN KEY (organization_id) REFERENCES organizations(id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE proposals (
 id INT AUTO_INCREMENT PRIMARY KEY, organization_id INT NOT NULL, officer_id INT NOT NULL,
 title VARCHAR(180) NOT NULL, description TEXT NOT NULL, activity_date DATE NOT NULL,
 venue VARCHAR(180) NOT NULL, budget DECIMAL(12,2) NOT NULL DEFAULT 0,
 status ENUM('draft','pending','returned','approved','rejected') NOT NULL DEFAULT 'draft',
 current_approver ENUM('officer','adviser','student_affairs','dean','none') NOT NULL DEFAULT 'officer',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_proposals_org FOREIGN KEY (organization_id) REFERENCES organizations(id) ON UPDATE CASCADE ON DELETE RESTRICT,
 CONSTRAINT fk_proposals_officer FOREIGN KEY (officer_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT,
 CONSTRAINT chk_budget CHECK (budget >= 0), INDEX idx_proposal_stage(status,current_approver)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE approvals (
 id INT AUTO_INCREMENT PRIMARY KEY, proposal_id INT NOT NULL, approver_id INT NOT NULL,
 approver_role ENUM('adviser','student_affairs','dean') NOT NULL,
 decision ENUM('approved','returned') NOT NULL, remarks TEXT NOT NULL, approved_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_approvals_proposal FOREIGN KEY (proposal_id) REFERENCES proposals(id) ON UPDATE CASCADE ON DELETE CASCADE,
 CONSTRAINT fk_approvals_user FOREIGN KEY (approver_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO organizations (id,organization_name,description,status) VALUES
 (1,'Computer Studies Student Association','Student organization for computing students','active'),
 (2,'Campus Environment Club','Environmental activities and projects','active');

-- Demo password for officer1/adviser1/affairs1: student123; dean1: admin123
INSERT INTO users (id,full_name,username,password_hash,role,organization_id) VALUES
 (1,'Demo Officer','officer1','$2y$12$wpVS2q8fqm.qU3MjKJNfj.H1moDutruAX3Zni9fEoZXC3rlqpOiFK','org_officer',1),
 (2,'Demo Adviser','adviser1','$2y$12$wpVS2q8fqm.qU3MjKJNfj.H1moDutruAX3Zni9fEoZXC3rlqpOiFK','adviser',NULL),
 (3,'Demo Student Affairs','affairs1','$2y$12$wpVS2q8fqm.qU3MjKJNfj.H1moDutruAX3Zni9fEoZXC3rlqpOiFK','student_affairs',NULL),
 (4,'Demo Dean','dean1','$2y$12$Jr30YyA8mnERSjslSHGACO7LInfngGLWs/5K1W1i9acIdhT/uW93.','dean',NULL);

-- PASS sample: pending at adviser stage, ready for adviser approval.
-- FAIL sample: draft cannot be approved by an Adviser (wrong status/stage).
INSERT INTO proposals (id,organization_id,officer_id,title,description,activity_date,venue,budget,status,current_approver) VALUES
 (1,1,1,'IT Week Seminar','A sample proposal ready for adviser review.','2027-02-15','LCC AVR',5000.00,'pending','adviser'),
 (2,1,1,'Draft Outreach Activity','A draft that must be submitted before approval.','2027-03-20','LCC Campus',1500.00,'draft','officer');
