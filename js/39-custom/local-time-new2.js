$(document).ready(function(){
	'use strict';

	var iso8601 = function(s) {
		// Ensure valid ISO8601 string
		var parts = s.split('T');
		if (parts.length === 2) {
			var timeParts = parts[1].split(':');
			if (timeParts.length === 3) {
				var seconds = timeParts[2];
				if (seconds.length > 2) {
					seconds = seconds.substr(0, 2) + '.' + seconds.substr(2);
				}
				if (parseFloat(seconds) > 59) {
					seconds = '59';
				}
				timeParts[2] = seconds;
			}
			parts[1] = timeParts.join(':');
		}
		s = parts.join('T');
		if (!s.endsWith('Z')) {
			s += 'Z';
		}
		return new Date(s); // This always parses as UTC regardless of display format
	};

	var zeropad = function(num, count) {
		return [Math.pow(10, count - num.toString().length), num].join('').substr(1);
	};

	var formatDateCustom = function(t) {
		var format = localStorage.date_display_format || 'M/D/Y'; // Changed default here
		var d = zeropad(t.getDate(), 2);
		var m = zeropad(t.getMonth() + 1, 2);
		var y = t.getFullYear().toString();
		var shortY = y.slice(2);
		var timeStr = zeropad(t.getHours(), 2) + ":" + zeropad(t.getMinutes(), 2) + ":" + zeropad(t.getSeconds(), 2);
		var dayStr = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"][t.getDay()];
		let dateStr = '';

		switch(format) {
			case 'M/D/Y':
				dateStr = `${m}/${d}/${shortY}`;
				break;
			case 'Y/M/D':
				dateStr = `${y}/${m}/${d}`;
				break;
			case 'YYYY-MM-DD':
				dateStr = `${y}-${m}-${d}`;
				break;
			case 'Longform':
				dateStr = t.toLocaleDateString(undefined, {
					year: 'numeric',
					month: 'long',
					day: 'numeric'
			 });
				break;
			case 'D/M/Y':
			default:
				dateStr = `${d}/${m}/${shortY}`;
				break;
		}

		return `${dateStr} (${dayStr}) ${timeStr}`;
	};

	var dateformat = (typeof strftime === 'undefined') ? formatDateCustom : function(t) {
		return strftime(window.post_date, t, datelocale);
	};

	function timeDifference(current, previous) {
		var msPerMinute = 60 * 1000;
		var msPerHour = msPerMinute * 60;
		var msPerDay = msPerHour * 24;
		var msPerMonth = msPerDay * 30;
		var msPerYear = msPerDay * 365;

		var elapsed = current - previous;

		if (elapsed < msPerMinute) {
			return 'Just now';
		} else if (elapsed < msPerHour) {
			var mins = Math.round(elapsed / msPerMinute);
			return mins + (mins === 1 ? ' minute ago' : ' minutes ago');
		} else if (elapsed < msPerDay) {
			var hrs = Math.round(elapsed / msPerHour);
			return hrs + (hrs === 1 ? ' hour ago' : ' hours ago');
		} else if (elapsed < msPerMonth) {
			var days = Math.round(elapsed / msPerDay);
			return days + (days === 1 ? ' day ago' : ' days ago');
		} else if (elapsed < msPerYear) {
			var months = Math.round(elapsed / msPerMonth);
			return months + (months === 1 ? ' month ago' : ' months ago');
		} else {
			var years = Math.round(elapsed / msPerYear);
			return years + (years === 1 ? ' year ago' : ' years ago');
		}
	}

	var do_localtime = function(elem) {
		var times = elem.getElementsByTagName('time');
		var currentTime = Date.now();

		for (var i = 0; i < times.length; i++) {
			var t = times[i].getAttribute('datetime');
			var postTime = iso8601(t);

			times[i].setAttribute('data-local', 'true');

			if (localStorage.show_relative_time === 'true') {
				times[i].innerHTML = timeDifference(currentTime, postTime.getTime());
				times[i].setAttribute('title', dateformat(postTime));
			} else {
				times[i].innerHTML = dateformat(postTime);
				times[i].setAttribute('title', timeDifference(currentTime, postTime.getTime()));
			}
		}
	};

	if (window.Options && Options.get_tab('general') && window.jQuery) {
		var interval_id;
		Options.extend_tab('general', `
			<label id="show-relative-time">
				<input type="checkbox"> ${_('Show relative time')}
			</label>
			<div id="date-format-container">
				<label for="date-format">${_('Date format')}:</label>
				<select id="date-format">
					<option value="D/M/Y">D/M/Y</option>
					<option value="M/D/Y">M/D/Y</option>
					<option value="Y/M/D">Y/M/D</option>
					<option value="YYYY-MM-DD">YYYY-MM-DD</option>
					<option value="Longform">Longform</option>
				</select>
			</div>
		`);

		// Set default for relative time
		if (localStorage.show_relative_time !== 'true') {
			localStorage.show_relative_time = 'false';
			$('#show-relative-time>input').prop('checked', false);
		} else {
			$('#show-relative-time>input').prop('checked', true);
			interval_id = setInterval(do_localtime, 30000, document);
		}

		// Set default date format if not set
		if (!localStorage.date_display_format) {
			localStorage.date_display_format = 'M/D/Y';
		}

		$('#date-format').val(localStorage.date_display_format);

		$('#show-relative-time>input').on('change', function() {
			if (this.checked) {
				localStorage.show_relative_time = 'true';
				interval_id = setInterval(do_localtime, 30000, document);
			} else {
				localStorage.show_relative_time = 'false';
				clearInterval(interval_id);
			}
			do_localtime(document);
		});

		$('#date-format').on('change', function() {
			localStorage.date_display_format = this.value;
			do_localtime(document);
		});

		$(document).on('new_post', function(e, post) {
			do_localtime(post);
		});
	}

	do_localtime(document);
});
