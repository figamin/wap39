<?php
	require 'info.php';
	
	function recentposts_build($action, $settings, $board) {
		// Possible values for $action:
		//	- all (rebuild everything, initialization)
		//	- news (news has been updated)
		//	- boards (board list changed)
		//	- post (a post has been made)
		//	- post-thread (a thread has been made)
		
		$b = new RecentPosts();
		$b->build($action, $settings);
	}
	function timeAgo($unixTimestamp) {
    $now = time();
    $diff = $now - $unixTimestamp;

    if ($diff < 0) {
        return "In the future";
    }

    $days = floor($diff / 86400);
    $diff %= 86400;
    $hours = floor($diff / 3600);
    $diff %= 3600;
    $minutes = floor($diff / 60);

    $parts = [];
    if ($days > 0) $parts[] = $days . ' day' . ($days > 1 ? 's' : '');
    if ($hours > 0) $parts[] = $hours . ' hour' . ($hours > 1 ? 's' : '');
    if ($minutes > 0) $parts[] = $minutes . ' minute' . ($minutes > 1 ? 's' : '');

    if (empty($parts)) {
        return 'Just now';
    }

    return implode(', ', $parts) . ' ago';
}

	// Wrap functions in a class so they don't interfere with normal Tinyboard operations
	class RecentPosts {
		public function build($action, $settings) {
			global $config;
			
			if ($action == 'all') {
				copy('templates/themes/recent_jun25/' . $settings['basecss'], $config['dir']['home'] . $settings['css']);
			}
			
			$this->excluded = explode(' ', $settings['exclude']);
			
			if ($action == 'all' || $action == 'post' || $action == 'post-thread' || $action == 'post-delete') {
				$action = generation_strategy('sb_recent', array());
				if ($action == 'delete') {
					file_unlink($config['dir']['home'] . $settings['html']);
				}
				elseif ($action == 'rebuild') {
					file_write($config['dir']['home'] . $settings['html'], $this->homepage($settings));
				}
			}
		}
		
		// Build news page
		public function homepage($settings) {
			global $config, $board;
			
			$recent_images = Array();
			$recent_posts = Array();
			$active_threads = Array();
			$stats = Array();
			
			$boards = listBoards();
			
			$query = '';
			foreach ($boards as &$_board) {
				if (in_array($_board['uri'], $this->excluded))
					continue;
				$query .= sprintf("SELECT *, '%s' AS `board` FROM ``posts_%s`` WHERE `files` IS NOT NULL UNION ALL ", $_board['uri'], $_board['uri']);
			}
			$query = preg_replace('/UNION ALL $/', 'ORDER BY `time` DESC LIMIT ' . (int)$settings['limit_images'], $query);
			
			if ($query == '') {
				error(_("Can't build the RecentPosts theme, because there are no boards to be fetched."));
			}

			$query = query($query) or error(db_error());
			
			while ($post = $query->fetch(PDO::FETCH_ASSOC)) {
				openBoard($post['board']);

				if (isset($post['files']))
					$files = json_decode($post['files']);

                if ($files[0]->file == 'deleted' || $files[0]->thumb == 'file') continue;
				
				// board settings won't be available in the template file, so generate links now
				$post['link'] = $config['root'] . $board['dir'] . $config['dir']['res']
				  . link_for($post) . '#' . $post['id'];

				if ($files) {
					if ($files[0]->thumb == 'spoiler') {
						$tn_size = @getimagesize($config['spoiler_image']);
						$post['src'] = $config['spoiler_image'];
						$post['thumbwidth'] = $tn_size[0];
						$post['thumbheight'] = $tn_size[1];
					}
					else {
						$post['src'] = $config['uri_thumb'] . $files[0]->thumb;
						$post['thumbwidth'] = $files[0]->thumbwidth;
						$post['thumbheight'] = $files[0]->thumbheight;
					}
				}
				
				$recent_images[] = $post;
			}
			
			
			$query = '';
			foreach ($boards as &$_board) {
				if (in_array($_board['uri'], $this->excluded))
					continue;
				$query .= sprintf("SELECT *, '%s' AS `board` FROM ``posts_%s`` UNION ALL ", $_board['uri'], $_board['uri']);
			}
			$query = preg_replace('/UNION ALL $/', 'ORDER BY `time` DESC LIMIT ' . (int)$settings['limit_posts'], $query);
			$query = query($query) or error(db_error());
			
			while ($post = $query->fetch(PDO::FETCH_ASSOC)) {
				openBoard($post['board']);
				
				$post['link'] = $config['root'] . $board['dir'] . $config['dir']['res'] . link_for($post) . '#' . $post['id'];
				if ($post['body'] != "")
					$post['snippet'] = pm_snippet($post['body'], 60);
				else
					$post['snippet'] = "<em>" . _("[Attached a File]") . "</em>";
				$post['board_name'] = $board['name'];
				
				$recent_posts[] = $post;
			}
			
			// Fetch threads ordered by bump time to get most active threads
			$query = '';
			foreach ($boards as &$_board) {
				if (in_array($_board['uri'], $this->excluded))
					continue;
				$query .= sprintf("SELECT *, '%s' AS `board` FROM ``posts_%s`` WHERE `thread` IS NULL UNION ALL ", $_board['uri'], $_board['uri']);
			}
			$query = preg_replace('/UNION ALL $/', 'ORDER BY `bump` DESC LIMIT 20', $query);
			$query = query($query) or error(db_error());
			
			while ($thread = $query->fetch(PDO::FETCH_ASSOC)) {
				openBoard($thread['board']);
				
				$thread['link'] = $config['root'] . $board['dir'] . $config['dir']['res'] . link_for($thread) . '#' . $thread['id'];
				$thread['board_name'] = $board['name'];
				$thread['uri'] = $board['uri'];
				
				// Count replies for this thread
				$count_query = query(sprintf(
					"SELECT COUNT(*) AS reply_count FROM ``posts_%s`` WHERE `thread` = %d",
					$thread['board'],
					(int)$thread['id']
				)) or error(db_error());
				
				$count_result = $count_query->fetch(PDO::FETCH_ASSOC);
				$thread['replies'] = $count_result ? (int)$count_result['reply_count'] : 0;
				
				// Set time_ago using bump time (which updates when thread gets replies)
				$thread['time_ago'] = timeAgo($thread['bump']);
				
				// Handle thumbnail
				if (isset($thread['embed'])) {
					if (strpos($thread['embed'], 'https://www.youtube.com') === 0 || strpos($thread['embed'], 'https://youtu.be') === 0) {
						// Extract video ID
						$video_id = null;
						
						if (preg_match('/youtu\.be\/([a-zA-Z0-9_-]+)/', $thread['embed'], $matches)) {
							$video_id = $matches[1];
						} elseif (preg_match('/v=([a-zA-Z0-9_-]+)/', $thread['embed'], $matches)) {
							$video_id = $matches[1];
						}
						
						if ($video_id) {
							$thread['thumbnail'] = "https://img.youtube.com/vi/{$video_id}/default.jpg";
						}
					}
				} else if (!empty($thread['files'])) {
					$temp_json = json_decode($thread['files'], true);
					if (isset($temp_json[0]['thumb'])) {
						$thread['thumbnail'] = '/' . $thread['uri'] . '/thumb/' . $temp_json[0]['thumb'];
					}
				}
				
				// Handle subject with proper ellipsis logic and UTF-8 safety
				if (is_null($thread['subject']) || empty(trim($thread['subject']))) {
					// Use body_nomarkup if no subject
					$subject_text = isset($thread['body_nomarkup']) ? $thread['body_nomarkup'] : $thread['body'];
				} else {
					// Use existing subject
					$subject_text = $thread['subject'];
				}
				
				// Clean up corrupted UTF-8 characters more aggressively
				$subject_text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $subject_text); // Remove control chars
				$subject_text = @iconv('UTF-8', 'UTF-8//IGNORE', $subject_text);
				if ($subject_text === false) {
					// Fallback: remove replacement characters manually
					$subject_text = str_replace(' ', '', $subject_text);
					$subject_text = mb_convert_encoding($subject_text, 'UTF-8', 'UTF-8');
				}
				
				// Trim whitespace
				$subject_text = trim($subject_text);
				
				// Apply length limit and ellipsis
				if (mb_strlen($subject_text, 'UTF-8') > 55) {
					$thread['subject'] = mb_substr($subject_text, 0, 55, 'UTF-8') . "&#8230;";
				} else {
					$thread['subject'] = $subject_text;
				}
				
				$active_threads[] = $thread;
			}
			
			// Remove duplicates and limit to 8 threads
			$unique_threads = [];
			$filtered_active_threads = [];
			
			foreach ($active_threads as $thread) {
				// Create unique key from board and thread ID
				$key = $thread['board'] . '|' . $thread['id'];
				
				if (!isset($unique_threads[$key])) {
					$unique_threads[$key] = true;
					$filtered_active_threads[] = $thread;
				}
			}
			
			$active_threads = array_slice($filtered_active_threads, 0, 8);
			
			// Total posts
			$query = 'SELECT SUM(`top`) FROM (';
			foreach ($boards as &$_board) {
				if (in_array($_board['uri'], $this->excluded))
					continue;
				$query .= sprintf("SELECT MAX(`id`) AS `top` FROM ``posts_%s`` UNION ALL ", $_board['uri']);
			}
			$query = preg_replace('/UNION ALL $/', ') AS `posts_all`', $query);
			$query = query($query) or error(db_error());
			$stats['total_posts'] = number_format($query->fetchColumn());
			
			// Unique IPs
			$query = 'SELECT COUNT(DISTINCT(`ip`)) FROM (';
			foreach ($boards as &$_board) {
				if (in_array($_board['uri'], $this->excluded))
					continue;
				$query .= sprintf("SELECT `ip` FROM ``posts_%s`` UNION ALL ", $_board['uri']);
			}
			$query = preg_replace('/UNION ALL $/', ') AS `posts_all`', $query);
			$query = query($query) or error(db_error());
			$stats['unique_posters'] = number_format($query->fetchColumn());
			
			// Active content
			$query = 'SELECT DISTINCT(`files`) FROM (';
			foreach ($boards as &$_board) {
				if (in_array($_board['uri'], $this->excluded))
					continue;
				$query .= sprintf("SELECT `files` FROM ``posts_%s`` UNION ALL ", $_board['uri']);
			}
			$query = preg_replace('/UNION ALL $/', ' WHERE `num_files` > 0) AS `posts_all`', $query);
			$query = query($query) or error(db_error());
			$files = $query->fetchAll();
			$stats['active_content'] = 0;
			foreach ($files as &$file) {
				preg_match_all('/"size":([0-9]*)/', $file[0], $matches);
				$stats['active_content'] += array_sum($matches[1]);
			}

			return Element('themes/recent/recent.html', Array(
				'settings' => $settings,
				'config' => $config,
				'boardlist' => createBoardlist(),
				'recent_images' => $recent_images,
				'recent_posts' => $recent_posts,
				'active_threads' => $active_threads,
				'stats' => $stats
			));
		}
	};
	
?>