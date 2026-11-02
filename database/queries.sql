/**
* Scratch Queries to be moved to DatabaseQueries.php
*/


/**
* Query for "Total this month vs Last Month"
* The ('%Y-%m') = '2026-09' is a placeholder for now, actual implementation will be done when moved to DatabaseQueries.php
* Just general logic right now, Would be easier if 2 seperate queries, but I wanted to make it into 1
* Query 1
*/

SELECT SUM(CASE WHEN strftime('%Y-%m', date) = '2026-09' THEN 1 ELSE 0 END ) AS last_month,
				 SUM(CASE WHEN strftime('%Y-%m', date) = '2026-10' THEN 1 ELSE 0 END ) AS this_month
FROM plays;

/**
*
* Query for " Average plays this month for standard and premium members"
* ROUND (First argument (The query or logic), The number of decimal places to round to)
* so here its ROUND (query logic, 1) which will go through the Query logic then round it to 1 then renamed with AS
* Query 2
*/

SELECT
    ROUND(
        (SELECT SUM(CASE WHEN members.current_plan = 'standard' THEN 1 ELSE 0 END)
         FROM scores
         JOIN plays ON scores.play_id = plays.id
         JOIN members ON scores.member_id = members.id
         WHERE strftime('%Y-%m', plays.date) = '2026-10')
        * 1.0 /
        (SELECT SUM(CASE WHEN current_plan = 'standard' THEN 1 ELSE 0 END) FROM members)
    , 1) AS standard_avg,

    ROUND(
        (SELECT SUM(CASE WHEN members.current_plan = 'premium' THEN 1 ELSE 0 END)
         FROM scores
         JOIN plays ON scores.play_id = plays.id
         JOIN members ON scores.member_id = members.id
         WHERE strftime('%Y-%m', plays.date) = '2026-10')
        * 1.0 /
        (SELECT SUM(CASE WHEN current_plan = 'premium' THEN 1 ELSE 0 END) FROM members)
    , 1) AS premium_avg;


/**
* Query for "The number of plays logged for each day of the week across the entire database"
* ('%w', date) = '0' | The '0' is the index 0-6 sunday-saturday. 
* Query 3
*/

SELECT SUM(CASE WHEN strftime('%w', date) = '0' THEN 1 ELSE 0 END) AS sunday,
	   SUM(CASE WHEN strftime('%w', date) = '1' THEN 1 ELSE 0 END) AS monday,
	   SUM(CASE WHEN strftime('%w', date) = '2' THEN 1 ELSE 0 END) AS tuesday,
	   SUM(CASE WHEN strftime('%w', date) = '3' THEN 1 ELSE 0 END) AS wednesday,
	   SUM(CASE WHEN strftime('%w', date) = '4' THEN 1 ELSE 0 END) AS thursday,
	   SUM(CASE WHEN strftime('%w', date) = '5' THEN 1 ELSE 0 END) AS friday,
	   SUM(CASE WHEN strftime('%w', date) = '6' THEN 1 ELSE 0 END) AS saturday
FROM plays;

/**
* Query for "The 5 games played the most this calendar month"
* Unfinished Query 4 for now
*/

SELECT games.title, COUNT(*) AS play_count
FROM plays JOIN games ON plays.game_id = games.id
WHERE strftime('%Y-%m', plays.date) = '2026-10'
GROUP BY games.title, games.id
ORDER BY play_count DESC
HAVING COUNT (*) >= (

	
)
	





