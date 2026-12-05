document.querySelector('#registro-form').addEventListener('submit', function (e) {
      e.preventDefault(); var st = document.querySelector('#registro-status');
      var pass = document.querySelector('#contraseña').value; var conf = document.querySelector('#confirmar').value;
      if (pass !== conf) { st.className = 'form-status is-error'; st.textContent = 'Las contraseñas no coinciden.'; return; }
      var datos = { nombre: document.querySelector('#nombre').value, apellido: document.querySelector('#apellido').value, correo: document.querySelector('#correo').value, password: pass };
      var foto = document.querySelector('#foto').files[0];
      function fin(r) { if (r.ok) location.href = 'perfil.html'; else { st.className = 'form-status is-error'; st.textContent = r.error; } }
      if (foto) { var rd = new FileReader(); rd.onload = function () { datos.foto = rd.result; fin(NF.autenticacion.registrar(datos)); }; rd.readAsDataURL(foto); }
      else fin(NF.autenticacion.registrar(datos));
    });
  