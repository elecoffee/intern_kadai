<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></title>
	<link rel="stylesheet" href="/assets/css/gomoku-todo.css">
</head>
<body>
	<div class="app-shell">
		<?php if (!empty($current_user)): ?>
			<header class="topbar">
				<a class="brand" href="/tasks">Gomoku Todo</a>
				<div class="topbar-stats">
					<span><?php echo htmlspecialchars($current_user['nickname'], ENT_QUOTES, 'UTF-8'); ?></span>
					<span>Score <strong data-score><?php echo (int) $current_user['total_score']; ?></strong></span>
					<span>Streak <strong data-streak><?php echo (int) $current_user['current_streak']; ?></strong> days</span>
					<a class="logout-link" href="/logout">Logout</a>
				</div>
			</header>
		<?php endif; ?>

		<main class="main">
			<?php if ($message = Session::get_flash('success')): ?>
				<div class="alert success"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
			<?php endif; ?>
			<?php if ($message = Session::get_flash('error')): ?>
				<div class="alert error"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
			<?php endif; ?>
			<?php echo $content; ?>
		</main>
	</div>

	<script src="/assets/js/knockout.min.js"></script>
	<script src="/assets/js/gomoku-todo.js"></script>
</body>
</html>
