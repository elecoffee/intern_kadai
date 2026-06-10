<?php

class Model_Dailyrecord extends Model
{
	public static function save_status($user_id, $target_date, $is_completed)
	{
		$existing = static::find_by_user_and_date($user_id, $target_date);

		if ($existing) {
			return DB::update('daily_records')
				->set(array('is_completed' => $is_completed ? 1 : 0))
				->where('id', '=', $existing['id'])
				->execute();
		}

		list($id) = DB::insert('daily_records')->set(array(
			'user_id' => $user_id,
			'target_date' => $target_date,
			'is_completed' => $is_completed ? 1 : 0,
		))->execute();

		return $id;
	}

	public static function find_by_user_and_date($user_id, $date)
	{
		return DB::select()
			->from('daily_records')
			->where('user_id', '=', $user_id)
			->where('target_date', '=', $date)
			->execute()
			->current();
	}

	public static function completed_dates($user_id)
	{
		$rows = DB::select('target_date')
			->from('daily_records')
			->where('user_id', '=', $user_id)
			->where('is_completed', '=', 1)
			->order_by('target_date', 'asc')
			->execute()
			->as_array();

		return array_map(function ($row) {
			return $row['target_date'];
		}, $rows);
	}

	public static function completed_dates_in_month($user_id, $year_month)
	{
		$start = $year_month.'-01';
		$end = date('Y-m-t', strtotime($start));
		$rows = DB::select('target_date')
			->from('daily_records')
			->where('user_id', '=', $user_id)
			->where('is_completed', '=', 1)
			->where('target_date', '>=', $start)
			->where('target_date', '<=', $end)
			->order_by('target_date', 'asc')
			->execute()
			->as_array();

		return array_map(function ($row) {
			return $row['target_date'];
		}, $rows);
	}
}
