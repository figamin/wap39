<?php
	require 'info.php';
	
	function recentposts_build($action, $settings, $board) {
		$b = new RecentPosts();
		$b->build($action, $settings);
	}

	function timeAgo($unixTimestamp) {
		$now = time();
		$diff = $now - $unixTimestamp;

		if ($diff < 0) return "In the future";

		$days = floor($diff / 86400);
		$diff %= 86400;
		$hours = floor($diff / 3600);
		$diff %= 3600;
		$minutes = floor($diff / 60);

		$parts = [];
		if ($days > 0) $parts[] = $days . ' day' . ($days > 1 ? 's' : '');
		if ($hours > 0) $parts[] = $hours . ' hour' . ($hours > 1 ? 's' : '');
		if ($minutes > 0) $parts[] = $minutes . ' minute' . ($minutes > 1 ? 's' : '');

		return empty($parts) ? 'Just now' : implode(', ', $parts) . ' ago';
	}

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
		
		/**
		 * Advanced formatting helper.
		 * Preserves Spoilers, Emotes, Quotes, Greentext, and Mikutext context through the snippet process.
		 */
		private function formatPostContent($text, $length) {
			$replacements_map = array();
			
			// 0. Remove Fortunes (Text or Spans)
			// Removes generic "Your fortune: ..." lines ending in a break or end-of-string
			$text = preg_replace('/Your fortune:.*?(?:<br\s*\/?>|$)/i', '', $text);
			// Removes specific fortune spans if the board uses a plugin that wraps them
			$text = preg_replace('/<span class="fortune">.*?<\/span>/is', '', $text);
			
			// 1. Spoilers: Save and hide
			$text = preg_replace_callback('/<span class="spoiler">.*?<\/span>/is', function($m) use (&$replacements_map) {
				$t = " __SPL" . count($replacements_map) . "__ ";
				$replacements_map[trim($t)] = '<span class="spoiler" style="background: #151515; color: #666666; padding: 2px; border: 1px solid #666666; border-radius: 2px; font-style: normal; font-size: smaller; display: inline-block; text-decoration: none;">SPOILER</span>';
				return $t;
			}, $text);
			
			// 2. Emotes: Save and hide
			$text = preg_replace_callback('/<img\s+[^>]*src=["\']([^"\']+)["\'][^>]*>/i', function($m) use (&$replacements_map) {
				$src = $m[1];
				$title = basename($src);
				if (preg_match('/title=["\']([^"\']+)["\']/i', $m[0], $tm)) $title = $tm[1];
				
				$t = " __EM" . count($replacements_map) . "__ ";
				$replacements_map[trim($t)] = '<img src="'.$src.'" title="'.$title.'" alt="'.$title.'" style="width:20px; height:20px; vertical-align:middle; border:none; display:inline-block;" />';
				return $t;
			}, $text);

			// 3. Pre-process Greentext (Source HTML)
			// We look for span.quote to respect the board's parsing context.
			$text = preg_replace('/<span class="quote">((?:(?!<\/span>).)*)<\/span>/is', '[G]$1[/G]', $text);
			
			// 3.5 Pre-process Mikutext (Source HTML)
			// Looks for span.mikutext (Standard 39chan/Vichan implementation for < text)
			// If your board uses class="aqua" or class="heading" for this, change "mikutext" below to that class name.
			$text = preg_replace('/<span class="mikutext">((?:(?!<\/span>).)*)<\/span>/is', '[M]$1[/M]', $text);
			
			// 4. Pre-process Quotes (Source HTML)
			// Matches >>123 or >>>/board/123 that might be plain text or inside links
			$text = preg_replace('/(&gt;&gt;(?:&gt;\/)?[a-z0-9\/]+)/i', '[Q]$1[/Q]', $text);
			
			// 5. Generate Snippet
			// pm_snippet strips tags but keeps our markers [G], [M], and [Q]
			$snippet = pm_snippet($text, $length);
			
			// 6. Convert Markers to Styled Spans
		
			// Greentext: Green (#789922), Normal style (forced no-italics)
			$snippet = str_replace('[G]', '<span style="color: #789922; font-style: normal;">', $snippet);
			$snippet = str_replace('[/G]', '</span>', $snippet);
			$snippet = str_replace('[/G', '</span>', $snippet); // Fix truncation

			// Mikutext: Teal (#33CCBB), Normal style
			$snippet = str_replace('[M]', '<span style="color: #33CCBB; font-style: normal;">', $snippet);
			$snippet = str_replace('[/M]', '</span>', $snippet);
			$snippet = str_replace('[/M', '</span>', $snippet); // Fix truncation
		
			// Quotes: BOLD, Normal style, No cyan
			$snippet = str_replace('[Q]', '<span style="font-weight: bold; font-style: normal; text-decoration: none;">', $snippet);
			$snippet = str_replace('[/Q]', '</span>', $snippet);
			$snippet = str_replace('[/Q', '</span>', $snippet);
			
			// 7. Cleanup (Fix unclosed spans if truncation happened inside a block)
			if (substr_count($snippet, '<span style="') > substr_count($snippet, '</span>')) {
				$snippet .= '</span>';
			}
	
			// 8. Restore Spoilers/Emotes
			foreach ($replacements_map as $token => $html) {
				$snippet = str_replace(trim($token), $html, $snippet);
			}
			
			// Remove any partial tokens at the end
			$snippet = preg_replace('/__(EM|SPL)\d*$/', '', $snippet);
			
			return $snippet;
		}

		public function homepage($settings) {
			global $config, $board;
			
			$recent_images = Array();
			$recent_posts = Array();
			$active_threads = Array();
			$stats = Array();
			
			$boards = listBoards();
			
			// --- RECENT IMAGES ---
			$query = '';
			foreach ($boards as &$_board) {
				if (in_array($_board['uri'], $this->excluded)) continue;
				$query .= sprintf("SELECT *, '%s' AS `board` FROM ``posts_%s`` WHERE `files` IS NOT NULL UNION ALL ", $_board['uri'], $_board['uri']);
			}
			$query = preg_replace('/UNION ALL $/', 'ORDER BY `time` DESC LIMIT ' . (int)$settings['limit_images'], $query);
			
			if ($query == '') error(_("Can't build the RecentPosts theme, because there are no boards to be fetched."));

			$query = query($query) or error(db_error());
			
			while ($post = $query->fetch(PDO::FETCH_ASSOC)) {
				openBoard($post['board']);

				if (isset($post['files'])) $files = json_decode($post['files']);
                if ($files[0]->file == 'deleted' || $files[0]->thumb == 'file') continue;
				
				$post['link'] = $config['root'] . $board['dir'] . $config['dir']['res'] . link_for($post) . '#' . $post['id'];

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
			
			// --- RECENT POSTS ---
			$query = '';
			foreach ($boards as &$_board) {
				if (in_array($_board['uri'], $this->excluded)) continue;
				$query .= sprintf("SELECT *, '%s' AS `board` FROM ``posts_%s`` UNION ALL ", $_board['uri'], $_board['uri']);
			}
			$query = preg_replace('/UNION ALL $/', 'ORDER BY `time` DESC LIMIT ' . (int)$settings['limit_posts'], $query);
			$query = query($query) or error(db_error());
			
			while ($post = $query->fetch(PDO::FETCH_ASSOC)) {
				openBoard($post['board']);
				$post['link'] = $config['root'] . $board['dir'] . $config['dir']['res'] . link_for($post) . '#' . $post['id'];
				
				if ($post['body'] != "") {
					$post['snippet'] = $this->formatPostContent($post['body'], 80);
				} else {
					$post['snippet'] = "<em>" . _("[Attached a File]") . "</em>";
				}
				$post['board_name'] = $board['name'];
				$recent_posts[] = $post;
			}
			
			// --- ACTIVE THREADS ---
			$query = '';
			foreach ($boards as &$_board) {
				if (in_array($_board['uri'], $this->excluded)) continue;
				$query .= sprintf("SELECT *, '%s' AS `board` FROM ``posts_%s`` WHERE `thread` IS NULL UNION ALL ", $_board['uri'], $_board['uri']);
			}
			$query = preg_replace('/UNION ALL $/', 'ORDER BY `bump` DESC LIMIT 20', $query);
			$query = query($query) or error(db_error());
			
			while ($thread = $query->fetch(PDO::FETCH_ASSOC)) {
				openBoard($thread['board']);
				
				$thread['link'] = $config['root'] . $board['dir'] . $config['dir']['res'] . link_for($thread) . '#' . $thread['id'];
				$thread['board_name'] = $board['name'];
				$thread['uri'] = $board['uri'];
				
				$count_query = query(sprintf("SELECT COUNT(*) AS reply_count FROM ``posts_%s`` WHERE `thread` = %d", $thread['board'], (int)$thread['id']));
				$count_result = $count_query->fetch(PDO::FETCH_ASSOC);
				$thread['replies'] = $count_result ? (int)$count_result['reply_count'] : 0;
				
				$thread['bump_timestamp'] = $thread['bump'];
				$thread['time_ago'] = timeAgo($thread['bump']);
				
				if (isset($thread['embed'])) {
					if (strpos($thread['embed'], 'https://www.youtube.com') === 0 || strpos($thread['embed'], 'https://youtu.be') === 0) {
						$video_id = null;
						if (preg_match('/youtu\.be\/([a-zA-Z0-9_-]+)/', $thread['embed'], $matches)) $video_id = $matches[1];
						elseif (preg_match('/v=([a-zA-Z0-9_-]+)/', $thread['embed'], $matches)) $video_id = $matches[1];
						if ($video_id) $thread['thumbnail'] = "https://img.youtube.com/vi/{$video_id}/default.jpg";
					}
				} else if (!empty($thread['files'])) {
					$temp_json = json_decode($thread['files'], true);
					if (isset($temp_json[0]['thumb'])) $thread['thumbnail'] = '/' . $thread['uri'] . '/thumb/' . $temp_json[0]['thumb'];
				}
				
				// Handle Subject / Snippet
				// We generate the formatted snippet first.
				$body_formatted = $this->formatPostContent($thread['body'], 55);
				
				if (is_null($thread['subject']) || empty(trim($thread['subject']))) {
					// Fallback: Use body as subject.
					// Fix for Italics: Strip all tags except the ones we want (span for colors, img for emotes).
					// This removes <em>, <strong>, etc., ensuring the title looks normal.
					$thread['subject'] = strip_tags($body_formatted, '<span><img>');
				} else {
					// Use existing subject (plain text truncation)
					$subj = $thread['subject'];
					$subj = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $subj);
					$subj = @iconv('UTF-8', 'UTF-8//IGNORE', $subj);
					if ($subj === false) { $subj = mb_convert_encoding($subj, 'UTF-8', 'UTF-8'); }
					
					if (mb_strlen($subj, 'UTF-8') > 55) {
						$thread['subject'] = mb_substr($subj, 0, 48, 'UTF-8') . "&#8230;";
					}
				}
				
				// We still pass the full formatted body as 'snippet' in case the template uses it elsewhere
				$thread['snippet'] = $body_formatted;
				
				$active_threads[] = $thread;
			}
			
			$unique_threads = [];
			$filtered_active_threads = [];
			foreach ($active_threads as $thread) {
				$key = $thread['board'] . '|' . $thread['id'];
				if (!isset($unique_threads[$key])) {
					$unique_threads[$key] = true;
					$filtered_active_threads[] = $thread;
				}
			}
			$active_threads = array_slice($filtered_active_threads, 0, 8);
			
			// Stats
			$query = 'SELECT SUM(`top`) FROM (';
			foreach ($boards as &$_board) {
				if (in_array($_board['uri'], $this->excluded)) continue;
				$query .= sprintf("SELECT MAX(`id`) AS `top` FROM ``posts_%s`` UNION ALL ", $_board['uri']);
			}
			$query = preg_replace('/UNION ALL $/', ') AS `posts_all`', $query);
			$query = query($query) or error(db_error());
			$stats['total_posts'] = number_format($query->fetchColumn());
			
			$query = 'SELECT COUNT(DISTINCT(`ip`)) FROM (';
			foreach ($boards as &$_board) {
				if (in_array($_board['uri'], $this->excluded)) continue;
				$query .= sprintf("SELECT `ip` FROM ``posts_%s`` UNION ALL ", $_board['uri']);
			}
			$query = preg_replace('/UNION ALL $/', ') AS `posts_all`', $query);
			$query = query($query) or error(db_error());
			$stats['unique_posters'] = number_format($query->fetchColumn());
			
			$query = 'SELECT DISTINCT(`files`) FROM (';
			foreach ($boards as &$_board) {
				if (in_array($_board['uri'], $this->excluded)) continue;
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