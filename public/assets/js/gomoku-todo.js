(function () {
	var root = document.getElementById('todo-app');
	if (!root || !window.ko) {
		return;
	}

	function parseInitialTasks() {
		try {
			return JSON.parse(root.getAttribute('data-initial-tasks') || '[]');
		} catch (e) {
			return [];
		}
	}

	function postForm(url, values) {
		return fetch(url, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
			},
			body: new URLSearchParams(values)
		}).then(function (response) {
			return response.json().then(function (json) {
				if (!response.ok || !json.success) {
					throw new Error(json.error || 'Request failed.');
				}
				return json;
			});
		});
	}

	function ViewModel() {
		var self = this;
		this.csrfToken = root.getAttribute('data-csrf-token');
		this.selectedDate = ko.observable(root.getAttribute('data-selected-date'));
		this.formDate = ko.observable(this.selectedDate());
		this.formTitle = ko.observable('');
		this.formMemo = ko.observable('');
		this.editingId = ko.observable(null);
		this.tasks = ko.observableArray(parseInitialTasks());
		this.message = ko.observable('');

		this.selectDateFromElement = function (_, event) {
			var date = event.currentTarget.getAttribute('data-date');
			self.selectDate(date);
		};

		this.selectDate = function (date) {
			self.selectedDate(date);
			self.formDate(date);
			self.resetForm();
			fetch('/tasks/date?date=' + encodeURIComponent(date))
				.then(function (response) { return response.json(); })
				.then(function (json) {
					if (!json.success) {
						throw new Error(json.error || 'Failed to load tasks.');
					}
					self.tasks(json.tasks);
					document.querySelectorAll('.calendar-day').forEach(function (button) {
						button.classList.toggle('selected', button.getAttribute('data-date') === date);
					});
				})
				.catch(function (error) {
					self.message(error.message);
				});
		};

		this.saveTask = function () {
			var id = self.editingId();
			var url = id ? '/tasks/update/' + id : '/tasks/create';
			postForm(url, {
				csrf_token: self.csrfToken,
				title: self.formTitle(),
				memo: self.formMemo(),
				target_date: self.formDate()
			}).then(function (json) {
				self.selectedDate(self.formDate());
				self.tasks(json.tasks);
				self.afterMutation(json);
				self.resetForm();
			}).catch(function (error) {
				self.message(error.message);
			});
		};

		this.editTask = function (task) {
			self.editingId(task.id);
			self.formTitle(task.title);
			self.formMemo(task.memo || '');
			self.formDate(task.target_date);
			self.message('Editing task.');
		};

		this.toggleTask = function (task) {
			postForm('/tasks/toggle/' + task.id, {
				csrf_token: self.csrfToken
			}).then(function (json) {
				self.tasks(json.tasks);
				self.afterMutation(json);
			}).catch(function (error) {
				self.message(error.message);
			});
			return true;
		};

		this.deleteTask = function (task) {
			if (!window.confirm('Delete this task?')) {
				return;
			}
			postForm('/tasks/delete/' + task.id, {
				csrf_token: self.csrfToken
			}).then(function (json) {
				self.tasks(json.tasks);
				self.afterMutation(json);
			}).catch(function (error) {
				self.message(error.message);
			});
		};

		this.resetForm = function () {
			self.editingId(null);
			self.formTitle('');
			self.formMemo('');
			self.formDate(self.selectedDate());
		};

		this.afterMutation = function (json) {
			self.message(json.message || 'Saved.');
			if (json.user) {
				var score = document.querySelector('[data-score]');
				var streak = document.querySelector('[data-streak]');
				if (score) {
					score.textContent = json.user.total_score;
				}
				if (streak) {
					streak.textContent = json.user.current_streak;
				}
			}
			self.updateCalendarDay();
		};

		this.updateCalendarDay = function () {
			var date = self.selectedDate();
			var button = document.querySelector('.calendar-day[data-date="' + date + '"]');
			if (!button) {
				return;
			}
			var tasks = self.tasks();
			var allDone = tasks.length > 0 && tasks.every(function (task) {
				return Number(task.is_completed) === 1;
			});
			button.classList.toggle('completed', allDone);
		};
	}

	ko.applyBindings(new ViewModel(), root);
}());
