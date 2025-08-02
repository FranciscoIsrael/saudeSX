const form = document.getElementById('formAcronimo');
const ranking = document.getElementById('ranking');

function carregarRanking() {
  fetch('php/acrosticos.json')
    .then(res => res.json())
    .then(data => {
      ranking.innerHTML = "";
      data.slice(0, 10).forEach((item, i) => {
        const li = document.createElement('li');
        li.className = "list-group-item";
        li.innerHTML = `<strong>${i + 1}º - ${item.autor}</strong><br><pre>${item.texto}</pre>`;
        ranking.appendChild(li);
      });
    });
}

form.addEventListener('submit', function (e) {
  e.preventDefault();
  const autor = document.getElementById('autor').value.trim();
  const texto = document.getElementById('acronimo').value.trim();

  if (autor && texto) {
    fetch('php/salvar_acrostico.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ autor, texto })
    })
    .then(res => res.json())
    .then(dados => {
      if (dados.erro) {
        alert("Erro: " + dados.erro);
      } else {
        alert('Acróstico enviado com sucesso!');
        form.reset();
        carregarRanking();
      }
    })
    .catch(() => alert("Erro ao enviar acróstico."));
  }
});

carregarRanking();