<section
	class="todo-board"
	id="todo-app"
	data-selected-date="<?php echo htmlspecialchars($selected_date, ENT_QUOTES, 'UTF-8'); ?>"
	data-csrf-token="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'); ?>"
	data-initial-tasks="<?php echo htmlspecialchars(json_encode($tasks, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>"
>
	<div class="calendar-pane">
		<div class="month-nav">
			<a href="/tasks?month=<?php echo htmlspecialchars($prev_month, ENT_QUOTES, 'UTF-8'); ?>">Prev</a>
			<h1><?php echo htmlspecialchars($current_month, ENT_QUOTES, 'UTF-8'); ?></h1>
			<a href="/tasks?month=<?php echo htmlspecialchars($next_month, ENT_QUOTES, 'UTF-8'); ?>">Next</a>
		</div>

		<table class="calendar">
			<thead>
				<tr>
					<th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($calendar as $week): ?>
					<tr>
						<?php foreach ($week as $day): ?>
							<?php if ($day): ?>
								<td>
									<button
										type="button"
										class="calendar-day <?php echo $day['completed'] ? 'completed' : ''; ?> <?php echo $day['date'] === $selected_date ? 'selected' : ''; ?>"
										data-date="<?php echo htmlspecialchars($day['date'], ENT_QUOTES, 'UTF-8'); ?>"
										data-bind="click: selectDateFromElement"
									>
										<?php echo (int) $day['day']; ?>
									</button>
								</td>
							<?php else: ?>
								<td class="empty"></td>
							<?php endif; ?>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>

	<div class="task-pane">
		<div class="task-pane-header">
			<div>
				<p class="eyebrow">Selected Date</p>
				<h2 data-bind="text: selectedDate"></h2>
			</div>
			<p class="status-text" data-bind="text: message"></p>
		</div>

		<form class="task-form" data-bind="submit: saveTask">
			<input type="date" data-bind="value: formDate" required>
			<input type="text" maxlength="64" placeholder="Title" data-bind="value: formTitle" required>
			<textarea maxlength="255" placeholder="Memo" data-bind="value: formMemo"></textarea>
			<div class="form-actions">
				<button type="submit" data-bind="text: editingId() ? 'Update' : 'Add'"></button>
				<button type="button" class="secondary" data-bind="click: resetForm, visible: editingId">Cancel</button>
			</div>
		</form>

		<ul class="task-list" data-bind="foreach: tasks">
			<li data-bind="css: {done: Number(is_completed) === 1}">
				<label class="task-check">
					<input type="checkbox" data-bind="attr: { checked: Number(is_completed) === 1 }, click: $parent.toggleTask">
					<span data-bind="text: title"></span>
				</label>
				<p data-bind="text: memo, visible: memo"></p>
				<div class="task-actions">
					<button type="button" class="secondary" data-bind="click: $parent.editTask">Edit</button>
					<button type="button" class="danger" data-bind="click: $parent.deleteTask">Delete</button>
				</div>
			</li>
		</ul>
		<p class="empty-state" data-bind="visible: tasks().length === 0">No tasks for this date yet.</p>
	</div>
</section>
