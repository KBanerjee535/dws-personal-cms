<?php
$context = Timber::context();

global $paged;
if (!isset($paged) || !$paged){
  $paged = 1;
}

$eventPage = get_theme_opt('event-pagination');
$context['term_page'] = new Timber\Term();
$tax_query[]= array('taxonomy' => 'events_category','field' => 'slug','terms'=>$context['term_page']);

$event_args = array(
	'post_type' => array( 'events' ),
  'orderby' => array('post_type' => 'ASC'),
  'tax_query' => $tax_query,
  'posts_per_page'=> $eventPage,
  'paged' => $paged
);

$latest_event_args = array(
	'post_type' => array( 'events' ),
  'orderby' => array('post_type' => 'ASC'),
  'posts_per_page'=> 1
);

$events = new Timber\PostQuery($event_args);
$latestEvents = new Timber\PostQuery($latest_event_args);

$catsArgs  = array(
  'post_type' => 'events',
  'posts_per_page' => -1,
  'post_status'    => 'publish',
  'taxonomy' => 'events_category',
  'orderby'           => 'menu_order',
  'order'             => 'DESC'
);

foreach ($events as $event) {
  $video_url = get_post_meta($event->ID, 'event_meta_video_url', true);
  if (!empty($video_url)) {
    $event->video = wp_oembed_get( $video_url );
  }
}
$context['posts'] = $events;
$context['latestPosts'] = $latestEvents;

$context['events_category'] = Timber::get_terms($catsArgs);
$context['event_title'] = get_theme_opt('event-title');
$context['event_content'] = get_theme_opt('event-content');
$context['event_button_text'] = get_theme_opt('event-button-text');
$context['event_button_url'] = get_theme_opt('event-button-url');
$context['event_banner_image'] = get_theme_opt('event-banner-image');
$context['event_banner_left_image'] = get_theme_opt('event-left-image');
$context['event_banner_left_text'] = get_theme_opt('event-left-text');

$context['event_page_title'] = 'Events for: ' . get_query_var('events_category');


Timber::render( array( 'archive-events.twig', 'index.twig' ), $context );
