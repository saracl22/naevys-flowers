document.addEventListener('DOMContentLoaded', function () {
      var grid = document.querySelector('.gallery-grid');
      for (var i = 1; i <= 7; i++) {
        var src = 'img/galeria/gal-0' + i + '.jpeg';
        var btn = document.createElement('button');
        btn.className = 'gallery-item'; btn.type = 'button'; btn.setAttribute('data-full', src); btn.setAttribute('aria-label', 'Ampliar fotografía ' + i);
        btn.innerHTML = '<img src="' + src + '" alt="Arreglo floral original" loading="lazy" width="1200" height="1600">';
        grid.appendChild(btn);
      }
      var reseñas = NF.comentarios.lista().slice(0, 6);
      var rg = document.querySelector('#reseñas-grid');
      rg.innerHTML = reseñas.length ? reseñas.map(function (c) { return '<article class="review-card"><div class="review-head"><span class="review-user">' + NF.app.esc(c.nombre) + '</span><span class="review-date">' + new Date(c.fecha).toLocaleDateString('es-CO') + '</span></div><div class="rating">' + NF.app.stars(c.calificacion) + '</div><p>' + NF.app.esc(c.texto) + '</p>' + (c.demo ? '<span class="demo-flag">Ejemplo de demostración</span>' : '') + '</article>'; }).join('') : '<p class="empty">Aún no hay reseñas.</p>';
      NF.contacto.iniciar('#contact-form', '#form-status');
    });
  