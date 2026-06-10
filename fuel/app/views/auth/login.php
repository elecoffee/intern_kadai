<section class="auth-panel">
	<h1>Gomoku Todo</h1>
	<p>Complete daily tasks, fill the calendar, and build your score.</p>
	<form method="post" action="/login" class="form-stack">
		<input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'); ?>">
		<label>
			<span>Email</span>
			<input type="email" name="email" value="<?php echo htmlspecialchars($last_email, ENT_QUOTES, 'UTF-8'); ?>" required>
		</label>
		<label>
			<span>Password</span>
			<input type="password" name="password" required>
		</label>
		<button type="submit">Login</button>
	</form>
	<p class="auth-switch"><a href="/register">Create an account</a></p>
</section>
