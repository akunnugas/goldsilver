var progressCircle = $(".progress-circle").attr(
    "",
    function() {
        var DEFAULT = {
            progressCircleStart : 0,
            progressCircleEnd : 100,
        }
        var progressCircleBar = $(this).children(".progress-circle__bar")
        var progressCircleLabel = $(this).children(".progress-circle__label");
        var progressCircleStart = progressCircleBar.attr("data-percent-start") ? progressCircleBar.attr("data-percent-start") : DEFAULT.progressCircleStart,
            progressCircleEnd = progressCircleBar.attr("data-percent-end") ? progressCircleBar.attr("data-percent-end") : DEFAULT.progressCircleEnd,
            progressCircleSpeed = 10;

            console.log(progressCircleLabel.text())
        var progress = setInterval(() => {
            progressCircleStart++;

            progressCircleLabel.text(progressCircleStart + "%");
            $(this).css(
                "background",
                "conic-gradient(#2B45A2 " +
                    progressCircleStart * 3.6 +
                    "deg, #E0E4E7 0deg)"
            );
            if (progressCircleStart === parseInt(progressCircleEnd)) {
                clearInterval(progress);
            }
        }, progressCircleSpeed);
    }
);

var progressBar = $(".progress").attr(
    "",
    function() {
        var DEFAULT = {
            progressStart : 0,
            progressEnd : 100,
        }
        var progressBar = $(this).children(".progress__bar")
        var progressLabel = $(this).children(".progress__label");
        var progressStart = progressBar.attr("data-percent-start") ? progressBar.attr("data-percent-start") : DEFAULT.progressStart,
            progressEnd = progressBar.attr("data-percent-end") ? progressBar.attr("data-percent-end") : DEFAULT.progressEnd,
            progressSpeed = 10;

        var progress = setInterval(() => {
            progressStart++;

            progressLabel.text(progressStart + "%");
            $(this).css(
                "--qn-progress-percent",
                progressStart + "%"
            );
            if (progressStart === parseInt(progressEnd)) {
                clearInterval(progress);
            }
        }, progressSpeed);
    }
);

