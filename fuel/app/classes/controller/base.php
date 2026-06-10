<?php

class Controller_Base extends Controller_Template
{
	public $template = 'layouts/app';
	protected $current_user = null;
	protected $auth_required = true;

	public function before()
	{
		parent::before();

		$this->current_user = Session::get('user');
		if ($this->current_user && !empty($this->current_user['id'])) {
			$fresh = Model_User::find_by_id($this->current_user['id']);
			if ($fresh) {
				$this->current_user = $fresh;
				Session::set('user', $fresh);
			}
		}

		if ($this->auth_required && !$this->current_user) {
			Session::set_flash('error', 'Please login first.');
			Response::redirect('login');
		}

		$this->template->current_user = $this->current_user;
		$this->template->title = 'Gomoku Todo';
		$this->template->content = '';
	}

	protected function csrf_token()
	{
		$token = Session::get('csrf_token');
		if (!$token) {
			$token = bin2hex(openssl_random_pseudo_bytes(16));
			Session::set('csrf_token', $token);
		}

		return $token;
	}

	protected function require_csrf()
	{
		$posted = Input::post('csrf_token');
		$session_token = Session::get('csrf_token');
		if (!$posted || !$session_token || !hash_equals($session_token, $posted)) {
			return $this->json_error('Invalid request token.', 403);
		}

		return null;
	}

	protected function json_success($data = array(), $status = 200)
	{
		return $this->json_response(array_merge(array('success' => true), $data), $status);
	}

	protected function json_error($message, $status = 400)
	{
		return $this->json_response(array('success' => false, 'error' => $message), $status);
	}

	protected function json_response(array $data, $status = 200)
	{
		return Response::forge(json_encode($data, JSON_UNESCAPED_UNICODE), $status, array(
			'Content-Type' => 'application/json; charset=utf-8',
		));
	}

	protected function clean($value, $max = null)
	{
		$value = trim((string) $value);
		$value = str_replace("\0", '', $value);
		if ($max !== null && mb_strlen($value) > $max) {
			$value = mb_substr($value, 0, $max);
		}

		return $value;
	}

	protected function validate_date($date)
	{
		$dt = DateTime::createFromFormat('Y-m-d', $date);
		return $dt && $dt->format('Y-m-d') === $date;
	}
}
