!(function (b) {
  "use strict";
  function d() {
    h < g[a].length
      ? ((l.textContent += g[a][h]), h++, setTimeout(d, j))
      : setTimeout(e, m);
  }
  function e() {
    0 < h
      ? ((l.textContent = g[a].substring(0, h - 1)), h--, setTimeout(e, k))
      : ((a = (a + 1) % g.length), setTimeout(d, j));
  }
  b(window).scroll(function () {
    300 < b(this).scrollTop()
      ? b(".sticky-top").addClass("shadow").css("top", "0px")
      : b(".sticky-top").removeClass("shadow").css("top", "-100px");
  }),
    b(window).scroll(function () {
      100 < b(this).scrollTop()
        ? b(".back-to-top").fadeIn()
        : b(".back-to-top").fadeOut();
    }),
    b(".back-to-top").click(function (a) {
      a.preventDefault(), b("html, body").animate({ scrollTop: 0 }, "300");
    }),
    b(".school_carousel_01").owlCarousel({
        loop: true,
        margin: 20,
        nav: false,
        dots: false,
        autoplay: true,
        autoplayTimeout: 2000,
        rtl:true,
        // autoplayHoverPause: true, 
        navText: [
          '<i class="bi bi-chevron-left"></i>',
          '<i class="bi bi-chevron-right"></i>',
        ],			
        responsive: {
            0: { items: 2 },
            600: { items: 3 },
            1024: { items: 6 }
        }
    }),
    b(".school_carousel_02").owlCarousel({
        loop: true,
        margin: 20,
        nav: false,
        dots: false,
        autoplay: true,
        autoplayTimeout: 2000,
        autoplayHoverPause: true, 
        navText: [
          '<i class="bi bi-chevron-left"></i>',
          '<i class="bi bi-chevron-right"></i>',
        ],			
        responsive: {
            0: { items: 2 },
            600: { items: 3 },
            1024: { items: 6 }
        }
    }),
    b(".exhibition_carousel").owlCarousel({
        loop: true,
        margin: 20,
        nav: true,
        dots: false,
        autoplay: true,
        autoplayTimeout: 2000,
        navText: [
          "<img src='images/icons/left_white.png' alt='Previous'>",
          "<img src='images/icons/right_white.png' alt='Next'>"
        ],			
        responsive: {
            0: { items: 1 },
            600: { items: 2 },
            1024: { items: 4 }
        }
    }),
    b(".banner_carousel").owlCarousel({
        loop: true,
        margin: 10,
        nav: false,
        dots: false,
        autoplay: true,
        autoplayTimeout: 2000,
        center: true,
        navText: [
          "<img src='images/icons/left_white.png' alt='Previous'>",
          "<img src='images/icons/right_white.png' alt='Next'>"
        ],			
        responsive: {
            0: { items: 3 },
            769: { items: 4 },
        }
    }),
    b(".why_choose").owlCarousel({
        loop: true,
        margin: 20,
        nav: false,
        dots: true,
        autoplayTimeout: 2000,
        navText: [
          "<img src='images/icons/left_white.png' alt='Previous'>",
          "<img src='images/icons/right_white.png' alt='Next'>"
        ],			
        responsive: {
            0: { items: 1,
                  autoplay: true
             },
            600: { items: 2,
                  autoplay: true },
            1024: { items: 4,
                  autoplay: false
             }
        }
    }),
    
    $("a.nav-link").on("click", function (a) {
      a.preventDefault(),
        (a = $(this).attr("href")),
        $("a.nav-link").removeClass("active"),
        $(this).addClass("active"),
        $("html, body").animate({ scrollTop: $(a).offset().top - 80 }, 5);
    }),
    $(".nav-link a").on("click", function (a) {
      a.preventDefault(),
        (a = $(this).attr("href")),
        $(".nav-link a").removeClass("active"),
        $(this).addClass("active"),
        $("html, body").animate({ scrollTop: $(a).offset().top - 80 }, 5);
    }),
    $("a.c_btn").on("click", function (a) {
      a.preventDefault(),
        (a = $(this).attr("href")),
        $(".a.c_btn").removeClass("active"),
        $(this).addClass("active"),
        $("html, body").animate({ scrollTop: $(a).offset().top - 80 }, 5);
    });
  var f = window.location.href;
  b('.navbar-nav a[href="' + f + '"]').addClass("active"),
    b("[data-bgimg]").each(function () {
      b(this).css("background-image", "url(" + b(this).data("bgimg") + ")");
    });
  const g = ["Create", "Change", "Transform"];
  let a = 0,
    h = 0;
  const j = 100,
    k = 50,
    m = 2e3,
    l = document.getElementById("typing");
  document.addEventListener("DOMContentLoaded", () => setTimeout(d, 500)),
    document.addEventListener("DOMContentLoaded", function () {
      const a = document.querySelectorAll(".nav-item.nav-link"),
        b = document.querySelectorAll("section");
      window.addEventListener("scroll", function () {
        let c = window.scrollY + 300;
        b.forEach((b) => {
          b.offsetTop <= c &&
            b.offsetTop + b.offsetHeight > c &&
            a.forEach((a) => {
              a.classList.remove("active"),
                `#${b.id}` === a.getAttribute("href") &&
                  a.classList.add("active");
            });
        });
      });
    });    
    const owl = $(".school_carousel_01");
    owl.on("mouseenter", () => owl.trigger("stop.owl.autoplay"));
    owl.on("mouseleave", () => owl.trigger("play.owl.autoplay", [2000]));
    const owl_02 = $(".school_carousel_02");
    owl_02.on("mouseenter", () => owl_02.trigger("stop.owl.autoplay"));
    owl_02.on("mouseleave", () => owl_02.trigger("play.owl.autoplay", [2000]));
})(jQuery);
