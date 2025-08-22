document.addEventListener("DOMContentLoaded", function () {
  // Navigation highlighting script
  const links = document.querySelectorAll("header nav a"); 
  const currentURL = window.location.href;

  links.forEach(function (link) {
    const normalizeURL = (url) => {
        let newUrl = url.replace(/\/$/, "");
        newUrl = newUrl.replace(/\/index\.php$/, "");
        newUrl = newUrl.replace(/\.php$/, "");
        return newUrl;
    };

    const normalizedLinkHref = normalizeURL(link.href);
    const normalizedPageURL = normalizeURL(currentURL);

    let isHomePageLink = (link.pathname.endsWith('/index.php') || link.pathname === '/' || link.pathname.endsWith('/index'));
    // Check current page path directly for more reliable home detection
    let isCurrentPageHome = (window.location.pathname.endsWith('/index.php') || window.location.pathname === '/' || window.location.pathname.split('/').pop() === '');


    if (normalizedLinkHref === normalizedPageURL) {
        // Handles exact matches like /about for /about.php or /about for /about/
        link.classList.add("active");
    } else if (isHomePageLink && isCurrentPageHome) {
        // Specifically for the "Home" link when on the actual home page
         link.classList.add("active");
    }
    else {
        link.classList.remove("active");
    }
  });
});
