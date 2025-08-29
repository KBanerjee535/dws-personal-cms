<?php
/**
 * Search results page
 *
 * Methods for TimberHelper can be found in the /lib sub-directory
 *
 * @package  WordPress
 * @subpackage  Timber
 * @since   Timber 0.1
 */

$templates = array( 'search.twig', 'archive.twig', 'index.twig' );

$context          = Timber::context();
$context['title'] = 'Search results for: ' . get_search_query();
$context['posts'] = new Timber\PostQuery();

$context['page_specific_style_sheets'] = array(
  '/css/pages/search.css'
);
$context['site_wrapper_class'] = ' search-pg__wrapper ';


Timber::render( $templates, $context );
