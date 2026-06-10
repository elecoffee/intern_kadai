<?php

namespace Todo\Service;

class Gomoku
{
	public static function calculate_score(array $dates)
	{
		$dates = array_values(array_unique($dates));
		sort($dates);

		$score = count($dates) * 10;
		$sets_by_month = array();

		foreach ($dates as $date) {
			$month = substr($date, 0, 7);
			if (!isset($sets_by_month[$month])) {
				$sets_by_month[$month] = array();
			}
			$sets_by_month[$month][$date] = true;
		}

		foreach ($sets_by_month as $month => $set) {
			$days_in_month = (int) date('t', strtotime($month.'-01'));
			for ($day = 1; $day <= $days_in_month - 4; $day++) {
				$window_completed = true;
				for ($offset = 0; $offset < 5; $offset++) {
					$check = sprintf('%s-%02d', $month, $day + $offset);
					if (empty($set[$check])) {
						$window_completed = false;
						break;
					}
				}
				if ($window_completed) {
					$score += 10;
				}
			}
		}

		return $score;
	}

	public static function current_streak(array $dates)
	{
		$set = array_fill_keys($dates, true);
		$cursor = new \DateTime('today');
		$streak = 0;

		while (!empty($set[$cursor->format('Y-m-d')])) {
			$streak++;
			$cursor->modify('-1 day');
		}

		return $streak;
	}
}
