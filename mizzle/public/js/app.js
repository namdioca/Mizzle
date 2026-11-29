
(function () {
  'use strict';

  /* 1) Carrosséis */
  document.querySelectorAll('[data-carousel]').forEach(function (wrap) {
    var track = wrap.querySelector('.carousel-track');
    var passo = 264 * 2; // largura do card + espaço, duas posições por clique
    var prev = wrap.querySelector('.prev');
    var next = wrap.querySelector('.next');
    if (prev) prev.addEventListener('click', function () { track.scrollBy({ left: -passo, behavior: 'smooth' }); });
    if (next) next.addEventListener('click', function () { track.scrollBy({ left: passo, behavior: 'smooth' }); });
  });

  /* 2) API de endereço: o navegador consulta o PHP (page=api_cep), que consulta o ViaCEP */
  var cep = document.getElementById('end_cep');
  if (cep) {
    var campo = function (id) { return document.getElementById(id); };
    var status = document.getElementById('end-cep-status');
    var ultimo = '';

    var mostrar = function (texto, tipo) {
      if (!status) return;
      status.textContent = texto;
      status.className = 'cep-status' + (tipo ? ' cep-' + tipo : '');
    };

    var buscar = function () {
      var digitos = cep.value.replace(/\D/g, '');
      if (digitos.length !== 8 || digitos === ultimo) return;
      ultimo = digitos;
      mostrar('Buscando endereço...', '');

      fetch('index.php?page=api_cep&cep=' + digitos, { headers: { Accept: 'application/json' } })
        .then(function (r) { return r.json(); })
        .then(function (d) {
          if (!d.ok) { ultimo = ''; mostrar(d.erro || 'CEP não encontrado.', 'erro'); return; }
          if (d.rua)    campo('end_rua').value = d.rua;
          if (d.bairro) campo('end_bairro').value = d.bairro;
          if (d.cidade) campo('end_cidade').value = d.cidade;
          if (d.estado) campo('end_estado').value = d.estado;
          mostrar('Endereço encontrado: ' + [d.rua, d.bairro, d.cidade + '/' + d.estado].filter(Boolean).join(' - ') + '. Informe o número.', 'ok');
          var numero = campo('end_numero');
          if (numero) numero.focus();
        })
        .catch(function () {
          ultimo = '';
          mostrar('Não foi possível consultar o CEP agora. Preencha o endereço manualmente.', 'erro');
        });
    };

    cep.addEventListener('input', function () {
      var d = cep.value.replace(/\D/g, '').slice(0, 8);
      cep.value = d.length > 5 ? d.slice(0, 5) + '-' + d.slice(5) : d;
      if (d.length === 8) buscar();
    });
    cep.addEventListener('blur', buscar);
  }

  /* 3) Máscaras do pagamento */
  var cartao = document.getElementById('numero_cartao');
  if (cartao) cartao.addEventListener('input', function () {
    cartao.value = cartao.value.replace(/\D/g, '').slice(0, 19).replace(/(.{4})/g, '$1 ').trim();
  });
  var validade = document.getElementById('validade');
  if (validade) validade.addEventListener('input', function () {
    var d = validade.value.replace(/\D/g, '').slice(0, 4);
    validade.value = d.length > 2 ? d.slice(0, 2) + '/' + d.slice(2) : d;
  });
  var cpf = document.getElementById('cpf');
  if (cpf) cpf.addEventListener('input', function () {
    var d = cpf.value.replace(/\D/g, '').slice(0, 11);
    cpf.value = d.replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d{1,2})$/, '$1-$2');
  });

  /* 4) Prévia da capa (admin) */
  document.querySelectorAll('input[data-preview]').forEach(function (input) {
    input.addEventListener('change', function () {
      var alvo = document.getElementById(input.dataset.preview);
      var arq = input.files && input.files[0];
      if (!alvo || !arq) return;
      var leitor = new FileReader();
      leitor.onload = function () {
        alvo.innerHTML = '';
        var img = document.createElement('img');
        img.src = leitor.result;
        img.alt = 'Prévia da capa';
        alvo.appendChild(img);
      };
      leitor.readAsDataURL(arq);
    });
  });

  /* 5) Confirmação antes de ações destrutivas */
  document.querySelectorAll('form[data-confirmar]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      if (!window.confirm(f.dataset.confirmar)) e.preventDefault();
    });
  });
})();
