<?php
/** The draft's ArticleWithRail (pages/templates-care.tsx): the article, and a sticky rail with "On this page" and the VisitCard. $args: body (HTML), visit_title. */
[ $body, $toc ] = hh_toc( $args['body'] ?? '' );
?>
<section class="hh-wrap grid gap-12 pb-24 lg:grid-cols-12">
	<div class="max-w-[760px] lg:col-span-8">
		<article class="hh-article"><?php echo $body; // the page content, already filtered ?></article>
		<?php echo hh_reviewer_box( hh_reviewer() ); // services, therapies and symptoms only ?>
	</div>
	<aside class="lg:col-span-4">
		<div class="sticky top-28 space-y-5">
			<?php echo $toc; ?>
			<?php echo hh_visit_card( $args['visit_title'] ?? 'Visit a Healing Hands clinic' ); ?>
		</div>
	</aside>
</section>
