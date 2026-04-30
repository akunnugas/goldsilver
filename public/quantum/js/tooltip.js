// // $(function () {
// //     var targets = $("[data-tooltip]");
// //     // target  = false;
// //     // tooltip = false,
// //     // title   = false;

// //     targets.bind("mouseenter", function () {
// //         tooltip = $(this);
// //         // tip     = target.attr( 'title' );
// //         // tooltip = $( '<div id="tooltip"></div>' );

// //         // if( !tip || tip == '' )return false;

// //         // target.removeAttr( 'title' );
// //         // tooltip.css( 'display', 'none' )
// //         //        .html( tip )
// //         //        .appendTo( 'body' );

// //         var init_tooltip = function () {
// //             // if( $( window ).width() < tooltip.outerWidth() * 1.5 )
// //             //     tooltip.css( 'max-width', $( window ).width() / 2 );
// //             // else
// //             //     tooltip.css( 'max-width', 340 );
// //             var def_attr_value = $(this).attr("data-tooltip");

// //             var pos_left =
// //                     tooltip.offset().left +
// //                     tooltip.outerWidth() / 2 -
// //                     tooltip.outerWidth() / 2,
// //                 pos_top =
// //                     tooltip.offset().top -
// //                     tooltip.outerHeight() -
// //                     20;
// //             console.log(pos_top);
// //             console.log(pos_left)

// //             if (pos_left < 0) {
// //                 console.log("a");
// //                 pos_left = target.offset().left + target.outerWidth() / 2 - 20;
// //                 //tooltip.addClass( 'left' );
// //                 tooltip.attr("data-tooltip", "left");
// //             } else console.log("b");
// //             //tooltip.removeClass( 'left' );
// //             tooltip.attr("data-tooltip", def_attr_value);

// //             if (pos_left + tooltip.outerWidth() > $(window).width()) {
// //                 console.log("c");
// //                 pos_left =
// //                     target.offset().left -
// //                     tooltip.outerWidth() +
// //                     target.outerWidth() / 2 +
// //                     20;
// //                 //tooltip.addClass( 'right' );
// //                 tooltip.attr("data-tooltip", "right");
// //             }
// //             //tooltip.removeClass( 'right' );
// //             else console.log("d")
// //             tooltip.attr("data-tooltip", def_attr_value);

// //             if (pos_top < $(window).scrollTop()) {
// //                 console.log("e")
// //                 var pos_top = target.offset().top + target.outerHeight();
// //                 //tooltip.addClass( 'top' );
// //                 tooltip.attr("data-tooltip", "top");
// //             }
// //             //tooltip.removeClass( 'top' );
// //             else console.log("f")
// //             tooltip.attr("data-tooltip", def_attr_value);

// //             //console.log(pos_left,pos_top );
// //             // tooltip.css( { left: pos_left, top: pos_top } )
// //             //        .show();
// //         };

// //         init_tooltip();
// //         $(window).resize(init_tooltip);

// //         // var remove_tooltip = function() {
// //         //     tooltip.remove();
// //         //     target.attr( 'title', tip );
// //         // };

// //         //target.bind( 'mouseleave', remove_tooltip );
// //         //tooltip.bind( 'click', remove_tooltip );
// //     });
// // });



// $("[data-tooltip]").hover(function (event) {
//     var tooltip = $(this).before();
//     var tooltip_placement = $(this).attr("data-placement");
//     var x = tooltip.offset().left + tooltip.width() / 2;
//     // var x_right =
//     //     $(window).width() -
//     //     (tooltip.offset().left + tooltip.outerWidth()) +
//     //     tooltip.width() / 2;
//     var y = tooltip.offset().top - tooltip.height();
//     // console.log(y);
//     // console.log(body.height() / 2);
//     // console.log(x);
//     // console.log(body.width() / 2);

//     // console.log(x_left);
//      console.log(tooltip.width());
//      console.log(tooltip.height());
//      console.log(x < $(window).width() / 2)

//     if (tooltip_placement == "top" && y < $(window).scrollTop() ) {
//         $(this).attr("data-placement", "bottom");
//     }
//     if (tooltip_placement == "bottom" && y > $(window).scrollTop() ) {
//         $(this).attr("data-placement", "bottom");
//     }
    
//     if (tooltip_placement == "left" && x < $(window).width() / 2) {
//         $(this).attr("data-placement", "right");
//     }
//     // if (tooltip_placement == "right" && x > $(window).width() / 2) {
//     //     $(this).attr("data-placement", "left");
//     // }

//     // if (tooltip_placement == "top" || tooltip_placement == "bottom") {
//     //     if (y < $(window).scrollTop() / 2) {
//     //         $(this).attr("data-placement", "bottom");
//     //     } else {
//     //         $(this).attr("data-placement", "top");
//     //     }
//     // } else {
//     //     if (x < $(window).width() / 2) {
//     //         $(this).attr("data-placement", "right")
//     //     } else {
//     //         $(this).attr("data-placement", "left");
//     //     }
//     // }
// });
