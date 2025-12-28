<section class="astro-section">
  <div class="astro-container">

    <!-- Left Side Content -->
    <div class="astro-left">
      <h2> Know everything about astrology</h2>
      <p> At <strong>Psychic Ramesh</strong>, we bring you the wisdom of over <strong>25 years of experience</strong> in astrology and spiritual healing. Renowned as one of the most <strong>trusted astrologers</strong> across many countries, Psychic Ramesh has helped thousands of clients find clarity, peace, and happiness. Specializing in <strong>Ex-Love Back</strong> solutions and <strong>Black Magic Removal</strong>, his powerful remedies and accurate predictions have transformed lives worldwide. Whether it’s love, relationships, or removing unseen negative energies, Psychic Ramesh is here to guide you toward a brighter future with compassion and expertise. </p>

      <ul class="astro-list">
        <li><span>✔</span> Black Magic Removal Expert</li>
        <li><span>✔</span> Expert In Ex Love Back Astrology</li>
        <li><span>✔</span> Spiritual Healing</li>
        <li><span>✔</span> Negative Energy Removal</li>
      </ul>

      <a href="#" class="astro-btn">Get Started</a>
    </div>

    <!-- Right Side Rotating Banner Image -->
    <div class="astro-right">
      <img src="images/banner.png" alt="Astrology Banner" class="rotating-wheel">
    </div>

  </div>
</section>

<style>
       .astro-section {
  background-color: #460945ff;
  padding: 60px 20px;
  color: white;
}

.astro-container {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  max-width: 1200px;
  margin: auto;
  gap: 40px;
}

.astro-left {
  flex: 1;
}

.astro-left h2 {
  font-size: 4rem;
  font-weight: 800;
  margin-bottom: 20px;
  color:yellow;
}

.astro-left p {
  font-size: 1.9rem;
  line-height: 1.6;
  margin-bottom: 25px;
  color:white;
}

.astro-list {
  list-style: none;
  padding: 0;
  margin-bottom: 30px;
}

.astro-list li {
  display: flex;
  align-items: center;
  margin-bottom: 15px;
  font-size: 2.1rem;
}

.astro-list li span {
  display: inline-flex;
  justify-content: center;
  align-items: center;
  width: 28px;
  height: 28px;
  background: rgba(255, 255, 255, 0.15);
  border-radius: 5px;
  margin-right: 10px;
  font-weight: bold;
}

.astro-btn {
  display: inline-block;
  background: #c5a56b;
  color: white;
  padding: 12px 30px;
  border-radius: 5px;
  text-decoration: none;
  font-weight: bold;
}

.astro-btn:hover {
  background: #b08f58;
}

.astro-right {
  flex: 1;
  text-align: center;
}

.astro-right img {
  max-width: 100%;
}

.rotating-wheel {
  animation: rotateWheel 40s linear infinite;
}

@keyframes rotateWheel {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

/* Mobile Responsive */
@media (max-width: 768px) {
  .astro-container {
    flex-direction: column;
    text-align: center;
  }
  .astro-left {
    order: 1;
  }
  .astro-right {
    order: 2;
    margin-top: 20px;
  }
  @media (max-width: 768px) {
  .astro-right img {
    width: 100%;        /* Keeps it big enough but not overflowing */
    max-width: 300px;  /* Prevents it from becoming too large */
    height: auto;      /* Maintains aspect ratio */
  }
}

}

</style>