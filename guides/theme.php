<?php
/**
 * Guides: theme overlay (Delta9 Admin Guides).
 *
 * The Delta9 Admin Guides plugin reads this file on its own; nothing here runs
 * without that plugin. This guides/ folder is the theme's pack:
 *
 * - theme.php   this file: settings for the generated theme tours, plus tours
 *               that only make sense on this site;
 * - docs/       written guides (Markdown), listed and read under Guides.
 *               docs/product-data.md is published from the product data audit
 *               (_reports/product-data-audit/guide/publish-to-theme.py);
 * - media/      images for tour steps, if a tour here needs them.
 *
 * Product data tours (product fields, Moods, Strengths, Ingredients, Claims)
 * ship with the blocks plugin in its own guides/ folder and link to
 * docs/product-data.md here.
 *
 * Keys: 'version' (bump when anything below changes), 'post_types' and
 * 'taxonomies' (slug => ['intro' => '', 'meta' => [], 'skip' => bool]),
 * 'tours' (extra tours, same format as a pack's tours.php).
 *
 * @package YouBetchaCannabisTheme
 */

defined('ABSPATH') || exit;

return [
	'version' => 1,
	'post_types' => [],
	'taxonomies' => [],
	'tours' => [],
];
