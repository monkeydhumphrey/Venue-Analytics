/**
* Scratch Queries to be moved to DatabaseQueries.php
*/


/**
* Query for "Total this month vs Last Month"
* The ('%Y-%m') = '2026-09' is a placeholder for now, actual implementation will be done when moved to DatabaseQueries.php
* Just general logic right now, Would be easier if 2 seperate queries, but I wanted to make it into 1
*/

SELECT SUM(CASE WHEN strftime('%Y-%m', date) = '2026-09' THEN 1 ELSE 0 END ) AS last_month,
				 SUM(CASE WHEN strftime('%Y-%m', date) = '2026-10' THEN 1 ELSE 0 END ) AS this_month
FROM plays;

/**
*
*
*/

SELECT SUM(CASE WHEN current_plan = 'standard' THEN 1 ELSE 0 END ) AS Standard,
				 SUM(CASE WHEN current_plan = 'premium' THEN 1 ELSE 0 END) AS Premium
FROM members;




