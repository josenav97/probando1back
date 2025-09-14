<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Welcome to Activit</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body {
      margin: 0;
      font-family: 'Arial', sans-serif;
      background-color: #fff;
      color: #333;
      text-align: center;
      padding: 40px 20px;
    }

    h1 {
      font-size: 32px;
      color: #F87E0F;
      margin-bottom: 10px;
    }

    p {
      font-size: 18px;
      color: #7c7c7c;
      margin-bottom: 30px;
    }

    .image-wrapper {
      position: relative;
      display: inline-block;
      max-width: 800px;
      width: 100%;
    }

    .feature-image {
      width: 100%;
      height: auto;
      border-radius: 18px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .store-buttons-overlay {
      position: absolute;
      top: 54%;
      left: 70%;
      transform: translate(-50%, -50%);
      display: flex;
      flex-direction: row;
      align-items: center;
      gap: 16px;
      z-index: 2;
    }

    .store-buttons-overlay img {
      width: 160px;
      height: auto;
      object-fit: contain;
      transition: transform 0.2s;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
      border-radius: 8px;
      background-color: white;
      padding: 4px;
    }

    .store-buttons-overlay img.appstore {
      width: 149px;
    }

    .store-buttons-overlay img:hover {
      transform: scale(1.05);
    }

    .about {
      background-color: #fef5f0;
      margin-top: 80px;
      padding: 40px 20px;
      border-top: 3px solid #F87E0F;
    }

    .about h2 {
      color: #F87E0F;
      font-size: 28px;
      margin-bottom: 20px;
    }

    .about p {
      max-width: 700px;
      margin: 0 auto 20px;
      font-size: 16px;
      color: #555;
      line-height: 1.6;
    }

    .about-button {
      padding: 12px 24px;
      background-color: #F87E0F;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      transition: background 0.2s;
    }

    .about-button:hover {
      background-color: #e56e00;
    }

    .footer {
      margin-top: 60px;
      font-size: 14px;
      color: #aaa;
    }

    @media (max-width: 600px) {
      .store-buttons-overlay {
        top: 94%;
        left: 50%;
        transform: translate(-50%, -50%);
        flex-direction: column;
      }

      .store-buttons-overlay img {
        width: 140px;
      }

      h1 {
        font-size: 26px;
      }

      p {
        font-size: 16px;
      }

      .about h2 {
        font-size: 22px;
      }

      .about p {
        font-size: 15px;
      }
    }
  </style>
</head>
<body>

  <h1 id="main-title">Welcome to Activit</h1>
  <p id="main-subtitle">Create, explore and join real-life activities with people near you</p>

  <div class="image-wrapper">
    <img src="https://activit.me/images/landing-app-preview.png" alt="Activit preview" class="feature-image">

    <div class="store-buttons-overlay">
      <a href="https://play.google.com/store/apps/details?id=com.josenav97.activit" target="_blank">
        <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Get it on Google Play">
      </a>
      <a href="https://apps.apple.com/es/app/activit/id6745059907" target="_blank">
        <img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg" alt="Download on the App Store" class="appstore">
      </a>
    </div>
  </div>

  <div class="about">
    <h2 id="about-title">About Activit</h2>
    <p id="about-text">
      Activit is more than just an app — it’s your gateway to meaningful social connection.
      Whether you're new in town or looking to meet like-minded people, Activit lets you
      discover local plans, create your own events, and share experiences in real life.
    </p>
    <button class="about-button" onclick="goToAboutUs()" id="about-button">Learn more</button>
  </div>

  <div class="footer">
    &copy; {{ date('Y') }} Activit · All rights reserved
  </div>

  <!-- Script idioma y redirección -->
  <script>
    function goToAboutUs() {
      const lang = navigator.language || navigator.userLanguage;
      const url = lang.toLowerCase().startsWith('es')
        ? 'https://activit.me/About-us.html'
        : 'https://activit.me/About-us-en.html';
      window.location.href = url;
    }

    const lang = navigator.language || navigator.userLanguage;
    if (lang.toLowerCase().startsWith('es')) {
      document.getElementById('main-title').innerText = 'Bienvenido a Activit';
      document.getElementById('main-subtitle').innerText = 'Crea, descubre y únete a actividades reales con personas cerca de ti';
      document.getElementById('about-title').innerText = 'Sobre Activit';
      document.getElementById('about-text').innerText =
        'Activit es más que una app: es tu puerta a conexiones sociales reales. Descubre planes, crea eventos y vive experiencias compartidas con gente como tú.';
      document.getElementById('about-button').innerText = 'Ver más';
    }
  </script>

</body>
</html>
