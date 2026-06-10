<?php

class Model_Task extends Model
{
	public static function create_task($user_id, $title, $memo, $target_date)
	{
		list($id) = DB::insert('tasks')->set(array(
			'user_id' => $user_id,
			'title' => $title,
			'memo' => $memo,
			'target_date' => $target_date,
			'is_completed' => 0,
		))->execute();

		return $id;
	}

	public static function find_by_id($id)
	{
		return DB::select()->from('tasks')->where('id', '=', $id)->execute()->current();
	}

	public static function find_by_user_and_date($user_id, $date)
	{
		return DB::select()
			->from('tasks')
			->where('user_id', '=', $user_id)
			->where('target_date', '=', $date)
			->order_by('id', 'asc')
			->execute()
			->as_array();
	}

	public static function find_by_user_and_month($user_id, $year_month)
	{
		$start = $year_month.'-01';
		$end = date('Y-m-t', strtotime($start));

		return DB::select()
			->from('tasks')
			->where('user_id', '=', $user_id)
			->where('target_date', '>=', $start)
			->where('target_date', '<=', $end)
			->order_by('target_date', 'asc')
			->order_by('id', 'asc')
			->execute()
			->as_array();
	}

	public static function update_task($id, $user_id, $title, $memo, $target_date)
	{
		return DB::update('tasks')->set(array(
			'title' => $title,
			'memo' => $memo,
			'target_date' => $target_date,
		))->where('id', '=', $id)->where('user_id', '=', $user_id)->execute();
	}

	public static function set_completed($id, $user_id, $is_completed)
	{
		return DB::update('tasks')
			->set(array('is_completed' => $is_completed ? 1 : 0))
			->where('id', '=', $id)
			->where('user_id', '=', $user_id)
			->execute();
	}

	public static function delete_task($id, $user_id)
	{
		return DB::delete('tasks')->where('id', '=', $id)->where('user_id', '=', $user_id)->execute();
	}

	public static function all_completed_by_date($user_id, $date)
	{
		$rows = static::find_by_user_and_date($user_id, $date);
		if (empty($rows)) {
			return false;
		}

		foreach ($rows as $row) {
			if ((int) $row['is_completed'] !== 1) {
				return false;
			}
		}

		return true;
	}
}
