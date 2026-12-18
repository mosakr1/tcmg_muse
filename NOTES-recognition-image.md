# Recognition section image (Dec 17)

His screenshot showed the "الاعتراف الدولي والعضويات" section with the WORLD BANK
GROUP card. On the live site that card's image is now the World Bank Group logo.

- Pulled from https://tcmglaw.com/assets/images/homePage/world-bank-group.webp
  (the real asset, not the _next/image thumbnail): 1600x1000 webp, 26,968 bytes.
- Saved as `public/site-reference/world-bank-group.webp` and the markup now points
  at it, so nothing hotlinks their server.
- The card renders 415x233 with their own CSS (object-fit: cover, radius 10px) and
  the browser reports the loaded image as 1600x1000.
- Also restored the article cover that the same page's article cards reference:
  `public/site-reference/B-Ready-2026-TCMG-AR-v2.jpg`, 1600x800 JPEG, 317,532
  bytes, pulled from their live article cover.
