/* EDITREIA — JavaScript do site público.
   Derivado do main.js do template Renova, reduzido aos módulos utilizados. */
(function ($) {
  "use strict";

  /* Preloader + animações ------------------------------------------------- */
  $(window).on("load", function () {
    $("#preloader").fadeOut(200);
    if (window.AOS) {
      AOS.init({ duration: 800, once: true, offset: 60, disable: window.matchMedia("(prefers-reduced-motion: reduce)").matches });
    }
  });

  /* Menu mobile (clona o menu principal, como no template) ----------------- */
  if ($(".tgmenu__wrap li.menu-item-has-children ul").length) {
    $(".tgmenu__wrap .navigation li.menu-item-has-children").append('<div class="dropdown-btn"><span class="plus-line"></span></div>');
  }
  if ($(".tgmobile__menu").length) {
    var mobileMenuContent = $(".tgmenu__wrap .tgmenu__main-menu").html();
    $(".tgmobile__menu .tgmobile__menu-outer").append(mobileMenuContent);
    $(".tgmobile__menu li.menu-item-has-children .dropdown-btn").on("click", function () {
      $(this).toggleClass("open").prev("ul").slideToggle(300);
    });
    var openMenu = function () { $("body").addClass("mobile-menu-visible"); $(".mobile-nav-toggler").attr("aria-expanded", "true"); };
    var closeMenu = function () { $("body").removeClass("mobile-menu-visible"); $(".mobile-nav-toggler").attr("aria-expanded", "false"); };
    $(".mobile-nav-toggler").on("click", openMenu).on("keydown", function (e) { if (e.key === "Enter" || e.key === " ") { e.preventDefault(); openMenu(); } });
    $(".tgmobile__menu-backdrop, .tgmobile__menu .close-btn").on("click", closeMenu);
    $(document).on("keydown", function (e) { if (e.key === "Escape") { closeMenu(); } });
  }

  /* Menu fixo + botão voltar ao topo -------------------------------------- */
  $(window).on("scroll", function () {
    var scrolled = $(window).scrollTop() >= 245;
    $("#sticky-header").toggleClass("sticky-menu", scrolled);
    $(".scroll-to-target").toggleClass("open", scrolled);
    $("#header-fixed-height").toggleClass("active-height", scrolled);
  });
  $(".scroll-to-target").on("click", function () {
    $("html, body").animate({ scrollTop: 0 }, 300);
  });

  /* Carrosséis (Swiper) ---------------------------------------------------- */
  if (window.Swiper) {
    if (document.querySelector(".ed-projects-swiper")) {
      new Swiper(".ed-projects-swiper", {
        slidesPerView: 1, spaceBetween: 24, loop: false, watchOverflow: true,
        navigation: { nextEl: ".project-button-next", prevEl: ".project-button-prev" },
        breakpoints: { 768: { slidesPerView: 2 }, 1200: { slidesPerView: 3 } }
      });
    }
  }

  /* Lightbox da galeria (Magnific Popup) ----------------------------------- */
  if ($.fn.magnificPopup) {
    $(".js-gallery").each(function () {
      $(this).magnificPopup({
        delegate: "a.popup-image",
        type: "image",
        gallery: { enabled: true, tCounter: "%curr% de %total%" },
        image: { titleSrc: "title", tError: "Não foi possível carregar a imagem." },
        tClose: "Fechar (Esc)", tLoading: "A carregar…",
        mainClass: "mfp-fade"
      });
    });
  }

  /* Formulários: validação no browser + evitar envios repetidos ------------ */
  $("form.js-validate").each(function () {
    var form = this;
    form.setAttribute("novalidate", "novalidate");
    $(form).on("submit", function (e) {
      if (!form.checkValidity()) {
        e.preventDefault();
        $(form).find(":invalid").each(function () {
          $(this).addClass("is-invalid");
          var fb = $(this).siblings(".invalid-feedback.js-client");
          if (!fb.length) {
            $(this).after('<div class="invalid-feedback js-client">' + (this.validationMessage || "Campo inválido.") + "</div>");
          }
        });
        $(form).find(":invalid").first().trigger("focus");
        return;
      }
      $(form).find("[type=submit]").prop("disabled", true).addClass("is-loading")
        .find(".js-label").text("A enviar…");
    });
    $(form).on("input change", ".is-invalid", function () {
      if (this.checkValidity()) {
        $(this).removeClass("is-invalid").siblings(".invalid-feedback.js-client").remove();
      }
    });
  });
})(jQuery);
