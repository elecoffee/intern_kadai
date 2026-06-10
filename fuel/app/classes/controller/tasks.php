<?php

use Todo\Service\Gomoku;

class Controller_Tasks extends Controller_Base
{
	public function action_index()
	{
		$month = Input::get('month', date('Y-m'));
		if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
			$month = date('Y-m');
		}

		$selected_date = Input::get('date', date('Y-m-d'));
		if (!$this->validate_date($selected_date) || substr($selected_date, 0, 7) !== $month) {
			$selected_date = $month.'-01';
		}

		$user_id = $this->current_user['id'];
		$completed_dates = Model_Dailyrecord::completed_dates_in_month($user_id, $month);
		$calendar = $this->calendar($month, $completed_dates);
		$tasks = Model_Task::find_by_user_and_date($user_id, $selected_date);

		$this->template->title = 'Tasks and Calendar - Gomoku Todo';
		$this->template->content = View::forge('tasks/index', array(
			'calendar' => $calendar,
			'current_month' => $month,
			'prev_month' => date('Y-m', strtotime($month.'-01 -1 month')),
			'next_month' => date('Y-m', strtotime($month.'-01 +1 month')),
			'selected_date' => $selected_date,
			'tasks' => $tasks,
			'csrf_token' => $this->csrf_token(),
		));
	}

	public function action_date()
	{
		$date = $this->clean(Input::get('date'));
		if (!$this->validate_date($date)) {
			return $this->json_error('Invalid date format.');
		}

		return $this->json_success(array(
			'tasks' => Model_Task::find_by_user_and_date($this->current_user['id'], $date),
		));
	}

	public function action_create()
	{
		if (Input::method() !== 'POST') {
			return $this->json_error('POST is required.', 405);
		}
		if ($response = $this->require_csrf()) {
			return $response;
		}

		$title = $this->clean(Input::post('title'), 64);
		$memo = $this->clean(Input::post('memo'), 255);
		$date = $this->clean(Input::post('target_date'));
		$error = $this->validate_task_input($title, $memo, $date);
		if ($error) {
			return $this->json_error($error);
		}

		Model_Task::create_task($this->current_user['id'], $title, $memo, $date);
		$this->refresh_day($date);

		return $this->json_success(array(
			'message' => 'Task created.',
			'tasks' => Model_Task::find_by_user_and_date($this->current_user['id'], $date),
			'user' => Model_User::find_by_id($this->current_user['id']),
		), 201);
	}

	public function action_update($id)
	{
		if (Input::method() !== 'POST') {
			return $this->json_error('POST is required.', 405);
		}
		if ($response = $this->require_csrf()) {
			return $response;
		}

		$task = Model_Task::find_by_id($id);
		if (!$task || (int) $task['user_id'] !== (int) $this->current_user['id']) {
			return $this->json_error('Task not found.', 404);
		}

		$title = $this->clean(Input::post('title'), 64);
		$memo = $this->clean(Input::post('memo'), 255);
		$date = $this->clean(Input::post('target_date'));
		$error = $this->validate_task_input($title, $memo, $date);
		if ($error) {
			return $this->json_error($error);
		}

		$old_date = $task['target_date'];
		Model_Task::update_task($id, $this->current_user['id'], $title, $memo, $date);
		$this->refresh_day($old_date);
		$this->refresh_day($date);

		return $this->json_success(array(
			'message' => 'Task updated.',
			'tasks' => Model_Task::find_by_user_and_date($this->current_user['id'], $date),
			'user' => Model_User::find_by_id($this->current_user['id']),
		));
	}

	public function action_toggle($id)
	{
		if (Input::method() !== 'POST') {
			return $this->json_error('POST is required.', 405);
		}
		if ($response = $this->require_csrf()) {
			return $response;
		}

		$task = Model_Task::find_by_id($id);
		if (!$task || (int) $task['user_id'] !== (int) $this->current_user['id']) {
			return $this->json_error('Task not found.', 404);
		}

		Model_Task::set_completed($id, $this->current_user['id'], !((int) $task['is_completed']));
		$this->refresh_day($task['target_date']);

		return $this->json_success(array(
			'message' => 'Completion updated.',
			'tasks' => Model_Task::find_by_user_and_date($this->current_user['id'], $task['target_date']),
			'user' => Model_User::find_by_id($this->current_user['id']),
		));
	}

	public function action_delete($id)
	{
		if (Input::method() !== 'POST') {
			return $this->json_error('POST is required.', 405);
		}
		if ($response = $this->require_csrf()) {
			return $response;
		}

		$task = Model_Task::find_by_id($id);
		if (!$task || (int) $task['user_id'] !== (int) $this->current_user['id']) {
			return $this->json_error('Task not found.', 404);
		}

		Model_Task::delete_task($id, $this->current_user['id']);
		$this->refresh_day($task['target_date']);

		return $this->json_success(array(
			'message' => 'Task deleted.',
			'tasks' => Model_Task::find_by_user_and_date($this->current_user['id'], $task['target_date']),
			'user' => Model_User::find_by_id($this->current_user['id']),
		));
	}

	private function validate_task_input($title, $memo, $date)
	{
		if ($title === '' || mb_strlen($title) > 64) {
			return 'Title is required and must be 64 characters or fewer.';
		}
		if (mb_strlen($memo) > 255) {
			return 'Memo must be 255 characters or fewer.';
		}
		if (!$this->validate_date($date)) {
			return 'Target date is invalid.';
		}

		return null;
	}

	private function refresh_day($date)
	{
		$user_id = $this->current_user['id'];
		$all_completed = Model_Task::all_completed_by_date($user_id, $date);
		Model_Dailyrecord::save_status($user_id, $date, $all_completed);

		$completed_dates = Model_Dailyrecord::completed_dates($user_id);
		Model_User::update_scores(
			$user_id,
			Gomoku::calculate_score($completed_dates),
			Gomoku::current_streak($completed_dates)
		);
		Session::set('user', Model_User::find_by_id($user_id));
	}

	private function calendar($year_month, array $completed_dates)
	{
		$set = array_fill_keys($completed_dates, true);
		$days = (int) date('t', strtotime($year_month.'-01'));
		$week = array_fill(0, 7, null);
		$weeks = array();

		for ($day = 1; $day <= $days; $day++) {
			$date = sprintf('%s-%02d', $year_month, $day);
			$dow = (int) date('w', strtotime($date));
			$week[$dow] = array(
				'day' => $day,
				'date' => $date,
				'completed' => !empty($set[$date]),
			);
			if ($dow === 6) {
				$weeks[] = $week;
				$week = array_fill(0, 7, null);
			}
		}

		if (array_filter($week)) {
			$weeks[] = $week;
		}

		return $weeks;
	}
}
