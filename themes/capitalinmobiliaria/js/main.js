document.addEventListener("DOMContentLoaded", () => {
  if (typeof AOS !== "undefined") {
    AOS.init();
  }
});


/*Prueba*/

document.addEventListener('DOMContentLoaded', () => {
  const boxes = document.querySelectorAll('.box');
  let activeIndex = 0; // Índice de la tarjeta activa por defecto

  // Inicializa el estado de las tarjetas
  initializeBoxes();

  window.addEventListener('scroll', () => {
    let newActiveIndex = activeIndex; // Inicializamos el nuevo índice activo

    // Verifica todas las tarjetas
    boxes.forEach((box, index) => {
      const boxTop = box.getBoundingClientRect().top;
      const boxBottom = boxTop + box.offsetHeight;

      // Verifica si la tarjeta está visible dentro de la ventana
      if (boxTop < window.innerHeight / 2 && boxBottom > window.innerHeight / 2) {
        newActiveIndex = index - 1;
      }
    });

    // Si el índice activo ha cambiado, actualiza el estado de las tarjetas
    if (newActiveIndex !== activeIndex) {
      setActiveCard(newActiveIndex);
    }
  });

  function initializeBoxes() {
    // Configura la primera tarjeta como activa al cargar
    setActiveCard(0);
  }

  function setActiveCard(index) {
    // Restablece estilos para todas las tarjetas
    boxes.forEach((box, i) => {
      if (i === index) {
        box.classList.add('active'); // Estilo para la tarjeta activa
        box.classList.remove('inactive'); // Asegúrate de quitar clases inactivas
      } else {
        box.classList.remove('active'); // Quita la clase activa
        box.classList.add('inactive'); // Estilo para tarjetas no activas
      }
    });

    // Actualiza el índice activo
    activeIndex = index;
  }
});




/* efecto opacidad link y opacidad*/
document.addEventListener('DOMContentLoaded', () => {
  (() => {
    // Seleccionar todos los enlaces con la clase personalizada
    const links = document.querySelectorAll('.custom-link-nav');

    links.forEach(link => {
      link.addEventListener('mouseenter', () => {
        links.forEach(otherLink => {
          if (otherLink !== link) {
            otherLink.classList.add('dimmed'); // Añadir la clase "dimmed" al enlace
          }
        });
      });

      link.addEventListener('mouseleave', () => {
        links.forEach(otherLink => {
          otherLink.classList.remove('dimmed'); // Quitar la clase "dimmed"
        });
      });
    });
  })();
});

/*select personalizado oficial*/
document.addEventListener("DOMContentLoaded", () => {
  const selectContainers = document.querySelectorAll(".unique-select-container");

  selectContainers.forEach((container) => {
    const trigger = container.querySelector(".unique-select-trigger");
    const options = container.querySelectorAll(".unique-select-option");
    const menu = container.querySelector(".unique-select-options");
    const hiddenInput = container.querySelector("input[type='hidden']");
    const display = trigger.querySelector(".unique-select-display");

    // Abre o cierra el menú al hacer clic en el botón
    trigger.addEventListener("click", () => {
      menu.classList.toggle("hidden");
    });

    // Manejar selección de opciones
    options.forEach((option) => {
      option.addEventListener("click", () => {
        const value = option.getAttribute("data-value");
        const text = option.innerText;

        // Eliminar la clase "selected" de todas las opciones
        options.forEach(opt => opt.classList.remove("selected"));

        // Agregar la clase "selected" a la opción seleccionada
        option.classList.add("selected");

        // Actualiza el texto mostrado y el valor oculto
        display.innerText = text;
        hiddenInput.value = value;

        // Cierra el menú
        menu.classList.add("hidden");
      });
    });

    // Cierra el menú al hacer clic fuera del contenedor
    document.addEventListener("click", (event) => {
      if (!container.contains(event.target)) {
        menu.classList.add("hidden");
      }
    });
  });
});


/*select personalizado*/
(function () {
  var x, i, j, l, ll, selElmnt, a, b, c;
  /* Look for any elements with the class "custom-select": */
  x = document.getElementsByClassName("custom-select-oficial");
  l = x.length;
  for (i = 0; i < l; i++) {
    selElmnt = x[i].getElementsByTagName("select")[0];
    ll = selElmnt.length;
    /* For each element, create a new DIV that will act as the selected item: */
    a = document.createElement("DIV");
    a.setAttribute("class", "select-selected");
    a.innerHTML = selElmnt.options[selElmnt.selectedIndex].innerHTML;
    x[i].appendChild(a);
    /* For each element, create a new DIV that will contain the option list: */
    b = document.createElement("DIV");
    b.setAttribute("class", "select-items select-hide");
    for (j = 1; j < ll; j++) {
      /* For each option in the original select element,
      create a new DIV that will act as an option item: */
      c = document.createElement("DIV");
      c.innerHTML = selElmnt.options[j].innerHTML;
      c.addEventListener("click", function (e) {
        /* When an item is clicked, update the original select box,
        and the selected item: */
        var y, i, k, s, h, sl, yl;
        s = this.parentNode.parentNode.getElementsByTagName("select")[0];
        sl = s.length;
        h = this.parentNode.previousSibling;
        for (i = 0; i < sl; i++) {
          if (s.options[i].innerHTML == this.innerHTML) {
            s.selectedIndex = i;
            h.innerHTML = this.innerHTML;
            y = this.parentNode.getElementsByClassName("same-as-selected");
            yl = y.length;
            for (k = 0; k < yl; k++) {
              y[k].removeAttribute("class");
            }
            this.setAttribute("class", "same-as-selected");
            break;
          }
        }
        h.click();
      });
      b.appendChild(c);
    }
    x[i].appendChild(b);
    a.addEventListener("click", function (e) {
      /* When the select box is clicked, close any other select boxes,
      and open/close the current select box: */
      e.stopPropagation();
      closeAllSelect(this);
      this.nextSibling.classList.toggle("select-hide");
      this.classList.toggle("select-arrow-active");
    });
  }

  function closeAllSelect(elmnt) {
    /* A function that will close all select boxes in the document,
    except the current select box: */
    var x, y, i, xl, yl, arrNo = [];
    x = document.getElementsByClassName("select-items");
    y = document.getElementsByClassName("select-selected");
    xl = x.length;
    yl = y.length;
    for (i = 0; i < yl; i++) {
      if (elmnt == y[i]) {
        arrNo.push(i)
      } else {
        y[i].classList.remove("select-arrow-active");
      }
    }
    for (i = 0; i < xl; i++) {
      if (arrNo.indexOf(i)) {
        x[i].classList.add("select-hide");
      }
    }
  }

  /* If the user clicks anywhere outside the select box,
  then close all select boxes: */
  document.addEventListener("click", closeAllSelect);
})();



/* galeria de imahenes*/
(() => {
  /*
  let images = [
    "https://images.unsplash.com/photo-1496440543089-3d0eb669f6f6?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=788&q=80",
    "https://images.unsplash.com/photo-1619961310056-1f5c8df685d8?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=750&q=80",
    "https://images.unsplash.com/photo-1503001831666-8f3cf3a24544?ixid=rb-1.2.1&auto=format&fit=crop&w=750&q=80",
    "https://images.unsplash.com/photo-1526306063970-d5498ad00f1c?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=750&q=80",
    "https://images.unsplash.com/photo-1552694477-2a18dd7d4de0?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=750&q=80",
    "https://images.unsplash.com/photo-1619961310056-1f5c8df685d8?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=750&q=80",
    "https://images.unsplash.com/photo-1503001831666-8f3cf3a24544?ixid=rb-1.2.1&auto=format&fit=crop&w=750&q=80",
    "https://images.unsplash.com/photo-1526306063970-d5498ad00f1c?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=750&q=80",
    "https://images.unsplash.com/photo-1552694477-2a18dd7d4de0?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=750&q=80",
    "https://images.unsplash.com/photo-1552694477-2a18dd7d4de0?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=750&q=80",
    // Agrega más imágenes si es necesario
  ];*/
  const _imgInput = document.getElementById('slider-images-json');
  let images = [];

  try {
    images = JSON.parse(_imgInput?.value || '[]');
  } catch (e) {
    images = [];
  }

 
    function imageSlider(parent, images) {
   
      let currentImage = 0;

      let slider = {
        parent: parent,
        images: parent.querySelector(".images"),
        thumbnails: parent.querySelector(".thumbnails"),
        backBtn: parent.querySelector(".back-btn .custom-prev"),
        nextBtn: parent.querySelector(".next-btn .custom-next"),
        imageIndex: parent.querySelector(".image-index"),  // Nuevo elemento para el numeral
      };

      // Insertar imágenes grandes
      slider.images.innerHTML = images.map(image => `<img src="${image}" />`).join("");
      let imageNodes = slider.images.querySelectorAll("img");
      imageNodes[currentImage].classList.add("active");

      // Insertar miniaturas
      slider.thumbnails.innerHTML = images.map(image => `<img src="${image}" />`).join("");
      let thumbnailNodes = slider.thumbnails.querySelectorAll("img");
      thumbnailNodes[currentImage].classList.add("active");

      // Función para actualizar el numeral
      function updateImageIndex() {
        slider.imageIndex.textContent = `${currentImage + 1}/${images.length}`;
      }

      // Actualizar el numeral al inicio
      updateImageIndex();

      // Desplazar miniaturas
      function scrollToThumbnail(index) {
        const activeThumbnail = thumbnailNodes[index];
        const thumbnailContainer = slider.thumbnails;

        const containerRightEdge = thumbnailContainer.scrollLeft + thumbnailContainer.offsetWidth;
        const thumbnailRightEdge = activeThumbnail.offsetLeft + activeThumbnail.offsetWidth;

        if (thumbnailRightEdge > containerRightEdge) {
          thumbnailContainer.scrollTo({
            left: thumbnailRightEdge - thumbnailContainer.offsetWidth,
            behavior: "smooth",
          });
        } else if (activeThumbnail.offsetLeft < thumbnailContainer.scrollLeft) {
          thumbnailContainer.scrollTo({
            left: activeThumbnail.offsetLeft,
            behavior: "smooth",
          });
        }
      }

      // Clic en miniaturas
      thumbnailNodes.forEach((thumbnail, i) => {
        thumbnail.addEventListener("click", () => {
          imageNodes[currentImage].classList.remove("active");
          slider.thumbnails.querySelector("img.active").classList.remove("active");
          currentImage = i;
          imageNodes[currentImage].classList.add("active");
          thumbnail.classList.add("active");

          scrollToThumbnail(currentImage);
          updateImageIndex();  // Actualizar numeral
        });
      });

      // Botón "Atrás"
      slider.backBtn.addEventListener("click", () => {
        imageNodes[currentImage].classList.remove("active");
        currentImage = (currentImage - 1 + images.length) % images.length;
        imageNodes[currentImage].classList.add("active");
        slider.thumbnails.querySelector("img.active").classList.remove("active");
        thumbnailNodes[currentImage].classList.add("active");

        scrollToThumbnail(currentImage);
        updateImageIndex();  // Actualizar numeral
      });

      // Botón "Siguiente"
      slider.nextBtn.addEventListener("click", () => {
        imageNodes[currentImage].classList.remove("active");
        currentImage = (currentImage + 1) % images.length;
        imageNodes[currentImage].classList.add("active");
        slider.thumbnails.querySelector("img.active").classList.remove("active");
        thumbnailNodes[currentImage].classList.add("active");

        scrollToThumbnail(currentImage);
        updateImageIndex();  // Actualizar numeral
      });
    }
  if(document.querySelector(".image-slider")){
    document.addEventListener("DOMContentLoaded", () => {
      imageSlider(document.querySelector(".image-slider"), images);
    });
  }
})();





//accordion responsive
function toggleSubmenu(event) {
  event.preventDefault();

  // Obtener el botón clickeado
  const button = event.currentTarget;

  // Seleccionar el submenú (siguiente hermano) y el icono (dentro del botón)
  const submenu = button.nextElementSibling; // El siguiente elemento es el submenú
  const iconRotate = button.querySelector(".icon-rotate"); // Icono en el botón

  // Alternar clases para mostrar/ocultar el submenú y rotar el icono
  submenu.classList.toggle("hidden");
  iconRotate.classList.toggle("rotate-90");
}


//modal

(() => {
  function toggleModal(modalId, action) {
    const modal = document.getElementById(modalId);
    if (modal) {
      if (action === "open") {
        modal.classList.remove("hidden");
        modal.style.display = "flex";
      } else if (action === "close") {
        modal.classList.add("hidden");
        modal.style.display = "none";
      }
    }
  }

  function initializeModal() {
    document.querySelectorAll(".open-modal").forEach(button => {
      button.addEventListener("click", () => {
        const modalId = button.getAttribute("data-modal");
        toggleModal(modalId, "open");
      });
    });

    document.querySelectorAll(".close-modal").forEach(button => {
      button.addEventListener("click", () => {
        const modalId = button.getAttribute("data-modal");
        toggleModal(modalId, "close");
      });
    });

    window.addEventListener("click", (e) => {
      document.querySelectorAll(".modal").forEach(modal => {
        if (e.target === modal) {
          modal.classList.add("hidden");
          modal.style.display = "none";
        }
      });
    });
  }

  document.addEventListener("DOMContentLoaded", initializeModal);
})();

//segundo modal en responsive
(() => {
  // Función para manejar la apertura y cierre de modales
  function toggleSecondaryModal(modalId, action) {
    const modal = document.getElementById(modalId);
    const generalModal = document.querySelector(".general-modal"); // Modal general
    const body = document.body; // El body de la página

    if (modal) {
      if (action === "open") {
        // Mostrar el modal secundario
        modal.classList.remove("hidden");
        modal.style.display = "flex";

        // Desactivar el scroll de la página
        body.style.overflow = "hidden";

        // Desactivar o ocultar el modal general
        if (generalModal) {
          generalModal.classList.add("hidden");
          generalModal.style.display = "none";
        }
      } else if (action === "close") {
        // Cerrar el modal secundario
        modal.classList.add("hidden");
        modal.style.display = "none";

        // Activar el scroll de la página
        body.style.overflow = "auto";

        // Rehabilitar el modal general
        if (generalModal) {
          generalModal.classList.remove("hidden");
          generalModal.style.display = "flex";
        }
      }
    }
  }

  // Inicialización de los modales secundarios
  function initializeSecondaryModal() {
    document.querySelectorAll(".open-secondary-modal").forEach(button => {
      button.addEventListener("click", () => {
        const modalId = button.getAttribute("data-modal");
        toggleSecondaryModal(modalId, "open");
      });
    });

    document.querySelectorAll(".close-secondary-modal").forEach(button => {
      button.addEventListener("click", () => {
        const modalId = button.getAttribute("data-modal");
        toggleSecondaryModal(modalId, "close");
      });
    });

    // Cerrar el modal secundario cuando se haga clic fuera de él
    window.addEventListener("click", (e) => {
      document.querySelectorAll(".secondary-modal").forEach(modal => {
        if (e.target === modal) {
          modal.classList.add("hidden");
          modal.style.display = "none";

          // Activar el scroll de la página
          const body = document.body;
          body.style.overflow = "auto";

          // Rehabilitar el modal general
          const generalModal = document.querySelector(".general-modal");
          if (generalModal) {
            generalModal.classList.remove("hidden");
            generalModal.style.display = "flex";
          }
        }
      });
    });
  }

  // Llamar a la función de inicialización cuando el DOM esté cargado
  document.addEventListener("DOMContentLoaded", initializeSecondaryModal);
})();





//menu responsive
function initResponsiveMenu() {
  const btnMenu = document.getElementById("btn_menu");
  const menuResponsive = document.getElementById("menu-responsive");

  if (btnMenu && menuResponsive) {
    btnMenu.addEventListener("change", function () {
      if (btnMenu.checked) {
        showMenu(menuResponsive);
      } else {
        hideMenu(menuResponsive);
      }
    });
  }
}

function showMenu(menu) {
  menu.classList.remove("translate-x-full");
  menu.classList.add("translate-x-0");
  document.body.classList.add("overflow-hidden");
}

function hideMenu(menu) {
  menu.classList.remove("translate-x-0");
  menu.classList.add("translate-x-full");
  document.body.classList.remove("overflow-hidden");
}

// Inicializar el menú responsive
initResponsiveMenu();
//Fin menu responsive

//animacion card propiedades destacadas
function applyHoverAnimation(cardSelector, linkSelector, className) {
  const cards = document.querySelectorAll(cardSelector);

  cards.forEach((card) => {
    const link = card.querySelector(linkSelector);

    if (link) {
      // Función para aplicar el movimiento hacia arriba al hacer hover sobre la etiqueta <a>
      link.addEventListener('mouseenter', () => {
        card.classList.add(className);
      });

      // Función para remover el movimiento al salir del hover
      link.addEventListener('mouseleave', () => {
        card.classList.remove(className);
      });
    }
  });
}

// Ejemplo de uso para múltiples tarjetas
applyHoverAnimation('.cardpropiedades', 'a', 'crecer');





//animacion boton bluehouse
document.querySelectorAll('.btn-bluehouse').forEach((button) => {
  button.addEventListener('mouseenter', () => {
    button.classList.remove('hover-inactive');
    button.classList.add('hover-active');
  });

  button.addEventListener('mouseleave', () => {
    button.classList.remove('hover-active');
    button.classList.add('hover-inactive');
  });
});


//function accordion
function initializeFAQs() {
  const faqsTitles = document.querySelectorAll(".faq .head");

  faqsTitles.forEach((faq) => {
    faq.addEventListener("click", () => {
      // Asegúrate de que faq.parentNode sea el contenedor correcto
      faq.parentNode.classList.toggle("active");

      const faqContent = faq.nextElementSibling;

      if (faqContent) {  // Asegúrate de que faqContent exista
        if (faq.parentNode.classList.contains("active")) {
          faqContent.style.height = (faqContent.scrollHeight + 0) + "px";
        } else {
          faqContent.style.height = "0px";
        }
      }
    });
  });
}
initializeFAQs()

// Función para cambiar el fondo del header al hacer scroll
function changeHeaderOnScroll(headerId) {
  const header = document.getElementById(headerId);

  if (header) {
    const svgs = header.querySelectorAll("svg"); // Selecciona todos los SVGs dentro del header
    const isHomePage = window.location.pathname === "/"; // Verifica si estás en la página de inicio
    const burgerBars = document.querySelectorAll('.burger-bar');

    if (!isHomePage) {
      // Si no estás en la página de inicio, aseguramos que el header no sea transparente.
      header.classList.add("bg-white", "shadow-md", "text-black");
      header.classList.remove("bg-transparent", "shadow-none", "text-white");
      burgerBars.forEach(bar => {
        bar.style.backgroundColor = 'black'; // Ejemplo de cambio
      });

      // Restaurar stroke de los SVGs
      svgs.forEach((svg) => {
        svg.querySelectorAll("path").forEach((path) => {
          path.setAttribute("stroke", "black"); // Cambiar a blanco

        });
      });
      return; // Salimos para evitar que se agreguen transiciones y eventos innecesarios
    }

    window.addEventListener("scroll", () => {
      if (window.scrollY > 92) {
        // Cambiar estilos del header al hacer scroll
        header.classList.add("bg-white", "shadow-md", "text-black", "transition-all", "duration-300");
        header.classList.remove("bg-transparent", "shadow-none", "text-white");
        burgerBars.forEach(bar => {
          bar.style.backgroundColor = 'black'; // Ejemplo de cambio
        });
        // Cambiar stroke de los SVGs
        svgs.forEach((svg) => {
          svg.querySelectorAll("path").forEach((path) => {
            path.setAttribute("stroke", "black"); // Cambiar a negro
          });
        });

      } else {
        // Restaurar estilos del header cuando no hay scroll
        header.classList.add("bg-transparent", "shadow-none", "text-white", "transition-all", "duration-300");
        header.classList.remove("bg-white", "shadow-md", "text-black");
        burgerBars.forEach(bar => {
          bar.style.backgroundColor = 'white'; // Ejemplo de cambio
        });
        // Restaurar stroke de los SVGs
        svgs.forEach((svg) => {
          svg.querySelectorAll("path").forEach((path) => {
            path.setAttribute("stroke", "white"); // Cambiar a blanco

          });
        });



      }
    });
  }
}


function initCarousels() {
  // Carrusel Home Banner
  const homeBanner = document.querySelector('.bannerSwiper');
  if (homeBanner) {
    new Swiper('.bannerSwiper', {
      slidesPerView: 1,
      spaceBetween: 0,
      loop: false,
      autoplay: {
        delay: 6000,
        disableOnInteraction: false,
      },
      pagination: {
        el: '.swiper-pagination',
        clickable: true,
      },
      navigation: {
        nextEl: '.custom-next',
        prevEl: '.custom-prev',
        disabledClass: 'swiper-button-disabled',
      },
      effect: 'slide',
      centeredSlides: false,
    });
  }
  // Carrusel Propiedades destacadas
  const homePropiedadesDestacadas = document.querySelector('.propiedadesDestacadasSwiper');
  if (homePropiedadesDestacadas) {
    new Swiper('.propiedadesDestacadasSwiper', {
      loop: false,


      pagination: {
        el: '.swiper-pagination-home-destacadas',
        clickable: true,
      },
      navigation: {
        nextEl: '.custom-next-home-propiedades',
        prevEl: '.custom-prev-home-propiedades',
        disabledClass: 'swiper-button-disabled',
      },
      effect: 'slide',
      centeredSlides: false,
      breakpoints: {
        0: {
          slidesPerView: 1,
          spaceBetween: 10,
        },
        450: {
          slidesPerView: 1,
          spaceBetween: 10,
          allowTouchMove: true,
        },
        768: {
          slidesPerView: 2,
          spaceBetween: 20,
          allowTouchMove: false,
        },
        1024: {
          slidesPerView: 3,
          spaceBetween: 20,
          allowTouchMove: false,

        },
        1536: {
          slidesPerView: 4,
          spaceBetween: 40,
          allowTouchMove: false,
        },
      },
    });
  }

  const imagenesDestacadasSubcarrusel = document.querySelector('.imagenCarousel');
  if (imagenesDestacadasSubcarrusel) {
    new Swiper('.imagenCarousel', {
      slidesPerView: 1,
      loop: false,
      speed: 900,
      autoplay: {
        delay: 4000,
        disableOnInteraction: false,
      },
      pagination: {
        el: '.swiper-pagination',
        clickable: true,
      },
      navigation: {
        nextEl: '.custom-next-home-imagenes-subcarruseles',
        prevEl: '.custom-prev-home-imagenes-subcarruseles',
        disabledClass: 'swiper-button-disabled-subcarrusel',
      },
    });
  }

  // Carrusel home nosotros
  const homeNosotros = document.querySelector('.homeNosotrosSwiper');
  if (homeNosotros) {
    new Swiper('.homeNosotrosSwiper', {
      slidesPerView: 1,
      spaceBetween: 0,
      loop: true,
      speed: 800,
      autoplay: {
        delay: 6000,
        disableOnInteraction: false,
      },
      pagination: {
        el: '.swiper-pagination-home-nosotrosDesktop',
        clickable: true,
      },
      navigation: {
        nextEl: '.custom-next-home-nosotros-Desktop',
        prevEl: '.custom-prev-home-nosotros-Desktop',
        disabledClass: 'swiper-button-disabled',
      },

      effect: 'fade',
      fadeEffect: {
        crossFade: true, // Cambia gradualmente entre los slides.
      },
    });
  }

  // Carrusel home nosotros
  const homeNosotrosMovil = document.querySelector('.homeNosotrosSwiperMovil');
  if (homeNosotrosMovil) {
    new Swiper('.homeNosotrosSwiperMovil', {
      slidesPerView: 1,
      spaceBetween: 10,
      loop: true,
      speed: 800,
      autoplay: {
        delay: 6000,
        disableOnInteraction: false,
      },
      pagination: {
        el: '.swiper-pagination-home-nosotros',
        clickable: true,
      },
      navigation: {
        nextEl: '.custom-next-home-nosotros',
        prevEl: '.custom-prev-home-nosotros',
        disabledClass: 'swiper-button-disabled',
      },


    });
  }

  // nosotros socios carrusel
  const NosotrosSocios = document.querySelector('.nosotrosSociosSwiper');
  if (NosotrosSocios) {
    new Swiper('.nosotrosSociosSwiper', {
      slidesPerView: 1,
      spaceBetween: 0,
      loop: false,
      autoplay: {
        delay: 6000,
        disableOnInteraction: false,
      },
      pagination: {
        el: '.swiper-pagination-nosotros-socios',
        clickable: true,
      },

    });
  }

  const carruselVerticalComprar = document.querySelector('.swiper-container-vertical-custom');

  if (carruselVerticalComprar) {
    // Inicializamos Swiper
    swiper = new Swiper('.swiper-container-vertical-custom', {
      direction: 'vertical', // Carrusel vertical
      loop: false, // No infinito
      slidesPerView: 4, // Mostrar 3 slides a la vez
      spaceBetween: 20, // Espacio entre slides
      mousewheel: {
        enabled: true, // Habilitar el mousewheel
        releaseOnEdges: true, // Permite liberar el scroll en los bordes
      },

      speed: 1200, // Establece la velocidad de la transición (en milisegundos)

      on: {
        slideChange: function () {
          // Cambiar la clase "focused" al slide activo
          this.slides.forEach(slide => slide.classList.remove('swiper-slide-focused'));
          const activeSlide = this.slides[this.activeIndex];
          activeSlide.classList.add('swiper-slide-focused');
        },
        init: function () {
          // Al inicializar Swiper, agregamos la clase de foco al primer slide
          this.slides[0].classList.add('swiper-slide-focused');
        },


      }
    });



  }






}

function initTabs() {
  const tabs = document.querySelectorAll('[data-tab-target]');
  const tabContents = document.querySelectorAll('[data-tab-content]');

  if (tabs.length === 0 || tabContents.length === 0) return;

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      const target = document.querySelector(tab.dataset.tabTarget);
      if (!target) return;

      // Quitar la clase "active" de todos los contenidos y pestañas
      tabContents.forEach(tabContent => {
        tabContent.classList.remove('active');
      });
      tabs.forEach(tab => {
        tab.classList.remove('active');
      });

      // Añadir la clase "active" al contenido y pestaña seleccionados
      tab.classList.add('active');
      target.classList.add('active');
    });
  });
}

//select checkbox
function initializeCustomSelect() {
  const selectTitle = document.querySelector(".select-title");
  const selectOptions = document.querySelector(".select-options");

  // Mostrar/ocultar las opciones y rotar la flecha al hacer clic en el título
  if(selectTitle){
    selectTitle.addEventListener("click", () => {
      selectOptions.classList.toggle("hidden");
      selectTitle.classList.toggle("open"); // Añadimos la clase "open" al título
    });
   }


  // Cerrar opciones si se hace clic fuera del contenedor
  document.addEventListener("click", (e) => {
    if (!e.target.closest(".custom-select")) {
      selectOptions.classList.add("hidden");
      selectTitle.classList.remove("open"); // Quitar la clase "open" si se hace clic fuera
    }
  });
}
document.querySelectorAll(".custom-select").forEach(menu => {
  initializeCustomSelect(menu);
});
function initializeCustomSelectContainer() {
  const selectTitle = document.querySelector(".select-title2");
  const selectOptions = document.querySelector(".select-options2");

  // Mostrar/ocultar las opciones y rotar la flecha al hacer clic en el título
  if(selectTitle){
    selectTitle.addEventListener("click", () => {
      selectOptions.classList.toggle("hidden");
      selectTitle.classList.toggle("open2"); // Añadimos la clase "open" al título
    });
  }
  // Cerrar opciones si se hace clic fuera del contenedor
     document.addEventListener("click", (e) => {
      if (!e.target.closest(".custom-select2")) {
        selectOptions.classList.add("hidden");
        selectTitle.classList.remove("open2"); // Quitar la clase "open" si se hace clic fuera
      }
    });

 
}
document.querySelectorAll(".custom-select").forEach(menu => {
  initializeCustomSelectContainer(menu);
});
//selesct 3 propeidades
function initializeCustomSelectContainer3() {
  const selectTitle = document.querySelector(".select-title3");
  const selectOptions = document.querySelector(".select-options3");

  // Mostrar/ocultar las opciones y rotar la flecha al hacer clic en el título
  if(selectTitle){
    selectTitle.addEventListener("click", () => {
      selectOptions.classList.toggle("hidden");
      selectTitle.classList.toggle("open3"); // Añadimos la clase "open" al título
    });
  }

    document.addEventListener("click", (e) => {
      if (!e.target.closest(".custom-select3")) {
        selectOptions.classList.add("hidden");
        selectTitle.classList.remove("open3"); // Quitar la clase "open" si se hace clic fuera
      }
    });
  
}
document.querySelectorAll(".custom-select").forEach(menu => {
  initializeCustomSelectContainer3(menu);
});

//menu desplegable nav
document.addEventListener('DOMContentLoaded', () => {
  // Función para gestionar la visibilidad del submenú
  function setupDropdownMenu() {
    const menuItems = document.querySelectorAll('.menu-item'); // Selecciona todos los items de menú

    menuItems.forEach(menuItem => {
      const submenu = menuItem.querySelector('.submenu'); // Obtiene el submenú del item
      let timeout;

      // Mostrar el submenú cuando el mouse entra en el menú principal
      menuItem.addEventListener('mouseenter', () => {
        clearTimeout(timeout); // Cancelar cualquier ocultamiento pendiente
        submenu.classList.add('visible'); // Mostrar el submenú
      });

      // Ocultar el submenú con retraso al salir del menú principal
      menuItem.addEventListener('mouseleave', () => {
        timeout = setTimeout(() => {
          submenu.classList.remove('visible'); // Ocultar el submenú
        }, 200); // Retraso de 300ms
      });

      // Ocultar el submenú inmediatamente al salir del propio submenú
      submenu.addEventListener('mouseleave', () => {
        clearTimeout(timeout); // Cancelar cualquier apertura pendiente
        submenu.classList.remove('visible'); // Ocultar inmediatamente
      });
    });
  }

  // Llamar a la función para configurar el menú desplegable
  setupDropdownMenu();
});



// Función principal para ejecutar las funciones según el contenido de la página
document.addEventListener('DOMContentLoaded', () => {
  // Cambia el fondo del header si existe
  changeHeaderOnScroll('header');
  initCarousels()
  initTabs()



  // filtro dormitorio
  initializeCustomSelectContainer();
  initializeCustomSelectContainer3();



});

document.addEventListener('DOMContentLoaded', function () {
  if (window.InmoTheme && InmoTheme.colorPrincipal) {
    const c = InmoTheme.colorPrincipal;
    document.documentElement.style.setProperty('--color-principal', c);
    // Si aún quieres forzar el atributo fill vía JS:
    document.querySelectorAll('.color-fill-principal').forEach(el => el.setAttribute('fill', c));
    document.querySelectorAll('.color-stop-principal').forEach(el => el.setAttribute('stop-color', c));
  }
});




