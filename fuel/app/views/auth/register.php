<section class="auth-panel">
	<h1>Create Account</h1>
	<p>Register a nickname, email address, and password.</p>
	<form method="post" action="/register" class="form-stack">
		<input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'); ?>">
		<label>
			<span>Nickname</span>
			<input type="text" name="nickname" maxlength="64" required>
		</label>
		<label>
			<span>Email</span>
			<input type="email" name="email" maxlength="255" required>
		</label>
		<label>
			<span>Password</span>
			<input type="password" name="password" minlength="8" maxlength="255" required>
		</label>
		<label>
			<span>Confirm Password</span>
			<input type="password" name="password_confirm" minlength="8" maxlength="255" required>
		</label>
		<button type="submit">Register</button>
	</form>
	<p class="auth-switch"><a href="/login">Back to login</a></p>
</section>
