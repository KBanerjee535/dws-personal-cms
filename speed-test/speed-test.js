const fs = require("fs");
const path = require("path");
const lighthouse = require("lighthouse");

// https://github.com/GoogleChrome/lighthouse/tree/master/lighthouse-core/config
const configDesktop = require(path.resolve() +
  "/speed-test/lr-desktop-config.js");

  const configMobile = require(path.resolve() +
  "/speed-test/lr-mobile-config.js");
    
const chromeLauncher = require("chrome-launcher");
const links = require(path.resolve() + "/speed-test/links.js");

const { parse } = require("json2csv");

(async () => {
  var score = [];

  const chrome = await chromeLauncher.launch({
    chromeFlags: ["--window-size=1920,1080"],
  });
  const options = {
    logLevel: "info",
    output: "html",
    onlyCategories: ["performance"],
    port: chrome.port,
  };

  for (url of links) {
    const runnerResultDesktop = await lighthouse(url, options, configDesktop);
    // const runnerResultMobile = await lighthouse(url, options, configMobile);
    score.push({
      url: runnerResultDesktop.lhr.finalUrl,
      scoreDesktop: runnerResultDesktop.lhr.categories.performance.score * 100,
      // scoreMobile: runnerResultMobile.lhr.categories.performance.score * 100,
    });
  }

  console.log(score);

  const fields = ["url", "scoreDesktop", "scoreMobile"];
  const opts = { fields };

  try {
    const csv = parse(score, opts);
    console.log(csv);
  } catch (err) {
    console.error(err);
  }

  fs.writeFileSync((path.resolve() + '/speed-test/' + 'speed-report.json'), JSON.stringify(score , null, "\t"));

  await chrome.kill();
})();
