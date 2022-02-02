DELIMITER $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `prepareAllotmentSaaobCoaSP`(IN `rcId` INT(11), IN `yearParam` INT(11))
BEGIN

	DECLARE finished int DEFAULT 0;
	DECLARE isExist int;
	DECLARE chartOfAccountId int;

	DECLARE rcResult CURSOR FOR SELECT chart_of_account_id 
		FROM allotment_release_order_items
		INNER JOIN allotment_release_orders ON allotment_release_orders.id = allotment_release_order_items.allotment_release_order_id
		WHERE allotment_release_orders.responsibility_center_id = rcId AND allotment_release_orders.`year` = yearParam
		GROUP BY chart_of_account_id, responsibility_center_id, allotment_release_orders.`year`;
	
	DECLARE CONTINUE HANDLER FOR NOT FOUND SET finished = 1;

	OPEN rcResult;
		loopRcResult: LOOP
			FETCH rcResult INTO chartOfAccountId;
		
			IF finished = 1 THEN 
				LEAVE loopRcResult;
			END IF;
			
			IF NOT EXISTS(SELECT 1 = 1 
				FROM saaob_reports 
				WHERE chart_of_account_id=chartOfAccountId AND responsibility_center_id = rcId AND `year`=yearParam 
				LIMIT 1) THEN
				BEGIN
					INSERT INTO saaob_reports(chart_of_account_id, responsibility_center_id, `year`)VALUES(chartOfAccountId, rcId, yearParam);
				END;
			END IF;
		END LOOP loopRcResult;
	CLOSE rcResult;
END$$
DELIMITER ;

DELIMITER $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `prepareAppropriationSaaobCoaSP`(IN `rcId` INT(11), IN `yearParam` INT(11))
BEGIN

	DECLARE finished int DEFAULT 0;
	DECLARE isExist int;
	DECLARE chartOfAccountId int;

	DECLARE rcResult CURSOR FOR SELECT chart_of_account_id FROM appropriation_adjustments 
		WHERE appropriation_adjustments.responsibility_center_id = rcId AND `year`=yearParam
		GROUP BY chart_of_account_id, responsibility_center_id, `year`;
	
	DECLARE CONTINUE HANDLER FOR NOT FOUND SET finished = 1;

	OPEN rcResult;
		loopRcResult: LOOP
			FETCH rcResult INTO chartOfAccountId;
		
			IF finished = 1 THEN 
				LEAVE loopRcResult;
			END IF;
			
			IF NOT EXISTS(SELECT 1 = 1 
				FROM saaob_reports 
				WHERE chart_of_account_id=chartOfAccountId AND responsibility_center_id = rcId AND `year`=yearParam 
				LIMIT 1) THEN
				BEGIN
					INSERT INTO saaob_reports(chart_of_account_id, responsibility_center_id, `year`)VALUES(chartOfAccountId, rcId, yearParam);
				END;
			END IF;
		END LOOP loopRcResult;
	CLOSE rcResult;
END$$
DELIMITER ;

DELIMITER $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `prepareObligationSaaobCoaSP`(IN `rcId` INT(11), IN `yearParam` INT(11))
BEGIN

	DECLARE finished int DEFAULT 0;
	DECLARE isExist int;
	DECLARE chartOfAccountId int;

	DECLARE rcResult CURSOR FOR SELECT card_items.chart_of_account_id 
		FROM card_items
		INNER JOIN cards on cards.id = card_items.card_id
		WHERE cards.responsibility_center_id = rcId AND cards.`year` = yearParam
		GROUP BY card_items.chart_of_account_id, cards.responsibility_center_id, cards.`year`;
	
	DECLARE CONTINUE HANDLER FOR NOT FOUND SET finished = 1;

	OPEN rcResult;
		loopRcResult: LOOP
			FETCH rcResult INTO chartOfAccountId;
		
			IF finished = 1 THEN 
				LEAVE loopRcResult;
			END IF;
			
			IF NOT EXISTS(SELECT 1 = 1 
				FROM saaob_reports 
				WHERE chart_of_account_id=chartOfAccountId AND responsibility_center_id = rcId AND `year`=yearParam 
				LIMIT 1) THEN
				BEGIN
					INSERT INTO saaob_reports(chart_of_account_id, responsibility_center_id, `year`)VALUES(chartOfAccountId, rcId, yearParam);
				END;
			END IF;
		END LOOP loopRcResult;
	CLOSE rcResult;
END$$
DELIMITER ;

DELIMITER $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `prepareSaaobCoaSP`(IN `rcId` INT(11), IN `yearParam` INT(11))
BEGIN

	TRUNCATE TABLE saaob_reports;
	call prepareAppropriationSaaobCoaSP(rcId, yearParam);
	call prepareAllotmentSaaobCoaSP(rcId, yearParam);
	call prepareObligationSaaobCoaSP(rcId, yearParam);
	call processSaaobDataSP(rcId, yearParam);
END$$
DELIMITER ;

DELIMITER $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `processSaaobDataSP`(IN `rcId` INT(11), IN `yearParam` INT(11))
BEGIN

	DECLARE finished int DEFAULT 0;
	DECLARE isExist int;
	DECLARE chartOfAccountId int;
	DECLARE srId int;
	DECLARE totalChartOfAccountAppropriation DECIMAL(16, 2);
	DECLARE totalChartOfAccountAllotment DECIMAL(16, 2);
	DECLARE totalChartOfAccountObligation DECIMAL(16, 2);

	DECLARE rcResult CURSOR FOR SELECT id, chart_of_account_id FROM saaob_reports WHERE responsibility_center_id = rcId AND `year` = yearParam;
	
	DECLARE CONTINUE HANDLER FOR NOT FOUND SET finished = 1;

	OPEN rcResult;
		loopRcResult: LOOP
			
			SET totalChartOfAccountAppropriation = 0;
			SET totalChartOfAccountAllotment = 0;
			SET totalChartOfAccountObligation = 0;

			FETCH rcResult INTO srId, chartOfAccountId;
		
			IF finished = 1 THEN 
				LEAVE loopRcResult;
			END IF;
			
			SELECT SUM(amount) INTO totalChartOfAccountAppropriation FROM appropriation_adjustments 
			WHERE responsibility_center_id = rcId AND chart_of_account_id = chartOfAccountId;

			SELECT allotment_release_order_items.total_release
            		INTO totalChartOfAccountAllotment
            		FROM allotment_release_order_items
			INNER JOIN allotment_release_orders
            		ON allotment_release_orders.id = allotment_release_order_items.allotment_release_order_id
			WHERE responsibility_center_id = rcId
            		AND chart_of_account_id = chartOfAccountId 
            		ORDER BY allotment_release_order_items.created_at 
            		DESC LIMIT 1;

            		SELECT SUM(card_items.amount) 
            		INTO totalChartOfAccountObligation 
            		FROM `card_items` 
            		WHERE `chart_of_account_id` = chartOfAccountId
            		AND EXISTS (SELECT * FROM `cards` 
            		WHERE `card_items`.`card_id` = `cards`.`id`
            		AND `responsibility_center_id` = rcId
            		AND year(`created_at`) = yearParam
            		AND year(`cards`.`created_at`) = yearParam);

			UPDATE saaob_reports 
			SET appropriation = IFNULL(totalChartOfAccountAppropriation,0), 
			allotment = IFNULL(totalChartOfAccountAllotment,0), 
			obligations = IFNULL(totalChartOfAccountObligation, 0) 
			WHERE saaob_reports.id = srId 
			LIMIT 1;
			
		END LOOP loopRcResult;
	CLOSE rcResult;
END$$
DELIMITER ;
