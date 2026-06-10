<?php

class Model_User extends Model
{
	public static function create_user($nickname, $email, $password)
	{
		list($id) = DB::insert('users')->set(array(
			'nickname' => $nickname,
			'email' => $email,
			'password' => password_hash($password, PASSWORD_BCRYPT),
			'total_score' => 0,
			'score_history' => 0,
			'current_streak' => 0,
			'login_hash' => null,
		))->execute();

		return $id;
	}

	public static function find_by_id($id)
	{
		return DB::select()->from('users')->where('id', '=', $id)->execute()->current();
	}

	public static function find_by_email($email)
	{
		return DB::select()->from('users')->where('email', '=', $email)->execute()->current();
	}

	public static function email_exists($email)
	{
		return (bool) static::find_by_email($email);
	}

	public static function update_login_hash($id, $hash)
	{
		return DB::update('users')->set(array('login_hash' => $hash))->where('id', '=', $id)->execute();
	}

	public static function update_scores($id, $total_score, $current_streak)
	{
		$user = static::find_by_id($id);
		$history = $user ? (int) $user['total_score'] : 0;

		return DB::update('users')->set(array(
			'total_score' => $total_score,
			'score_history' => $history,
			'current_streak' => $current_streak,
		))->where('id', '=', $id)->execute();
	}
}
