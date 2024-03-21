<script type="text/javascript">
    // Écouteurs d'événements pour les boutons radio
    var boutons = document.querySelectorAll('.radio');
    boutons.forEach(function(bouton) {
        bouton.addEventListener('change', function() {
            var optionSelectionnee = this.value;
            envoyerRequete(optionSelectionnee);
        });
    });

    // Fonction pour envoyer une requête AJAX
    function envoyerRequete(option) {
        var xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function() {
            if (xhr.readyState === XMLHttpRequest.DONE) {
                if (xhr.status === 200) {
                    document.getElementById("resultat").innerHTML = xhr.responseText;
                } else {
                    console.error('Une erreur est survenue.');
                }
            }
        };
        xhr.open('POST', 'utilisateurs.blade.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.send('typeusers=' + option);
    }
</script>