DROP TABLE IF EXISTS Skills, Users, Category, Members, Developers;

CREATE TABLE Members (
member_id	INT(10) NOT NULL AUTO_INCREMENT,
full_name	VARCHAR(100) NOT NULL,
email		VARCHAR(100) NOT NULL,
pass		VARCHAR(100) NOT NULL,
date_created	DATE NOT NULL DEFAULT CURRENT_TIMESTAMP,
PRIMARY KEY (member_id)
);

CREATE TABLE Users (
user_id		INT(10) NOT NULL AUTO_INCREMENT,
email		VARCHAR(100) NOT NULL,
pass		VARCHAR(255) NOT NULL,
u_role		VARCHAR(30)  NOT NULL DEFAULT 'user',
member_id	INT(10),
PRIMARY KEY (user_id),
FOREIGN KEY (member_id) REFERENCES Members(member_id)
);

CREATE TABLE Category (
category_id		INT(10) NOT NULL AUTO_INCREMENT,
category_name	VARCHAR(60) NOT NULL,
PRIMARY KEY (category_id)
);

CREATE TABLE Skills (
skill_id		INT(10) NOT NULL AUTO_INCREMENT,
user_id			INT(10) NOT NULL,
skill_name		VARCHAR(100) NOT NULL,
skill_desc		VARCHAR(255),
category_id		INT(10) NOT NULL,
skills_avail	VARCHAR(30) NOT NULL,
date_skill_created	DATE NOT NULL,
PRIMARY KEY (skill_id),
FOREIGN KEY (user_id) REFERENCES Users(user_id),
FOREIGN KEY (category_id) REFERENCES Category(category_id)
);

CREATE TABLE Developers (
dev_id    INT(10) NOT NULL AUTO_INCREMENT,
FirstName VARCHAR(50) NOT NULL,
LastName  VARCHAR(50) NOT NULL,
DevPos    VARCHAR(60) NOT NULL,
DevPhoto  VARCHAR(255) NOT NULL,
PRIMARY KEY (dev_id)
);