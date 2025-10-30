document.addEventListener('DOMContentLoaded', () => {
    const loginButton = document.querySelector('.login-button');

    if (loginButton) {
        loginButton.addEventListener('click', () => {
            // Dans une application réelle, cela redirigerait vers une page de connexion.
            console.log('Bouton Connexion cliqué !');
            alert('Redirection vers la page de connexion...');
        });
    }
});

