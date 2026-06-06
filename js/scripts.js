$(document).ready(function(){
    $('.college-city-slider').slick({
        slidesToShow: 3,
        slidesToScroll: 1,
        arrows: true,
        dots: false,
        speed: 300,
        infinite: true,
        autoplaySpeed: 5000,
        autoplay: true,
        responsive: [
            {
                breakpoint: 991,
                settings: {
                    slidesToShow: 2,
                }
            },
            {
                breakpoint: 767,
                settings: {
                    slidesToShow: 1,
                }
            }
        ]
    });
    $('.college-state-slider').slick({
        slidesToShow: 3,
        slidesToScroll: 1,
        arrows: true,
        dots: false,
        speed: 300,
        infinite: true,
        autoplaySpeed: 5000,
        autoplay: true,
        responsive: [
            {
                breakpoint: 991,
                settings: {
                    slidesToShow: 2,
                }
            },
            {
                breakpoint: 767,
                settings: {
                    slidesToShow: 1,
                }
            }
        ]
    });
});

let menuBtn = document.querySelector('.menu-btn');
let menu = document.querySelector('.nav');
let menuItem = document.querySelectorAll('.nav-link');
let overlayNav = document.getElementById('overlay-nav');

menuBtn.addEventListener('click', function(){
	menuBtn.classList.toggle('active');
	menu.classList.toggle('active');
	overlayNav.classList.toggle('menu-overlay-active');
    document.body.classList.toggle('overflow');
});
overlayNav.addEventListener('click', function(){
    overlayNav.classList.toggle('menu-overlay-active');
    document.body.classList.toggle('overflow');
    menuBtn.classList.toggle('active');
	menu.classList.toggle('active');
});

menuItem.forEach (function(menuItem) {
  menuItem.addEventListener('click',function(){
          menuBtn.classList.toggle('active');
          menu.classList.toggle('active');
          overlayNav.classList.toggle('menu-overlay-active');
          document.body.classList.toggle('overflow');
  })
})

$(document).ready(function(){
    $('.moreless-button').click(function() {
        $('.moretext').toggle();
        if ($('.moreless-button').text() == "+") {
          $(this).text("-")
        } else {
          $(this).text("+")
        }
    });
    //////
    $('.moreless-button-detail').click(function() {
        $('.moretext-detail').toggle();
        $('.moretext-detail').toggleClass('block');
        if ($('.moreless-button-detail').text() == "+") {
          $(this).text("-")
        } else {
          $(this).text("+")
        }
    });
    // for filter accord
    $('#ajax-search-form').on('click','.filter-accord-block .filter-accord-heading',function(){
        $(this).next(".filter-accord-content").slideToggle();
        $(this).toggleClass('off');
    });
    // if (window.matchMedia("(max-width: 700px)").matches) {
    //     $(".filter-accord-block").on("click", ".filter-accord-heading", function () {
    //         $(this).toggleClass("off").next().slideToggle();
    //         $(".filter-accord-content").not($(this).next()).slideUp(300);
    //         $(this).siblings().removeClass("off");
    //     });
        
    //   } else {
    //     $('.filter-accord-block .filter-accord-heading').click(function(){
    //         $(this).next(".filter-accord-content").slideToggle();
    //         $(this).toggleClass('off');
    //     });        
    //   }
    
    // for footer accord
    $('.footer-detail-head').click(function(){
        $(this).next(".footer-accord-content").slideToggle();
        $(this).toggleClass('off');
    });
    // for header
    $(".scroll-show").show();
    $(".scroll-hide").hide();
    $(window).on("scroll", function() {
        if($(window).scrollTop() > 50) {
            $(".page-template-home-page header").addClass("headerbg");
            $(".scroll-show").hide();
            $(".scroll-hide").show();
        } else {
           $(".page-template-home-page header").removeClass("headerbg");
           $(".scroll-show").show();
            $(".scroll-hide").hide();
        }
    });
    
	
	
	// for show more
		$('.show-less-button span').click(function() {
			$(this).parent().prev().toggleClass('show-block-data');
			if (($(this).text()) == "Show More") {
				$(this).text("Show Less");
				$(this).addClass('up')
			} else {
				$(this).text("Show More");
				$(this).removeClass('up')
			}
		});
		$(".block-data-overview").removeClass('block-data-top');
		$(".block-data-overview").each(function() {
			if ( $(this).height() > 150) {
				$(this).parent('.clg-detail').find('.show-less').show();
				$(this).parent('.clg-detail').find('.block-data-overview').addClass('block-data-top');
			} else {
				$(this).parent('.clg-detail').find('.show-less').remove();
				$(this).parent('.clg-detail').find('.block-data-overview').removeClass('show-block-data');
			}   
		});
	
	
	
	
	
	
	
	
	
	
})
$(document).ready(function () {
    $(".accord-head:first").addClass('active-head');
    $('.accord-content:first').css("display", "block");
    $(".faqs-wrap").on("click", ".accord-head", function () {
        $(this).toggleClass("active-head").next().slideToggle();
        $(".accord-content").not($(this).next()).slideUp(300);
        $(this).siblings().removeClass("active-head");
    });
	
	
	
//   top table of content
    $(".toc-icon span").click(function(e){
        $(".toc-top-block").slideToggle(500);        
        $(".icon-n").toggleClass('active-img');        
        $(".icon-a").toggleClass('active-img');        
    });
	
	
    $(".toc-top-block .table-content-inner > ul > li > a").click(function(e){
		
       $(".toc-top-block").slideUp(500);
   });
	
	
    $("body").click(function(e){
        $(".toc-top-block").slideUp()
    });
    
	
    $(".toc-top-block, .toc-icon, .moreinfo-body, .more-info-button").click(function(e) {
		
       e.stopPropagation();
    });    
	
	
	
    // more info
    $(".more-info-button").click(function(){
        $(".moreinfo-pupup-wrap").fadeIn(500);
        $("body").addClass("overflow")
    });
    $(".close-mi-pupup").click(function(){
        $(".moreinfo-pupup-wrap").fadeOut(500);
        $("body").removeClass("overflow")
    });
	
	
    $("body").click(function(){
        $(".moreinfo-pupup-wrap").fadeOut(500)
       $("body").removeClass("overflow")
   });
	
	
    // for filter
    $(".filter-btn button").click(function(){
        $("html").addClass("overflow");
        $(".filter-wrap-inner .filter-left").addClass('show-filter');
        $(".filter-overlay").fadeIn(500);        
    });
    $(".close-filter, .apply-filter, .filter-overlay").click(function(){
        $(".filter-wrap-inner .filter-left").removeClass('show-filter');
        $(".filter-overlay").fadeOut(500);
        $("html").removeClass("overflow");
    });

    // lead for input
    $(".lead-form-field-block input").on("blur input focus", function() {
        var $field = $(this).closest(".lead-form-field-block");
        if (this.value) {
            $field.addClass("filled");
        } else {
            $field.removeClass("filled");
        }
    });
    
    $(".lead-form-field-block input").on("focus", function() {
        var $field = $(this).closest(".lead-form-field-block");
        if (this) {
            $field.addClass("filled");
        } else {
            $field.removeClass("filleds");
        }
    });
    // lead for input
	
	
	
	
	
	$('body').on('click', '.apply-now-btn', function(e) {
		e.preventDefault();
		
        $(".lead-form-popup, .lead-form-inner").fadeIn();
		
		jQuery(".lead-thanks-wrap").css({ "visibility":"hidden", "opacity":0});
		jQuery('.wpcf7-form input[type="text"]').val('');
		//jQuery(".lead-form-popup").css({"display": "none"});
	
	
    });
	
	
	$('#search_results').on('click', '.apply-now-btn', function(e) {
		e.preventDefault();
		
		  var collegeCard = $(this).closest('.college-card');
		  var cardHead = collegeCard.find('.card-head a');
		  var hrefLink = cardHead.attr('href');
		  
		  jQuery(".wpcf7-form #card_url").val(hrefLink);
		
		
    });
	
	
	
	$('.college-slider-wrap').on('click', '.apply-now-btn', function(e) {
		e.preventDefault();
		
		  var slickSlide = $(this).closest('.slick-slide');
		  var sliderHeading = slickSlide.find('.top-mba-head-block .home-slider-heading a');
		  var hrefLink2 = sliderHeading.attr('href');

		  jQuery(".wpcf7-form #card_url").val(hrefLink2);
		 
		
    });



	
    $(".lead-form-inner .close-lead-form, .lead-thanks-wrap .close-lead-form, .lead-form-overlay").click(function(){
        $(".lead-form-popup").fadeOut();
        $(".lead-thanks-wrap").removeClass("show-thanks-popup");
    });
    $(".lead-form-submit-btn").click(function(){
         $(".lead-form-inner").fadeOut();
         $(".lead-thanks-wrap").addClass("show-thanks-popup");
    });
    // search top
  
});


/*
$("form[name='requestCallback']").validate({
    rules: {
      firstname: "required",
      mobileNo: {
        required: true,
        number: true,
        minlength: 10,
            maxlength: 10
      }
    },
    messages: {
      firstname: "Please enter your firstname",
      mobileNo: {
        required: "Please enter your Number",
        maxlength: "Please enter max 10 mumber"
      }
    },
    submitHandler: function(form) {
      form.submit();
    }
});
*/



    jQuery(document).ready(function(){
		
		
			$(window).scroll(function() {    
				if (isScrolledIntoView('#footer') )
					$('.fixed-cta-block').addClass('hide-sticky-cta');      
				else{
				$('.fixed-cta-block').removeClass('hide-sticky-cta');
			}
			});
			function isScrolledIntoView(elem){
				var docViewTop = $(window).scrollTop();    
				var docViewBottom = docViewTop + $(window).height();    
				var elemTop = $(elem).offset().top;    
				return ((elemTop < docViewBottom));
			}
			
			
			
			$(".highlights-block").removeClass('view-data');
			$(".highlights-block").each(function() {
				if ( $(this).height() > 155) {
					$(this).parent('.clg-detail').find('.show-less').show();
					$(this).parent('.clg-detail').find('.highlights-block').addClass('view-data');
				} else {
					$(this).parent('.clg-detail').find('.show-less').remove();
					$(this).parent('.clg-detail').find('.highlights-block').removeClass('view-data');
				}   
			});
			
			
			
			
    });