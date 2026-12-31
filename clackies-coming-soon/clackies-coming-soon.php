<?php
/**
 * Plugin Name: Clackies Coming Soon
 * Description: Shows the Clackies coming-soon page as your home page and saves email signups and votes. See "Clackies" in the left menu.
 * Version: 1.8.0
 * Update URI: https://github.com/clackies/clackies-coming-soon
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 */
if ( ! defined( 'ABSPATH' ) ) exit;

const CLACKIES_VERSION = '1.8.0';

/* Email signups are switched off for now. Change to true to bring the forms back (add a mailing address first). */
const CLACKIES_SIGNUP = false;
const CLACKIES_GA     = 'G-JHTSYVPR83'; // Google Analytics. Loads only after a visitor says yes.
const CLACKIES_EMAIL  = 'clackiespens@gmail.com';

function clackies_taps() { global $wpdb; return $wpdb->prefix . 'clackies_taps'; }
function clackies_table() { global $wpdb; return $wpdb->prefix . 'clackies_signups'; }

function clackies_votes() { return array( 'Hangry', 'Passive Aggressive', 'Socially Drained', 'Main Character', 'Monday' ); }

function clackies_sets() {
	return array(
		'starter' => array( 'Starter Set', '$24', 'One keychain body and three moods. Swap heads when the day turns.' ),
		'heads'   => array( 'Head Pack', '$15', 'Three more moods for the body you already have.' ),
		'gift'    => array( 'The Whole Mood', '$45', 'A pen, a keychain and all five moods in one box.' ),
		'office'  => array( 'Office Pack', '10 or more', 'Your team colour, with your logo on every belly.' ),
	);
}

function clackies_moods() {
	return array(
		'sleepy'       => array( 'Sleepy', 'Circle back never.', '#ffd763', 'A cloud that has already logged off.' ),
		'overit'       => array( 'Over It', 'Don’t touch me. Or do.', '#ffb6cf', 'A small cactus with one mood.' ),
		'caffeinated'  => array( 'Caffeinated', 'I’m fine. I can hear colours.', '#a6daf4', 'Four cups in. It is 9 a.m.' ),
		'overthinking' => array( 'Overthinking', 'But what did she mean by “ok”?', '#a4e2bf', 'Wound up over one text.' ),
		'fine'         => array( 'Fine (Not Fine)', 'No worries if not!', '#cbbaff', 'Cracked. Smiling. Thriving.' ),
	);
}

function clackies_clear_cache() {
	if ( function_exists( 'sg_cachepress_purge_everything' ) ) sg_cachepress_purge_everything();
	if ( function_exists( 'wp_cache_flush' ) ) wp_cache_flush();
}

function clackies_activate() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$t = clackies_table();
	$c = $wpdb->get_charset_collate();
	dbDelta( "CREATE TABLE $t (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  email varchar(190) NOT NULL,
  vote varchar(40) NOT NULL DEFAULT '',
  pick varchar(20) NOT NULL DEFAULT '',
  created datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY email (email)
) $c;" );
	$p = clackies_taps();
	dbDelta( "CREATE TABLE $p (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  token varchar(40) NOT NULL,
  kind varchar(10) NOT NULL,
  choice varchar(40) NOT NULL,
  created datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY one_each (token,kind)
) $c;" );
	update_option( 'clackies_db', 3 );
	clackies_clear_cache();
}
/* A one-click update doesn't re-activate the plugin, so bring the table up to date here. */
add_action( 'init', function () { if ( (int) get_option( 'clackies_db' ) < 3 ) clackies_activate(); } );
register_activation_hook( __FILE__, 'clackies_activate' );
register_deactivation_hook( __FILE__, 'clackies_clear_cache' );

/* Home page only. Posts, pages, shop and admin keep working as normal. */
add_action( 'template_redirect', function () {
	if ( ( ! is_front_page() && ! is_home() ) || is_feed() ) return;
	if ( get_query_var( 'sitemap' ) || get_query_var( 'sitemap-stylesheet' ) ) return; // WordPress treats these as the home page.
	status_header( 200 );
	header( 'Content-Type: text/html; charset=utf-8' );
	include __DIR__ . '/page.php';
	exit;
}, 0 );

/* Guides: extra pages people can find on Google. The words live in the guides folder. */
function clackies_guides() {
	return array(
		'fidget-pen-for-adults' => array(
			'nav'   => 'Fidget pens for adults',
			'title' => 'Fidget Pen for Adults: How to Pick One | Clackies',
			'desc'  => 'Spinner, bolt action, switch or magnetic? How loud each fidget pen is, which suits your habit, and the refill mix-up to check before you buy.',
			'h1'    => 'Fidget pens for adults',
			'lead'  => 'How to pick one that’s fun to click and still works as a pen.',
			'bg'    => '#cbb9ff',
			'date'  => '2026-12-31',
		),
		'fidget-keychain-for-adults' => array(
			'nav'   => 'Fidget keychains for adults',
			'title' => 'Fidget Keychains for Adults: How to Pick One | Clackies',
			'desc'  => 'Clickers, spinners, sliders and noise makers compared: how loud each one is, what to check before you buy, and which suits your desk.',
			'h1'    => 'Fidget keychains for adults',
			'lead'  => 'How to pick one that clicks well, stays on your keys and doesn’t look like it came out of a cereal box.',
			'bg'    => '#a6daf4',
			'date'  => '2026-12-29',
		),
		'quiet-fidget-toys-for-work' => array(
			'nav'   => 'Quiet fidget toys for work',
			'title' => 'Quiet Fidget Toys for Work, Ranked by Noise | Clackies',
			'desc'  => 'Which fidgets are safe in a meeting and which will get you a look. Eight kinds sorted from silent to loud, plus a ten-second noise test.',
			'h1'    => 'Quiet fidget toys for work',
			'lead'  => 'Sorted by how likely the next desk is to turn around.',
			'bg'    => '#a4e2bf',
			'date'  => '2026-12-29',
		),
		'funny-desk-gifts-for-coworkers' => array(
			'nav'   => 'Funny desk gifts for coworkers',
			'title' => 'Funny Desk Gifts for Coworkers, by Mood | Clackies',
			'desc'  => 'Funny desk gift ideas sorted by the coworker you’re buying for, from the tired one to the one who is “fine”. With card lines you can steal.',
			'h1'    => 'Funny desk gifts for coworkers',
			'lead'  => 'Don’t shop by job title. Shop by the face they make at 9 a.m. on a Monday.',
			'bg'    => '#ffb6cf',
			'date'  => '2026-12-29',
		),
	);
}
function clackies_guide_links( $skip = '' ) {
	$h = '';
	foreach ( clackies_guides() as $slug => $g ) if ( $slug !== $skip ) $h .= '<a href="' . esc_url( home_url( "/$slug/" ) ) . '">' . esc_html( $g['nav'] ) . '</a>';
	return '<nav class="glinks" aria-label="More pages">' . $h . '<a href="' . esc_url( home_url( '/privacy/' ) ) . '">Privacy</a><button type="button" data-cookies>Cookie choices</button></nav>';
}
add_action( 'parse_request', function ( $wp ) {
	$slug = trim( (string) $wp->request, '/' );
	$all  = clackies_guides() + array(
		'privacy' => array( 'nav' => 'Privacy', 'title' => 'Privacy | Clackies', 'desc' => 'What Clackies collects when you visit, why, and how to say no.', 'h1' => 'Privacy', 'lead' => 'Short, because we don’t collect much.', 'bg' => '#ffd763', 'date' => '2026-12-30' ),
	);
	if ( ! isset( $all[ $slug ] ) ) return;
	$path = (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH );
	if ( '/' !== substr( $path, -1 ) ) { wp_safe_redirect( home_url( "/$slug/" ), 301 ); exit; }
	$guide = $all[ $slug ];
	status_header( 200 );
	header( 'Content-Type: text/html; charset=utf-8' );
	include __DIR__ . '/guide.php';
	exit;
}, 0 );
add_action( 'init', function () {
	if ( ! class_exists( 'WP_Sitemaps_Provider' ) ) return;
	wp_register_sitemap_provider( 'guides', new class extends WP_Sitemaps_Provider {
		public function __construct() { $this->name = 'guides'; $this->object_type = 'guides'; }
		public function get_url_list( $page_num, $object_subtype = '' ) {
			$out = array();
			foreach ( clackies_guides() as $slug => $g ) $out[] = array( 'loc' => home_url( "/$slug/" ), 'lastmod' => $g['date'] );
			return $out;
		}
		public function get_max_num_pages( $object_subtype = '' ) { return 1; }
	} );
} );

/* Clackies icon in browser tabs everywhere, unless you choose your own under Settings > General. */
add_filter( 'get_site_icon_url', function ( $url, $size = 512 ) {
	if ( get_option( 'site_icon' ) ) return $url;
	$file = $size <= 64 ? 'icon.png' : ( $size <= 192 ? 'touch.png' : 'icon-512.png' );
	return plugins_url( 'assets/' . $file, __FILE__ ) . '?v=' . CLACKIES_VERSION;
}, 10, 2 );

/* Signups */
add_action( 'rest_api_init', function () {
	register_rest_route( 'clackies/v1', '/signup', array(
		'methods'             => 'POST',
		'permission_callback' => '__return_true',
		'callback'            => 'clackies_signup',
	) );
	register_rest_route( 'clackies/v1', '/tap', array(
		'methods'             => 'POST',
		'permission_callback' => '__return_true',
		'callback'            => 'clackies_tap',
	) );
} );

function clackies_slow_down() {
	$key  = 'clackies_' . substr( wp_hash( isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '' ), 0, 20 );
	$hits = (int) get_transient( $key );
	if ( $hits >= 60 ) return true;
	set_transient( $key, $hits + 1, HOUR_IN_SECONDS );
	return false;
}

/* One tap on a set or a mood. The browser's random token lets people change their mind without being counted twice. */
function clackies_tap( WP_REST_Request $r ) {
	global $wpdb;
	$kind   = (string) $r->get_param( 'kind' );
	$choice = (string) $r->get_param( 'choice' );
	$token  = (string) $r->get_param( 'token' );
	$valid  = 'pick' === $kind ? array_keys( clackies_sets() ) : ( 'vote' === $kind ? clackies_votes() : array() );
	if ( ! in_array( $choice, $valid, true ) || ! preg_match( '/^[a-z0-9]{16,40}$/', $token ) ) return new WP_Error( 'bad_tap', 'That didn’t save.', array( 'status' => 400 ) );
	if ( clackies_slow_down() ) return new WP_Error( 'slow_down', 'That’s a lot of taps. Try again in an hour.', array( 'status' => 429 ) );
	$t    = clackies_taps();
	$done = $wpdb->query( $wpdb->prepare( "INSERT INTO $t (token, kind, choice, created) VALUES (%s, %s, %s, %s) ON DUPLICATE KEY UPDATE choice = VALUES(choice)", $token, $kind, $choice, current_time( 'mysql' ) ) );
	if ( false === $done ) return new WP_Error( 'not_saved', 'That didn’t save. Please try again.', array( 'status' => 500 ) );
	return array( 'ok' => true );
}

function clackies_signup( WP_REST_Request $r ) {
	if ( ! CLACKIES_SIGNUP ) return new WP_Error( 'closed', 'Signups are closed right now.', array( 'status' => 403 ) );
	global $wpdb;
	$ok = array( 'ok' => true );
	if ( '' !== (string) $r->get_param( 'website' ) ) return $ok; // Hidden field: only bots fill it in.
	$ip   = isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '';
	$key  = 'clackies_' . substr( wp_hash( $ip ), 0, 20 );
	$hits = (int) get_transient( $key );
	if ( $hits >= 20 ) return new WP_Error( 'slow_down', 'That’s a lot of signups. Try again in an hour.', array( 'status' => 429 ) );
	set_transient( $key, $hits + 1, HOUR_IN_SECONDS );

	$email = strtolower( sanitize_email( (string) $r->get_param( 'email' ) ) );
	if ( ! is_email( $email ) || strlen( $email ) > 190 ) return new WP_Error( 'bad_email', 'That email doesn’t look right. Check it and try again.', array( 'status' => 400 ) );
	$vote = (string) $r->get_param( 'vote' );
	if ( ! in_array( $vote, clackies_votes(), true ) ) $vote = '';

	$pick = (string) $r->get_param( 'pick' );
	if ( ! array_key_exists( $pick, clackies_sets() ) ) $pick = '';

	$t  = clackies_table();
	$id = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $t WHERE email = %s", $email ) );
	if ( $id ) {
		$new  = array_filter( array( 'vote' => $vote, 'pick' => $pick ) );
		$done = $new ? $wpdb->update( $t, $new, array( 'id' => $id ) ) : 1;
	} else {
		$done = $wpdb->insert( $t, array( 'email' => $email, 'vote' => $vote, 'pick' => $pick, 'created' => current_time( 'mysql' ) ) );
	}
	if ( false === $done ) return new WP_Error( 'not_saved', 'That didn’t save. Please try again.', array( 'status' => 500 ) );
	return $ok;
}

/* Updates: WordPress checks the GitHub project saved on the Clackies page, so new versions install with one click. */
function clackies_repo() {
	$r = (string) get_option( 'clackies_repo', '' );
	return preg_match( '#^[A-Za-z0-9](?:[A-Za-z0-9-]{0,38})/[A-Za-z0-9._-]{1,100}$#', $r ) ? $r : '';
}
add_filter( 'update_plugins_github.com', function ( $update, $data, $file ) {
	if ( plugin_basename( __FILE__ ) !== $file || ! clackies_repo() ) return $update;
	$base = 'https://raw.githubusercontent.com/' . clackies_repo() . '/main/';
	$res  = wp_remote_get( $base . 'version.json', array( 'timeout' => 8 ) );
	if ( is_wp_error( $res ) || 200 !== wp_remote_retrieve_response_code( $res ) ) return $update;
	$j = json_decode( wp_remote_retrieve_body( $res ), true );
	if ( empty( $j['version'] ) || ! preg_match( '/^\d+(\.\d+){1,3}$/', $j['version'] ) ) return $update;
	return array(
		'slug'    => 'clackies-coming-soon',
		'version' => $j['version'],
		'url'     => 'https://github.com/' . clackies_repo(),
		'package' => $base . 'clackies-coming-soon-' . $j['version'] . '.zip',
	);
}, 10, 3 );
add_action( 'upgrader_process_complete', 'clackies_clear_cache', 20, 0 );
add_action( 'admin_post_clackies_repo', function () {
	if ( ! current_user_can( 'update_plugins' ) ) wp_die( 'Not allowed.' );
	check_admin_referer( 'clackies_repo' );
	$r = trim( sanitize_text_field( wp_unslash( isset( $_POST['repo'] ) ? $_POST['repo'] : '' ) ) );
	$r = preg_replace( '#^https?://(www\.)?github\.com/|\.git$|/$#', '', $r );
	update_option( 'clackies_repo', $r );
	if ( '' !== $r && ! clackies_repo() ) {
		delete_option( 'clackies_repo' );
		wp_safe_redirect( admin_url( 'admin.php?page=clackies&done=badrepo' ) );
		exit;
	}
	delete_site_transient( 'update_plugins' );
	wp_safe_redirect( admin_url( 'admin.php?page=clackies&done=saved' ) );
	exit;
} );

/* Dashboard */
add_action( 'admin_menu', function () {
	add_menu_page( 'Clackies', 'Clackies', 'manage_options', 'clackies', 'clackies_admin', 'dashicons-edit', 3 );
} );

add_action( 'admin_post_clackies_save', function () {
	if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Not allowed.' );
	check_admin_referer( 'clackies_save' );
	update_option( 'clackies_contact', sanitize_text_field( wp_unslash( isset( $_POST['contact'] ) ? $_POST['contact'] : '' ) ) );
	clackies_clear_cache();
	wp_safe_redirect( admin_url( 'admin.php?page=clackies&done=saved' ) );
	exit;
} );

add_action( 'admin_post_clackies_delete', function () {
	if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Not allowed.' );
	check_admin_referer( 'clackies_delete' );
	global $wpdb;
	$wpdb->delete( clackies_table(), array( 'id' => absint( isset( $_POST['id'] ) ? $_POST['id'] : 0 ) ) );
	wp_safe_redirect( admin_url( 'admin.php?page=clackies&done=deleted' ) );
	exit;
} );

add_action( 'admin_post_clackies_csv', function () {
	if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Not allowed.' );
	check_admin_referer( 'clackies_csv' );
	global $wpdb;
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="clackies-signups.csv"' );
	$out = fopen( 'php://output', 'w' );
	fputcsv( $out, array( 'Email', 'Would buy', 'Vote', 'Signed up' ), ',', '"', '' );
	foreach ( $wpdb->get_results( 'SELECT email, pick, vote, created FROM ' . clackies_table() . ' ORDER BY id DESC', ARRAY_N ) as $row ) {
		if ( preg_match( '/^[=+\-@]/', $row[0] ) ) $row[0] = "'" . $row[0]; // Stops a spreadsheet treating it as a formula.
		$sets   = clackies_sets();
		$row[1] = isset( $sets[ $row[1] ] ) ? $sets[ $row[1] ][0] : '';
		fputcsv( $out, $row, ',', '"', '' );
	}
	exit;
} );

function clackies_admin() {
	global $wpdb;
	$t     = clackies_table();
	$total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $t" );
	$rows  = $wpdb->get_results( "SELECT * FROM $t ORDER BY id DESC LIMIT 200" );
	$p     = clackies_taps();
	$tally = $wpdb->get_results( "SELECT vote, COUNT(*) AS n FROM (SELECT vote FROM $t WHERE vote <> '' UNION ALL SELECT choice AS vote FROM $p WHERE kind = 'vote') x GROUP BY vote ORDER BY n DESC" );
	$post  = esc_url( admin_url( 'admin-post.php' ) );
	$done  = isset( $_GET['done'] ) ? $_GET['done'] : '';
	$show  = CLACKIES_SIGNUP || $total; // Hide the email parts while signups are off and nobody is on the list.
	echo '<div class="wrap"><h1>Clackies</h1>';
	if ( 'saved' === $done ) echo '<div class="notice notice-success"><p>Saved.</p></div>';
	if ( 'badrepo' === $done ) echo '<div class="notice notice-error"><p>That doesn’t look like a GitHub project. Use the form yourname/project.</p></div>';
	if ( 'deleted' === $done ) echo '<div class="notice notice-success"><p>Signup deleted.</p></div>';
	if ( ! $show ) echo '<p style="font-size:16px">Email signups are off. People can still tap what they’d buy and vote. <a href="' . esc_url( home_url( '/' ) ) . '">See the page</a></p>';
	else echo '<p style="font-size:16px"><strong>' . esc_html( number_format_i18n( $total ) ) . '</strong> ' . ( 1 === $total ? 'person' : 'people' ) . ' on the list. <a href="' . esc_url( home_url( '/' ) ) . '">See the page</a></p>';
	if ( $total ) echo '<p><a class="button button-primary" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=clackies_csv' ), 'clackies_csv' ) ) . '">Download as a spreadsheet (CSV)</a></p>';
	$sets  = clackies_sets();
	$picks = $wpdb->get_results( "SELECT pick, COUNT(*) AS n FROM (SELECT pick FROM $t WHERE pick <> '' UNION ALL SELECT choice AS pick FROM $p WHERE kind = 'pick') x GROUP BY pick ORDER BY n DESC" );
	echo '<h2>What people would buy</h2>';
	if ( $picks ) {
		echo '<ul>';
		foreach ( $picks as $p ) echo '<li>' . esc_html( isset( $sets[ $p->pick ] ) ? $sets[ $p->pick ][0] : $p->pick ) . ': <strong>' . (int) $p->n . '</strong></li>';
		echo '</ul>';
	} else echo '<p>No picks yet.</p>';
	echo '<h2>Votes for the next mood</h2>';
	if ( $tally ) {
		echo '<ul>';
		foreach ( $tally as $v ) echo '<li>' . esc_html( $v->vote ) . ': <strong>' . (int) $v->n . '</strong></li>';
		echo '</ul>';
	} else echo '<p>No votes yet.</p>';
	if ( $show ) {
	echo '<h2>Business name and mailing address</h2><form method="post" action="' . $post . '"><input type="hidden" name="action" value="clackies_save">';
	wp_nonce_field( 'clackies_save' );
	echo '<p><label for="contact">Shown under the signup form and at the bottom of the page. Leave it blank to show nothing.</label></p><p><input id="contact" name="contact" class="large-text" style="max-width:640px" value="' . esc_attr( get_option( 'clackies_contact', '' ) ) . '"></p><p><button class="button">Save</button></p></form>';
	}
	echo '<h2>Site updates</h2><form method="post" action="' . $post . '"><input type="hidden" name="action" value="clackies_repo">';
	wp_nonce_field( 'clackies_repo' );
	echo '<p><label for="repo">GitHub project that new versions come from, like <code>yourname/clackies-site</code>. Whoever controls it can change this site, so only use your own.</label></p><p><input id="repo" name="repo" class="regular-text" value="' . esc_attr( clackies_repo() ) . '"></p><p><button class="button">Save</button> <a href="' . esc_url( self_admin_url( 'update-core.php?force-check=1' ) ) . '">Check for updates</a></p></form>';
	echo '<h2>Visitors</h2><p>See <a href="https://analytics.google.com/">Google Analytics</a>. It counts people who say yes to cookies, and skips you while you’re signed in here.</p>';
	if ( ! $show ) { echo '</div>'; return; }
	echo '<h2>Latest signups</h2>';
	if ( ! $rows ) { echo '<p>Nobody yet. Try it yourself on the page.</p></div>'; return; }
	if ( $total > 200 ) echo '<p>Showing the newest 200. The download has everyone.</p>';
	echo '<table class="widefat striped" style="max-width:900px"><thead><tr><th>Email</th><th>Would buy</th><th>Vote</th><th>Signed up</th><th></th></tr></thead><tbody>';
	foreach ( $rows as $r ) {
		echo '<tr><td>' . esc_html( $r->email ) . '</td><td>' . esc_html( isset( $sets[ $r->pick ] ) ? $sets[ $r->pick ][0] : '' ) . '</td><td>' . esc_html( $r->vote ) . '</td><td>' . esc_html( mysql2date( 'M j, Y g:i a', $r->created ) ) . '</td><td><form method="post" action="' . $post . '" onsubmit="return confirm(\'Delete this signup? This can’t be undone.\')"><input type="hidden" name="action" value="clackies_delete"><input type="hidden" name="id" value="' . (int) $r->id . '">';
		wp_nonce_field( 'clackies_delete', '_wpnonce', true );
		echo '<button class="button-link button-link-delete">Delete</button></form></td></tr>';
	}
	echo '</tbody></table></div>';
}
