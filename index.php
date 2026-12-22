<?php
$pageTitle = 'Jelly — one AI agent that turns into whoever you need';
$roles = [
  ['Writer', 'finds the right words for your next big idea.'],
  ['Designer', 'brings your ideas to life, beautifully.'],
  ['Researcher', 'connects the dots and gets you the answers.'],
  ['Planner', 'turns the big picture into your next step.'],
  ['Teacher', 'makes the hard things feel simple.'],
  ['Developer', 'helps you make something real.'],
  ['Whatever you need', 'gets curious and figures it out with you.'],
];
$questions = [
  ['What is Jelly?', 'One flexible AI agent that can take on different roles to help with the work in front of you.'],
  ['Does Jelly really become a whole team?', 'For a bigger project, Jelly can break the work into smaller parts and bring the right skills to each one.'],
  ['Do I stay in control?', 'Always. You decide what to ask, what to use, and what happens next.'],
  ['Can I ask Jelly anything?', 'Tell Jelly what you are trying to do. You can shape the request as you go.'],
];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#fff4f5">
  <meta name="description" content="Jelly is one AI agent that turns into whoever you need. For a big job, it splits into a whole team.">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="icon" href="assets/images/jelly-mark.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bagel+Fat+One&family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css">
  <script src="assets/js/main.js" defer></script>
  <script src="assets/js/jelly-3d.js" defer></script>
</head>
<body>
  <header class="nav">
    <a class="logo" href="#home" aria-label="Jelly home">Jelly<span class="logo-dot">.</span></a>
    <nav aria-label="Main navigation"><a href="#roles">Who he can be</a><a href="#day">A day with Jelly</a><a href="#team">Big jobs</a><a href="#questions">Questions</a></nav>
    <a class="nav-cta" href="#ask">Meet Jelly <span aria-hidden="true">↗</span></a>
  </header>
  <main>
    <section class="hero" id="home">
      <div class="hero-copy"><p class="eyebrow"><span></span> One agent. A thousand possibilities.</p><h1>What do you want<br>your agent to be?</h1><p class="hero-sub">Meet Jelly. One curious little agent who turns into whoever you need.</p>
        <form class="ask-form" id="ask-form"><label for="role">Hey Jelly, be my</label><input id="role" name="role" autocomplete="off" placeholder="writer" aria-label="Tell Jelly what you need"><button type="submit">Let’s go <span aria-hidden="true">↗</span></button></form>
        <p class="ask-hint" id="ask-hint" aria-live="polite">A writer? A designer? You name it.</p>
      </div>
      <div class="hero-art"><canvas class="jelly-canvas" data-jelly aria-label="Interactive three dimensional Jelly character. Move your pointer to make Jelly look around; drag to squish and spin." role="img"></canvas><span class="spark spark-one">✳</span><span class="spark spark-two">✦</span><span class="orbit orbit-one"></span><span class="orbit orbit-two"></span><div class="role-tag tag-top">your new favorite teammate</div><div class="role-tag tag-bottom">ready when you are <span>♡</span></div></div>
      <div class="hero-bottom"><span>Made of ideas (and a little jelly).</span><a href="#roles">Get to know Jelly <span>↓</span></a><span class="hero-mark">J<span>.</span></span></div>
    </section>
    <section class="roles section-pad" id="roles">
      <div class="section-heading"><p class="eyebrow"><span></span> Many hats, one Jelly</p><h2>One agent instead<br>of sixteen.</h2><p>Pick a role and see where a little Jelly can take you.</p></div>
      <div class="role-showcase"><div class="role-display"><span class="role-sticker">J</span><div class="jelly-blob mini"><span class="shine"></span><span class="eye eye-left"></span><span class="eye eye-right"></span><span class="smile"></span><span class="cheek cheek-left"></span><span class="cheek cheek-right"></span></div></div>
        <div class="role-info"><p class="role-count" id="role-count">01 / 07</p><h3 id="role-title">Writer</h3><p class="role-desc" id="role-desc">finds the right words for your next big idea.</p><div class="role-controls"><button type="button" id="role-prev" aria-label="Previous role">←</button><div class="role-dots" aria-label="Choose a role"><?php foreach ($roles as $index => $role): ?><button type="button" class="role-dot<?= $index === 0 ? ' active' : '' ?>" data-role="<?= $index ?>" aria-label="Show <?= htmlspecialchars($role[0], ENT_QUOTES, 'UTF-8') ?>" aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>"></button><?php endforeach; ?></div><button type="button" id="role-next" aria-label="Next role">→</button></div></div>
      </div>
      <div class="role-caption"><span>Same Jelly, different superpower.</span><span class="caption-star">✳</span></div>
    </section>
    <section class="day section-pad" id="day"><div class="section-heading"><p class="eyebrow"><span></span> A Tuesday, with Jelly</p><h2>He changes with<br>your day.</h2><p>Say you run a small bakery. Here’s how one ordinary Tuesday gets a little easier.</p></div>
      <div class="timeline">
        <article class="timeline-item"><div class="time">8:15 <span>AM</span></div><div class="timeline-icon icon-bread">☀</div><div><p class="timeline-quote">“Could you help me plan today’s bake?”</p><h3>Jelly turns into your <em>planner.</em></h3><p>From the morning prep to the afternoon rush, Jelly helps you make a plan that fits your day.</p><p class="you-get"><b>You get</b> a clear, calm start.</p></div></article>
        <article class="timeline-item"><div class="time">10:30 <span>AM</span></div><div class="timeline-icon icon-note">✎</div><div><p class="timeline-quote">“I need a little sign for our new cinnamon rolls.”</p><h3>Jelly turns into your <em>wordsmith.</em></h3><p>A few tasty lines, a friendly tone, and a sign that sounds like your shop.</p><p class="you-get"><b>You get</b> something ready for the counter.</p></div></article>
        <article class="timeline-item"><div class="time">2:45 <span>PM</span></div><div class="timeline-icon icon-spark">✦</div><div><p class="timeline-quote">“What should we try next week?”</p><h3>Jelly turns into your <em>idea buddy.</em></h3><p>Gather the customer favorites, dream up a new special, and get the next idea rolling.</p><p class="you-get"><b>You get</b> a fresh little spark.</p></div></article>
      </div>
    </section>
    <section class="team section-pad" id="team"><div class="team-visual"><div class="team-label label-one">research</div><div class="team-label label-two">design</div><div class="team-label label-three">the big idea</div><div class="jelly-blob team-blob"><span class="shine"></span><span class="eye eye-left"></span><span class="eye eye-right"></span><span class="smile"></span><span class="cheek cheek-left"></span><span class="cheek cheek-right"></span></div><span class="team-spark spark-a">✦</span><span class="team-spark spark-b">✳</span></div><div class="team-copy"><p class="eyebrow"><span></span> Big idea energy</p><h2>Too big for one?<br>Jelly splits.</h2><p>When the job needs a few kinds of thinking, Jelly can break it into pieces and bring the right skills to each one.</p><ol class="team-steps"><li><span>01</span><div><b>Start with the big picture</b><p>Tell Jelly what you’re trying to make happen.</p></div></li><li><span>02</span><div><b>Break it into pieces</b><p>Jelly maps out the smaller jobs and what they need.</p></div></li><li><span>03</span><div><b>Bring it all together</b><p>One tidy result, with you in the loop the whole time.</p></div></li></ol></div></section>
    <section class="boss section-pad"><div class="boss-copy"><p class="eyebrow"><span></span> Your call, always</p><h2>You stay<br>the boss.</h2><ul><li><span>✳</span><div><b>You set the direction.</b><p>Tell Jelly what matters and how you want to work.</p></div></li><li><span>✳</span><div><b>You choose what sticks.</b><p>Use the bits you love. Tweak the bits you don’t.</p></div></li><li><span>✳</span><div><b>You decide what’s next.</b><p>Jelly is here to help you move at your pace.</p></div></li></ul></div><div class="boss-card"><div class="card-spark">✦</div><p class="card-label">A little reminder from Jelly</p><blockquote>“You’ve got this.<br>I’ve got your back.”</blockquote><div class="card-face"><div class="jelly-blob tiny"><span class="eye eye-left"></span><span class="eye eye-right"></span><span class="smile"></span></div><span>Jelly</span></div></div></section>
    <section class="questions section-pad" id="questions"><div class="section-heading"><p class="eyebrow"><span></span> The little details</p><h2>Fair questions.</h2><p>Good things to know before you say hello.</p></div><div class="faq"><?php foreach ($questions as $index => $question): ?><article class="faq-item<?= $index === 0 ? ' open' : '' ?>"><h3><button type="button" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>"><?= htmlspecialchars($question[0], ENT_QUOTES, 'UTF-8') ?><span aria-hidden="true"></span></button></h3><div class="faq-answer"><p><?= htmlspecialchars($question[1], ENT_QUOTES, 'UTF-8') ?></p></div></article><?php endforeach; ?></div></section>
    <section class="final-cta" id="ask"><div class="final-orb"><div class="jelly-blob final-blob"><span class="shine"></span><span class="eye eye-left"></span><span class="eye eye-right"></span><span class="smile"></span><span class="cheek cheek-left"></span><span class="cheek cheek-right"></span></div></div><p class="eyebrow"><span></span> Your next idea starts here</p><h2>So, what do you<br>want Jelly to be?</h2><a href="#home" class="final-button">Tell Jelly what you need <span>↗</span></a><p class="final-note">No wrong answers. Just good places to start.</p></section>
  </main>
  <footer><a class="footer-logo" href="#home">Jelly<span>.</span></a><nav aria-label="Footer navigation"><a href="#roles">Who Jelly can be</a><a href="#team">Big jobs</a><a href="#questions">Questions</a></nav><p>A little idea with a lot of possibilities. <span>© <?= date('Y') ?> Jelly.</span></p></footer>
</body>
</html>
