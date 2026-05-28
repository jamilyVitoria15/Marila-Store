document.addEventListener('DOMContentLoaded', function() {
    // Exemplo de validação de formulário
    const form = document.querySelector('form');
    form.addEventListener('submit', function(event) {
        const password = document.querySelector('#senha').value;
        if (password.length < 6) {
            event.preventDefault();
            alert('A senha deve ter pelo menos 6 caracteres.');
        }
    });
});