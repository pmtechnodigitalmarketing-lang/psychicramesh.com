<!DOCTYPE HTML>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Health Problem Solutions</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <?php include('header.php'); ?>
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background-color: #f4faff;
      color: #000;
    }

    .health-section {
      position: relative;
      background: linear-gradient(to right, #b2f7ef, #5dade2); /* Updated soothing background */
      padding: 100px 20px;
      overflow: hidden;
    }

    .container {
      max-width: 1200px;
      margin: auto;
      position: relative;
      z-index: 2;
    }

    .health-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 60px;
      align-items: center;
      justify-content: space-between;
    }

    .health-text {
      flex: 1 1 500px;
    }

    .health-text h2 {
      font-size: 3.5rem;
      color: #0c3c60;
      margin-bottom: 20px;
    }

    .health-text p {
      font-size: 1.6rem;
      color: #102a43;
      line-height: 1.7;
      margin-bottom: 30px;
    }

    .health-features {
      list-style: none;
      padding: 0;
      margin-bottom: 40px;
    }

    .health-features li {
      font-size: 2rem;
      margin-bottom: 14px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .health-features li i {
      color: #0078d7;
      font-size: 2.4rem;
    }

    .health-cta {
      display: inline-block;
      background: #0078d7;
      padding: 12px 28px;
      border-radius: 30px;
      color: #fff;
      font-weight: bold;
      text-decoration: none;
      box-shadow: 0 8px 25px rgba(0, 120, 215, 0.3);
      transition: all 0.3s ease;
    }

    .health-cta:hover {
      background: #005fa3;
      box-shadow: 0 10px 30px rgba(0, 95, 163, 0.5);
    }

    .health-image {
      flex: 1 1 400px;
      position: relative;
    }

    .health-image img {
      width: 100%;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
      transition: transform 0.4s ease;
    }

    .health-image img:hover {
      transform: scale(1.03);
    }

    .healing-orbs {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 1;
      overflow: hidden;
    }

    .orb {
      position: absolute;
      border-radius: 50%;
      background: rgba(0, 153, 255, 0.08); /* Matching orb tone */
      animation: floatOrb 25s linear infinite;
    }

    .orb.one {
      width: 320px;
      height: 320px;
      top: -60px;
      left: -100px;
    }

    .orb.two {
      width: 240px;
      height: 240px;
      bottom: 40px;
      right: -60px;
    }

    .orb.three {
      width: 180px;
      height: 180px;
      top: 30%;
      left: 70%;
    }

    @keyframes floatOrb {
      0% { transform: translateY(0); }
      50% { transform: translateY(-25px); }
      100% { transform: translateY(0); }
    }

    @media (max-width: 900px) {
      .health-grid {
        flex-direction: column;
      }

      .health-text h2 {
        font-size: 2.5rem;
      }

      .health-text p {
        font-size: 1.4rem;
      }

      .health-features li {
        font-size: 1.6rem;
      }

      .health-cta {
        padding: 10px 20px;
      }
    }
  </style>
</head>
<body>

  <section class="health-section">
    <div class="healing-orbs">
      <span class="orb one"></span>
      <span class="orb two"></span>
      <span class="orb three"></span>
    </div>

    <div class="container">
      <div class="health-grid">
        <div class="health-text">
          <h2>Health Problem Solutions</h2>
          <p><strong style="color:yellow;">Master </strong> offers deep spiritual healing for physical and mental health issues. With traditional rituals and divine energy cleansing, he restores balance and vitality.</p>
          <p>By using energy alignment, mantra healing, and spiritual therapies, <strong style="color:yellow;">Master </strong> helps remove unseen blockages and promotes recovery and long-term wellness.</p>

          <ul class="health-features">
            <li><i class="fas fa-heartbeat"></i> Energy Healing for Body & Mind</li>
            <li><i class="fas fa-hand-holding-medical"></i> Spiritual Therapies</li>
            <li><i class="fas fa-praying-hands"></i> Vedic Mantra Remedies</li>
            <li><i class="fas fa-leaf"></i> Holistic Recovery Support</li>
          </ul>

          <a href="contact-us.php" class="health-cta">Get Healing Now <i class="fas fa-arrow-circle-right"></i></a>
        </div>

        <div class="health-image">
          <img src="./images/ms13.jpg" alt="Health Healing by Master Shivakumar">
        </div>
      </div>
    </div>
  </section>

  <?php include('testimonials.php'); ?>
  <?php include('footer.php'); ?>
</body>
</html>
