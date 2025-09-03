/*--------------------- Copyright (c) 2021 -----------------------
[Master Javascript]

Project: Modern
Version: 1.0.0
-------------------------------------------------------------------*/
(function ($) {
	"use strict";

	var modern = {
		initialised: false,
		version: 1.0,
		mobile: false,
		init: function () {

			if (!this.initialised) {
				this.initialised = true;
			} else {
				return;
			}

			/*-------------- Functions Calling ---------------------------------------------------
			------------------------------------------------------------------------------------------------*/
			this.RTL();
			this.CookieBar();
			this.NavMenu();
			this.SearchBox();
			this.newsletterWidget();
		},

		/*-------------- Functions definition ---------------------------------------------------
		---------------------------------------------------------------------------------------------------*/
		RTL: function () {
			// On Right-to-left(RTL) add class 
			var rtl_attr = $("html").attr('dir');
			if (rtl_attr) {
				$('html').find('body').addClass("rtl");
			}
		},

		CookieBar: function () {
			$('.modern_cookie_bar_close').on('click', function () {
				$('.modern_cookie_bar').hide();
			});
		},
		NavMenu: function () {
			$('.modern_nav_toggle').on('click', function () {
				$('body').toggleClass('nav_open');
			});

			//Toggle Header Start
			$('.modern_toggle_box').on('click', function () {
				$('body').toggleClass('modern_menu_open');
			});
			$('.modern_menu_close').on('click', function () {
				$('body').removeClass('modern_menu_open');
			});

			// Close Header On click
			if ($('.modern_toggle_box').length != '') {
				$(document).on('click', function (event) {
					var target = $(event.target).attr('class');
					//console.log(target);
					if (target != 'modern_logo_box' && target != 'modern-mega-menu' && target != 'modern-mega-menu-ul' && target != 'modern_toggle_box' && target != 'modern_menu_box' && target != 'menu_dropdown category_open' && target != 'menu_dropdown' && target != 'modern_social' && target != 'modern_menu_wrapper' && target != 'modern-menu' && !$(event.target).is("a") && !$(event.target).is("input")) {
						$('body').removeClass('modern_menu_open');
						$('.modern-mega-menu-ul').hide();
						$('.modern_menu ul > li:has(ul) > a,.modern_nav ul > li:has(ul) > a').removeClass('category_open');
					}
				});
			}

			//Header Dropdown
			$('.modern_menu ul > li:has(ul) > a,.modern_nav ul > li:has(ul) > a').addClass('menu_dropdown');
			$(".modern_menu ul > li:has(ul) > a,.modern_nav ul > li:has(ul) > a").on('click', function (e) {
				$(this).toggleClass('category_open');
				e.preventDefault();
				$(this).parent('.modern_menu ul li,.modern_nav ul li').children('ul.sub-menu,ul.modern-mega-menu-ul').slideToggle(300);
			});

		},
		SearchBox: function () {
			$('.modern_search_link').on('click', function () {

				$('body').addClass('open_search');
				$("body").keypress(function () {
					$('#modern_search_id').focus();
				});
			});

			$(document).keyup(function (e) {
				if (e.keyCode == 27) {
					$('body').removeClass('open_search');
					$('#modern_search_id').val('');
				}
			});

			$('.modern_search_close').on('click', function () {
				$('body').removeClass('open_search');
				$('#modern_search_id').val('');
			});

			$(document).keyup(function (e) {
				if (e.keyCode == 27) {
					$('body').removeClass('open_search');
					$('#modern_search_id').val('');
				}
			});

		},

		/*-------------- Functions definition ---------------------------------------------------
		---------------------------------------------------------------------------------------------------*/
		newsletterWidget: function () {
			$(".newsletter_widget_submit").click(function () {
				var $this = $(this);
				var getInfo = $this.parent(".newsletter_form").attr("data-mail-info");
				var info = jQuery.parseJSON(getInfo);
				var email = $this.prev("input").val();
				$this.next('.modern_loader_img').css('display', 'inline-block');
				if (email.length != '') {
					if (modernValidateNewsletterEmail(email) == false) {
						$this.next('.modern_loader_img').hide(2000);
						modern_newsletter_alert("Please provide a valid email address.", "error");
						return;
					}

					var obj = $(this);

					var data = { 'action': 'modern_autoresponder_subscribe', 'email': email, 'name': '', 'responder': info['fd'], 'listid': info['bvc'] };
					$.ajax({
						'url': modern.ajax_url,
						'data': data,
						'type': 'post',
						'success': function (res) {
							var result = jQuery.parseJSON(res);
							$this.next('.modern_loader_img').hide(2000);
							if (result.success) {
								modern_newsletter_alert(info['msg'], "success");
							} else {
								modern_newsletter_alert("Something is wrong, please contact to administration.", "error");
							}

						}
					});
				} else {
					$this.next('.modern_loader_img').hide(2000);
					modern_newsletter_alert("Please enter an email, you can't keep it empty.", "error");
				}
			});
		},
	};
	modern.init();

	$(document).ready(function () {
		if ($("body").hasClass("rtl")) {
			var rtl = true;
		} else { var rtl = false; }
		//Slider
		//news autoplay 
		$('.modern_news_slider').slick({
			autoplay: true,
			rtl: rtl,
			autoplaySpeed: 2000,
			arrows: false,
			centerMode: true,
			slidesToShow: 1,
			slidesToScroll: 1
		});

		$('.modern_testimonial_slide').slick({
			slidesToShow: 1,
			rtl: rtl,
			slidesToScroll: 1,
			arrows: true,
			fade: false,
			infinite: 0
		});

		if ($(".modern_team_slider").length != '') {
			$(".modern_team_slider").each(function () {
				var team_data = $(this).prev(".team_slider_data").attr("data-team_slider_data");
				team_data = jQuery.parseJSON(team_data);
				var auto = team_data['autoplay'] == 'on' ? true : false;
				var dots = team_data['dots'] == 'true' ? true : false;
				var arrow = team_data['arrow'] == 'true' ? true : false;
				$(this).slick({
					rtl: rtl,
					slidesToShow: parseInt(team_data['columns']),
					slidesToScroll: parseInt(team_data['scrollto']),
					dots: dots,
					arrows: arrow,
					autoplay: auto,
					autoplaySpeed: parseInt(team_data['speed']),
					responsive: [
						{
							breakpoint: 1024,
							settings: {
								slidesToShow: 3,
							}
						},

						{
							breakpoint: 992,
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
		}

		/****** Testimonial Slider 1 *******/
		if ($(".modern_slider_style1").length != '') {
			$(".modern_slider_style1").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: arrows,
					nextArrow: '<span class="modern_next_arrow"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></span>',
					prevArrow: '<span class="modern_prev_arrow"><i class="fa fa-long-arrow-left" aria-hidden="true"></i></span></i>'
				});
			});
		}

		/****** Testimonial Slider 2 *******/
		if ($(".modern_slider_style2").length != '') {
			$(".modern_slider_style2").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: arrows
				});
			});
		}

		/****** Testimonial Slider 3 *******/
		if ($(".modern_slider_style3").length != '') {
			$(".modern_slider_style3").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: arrows,
					nextArrow: '<div class="modern_next_arrow"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="8px" height="10px"> <path fill-rule="evenodd"  fill="rgb(34, 34, 34)"d="M7.888,4.798 L0.405,0.031 C0.325,-0.019 0.223,-0.024 0.138,0.016 C0.053,0.058 -0.000,0.139 -0.000,0.227 L-0.000,9.762 C-0.000,9.850 0.053,9.932 0.138,9.973 C0.176,9.991 0.217,10.000 0.258,10.000 C0.309,10.000 0.360,9.986 0.405,9.958 L7.888,5.191 C7.958,5.146 8.000,5.073 8.000,4.995 C8.000,4.916 7.958,4.843 7.888,4.798 ZM0.516,9.308 L0.516,0.681 L7.287,4.995 L0.516,9.308 Z"/></svg></div>',
					prevArrow: '<div class="modern_prev_arrow"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="8px" height="10px"> <path fill-rule="evenodd"  fill="rgb(34, 34, 34)"d="M0.111,4.798 L7.595,0.031 C7.675,-0.019 7.777,-0.024 7.862,0.016 C7.947,0.058 8.000,0.139 8.000,0.227 L8.000,9.762 C8.000,9.850 7.947,9.932 7.862,9.973 C7.824,9.991 7.783,10.000 7.742,10.000 C7.690,10.000 7.639,9.986 7.595,9.958 L0.111,5.191 C0.041,5.146 -0.000,5.073 -0.000,4.995 C-0.000,4.916 0.042,4.843 0.111,4.798 ZM7.484,9.308 L7.484,0.681 L0.712,4.995 L7.484,9.308 Z"/></svg></div>',
				});
			});
		}

		/****** Testimonial Slider 4 *******/
		if ($(".modern_slider_style4").length != '') {
			$(".modern_slider_style4").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: arrows
				});
			});
		}

		/****** Testimonial Slider 5 *******/
		if ($(".modern_slider_style5").length != '') {
			$(".modern_slider_style5").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					centerMode: true,
					slidesToShow: 3,
					centerPadding: '10px',
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					loop: true,
					arrows: true,
					prevArrow: '<div class="modern_next_arrow"><svg xmlns="http://www.w3.org/2000/svg"xmlns:xlink="http://www.w3.org/1999/xlink"width="13px" height="26px"><path fill-rule="evenodd"  fill="rgb(184, 184, 184)"d="M13.000,0.000 L0.001,13.000 L13.000,25.999 L7.747,13.179 L13.000,0.000 Z"/></svg></div>',
					nextArrow: '<div class="modern_prev_arrow"><svg xmlns="http://www.w3.org/2000/svg"xmlns:xlink="http://www.w3.org/1999/xlink"width="13px" height="26px"><path fill-rule="evenodd"  fill="rgb(184, 184, 184)"d="M-0.000,25.999 L12.999,13.000 L-0.000,0.000 L5.252,12.820 L-0.000,25.999 Z"/></svg></div>',
					responsive: [{
						breakpoint: 992,
						settings: {
							arrows: true,
							centerMode: true,
							centerPadding: '10px',
							slidesToShow: 3
						}
					},
					{
						breakpoint: 768,
						settings: {
							arrows: true,
							centerMode: true,
							centerPadding: '10px',
							slidesToShow: 1
						}
					},
					{
						breakpoint: 480,
						settings: {
							arrows: true,
							centerMode: true,
							centerPadding: '10px',
							slidesToShow: 1
						}
					}

					]
				});
				$('.content_1').show();
				$('.modern_slider_style5 .slick_crousel').on('beforeChange', function (event, slick, currentSlide, nextSlide) {
					$('.slick_cls').hide();
					$('.content_' + (parseInt(nextSlide) + 1)).show();
				});
			});
		}

		/****** Testimonial Slider 6 *******/
		if ($(".modern_slider_style6").length != '') {
			$(".modern_slider_style6").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: arrows,
					nextArrow: '<div class="modern_next_arrow"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="22px" height="29px"> <path fill-rule="evenodd"  fill="#707070" d="M21.693,13.929 L1.113,0.117 C0.895,-0.029 0.612,-0.045 0.380,0.074 C0.146,0.193 -0.000,0.428 -0.000,0.685 L-0.000,28.310 C-0.000,28.567 0.146,28.802 0.380,28.922 C0.483,28.974 0.597,29.001 0.710,29.001 C0.851,29.001 0.991,28.959 1.113,28.878 L21.693,15.066 C21.886,14.937 22.000,14.725 22.000,14.497 C22.000,14.270 21.885,14.058 21.693,13.929 ZM1.419,26.995 L1.419,2.001 L20.040,14.498 L1.419,26.995 Z"/></svg></div>',
					prevArrow: '<div class="modern_prev_arrow"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="22px" height="29px"> <path fill-rule="evenodd"  fill="#707070"d="M0.307,13.929 L20.887,0.117 C21.105,-0.029 21.387,-0.045 21.620,0.074 C21.854,0.193 22.000,0.428 22.000,0.685 L22.000,28.310 C22.000,28.567 21.854,28.802 21.620,28.922 C21.517,28.974 21.403,29.001 21.290,29.001 C21.149,29.001 21.009,28.959 20.887,28.878 L0.307,15.066 C0.114,14.937 -0.000,14.725 -0.000,14.497 C-0.000,14.270 0.115,14.058 0.307,13.929 ZM20.581,26.995 L20.581,2.001 L1.959,14.498 L20.581,26.995 Z"/></svg></div>',
				});
			});
		}

		/****** Testimonial Slider 7 *******/
		if ($(".modern_slider_style7").length != '') {
			$(".modern_slider_style7").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: arrows,
					nextArrow: '<span class="modern_next_arrow"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></span>',
					prevArrow: '<span class="modern_prev_arrow"><i class="fa fa-long-arrow-left" aria-hidden="true"></i></span></i>'
				});
			});
		}

		/****** Testimonial Slider 8 *******/
		if ($(".modern_slider_style8").length != '') {
			$(".modern_slider_style8").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: arrows,
					nextArrow: '<span class="modern_next_arrow"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></span>',
					prevArrow: '<span class="modern_prev_arrow"><i class="fa fa-long-arrow-left" aria-hidden="true"></i></span></i>'
				});
			});
		}

		/****** Testimonial Slider 9 *******/
		if ($(".modern_slider_style9").length != '') {
			$(".modern_slider_style9").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					fade: true,
					arrows: arrows,
					nextArrow: '<div class="modern_next_arrow"><svg xmlns="http://www.w3.org/2000/svg"xmlns:xlink="http://www.w3.org/1999/xlink" width="13px" height="18px"> <path fill-rule="evenodd"  fill="rgb(53, 67, 89)"d="M12.819,8.646 L0.658,0.072 C0.529,-0.018 0.362,-0.028 0.224,0.046 C0.086,0.120 -0.000,0.266 -0.000,0.425 L-0.000,17.572 C-0.000,17.731 0.086,17.877 0.224,17.951 C0.285,17.984 0.353,18.000 0.419,18.000 C0.503,18.000 0.586,17.975 0.658,17.925 L12.819,9.351 C12.932,9.271 13.000,9.140 13.000,8.998 C13.000,8.857 12.932,8.726 12.819,8.646 ZM0.839,16.756 L0.839,1.242 L11.842,8.999 L0.839,16.756 Z"/></svg></div>',
					prevArrow: '<div class="modern_prev_arrow"><svg xmlns="http://www.w3.org/2000/svg"xmlns:xlink="http://www.w3.org/1999/xlink"width="13px" height="18px"><path fill-rule="evenodd"  fill="rgb(53, 67, 89)"d="M0.181,8.646 L12.342,0.072 C12.471,-0.018 12.638,-0.028 12.776,0.046 C12.914,0.120 13.000,0.266 13.000,0.425 L13.000,17.572 C13.000,17.731 12.914,17.877 12.776,17.951 C12.714,17.984 12.647,18.000 12.581,18.000 C12.497,18.000 12.414,17.975 12.342,17.925 L0.181,9.351 C0.067,9.271 -0.000,9.140 -0.000,8.998 C-0.000,8.857 0.068,8.726 0.181,8.646 ZM12.161,16.756 L12.161,1.242 L1.158,8.999 L12.161,16.756 Z"/></svg></div>',
				});
			});
		}

		/****** Testimonial Slider 10 *******/
		if ($(".modern_slider_style10").length != '') {
			$(".modern_slider_style10").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: arrows
				});
			});
		}

		/****** Testimonial Slider 11 *******/
		if ($(".modern_slider_style11").length != '') {
			$(".modern_slider_style11").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: arrows
				});
			});
		}

		/****** Testimonial Slider 12 *******/
		if ($(".modern_slider_style12").length != '') {
			$(".modern_slider_style12").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: arrows,
					nextArrow: '<span class="modern_next_arrow"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></span>',
					prevArrow: '<span class="modern_prev_arrow"><i class="fa fa-long-arrow-left" aria-hidden="true"></i></span></i>'
				});
			});
		}

		/****** Testimonial Slider 13 *******/
		if ($(".modern_slider_style13").length != '') {
			$(".modern_slider_style13").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					fade: true,
					arrows: arrows,
					nextArrow: '<span class="modern_next_arrow"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></span>',
					prevArrow: '<span class="modern_prev_arrow"><i class="fa fa-long-arrow-left" aria-hidden="true"></i></span></i>'
				});
			});
		}

		/****** Testimonial Slider 14 *******/
		if ($(".modern_slider_style14").length != '') {
			$(".modern_slider_style14").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: arrows,
					prevArrow: '<span class="modern_next_arrow"><i class="fa fa-caret-left" aria-hidden="true"></i></span>',
					nextArrow: '<span class="modern_prev_arrow"><i class="fa fa-caret-right" aria-hidden="true"></i></span></i>'
				});
			});
		}

		/****** Testimonial Slider 15 *******/
		if ($(".modern_slider_style15").length != '') {
			$(".modern_slider_style15").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					centerMode: true,
					centerPadding: '10px',
					slidesToShow: 3,
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: arrows,
					responsive: [{
						breakpoint: 992,
						settings: {
							arrows: true,
							centerMode: true,
							centerPadding: '10px',
							slidesToShow: 3
						}
					},
					{
						breakpoint: 767,
						settings: {
							arrows: true,
							centerMode: true,
							centerPadding: '10px',
							slidesToShow: 1
						}
					},
					{
						breakpoint: 480,
						settings: {
							arrows: true,
							centerMode: true,
							centerPadding: '10px',
							slidesToShow: 1
						}
					}

					]
				});
				$('.content_1').show();
				$('.modern_slider_style15 .slick_crousel').on('beforeChange', function (event, slick, currentSlide, nextSlide) {
					$('.slick_cls').hide();
					$('.content_' + (parseInt(nextSlide) + 1)).show();
				});
			});
		}

		/****** Testimonial Slider 16 *******/
		if ($(".modern_slider_style16").length != '') {
			$(".modern_slider_style16").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					fade: true,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: arrows,
					nextArrow: '<div class="modern_next_arrow"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="9px" height="18px"> <path fill-rule="evenodd"  fill="#e7e7e7" d="M-0.000,17.991 L8.991,9.000 L-0.000,0.009 L3.814,8.760 L-0.000,17.991 Z"/></svg></div>',
					prevArrow: '<div class="modern_prev_arrow"><svg xmlns="http://www.w3.org/2000/svg"xmlns:xlink="http://www.w3.org/1999/xlink" width="9px" height="18px"> <path fill-rule="evenodd"  fill="#e7e7e7"d="M9.000,17.991 L0.009,9.000 L9.000,0.009 L5.185,8.760 L9.000,17.991 Z"/></svg></div>',
				});
			});
		}

		/****** Testimonial Slider 17 *******/
		if ($(".modern_slider_style17").length != '') {
			$(".modern_slider_style17").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					fade: false,
					arrows: arrows,
					nextArrow: '<div class="modern_next_arrow"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="9px" height="18px"> <path fill-rule="evenodd"  fill="#fff" d="M-0.000,17.991 L8.991,9.000 L-0.000,0.009 L3.814,8.760 L-0.000,17.991 Z"/></svg></div>',
					prevArrow: '<div class="modern_prev_arrow"><svg xmlns="http://www.w3.org/2000/svg"xmlns:xlink="http://www.w3.org/1999/xlink" width="9px" height="18px"> <path fill-rule="evenodd"  fill="#fff"d="M9.000,17.991 L0.009,9.000 L9.000,0.009 L5.185,8.760 L9.000,17.991 Z"/></svg></div>',
				});
			});
		}

		/****** Testimonial Slider 18 *******/
		if ($(".modern_slider_style18").length != '') {
			$(".modern_slider_style18").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: arrows
				});
			});
		}

		/****** Testimonial Slider 19 *******/
		if ($(".modern_slider_style19").length != '') {
			$(".modern_slider_style19").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: arrows
				});
			});
		}

		/****** Testimonial Slider 20 *******/
		if ($(".modern_slider_style20").length != '') {
			$(".modern_slider_style20").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: arrows
				});
			});
		}

		/****** Testimonial Slider 21 *******/
		if ($(".modern_slider_style21").length != '') {
			$(".modern_slider_style21").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: arrows,
					responsive: [{
						breakpoint: 992,
						settings: {
							slidesToShow: 1
						}
					},
					{
						breakpoint: 767,
						settings: {
							slidesToShow: 1
						}
					},
					{
						breakpoint: 480,
						settings: {
							slidesToShow: 1
						}
					}

					]
				});
			});
		}

		/****** Testimonial Slider 22 *******/
		if ($(".modern_slider_style22").length != '') {
			$(".modern_slider_style22").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: arrows,
					prevArrow: '<div class="modern_next_arrow"><svg xmlns="http://www.w3.org/2000/svg"xmlns:xlink="http://www.w3.org/1999/xlink"width="19px" height="23px"><path fill-rule="evenodd"  stroke-width="1px" stroke="#707070" fill-opacity="0" fill="#707070" d="M16.500,2.500 L16.500,20.500 L2.500,11.500 L16.500,2.500 Z"/></svg></div>',
					nextArrow: '<div class="modern_prev_arrow"><svg xmlns="http://www.w3.org/2000/svg"xmlns:xlink="http://www.w3.org/1999/xlink"width="19px" height="23px"><path fill-rule="evenodd"  stroke-width="1px" stroke="#707070" fill-opacity="0" fill="#707070" d="M2.500,2.500 L2.500,20.500 L16.500,11.500 L2.500,2.500 Z"/></svg></div>',
				});
			});
		}

		/****** Testimonial Slider 23 *******/
		if ($(".modern_slider_style23").length != '') {
			$(".modern_slider_style23").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: arrows,
					prevArrow: '<div class="modern_next_arrow"><svg xmlns="http://www.w3.org/2000/svg"xmlns:xlink="http://www.w3.org/1999/xlink"width="13px" height="26px" viewBox="0 0 13 26"><path fill-rule="evenodd"  fill="rgb(43, 50, 178)"d="M13.000,0.001 L0.001,13.000 L13.000,25.998 L5.647,12.792 L13.000,0.001 Z"/></svg></div>',
					nextArrow: '<div class="modern_prev_arrow"><svg xmlns="http://www.w3.org/2000/svg"xmlns:xlink="http://www.w3.org/1999/xlink"width="13px" height="26px" viewBox="0 0 13 26"><path fill-rule="evenodd"  fill="rgb(43, 50, 178)"d="M-0.000,0.001 L12.999,13.000 L-0.000,25.998 L7.353,12.792 L-0.000,0.001 Z"/></svg></div>',
				});
			});
		}

		/****** Testimonial Slider 24 *******/
		if ($(".modern_slider_style24").length != '') {
			$(".modern_slider_style24").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: arrows
				});
			});
		}

		/****** Testimonial Slider 25 *******/
		if ($(".modern_slider_style25").length != '') {
			$(".modern_slider_style25").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: 3,
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: true,
					responsive: [
						{
							breakpoint: 1024,
							settings: {
								slidesToShow: 2,
								slidesToScroll: 1,
								infinite: true,
								dots: true,
								arrows: false
							}
						},
						{
							breakpoint: 600,
							settings: {
								slidesToShow: 1,
								slidesToScroll: 1,
								arrows: false
							}
						},
						{
							breakpoint: 480,
							settings: {
								slidesToShow: 1,
								slidesToScroll: 1,
								arrows: false
							}
						}
						// You can unslick at a given breakpoint now by adding:
						// settings: "unslick"
						// instead of a settings object
					]
				});
			});
		}

		/****** Testimonial Slider 26 *******/
		if ($(".modern_slider_style26").length != '') {
			$(".modern_slider_style26").each(function () {
				var testi_data = $(this).find(".testi_slider_data").val();
				testi_data = jQuery.parseJSON(testi_data);
				var auto = testi_data['autoplay'] == 'on' ? true : false;
				var dots = testi_data['dots'] == 'true' ? true : false;
				var arrows = testi_data['arrows'] == 'true' ? true : false;
				$(this).find(".slick_crousel").slick({
					rtl: rtl,
					slidesToShow: parseInt(testi_data['columns']),
					slidesToScroll: parseInt(testi_data['scrollto']),
					dots: dots,
					autoplay: auto,
					autoplaySpeed: parseInt(testi_data['speed']),
					infinite: true,
					arrows: arrows
				});
			});
		}

		/****** Countdown JS *******/
		if ($(".modern_countdown_wrapper").length != '') {
			let auto = $(this).find(".counter_date_time").data("autoupdate");
			if (auto != undefined && auto['in'] != "disable") {
				let autoTime = parseInt(auto['updateTime']);
				let date = $(".modern_countdown_wrapper").find(".counter_date_time").data("date");
				function initCountdown() {
					var currentDate = new Date();
					var $countdown = $('.ce-countdown');
					$countdown.countEverest({
						day: currentDate.getDate(),
						month: currentDate.getMonth() + 1,  // this is necessary because of the JavaScript standard. 0 = January and 11 = December.
						year: currentDate.getFullYear(),
						hour: auto['in'] == 'hour' ? currentDate.getHours() + autoTime : currentDate.getHours(),
						minute: auto['in'] == 'minute' ? currentDate.getMinutes() + autoTime : currentDate.getMinutes(),
						second: auto['in'] == 'second' ? currentDate.getSeconds() + autoTime : currentDate.getSeconds(),
						timeZone: Number(date['zone']),
						onComplete: function () {
							$countdown.countEverest('destroy');
							initCountdown();
						}
					});
				}
				initCountdown();
			} else {
				let date = $(".modern_countdown_wrapper").find(".counter_date_time").data("date");
				let time = $(".modern_countdown_wrapper").find(".counter_date_time").data("time");
				if (date.length != '') {
					let coun_time = time.split("/");
					$('.modern_countdown_wrapper').find('.ce-countdown').countEverest({
						// Set your target date here!
						day: date['day'],
						month: date['month'],
						year: date['year'],
						hour: coun_time[0],
						minute: coun_time[1],
						timeZone: Number(date['zone']),
						pluralLabels: true,
						singularLabels: true,
						onComplete: function () {
							$('.modern_countdown_wrapper').find('.ce-countdown').countEverest('destroy');
						}
					});
				} else {
					alert("Pleae enter proper date and time.");
				}
			}
		}

		//Blog Related Posts
		$('.modern_blog_related .modern_related_slider').slick({
			rtl: rtl,
			dots: false,
			infinite: true,
			speed: 400,
			slidesToShow: 2,
			slidesToScroll: 1,
			autoplay: false,
			arrows: true,
			responsive: [
				{
					breakpoint: 767,
					settings: {
						slidesToShow: 1,

					}
				}
			]
		});

		//Below js are exported from modern core plugin
		$(".modern_events .nav-link").on("click", function () {
			if (!$(this).hasClass('active')) {
				var cat_slug = $(this).attr("href");
				var numb = $(this).closest('#modern_event_tab').find(".modern_number_events").val();
				var btn_txt = $(this).closest('#modern_event_tab').find(".modern_number_events").attr("data-btn_text");
				jQuery.ajax({
					url: ajax_object.ajax_url,
					data: {
						action: 'modern_load_event_ajax',
						cat_slug: cat_slug,
						numb: numb,
						btn_txt: btn_txt
					},
					type: 'POST',
					success: function (response) {
						$(".tab-pane").html(response);
					}
				});
			}
		});

		//Blog Post Show All Post
		$(".modern_load_posts").on('click', function () {
			var $this = $(this);
			var getData = $this.attr("data-post-data");
			var data = getData.length != '' ? jQuery.parseJSON(getData) : '';

			$.ajax({
				data: {
					action: 'modern_show_all_posts',
					cat: data['cat'],
					columns: data['columns'],
					number: data['number'],
					order_by: data['order_by'],
					sorting: data['sorting'],
					icon_url: data['icon_url']
				},
				type: 'post',
				url: ajax_object.ajax_url,
				success: function (response) {
					//console.log(response);
					$this.closest('.row').append(response);
					$this.removeClass('modern_load_posts');
				}
			});
		});

		//Enable Popup
		if ($('.modern_gal_wrapper').length != '') {
			$('.modern_gal_wrapper .modern_gal_zoom').magnificPopup({
				delegate: 'a',
				type: 'image',
				mainClass: 'mfp-with-zoom',
				gallery: {
					enabled: true,
				},
			});
		}


		//Video Popup For Shaped Images Shortcode
		$(".modern_pop_video_btn").on('click', function () {
			var vid_url = $(this).next('input').val();
			$(this).parent(".modern_shaped_img ").next(".modern_shaped_popup_video").find("iframe").attr("src", vid_url);
			$(this).parent(".modern_shaped_img ").next(".modern_shaped_popup_video").modal();
		});

		$(".modern_shaped_popup_video").on('hidden.bs.modal', function (e) {
			$(".modern_shaped_popup_video iframe").attr("src", '#');
		});

		$("#play_inline_video").click(function (e) {
			$(this).parent(".usiv_overlay").hide();
		});


		//Video Popup For Call To Action Shortcode
		$(".modern_pop_call_to_btn").on('click', function () {
			var vid_url = $(this).next('input').val();
			$(this).parents(".modern_call_action_img").parent().next(".modern_callto_popup_video").find("iframe").attr("src", vid_url);
			$(this).parents(".modern_call_action_img").parent().next(".modern_callto_popup_video").modal();
		});

		//Video Popup For Training Video
		$(".modern_training_video_btn").on('click', function () {
			var vid_url = $(this).next('input').val();
			$(this).parents(".modern_tra_video_box ").find(".modern_shaped_popup_video").find("iframe").attr("src", vid_url);
			$(this).parents(".modern_tra_video_box ").find(".modern_shaped_popup_video").modal();
		});

		//Client Logo Sliders
		if ($(".modern_client_slider .slick_crousel").length != '') {
			$(".modern_client_slider .slick_crousel").each(function () {
				var data = $(this).parent().attr("data-additional").split(",");
				console.log(data);
				$(this).slick({
					rtl: rtl,
					slidesToShow: parseInt(data[0]),
					slidesToScroll: parseInt(data[1]),
					dots: data[2] == 1 ? true : false,
					arrows: data[3] == 1 ? true : false,
					autoplay: data[4] == 1 ? true : false,
					loop: true,
					autoplaySpeed: parseInt(data[5]),
					nextArrow: data[6] == 'style3' ? '<span class="modern_next_arrow"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></span>' : (data[6] == 'style4' ? '<span class="modern_next_arrow"><i class="fa fa-angle-right" aria-hidden="true"></i></span>' : (data[6] == 'style6' ? '<div class="modern_prev_arrow"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="31px" height="14px"> <path fill-rule="evenodd"  fill="rgb(212, 212, 212)"d="M30.714,6.331 L24.465,0.277 C24.083,-0.093 23.465,-0.093 23.084,0.277 C22.702,0.646 22.702,1.245 23.084,1.615 L27.666,6.054 L0.976,6.054 C0.437,6.054 0.000,6.477 0.000,7.000 C0.000,7.522 0.437,7.946 0.976,7.946 L27.666,7.946 L23.084,12.385 C22.703,12.754 22.703,13.353 23.084,13.723 C23.275,13.907 23.525,14.000 23.774,14.000 C24.024,14.000 24.274,13.907 24.465,13.723 L30.714,7.669 C31.095,7.299 31.095,6.700 30.714,6.331 Z"/></svg></div>' : '<span class="modern_clnt_next_arrow"><i class="fa fa-angle-right" aria-hidden="true"></i></span>')),
					prevArrow: data[6] == 'style3' ? '<span class="modern_prev_arrow"><i class="fa fa-long-arrow-left" aria-hidden="true"></i></span></i>' : (data[6] == 'style4' ? '<span class="modern_prev_arrow"><i class="fa fa-angle-left" aria-hidden="true"></i></span></i>' : (data[6] == 'style6' ? '<div class="modern_next_arrow"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"width="31px" height="14px"><path fill-rule="evenodd"  fill="rgb(212, 212, 212)"d="M0.286,6.331 L6.535,0.277 C6.917,-0.093 7.535,-0.093 7.916,0.277 C8.298,0.646 8.298,1.245 7.916,1.615 L3.334,6.054 L30.024,6.054 C30.563,6.054 31.000,6.477 31.000,7.000 C31.000,7.522 30.563,7.946 30.024,7.946 L3.334,7.946 L7.916,12.385 C8.297,12.754 8.297,13.353 7.916,13.723 C7.725,13.907 7.475,14.000 7.226,14.000 C6.976,14.000 6.726,13.907 6.535,13.723 L0.286,7.669 C-0.095,7.299 -0.095,6.700 0.286,6.331 Z"/></svg></div>' : '<span class="modern_clnt_prev_arrow"><i class="fa fa-angle-left" aria-hidden="true"></i></span></i>')),
					infinite: true,
					responsive: [
						{
							breakpoint: 992,
							settings: {
								slidesToShow: 4,
							}
						},
						{
							breakpoint: 767,
							settings: {
								slidesToShow: 3,
							}
						},
						{
							breakpoint: 480,
							settings: {
								slidesToShow: 1,
							}
						}
					]
				});
			});
		}

		//Initialization Counters
		if ($('.count_no').length != '') {
			$('.count_no').appear(function () {
				$('.count_no').countTo();
			});
		}

		//Add Right Border TO The Counter 2nd Style.
		if ($(".modern_counter_style1").length != '') {
			$(".modern_counter_style1 .counter_block").each(function (i) {
				if (i < ($(".modern_counter_style1 .counter_block").length) - 1)
					$(this).find('.counter_text').next('.ldcounter_border').addClass('modern_counter_divider');
			});
		}

		//Add Right Border TO The Counter 4th Style.
		if ($(".modern_counter_section3").length != '') {
			$(".modern_counter_section3 .counter_block").each(function (i) {
				if (i < ($(".modern_counter_section3 .counter_block").length) - 1)
					$(this).find('.counter_text').next('.ldcounter_border').addClass('modern_counter_divider');
			});
		}

		//Image Sliders
		if ($(".modern_img_slider").length != '') {
			$(".modern_img_slider .slick_crousel").each(function () {
				var data = $(this).parent().prev('input').attr("data-img_slider").split(","); console.log(data);
				$(this).slick({
					rtl: rtl,
					dots: false,
					infinite: false,
					slidesToShow: 1,
					slidesToScroll: 1,
					autoplay: data[1] == 'true' ? true : false,
					autoplaySpeed: parseInt(data[2]),
					arrows: data[0] == 'true' ? true : false,
					prevArrow: '<div class="modern_prev_arrow1"><svg xmlns="http://www.w3.org/2000/svg"xmlns:xlink="http://www.w3.org/1999/xlink"width="19px" height="23px"><path fill-rule="evenodd"  stroke-width="1px" stroke="rgb(112, 112, 112)" fill-opacity="0" fill="rgb(255, 255, 255)"d="M2.500,2.500 L2.500,20.500 L16.500,11.500 L2.500,2.500 Z"/></svg></div>',
					nextArrow: '<div class="modern_next_arrow1"><svg xmlns="http://www.w3.org/2000/svg"xmlns:xlink="http://www.w3.org/1999/xlink"width="19px" height="23px"><path fill-rule="evenodd"  stroke-width="1px" stroke="rgb(112, 112, 112)" fill-opacity="0" fill="rgb(255, 255, 255)"d="M16.500,2.500 L16.500,20.500 L2.500,11.500 L16.500,2.500 Z"/></svg></div>',
				});
			});
		}

		//Blog Slider
		if ($(".modern_post_slider").length != '') {
			var window_width = $(window).innerWidth();
			$(".modern_blog_slider").each(function () {
				var getData = $(this).attr("data-slider-data");
				var data = getData.length != '' ? jQuery.parseJSON(getData) : '';
				$(this).slick({
					rtl: rtl,
					dots: data['dots'] == 'off' ? false : true,
					infinite: true,
					speed: parseInt(data['speed']),
					slidesToShow: parseInt(data['columns']),
					slidesToScroll: parseInt(data['scrollto']),
					autoplay: data['autoplay'] == 'off' ? false : true,
					arrows: data['arrows'] == 'off' ? false : true,
					prevArrow: '<button class="slick-prev" aria-label="Previous" type="button">Previous</button>',
					nextArrow: '<button class="slick-next" aria-label="Next" type="button">Next</button>',
					responsive: [
						{
							breakpoint: 1024,
							settings: {
								slidesToShow: 3,
							}
						},

						{
							breakpoint: 992,
							settings: {
								slidesToShow: window_width < 992 && window_width > 768 ? 2 : 2,
								autoplay: false,
								arrows: false
							}
						},

						{
							breakpoint: 767,
							settings: {
								slidesToShow: 1,
								autoplay: false,
								arrows: false
							}
						}
					]
				});
			});
		}

		//Blog Banner Slider
		if ($(".modern_blog_banner").length != '') {
			var getData = $(".modern_blog_banner").attr("data-slider-data");
			var data = getData.length != '' ? jQuery.parseJSON(getData) : '';
			$('.modern_banner_slider .modern_blog_banner').slick({
				dots: false,
				rtl: rtl,
				infinite: true,
				speed: parseInt(data['speed']),
				slidesToShow: 1,
				slidesToScroll: 1,
				autoplay: data['autoplay'] == true ? true : false,
				arrows: true
			});
		}

		//Product Slider
		if ($(".modern_product_crousel").length != '') {
			$(".modern_product_crousel").each(function () {
				var getData = $(this).prev(".pro_slider_data").val();
				var data = getData.length != '' ? jQuery.parseJSON(getData) : '';
				$(this).slick({
					rtl: rtl,
					dots: data['dots'] == 'off' ? false : true,
					infinite: true,
					slidesToShow: parseInt(data['columns']),
					slidesToScroll: parseInt(data['scrollto']),
					autoplay: data['autoplay'] == 'off' ? false : true,
					arrows: data['arrows'] == 'true' ? true : false,
					responsive: [{
						breakpoint: 992,
						settings: {
							slidesToShow: 3
						}
					},
					{
						breakpoint: 767,
						settings: {
							slidesToShow: 2
						}
					},
					{
						breakpoint: 480,
						settings: {
							slidesToShow: 1
						}
					}

					]
				});
			});
		}

		$(".hs_stickybar_toggle").on('click', function () {
			$(".hs_stickybar_wrapper").toggleClass("modern_stiky_show_hide");
		});

		//button scroll
		$(".modern_scroll_down_to_section").click(function (event) {
			if (this.hash !== "") {
				event.preventDefault();

				var hash = this.hash;

				$('html, body').animate({
					scrollTop: $(hash).offset().top
				}, 800, function () {
					window.location.hash = hash;
				});
			}
		});

		//Single Page Website
		if ($('body').hasClass('page-template-modern-single-page')) {
			$('.modern_nav ul li a[href*="#"],.modern_menu ul li a[href*="#"]').click(function () {
				if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
					$('.modern-menu li').removeClass('current_page_item');
					$(this).parent().addClass('current_page_item');
					var target = $(this.hash);
					target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
					var sect_pos = target.offset().top - 95;
					if (target.length) {
						$('html, body').animate({
							scrollTop: sect_pos
						}, 1000);
						return false;
					}
				}
			});
		}
		// fixed header start
		if ($('.modern_transparent_header').length == '' && $('.header_style6').length == '' && $('.header_style8').length == '' && $("body").hasClass("modern_fixed_header")) {
			var h_ih = $('.modern_header').innerHeight();
			if ($('.modern_boxed_wrapper').length != 0) {
				$('.modern_boxed_wrapper').css('padding-top', h_ih);
			} else {
				$('body').css('padding-top', h_ih);
			}

		}
		// fixed header end
	});

	$(window).load(function () {

		//Porfolio Filter
		if ($(".modern_filter_menu").length != '') {

			var active = $(".modern_filter_menu ul").find(".active").attr("data-filter");
			$('.modern_grid_filter').isotope({
				itemSelector: '.id_filter_item',
				filter: active
			});

			$('.modern_filter_menu ul li').click(function () {
				var selector = $(this).attr('data-filter');
				$('.modern_grid_filter').isotope({
					filter: selector,
				});

				//changing active class with click event
				$('.modern_filter_menu ul li.active').removeClass('active');
				$(this).addClass('active');

			});
		}

	});

	//Modern Newsletter Widget Alert
	function modern_newsletter_alert(msg, msg_type) {
		$(".um_alert_wrapper").addClass('alert_open um_' + msg_type + '');
		$(".um_alert_wrapper .um_alert_inner").children("p").text(msg);
		setTimeout(function () {
			$(".um_alert_wrapper").removeClass('alert_open ' + msg_type + '');
		}, 5000);
	}

	//jQuery Validate Emails with Regex
	function modernValidateNewsletterEmail(Email) {
		var pattern = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/;
		return $.trim(Email).match(pattern) ? true : false;
	}

	// Load Event
	$(window).on('load', function () {

		$('body').addClass('site_loaded');

		//Isotop Initialization
		if ($('.modern_gal_wrapper').length != '' && $('.modern_gal_wrapper').attr("data-port_style") == "masonry") {
			$('.modern_gal_wrapper').isotope({
				itemSelector: '.element-item',
				percentPosition: true,
				masonry: {
					columnWidth: '.element-item'
				}
			});
		}

		//Heaidng Vertical Center Align
		if ($(".modern_vertical_center").length != '') {
			$(".modern_vertical_center").each(function () {
				var row_height = $(this).closest('.vc_row').outerHeight();
				$(this).css("height", row_height);
			});
		}

		//Manage height of second setiion in Call To Action
		if ($(".modern_call_action_section").length != '') {
			var width = $(window).width();
			if (width > 500) {
				setTimeout(function () {
					var height = $(".modern_call_action_section").outerHeight();
					$(".modern_action_style1 .modern_call_action_img").css("height", height);
				}, 5);
			}
		}

		//Manage height for process shortcode
		if ($(".modern_process_section").length != '') {
			setTimeout(function () {
				var height = $(".modern_process_section .modern_call_action").innerHeight();
				var window_width = $(window).innerWidth();
				if (window_width >= 990) {
					$(".modern_process_section .modern_process_content").css("height", height);
				}
			}, 10);
			$(".modern_process_content .modern_process_box").last().addClass('border_none');
		}

		//Manage Mega Menu columns
		if ($('.modern-mega-menu-ul').length != '') {
			const count = $(".modern-mega-menu-ul li.widget").length;
			if (count <= 4) {
				let col = count == 2 ? 'col-lg-6' : (count == 3 ? 'col-lg-4' : (count == 4 ? 'col-lg-3' : ''));
				$('.modern-mega-menu-ul').find('li.widget').each(function () {
					$(this).addClass(col);
				});
			} else {
				$('.modern-mega-menu-ul').find('li.widget').each(function () {
					$(this).addClass('col-lg-3');
				});
			}
		}

	});

	// Scroll Event
	$(window).on('scroll', function () {
		if ($("body").hasClass("modern_fixed_header")) {
			var ht_ih = $('.modern_header_top').length != '' ? $('.modern_header_top').innerHeight() : 50;
			var scroll = $(window).scrollTop();
			if (scroll >= ht_ih) {
				$("body").addClass("sticky_header_class");
			} else {
				$("body").removeClass("sticky_header_class");
			}
		}

		//Single Page Website
		if ($('body').hasClass('page-template-modern-single-page')) {
			var windscroll = $(window).scrollTop();
			var target = '.modern-menu li';
			$('.modern_single_layout').each(function (i) {
				if ($(this).position().top <= windscroll + 100) {
					$(target).removeClass('current_page_item');
					$(target).eq(i).addClass('current_page_item');
				}
			});
		}
		//Go to top
		if (
			$(this).scrollTop() > 100) {
			$('.modern_gotop').addClass('goback');
		} else {
			$('.modern_gotop').removeClass('goback');
		}

	});
	$(".modern_gotop").on("click", function () {
		$("html, body").animate({
			scrollTop: 0
		}, 600);
		return false
	});
	// Resize Event
	$(window).resize(function () {
		if ($("body").hasClass("modern_fixed_header")) {
			var h_ih = $('.modern_header').innerHeight();
			var width = $(window).width();
			if (!$('.modern_header').hasClass('modern_transparent_header') && !$('.modern_header').hasClass('modern_toggle_header') && !$('.modern_header').hasClass('header_style6') && !$('.modern_header').hasClass('header_style8')) {
				if (width < 480) {
					$('body').css('padding-top', h_ih);
				}
			}
			if (width < 765) {
				$(".modern_action_style1 .modern_call_action_img").css("height", 'auto');
			}
		}
	});
	$('.learn-filter-mobile').click(function () {
		console.log('Hi');
	});
	$('.modern_pagetitle_breadcrumb ul li').addClass('li-class-course');
	$('.tutor-courses-wrap').addClass('container');
	$('.learn-press-breadcrumb').addClass('container');
	$('.learn-press-courses-header').append('<div class="learn-filter-mobile"></div>');
	$('.banner_iner').append('<a href="#popmake-3639" class="btn_2 btn_right">Получить каталог курсов</a>');
	$('.post-type-archive-lp_course .modern_pagetitle_breadcrumb ul').append('<li class="li-catalog-course">Каталог</li>');
	$(".filter-h6").click(function () {
		$('.courses-filter').toggleClass('mobile-filter-show');
	});
	$('.table-col[attr=""]').addClass('container');
	$(document).ready(function () {
		$(".content").slice(0, 3).show();
		$("#loadMore").on("click", function (e) {
			e.preventDefault();
			$(".content:hidden").slice(0, 4).slideDown();
			if ($(".content:hidden").length == 0) {
				$("#loadMore").text("").addClass("noContent");
			}
		});

		$('.learn-press-courses li').each(function (index) {
			index++;
			$('.table-col'[2]).addClass('col-table' + index);

		})
		var $items = $('#list .item');
		var $arItems = $.makeArray($items);
		$arItems.sort(function (a, b) {
			return $(a).data("sort") - $(b).data("sort")
		});
		$($arItems).appendTo("#list");
	});


	var list = $(".wrapper-boxes .box");
	var numToShow = 3; //сколько показывать элементов
	var button = $(".btn-more-b");
	var numInList = list.length;
	list.hide();
	if (numInList > numToShow) {
		button.show();
	}
	list.slice(0, numToShow).show();
	button.click(function () {
		var showing = list.filter(':visible').length;
		list.slice(showing - 1, showing + numToShow).fadeIn();
		var nowShowing = list.filter(':visible').length;
		if (nowShowing >= numInList) {
			button.hide();
		}
	});

	if ($('h3.section-title').text() == ' ') {
		$('.course-nav-tab-curriculum').css({ 'display': 'none' });
	} else {
		$('.course-nav-tab-curriculum').css({ 'display': 'block' });
	}
	$(window).resize(function () {
		var width = $(window).width();
		if (width < 992) {
			$('.modern_logo').addClass('<i class="fa fa-filter"></i>');
			return;
		}

	})
	$('.cource-program .vc_column-inner').on('click', function () {
		$(this).toggleClass('active');
		$('.cource-program h4:before').toggleClass('arrow--active');
	});

	$('h2.vc_custom_heading').wrap('<div></div>');
	$('.title h2').wrap('<div></div>');
	$('h6').wrap('<div></div>');
	$('h4').wrap('<div></div>');
	$('.course-title').wrap('<div></div>');
	$('h3').wrap('<div></div>');
	$('h5').wrap('<div></div>');

	$('#second_part').on('click', function () {
		$('#hone2').css('display', 'block');
		$(this).css('display', 'none');
	});



	$('.second-part__close').on('click', function () {
		$('#hone2').css('display', 'none');
		$('#second_part').css('display', 'block');
	});

	$('.course-filter__title').on('click', function () {
		$(this).find('img').toggleClass('trnsform');
		$(this).next('.course-filter__content').toggleClass('course-filter__show');
	});

	$('.slider-custom').slick({
		infinite: true,
		slidesToShow: 1,
		slidesToScroll: 1,
		dots: true,
		fade: true,
		autoplay: true,
		autoplaySpeed: 10000,
	});


	$(".list").append(function () {
		return $(this).children().sort(function (a, b) {
			return $(a).attr("data-order") - $(b).attr("data-order");
		});


	})
})(jQuery);

(function ($) {
	const scrollSection = $("#scrollSection");
	let isMouseDown = false;
	let startX, scrollLeft;

	scrollSection.mousedown(function (e) {
		isMouseDown = true;
		startX = e.pageX - scrollSection.offset().left;
		scrollLeft = scrollSection.scrollLeft();
	});

	$(document).mouseup(function () {
		isMouseDown = false;
	});

	scrollSection.mousemove(function (e) {
		if (!isMouseDown) return;
		e.preventDefault();
		const x = e.pageX - scrollSection.offset().left;
		const walk = (x - startX) * 3; // adjust scroll speed
		scrollSection.scrollLeft(scrollLeft - walk);
	});
})(jQuery);

(function ($) {
	const sortSelect = $('#sort');

	sortSelect.on('change', function () {
		const selectedValue = sortSelect.val();
		const order = 'asc';
		const termIds = decodeURIComponent(new URLSearchParams(window.location.search).get("term_id"));
		const date = decodeURIComponent(new URLSearchParams(window.location.search).get("date"));
		const format = decodeURIComponent(new URLSearchParams(window.location.search).get("format"));
		const location = decodeURIComponent(new URLSearchParams(window.location.search).get("location"));
		const paged = decodeURIComponent(new URLSearchParams(window.location.search).get("paged"));


		if (selectedValue === 'default') {
			selectedValue = '';
		}
		const request = {
			order_by: selectedValue,
			order: order,
		};

		if (termIds !== 'null') {
			request.term_id = termIds;
		}
		if (date !== 'null') {
			request.date = date;
		}
		if (format !== 'null') {
			request.format = format;
		}
		if (location !== 'null') {
			request.location = location;
		}
		if (paged !== 'null') {
			request.paged = paged;
		}

		if (typeof lpArchiveRequestCourse === 'function') {
			lpArchiveRequestCourse(request, function () {
				if (typeof btnToggleWithFilterParams === 'function') {
					btnToggleWithFilterParams($btnReset);
				}
			});
		}
	});
})(jQuery);



(function ($) {
	// Скрываем все содержимое табов по умолчанию
	$(".tabcontent").hide();

	// Обработчик клика на кнопках табов
	$(".tablinks").click(function () {
		var tabId = $(this).data("tab");

		// Скрываем все табы
		$(".tabcontent").hide();

		// Удаляем класс "active" со всех кнопок табов
		$(".tablinks").removeClass("active");

		// Отображаем выбранный таб
		$("#" + tabId).show();

		// Добавляем класс "active" к выбранной кнопке таба
		$(this).addClass("active");
	});

	// Показываем первый таб по умолчанию
	$(".tablinks:first").trigger("click");
})(jQuery);

(function ($) {

	$('.related-post__slide .blogfree-plugin').slick({
		infinite: true,
		slidesToShow: 3,
		slidesToScroll: 1,
		responsive: [
			{
				breakpoint: 1400,
				settings: {
					slidesToShow: 2,
					slidesToScroll: 2,
					infinite: true,
					arrows: false
				}
			},
			{
				breakpoint: 600,
				settings: {
					slidesToShow: 1,
					slidesToScroll: 1,
					arrows: false
				}
			},
			{
				breakpoint: 480,
				settings: {
					slidesToShow: 1,
					slidesToScroll: 1,
					arrows: false
				}
			}
			// You can unslick at a given breakpoint now by adding:
			// settings: "unslick"
			// instead of a settings object
		]
	});




})(jQuery);

(function ($) {
	// Выбираем блок course-ringle-info
	var $courseInfo = $('.course-ringle-info');

	// Проверяем, если все его дочерние div не содержат текстового содержимого
	if ($courseInfo.find('div').text().trim().length === 0) {
		// Если все дочерние div пусты, скрываем блок course-ringle-info
		$courseInfo.hide();
	}
})(jQuery);


function validateDataForm($thisForm) {
	var $errsBlock = $thisForm.find('.error-message');
	var name = $thisForm.find("input[name='name']").val();
	var phone = $thisForm.find("input[name='phone']").val();
	var email = $thisForm.find("input[name='email']").val();

	$errsBlock.text('');
	var isValid = true;
	if (name === '') {
		$thisForm.find('#name-error').text('Пожалуйста, введите ваше имя.');
		isValid = false;
	}


	if (phone === '') {
		$thisForm.find('#phone-error').text('Пожалуйста, введите номер телефона.');
		isValid = false;
	}


	if (email === '') {
		$thisForm.find('#email-error').text('Пожалуйста, введите адрес электронной почты.');
		isValid = false;
	} else {
		var emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
		if (!emailPattern.test(email)) {
			$thisForm.find('#email-error').text('Пожалуйста, введите корректный адрес электронной почты.');
			isValid = false;
		}
	}
	return isValid;
}

jQuery(document).ready(function ($) {
	let isDragging = false;
	let startX, scrollLeft;

	$('.category-block').on('mousedown', function (e) {
		isDragging = true;
		startX = e.pageX - $(this).offset().left;
		scrollLeft = $(this).scrollLeft();
	});

	$(document).on('mouseup', function () {
		isDragging = false;
	});

	$(document).on('mouseleave', function () {
		isDragging = false;
	});

	$('.category-block').on('mousemove', function (e) {
		if (!isDragging) return;
		e.preventDefault();
		const x = e.pageX - $(this).offset().left;
		const walk = (x - startX) * 2;
		$(this).scrollLeft(scrollLeft - walk);
	});
});


jQuery(document).ready(function ($) {
	$('.category-block__inner').on('mousedown', 'p', function () {
		$(this).find('a').addClass('grabbing');
	});

	$(document).on('mouseup', function () {
		$('.category-block__inner p a').removeClass('grabbing');
	});
});

jQuery(document).ready(function ($) {
	$('.scroll-container').on('mousedown', function () {
		$(this).find('.block').addClass('grabbing');
	});

	$(document).on('mouseup', function () {
		$('.scroll-container .block').removeClass('grabbing');
	});
});

jQuery(document).ready(function ($) {
	function sendToServer() {
		var paragraphText = document.getElementById('text-title').textContent;

		var xhr = new XMLHttpRequest();
		xhr.open('POST', 'process.php', true);
		xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		xhr.onreadystatechange = function () {
			if (xhr.readyState === 4 && xhr.status === 200) {
				// Обработка ответа от сервера
				console.log(xhr.responseText);
			}
		};

		xhr.send('paragraphText=' + paragraphText);
	}

});


jQuery(document).ready(function ($) {

	function adjustTextareaHeight(textarea) {
		textarea.style.transition = 'none';
		textarea.style.height = '0px';
		// textarea.removeAttribute('rows');
		textarea.style.height = (textarea.scrollHeight) + "px";
	}



	$(document).on('shown.bs.modal', '.modal', function () {
		$(this).find(".course-pretitle textarea").each(function () {
			adjustTextareaHeight(this);
		});
	});


});

jQuery(document).ready(function ($) {
	// Начальное состояние кнопки
	$('.btn-register').prop('disabled', true);

	$('input[type="radio"]').change(function () {
		if ($(this).is(':checked')) {
			$('.btn-register').prop('disabled', false); // Если радиокнопка выбрана, активируем кнопку
		} else {
			$('.btn-register').prop('disabled', true); // Если радиокнопка не выбрана, деактивируем кнопку
		}
	});
});


jQuery(document).ready(function ($) {
	$('.row-slide__container').slick({
		dots: false,
		infinite: true,
		speed: 3000,
		autoplay: true,
		autoplaySpeed: 2000,
		arrows: true,
		slidesToShow: 2,
		slidesToScroll: 1,
		responsive: [
			{
				breakpoint: 1024,
				settings: {
					slidesToShow: 2,
					slidesToScroll: 2,
					infinite: true,
					dots: false,
					arrows: false,
				}
			},
			{
				breakpoint: 600,
				settings: {
					slidesToShow: 1,
					slidesToScroll: 1,
					arrows: false,
				}
			},
			{
				breakpoint: 480,
				settings: {
					slidesToShow: 1,
					slidesToScroll: 1,
					arrows: false,
				}
			}
			// You can unslick at a given breakpoint now by adding:
			// settings: "unslick"
			// instead of a settings object
		]
	});
});


jQuery(document).ready(function ($) {
	$(document).on('change', 'input[type=radio][name=radio_country]', function () {
		$('[id^=select-]').hide();
		const targetId = $(this).data('target');
		$('#' + targetId).css('display', 'flex');
	});
});



jQuery(document).ready(function ($) {
	$('.home .blogfree-plugin').slick({
		dots: false,
		infinite: true,
		speed: 3000,
		autoplay: true,
		autoplaySpeed: 2000,
		arrows: true,
		slidesToShow: 3,
		slidesToScroll: 1,
		responsive: [
			{
				breakpoint: 1024,
				settings: {
					slidesToShow: 2,
					slidesToScroll: 2,
					infinite: true,
					dots: false,
					arrows: false,
				}
			},
			{
				breakpoint: 600,
				settings: {
					slidesToShow: 1,
					slidesToScroll: 1,
					arrows: false,
				}
			},
			{
				breakpoint: 480,
				settings: {
					slidesToShow: 1,
					slidesToScroll: 1,
					arrows: false,
				}
			}
			// You can unslick at a given breakpoint now by adding:
		]
	});
});
wp.hooks.addAction('lp-js-get-courses', 'hcaptcha-for-ajax', function (e) {

    setTimeout(function(){
        if (hcaptcha !== undefined) {
            const capthas = document.querySelectorAll('.h-captcha');
            for (const item of capthas) {
                const sitekey = item.getAttribute('data-sitekey');
                hcaptcha.render(item, { sitekey: sitekey });
            }
        }

		const telInputs = document.querySelectorAll('input[type="tel"]');

		if (telInputs.length) {
			telInputs.forEach(telInput => {
				const intl = window.intlTelInput(telInput, {
					initialCountry: "ru",
					nationalMode: true,
					utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
				});

				if (intl.getSelectedCountryData().dialCode) {
					intl.setNumber('+' + intl.getSelectedCountryData().dialCode)
				}
			})
		}
    }, 100);
});


jQuery(document).ready(function ($) {
    var $h1 = $("h1:contains('Архивы:')");

    var newHtml = '<h1><span>Каталог</span></h1>';

    $h1.replaceWith(newHtml);
});

jQuery(document).ready(function ($) {
    $('.post-type-archive-modern_testimonial').addClass('page-id-76213');
});

window.addEventListener('load', () => {
	const telInputs = document.querySelectorAll('input[type="tel"]');

	if (telInputs.length) {
		telInputs.forEach(telInput => {
			const intl = window.intlTelInput(telInput, {
				initialCountry: "ru",
				nationalMode: true,
				utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
			});

			if (intl.getSelectedCountryData().dialCode) {
				intl.setNumber('+' + intl.getSelectedCountryData().dialCode)
			}
		})
	}
})
