<?php
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pawsitive Match - About Us</title>
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/about_us.css" />
    <link rel="stylesheet" href="css/footer.css" />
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
        <div class="px-40 flex flex-1 justify-center py-5">
          <div class="layout-content-container flex flex-col max-w-[960px] flex-1">
            <div class="flex flex-wrap justify-between gap-3 p-4">
              <p class="text-[#1b110e] tracking-light text-[32px] font-bold leading-tight min-w-72">About Us</p>
            </div>
            <h2 class="section-title">Our Story</h2>
            <p class="text-[#1b110e] text-base font-normal leading-normal pb-3 pt-1 px-4">
              Founded in 2010, Pawsitive Match began as a small group of dedicated volunteers with a shared passion for animal welfare. Over the years, we've grown into a leading
              adoption center, providing care and finding loving homes for thousands of animals. Our journey is fueled by the unwavering support of our community and the countless
              stories of rescued animals finding their forever families.
            </p>
            <div class="flex w-full grow bg-[#fcf9f8] @container p-4">
              <div class="w-full gap-1 overflow-hidden bg-[#fcf9f8] @[480px]:gap-2 aspect-[3/2] rounded-xl flex">
                <div
                  class="w-full bg-center bg-no-repeat bg-cover aspect-auto rounded-none flex-1"
                  style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBAb96n6Li-qrW4gORKvhySZHNmds7N7HssoanJd1YCZVzaRsVAesi98IN3eKCmVeC0DISnR0fKsKbbT2TsQKjTuOpsZjwvGeE186OIIdqelBDFyC0y2_ksu2eajkQ1-44K5IVsSV5H89PDI1nkqfZxkRibLqih4W5S1zC1a1Bb1QB_dmv2CxRvMlO3n8HFRlOv_Y-h3PKBeKOCahgr4Opln6Fsa0VTYOhRl_jWThljfqzgANbA1Lqm7gitNxVViHFs8k8tIVvb5oo");'
                ></div>
              </div>
            </div>
            <h2 class="section-title">Our Impact</h2>
            <div class="flex flex-wrap gap-4 p-4">
              <div class="flex min-w-[158px] flex-1 flex-col gap-2 rounded-xl p-6 bg-[#f3ebe7]">
                <p class="text-[#1b110e] text-base font-medium leading-normal">Animals Adopted</p>
                <p class="text-[#1b110e] tracking-light text-2xl font-bold leading-tight">5,000+</p>
              </div>
              <div class="flex min-w-[158px] flex-1 flex-col gap-2 rounded-xl p-6 bg-[#f3ebe7]">
                <p class="text-[#1b110e] text-base font-medium leading-normal">Volunteers</p>
                <p class="text-[#1b110e] tracking-light text-2xl font-bold leading-tight">200+</p>
              </div>
              <div class="flex min-w-[158px] flex-1 flex-col gap-2 rounded-xl p-6 bg-[#f3ebe7]">
                <p class="text-[#1b110e] text-base font-medium leading-normal">Years of Service</p>
                <p class="text-[#1b110e] tracking-light text-2xl font-bold leading-tight">14</p>
              </div>
            </div>
            <h2 class="section-title">Meet Our Team</h2>
            <div class="grid grid-cols-[repeat(auto-fit,minmax(158px,1fr))] gap-3 p-4">
              <div class="flex flex-col gap-3 text-center pb-3">
                <div class="px-4">
                  <div
                    class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-full"
                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCHU23waHGJ84rEH1awConP7-Ugi5s4MvO13xgsMOlUd-FtP26ifK071HjTa_iVBvADhLRIdJiMJao-Jl8HNZ2FYNr3NofwRxG0LIgmlh-InKBEYxv157Hlfcqs30vh4dsOZEIcpiplTaqIch_3j1N6JxWxSSPh2dxcnXrAtJ0V3AkSHqEUGzOlYTSlBIHjkExqxNRuKMm0qboxkWuAfJrfFODnPAME82JpKCTmXRniwNJv5heCxGhb9MfwL_AkAIIC9I9xaHwm1yI");'
                  ></div>
                </div>
                <div>
                  <p class="text-[#1b110e] text-base font-medium leading-normal">Clara Bennett</p>
                  <p class="text-[#99624d] text-sm font-normal leading-normal">Executive Director</p>
                  <p class="text-[#99624d] text-sm font-normal leading-normal">Clara leads our team with a vision for compassionate care and community engagement.</p>
                </div>
              </div>
              <div class="flex flex-col gap-3 text-center pb-3">
                <div class="px-4">
                  <div
                    class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-full"
                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDVCBNoRNXu-lWq94twR5TeUEH_gLxSTi9Qiryhg555ecs2l8FqLUFjkGQqKmBW3Hk1ygSVar_aho_bgHFm0zQ_Dl_BYLs0jUmeIO0eWc2Bczm1dRO1KnQlHWMZvpGLy_zVETTuiRmPm6hvxBM77BLIQGkzESTpyjcZahVLkVmSlzbLFFS8HcAeGAHc8iSWpsb5HX9PyWVcck3NFrGCLgy8w4THPrdH4KmDV2jiZj2h6a7vHCSXxJX0qqs1BTu5vzeLv1gFT2rdPMs");'
                  ></div>
                </div>
                <div>
                  <p class="text-[#1b110e] text-base font-medium leading-normal">Owen Carter</p>
                  <p class="text-[#99624d] text-sm font-normal leading-normal">Adoption Coordinator</p>
                  <p class="text-[#99624d] text-sm font-normal leading-normal">Owen ensures smooth adoption processes, matching pets with loving families.</p>
                </div>
              </div>
              <div class="flex flex-col gap-3 text-center pb-3">
                <div class="px-4">
                  <div
                    class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-full"
                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuB5r-nWPiOzq-7xxxkUnptggJdfaeR72kdhnpdZIOd2CvooVa4l1Je-f97yb5oxG45QN07r7sFrcDimsuLBgaJZwwVTTpMgEPAwMnA_CUurC07h79Ok9T9e1kki__dvuXv6ewrjs1xiYkpH9amUPi9HvMbrJAj1OpFbMycoIE0Cchk1AqkwAKp2b3U67CXJeXj5z4pd9YiaGmMBFKjZgRKM22rijOMi2_pe-pN_zBBI7ElV-s4GSBEROy1zgh_UWZyb56YVyDJER30");'
                  ></div>
                </div>
                <div>
                  <p class="text-[#1b110e] text-base font-medium leading-normal">Isabella Hayes</p>
                  <p class="text-[#99624d] text-sm font-normal leading-normal">Volunteer Manager</p>
                  <p class="text-[#99624d] text-sm font-normal leading-normal">Isabella coordinates our volunteers, fostering a supportive and dedicated team.</p>
                </div>
              </div>
              <div class="flex flex-col gap-3 text-center pb-3">
                <div class="px-4">
                  <div
                    class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-full"
                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuATTEClytH-ApVcZk243iVG7vuvwS8j2zivNiO3wGNBOqxEa_d0RXtMdzguZtwnJTddQD5LilyuI0b-qmshYnnn5Ciof97mTnef9eTVa1jpNBYISzzUnoXJ09KhDd1q7UuvYZknf1BR_iAvY6unj5QQHsYzxprTPLYaoIC1-4cvOeNecREaPIU03wj_PPfWEqNOS9U3E476SZiZykyW8N3oPZG3-4jedy4hjCbqTOhjNHlLONdLKN2U64HnnSTexR2ctm0KO9K2vY4");'
                  ></div>
                </div>
                <div>
                  <p class="text-[#1b110e] text-base font-medium leading-normal">Elijah Foster</p>
                  <p class="text-[#99624d] text-sm font-normal leading-normal">Veterinary Technician</p>
                  <p class="text-[#99624d] text-sm font-normal leading-normal">Elijah provides essential medical care, ensuring the health and well-being of our animals.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php include __DIR__ . '/templates/footer.php'; ?>
    <script src="js/header.js"></script>
  </body>
</html>
