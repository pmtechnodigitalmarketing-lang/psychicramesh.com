<section class="reviews-section">
  <h2 class="reviews-heading">What My Client Says</h2>
  <div class="reviews-container">
    
    <!-- Left Side: Images -->
    <div class="reviews-thumbnails">
      <img src="images/mst.jpg" alt="Client 1" class="review-thumb active-thumb"
           data-quote="“Psychic Ramesh readings solved my love problem with great care and accuracy, giving me clarity and hope for a brighter future in relationships.”"
           data-name="A. Dennett" data-title="Astrologer">
      <img src="images/mst1.jpg" alt="Client 2" class="review-thumb"
           data-quote="“Psychic Ramesh readings made my career path clear, guiding me with accurate insights and advice that helped me make confident, successful decisions.”"
           data-name="B. Hamilton" data-title="Career Consultant">
      <img src="images/mst2.jpg" alt="Client 3" class="review-thumb"
           data-quote="“Psychic Ramesh readings removed negative energy from my life, restoring peace, balance, and positivity so I could move forward without obstacles.”"
           data-name="C. Patel" data-title="Business Advisor">
      <img src="images/rrt1.jpg" alt="Client 4" class="review-thumb"
           data-quote="“Psychic Ramesh readings helped me overcome black magic effects, protecting me spiritually and restoring harmony in my personal and professional life.”"
           data-name="D. Sharma" data-title="Spiritual Healer">
      <img src="images/rrt3.jpg" alt="Client 5" class="review-thumb"
           data-quote="“Psychic Ramesh readings reunited me with my ex love through powerful guidance, deep understanding, and remedies that healed and restored our bond.”"
           data-name="E. Tan" data-title="Vedic Expert">
    </div>

    <!-- Right Side: Content -->
    <div class="reviews-content">
      <div class="review-box">
        <img src="images/banner.png" alt="Decorative" class="review-bg-icon">
        <p class="review-text">
          “Psychic Ramesh readings solved my love problem with great care and accuracy, giving me clarity and hope for a brighter future in relationships.s”
        </p>
        <h4 class="review-author">A. Dennett <span>- Astrologer</span></h4>
      </div>
    </div>

  </div>
</section>

<style>
.reviews-section {
  background: #fff;
  padding: 50px 20px;
  text-align: center;
}

.reviews-heading {
  font-size: 28px;
  font-weight: bold;
  margin-bottom: 30px;
  color: #333;
}

.reviews-container {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 40px;
  flex-wrap: wrap;
}

.reviews-thumbnails {
  display: flex;
  flex-wrap: wrap;
  gap: 15px;
  justify-content: center;
  max-width: 300px;
}

.review-thumb {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  object-fit: cover;
  border: 3px solid #fff;
  box-shadow: 0px 3px 8px rgba(0,0,0,0.2);
  cursor: pointer;
  transition: 0.3s;
}

.review-thumb:hover {
  transform: scale(1.05);
}

.active-thumb {
  border: 3px solid orange;
}

.reviews-content {
  flex: 1;
  max-width: 500px;
}

.review-box {
  background: orange;
  color: #fff;
  padding: 30px;
  border-radius: 15px;
  position: relative;
  overflow: hidden;
}

/* Rotated decorative image inside the card */
.review-bg-icon {
  position: absolute;
  right: 10px;
  bottom: 10px;
  width: 120px;
  opacity: 0.15;
  pointer-events: none;
  animation: spinTilt 12s linear infinite;
}

@keyframes spinTilt {
  from {
    transform: rotate(-35deg);
  }
  to {
    transform: rotate(325deg); /* -35 + 360 */
  }
}

.review-text {
  font-size: 16px;
  line-height: 1.6;
  margin-bottom: 15px;
}

.review-author {
  font-size: 18px;
  font-weight: bold;
}

.review-author span {
  font-weight: normal;
  font-size: 16px;
}

/* Responsive */
@media (max-width: 768px) {
  .reviews-container {
    flex-direction: column;
  }
  
  .reviews-content {
    max-width: 100%;
  }

  .review-bg-icon {
    width: 80px;
    right: 5px;
    bottom: 5px;
  }
}
</style>

<script>
  const thumbs = document.querySelectorAll('.review-thumb');
  const quoteEl = document.querySelector('.review-text');
  const authorEl = document.querySelector('.review-author');

  thumbs.forEach(thumb => {
    thumb.addEventListener('click', () => {
      thumbs.forEach(t => t.classList.remove('active-thumb'));
      thumb.classList.add('active-thumb');

      quoteEl.textContent = thumb.dataset.quote;
      authorEl.innerHTML = `${thumb.dataset.name} <span>- ${thumb.dataset.title}</span>`;
    });
  });
</script>
