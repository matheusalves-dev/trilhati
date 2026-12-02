// TrilhaTI — comportamentos simples da interface.

// Confirmação antes de excluir (US05, US06, US09): formulários com data-confirm.
document.querySelectorAll('form[data-confirm]').forEach(function (form) {
  form.addEventListener('submit', function (evento) {
    if (!window.confirm(form.dataset.confirm)) {
      evento.preventDefault();
    }
  });
});

// Cadastro de certificação: o campo custo só aparece se a certificação for paga.
(function () {
  var gratuita = document.getElementById('gratuita');
  var bloco = document.getElementById('bloco-custo');
  if (!gratuita || !bloco) return;
  function atualizar() {
    bloco.hidden = gratuita.checked;
  }
  gratuita.addEventListener('change', atualizar);
  atualizar();
})();

// Nova trilha: avisa no navegador se a data-meta não for futura (o servidor também valida).
(function () {
  var meta = document.getElementById('data_meta');
  if (!meta || !document.getElementById('titulo') || document.getElementById('status')) return;
  var hoje = new Date();
  hoje.setMinutes(hoje.getMinutes() - hoje.getTimezoneOffset());
  meta.min = new Date(hoje.getTime() + 86400000).toISOString().slice(0, 10);
})();
