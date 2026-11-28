<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- Team Block Style5-->
<?php $team_item['settings'] = $settings; ?>
<?php
$team_item['title_tag'] = $title_tag;
$team_item['subtitle_tag'] = $subtitle_tag;
?>
<div class="team-skin-style6">
		<div class="team-media image-box">
			<?php elemental_addons_get_shortcode_template_part( 'part-thumb', null, 'team-block/tpl', $team_item, false );?>
		</div>
		<div class="team-content">
			<div class="team-information">
			<?php elemental_addons_get_shortcode_template_part( 'part-subtitle', null, 'team-block/tpl', $team_item, false );?>
				<?php elemental_addons_get_shortcode_template_part( 'part-title', null, 'team-block/tpl', $team_item, false );?>
			</div>
			<div class="share-option">
				<div class="share-link">
					<span class="team-share fa fa-share-alt"></span>
				</div>
				<div class="team-social">
        	<?php elemental_addons_get_shortcode_template_part( 'part-social-links', null, 'team-block/tpl', $team_item, false );?>
				</div>
			</div>
		</div>
	</div>

