<section class="astrology-section-modern">
  <div class="astrology-container">
    
    <!-- Left Side Image -->
    <div class="astrology-img-box">
      <img src="./images/ab2.jpg" alt="Astrology Symbol">
    </div>
    
    <!-- Right Side Content -->
    <div class="astrology-text-box">
      <h2>We Know Everything <span>About Astrology</span></h2>
      <p>
        At <strong>Psychic Ramesh</strong>, we combine ancient wisdom with modern intuition. With over decades of experience, Psychic Ramesh has guided thousands across the globe on love, career, spiritual, and personal growth journeys. We believe in clarity, transformation, and purpose-driven living.
      </p>
      <p>
        In astrology, we understand the silent damage caused by <strong>black magic</strong>. With powerful <strong>ancient rituals</strong> and personalized <strong>protection mantras</strong>, negative energies can be removed, bringing peace, health, and stability back into life.
      </p>
      <p>
        Whether you're facing <strong>heartbreak</strong>, <strong>delays in marriage</strong>, or <strong>legal struggles</strong>, Psychic Ramesh offers time-tested <strong>astrological remedies</strong>. Guidance in <strong>love reunions</strong> and <strong>court case victories</strong> has brought relief and justice to many. With deep <strong>insight</strong> and <strong>divine blessings</strong>, astrology paves the way for lasting solutions.
      </p>

      <div class="experience-badge">
        <strong>30+</strong> Years of Experience
      </div>

      <a href="#contact" class="astro-btn">Contact Now</a>
    </div>

  </div>
</section>

<style>
/* Base */
.astrology-section-modern {
  background-color:#FBF3D5;
  padding: 70px 20px;
  color: #fff;
  font-family: 'Poppins', sans-serif;
  box-sizing:border-box;
}

.astrology-container {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 40px;
  max-width: 1200px;
  margin: 0 auto;
}

.astrology-img-box { flex: 1; text-align: center; }
.astrology-img-box img{
  display:block;
  max-width:100%;
  height:auto;                 /* <-- responsive image */
  width:460px;                 /* desktop size cap */
  aspect-ratio:auto;
  border-radius:10px;
  filter: drop-shadow(0 0 25px rgba(255,215,0,.5));
}

.astrology-text-box { flex: 1.2; min-width:280px; }

.astrology-text-box h2 {
  font-size: clamp(28px, 3.2vw, 36px); /* scales smoothly */
  margin-bottom: 14px; font-weight: 700; color:#111;
}
.astrology-text-box h2 span { color:#ff9900; }

.astrology-text-box p {
  font-size: clamp(16px, 1.2vw + 12px, 22px); /* desktop ≈ 19–22px, mobile ≈ 16–17px */
  line-height: 1.65;
  margin: 0 0 14px;
  color:#000;
}

/* Experience Badge */
.experience-badge{
  margin: 20px 0 16px;
  background: rgba(255, 204, 0, 0.98);
  border-left: 5px solid #ffcc00;
  padding: 10px 16px;
  font-size: 16px;
  font-weight: 700;
  display:inline-block;
  border-radius: 8px;
  color:#0b0901;
}

/* Button */
.astro-btn{
  display:inline-block;
  padding:12px 28px;
  background:linear-gradient(90deg,#ffcc00,#ff9900);
  color:#000; border-radius:30px; font-weight:700; text-decoration:none;
  transition: transform .3s ease;
}
.astro-btn:hover{ transform: scale(1.05); }

/* Tablet & below */
@media (max-width: 992px){
  .astrology-container{ gap:24px; }
  .astrology-text-box p{ margin-bottom:12px; }
}

/* Mobile fixes */
@media (max-width: 768px){
  .astrology-container{ flex-direction: column; text-align:center; }
  .astrology-text-box{ text-align:left; width:100%; max-width:700px; }
  .astrology-section-modern{ padding: 44px 16px; }
  .experience-badge{ font-size:15px; }
}

/* Extra-small phones */
@media (max-width: 420px){
  .astrology-text-box h2{ font-size: 24px; }
  .astrology-text-box p{ font-size: 15.5px; line-height:1.6; }
  .astro-btn{ width:100%; text-align:center; padding:12px 18px; }
}
</style>

<link href="https://fonts.googleapis.com/css2?family=Marcellus&display=swap" rel="stylesheet">
