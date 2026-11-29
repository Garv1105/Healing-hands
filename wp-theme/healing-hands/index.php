<?php
/** Fallback: archives and the blog index use archive.php; anything else is a page. */
require locate_template( is_singular() ? 'page.php' : 'archive.php' );
