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

    public function plays_this_vs_last_month()
    {

        $this_month = date('Y-m');
        $last_month = date('Y-m', strtotime('-1 month'));

        return $this->db_helper->run(

            "SELECT
            SUM(CASE WHEN strftime('%Y-%m', date) = ? THEN 1 ELSE 0 END) AS last_month,
            SUM(CASE WHEN strftime('%Y-%m', date) = ? THEN 1 ELSE 0 END) AS this_month
        FROM plays ",
            [$last_month, $this_month]
        )->fetch();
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

    public function plays_by_day_of_week()
    {
        return $this->db_helper->run(

            "SELECT
            SUM(CASE WHEN strftime('%w', date) = '0' THEN 1 ELSE 0 END) AS sunday,
            SUM(CASE WHEN strftime('%w', date) = '1' THEN 1 ELSE 0 END) AS monday,
            SUM(CASE WHEN strftime('%w', date) = '2' THEN 1 ELSE 0 END) AS tuesday,
            SUM(CASE WHEN strftime('%w', date) = '3' THEN 1 ELSE 0 END) AS wednesday,
            SUM(CASE WHEN strftime('%w', date) = '4' THEN 1 ELSE 0 END) AS thursday,
            SUM(CASE WHEN strftime('%w', date) = '5' THEN 1 ELSE 0 END) AS friday,
            SUM(CASE WHEN strftime('%w', date) = '6' THEN 1 ELSE 0 END) AS saturday
         FROM plays"
        )->fetch();
    }

    public function top_five_games()
    {
        $this_month = date('Y-m');

        return $this->db_helper->run(

            "SELECT games.title, COUNT(*) AS play_count
         FROM plays
         JOIN games ON plays.game_id = games.id
         WHERE strftime('%Y-%m', plays.date) = ?
         GROUP BY games.id, games.title
         HAVING COUNT(*) >= (
             SELECT MIN(play_count)
             FROM (
                 SELECT COUNT(*) AS play_count
                 FROM plays
                 JOIN games ON plays.game_id = games.id
                 WHERE strftime('%Y-%m', plays.date) = ?
                 GROUP BY games.id
                 ORDER BY play_count DESC
                 LIMIT 5
             )
         )
         ORDER BY play_count DESC, games.title ASC",
            [$this_month, $this_month]
        )->fetchAll();
    }

    public function venues_with_featured_games()
    {
        return $this->db_helper->run(

            "SELECT venues.id, venues.name, venues.province, games.id AS game_id, games.title AS game_title
         FROM venues
         LEFT JOIN featured ON featured.venue_id = venues.id
         LEFT JOIN games ON games.id = featured.game_id
         ORDER BY venues.province, venues.name"
        )->fetchAll();
    }

    public function all_games()
    {
        return $this->db_helper->run(
            "SELECT id, title FROM games ORDER BY title"
        )->fetchAll();
    }

    public function count_featured_games($venue_id)
    {
        $result = $this->db_helper->run(
            "SELECT COUNT(*) AS total FROM featured WHERE venue_id = ?",
            [$venue_id]
        )->fetch();

        return $result['total'];
    }

    public function is_game_already_featured($venue_id, $game_id)
    {
        $result = $this->db_helper->run(
            "SELECT COUNT(*) AS total FROM featured WHERE venue_id = ? AND game_id = ?",
            [$venue_id, $game_id]
        )->fetch();

        return $result['total'] > 0;
    }

    public function add_featured_game($venue_id, $game_id)
    {
        $this->db_helper->run(
            "INSERT INTO featured (venue_id, game_id) VALUES (?, ?)",
            [$venue_id, $game_id]
        );
    }

    public function remove_featured_game($venue_id, $game_id)
    {
        $this->db_helper->run(
            "DELETE FROM featured WHERE venue_id = ? AND game_id = ?",
            [$venue_id, $game_id]
        );
    }

    public function all_members_with_play_counts($plan = null, $sort_direction = 'ASC')
    {
        $sort_direction = strtoupper($sort_direction) === 'DESC' ? 'DESC' : 'ASC';

        $sql = "SELECT members.id, members.full_name, members.email, members.cellphone,
                   members.current_plan, members.date_of_enrollment,
                   COUNT(scores.id) AS play_count
            FROM members
            LEFT JOIN scores ON scores.member_id = members.id";

        $params = [];

        if ($plan !== null) {
            $sql .= " WHERE members.current_plan = ?";
            $params[] = $plan;
        }

        $sql .= " GROUP BY members.id ORDER BY members.full_name $sort_direction";

        return $this->db_helper->run($sql, $params)->fetchAll();
    }

    public function find_administrator_by_email($email)
    {
        return $this->db_helper
            ->run("SELECT * FROM administrators WHERE email = ?", [$email])
            ->fetch();
    }

    public function record_administrator_login($id)
    {
        $now_utc = (new DateTime('now', new DateTimeZone('UTC')))->format('Y-m-d H:i:s');


        $this->db_helper->run(
            "UPDATE administrators SET last_login_at = current_login_at, current_login_at = ? WHERE id = ?",
            [$now_utc, $id]
        );
    }
}
