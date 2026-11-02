<?php

require path_to('core/DatabaseHelper.php');

// Where your database queries live. Add a method per question you want to
// ask the database, and call it from a controller:
//
//     public function all_albums()
//     {
//         return $this->db_helper
//             ->run("SELECT * FROM albums ORDER BY released")
//             ->fetchAll();
//     }
//
// Values always go in as parameters, never glued into the SQL string:
//
//     public function albums_by_artist($artist_id)
//     {
//         return $this->db_helper
//             ->run("SELECT * FROM albums WHERE artist_id = ?", [$artist_id])
//             ->fetchAll();
//     }
class DatabaseQueries
{
    private $db_helper;

    public function __construct()
    {
        $config = require path_to('config/database.php');
        $this->db_helper = new DatabaseHelper($config);
    }

    public function plays_this_vs_last_month () {

    $this_month = date('Y-m');
    $last_month = date('Y-m', strtotime('-1 month'));

    return $this->db_helper->run (

        "SELECT
            SUM(CASE WHEN strftime('%Y-%m', date) = ? THEN 1 ELSE 0 END) AS last_month,
            SUM(CASE WHEN strftime('%Y-%m', date) = ? THEN 1 ELSE 0 END) AS this_month
        FROM plays ",
        [$last_month, $this_month]
     ) -> fetch();
    }

    public function avg_plays_by_plan()
    {
        $this_month = date('Y-m');

        return $this->db_helper->run(

        "SELECT 
            ROUND (
            (SELECT SUM (CASE WHEN members.current_plan = 'standard' THEN 1 ELSE 0 END)
            FROM scores
            JOIN plays ON scores.play_Id = plays.id
            JOIN members ON scores.member_id = members.id
            WHERE strftime('%Y-%m', plays.date) = ?)
            * 1.0 / 
            (SELECT SUM(CASE WHEN current_plan = 'standard' THEN 1 ELSE 0 END) FROM members)
            , 1) AS standard_avg,
            ROUND (
            (SELECT SUM(CASE WHEN members.current_plan = 'premium' THEN 1 ELSE 0 END)
            FROM scores
            JOIN plays ON scores.play_id = plays.id
            JOIN members ON scores.member_id = members.id
            WHERE strftime('%Y-%m', plays.date) = ?)
            * 1.0 / 
            (SELECT SUM(CASE WHEN current_plan = 'premium' THEN 1 ELSE 0 END) FROM members)
            , 1) AS premium_avg",
        [$this_month, $this_month]
        )->fetch();        
    }

}
