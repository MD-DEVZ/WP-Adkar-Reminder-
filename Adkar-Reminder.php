<?php
/**
 * @package Adkar Reminder
 * @version 1.0
 */
/*
Plugin Name: Adkar Reminder
Plugin URI: https://github.com/MD-DEVZ/WP-Adkar-Reminder-
Description: A simple plugin to remind every muslim of the daily Adkars on the WordPress dashboard.
Author: MD-DEVZ TNL DIGITAL
Text Domain: adkar-reminder
Version: 1.0
Author URI: https://www.linkedin.com/in/mohamed-ayad-9466251b8/
* License: GPL2+
*/

if (!defined('ABSPATH'))
	exit;
function adkar_reminder_get_adkar()
{
	/** ADKAR LIST*/
	$adkar_reminder_adkar = array(
		'اللّهُمَّ ما أصبح بي مِنْ نِعْمَةٍ أَو بِأَحَدٍ مِنْ خَلْقِك، فَمِنْكَ وَحْدَكَ لا شريكَ لَك، فَلَكَ الْحَمْدُ وَلَكَ الشُّكْر',
		'بِسمِ اللهِ الذي لا يَضُرُّ مَعَ اسمِهِ شَيءٌ في الأرْضِ وَلا في السّماءِ وَهوَ السّميعُ العَليم',
		"حَسْبِيَ اللّهُ لا إلهَ إلاّ هُوَ عَلَيهِ تَوَكَّلتُ وَهُوَ رَبُّ العَرْشِ العَظيم",
		"يَا حَيُّ يَا قيُّومُ بِرَحْمَتِكَ أسْتَغِيثُ أصْلِحْ لِي شَأنِي كُلَّهُ وَلاَ تَكِلْنِي إلَى نَفْسِي طَرْفَةَ عَيْنٍ",
		"سُبْحانَ اللهِ وَبِحَمْدِهِ",
		"أسْتَغْفِرُ اللهَ وَأتُوبُ إلَيْهِ",
		"أَعوذُ بِكَلِماتِ اللّهِ التّامّاتِ مِنْ شَرِّ ما خَلَق",
		"اللَّهُمَّ إِنِّي أَعُوذُ بِكَ مِنَ الْهَمِّ وَالْحَزَنِ، وَأَعُوذُ بِكَ مِنَ الْعَجْزِ وَالْكَسَلِ، وَأَعُوذُ بِكَ مِنَ الْجُبْنِ وَالْبُخْلِ، وَأَعُوذُ بِكَ مِنْ غَلَبَةِ الدَّيْنِ وَقَهْرِ الرِّجَالِ",
		'اللَّهُمَّ إِنِّي ظَلَمْتُ نَفْسِي ظُلْمًا كَثِيرًا، وَلَا يَغْفِرُ الذُّنُوبَ إِلَّا أَنْتَ، فَاغْفِرْ لِي مَغْفِرَةً مِنْ عِنْدِكَ وَارْحَمْنِي إِنَّك أَنْتَ الْغَفُورُ الرَّحِيمُ',
		'اللَّهُمَّ إِنِّي أَعُوذُ بِكَ مِنَ الْهَمِّ وَالْحَزَنِ وَالْعَجْزِ وَالْكَسَلِ وَالْجُبْنِ وَالْبُخْلِ وَضَلَعِ الدَّيْنِ وَغَلَبَةِ الرِّجَالِ',
		'اللَّهُمَّ إِنِّي أَسْأَلُكَ الْهُدَى وَالتُّقَى وَالْعَفَافَ وَالْغِنَى',
		'اللَّهُمَّ إِنِّي أَعُوذُ بِرِضَاكَ مِنْ سَخَطِكَ، وَبِمُعَافَاتِكَ مِنْ عُقُوبَتِكَ، وَأَعُوذُ بِكَ مِنْكَ، لَا أُحْصِي ثَنَاءً عَلَيْكَ، أَنْتَ كَمَا أَثْنَيْتَ عَلَى نَفْسِكَ',
		'اللَّهُمَّ إِنِّي أَعُوذُ بِكَ مِنْ جَهْدِ الْبَلَاءِ وَدَرَكِ الشَّقَاءِ وَسُوءِ الْقَضَاءِ وَشَمَاتَةِ الْأَعْدَاءِ',
		'اللَّهُمَّ إِنِّي أَسْأَلُكَ عِلْمًا نَافِعًا، وَرِزْقًا طَيِّبًا، وَعَمَلًا مُتَقَبَّلًا',
		'اللهم اكفنى بحلالك عن حرامك وأغننى بفضلك عمن سواك',
		'أعوذ بكلمات الله التامات من شر ما خلق',
	);


	// RANDOM CHOICE OF A DIKR
	return wptexturize($adkar_reminder_adkar[wp_rand(0, count($adkar_reminder_adkar) - 1)]);
}

// Echo the choosen line
function adkar_reminder_adkar()
{
	$chosen = adkar_reminder_get_adkar();
	$lang = '';
	if ('en_' !== substr(get_user_locale(), 0, 3)) {
		$lang = ' lang="en"';
	}

	printf(
		esc_html(
			'<p id="dikr"><span class="screen-reader-text">%s </span><span dir="ltr"%s>%s</span></p>',
			__('Your daily Reminder for Adkar:', 'adkar-reminder'),
			$lang,
			$chosen
		)
	);
}

// Execute the function when admin_notices runs
add_action('admin_notices', 'adkar_reminder_adkar');

// Styling

//Importing the font with WP recommended approach
function adkar_reminder_enqueue_fonts()
{
	if (apply_filters('adkar_reminder_load_google_fonts', true)) {
		wp_enqueue_style(
			'adkar-reminder-droid-kufi',
			'https://fonts.googleapis.com/earlyaccess/droidarabickufi.css',
			[],
			null
		);
	}
}
add_action('admin_notices', 'adkar_reminder_enqueue_fonts');

function adkar_reminder_adkar_css()
{

	echo "
	<style type='text/css'>
	#dikr {
		float: right;
		padding: 5px 10px;
		margin-top: 2px;
		font-family: 'Droid Arabic Kufi', serif;
		font-size: 15px;
		line-height: 1.6666;
		background-color : #1E2A56;
		color: white;
	}
	.rtl #dikr {
		float: left;
	}
	.block-editor-page #dikr {
		display: none;
	}
	@media screen and (max-width: 782px) {
		#dikr,
		.rtl #dikr {
			float: none;
			padding-left: 0;
			padding-right: 0;
		}
	}
	</style>
	";
}

add_action('admin_head', 'adkar_reminder_adkar_css');
