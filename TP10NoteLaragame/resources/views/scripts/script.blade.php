<script type="text/javascript">
      const onglets = document.querySelectorAll('.onglets');
      const contenu = document.querySelectorAll('.contenu')
      let index = 0;

      $(function() {
            $(document).ready(function() {
                var bar = $('.bar');
                var percent = $('.percent');

                $('form').ajaxForm({
                    beforeSend: function() {
                        var percentVal = '0%';
                        bar.width(percentVal)
                        percent.html(percentVal);
                    },
                    uploadProgress: function(event, position, total, percentComplete) {
                        var percentVal = percentComplete + '%';
                        bar.width(percentVal)
                        percent.html(percentVal);
                    },
                    complete: function(xhr) {
                        window.location.href = "welcome";
                    }
                });
            }); 
        });

        $(function() {
            $(document).ready(function() {
                var bar = $('.barsecond');
                var percent = $('.percentsecond');

                $('form').ajaxForm({
                    beforeSend: function() {
                        var percentVal = '0%';
                        bar.width(percentVal)
                        percent.html(percentVal);
                    },
                    uploadProgress: function(event, position, total, percentComplete) {
                        var percentVal = percentComplete + '%';
                        bar.width(percentVal)
                        percent.html(percentVal);
                    },
                    complete: function(xhr) {
                        window.location.href = "welcome";
                    }
                });
            }); 
        });

      onglets.forEach(onglet => {
            onglet.addEventListener('click', () => {
                if(onglet.classList.contains('active')){
                    return;
                } else {
                    onglet.classList.add('active');
                }

                index = onglet.getAttribute('data-anim');
                
                for(i = 0; i < onglets.length; i++) {

                    if(onglets[i].getAttribute('data-anim') != index) {
                        onglets[i].classList.remove('active');
                    }

                }

                for(j = 0; j < contenu.length; j++){

                    if(contenu[j].getAttribute('data-anim') == index) {
                        contenu[j].classList.add('activeContenu');
                    } else {
                        contenu[j].classList.remove('activeContenu');
                    }
                    

                }
            })

        })

      const ongletsfour = document.querySelectorAll('.ongletsfour');
      const contenufour = document.querySelectorAll('.contenu')
      let indexfour = 0;

      ongletsfour.forEach(onglet => {
            onglet.addEventListener('click', () => {
                if(onglet.classList.contains('active')){
                    return;
                } else {
                    onglet.classList.add('active');
                }

                indexfour = onglet.getAttribute('data-anim');
                
                for(i = 0; i < ongletsfour.length; i++) {

                    if(ongletsfour[i].getAttribute('data-anim') != indexfour) {
                        ongletsfour[i].classList.remove('active');
                    }

                }

                for(j = 0; j < contenufour.length; j++){

                    if(contenufour[j].getAttribute('data-anim') == indexfour) {
                        contenufour[j].classList.add('activeContenu');
                    } else {
                        contenufour[j].classList.remove('activeContenu');
                    }
                    

                }
            })
        });

</script>