
CREATE TABLE IF NOT EXISTS students  (
	id 				INT 		NOT NULL AUTO_INCREMENT,
	student_id 		VARCHAR(20), 
	first_name 		VARCHAR(20), 
	last_name 		VARCHAR(20),
	gender 			VARCHAR(6),
	birthday 		DATE,
	address 		VARCHAR(40), 
	city 			VARCHAR(20), 
	phone_no 		INT(10),
	email_id 		VARCHAR(30),
	parent_fname	VARCHAR(20),
	blood_group 	VARCHAR(3), 
	batch	 		VARCHAR(10),
	branch_id 		VARCHAR(10),
	course_id 		VARCHAR(10),
	CONSTRAINT pk_students PRIMARY KEY (id, student_id)
);

CREATE TABLE IF NOT EXISTS users  (
	id 			INT 			NOT NULL AUTO_INCREMENT,
	username	VARCHAR(15), 
	password	VARCHAR(40),
	role		VARCHAR(5),
	CONSTRAINT pk_users PRIMARY KEY (id, username)
);

CREATE TABLE IF NOT EXISTS parent ( 
	id 				INT 		NOT NULL AUTO_INCREMENT,
	parent_fname 	VARCHAR(20),
	parent_lname 	VARCHAR(20),
	parent_address 	VARCHAR(40),
	parent_phone 	INT(10),
	parent_email 	VARCHAR(30),
	student_id 		VARCHAR(20),
	CONSTRAINT pk_parent PRIMARY KEY (id)
);

CREATE TABLE IF NOT EXISTS teacher (
	id 				INT 		NOT NULL AUTO_INCREMENT,
	teacher_id	 	VARCHAR(10) NOT NULL, 
	teacher_fname 	VARCHAR(20),
	teacher_lname 	VARCHAR(20),
	teacher_address VARCHAR(40),
	teacher_phone 	INT(10),
	teacher_email 	VARCHAR(30),
	CONSTRAINT pk_teacher PRIMARY KEY (id, teacher_id)
);

CREATE TABLE IF NOT EXISTS course (
	id	 			INT 		NOT NULL AUTO_INCREMENT,
	course_id 		VARCHAR(10) NOT NULL, 
	course_name		VARCHAR(40), 
	course_type		VARCHAR(15),
	fee				INT(10),
	CONSTRAINT pk_course PRIMARY KEY (id, course_id)
);

CREATE TABLE IF NOT EXISTS project  (
	id	 			INT 		NOT NULL AUTO_INCREMENT,
	project_id 		VARCHAR(10) NOT NULL, 
	project_name	VARCHAR(30),
	CONSTRAINT pk_subject PRIMARY KEY (id, project_id)
);

CREATE TABLE IF NOT EXISTS branch (
	id	 			INT 		NOT NULL AUTO_INCREMENT,
	branch_id 		VARCHAR(10) NOT NULL, 
	branch_name		VARCHAR(15), 
	branch_place	VARCHAR(15),
	CONSTRAINT pk_branch PRIMARY KEY (id, branch_id)
);

CREATE TABLE IF NOT EXISTS teaching (
	id	 			INT 		NOT NULL AUTO_INCREMENT,
	teacher_id 		VARCHAR(10), 
	project_id		VARCHAR(10), 
	course_id		VARCHAR(10),
	branch_id 		VARCHAR(10),
	CONSTRAINT pk_teaching PRIMARY KEY (id, teacher_id)
);

CREATE TABLE IF NOT EXISTS attendance (
	id 				INT 		NOT NULL AUTO_INCREMENT,
	date 			DATE,
	batch	 		VARCHAR(10),
    course_id 		VARCHAR(10),
    student_id 		VARCHAR(5000),
    attendance		VARCHAR(1000),
	CONSTRAINT pk_attendance PRIMARY KEY (id)
);

CREATE TABLE IF NOT EXISTS courseProjects (
	id 				INT 		NOT NULL AUTO_INCREMENT,
    course_id 		VARCHAR(10),
    project_id		VARCHAR(10), 
    duration		INT(3),
	CONSTRAINT pk_courseProjects PRIMARY KEY (id)
);

