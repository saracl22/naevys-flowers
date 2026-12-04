"use strict";

const CONFIG = {
  whatsapp: "",
  whatsappSaludo: "¡Hola! Quiero hacer un pedido en Naevy's Flowers.",
  contacto: {
    telefono: "+00 000 000 0000",
    correo: "correo@ejemplo.com",
    ciudad: "Tu ciudad",
  },
  redes: {
    instagram: "#",
    facebook: "#",
    whatsapp: "#",
  },
  marca: "Naevy's Flowers",
};

const $ = (sel, ctx = document) => ctx.querySelector(sel);
const $$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));

function construirWhatsApp(mensaje) {
  const numero = (CONFIG.whatsapp || "").replace(/\D/g, "");
  const texto = encodeURIComponent(mensaje);
  const base = `https://wa.me/${numero}`;
  return `${base}?text=${texto}`;
}

function abrirWhatsApp(mensaje) {
  const url = construirWhatsApp(mensaje);
  window.open(url, "_blank", "noopener");
  return url;
}

function iniciarMenu() {
  const toggle = $(".nav-toggle");
  const nav = $("#nav-menu");
  if (!toggle || !nav) return;

  const cerrar = () => {
    nav.classList.remove("is-open");
    toggle.setAttribute("aria-expanded", "false");
    toggle.setAttribute("aria-label", "Abrir menú de navegación");
  };
  const abrir = () => {
    nav.classList.add("is-open");
    toggle.setAttribute("aria-expanded", "true");
    toggle.setAttribute("aria-label", "Cerrar menú de navegación");
  };

  toggle.addEventListener("click", () => {
    if (nav.classList.contains("is-open")) cerrar(); else abrir();
  });

  $$(".nav-link, .nav-cta", nav).forEach((a) => a.addEventListener("click", cerrar));

  document.addEventListener("keydown", (e) => { if (e.key === "Escape") cerrar(); });

  document.addEventListener("click", (e) => {
    if (!nav.classList.contains("is-open")) return;
    if (nav.contains(e.target) || toggle.contains(e.target)) return;
    cerrar();
  });

  window.addEventListener("resize", () => { if (window.innerWidth > 820) cerrar(); });
}

function iniciarNavegacionInicio() {
  $$('a[href="#inicio"]').forEach((a) => {
    a.addEventListener("click", (e) => {
      e.preventDefault();
      history.replaceState(null, "", "#inicio");
      document.documentElement.scrollTop = 0;
      document.body.scrollTop = 0;
    });
  });
}

function iniciarFiltros() {
  const botones = $$(".filter-btn");
  const tarjetas = $$(".product-card");
  if (!botones.length || !tarjetas.length) return;

  botones.forEach((btn) => {
    btn.addEventListener("click", () => {
      const filtro = btn.dataset.filter;
      botones.forEach((b) => b.classList.toggle("is-active", b === btn));
      tarjetas.forEach((card) => {
        const visible = filtro === "todos" || card.dataset.category === filtro;
        card.hidden = !visible;
      });
    });
  });
}

let ultimoFoco = null;

function abrirModal(titulo, contenidoHTML) {
  const modal = $("#modal");
  if (!modal) return;
  ultimoFoco = document.activeElement;

  $("#modal-title", modal).textContent = titulo;
  $(".modal-body", modal).innerHTML = contenidoHTML;

  modal.hidden = false;
  document.body.classList.add("modal-open");
  const cerrarBtn = $(".modal-close", modal);
  if (cerrarBtn) cerrarBtn.focus();
}

function cerrarModal() {
  const modal = $("#modal");
  if (!modal || modal.hidden) return;
  modal.hidden = true;
  $(".modal-body", modal).innerHTML = "";
  document.body.classList.remove("modal-open");
  if (ultimoFoco && typeof ultimoFoco.focus === "function") ultimoFoco.focus();
}

function iniciarModal() {
  const modal = $("#modal");
  if (!modal) return;

  modal.addEventListener("click", (e) => { if (e.target.closest("[data-modal-close]")) cerrarModal(); });

  document.addEventListener("keydown", (e) => { if (e.key === "Escape" && !modal.hidden) cerrarModal(); });

  $$(".gallery-item").forEach((item) => {
    item.addEventListener("click", () => {
      const full = item.dataset.full;
      const img = $("img", item);
      const alt = img ? img.alt : "Fotografía ampliada";
      abrirModal(alt, `<img src="${full}" alt="${alt}" />`);
    });
  });
}

function verDetalles(card) {
  const nombre = card.dataset.name || "Producto";
  const img = card.dataset.img || "";
  const alt = nombre;
  const desc = $(".product-desc", card)?.textContent.trim() || "";
  const precio = $(".product-price", card)?.textContent.trim() || "Consultar precio";
  const cat = $(".product-tag", card)?.textContent.trim() || "";

  const html = `
    <div class="product-detail">
      ${img ? `<img src="${img}" alt="${alt}" style="margin-bottom:1rem;" />` : ""}
      <p class="product-tag">${cat}</p>
      <p style="color:var(--texto-suave);margin:0.6rem 0;">${desc}</p>
      <p class="product-price" style="font-family:var(--fuente-titulo);color:var(--morado);font-size:1.2rem;margin:0.4rem 0 1rem;">${precio}</p>
      <button class="btn btn-primary" type="button" data-detail-order="${nombre}">Solicitar pedido</button>
    </div>`;

  abrirModal(nombre, html);

  const btn = $("[data-detail-order]", $(".modal-body"));
  if (btn) btn.addEventListener("click", () => { cerrarModal(); pedirPorWhatsApp(nombre); });
}

function pedirPorWhatsApp(producto) {
  const mensaje =
    `${CONFIG.whatsappSaludo}\n\n` +
    `Producto de interés: ${producto}\n` +
    `Marca: ${CONFIG.marca}`;
  abrirWhatsApp(mensaje);
}

function iniciarBotonesProducto() {
  const grid = $("#products-grid");
  if (!grid) return;

  grid.addEventListener("click", (e) => {
    const btn = e.target.closest("button[data-action]");
    if (!btn) return;
    const card = btn.closest(".product-card");
    if (!card) return;
    const nombre = card.dataset.name || "Producto";

    if (btn.dataset.action === "details") {
      verDetalles(card);
    } else if (btn.dataset.action === "order") {
      pedirPorWhatsApp(nombre);
      preseleccionarProducto(nombre);
    }
  });
}

function preseleccionarProducto(nombre) {
  const select = $("#producto");
  if (!select) return;
  const opcion = Array.from(select.options).find((o) => o.value === nombre);
  if (opcion) select.value = nombre;
}

function poblarSelectProductos() {
  const select = $("#producto");
  if (!select) return;
  const nombres = $$(".product-card").map((c) => c.dataset.name).filter(Boolean);
  const unicos = Array.from(new Set(nombres));
  const otro = document.createElement("option");
  otro.value = "Otro / a medida";
  otro.textContent = "Otro / a medida";

  const placeholder = select.options[0];
  select.innerHTML = "";
  select.appendChild(placeholder);
  unicos.forEach((n) => {
    const op = document.createElement("option");
    op.value = n; op.textContent = n; select.appendChild(op);
  });
  select.appendChild(otro);
}

function iniciarWhatsAppGeneral() {
  const btn = $("#whatsapp-general");
  if (!btn) return;
  btn.href = construirWhatsApp(`${CONFIG.whatsappSaludo}\n\nMarca: ${CONFIG.marca}`);
  btn.addEventListener("click", (e) => {
    e.preventDefault();
    abrirWhatsApp(`${CONFIG.whatsappSaludo}\n\nMarca: ${CONFIG.marca}`);
  });
}

const EMAIL_REGEX = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

function errorDe(campo) {
  const form = campo.form || $("#contact-form");
  return form.querySelector(`[data-error-for="${campo.name}"]`);
}

function marcarCampo(campo, mensaje) {
  const cont = campo.closest(".form-field");
  const err = errorDe(campo);
  if (mensaje) {
    cont?.classList.add("is-invalid");
    campo.setAttribute("aria-invalid", "true");
    if (err) err.textContent = mensaje;
  } else {
    cont?.classList.remove("is-invalid");
    campo.removeAttribute("aria-invalid");
    if (err) err.textContent = "";
  }
}

function validarCampo(campo) {
  const valor = (campo.value || "").trim();
  if (campo.required && !valor) return "Este campo es obligatorio.";
  if (campo.type === "email" && valor && !EMAIL_REGEX.test(valor)) return "Introduce un correo electrónico válido.";
  if (campo.type === "tel" && valor && (valor.replace(/\D/g, "").length < 6)) return "Introduce un número de teléfono válido.";
  return "";
}

function iniciarFormulario() {
  const form = $("#contact-form");
  if (!form) return;
  const status = $("#form-status", form);

  $$("input, select, textarea", form).forEach((campo) => {
    campo.addEventListener("blur", () => marcarCampo(campo, validarCampo(campo)));
    campo.addEventListener("input", () => { if (campo.getAttribute("aria-invalid") === "true") marcarCampo(campo, validarCampo(campo)); });
  });

  form.addEventListener("submit", (e) => {
    e.preventDefault();

    const campos = $$("input, select, textarea", form).filter((c) => c.name);
    let primerInvalido = null;
    let formularioValido = true;

    campos.forEach((campo) => {
      const msg = validarCampo(campo);
      marcarCampo(campo, msg);
      if (msg) { formularioValido = false; if (!primerInvalido) primerInvalido = campo; }
    });

    if (!formularioValido) {
      if (status) { status.className = "form-status is-error"; status.textContent = "Revisa los campos marcados. Faltan datos obligatorios o hay errores."; }
      if (primerInvalido) primerInvalido.focus();
      return;
    }

    const datos = {
      nombre: valor(form, "nombre"),
      email: valor(form, "email"),
      telefono: valor(form, "telefono"),
      producto: valor(form, "producto"),
      fecha: valor(form, "fecha"),
      detalles: valor(form, "detalles"),
    };

    const mensaje =
      `${CONFIG.whatsappSaludo}\n\n` +
      `Nombre: ${datos.nombre}\n` +
      `Correo: ${datos.email}\n` +
      `Teléfono: ${datos.telefono}\n` +
      `Producto de interés: ${datos.producto}\n` +
      (datos.fecha ? `Fecha deseada: ${datos.fecha}\n` : "") +
      (datos.detalles ? `Detalles: ${datos.detalles}\n` : "") +
      `\nMarca: ${CONFIG.marca}`;

    abrirWhatsApp(mensaje);

    if (status) {
      status.className = "form-status is-success";
      status.textContent = "✓ Solicitud lista. Se abrió WhatsApp con tus datos; envía el mensaje para completar tu pedido.";
    }
    form.reset();
  });
}

function valor(form, name) {
  const el = form.elements[name];
  return el ? (el.value || "").trim() : "";
}

function aplicarConfiguracion() {
  Object.entries(CONFIG.contacto).forEach(([clave, valorCfg]) => {
    $$(`[data-config="${clave}"]`).forEach((el) => { el.textContent = valorCfg; });
  });

  Object.entries(CONFIG.redes).forEach(([clave, url]) => {
    const a = $(`[data-social="${clave}"]`);
    if (a) a.href = url;
  });

  const waSocial = $('[data-social="whatsapp"]');
  if (waSocial && CONFIG.redes.whatsapp === "#" && CONFIG.whatsapp) {
    waSocial.href = `https://wa.me/${CONFIG.whatsapp.replace(/\D/g, "")}`;
  }

  const year = $("#year");
  if (year) year.textContent = new Date().getFullYear();
}

function iniciarScroll() {
  const toTop = $("#to-top");
  const enlaces = $$(".nav-link");

  const onScroll = () => {
    if (toTop) toTop.hidden = window.scrollY < 400;

    const secciones = $$("section[id], header[id]");
    let actual = "";
    const y = window.scrollY + 120;
    secciones.forEach((s) => { if (s.offsetTop <= y) actual = s.id; });
    enlaces.forEach((a) => {
      const id = (a.getAttribute("href") || "").replace("#", "");
      a.classList.toggle("is-active", id === actual);
    });
  };

  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  if (toTop) toTop.addEventListener("click", () => window.scrollTo({ top: 0, behavior: "smooth" }));
}

document.addEventListener("DOMContentLoaded", () => {
  iniciarMenu();
  iniciarNavegacionInicio();
  iniciarFiltros();
  iniciarModal();
  poblarSelectProductos();
  iniciarBotonesProducto();
  iniciarWhatsAppGeneral();
  iniciarFormulario();
  aplicarConfiguracion();
  iniciarScroll();
});
