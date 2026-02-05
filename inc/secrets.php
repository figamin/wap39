<?php

/*
*  Instance Configuration
*  ----------------------
*  Edit this file and not config.php for imageboard configuration.
*
*  You can copy values from config.php (defaults) and paste them here.
*/
	$config['flood_time'] = 10;
	$config['flood_time_ip'] = 120;
	$config['flood_time_same'] = 30;
	$config['max_body'] = 1800;
	$config['domain'] = 'https://39chan.moe';
	$config['reply_limit'] = 250;
	$config['max_links'] = 20;
	$config['max_filesize'] = 10485760;
	$config['thumb_width'] = 255;
	$config['thumb_height'] = 255;
	$config['max_width'] = 10000;
	$config['max_height'] = 10000;
	$config['threads_per_page'] = 10;
	$config['max_pages'] = 100;
	$config['threads_preview'] = 5;
	$config['root'] = '/';
	$config['gnu_md5'] = '1';
	$config['anonymous'] = 'Mikudayo';
	$config['max_images'] = 4;
	$config['stylesheets']['Yotsuba P'] = 'yotsubap.css';
	$config['stylesheets']['Hachune Dark'] = 'hachune_dark.css';
	$config['stylesheets']['Hachune Classic'] = 'hachune.css';
	$config['stylesheets']['Photon'] = 'truephoton.css';
	$config['stylesheets']['Tomorrow'] = 'tomorrow.css';
	$config['stylesheets']['Janitor'] = 'janitor.css';
	$config['stylesheets']['Futaba Light'] = 'futaba-light.css';
	$config['stylesheets']['NeoFutaba'] = 'neofutaba.css';
	$config['stylesheets']['Warosu'] = 'warosu.css';
	$config['stylesheets']['Miku Legacy'] = 'miku.css';
	$config['stylesheets']['Mikuchong'] = 'mikuchong.css';
	$config['stylesheets']['Uboachan Gray'] = 'uboachan-gray.css';
	$config['stylesheets']['End'] = 'end.css';
	$config['stylesheets']['Modern Dark'] = 'moderndark.css';
	$config['stylesheets']['Fella'] = 'fella.css';
	$config['stylesheets']['Zatsune Miku'] = 'zatsune.css';
	$config['stylesheets']['Ritsundere'] = 'ritsundere.css';
	$config['stylesheets']['Eyesore'] = 'eyesore.css';
	$config['stylesheets']['Degenerate'] = 'paheal.css';
	$config['default_stylesheet'] = array('Hachune Dark', $config['stylesheets']['Hachune Dark']);
	        $config['image_reject_repost'] = false;
$config['image_reject_repost_in_thread'] = true;
	$config['field_disable_reply_subject'] = true;
	$config['boards'] = array(
    array('home' => '/', 'all' => '/all/', 'search' => '/search.php', 'radio' => '/radio.html', 'downloads' => 'http://tcc.39chan.moe/'),
    array('leek', 'mmd', 'live', 'o', 'c'),
    array('g', 'j', 'meta'),
    array('login' => '/mod.php?', 'status' => 'https://stats.uptimerobot.com/OdWm6iTfcy')
    );

	//$config['thumb_width'] = 125;
	//$config['thumb_height'] = 125;

	//Slur filters
	$config['wordfilters'][] = array('nigger', 'tomodachi');
	$config['wordfilters'][] = array('n1gger', 'tomodachi');
	$config['wordfilters'][] = array('nigg3r', 'tomodachi');
	$config['wordfilters'][] = array('kneegger', 'tomodachi');
	$config['wordfilters'][] = array('ngger', 'tomodachi');
	$config['wordfilters'][] = array('nugger', 'tomodachi');
	$config['wordfilters'][] = array('nigguh', 'tomodachi');
	$config['wordfilters'][] = array('nigga', 'tomodachi');
	$config['wordfilters'][] = array('niga', 'tomodachi');
	$config['wordfilters'][] = array('groid', 'tomodachi');
	$config['wordfilters'][] = array('darkie', 'tomodachi');
	$config['wordfilters'][] = array('negro', 'tomodachi');
	$config['wordfilters'][] = array('nigur', 'tomodachi');
	$config['wordfilters'][] = array('nigr', 'tomodachi');
	$config['wordfilters'][] = array('kneegur', 'tomodachi');
	$config['wordfilters'][] = array('kneegger', 'tomodachi');
	$config['wordfilters'][] = array('kneegga', 'tomodachi');
	$config['wordfilters'][] = array('n i g g a', 'tomodachi');
	$config['wordfilters'][] = array('n i g g e r', 'tomodachi');
	$config['wordfilters'][] = array('gorilla nig', 'tomodachi');
	$config['wordfilters'][] = array('tranime', 'animekino');
	$config['wordfilters'][] = array('tr@nime', 'animekino');
	$config['wordfilters'][] = array('tr00nime', 'animekino');
	$config['wordfilters'][] = array('troonime', 'animekino');
	$config['wordfilters'][] = array('trannyme', 'animekino');
	$config['wordfilters'][] = array('tranny', 'nuko');
	$config['wordfilters'][] = array('t r a n n y', 'f r i e n d');
	$config['wordfilters'][] = array('t r a n n i e', 'f r i e n d');
	$config['wordfilters'][] = array('trnny', 'nuko');
	$config['wordfilters'][] = array('tranni', 'nuko');
	$config['wordfilters'][] = array('trnni', 'nuko');
	$config['wordfilters'][] = array('tr4nny', 'nuko');
	$config['wordfilters'][] = array('trannie', 'nuko');
	$config['wordfilters'][] = array('tr4nnie', 'nuko');
	$config['wordfilters'][] = array('tr4nn1e', 'nuko');
	$config['wordfilters'][] = array('trnny', 'nuko');
	$config['wordfilters'][] = array('trnnie', 'nuko');
	$config['wordfilters'][] = array('tranoid', 'nuko');
	$config['wordfilters'][] = array('troon', 'nuko');
	$config['wordfilters'][] = array('tr00n', 'nuko');
	$config['wordfilters'][] = array('japs', 'japanese');
	$config['wordfilters'][] = array('ywnbaw', 'im a massive faggot');
	//Misc Filters
	$config['wordfilters'][] = array('discord', 'dicksword');
	$config['wordfilters'][] = array('bruh', 'desu');
	$config['wordfilters'][] = array('gooner', 'fapper');
	$config['wordfilters'][] = array('gooning', 'fapping');
	$config['wordfilters'][] = array('slop', 'kuso');
	$config['wordfilters'][] = array('westoid', 'gaijin');
	$config['wordfilters'][] = array('fr fr', 'desu');
	$config['wordfilters'][] = array('gemerald', 'sugoi');
	$config['wordfilters'][] = array('gemmy', 'sugoi');
	//Redditor Filters
	$config['wordfilters'][] = array('soyjak', 'fantano');
	$config['wordfilters'][] = array('soyjack', 'fantano');
	$config['wordfilters'][] = array('soy jak', 'fantano');
	$config['wordfilters'][] = array('soy jack', 'fantano');
	$config['wordfilters'][] = array('cobson', 'fantano');
	$config['wordfilters'][] = array('kuz', 'voldemort');
	$config['wordfilters'][] = array('sharty', 'anthony fantano fanclub');
	//Desperate anti-raid measures, remove after January 2026
		$config['filters'][] = array(
	    'condition' => array(
        'body' => '/\/r\/markiplier/i',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);
		$config['filters'][] = array(
	    'condition' => array(
        'body' => 'oneyplays',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);
		$config['filters'][] = array(
	    'condition' => array(
        'body' => '/\/r\/oneyplays/i',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);
		$config['filters'][] = array(
	    'condition' => array(
        'body' => 'is raiding you',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);
		$config['filters'][] = array(
	    'condition' => array(
        'body' => 'are being raided',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);
		$config['filters'][] = array(
	    'condition' => array(
        'body' => '/jarty/i',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);
		$config['filters'][] = array(
	    'condition' => array(
        'body' => '/shemmy/i',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);
		$config['filters'][] = array(
	    'condition' => array(
        'body' => '/swinny/i',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);
		$config['filters'][] = array(
	    'condition' => array(
        'body' => '/kuzzy/i',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);
		$config['filters'][] = array(
	    'condition' => array(
        'body' => '/tycuck\b/i',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);
		$config['filters'][] = array(
	    'condition' => array(
        'body' => '/tycvck\b/i',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);
		$config['filters'][] = array(
	    'condition' => array(
        'body' => '/mikupedo/i',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);
		$config['filters'][] = array(
	    'condition' => array(
        'body' => '/trvmp/i',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);


	// Whether or not to put brackets around the whole board list
	$config['boardlist_wrap_bracket'] = false;

	// Show page navigation links at the top as well.
	$config['page_nav_top'] = false;

	// Show "Catalog" link in page navigation. Use with the Catalog theme. Set to false to disable.
	$config['catalog_link'] = 'catalog.html';
$config['additional_javascript'][] = 'js/jquery.min.js';
$config['additional_javascript'][] = 'js/jquery-ui.custom.min.js';
$config['additional_javascript'][] = 'js/ajax.js';
$config['additional_javascript'][] = 'js/thread-watcher.js';
$config['additional_javascript'][] = 'js/39-custom/hide-fortunes.js';
$config['additional_javascript'][] = 'js/39-custom/new-post-notif.js';
$config['additional_javascript'][] = 'js/expand.js';
$config['additional_javascript'][] = 'js/webm-settings.js';
$config['additional_javascript'][] = 'js/expand-video.js';
$config['additional_javascript'][] = 'js/options.js';
$config['additional_javascript'][] = 'js/style-select.js';
$config['additional_javascript'][] = 'js/options/general.js';
$config['additional_javascript'][] = 'js/catalog-search.js';
$config['additional_javascript'][] = 'js/options/user-css.js';
$config['additional_javascript'][] = 'js/options/user-js.js';
$config['additional_javascript'][] = 'js/mobile-style.js';
$config['additional_javascript'][] = 'js/local-time.js';
$config['additional_javascript'][] = 'js/smartphone-spoiler.js';
$config['additional_javascript'][] = 'js/download-original.js';
$config['additional_javascript'][] = 'js/expand-too-long.js';
$config['additional_javascript'][] = 'js/file-selector.js';
$config['additional_javascript'][] = 'js/inline.js';
$config['additional_javascript'][] = 'js/inline-expanding.js';
$config['additional_javascript'][] = 'js/inline-expanding-filename.js';
$config['additional_javascript'][] = 'js/post-menu.js';
$config['additional_javascript'][] = 'js/fix-report-delete-submit.js';
$config['additional_javascript'][] = 'js/post-filter.js';
$config['additional_javascript'][] = 'js/show-op.js';
$config['additional_javascript'][] = 'js/hide-threads.js';
$config['additional_javascript'][] = 'js/post-hover.js';
$config['additional_javascript'][] = 'js/show-backlinks.js';
$config['additional_javascript'][] = 'js/show-own-posts.js';
$config['additional_javascript'][] = 'js/thread-stats.js';
$config['additional_javascript'][] = 'js/wPaint/8ch.js';
$config['additional_javascript'][] = 'js/wpaint.js';
$config['additional_javascript'][] = 'js/upload-selection.js';
$config['additional_javascript'][] = 'js/titlebar-notifications.js';
$config['additional_javascript'][] = 'js/catalog-link.js';
$config['additional_javascript'][] = 'js/auto-reload.js';
$config['additional_javascript'][] = 'js/image-hover.js';
$config['additional_javascript'][] = 'js/comment-toolbar.js';
$config['additional_javascript'][] = 'js/multi-image.js';
$config['additional_javascript'][] = 'js/hide-images.js';
$config['additional_javascript'][] = 'js/toggle-images.js';
$config['additional_javascript'][] = 'js/youtube.js';
$config['additional_javascript'][] = 'js/4chanx-titlebar.js';
$config['additional_javascript'][] = 'js/addemotes.js';
$config['additional_javascript'][] = 'js/board-banner-cycle.js';
$config['additional_javascript'][] = 'js/verify.js';
$config['additional_javascript'][] = 'js/ruffle/ruffle.js';
$config['additional_javascript'][] = 'js/39-custom/expand-swf2.js';
$config['additional_javascript'][] = 'js/39-custom/altxt-hiding.js';
//$config['additional_javascript'][] = 'js/39-custom/circle-captcha.js';

$config['reply_limit'] = 400; 
$config['reply_hard_limit'] = 400; 

$config['banner_width'] = 400;
	$config['banner_height'] = 100;
$config['search']['enable'] = true;

	// Enable search in the board index.
	$config['board_search'] = true;
	//$config['search']['disallowed_boards'] = array('test');
        $config['public_stat'] = [
                // Set to true if all boards is to be shown
                // Set to false if use $config['boards'] var to select boards to show in stat
                // Set to array if only boards listed in this array are to be shown
                'boards' => ['leek', 'mmd', 'live', 'o', 'c', 'g', 'j', 'meta'],
                // Should hourly stats be included in the public stat (need to run cron once an hour)
                'hourly' => true,
                // The format string passed to strftime() for displaying dates.
                // http://www.php.net/manual/en/function.strftime.php
                //'date' => '<time datetime="%Y-%m-%dT%H:%M:%SZ">%Y-%m-%dT%H:%M:%S</time>',
                'date' => '<time datetime="%Y-%m-%dT%H:%M:%SZ">%B %e, %Y at %l%p</time>'
        ];
$config['enable_embedding'] = true;

	// Custom embedding (YouTube, vimeo, etc.)
	// It's very important that you match the entire input (with ^ and $) or things will not work correctly.
	// Be careful when creating a new embed, because depending on the URL you end up exposing yourself to an XSS.
	$config['embedding'] = array(
		// YouTube
		array(
			'/^https?:\/\/(\w+\.)?(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9\-_]{10,11})(&.+)?$/i',
			$config['youtube_js_html']
		),
		// Vimeo
		array(
			'/^https?:\/\/(\w+\.)?vimeo\.com\/(\d{2,10})(\?.+)?$/i',
			'<iframe style="float: left; margin: 10px 20px;" width="%%tb_width%%" height="%%tb_height%%" frameborder="0" src="https://player.vimeo.com/video/$2"></iframe>'
		),
		// Dailymotion
		array(
			'/^https?:\/\/(\w+\.)?dailymotion\.com\/video\/([a-zA-Z0-9]{2,10})(_.+)?$/i',
			'<iframe style="float: left; margin: 10px 20px;" width="%%tb_width%%" height="%%tb_height%%" frameborder="0" src="https://www.dailymotion.com/embed/video/$2" allowfullscreen></iframe>'
		),
		// Metacafe
		array(
			'/^https?:\/\/(\w+\.)?metacafe\.com\/watch\/(\d+)\/([a-zA-Z0-9_\-.]+)\/(\?[^\'"<>]+)?$/i',
			'<iframe style="float: left; margin: 10px 20px;" width="%%tb_width%%" height="%%tb_height%%" frameborder="0"  src="https://www.metacafe.com/embed/$2/$3/" allowfullscreen></iframe>'
		),
		// Vocaroo
		array(
            '/^https?:\/\/(\w+\.)?vocaroo\.com\/([a-zA-Z0-9]{2,12})$/i',
            '<iframe style="float: left; margin: 10px 20px;" width="300" height="60" frameborder="0" src="https://vocaroo.com/embed/$2"></iframe>'
		)
	);
	// Embedding width and height.
	$config['embed_width'] = 360;
	$config['embed_height'] = 270;
//Mikutext
$config['markup'][] = array("/^&lt;(.+)$/m", "<span class=\"mikutext\">&lt;$1</span>");
//Redtext
$config['markup'][] = array("/^!(.+)$/m", "<span class=\"redtext\">$1</span>");
//39chan Emotes
$config['markup'][] = array("/:rinthumbs:/", "<img src=\"/static/emotes/rinthumbs.gif\" width='45' title='rinthumbs'>");
$config['markup'][] = array("/:rinheart:/", "<img src=\"/static/emotes/rinheart.gif\" width='45' title='rinheart'>");
$config['markup'][] = array("/:mikuhappy:/", "<img src=\"/static/emotes/mikuhappy.gif\" width='45' title='mikuhappy'>");
$config['markup'][] = array("/:meikolol:/", "<img src=\"/static/emotes/meikolol.gif\" width='45' title='meikolol'>");
$config['markup'][] = array("/:meikojoy:/", "<img src=\"/static/emotes/meikojoy.gif\" width='45' title='meikojoy'>");
$config['markup'][] = array("/:meikoangry:/", "<img src=\"/static/emotes/meikoangry.gif\" width='45'title='meikoangry'>");
$config['markup'][] = array("/:lukaclap:/", "<img src=\"/static/emotes/lukaclap.gif\" width='45' title='lukaclap'>");
$config['markup'][] = array("/:lukasparkle:/", "<img src=\"/static/emotes/lukasparkle.gif\" width='45' title='lukasparkle'>");
$config['markup'][] = array("/:kaitocheer:/", "<img src=\"/static/emotes/kaitocheer.gif\" width='45' title='kaitocheer'>");
$config['markup'][] = array("/:kaitolick:/", "<img src=\"/static/emotes/kaitolick.gif\" width='45' title='kaitolick'>");
$config['markup'][] = array("/:lenno:/", "<img src=\"/static/emotes/lenno.gif\" width='45' title='lenno'>");
$config['markup'][] = array("/:lensorry:/", "<img src=\"/static/emotes/lensorry.gif\" width='45' title='lensorry'>");
$config['markup'][] = array("/:lenthumbs:/", "<img src=\"/static/emotes/lenthumbs.gif\" width='45' title='lenthumbs'>");
$config['markup'][] = array("/:lenshock:/", "<img src=\"/static/emotes/lenshock.gif\" width='45' title='lenshock'>");
$config['markup'][] = array("/:mikuwelcome:/", "<img src=\"/static/emotes/mikuwelcome.gif\" width='45' title='mikuwelcome'>");
$config['markup'][] = array("/:lukaspin:/", "<img src=\"/static/emotes/lukaspin.gif\" width='45' title='lukaspin'>");
$config['markup'][] = array("/:yukarietto:/", "<img src=\"/static/emotes/yukarietto.gif\" width='45' title='yukarietto'>");
// These are hidden emotes
$config['markup'][] = array("/:scott:/", "<img src=\"/static/emotes/scott.png\" width='45' title='scott'>");
$config['markup'][] = array("/:aniki:/", "<img src=\"/static/emotes/aniki.gif\" width='45' title='aniki'>");
$config['markup'][] = array("/:pervymomo:/", "<img src=\"/static/emotes/pervymomo.png\" width='45' title='pervymomo'>");
$config['markup'][] = array("/:yearofthesonika:/", "<img src=\"/static/emotes/yearofthesonika.png\" width='45' title='yearofthesonika'>");

// Changes made via web editor by "admin" @ Sat, 07 Dec 2024 19:32:12 -0800:
$config['flood_time'] = 300;
$config['flood_time_ip'] = 300;
$config['flood_time_same'] = 300;
$config['flood_cache'] = -1;

$config['field_email_selectbox'] = true;

$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/nofile.org/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);
	
	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/justpaste.me/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/justpaste.it/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/zerobin.net/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/text.is/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/telegra.ph/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/s3.timeweb.cloud/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/krakenfiles.com/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/fileland.io/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/bin.mudfish.net/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/biturl.top/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/tiny.tw/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/file-upload.org/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/fnote.org/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/fnote.net/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/x-anonib.blogspot.com/',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/fnote.me/',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/upfiles.com/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/pasteflash.com/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/paste2.org/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/paste.gd/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);


	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/mytransfer.ffossey.com/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/pastacity.nl/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/bpa.st/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Rule 1 - You will not upload, post, discuss, request, or link to anything that violates local or United States law.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/soyjak.party/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Coal'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/soyzellig.party/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Coal'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/jaksoy.party/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Coal'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/soy.jake.eu/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Coal'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/cobson.party/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Coal'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/soybooru.com/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Coal'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/jartybooru.com/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Coal'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/thekuzzy.win/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Coal'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/shemmy.tv/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Coal'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/thatsnuts.online/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Coal'
	);
	
	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/cob.soy/i',
	 	),
                'action' => 'ban',
                'add_note' => true,
                'all_boards' => true,
                'reason' => 'Coal'
	);

$config['filters'][] = array(
    'condition' => array(
        'unshorten' => '/(?:^|\.)forumcommunity\.net/i',
    ),
    'action' => 'reject',
    'message' => 'An Unexpected Error has Occurred.'
);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'body' => '/sepanso33.org/i',
	 	),
	 	'action' => 'reject',
	 	'message' => 'An Unexpected Error has Occurred.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'unshorten' => '/pastenote.net/i',
	 	),
	 	'action' => 'reject',
	 	'message' => 'An Unexpected Error has Occurred.'
	);
	
	$config['filters'][] = array(
	 	'condition' => array(
	 		'body' => '/innocentcams.com/i',
	 	),
	 	'action' => 'reject',
	 	'message' => 'An Unexpected Error has Occurred.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'body' => '/rb.gy/i',
	 	),
	 	'action' => 'reject',
	 	'message' => 'An Unexpected Error has Occurred.'
	);

	$config['filters'][] = array(
	 	'condition' => array(
	 		'body' => '/bit.ly/i',
	 	),
	 	'action' => 'reject',
	 	'message' => 'An Unexpected Error has Occurred.'
	);
	
	$config['filters'][] = array(
	    'condition' => array(
	        'body' => 'dead nigger',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);

	$config['filters'][] = array(
	    'condition' => array(
	        'body' => 'hwabag',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);

	$config['filters'][] = array(
	    'condition' => array(
	        'body' => 'bibisi',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);

	$config['filters'][] = array(
	    'condition' => array(
	        'body' => '/\b[a-z]*arty\s*won\b/i',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'Coal'
	);

	$config['filters'][] = array(
	    'condition' => array(
	        'body' => '/\b[a-z]*arty\s*vvon\b/i',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);


	$config['filters'][] = array(
	    'condition' => array(
            'body' => '/\b(?:i\s*)?(?:can\'?t|cant)\s*sneed\b/i',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);

	$config['filters'][] = array(
	    'condition' => array(
            'body' => 'tranime',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);

	$config['filters'][] = array(
	    'condition' => array(
            'body' => 'trannime',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);

	$config['filters'][] = array(
	    'condition' => array(
            'body' => 'trannyme',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);

	$config['filters'][] = array(
	    'condition' => array(
            'body' => 'troonime',
	    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'lil bro got raped by automod geeeeeg'
	);


$config['filters'][] = array(
    'condition' => array(
        'body' => '/
            \b
            (?:total\s+n+[\W_]*?i+[\W_]*?g+[\W_]*?[ae3]+[\W_]*?[rd]*[\W_]*?s?\s+death
            |kill\s+all\s+n+[\W_]*?i+[\W_]*?g+[\W_]*?[ae3]+[\W_]*?[rd]*[\W_]*?s?)
            \b
        /ix',
    ),
	                'action' => 'ban',
	                'add_note' => true,
	                'all_boards' => true,
		 	'reason' => 'It is done'
);


$config['filters'][] = array(
    'condition' => array(
        'body' => '/(?=.*s[\W_]*t[\W_]*u[\W_]*d[\W_]*i[\W_]*o[\W_]*s?)(?=.*p[\W_]*o[\W_]*r[\W_]*n)/is',
    ),
    'action' => 'reject',
    'message' => 'An Unexpected Error has Occurred.'
);

$config['filters'][] = array(
    'condition' => array(
        'body' => '/(?=.*s[\W_]*a[\W_]*d[\W_]*i[\W_]*s[\W_]*m)(?=.*l[\W_]*i[\W_]*n[\W_]*k[\W_]*s?)/is',
    ),
    'action' => 'reject',
    'message' => 'An Unexpected Error has Occurred.'
);

$config['filters'][] = array(
    'condition' => array(
        'body' => '/\b(sexy\s*teens?|hot\s*teens?|teen\s*porn|naked\s*teens?|porn\s*links?)\b/i',
    ),
    'action' => 'reject',
    'message' => 'An Unexpected Error has Occurred.'
);

$config['filters'][] = array(
    'condition' => array(
        'body' => '/(?=.*i+[\W_]*l+[\W_]*l+[\W_]*e+[\W_]*g+[\W_]*a+[\W_]*l+)(?=.*s+[\W_]*e+[\W_]*c+[\W_]*r+[\W_]*e+[\W_]*t+)(?=.*f+[\W_]*i+[\W_]*l+[\W_]*m+[\W_]*s+)/is',
    ),
    'action' => 'reject',
    'message' => 'An Unexpected Error has Occurred.'
);

$config['filters'][] = array(
    'condition' => array(
        'body' => '/(?=.*p+[\W_]*o+[\W_]*r+[\W_]*n+)(?=.*(i+[\W_]*l+[\W_]*l+[\W_]*e+[\W_]*g+[\W_]*a+[\W_]*l+|c+[\W_]*h+[\W_]*i+[\W_]*l+[\W_]*d+|m+[\W_]*i+[\W_]*n+o+[\W_]*r+|u+[\W_]*n+[\W_]*d+e+r+[\W_]*a+g+e+))/is',
    ),
    'action' => 'reject',
    'message' => 'An Unexpected Error has Occurred.'
);


    //$config['thumb_method'] = 'convert+gifsicle';
    //$config['thumb_keep_animation_frames'] = 100;
$config['thumb_ext'] = '';
$config['thumb_keep_animation_frames'] = 300;
$config['thumb_method'] = 'convert+gifsicle';
    $config['mod']['move'] = MOD;
	$config['mod']['view_bumplock'] = -1;

    $config['spoiler_images'] = true;
    $config['require_ban_view'] = true;
    $config['ban_show_post'] = true;

    $config['allowed_ext_files'][] = 'webm';
    $config['allowed_ext_files'][] = 'mp4';
    $config['webm']['use_ffmpeg'] = true;
    $config['webm']['allow_audio'] = true;
    $config['allowed_ext_files'][] = 'swf';

	$config['spam']['valid_inputs'] = array(
		'hash',
		'board',
		'thread',
		'mod',
		'name',
		'email',
		'subject',
		'post',
		'body',
		'password',
		'sticky',
		'lock',
		'raw',
		'embed',
		'g-recaptcha-response',
		'h-captcha-response',
		'captcha_cookie',
		'captcha_text',
		'spoiler',
		'page',
		'file_url',
		'json_response',
		'user_flag',
		'no_country',
		'tag',
		'simple_spam',
	);

	$config['error'] = [
		// General error messages
		'bot' 					=> _('You look like a bot.'),
		'referer'				=> _('Your browser sent an invalid or no HTTP referer.'),
		'toolong'				=> _('The %s field was too long.'),
		'toolong_body'			=> _('The body was too long.'),
		'tooshort_body'			=> _('The body was too short or empty.'),
		'toomanylines'			=> _('Your post contains too many lines!'),
		'noimage'				=> _('You must upload an image.'),
		'toomanyimages' 		=> _('You have attempted to upload too many images!'),
		'nomove'				=> _('The server failed to handle your upload.'),
		'fileext'				=> _('Unsupported image format.'),
		'noboard'				=> _('Invalid board!'),
		'nonexistant'			=> _('Thread specified does not exist.'),
		'nopost'				=> _('Post specified does not exist.'),
		'locked'				=> _('Thread locked. You may not reply at this time.'),
		'reply_hard_limit'		=> _('Thread has reached its maximum reply limit.'),
		'image_hard_limit'		=> _('Thread has reached its maximum image limit.'),
		'nopost'				=> _('You didn\'t make a post.'),
		'flood'					=> _('Flood detected; Post discarded.'),
		'too_many_threads'		=> _('The hourly thread limit has been reached. Please post in an existing thread.'),
		'spam'					=> _('Your request looks automated; Post discarded.'),
		'simple_spam'			=> _('You must answer the question to make a new thread. See the last field.'),
		'unoriginal'			=> _('Unoriginal content!'),
		'muted'					=> _('Unoriginal content! You have been muted for %d seconds.'),
		'youaremuted'			=> _('You are muted! Expires in %d seconds.'),
		'dnsbl'					=> _('Your IP address is listed in %s.'),
		'toomanylinks'			=> _('Too many links; flood detected.'),
		'toomanycites'			=> _('Too many cites; post discarded.'),
		'toomanycross'			=> _('Too many cross-board links; post discarded.'),
		'nodelete'				=> _('You didn\'t select anything to delete.'),
		'noreport'				=> _('You didn\'t select anything to report.'),
		'toolongreport'			=> _('The reason was too long.'),
		'toomanyreports'		=> _('You can\'t report that many posts at once.'),
		'noban'					=> _('That ban doesn\'t exist or is not for you.'),
		'tooshortban'			=> _('You cannot appeal a ban of this length.'),
		'toolongappeal'			=> _('The appeal was too long.'),
		'toomanyappeals'		=> _('You cannot appeal this ban again.'),
		'pendingappeal'			=> _('There is already a pending appeal for this ban.'),
		'invalidpassword'		=> _('Wrong password c'),
		'invalidimg'			=> _('Invalid image.'),
		'phpfileserror'			=> _('Upload failure (file #%index%): Error code %code%. Refer to <a href=>"http://php.net/manual/en/features.file-upload.errors.php">http://php.net/manual/en/features.file-upload.errors.php</a>; post discarded.'),
		'unknownext'			=> _('Unknown file extension.'),
		'filesize'				=> _('Maximum file size: %maxsz% bytes<br>Your file\'s size: %filesz% bytes'),
		'maxsize'				=> _('The file was too big.'),
		'genwebmerror'			=> _('There was a problem processing your webm.'),
		'invalidwebm' 			=> _('Invalid webm uploaded.'),
		'webmhasaudio' 			=> _('The uploaded webm contains an audio or another type of additional stream.'),
		'webmtoolong'			=>_('The uploaded webm is longer than %d seconds.'),
		'fileexists'			=> _('That file <a href=>"%s">already exists</a>!'),
		'fileexistsinthread'	=> _('That file <a href=>"%s">already exists</a> in this thread!'),
		'delete_too_soon'		=> _('You\'ll have to wait another %s before deleting that.'),
		'delete_too_late'		=> _('You cannot delete a post this old.'),
		'mime_exploit'			=> _('MIME type detection XSS exploit (IE) detected; post discarded.'),
		'invalid_embed'			=> _('Couldn\'t make sense of the URL of the video you tried to embed.'),
		'captcha'				=> _('You seem to have mistyped the verification.'),
		'flag_undefined'		=> _('The flag %s is undefined, your PHP version is too old!'),
		'flag_wrongtype'		=> _('defined_flags_accumulate(): The flag %s is of the wrong type!'),
		'remote_io_error'		=> _('IO error while interacting with a remote service.'),
		'local_io_error'		=> _('IO error while interacting with a local resource or service.'),

		// Moderator errors
		'toomanyunban'	=> _('You are only allowed to unban %s users at a time. You tried to unban %u users.'),
		'invalid'		=> _('Invalid username and/or password.'),
		'insecure'		=> _('Login on insecure connections is disabled.'),
		'notamod'		=> _('You are not a mod c'),
		'invalidafter'	=> _('Invalid username and/or password. Your user may have been deleted or changed.'),
		'malformed'		=> _('Invalid/malformed cookies.'),
		'missedafield'	=> _('Your browser didn\'t submit an input when it should have.'),
		'required'		=> _('The %s field is required.'),
		'invalidfield'	=> _('The %s field was invalid.'),
		'boardexists'	=> _('There is already a %s board.'),
		'noaccess'		=> _('You don\'t have permission to do that.'),
		'invalidpost'	=> _('That post doesn\'t exist c'),
		'404'			=> _('Page not found.'),
		'modexists'		=> _('That mod <a href="?/users/%d">already exists</a>!'),
		'invalidtheme'	=> _('That theme doesn\'t exist!'),
		'csrf'			=> _('Invalid security token! Please go back and try again.'),
		'badsyntax'		=> _('Your code contained PHP syntax errors. Please go back and correct them. PHP says: ')
	];

// Changes made via web editor by "admin" @ Sat, 07 Dec 2024 20:30:28 -0800:
$config['global_message'] = 'We\'re back online. For more information regarding the long downtime refer to the sticky on /meta/. Long live 39chan.';


// Changes made via web editor by "admin" @ Sat, 07 Dec 2024 20:50:38 -0800:
$config['global_message'] = 'We\'re back online. For more information regarding the long downtime refer to the sticky in /meta/. Long live 39chan.';


// Changes made via web editor by "admin" @ Sat, 07 Dec 2024 21:42:28 -0800:
$config['flood_time'] = 180;
$config['flood_time_ip'] = 180;
$config['flood_time_same'] = 180;


// Changes made via web editor by "admin" @ Sun, 08 Dec 2024 08:31:34 -0800:
$config['force_body'] = false;


// Changes made via web editor by "admin" @ Wed, 11 Dec 2024 20:00:10 -0800:
$config['global_message'] = 'Check out our English MikuMikuOnline server @ /mmd/. Open 24/7.';


// Changes made via web editor by "figamin" @ Mon, 16 Dec 2024 16:07:15 -0800:
$config['twig_auto_reload'] = false;


// Changes made via web editor by "figamin" @ Mon, 16 Dec 2024 16:21:40 -0800:
//$config['debug'] = true;


// Changes made via web editor by "figamin" @ Mon, 16 Dec 2024 16:22:52 -0800:
$config['debug'] = false;


// Changes made via web editor by "admin" @ Tue, 17 Dec 2024 06:09:29 -0800:
$config['global_message'] = 'Help us decide what the future of /leek/ will be. Visit /meta/.';


// Changes made via web editor by "admin" @ Tue, 17 Dec 2024 20:09:02 -0800:
$config['global_message'] = 'yes i know the frontpage is broken, plz be patient';


// Changes made via web editor by "admin" @ Tue, 17 Dec 2024 20:35:44 -0800:
$config['global_message'] = 'Frontpage should be fixed now';


// Changes made via web editor by "admin" @ Tue, 17 Dec 2024 20:37:56 -0800:
$config['global_message'] = 'Frontpage should be fixed now.';


// Changes made via web editor by "admin" @ Fri, 20 Dec 2024 17:52:51 -0800:
$config['global_message'] = '';


// Changes made via web editor by "admin" @ Mon, 23 Dec 2024 16:06:21 -0800:
$config['global_message'] = 'The 39chan staff wishes you all a merry christmas!';


// Changes made via web editor by "admin" @ Thu, 26 Dec 2024 11:51:55 -0800:
$config['global_message'] = '';


// Changes made via web editor by "figamin" @ Sun, 29 Dec 2024 16:37:54 -0800:
//$config['debug'] = true;
//$config['verbose_errors'] = true;
//$config['deprecation_errors'] = true;
//$config['debug_explain'] = true;


// Changes made via web editor by "figamin" @ Sun, 29 Dec 2024 16:39:50 -0800:
$config['debug'] = false;
$config['verbose_errors'] = false;
$config['deprecation_errors'] = false;
$config['debug_explain'] = false;


// Changes made via web editor by "admin" @ Tue, 31 Dec 2024 22:03:12 -0800:
$config['global_message'] = 'HAPPY NEW YEAR 39CHAN!';


// Changes made via web editor by "admin" @ Sun, 05 Jan 2025 14:11:09 -0800:
$config['global_message'] = '';


// Changes made via web editor by "admin" @ Mon, 20 Jan 2025 18:08:18 -0800:
$config['global_message'] = 'How can we reduce the board bloat?<br><a href="https://39chan.moe/mod.php?/meta/res/154.html#164" target="_blank">Help us decide here!</a>';


// Changes made via web editor by "admin" @ Mon, 20 Jan 2025 18:08:58 -0800:
$config['global_message'] = 'How can we reduce the board bloat?<br><a href="https://39chan.moe/mod.php?/meta/res/154.html#164" target="_blank">[click here to help us decide]</a>';


// Changes made via web editor by "admin" @ Mon, 20 Jan 2025 18:19:22 -0800:
$config['global_message'] = 'How can we reduce the board bloat?<br><a href="https://39chan.moe/meta/res/154.html#164">[click here to help us decide]</a>';


// Changes made via web editor by "admin" @ Mon, 27 Jan 2025 21:43:18 -0800:
$config['global_message'] = '';


// Changes made via web editor by "admin" @ Tue, 11 Feb 2025 11:08:23 -0800:
$config['global_message'] = 'In response to the recent outrage over Hiiragi Magnetite\'s song \'Zako\', we have decided to do fucking nothing.<br>39chan will continue operating as usual.';


// Changes made via web editor by "admin" @ Tue, 11 Feb 2025 21:09:53 -0800:
$config['global_message'] = 'In the meantime, we encourage you to look at <a href="https://upload.wikimedia.org/wikipedia/commons/thumb/7/7f/Balantiocheilos_melanopterus_-_Karlsruhe_Zoo_02_%28cropped%29.jpg/1920px-Balantiocheilos_melanopterus_-_Karlsruhe_Zoo_02_%28cropped%29.jpg">this fish</a>';


// Changes made via web editor by "admin" @ Mon, 17 Feb 2025 09:23:22 -0800:
$config['global_message'] = '';


// Changes made via web editor by "admin" @ Mon, 24 Feb 2025 11:14:49 -0800:
$config['flood_time'] = 120;
$config['flood_time_ip'] = 120;
$config['flood_time_same'] = 120;


// Changes made via web editor by "admin" @ Mon, 24 Feb 2025 11:14:59 -0800:
$config['global_message'] = 'Time between posts has been reduced to 2 minutes';
$config['flood_time'] = 180;
$config['flood_time_ip'] = 180;
$config['flood_time_same'] = 180;


// Changes made via web editor by "admin" @ Wed, 26 Feb 2025 08:44:04 -0800:
$config['global_message'] = '';


// Changes made via web editor by "admin" @ Wed, 26 Feb 2025 08:46:58 -0800:
$config['global_message'] = '<img src="https://files.catbox.moe/3c97pu.jpg"></img>';


// Changes made via web editor by "admin" @ Wed, 26 Feb 2025 08:47:10 -0800:
$config['global_message'] = '';


// Changes made via web editor by "admin" @ Fri, 28 Feb 2025 12:57:23 -0800:
$config['global_message'] = '<img src="https://files.catbox.moe/2hnqhk.png"></img><br><audio controls>   <source src="https://files.catbox.moe/y3c164.mp3" type="audio/mpeg"> Your browser does not support the audio element. </audio>';


// Changes made via web editor by "admin" @ Fri, 28 Feb 2025 12:58:38 -0800:
$config['global_message'] = '<img src="https://files.catbox.moe/2hnqhk.png" width=700><br> <audio controls>   <source src="https://files.catbox.moe/y3c164.mp3" type="audio/mpeg"> Your browser does not support the audio element. </audio>';


// Changes made via web editor by "admin" @ Fri, 28 Feb 2025 14:05:17 -0800:
$config['global_message'] = '<img src="https://files.catbox.moe/2hnqhk.png" max-width=700><br> <audio controls>   <source src="https://files.catbox.moe/y3c164.mp3" type="audio/mpeg"> Your browser does not support the audio element. </audio>';


// Changes made via web editor by "admin" @ Fri, 28 Feb 2025 14:05:31 -0800:
$config['global_message'] = '<img src="https://files.catbox.moe/2hnqhk.png" style="max-width=700"><br> <audio controls>   <source src="https://files.catbox.moe/y3c164.mp3" type="audio/mpeg"> Your browser does not support the audio element. </audio>';


// Changes made via web editor by "admin" @ Fri, 28 Feb 2025 14:07:24 -0800:
$config['global_message'] = '<img src="https://files.catbox.moe/2hnqhk.png" style="max-width:700px; border-radius:20px;"><br> <audio controls>   <source src="https://files.catbox.moe/y3c164.mp3" type="audio/mpeg"> Your browser does not support the audio element. </audio>';


// Changes made via web editor by "admin" @ Fri, 28 Feb 2025 15:40:28 -0800:
$config['global_message'] = '';


// Changes made via web editor by "admin" @ Sat, 01 Mar 2025 12:01:37 -0800:
$config['global_message'] = '    <marquee width="100%" direction="left" behavior="scroll" scrollamount="10">         <img src="https://files.catbox.moe/iuaent.gif">     </marquee>';


// Changes made via web editor by "admin" @ Sat, 01 Mar 2025 12:01:54 -0800:
$config['global_message'] = '    <marquee width="100%" direction="left" behavior="scroll" scrollamount="15">         <img src="https://files.catbox.moe/iuaent.gif">     </marquee>';


// Changes made via web editor by "admin" @ Sat, 01 Mar 2025 12:11:32 -0800:
$config['global_message'] = '    <marquee width="100%" direction="left" behavior="scroll" scrollamount="20">         <img src="https://39chan.moe/leek/src/1740859615811.gif">     </marquee>';


// Changes made via web editor by "admin" @ Sat, 01 Mar 2025 12:11:39 -0800:
$config['global_message'] = '    <marquee width="100%" direction="left" behavior="scroll" scrollamount="15">         <img src="https://files.catbox.moe/iuaent.gif">     </marquee>';


// Changes made via web editor by "admin" @ Sat, 01 Mar 2025 15:02:26 -0800:
$config['global_message'] = '';


// Changes made via web editor by "admin" @ Sun, 09 Mar 2025 15:51:27 -0700:
$config['global_message'] = 'HAPPY MIKU DAY!';


// Changes made via web editor by "admin" @ Sun, 09 Mar 2025 21:29:26 -0700:
$config['global_message'] = '';


// Changes made via web editor by "admin" @ Tue, 01 Apr 2025 13:59:09 -0700:
$config['global_message'] = '<a href="https://39chan.moe/leek/res/1270.html">WISH TETO A HAPPY BIRTHDAY</a>';


// Changes made via web editor by "admin" @ Tue, 01 Apr 2025 14:13:44 -0700:
$config['global_message'] = '<a href="https://39chan.moe/leek/res/2534.html">WISH TETO A HAPPY BIRTHDAY</a>';


// Changes made via web editor by "admin" @ Tue, 01 Apr 2025 22:37:16 -0700:
$config['global_message'] = '';


// Changes made via web editor by "admin" @ Fri, 04 Apr 2025 17:25:45 -0700:
$config['global_message'] = 'Drawfriends, we are hosting a contest on /meta/. Please check it out and make submit your work in the thread to make 39ch history.';


// Changes made via web editor by "admin" @ Fri, 04 Apr 2025 20:04:58 -0700:
$config['global_message'] = 'Drawfriends, we are hosting a contest on /meta/. Please check it out and submit your work in the thread to make 39ch history.';


// Changes made via web editor by "admin" @ Fri, 04 Apr 2025 22:35:24 -0700:
$config['global_message'] = '<h3>Drawfriends, we are hosting a contest on /meta/. Please check it out and <a href="https://39chan.moe/meta/res/215.html">submit your work in the thread</a> to make 39ch history.</h3>';


// Changes made via web editor by "admin" @ Thu, 10 Apr 2025 18:01:10 -0700:
$config['flood_time'] = 60;


// Changes made via web editor by "admin" @ Sun, 13 Apr 2025 13:19:14 -0700:
$config['flood_time'] = 888;
$config['flood_time_ip'] = 888;
$config['flood_time_same'] = 888;


// Changes made via web editor by "admin" @ Sun, 13 Apr 2025 13:51:25 -0700:
$config['flood_time'] = 180;
$config['flood_time_ip'] = 180;
$config['flood_time_same'] = 120;


// Changes made via web editor by "admin" @ Mon, 14 Apr 2025 22:06:37 -0700:
$config['global_message'] = 'hi /jp/ refugees';


// Changes made via web editor by "admin" @ Mon, 14 Apr 2025 22:32:47 -0700:
$config['global_message'] = 'hi /jp/ refugees<br><audio controls>   <source src="https://files.catbox.moe/rodisv.mp3" type="audio/mpeg"> </audio>';


// Changes made via web editor by "admin" @ Tue, 15 Apr 2025 11:17:47 -0700:
$config['global_message'] = '<h3><a href="https://39chan.moe/meta/res/221.html">Hi, /jp/ refugees! Welcome to Mikuchan</a></h3>';


// Changes made via web editor by "admin" @ Tue, 15 Apr 2025 11:18:00 -0700:
$config['global_message'] = '<h1><a href="https://39chan.moe/meta/res/221.html">Hi, /jp/ refugees! Welcome to Mikuchan</a></h1>';


// Changes made via web editor by "admin" @ Tue, 15 Apr 2025 12:04:41 -0700:
$config['flood_time'] = 60;
$config['flood_time_ip'] = 60;


// Changes made via web editor by "admin" @ Tue, 15 Apr 2025 17:58:47 -0700:
$config['flood_time'] = 80;
$config['flood_time_ip'] = 80;


// Changes made via web editor by "admin" @ Sun, 20 Apr 2025 14:52:57 -0700:
$config['global_message'] = '<h3>Just a reminder. We\'re still accepting submission for the <a href="https://39chan.moe/meta/res/215.html">Banner Contest</a></h3>';


// Changes made via web editor by "admin" @ Sun, 20 Apr 2025 14:53:10 -0700:
$config['global_message'] = '<h2>Just a reminder. We\'re still accepting submission for the <a href="https://39chan.moe/meta/res/215.html">Banner Contest</a></h2>';


// Changes made via web editor by "admin" @ Sun, 20 Apr 2025 14:53:23 -0700:
$config['global_message'] = '<h1>Just a reminder. We\'re still accepting submission for the <a href="https://39chan.moe/meta/res/215.html">Banner Contest</a></h1>';


// Changes made via web editor by "admin" @ Sun, 20 Apr 2025 14:53:45 -0700:
$config['global_message'] = '<h1>Just a reminder. We\'re still accepting submissions for the <a href="https://39chan.moe/meta/res/215.html">Banner Contest</a></h1>';


// Changes made via web editor by "admin" @ Sun, 20 Apr 2025 14:53:45 -0700:
$config['global_message'] = '<h1>Just a reminder. We\'re still accepting submissions for the <a href="https://39chan.moe/meta/res/215.html">Banner Contest</a></h1>';


// Changes made via web editor by "admin" @ Tue, 22 Apr 2025 22:22:45 -0700:
$config['global_message'] = '';


// Changes made via web editor by "admin" @ Tue, 22 Apr 2025 22:22:45 -0700:
$config['global_message'] = '';


// Changes made via web editor by "admin" @ Fri, 25 Apr 2025 11:16:18 -0700:
$config['global_message'] = '4chan is back, but thanks for being here o7';


// Changes made via web editor by "admin" @ Fri, 25 Apr 2025 11:17:11 -0700:
$config['global_message'] = '4chan is back, but thanks for being here. We hope some of you stick around. o7';


// Changes made via web editor by "m0th" @ Tue, 29 Apr 2025 11:44:13 -0700:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Thu, 08 May 2025 19:02:15 -0700:
$config['global_message'] = 'Reminder that the 39chan banner contest is still ongoing. Pick up that pen  and post your submissions <a href="https://39chan.moe/meta/index.html">in the thread</a>.';


// Changes made via web editor by "m0th" @ Thu, 08 May 2025 19:19:03 -0700:
$config['global_message'] = 'Reminder that the 39chan banner contest is still ongoing. Pick up that pen  and post your submissions <a href="https://39chan.moe/meta/res/215.html">in the thread</a>.';


// Changes made via web editor by "m0th" @ Thu, 08 May 2025 19:19:03 -0700:
$config['global_message'] = 'Reminder that the 39chan banner contest is still ongoing. Pick up that pen  and post your submissions <a href="https://39chan.moe/meta/res/215.html">in the thread</a>.';


// Changes made via web editor by "m0th" @ Fri, 16 May 2025 18:33:12 -0700:
$config['global_message'] = 'Board banners will return soon, the script for them is broken.';


// Changes made via web editor by "m0th" @ Fri, 16 May 2025 18:56:46 -0700:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Sat, 17 May 2025 12:42:35 -0700:
$config['reply_limit'] = 300;


// Changes made via web editor by "m0th" @ Sat, 17 May 2025 12:42:44 -0700:
$config['global_message'] = 'Bump limit is now 300';
$config['reply_limit'] = 250;


// Changes made via web editor by "m0th" @ Sat, 17 May 2025 12:44:04 -0700:
$config['flood_time'] = 50;
$config['flood_time_ip'] = 50;
$config['auto_unicode'] = false;


// Changes made via web editor by "m0th" @ Sat, 17 May 2025 21:41:13 -0700:
$config['global_message'] = 'Fuck it let\'s do 400';
$config['reply_limit'] = 400;


// Changes made via web editor by "m0th" @ Sun, 18 May 2025 12:01:34 -0700:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Sat, 31 May 2025 16:44:10 -0700:
$config['global_message'] = 'GET MIKU MIKU\'D<br><audio controls>   <source src="https://files.catbox.moe/xqavxi.mp3" type="audio/mpeg"> </audio>';


// Changes made via web editor by "m0th" @ Sat, 31 May 2025 20:43:30 -0700:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Sat, 31 May 2025 20:48:17 -0700:
$config['global_message'] = '<h2>The BLOOMING will be streamed soon</h2><br><h3><a href="https://39chan.moe/live/res/191.html">CLICK HERE</a> TO GO TO THE DISCUSSION THREAD</h3>';


// Changes made via web editor by "m0th" @ Sat, 31 May 2025 20:48:33 -0700:
$config['global_message'] = '<h1>The BLOOMING concert will be streamed soon</h1><br><h3><a href="https://39chan.moe/live/res/191.html">CLICK HERE</a> TO GO TO THE DISCUSSION THREAD</h3>';


// Changes made via web editor by "m0th" @ Sat, 31 May 2025 20:48:46 -0700:
$config['global_message'] = '<h3>The BLOOMING will be streamed soon</h3><br><h3><a href="https://39chan.moe/live/res/191.html">CLICK HERE</a> TO GO TO THE DISCUSSION THREAD</h3>';


// Changes made via web editor by "m0th" @ Sat, 31 May 2025 20:49:09 -0700:
$config['global_message'] = 'The BLOOMING concert will be streamed on YouTube soon<br><h3><a href="https://39chan.moe/live/res/191.html">CLICK HERE</a> TO GO TO THE DISCUSSION THREAD</h3>';


// Changes made via web editor by "m0th" @ Sat, 31 May 2025 20:49:50 -0700:
$config['global_message'] = 'The BLOOMING concert will be streamed on YouTube tonight<br><h3><a href="https://39chan.moe/live/res/191.html">CLICK HERE</a> TO GO TO THE DISCUSSION THREAD</h3>';


// Changes made via web editor by "m0th" @ Sun, 01 Jun 2025 02:55:19 -0700:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Sun, 01 Jun 2025 22:54:06 -0700:
$config['global_message'] = 'We will be hosting a Q&A with Canon, voice provider of Namine Ritsu. For more details <a href="https://39chan.moe/leek/res/5296.html">click here</a>.';


// Changes made via web editor by "m0th" @ Mon, 02 Jun 2025 07:39:48 -0700:
$config['global_message'] = 'We will be hosting a Q&A with Canon, voice provider of Namine Ritsu. For more details <a href="https://39chan.moe/leek/res/5346.html">click here</a>.';


// Changes made via web editor by "m0th" @ Mon, 02 Jun 2025 07:39:48 -0700:
$config['global_message'] = 'We will be hosting a Q&A with Canon, voice provider of Namine Ritsu. For more details <a href="https://39chan.moe/leek/res/5346.html">click here</a>.';


// Changes made via web editor by "figamin" @ Tue, 03 Jun 2025 21:22:14 -0700:
$config['twig_auto_reload'] = true;


// Changes made via web editor by "m0th" @ Sat, 07 Jun 2025 18:06:54 -0700:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Sat, 07 Jun 2025 22:46:05 -0700:
$config['flood_time'] = 150;
$config['flood_time_ip'] = 150;


// Changes made via web editor by "m0th" @ Sat, 07 Jun 2025 22:48:44 -0700:
$config['global_message'] = 'We would once again like to remind you to submit your entries for the banner contest. Please check /meta/ to learn more.';


// Changes made via web editor by "m0th" @ Sun, 08 Jun 2025 08:10:38 -0700:
$config['flood_time'] = 52;
$config['flood_time_ip'] = 52;


// Changes made via web editor by "m0th" @ Fri, 13 Jun 2025 16:15:28 -0700:
$config['anti_bump_flood'] = true;


// Changes made via web editor by "m0th" @ Fri, 13 Jun 2025 16:16:40 -0700:
$config['anti_bump_flood'] = false;


// Changes made via web editor by "m0th" @ Fri, 13 Jun 2025 22:37:07 -0700:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Sun, 15 Jun 2025 11:03:12 -0700:
$config['global_message'] = 'Banner chosen, thanks for participating';


// Changes made via web editor by "m0th" @ Sat, 21 Jun 2025 18:59:25 -0700:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Tue, 24 Jun 2025 19:15:48 -0700:
$config['global_message'] = 'We will be replacing some banners. Get creative, and post your creations <a href="https://39chan.moe/meta/res/6.html">in this thread</a>. <br> Banners containing Vocaloid fandom references or meta humor are encouraged.';


// Changes made via web editor by "m0th" @ Tue, 01 Jul 2025 18:26:30 -0700:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Sun, 27 Jul 2025 15:31:18 -0700:
$config['global_message'] = 'UK citizens, if you care about your privacy and security, we ask that you please consider signing the following petition to repeal the Online Safety Act.<br><a href="https://petition.parliament.uk/petitions/722903">Sign it here</a>';


// Changes made via web editor by "m0th" @ Sun, 27 Jul 2025 15:43:46 -0700:
$config['global_message'] = 'UK citizens, if you care about your privacy and security, we ask that you please consider signing the following petition to repeal the Online Safety Act.<br>Would you want 39chan to require you to submit pictures of your face in order to enter? We don\'t either, so <a href="https://petition.parliament.uk/petitions/722903">sign it now</a>!';


// Changes made via web editor by "m0th" @ Sun, 27 Jul 2025 15:43:51 -0700:
$config['global_message'] = 'UK citizens, if you care about your privacy and security, we ask that you please consider signing the following petition to repeal the Online Safety Act.<br><a href="https://petition.parliament.uk/petitions/722903">Sign it here</a>';


// Changes made via web editor by "m0th" @ Sun, 27 Jul 2025 15:54:55 -0700:
$config['global_message'] = 'UK citizens, would you like it if 39chan required you to submit images of your faces in order to access the website?<br>We don\'t either. If you care about your privacy and safety, please sign this petition to repeal the Online Safety Act: <a href="https://petition.parliament.uk/petitions/722903">Sign it here</a>';


// Changes made via web editor by "m0th" @ Sun, 27 Jul 2025 15:55:22 -0700:
$config['global_message'] = 'UK citizens, would you like it if 39chan required you to submit images of your face in order to access the website?<br>We don\'t either. If you care about your privacy and safety, please sign this petition to repeal the Online Safety Act: <a href="https://petition.parliament.uk/petitions/722903">Sign it here</a>';


// Changes made via web editor by "m0th" @ Tue, 05 Aug 2025 20:17:26 -0700:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Sun, 10 Aug 2025 19:53:22 -0700:
$config['global_message'] = 'Drawfriends, we need you once again! <a href="https://39chan.moe/g/res/1426.html">Put 39chan on the map</a>.';


// Changes made via web editor by "m0th" @ Tue, 12 Aug 2025 13:52:46 -0700:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Sun, 07 Sep 2025 14:00:00 -0700:
$config['global_message'] = 'The Q&A announcement will be published on September 11. Stay tuned.';


// Changes made via web editor by "m0th" @ Sun, 07 Sep 2025 23:52:16 -0700:
$config['global_message'] = '<a href="https://39chan.moe/g/res/1426.html">The war has begun, and Sena needs you</a>';


// Changes made via web editor by "m0th" @ Mon, 08 Sep 2025 10:20:54 -0700:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Wed, 10 Sep 2025 21:11:42 -0700:
$config['global_message'] = 'On September 13, Smith Hioka, creator of Akita Neru will be visiting /leek/ for a live Q&A. Don\'t miss it!.';


// Changes made via web editor by "m0th" @ Wed, 10 Sep 2025 21:34:58 -0700:
$config['global_message'] = 'On September 13, Smith Hioka, creator of Akita Neru will be visiting /leek/ for a live Q&A. Don\'t miss it!.<br>(Remember to keep things civil)';


// Changes made via web editor by "m0th" @ Sat, 13 Sep 2025 13:31:48 -0700:
$config['global_message'] = 'Tonight is the night';


// Changes made via web editor by "m0th" @ Sat, 13 Sep 2025 17:40:40 -0700:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Sat, 13 Sep 2025 17:52:41 -0700:
$config['global_message'] = '<a href="https://39chan.moe/leek/res/9260.html">The Q&A is live, ask away!</a>';


// Changes made via web editor by "m0th" @ Sat, 13 Sep 2025 21:15:00 -0700:
$config['flood_time'] = 10;


// Changes made via web editor by "m0th" @ Sat, 13 Sep 2025 22:31:44 -0700:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Thu, 18 Sep 2025 21:52:57 -0700:
$config['global_message'] = '39chan is officially a year old!';


// Changes made via web editor by "m0th" @ Fri, 19 Sep 2025 12:25:36 -0700:
$config['flood_time'] = 35;


// Changes made via web editor by "m0th" @ Sat, 20 Sep 2025 18:39:33 -0700:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Mon, 06 Oct 2025 19:58:06 -0700:
$config['flood_time'] = 60;
$config['flood_time_ip'] = 60;


// Changes made via web editor by "m0th" @ Thu, 09 Oct 2025 20:56:51 -0700:
$config['global_message'] = 'New captcha implemented. If you\'re on desktop CTRL + Shift + R. If you\'re on mobile clear your browser\'s cache.';


// Changes made via web editor by "m0th" @ Thu, 09 Oct 2025 21:09:10 -0700:
$config['global_message'] = 'New captcha implemented. If you\'re on desktop try CTRL + Shift + R or CTRL + F5. If you\'re on mobile clear your browser\'s cache.';


// Changes made via web editor by "m0th" @ Mon, 13 Oct 2025 23:08:43 -0700:
$config['global_message'] = 'Captchas are single use for now to prevent botting.';


// Changes made via web editor by "m0th" @ Sat, 18 Oct 2025 15:39:19 -0700:
$config['flood_time'] = 80;
$config['flood_time_ip'] = 80;


// Changes made via web editor by "m0th" @ Mon, 20 Oct 2025 08:21:05 -0700:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Sun, 26 Oct 2025 00:17:49 -0700:
$config['global_message'] = 'You want a bacon wrapped hotdog woo woo';


// Changes made via web editor by "m0th" @ Mon, 27 Oct 2025 08:27:22 -0700:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Wed, 12 Nov 2025 09:58:19 -0800:
$config['board_locked'] = true;


// Changes made via web editor by "m0th" @ Wed, 12 Nov 2025 10:21:44 -0800:
$config['global_message'] = '<img src="https://files.catbox.moe/5rxg7r.png">';


// Changes made via web editor by "m0th" @ Wed, 12 Nov 2025 12:00:34 -0800:
$config['board_locked'] = false;


// Changes made via web editor by "m0th" @ Wed, 12 Nov 2025 17:55:18 -0800:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Sat, 22 Nov 2025 12:04:33 -0800:
$config['global_message'] = 'On December 23 we will be hosting a meetup on MikuMikuOnline. For more information visit the <a href="https://39chan.moe/mmd/res/483.html">/mmd/ thread</a>.';


// Changes made via web editor by "m0th" @ Fri, 05 Dec 2025 18:28:12 -0800:
$config['global_message'] = 'On December 23 we will be hosting a meetup on MikuMikuOnline. For more information visit the <a href="https://39chan.moe/mmd/res/483.html">/mmd/ thread</a>.<br><audio controls>   <source src="https://files.catbox.moe/nzmwq5.mp3" type="audio/mpeg"> Your browser does not support the audio element. </audio>';


// Changes made via web editor by "m0th" @ Sat, 06 Dec 2025 14:12:03 -0800:
$config['global_message'] = 'The status tracker on MikuMikuTogether should be working now.<br><audio controls>   <source src="https://files.catbox.moe/nzmwq5.mp3" type="audio/mpeg"> Your browser does not support the audio element. </audio>';


// Changes made via web editor by "m0th" @ Sun, 07 Dec 2025 13:09:14 -0800:
$config['global_message'] = 'It\'s getting cold, isn\'t it?<br><audio controls>   <source src="https://files.catbox.moe/nzmwq5.mp3" type="audio/mpeg"> Your browser does not support the audio element. </audio>';


// Changes made via web editor by "m0th" @ Fri, 19 Dec 2025 17:01:15 -0800:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Mon, 22 Dec 2025 11:51:39 -0800:
$config['global_message'] = '<a href="https://39chan.moe/mmd/res/483.html">Tomorrow</a>...';


// Changes made via web editor by "m0th" @ Tue, 23 Dec 2025 07:50:13 -0800:
$config['global_message'] = '<a href="https://39chan.moe/mmd/res/483.html">Today</a>...';


// Changes made via web editor by "m0th" @ Tue, 23 Dec 2025 22:05:55 -0800:
$config['global_message'] = 'Thank you all for showing up to the December 23 meetup. We hope to see you again soon. Merry Christmas!.';


// Changes made via web editor by "m0th" @ Mon, 29 Dec 2025 16:38:58 -0800:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Wed, 31 Dec 2025 15:58:28 -0800:
$config['global_message'] = '<h1><img src="https://files.catbox.moe/z9v49p.gif">HAPPY NEW YEAR 2026<img src="https://files.catbox.moe/z9v49p.gif"></h1> <audio controls>   <source src="https://files.catbox.moe/cvcz8b.mp3" type="audio/mpeg"> Your browser does not support the audio element. </audio>';


// Changes made via web editor by "m0th" @ Thu, 01 Jan 2026 09:51:29 -0800:
$config['global_message'] = '<h1 style="color: green;"><img src="https://files.catbox.moe/z9v49p.gif">HAPPY NEW YEAR 2026<img src="https://files.catbox.moe/z9v49p.gif"></h1> <audio controls>   <source src="https://files.catbox.moe/cvcz8b.mp3" type="audio/mpeg"> Your browser does not support the audio element. </audio>';


// Changes made via web editor by "m0th" @ Thu, 01 Jan 2026 16:29:51 -0800:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Sat, 10 Jan 2026 21:12:41 -0800:
$config['global_message'] = 'Reminder that this is not a gossip website';


// Changes made via web editor by "m0th" @ Sun, 11 Jan 2026 17:43:06 -0800:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Tue, 13 Jan 2026 21:42:07 -0800:
$config['global_message'] = 'We\'re making changes to 39chan, expect the site to be a bit unstable.';


// Changes made via web editor by "m0th" @ Tue, 13 Jan 2026 22:06:14 -0800:
$config['global_message'] = 'We\'re making changes to 39chan, expect the site to be a bit unstable. If you can\'t see the frontpage try CTRL + SHIFT + F5 or clearing your cache if you\'re on mobile.';


// Changes made via web editor by "m0th" @ Wed, 14 Jan 2026 10:23:40 -0800:
$config['global_message'] = 'New frontpage is finished. If yours is broken/outdated try CTRL + SHIFT + F5 or clear your cache if you\'re on mobile.';


// Changes made via web editor by "m0th" @ Fri, 16 Jan 2026 15:23:18 -0800:
$config['global_message'] = '';


// Changes made via web editor by "m0th" @ Tue, 20 Jan 2026 20:34:46 -0800:
$config['global_message'] = 'Everything is fine';

