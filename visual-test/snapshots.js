const PercyScript = require("@percy/script");

const baseUrl = "http://dws.wordpress-studio.io";

const pages = [
  "/blog",
  "/packages",
  "/product/gold",
  "/discount-offers-page",
  "/content-writing-services-in-chennai",
  "/content-writing-service-in-bangalore",
  "/blog-writing-services-in-kolkata",
  "/content-writing-services-in-senegal",
  "/preparing-your-business-for-a-post-pandemic-world",
  "/free-content-samples",
  "/how-it-works",
  "/my-account/orders",
  "/content-writing-services-in-vietnam/",
  "/content-writing-services-in-new-delhi",
  "/content-writing-services-in-mumbai",
  "/content-writing-services-in-uae/",
  "/voice-search-optimized-content/",
  "/content-writing-services-in-japan/",
  "/contact-us",
  "/article-writting-service/",
  "/industry-technology",
  "/location-usa/",
  "/content-writing-service-provider-in-uk",
  "/industry-hospitality",
  "/content-writing-services-in-russia/",
  "/content-writing-services-kondhwa-pune",
  "/portfolio/",
  "/career",
  "/content-writing-services-in-hyderabad",
  "/content-writing-services-in-egypt",
  "/real-estate",
  "/services/",
  "/blog-writting-service/",
  "/service-social-media-post/",
  "/events",
  "/faq",
  "/",
  "/technical-writing-service/",
  "/creative-writing-services/",
  "/copywriting-services/",
  "/content-writing-services-australia/",
  "/content-writing-services-in-ethiopia",
  "/website-content-writing/",
  "/privacy-policy",
  "/about-us/",
  "/terms-and-conditions",
  "/site-map",
  "/shop",
  "/shop/?orderby=popularity",
  "/exam-rules",
];

PercyScript.run(async (page, percySnapshot) => {
  for (const url of pages) {
    const pageUrl = `${baseUrl}${url}`;
    console.log("Page URL:", pageUrl);
    await page.goto(pageUrl);
    await page.waitFor("body");
    await percySnapshot(`page-${url.replaceAll("/", "-")}`, { widths: [1920] });
  }
});
