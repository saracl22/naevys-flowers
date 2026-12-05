document.addEventListener('DOMContentLoaded', function () {
      render();
      var picker = document.querySelector('[data-resena-picker]');
      var btns = Array.from(picker.querySelectorAll ? picker.querySelectorAll('span') : []);
      picker.innerHTML = NF.app.stars(0);
      var stars = picker.querySelectorAll('.star');
      stars.forEach(function (s, i) { s.style.cursor = 'pointer'; s.addEventListener('mouseenter', function () { pinta(i + 1); }); s.addEventListener('mouseleave', function () { pinta(parseInt(document.querySelector('#rc').value, 10) || 0); }); s.addEventListener('click', function () { document.querySelector('#rc').value = i + 1; pinta(i + 1); }); });
      function pinta(n) { stars.forEach(function (s, i) { s.classList.toggle('on', i < n); }); }
      document.querySelector('#resena-form').addEventListener('submit', function (e) { e.preventDefault(); var r = NF.comentarios.publicar(document.querySelector('#rt').value, parseInt(document.querySelector('#rc').value, 10), document.querySelector('#rn').value.trim()); var st = document.querySelector('#resena-status'); st.className = 'form-status ' + (r.ok ? 'is-success' : 'is-error'); st.textContent = r.ok ? 'Comentario publicado.' : r.error; if (r.ok) { this.reset(); document.querySelector('#rc').value = '0'; pinta(0); render(); } });
    });
    function render() { document.querySelector('#reseñas-grid').innerHTML = NF.comentarios.lista().map(function (c) { return '<article class="review-card"><div class="review-head"><span class="review-user">' + NF.app.esc(c.nombre) + '</span><span class="review-date">' + new Date(c.fecha).toLocaleDateString('es-CO') + '</span></div><div class="rating">' + NF.app.stars(c.calificacion) + '</div><p>' + NF.app.esc(c.texto) + '</p>' + (c.demo ? '<span class="demo-flag">Ejemplo de demostración</span>' : '') + '</article>'; }).join(''); }
  