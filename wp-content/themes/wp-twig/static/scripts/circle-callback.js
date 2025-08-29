jQuery(document).ready(function () {
  var score1 = jQuery('.service-scoreboard-item:nth-of-type(1) .score-percentage .score').text() / 100;
  var score2 = jQuery('.service-scoreboard-item:nth-of-type(2) .score-percentage .score').text() / 100;
  var score3 = jQuery('.service-scoreboard-item:nth-of-type(3) .score-percentage .score').text() / 100;
  // console.log(score1)

  gsap.to(".service-scoreboard-item:nth-of-type(1)", {
    scrollTrigger: {
      trigger: ".service-scoreboard-item:nth-of-type(1) .score-percentage",
      onEnter: ({ progress, direction, isActive }) => {
        var progressBarOptions = {
          startAngle: 135,
          size: 200,
          value: score1,
          lineCap: 'round',
          fill: {
            gradient: ["#01b3da", "#01e3ad"],
          }
        }

        jQuery('.service-scoreboard-item:nth-of-type(1) .score-percentage').circleProgress(progressBarOptions)
          .on('circle-animation-progress', function (event, progress, stepValue) {
            jQuery(this).find('strong').text((stepValue * 100).toFixed(0) + '%');
          });
      }
    },
    x: 10,
  });

  gsap.to(".service-scoreboard-item:nth-of-type(2)", {
    scrollTrigger: {
      trigger: ".service-scoreboard-item:nth-of-type(2) .score-percentage",
      onEnter: ({ progress, direction, isActive }) => {
        var progressBarOptions = {
          startAngle: 135,
          size: 200,
          value: score2,
          lineCap: 'round',
          fill: {
            gradient: ["#01b3da", "#01e3ad"]
          }
        }
        jQuery('.service-scoreboard-item:nth-of-type(2) .score-percentage').circleProgress(progressBarOptions)
          .on('circle-animation-progress', function (event, progress, stepValue) {
            jQuery(this).find('strong').text((stepValue * 100).toFixed(0) + '%');
          });
      }
    },
    x: 10,
  });

  gsap.to(".service-scoreboard-item:nth-of-type(3)", {
    scrollTrigger: {
      trigger: ".service-scoreboard-item:nth-of-type(3) .score-percentage",
      onEnter: ({ progress, direction, isActive }) => {
        var progressBarOptions = {
          startAngle: 135,
          size: 200,
          value: score3,
          lineCap: 'round',
          fill: {
            gradient: ["#01b3da", "#01e3ad"]
          }
        }
        jQuery('.service-scoreboard-item:nth-of-type(3) .score-percentage').circleProgress(progressBarOptions)
          .on('circle-animation-progress', function (event, progress, stepValue) {
            jQuery(this).find('strong').text((stepValue * 100).toFixed(0) + '%');
          });
      }
    },
    x: 10,
  });

});