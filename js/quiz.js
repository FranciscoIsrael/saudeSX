function enviarRespostas() {
  const respostas = [];

  // Captura as 10 respostas do quiz
  for (let i = 1; i <= 10; i++) {
const pergunta = document.querySelector(`input[name="q${i}"]:checked`);
    if (pergunta) {
      respostas.push(pergunta.value);
    } else {
      respostas.push(null); // Se não marcou nenhuma alternativa
    }
  }

  // Envia as respostas para o PHP via fetch
  fetch('salvar_respostas.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({ respostas: respostas })
  })
  .then(response => {
    if (response.ok) {
      alert('Respostas enviadas com sucesso!');
    } else {
      alert('Erro ao enviar respostas.');
    }
  })
  .catch(error => {
    console.error('Erro:', error);
    alert('Erro ao enviar respostas.');
  });
}