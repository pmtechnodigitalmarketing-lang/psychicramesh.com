<section class="why-chat">
  <div class="container">
    <div class="why-chat-content">
      
      <!-- Image -->
      <div class="image-box">
        <img src="images/whyc.jpg" alt="Why Chat With Us">
      </div>

      <!-- Content -->
      <div class="text-box">
        <h2>Why Chat With Psychic Ramesh</h2>

        <div class="features">
          <div class="feature">
            <span class="icon">■</span>
            <div>
              <h4>Expert Guidance</h4>
              <p>Get personalized astrological insights from experienced experts who understand the intricacies of the stars.</p>
            </div>
          </div>

          <div class="feature">
            <span class="icon">■</span>
            <div>
              <h4>Customized Advice</h4>
              <p>Receive tailored guidance on relationships, career, and life path, helping you navigate life’s challenges and opportunities.</p>
            </div>
          </div>

          <div class="feature">
            <span class="icon">■</span>
            <div>
              <h4>Spiritual Growth</h4>
              <p>Explore your cosmic connections, understand your birth chart, and discover how astrology can enhance your spiritual journey.</p>
            </div>
          </div>
        </div>

        <!-- Stats -->
        <div class="stats">
          <div class="stat-box">
            <h3>9075</h3>
            <p>Satisfied Client</p>
          </div>
          <div class="stat-box">
            <h3>105</h3>
            <p>countries</p>
          </div>
          <div class="stat-box">
            <h3>99%</h3>
            <p>Accurate Prediction</p>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

<style>

   .why-chat {
  padding: 50px 0;
  font-family: Arial, sans-serif;
  background: linear-gradient(to right, #d6b2ff, #f3e8ff); /* Mystical gradient */
}

.container {
  width: 90%;
  margin: auto;
}

.why-chat-content {
  display: flex;
  align-items: center;
  gap: 40px;
}

.image-box img {
  width: 100%;
  max-width: 500px;
  border-radius: 8px;
}

.text-box h2 {
  color: #a020f0;
  font-size: 32px;
  font-weight: bold;
  position: relative;
}

.text-box h2::after {
  content: "";
  display: block;
  width: 60px;
  height: 4px;
  background: linear-gradient(to right, #f36f3e, #ffb347);
  margin-top: 8px;
  border-radius: 2px;
}

.features {
  margin-top: 20px;
}

.feature {
  display: flex;
  align-items: flex-start;
  margin-bottom: 20px;
}

.feature .icon {
  color: #4b4b99;
  font-size: 18px;
  margin-right: 10px;
  line-height: 1.5;
}

.feature h4 {
  margin: 0;
  color: #333;
  font-weight: bold;
}

.feature p {
  margin: 4px 0 0;
  color: #555;
  font-size: 16px;
}

.stats {
  display: flex;
  gap: 20px;
  margin-top: 30px;
}

.stat-box {
  background: #fff;
  box-shadow: 0px 4px 15px rgba(0,0,0,0.08);
  border-radius: 10px;
  padding: 20px;
  text-align: center;
  flex: 1;
}

.stat-box h3 {
  color: #a020f0;
  font-size: 26px;
  font-weight: bold;
}

.stat-box p {
  font-size: 14px;
  color: #555;
}

/* Responsive - Mobile */
@media (max-width: 768px) {
  .why-chat-content {
    flex-direction: column;
    text-align: center;
  }

  .features {
    text-align: left;
  }

  .stats {
    flex-direction: column;
  }
}

</style>