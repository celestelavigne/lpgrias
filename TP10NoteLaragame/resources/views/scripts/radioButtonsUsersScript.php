<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        // Écouteur d'événements pour les changements de sélection des boutons radio
        var radios = document.querySelectorAll('.radio');
        radios.forEach(function(radio) {
            radio.addEventListener('change', function() {
                var formData = new FormData(document.getElementById('formTypeUsers'));
                envoyerRequete(formData);
            });
        });

        // Fonction pour envoyer une requête AJAX
        function envoyerRequete(formData) {
            fetch('{{ route("refreshusers") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(function(response) {
                if (!response.ok) {
                    throw new Error('Erreur HTTP, statut ' + response.status);
                }
                return response.text();
            })
            .then(function(data) {
                document.getElementById("resultat").innerHTML = data;
            })
            .catch(function(error) {
                console.error('Une erreur est survenue :', error);
            });
        }
    });
</script>