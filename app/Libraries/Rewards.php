<?php

namespace App\Libraries;

/**
 * Badges (earned once, forever) and weekly challenges (earned once per ISO week).
 * Progress is computed from the user's tasks; unlocks are stored in user_rewards
 * (unique per user + key) so toggling a task back and forth can't farm XP.
 */
class Rewards
{
    public const XP_PER_LEVEL = 100;

    // key => [title, description, icon, metric, goal, xp]
    public const BADGES = [
        'first_task'  => ['First Step', 'Complete your first task', 'bi-flag-fill', 'completed', 1, 20],
        'complete_5'  => ['Getting Things Done', 'Complete 5 tasks', 'bi-check2-all', 'completed', 5, 50],
        'complete_10' => ['Productive', 'Complete 10 tasks', 'bi-lightning-charge-fill', 'completed', 10, 100],
        'complete_25' => ['Task Master', 'Complete 25 tasks', 'bi-trophy-fill', 'completed', 25, 250],
        'complete_50' => ['Legend', 'Complete 50 tasks', 'bi-gem', 'completed', 50, 500],
        'planner_10'  => ['Planner', 'Create 10 tasks', 'bi-journal-plus', 'created', 10, 50],
        'high_5'      => ['Big Hitter', 'Complete 5 high-priority tasks', 'bi-fire', 'high_done', 5, 100],
        'on_time_5'   => ['Right on Time', 'Complete 5 tasks before their due date', 'bi-alarm-fill', 'on_time', 5, 100],
        'streak_3'    => ['On a Roll', 'Complete tasks 3 days in a row', 'bi-calendar-check-fill', 'streak', 3, 75],
        'streak_7'    => ['Unstoppable', 'Complete tasks 7 days in a row', 'bi-rocket-takeoff-fill', 'streak', 7, 200],
    ];

    // key => [title, description, icon, metric, goal, xp]
    public const WEEKLY = [
        'weekly_done_5'   => ['Weekly Sprint', 'Complete 5 tasks this week', 'bi-speedometer2', 'week_done', 5, 50],
        'weekly_high_2'   => ['Tackle the Big Ones', 'Complete 2 high-priority tasks this week', 'bi-bullseye', 'week_high', 2, 40],
        'weekly_ontime_3' => ['Beat the Clock', 'Complete 3 tasks on time this week', 'bi-stopwatch', 'week_on_time', 3, 40],
    ];

    private $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    /** ISO week id used in weekly reward keys, e.g. "2026-W49". */
    public static function weekId(): string
    {
        return date('o-\WW');
    }

    /** Current values of every metric for a user. */
    public function metrics(int $userId): array
    {
        $weekStart = date('Y-m-d 00:00:00', strtotime('monday this week'));
        $onTime    = "status = 'completed' AND due_date IS NOT NULL AND completed_at <= TIMESTAMP(due_date, IFNULL(due_time, '23:59:59'))";
        $ws        = $this->db->escape($weekStart);

        $row = $this->db->query(
            "SELECT COUNT(*) AS created,
                    COALESCE(SUM(status = 'completed'), 0) AS completed,
                    COALESCE(SUM(status = 'completed' AND priority = 'high'), 0) AS high_done,
                    COALESCE(SUM({$onTime}), 0) AS on_time,
                    COALESCE(SUM(status = 'completed' AND completed_at >= {$ws}), 0) AS week_done,
                    COALESCE(SUM(status = 'completed' AND priority = 'high' AND completed_at >= {$ws}), 0) AS week_high,
                    COALESCE(SUM({$onTime} AND completed_at >= {$ws}), 0) AS week_on_time
             FROM tasks WHERE user_id = ?",
            [$userId]
        )->getRowArray();

        $metrics = array_map('intval', $row);
        $metrics['streak'] = $this->streak($userId);
        return $metrics;
    }

    /** Consecutive days (ending today, or yesterday if nothing done yet today) with at least one completion. */
    public function streak(int $userId): int
    {
        $days = array_column($this->db->query(
            'SELECT DISTINCT DATE(completed_at) AS d FROM tasks
             WHERE user_id = ? AND completed_at IS NOT NULL ORDER BY d DESC LIMIT 400',
            [$userId]
        )->getResultArray(), 'd');

        $expected = date('Y-m-d');
        if (($days[0] ?? null) !== $expected) {
            $expected = date('Y-m-d', strtotime('-1 day')); // today not done yet: streak can still be alive
        }
        $streak = 0;
        foreach ($days as $day) {
            if ($day !== $expected) {
                break;
            }
            $streak++;
            $expected = date('Y-m-d', strtotime($expected . ' -1 day'));
        }
        return $streak;
    }

    /** reward_key => unlocked_at for the user. */
    public function unlocked(int $userId): array
    {
        return array_column(
            $this->db->table('user_rewards')->select('reward_key, unlocked_at')->where('user_id', $userId)->get()->getResultArray(),
            'unlocked_at',
            'reward_key'
        );
    }

    public function totalXp(int $userId): int
    {
        return (int) ($this->db->table('user_rewards')->selectSum('xp')->where('user_id', $userId)->get()->getRow()->xp ?? 0);
    }

    /** Level info for an XP total. */
    public static function level(int $xp): array
    {
        $level = intdiv($xp, self::XP_PER_LEVEL) + 1;
        $into  = $xp % self::XP_PER_LEVEL;
        return [
            'level'   => $level,
            'xp'      => $xp,
            'into'    => $into,
            'need'    => self::XP_PER_LEVEL,
            'percent' => (int) round($into / self::XP_PER_LEVEL * 100),
            'title'   => match (true) {
                $level >= 20 => 'Grandmaster',
                $level >= 12 => 'Expert',
                $level >= 7  => 'Achiever',
                $level >= 3  => 'Go-getter',
                default      => 'Beginner',
            },
        ];
    }

    /**
     * Unlock everything the user has newly earned. Returns the new rewards
     * as [key, title, icon, xp, weekly] so the UI / API can celebrate them.
     */
    public function check(int $userId): array
    {
        $metrics  = $this->metrics($userId);
        $unlocked = $this->unlocked($userId);
        $week     = self::weekId();
        $new      = [];

        $candidates = [];
        foreach (self::BADGES as $key => $def) {
            $candidates[$key] = [$def, false];
        }
        foreach (self::WEEKLY as $key => $def) {
            $candidates[$key . '@' . $week] = [$def, true];
        }

        foreach ($candidates as $storeKey => [[$title, , $icon, $metric, $goal, $xp], $weekly]) {
            if (isset($unlocked[$storeKey]) || ($metrics[$metric] ?? 0) < $goal) {
                continue;
            }
            // INSERT IGNORE: the unique key makes a double request harmless
            $this->db->query(
                'INSERT IGNORE INTO user_rewards (user_id, reward_key, xp, unlocked_at) VALUES (?, ?, ?, ?)',
                [$userId, $storeKey, $xp, date('Y-m-d H:i:s')]
            );
            if ($this->db->affectedRows() > 0) {
                $new[] = ['key' => $storeKey, 'title' => $title, 'icon' => $icon, 'xp' => $xp, 'weekly' => $weekly];
            }
        }
        return $new;
    }

    /** Everything the Rewards page / dashboard widget needs. */
    public function summary(int $userId): array
    {
        $metrics  = $this->metrics($userId);
        $unlocked = $this->unlocked($userId);
        $week     = self::weekId();

        $badges = [];
        foreach (self::BADGES as $key => [$title, $desc, $icon, $metric, $goal, $xp]) {
            $badges[$key] = compact('title', 'desc', 'icon', 'goal', 'xp') + [
                // earned rewards stay full even if a task is reopened later
                'value'       => isset($unlocked[$key]) ? $goal : min($metrics[$metric] ?? 0, $goal),
                'unlocked_at' => $unlocked[$key] ?? null,
            ];
        }
        $weekly = [];
        foreach (self::WEEKLY as $key => [$title, $desc, $icon, $metric, $goal, $xp]) {
            $weekly[$key] = compact('title', 'desc', 'icon', 'goal', 'xp') + [
                'value'       => isset($unlocked[$key . '@' . $week]) ? $goal : min($metrics[$metric] ?? 0, $goal),
                'unlocked_at' => $unlocked[$key . '@' . $week] ?? null,
            ];
        }

        // Closest locked badge = "next goal"
        $next = null;
        foreach ($badges as $key => $b) {
            if (! $b['unlocked_at'] && ($next === null || $b['value'] / $b['goal'] > $next['value'] / $next['goal'])) {
                $next = $b + ['key' => $key];
            }
        }

        $xp = $this->totalXp($userId);
        return [
            'level'       => self::level($xp),
            'metrics'     => $metrics,
            'badges'      => $badges,
            'weekly'      => $weekly,
            'next'        => $next,
            'earnedCount' => count(array_filter($badges, static fn ($b) => $b['unlocked_at'])),
            'weekEnds'    => date('M j', strtotime('sunday this week')),
        ];
    }
}
