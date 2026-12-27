DROP PROCEDURE IF EXISTS delete_skill;
DROP PROCEDURE IF EXISTS update_skill;
DROP PROCEDURE IF EXISTS add_skill;
DROP FUNCTION IF EXISTS search_skill;
DROP FUNCTION IF EXISTS filter_skill;
DROP FUNCTION IF EXISTS sort_skill;

--PROCEDURES

CREATE PROCEDURE delete_skill(IN p_skill_id INT, IN p_member_id INT)   
BEGIN
    DELETE FROM Skills
    WHERE skill_id = p_skill_id
    AND member_id = p_member_id;
END$$

--update_skill
--add_skill

--FUNCTIONS

--search_skill
--filter_skill
--sort_skill