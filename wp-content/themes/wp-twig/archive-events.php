<?php
$context = Timber::context();

$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

$eventPage = get_theme_opt('event-pagination');

$event_args = array(
	'post_type' => array( 'events' ),
  'posts_per_page'=> +$eventPage,
  'paged' => $paged
);

$latest_event_args = array(
	'post_type' => array( 'events' ),
  'orderby' => array('post_type' => 'ASC'),
  'posts_per_page'=> 1
);

$events = new Timber\PostQuery($event_args);
$latestEvents = new Timber\PostQuery($latest_event_args);


$context['posts'] = $events;
$context['latestPosts'] = $latestEvents;

$catsArgs  = array(
  'post_type' => 'events',
  'posts_per_page' => -1,
  'post_status'    => 'publish',
  'taxonomy' => 'events_category',
  'orderby'           => 'menu_order',
  'order'             => 'DESC'
);
$context['page_no'] = $paged;
$context['events_category'] = Timber::get_terms($catsArgs);
$context['event_title'] = get_theme_opt('event-title');
$context['event_content'] = get_theme_opt('event-content');
$context['event_button_text'] = get_theme_opt('event-button-text');
$context['event_button_url'] = get_theme_opt('event-button-url');
$context['event_banner_image'] = get_theme_opt('event-banner-image');
$context['event_banner_left_image'] = get_theme_opt('event-left-image');
$context['event_banner_left_text'] = get_theme_opt('event-left-text');

$context['term_page'] = new Timber\Term();

$context['event_page_title'] = 'All events';
 

Timber::render( array( 'archive-events.twig', 'index.twig' ), $context );
