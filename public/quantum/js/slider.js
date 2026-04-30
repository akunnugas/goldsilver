// [START] Slider
function handleInputRangeChange(e) {
    let target = e.target ?? e;
    if (target.type !== "range") {
        target = document.getElementById("range");
    }

    const min = target.min ? target.min : 0;
    const max = target.max ? target.max : 100;
    const val = target.value ? target.value : 50;

    target.style.backgroundSize = ((val - min) * 100) / (max - min) + "% 100%";
}

$('input[type="range"]').each(function (i, obj) {
    handleInputRangeChange(obj);
});
$('input[type="range"]').bind("input", function (e) {
    handleInputRangeChange(e);
});
// [END] Slider

// [START] Slider
let rangeMin = 0;
function handleInputRangeChange(e) {
    let parent = $(e).parent().parent();
    if ($(e).attr("type") == "range") {
        let minInput = parent.find(".form-control__slider-input-min");
        let maxInput = parent.find(".form-control__slider-input-max");

        let minRange = parseInt(minInput.val());
        let maxRange = parseInt(maxInput.val());

        let minNum = parent.find(".form-control__slider-number-min");
        let maxNum = parent.find(".form-control__slider-number-max");

        minNum.attr('min', minInput.attr('min'));
        minNum.attr('max', parseInt(maxNum.val()) >= minNum.attr('min') && parseInt(maxNum.val()) <= maxInput.attr('max') ? parseInt(maxNum.val()) - rangeMin : maxNum.attr('min'));
        maxNum.attr('min', parseInt(minNum.val()) <= maxNum.attr('max') && parseInt(minNum.val()) >= minInput.attr('min') ? parseInt(minNum.val()) + rangeMin : minInput.attr('max'));
        maxNum.attr('max', maxInput.attr('max'));
        
        if(minInput.val() == maxInput.attr('max')) {
            minInput.css("z-index", "10");
            maxInput.css("z-index", "5");
        }

        if(maxInput.val() == minInput.attr('min')) {
            minInput.css("z-index", "5");
            maxInput.css("z-index", "10");
        }

        if (maxRange - minRange < rangeMin) {
            if ($(e).hasClass("form-control__slider-input-min")) {
                minInput.val(maxRange - rangeMin);
            } else {
                maxInput.val(minRange + rangeMin);
            }
        } else {
            minNum.val(minRange);
            maxNum.val(maxRange);
            parent
                .find(".form-control__slider-range__selected")
                .css({ left: (minRange / minInput.attr("max")) * 100 + "%" });
            parent
                .find(".form-control__slider-range__selected")
                .css({
                    right: 100 - (maxRange / maxInput.attr("max")) * 100 + "%",
                });
        }
    } else if ($(e).attr("type") == "number") {
        parent = parent.parent();

        let minNum = parent.find(".form-control__slider-number-min");
        let maxNum = parent.find(".form-control__slider-number-max");
        let minNumber = parseInt(minNum.val());
        let maxNumber = parseInt(maxNum.val());
        
        let minInput = parent.find(".form-control__slider-input-min");
        let maxInput = parent.find(".form-control__slider-input-max");

        minNum.attr('min', minInput.attr('min'));
        minNum.attr('max', parseInt(maxNum.val()) >= minNum.attr('min') && parseInt(maxNum.val()) <= maxInput.attr('max') ? parseInt(maxNum.val()) - rangeMin : maxNum.attr('min'));
        maxNum.attr('min', parseInt(minNum.val()) <= maxNum.attr('max') && parseInt(minNum.val()) >= minInput.attr('min') ? parseInt(minNum.val()) + rangeMin : minInput.attr('max'));
        maxNum.attr('max', maxInput.attr('max'));
        
        if (maxNumber - minNumber >= rangeMin && maxNumber <= maxInput.attr('max')) {
            if ($(e).hasClass("form-control__slider-number-min")) {
                minInput.val(minNumber);
                let left = (minNumber / minInput.attr('max')) * 100;
                parent
                    .find(".form-control__slider-range__selected")
                    .css({
                        left: left < 0 ? 0 : left + "%",
                });
            } else {
                maxInput.val(maxNumber);
                parent
                    .find(".form-control__slider-range__selected")
                    .css({
                        right: 100 - (maxNumber / maxInput.attr('max')) * 100 + "%",
                });
            }
        }
    }
}

$(".form-control__slider").find('input[type="range"]').each(function (i, obj) {
    handleInputRangeChange(obj);
});
$(".form-control__slider").find('input[type="range"]').bind("input", function (e) {
    handleInputRangeChange(this);
});
$(".form-control__slider").find('input[type="number"]').bind("input", function (e) {
    handleInputRangeChange(this);
});
// [END] Slider
