<?php if ( ! defined( 'ABSPATH' ) ) exit;
$hero = function () use ( $img ) { echo '<img src="' . $img( 'set-gift.webp' ) . '" alt="A gift box with a pen, a keychain and five little mood characters" width="1000" height="750">'; };
$m = function ( $id, $who, $ideas, $line ) use ( $img ) {
	echo '<div class="mood"><img loading="lazy" src="' . $img( "top-$id.webp" ) . '" alt="" width="639" height="630"><div><h3>' . esc_html( $who ) . '</h3><p>' . esc_html( $ideas ) . '</p><p><strong>Write in the card:</strong> “' . esc_html( $line ) . '”</p></div></div>';
}; ?>
<div class="short"><p><strong>Short answer:</strong> pick something small, a little useful, and funny about work rather than about them. For most office swaps, $10 to $25 is plenty.</p></div>

<h2>Five coworkers, five gifts</h2>
<?php
$m( 'sleepy', 'The tired one', 'A mug warmer, a tiny desk pillow, or a “do not disturb” sign for a desk with no door.', 'You survived another meeting that could have been an email.' );
$m( 'overit', 'The one who is over it', 'A fake cactus that needs nothing from them, or a stamp that says “noted”.', 'Thank you for not saying it out loud.' );
$m( 'caffeinated', 'The caffeinated one', 'Good coffee beans, a very large mug, or a coaster that keeps score.', 'I’d ask how you are, but I can hear you vibrating.' );
$m( 'overthinking', 'The overthinker', 'A notepad for lists of lists, a yes-or-no coin, or something to do with their hands.', 'I didn’t mean anything by this gift. Really. It’s just a gift.' );
$m( 'fine', 'The one who is “fine”', 'Desk snacks, a small lamp with kind lighting, or a stress ball they can take home.', 'No worries if not!' );
?>

<h2>How not to get it wrong</h2>
<ul>
<li><strong>Joke about the job, never the person.</strong> Meetings are fair game. Their weight, age, love life and drinking are not.</li>
<li><strong>Would they be happy if the boss saw it?</strong> It’s going on a desk, so the boss will.</li>
<li><strong>Keep it small.</strong> Desks are full. If it’s bigger than a mug, it’s a chore.</li>
<li><strong>Skip strong smells.</strong> One person’s candle is another person’s headache.</li>
<li><strong>Match the noise to the room.</strong> A clicky toy in a shared office is a gift for you, not for the person beside them. Here are some <a href="<?php echo esc_url( home_url( '/quiet-fidget-toys-for-work/' ) ); ?>">quieter ones</a>.</li>
</ul>

<h2>Buying for the whole team</h2>
<p>Give everyone the same kind of thing in a different version, so nobody compares prices. Mugs with different faces work. So do plants in different pots, or keychains in different moods. Then let people swap, which is usually the best part.</p>

<h2>Five more lines for the card</h2>
<ul>
<li>“Per my last gift.”</li>
<li>“Let’s circle back to this in January.”</li>
<li>“You’re my favorite person on mute.”</li>
<li>“This could have been a gift card.”</li>
<li>“Approved by nobody. Expensed by no one.”</li>
</ul>

<h2>What we’re making</h2>
<p>The faces on this page are Clackies: <a href="<?php echo esc_url( $home . '#moods' ); ?>">five moods</a> that click, on a keychain or a pen. We’re planning <a href="<?php echo esc_url( $home . '#sets' ); ?>">a gift box and an office pack</a> too. They’re not on sale yet, so if you need a gift this week, use the ideas above.</p>
<p>Buying for someone who clicks their pen all day? Start with <a href="<?php echo esc_url( home_url( '/fidget-keychain-for-adults/' ) ); ?>">how to pick a fidget keychain</a>.</p>
