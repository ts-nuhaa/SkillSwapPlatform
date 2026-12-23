DROP TABLE IF EXISTS Skills, Members, Users, Category, Developers;

CREATE TABLE Users (
user_id      INT(10) NOT NULL AUTO_INCREMENT,
full_name    VARCHAR(100) NOT NULL,
email        VARCHAR(100) NOT NULL UNIQUE,
pass         VARCHAR(255) NOT NULL,
u_role       VARCHAR(30) NOT NULL DEFAULT 'user',
date_created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
PRIMARY KEY (user_id)
);

CREATE TABLE Members (
member_id   INT(10) NOT NULL AUTO_INCREMENT,
user_id     INT(10) NOT NULL UNIQUE,
date_joined DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
PRIMARY KEY (member_id),
FOREIGN KEY (user_id) REFERENCES Users(user_id)
);

CREATE TABLE Category (
  category_id   INT(10) NOT NULL AUTO_INCREMENT,
  category_name VARCHAR(60) NOT NULL,
  PRIMARY KEY (category_id)
);

CREATE TABLE Skills (
skill_id           INT(10) NOT NULL AUTO_INCREMENT,
skill_name         VARCHAR(100) NOT NULL,
skill_desc         VARCHAR(255) DEFAULT NULL,
category_id        INT(10) NOT NULL,
skills_avail       VARCHAR(30) NOT NULL,
date_skill_created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
member_id          INT(10) NOT NULL,
contact_link       VARCHAR(255) DEFAULT NULL,
show_email         TINYINT(1) NOT NULL DEFAULT 0,
PRIMARY KEY (skill_id),
FOREIGN KEY (category_id) REFERENCES Category(category_id),
FOREIGN KEY (member_id) REFERENCES Members(member_id)
);

CREATE TABLE Developers (
dev_id    INT(10) NOT NULL AUTO_INCREMENT,
FirstName VARCHAR(50) NOT NULL,
LastName  VARCHAR(50) DEFAULT NULL,
DevPos    VARCHAR(60) NOT NULL,
DevPhoto  VARCHAR(255) NOT NULL,
PRIMARY KEY (dev_id)
);