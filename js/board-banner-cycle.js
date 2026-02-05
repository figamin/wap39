document.addEventListener("DOMContentLoaded", function() {
  const banners = [
    {
      link: "https://39chan.moe/j",
      image: "https://39chan.moe/static/global/j.png",
      alt: "/j/"
    },
    {
      link: "https://39chan.moe/leek",
      image: "https://39chan.moe/static/global/leek.png",
      alt: "/leek/"
    },
    {
      link: "https://39chan.moe/live",
      image: "https://39chan.moe/static/global/live.png",
      alt: "/live/"
    },
    {
      link: "https://39chan.moe/o",
      image: "https://39chan.moe/static/global/o.png",
      alt: "/o/"
    },
    {
      link: "https://39chan.moe/c",
      image: "https://39chan.moe/static/global/c.png",
      alt: "/c/"
    },
    {
      link: "https://39chan.moe/mmd",
      image: "https://39chan.moe/static/global/mmd.png",
      alt: "/mmd/"
    },
    {
      link: "https://mikumikutogether.neocities.org/",
      image: "https://39chan.moe/static/global/mmt.png",
      alt: "MikuMikuTogether"
    },
    {
      link: "https://39chan.moe/rules.html",
      image: "https://39chan.moe/static/global/rules.gif",
      alt: "rules"
    }
  ];

  const container = document.getElementById("randomhead");

  if (container) {
    // Pick one random banner from the array
    const randomBanner = banners[Math.floor(Math.random() * banners.length)];

    const link = document.createElement("a");
    link.href = randomBanner.link;

    const image = document.createElement("img");
    image.src = randomBanner.image;
    image.alt = randomBanner.alt;

    link.appendChild(image);
    container.appendChild(link);
  }
});
