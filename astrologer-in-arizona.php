<!DOCTYPE HTML>
<html class="no-js" lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> Astrologer in Arizona </title>
	

	<?php
	include('header2.php');
	?>
	
	<!-- service section about matter -->
	<!-- ============ NEW ASTROLOGY SECTION (DROP-IN) ============ -->
<style>
/* ---------- Scope everything to avoid conflicts ---------- */
#astro-az {
  --bg1: #0b0b15;
  --bg2: #17142b;
  --accent: #b586ff;
  --accent-2: #ffce54;
  --ink: #e9e6ff;
  --muted: #bfb8e6;
  --glass: rgba(255,255,255,0.06);
  --glass-2: rgba(255,255,255,0.1);
  --ring: conic-gradient(from 0deg, #ffce54, #c79bff, #67d5ff, #ffce54);
  --shadow-xl: 0 18px 60px rgba(0,0,0,.35);
  --radius-xl: 22px;
  color: var(--ink);
  background:
    radial-gradient(1200px 600px at 20% -10%, #2a2357 0%, transparent 60%),
    radial-gradient(1000px 500px at 120% 10%, #1a1933 0%, transparent 50%),
    linear-gradient(180deg, var(--bg1), var(--bg2));
  position: relative;
  isolation: isolate;
}

/* soft starfield */
#astro-az::before {
  content: "";
  position: absolute; inset: 0;
  background-image:
    radial-gradient(1px 1px at 20% 30%, rgba(255,255,255,.25) 40%, transparent 41%),
    radial-gradient(1px 1px at 60% 10%, rgba(255,255,255,.18) 40%, transparent 41%),
    radial-gradient(1px 1px at 80% 70%, rgba(255,255,255,.22) 40%, transparent 41%),
    radial-gradient(1px 1px at 35% 80%, rgba(255,255,255,.2) 40%, transparent 41%);
  opacity: .6;
  pointer-events: none;
  z-index: 0;
}

/* layout */
.astro-wrap {
  display: grid;
  gap: 28px;
  padding: clamp(32px, 4vw, 60px) 18px;
  max-width: 1200px;
  margin: 0 auto;
  position: relative;
  z-index: 1;
}
@media (min-width: 960px) {
  .astro-wrap { grid-template-columns: 1.15fr .85fr; align-items: start; }
}

/* hero card */
.astro-card {
  background: linear-gradient(180deg, var(--glass), rgba(255,255,255,0.03));
  border: 1px solid rgba(181,134,255,.25);
  border-radius: var(--radius-xl);
  box-shadow: var(--shadow-xl);
  overflow: hidden;
  position: relative;
}

/* zodiac ring accent */
.astro-ring {
  position: absolute;
  right: -70px; top: -70px;
  width: 280px; height: 280px; border-radius: 50%;
  background: var(--ring);
  filter: blur(.5px);
  mask: radial-gradient(closest-side, transparent 62%, #000 63% 100%);
  opacity: .6;
  animation: spin 18s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

.astro-head {
  padding: 28px 26px 10px;
  display: grid; gap: 8px;
}
.astro-eyebrow {
  color: var(--accent-2);
  font-size: 14px; letter-spacing: .16em; text-transform: uppercase;
  opacity: .9;
}
.astro-title {
  font-family: "Playfair Display", serif;
  font-size: clamp(28px, 3.2vw, 44px);
  line-height: 1.1;
  margin: 0;
}
.astro-sub {
  color: var(--muted);
  font-size: 16px;
}

/* trust strip */
.astro-trust {
  display: grid; gap: 12px;
  grid-template-columns: repeat(3, minmax(0,1fr));
  padding: 14px 18px;
  border-top: 1px solid rgba(181,134,255,.18);
  border-bottom: 1px solid rgba(181,134,255,.18);
  background: linear-gradient(180deg, rgba(255,255,255,.04), rgba(255,255,255,.02));
}
.badge {
  background: rgba(255,255,255,.05);
  border: 1px solid rgba(181,134,255,.22);
  border-radius: 999px;
  padding: 10px 12px;
  text-align: center;
  font-size: 13px;
}

/* content body */
.astro-body {
  display: grid; gap: 20px;
  padding: 18px 22px 26px;
}
.astro-list {
  display: grid; gap: 12px;
}
.astro-item {
  display: grid; gap: 8px;
  border: 1px dashed rgba(181,134,255,.28);
  border-radius: 14px;
  padding: 14px 14px 14px 16px;
  background: rgba(255,255,255,.035);
}
.astro-item h4 {
  margin: 0; font-size: 16px; color: #eadeff;
}
.astro-item p {
  margin: 0; color: var(--muted); line-height: 1.6; font-size: 14.5px;
}

/* CTA row */
.astro-cta {
  display: grid; gap: 12px;
  grid-template-columns: 1fr;
}
@media (min-width: 540px) { .astro-cta { grid-template-columns: 1fr 1fr; } }
.btn {
  appearance: none; border: 0; cursor: pointer;
  border-radius: 14px; padding: 14px 16px; font-weight: 700;
  font-size: 15px; letter-spacing: .02em;
  box-shadow: 0 10px 28px rgba(0,0,0,.28);
  transition: transform .15s ease, box-shadow .2s ease, background .2s ease;
}
.btn-primary {
  background: linear-gradient(135deg, #7c49ff, #b586ff);
  color: #0b071c;
}
.btn-ghost {
  background: rgba(255,255,255,.06);
  color: var(--ink);
  border: 1px solid rgba(181,134,255,.28);
}
.btn:hover { transform: translateY(-2px); box-shadow: 0 14px 34px rgba(0,0,0,.32); }

/* form card */
.form-card {
  background: linear-gradient(180deg, rgba(255,255,255,.08), rgba(255,255,255,.04));
  border: 1px solid rgba(181,134,255,.28);
  border-radius: var(--radius-xl);
  box-shadow: var(--shadow-xl);
  padding: 22px;
  position: sticky; top: 22px;
}
.form-head {
  display: grid; gap: 8px; margin-bottom: 10px;
}
.form-eyebrow {
  color: var(--accent-2);
  font-size: 12.5px; letter-spacing: .18em; text-transform: uppercase;
}
.form-title {
  font-weight: 800; font-size: 22px; margin: 0;
}
.f {
  display: grid; gap: 14px; margin-top: 10px;
}
.fg { position: relative; }
label {
  font-size: 13px; color: var(--muted); display: block; margin: 0 0 6px;
}
input, select, textarea {
  width: 100%;
  color: #f8f7ff;
  background: rgba(255,255,255,.06);
  border: 1px solid rgba(181,134,255,.28);
  border-radius: 12px;
  padding: 12px 14px;
  outline: none;
  transition: box-shadow .2s ease, border-color .2s ease, background .2s ease;
}
input::placeholder, textarea::placeholder { color: #cfc8f0; opacity: .7; }
input:focus, select:focus, textarea:focus {
  border-color: var(--accent);
  box-shadow: 0 0 0 4px rgba(181,134,255,.18);
  background: rgba(255,255,255,.09);
}
.submit {
  margin-top: 6px;
  background: linear-gradient(135deg, #ffce54, #ffd978);
  color: #2a2250;
  font-weight: 800; font-size: 15.5px; letter-spacing: .02em;
  border-radius: 14px; padding: 14px 16px;
  border: 0; cursor: pointer;
  transition: transform .15s ease, box-shadow .2s ease;
  box-shadow: 0 12px 26px rgba(255, 206, 84, .22);
}
.submit:hover { transform: translateY(-2px); box-shadow: 0 16px 34px rgba(255,206,84,.28); }

/* mini privacy line */
.privacy {
  margin-top: 8px; font-size: 12.5px; color: var(--muted);
}

/* decorative line */
.hr {
  height: 1px; background: linear-gradient(90deg, transparent, rgba(181,134,255,.5), transparent);
  margin: 6px 0 12px;
}

/* accessibility helpers */
.visually-hidden {
  position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px;
  overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0;
}
</style>

<section id="astro-az" aria-labelledby="az-title">
  <div class="astro-wrap">

    <!-- LEFT: Content / Offer -->
    <article class="astro-card" role="region" aria-label="Astrology overview">
      <div class="astro-ring" aria-hidden="true"></div>

      <header class="astro-head">
        <span class="astro-eyebrow">Arizona • Vedic Astrology & Remedies</span>
        <h2 class="astro-title" id="az-title">Indian Astrologer in Arizona — Psychic Lakshmi Chandrakanth</h2>
        <p class="astro-sub">Clarity on Love, Marriage, Career, Finance, Health & Spiritual Path with time-tested Vedic insights.</p>
      </header>

      <div class="astro-trust" aria-label="Highlights">
        <div class="badge">🔮 15+ Years Experience</div>
        <div class="badge">🕰️ Same-Day Slots</div>
        <div class="badge">🔐 100% Confidential</div>
      </div>

      <div class="astro-body">
        <div class="astro-list">
          <div class="astro-item">
            <h4>Holistic Guidance, Practical Remedies</h4>
            <p>Blend of traditional Vedic astrology, numerology & Vaastu—translated into clear next steps for love, marriage, career, business and health.</p>
          </div>
          <div class="astro-item">
            <h4>Accurate Charts & Palm Analysis</h4>
            <p>Precision birth chart reading with palmistry to confirm timelines, identify doshas, and design remedies that fit your routine.</p>
          </div>
          <div class="astro-item">
            <h4>Energy Clearing & Protection</h4>
            <p>Personalized pujas, mantra sadhanas, and cleansing to remove obstacles and shield against negative influences.</p>
          </div>
        </div>

        <div class="hr" role="presentation"></div>

        <div class="astro-cta">
          <a href="tel:+1-000-000-0000" class="btn btn-primary" aria-label="Call now for consultation">Call Now</a>
          <a href="#az-form" class="btn btn-ghost">Get a Free Assessment</a>
        </div>
      </div>
    </article>

    <!-- RIGHT: Contact Form -->
    <aside class="form-card" role="complementary" aria-label="Book a session">
      <div class="form-head">
        <span class="form-eyebrow">Begin your transformation</span>
        <h3 class="form-title">Book a Private Consultation</h3>
        <p class="astro-sub">Share a few details—receive tailored guidance within 24 hours.</p>
      </div>

      <form id="az-form" class="f" method="post" action="submit_form.php" novalidate>
        <!-- simple honeypot -->
        <input type="text" name="website" class="visually-hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

        <div class="fg">
          <label for="name">Full Name</label>
          <input id="name" name="name" type="text" placeholder="e.g., Aanya Sharma" required>
        </div>

        <div class="fg">
          <label for="email">Email</label>
          <input id="email" name="email" type="email" placeholder="you@example.com" required>
        </div>

        <div class="fg">
          <label for="phone">Phone (optional)</label>
          <input id="phone" name="phone" type="tel" placeholder="+1 (555) 000-0000">
        </div>

        <div class="fg">
          <label for="service">Your Concern</label>
          <select id="service" name="service" required>
            <option value="" selected disabled>Select a topic</option>
            <option value="Love">Love & Relationships</option>
            <option value="Marriage">Marriage Problems</option>
            <option value="Career">Career Guidance</option>
            <option value="Finance">Financial Issues</option>
            <option value="Health">Health Problems</option>
            <option value="Spiritual">Spiritual Growth</option>
          </select>
        </div>

        <div class="fg">
          <label for="message">Describe Your Situation</label>
          <textarea id="message" name="message" rows="4" placeholder="Share details to help us prepare precise guidance..." required></textarea>
        </div>

        <button class="submit" type="submit">Request Consultation</button>
        <p class="privacy">By submitting, you agree to confidential contact regarding your request.</p>
      </form>
    </aside>

  </div>
</section>
<!-- ============ / NEW ASTROLOGY SECTION ============ -->

	<?php
	include('testimonials.php');
	?>
	<?php 
    include('one.php');
    ?>
	<?php
	include('footer.php');
	?>