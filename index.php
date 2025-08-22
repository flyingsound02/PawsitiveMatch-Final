<?php
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pawsitive Match</title>
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/index.css" />
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin="" />
    <link
      rel="stylesheet"
      as="style"
      onload="this.rel='stylesheet'"
      href="https://fonts.googleapis.com/css2?display=swap&family=Noto+Sans%3Awght%40400%3B500%3B700%3B900&family=Plus+Jakarta+Sans%3Awght%40400%3B500%3B700%3B800"
    />
    <link rel="icon" type="image/x-icon" href="data:image/x-icon;base64," />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  </head>
  <body>
    <div class="design-root">
      <div class="layout-container">
        <?php include __DIR__ . '/templates/header.php'; ?>
        <main>
          <div class="layout-content-container">
            <div class="hero-section-container">
              <div class="hero-section-padding">
                <div class="hero-section">
                  <div class="hero-content">
                    <h1>Find Your Furever Friend</h1>
                    <h2>
                      Discover your perfect companion and give a deserving
                      animal a loving home.
                    </h2>
                  </div>
                  <a href="adopt.php" class="cta-button">
                    <span class="truncate">View Pets for Adoption</span>
                  </a>
                </div>
              </div>
            </div>
            <h2 class="section-title">Featured Animals</h2>
            <div class="featured-animals">
              <div class="animal-card">
                <div class="animal-image" id="buddy"></div>
                <div>
                  <p class="animal-name">Buddy</p>
                  <p class="animal-details">2 years old, Dog</p>
                </div>
              </div>
              <div class="animal-card">
                <div class="animal-image" id="whiskers"></div>
                <div>
                  <p class="animal-name">Whiskers</p>
                  <p class="animal-details">1 year old, Cat</p>
                </div>
              </div>
              <div class="animal-card">
                <div class="animal-image" id="charlie"></div>
                <div>
                  <p class="animal-name">Charlie</p>
                  <p class="animal-details">3 years old, Dog</p>
                </div>
              </div>
              <div class="animal-card">
                <div class="animal-image" id="luna"></div>
                <div>
                  <p class="animal-name">Luna</p>
                  <p class="animal-details">6 months old, Cat</p>
                </div>
              </div>
            </div>
            <div class="how-it-works-container">
              <h2 class="section-title">How It Works</h2>
              <div class="how-it-works-header">
                <h1>Find Your Perfect Match in Three Easy Steps</h1>
                <p>
                  Our adoption process is designed to ensure that every animal
                  finds a safe and loving environment.
                </p>
              </div>
              <div class="steps-grid">
                <div class="step-card">
                  <div class="step-icon" data-icon="MagnifyingGlass">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24px"
                      height="24px"
                      fill="currentColor"
                      viewBox="0 0 256 256"
                    >
                      <path
                        d="M229.66,218.34l-50.07-50.06a88.11,88.11,0,1,0-11.31,11.31l50.06,50.07a8,8,0,0,0,11.32-11.32ZM40,112a72,72,0,1,1,72,72A72.08,72.08,0,0,1,40,112Z"
                      ></path>
                    </svg>
                  </div>
                  <div class="step-content">
                    <h2>Browse Available Pets</h2>
                    <p>
                      Explore our diverse selection of animals waiting for a
                      loving home. Use our search filters to find pets that
                      match your lifestyle and preferences.
                    </p>
                  </div>
                </div>
                <div class="step-card">
                  <div class="step-icon" data-icon="House">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24px"
                      height="24px"
                      fill="currentColor"
                      viewBox="0 0 256 256"
                    >
                      <path
                        d="M218.83,103.77l-80-75.48a1.14,1.14,0,0,1-.11-.11,16,16,0,0,0-21.53,0l-.11.11L37.17,103.77A16,16,0,0,0,32,115.55V208a16,16,0,0,0,16,16H96a16,16,0,0,0,16-16V160h32v48a16,16,0,0,0,16,16h48a16,16,0,0,0,16-16V115.55A16,16,0,0,0,218.83,103.77ZM208,208H160V160a16,16,0,0,0-16-16H112a16,16,0,0,0-16,16v48H48V115.55l.11-.1L128,40l79.9,75.43.11.1Z"
                      ></path>
                    </svg>
                  </div>
                  <div class="step-content">
                    <h2>Apply to Adopt</h2>
                    <p>
                      Complete our adoption application to express your
                      interest in a specific pet. Our team will review your
                      application and contact you for the next steps.
                    </p>
                  </div>
                </div>
                <div class="step-card">
                  <div class="step-icon" data-icon="Heart">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24px"
                      height="24px"
                      fill="currentColor"
                      viewBox="0 0 256 256"
                    >
                      <path
                        d="M178,32c-20.65,0-38.73,8.88-50,23.89C116.73,40.88,98.65,32,78,32A62.07,62.07,0,0,0,16,94c0,70,103.79,126.66,108.21,129a8,8,0,0,0,7.58,0C136.21,220.66,240,164,240,94A62.07,62.07,0,0,0,178,32ZM128,206.8C109.74,196.16,32,147.69,32,94A46.06,46.06,0,0,1,78,48c19.45,0,35.78,10.36,42.6,27a8,8,0,0,0,14.8,0c6.82-16.67,23.15-27,42.6-27a46.06,46.06,0,0,1,46,46C224,147.61,146.24,196.15,128,206.8Z"
                      ></path>
                    </svg>
                  </div>
                  <div class="step-content">
                    <h2>Welcome Home Your New Friend</h2>
                    <p>
                      Once approved, you can bring your new companion home!
                      We'll provide resources and support to help you and your
                      pet adjust to your new life together.
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <div class="volunteer-section-container">
              <div class="volunteer-section">
                <div class="volunteer-content text-center">
                  <h1>Make a Difference</h1>
                  <p>
                    Join our team of dedicated volunteers and help us care for
                    animals in need. Whether you can offer your time, skills, or
                    resources, your contribution will make a significant
                    impact.
                  </p>
                </div>
                <div class="volunteer-button-container">
                  <a href="volunteer.php" class="cta-button volunteer-button">
                    <span class="truncate">Volunteer</span>
                  </a>
                </div>
              </div>
            </div>
            <h2 class="section-title">Success Stories</h2>
            <div class="success-stories">
              <div class="story-card">
                <div class="story-image" id="smiths"></div>
                <div>
                  <p class="story-title">The Smiths and Max</p>
                  <p class="story-details">
                    Max, a playful golden retriever, brought so much joy to our
                    family. We couldn't imagine our lives without him!
                  </p>
                </div>
              </div>
              <div class="story-card">
                <div class="story-image" id="sarah"></div>
                <div>
                  <p class="story-title">Sarah and Oliver</p>
                  <p class="story-details">
                    Adopting Oliver was the best decision I ever made. He's my
                    constant companion and fills my days with love and
                    laughter.
                  </p>
                </div>
              </div>
              <div class="story-card">
                <div class="story-image" id="david"></div>
                <div>
                  <p class="story-title">David and Hazel</p>
                  <p class="story-details">
                    Hazel, a gentle rabbit, has become a beloved member of our
                    household. She's brought a sense of calm and happiness to
                    our lives.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </main>
        <?php include __DIR__ . '/templates/footer.php'; ?>
      </div>
    </div>

    <script src="js/header.js"></script>
  </body>
</html>