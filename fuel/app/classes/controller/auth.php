<?php

class Controller_Auth extends Controller_Base
{
	protected $auth_required = false;

	public function action_login()
	{
		if ($this->current_user) {
			Response::redirect('tasks');
		}

		if (Input::method() === 'POST') {
			if ($response = $this->require_csrf()) {
				return $response;
			}

			$email = $this->clean(Input::post('email'), 255);
			$password = (string) Input::post('password');
			$user = Model_User::find_by_email($email);

			if (!$user || !password_verify($password, $user['password'])) {
				Session::set_flash('error', 'Email or password is incorrect.');
				Response::redirect('login');
			}

			$login_hash = hash('sha256', $user['id'].$user['email'].bin2hex(openssl_random_pseudo_bytes(16)));
			Model_User::update_login_hash($user['id'], $login_hash);
			Cookie::set('todo_last_email', $email, 60 * 60 * 24 * 30);
			Session::set('user', Model_User::find_by_id($user['id']));
			Session::set_flash('success', 'Logged in.');
			Response::redirect('tasks');
		}

		$this->template->title = 'Login - Gomoku Todo';
		$this->template->content = View::forge('auth/login', array(
			'csrf_token' => $this->csrf_token(),
			'last_email' => Cookie::get('todo_last_email', ''),
		));
	}

	public function action_register()
	{
		if ($this->current_user) {
			Response::redirect('tasks');
		}

		if (Input::method() === 'POST') {
			if ($response = $this->require_csrf()) {
				return $response;
			}

			$nickname = $this->clean(Input::post('nickname'), 64);
			$email = $this->clean(Input::post('email'), 255);
			$password = (string) Input::post('password');
			$password_confirm = (string) Input::post('password_confirm');

			if ($nickname === '' || mb_strlen($nickname) > 64) {
				Session::set_flash('error', 'Nickname is required and must be 64 characters or fewer.');
				Response::redirect('register');
			}
			if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
				Session::set_flash('error', 'Email format is invalid.');
				Response::redirect('register');
			}
			if (strlen($password) < 8 || $password !== $password_confirm) {
				Session::set_flash('error', 'Password must be at least 8 characters and match confirmation.');
				Response::redirect('register');
			}
			if (Model_User::email_exists($email)) {
				Session::set_flash('error', 'This email is already registered.');
				Response::redirect('register');
			}

			$user_id = Model_User::create_user($nickname, $email, $password);
			Session::set('user', Model_User::find_by_id($user_id));
			Session::set_flash('success', 'Account created.');
			Response::redirect('tasks');
		}

		$this->template->title = 'Register - Gomoku Todo';
		$this->template->content = View::forge('auth/register', array(
			'csrf_token' => $this->csrf_token(),
		));
	}

	public function action_logout()
	{
		Session::delete('user');
		Session::set_flash('success', 'Logged out.');
		Response::redirect('login');
	}
}
