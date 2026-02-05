if (active_page === "thread" || active_page === "index") {
    $(document).on('ready', function(){

        if (window.Options && Options.get_tab('general')) {
            Options.extend_tab("general", 
            "<fieldset><legend>Misc</legend>"
            + ("<label id='hideFortunesOption'><input type='checkbox' /> "+_('Hide fortunes')+"</label>")
            + "</fieldset>");
        }

        $('#hideFortunesOption').on('change', 'input', function(){
            localStorage.hideFortunes = $(this).is(':checked');
            applyFortuneVisibility(); 
        });

        if (!localStorage.hideFortunes) {
            localStorage.hideFortunes = 'false';
        }

        if (localStorage.hideFortunes === 'true') {
            $('#hideFortunesOption>input').prop('checked', true);
        }

        function applyFortuneVisibility() {
            var shouldHide = (localStorage.hideFortunes === 'true');
            var styleId = 'hide-fortunes-css';
            var $existingStyle = $('#' + styleId);

            if (shouldHide) {
                $('.fortune').each(function() {
                    var $fortune = $(this);
                    
                    var $br1 = $fortune.prev('br');
                    if ($br1.length) {
                        $br1.addClass('fortune-gap');
                        
                        var $br2 = $br1.prev('br');
                        if ($br2.length) {
                            $br2.addClass('fortune-gap');
                        }
                    }
                });

                if ($existingStyle.length === 0) {
                    $('<style id="'+styleId+'">.fortune, .fortune-gap { display: none !important; }</style>').appendTo('head');
                }
            } else {
                $existingStyle.remove();
            }
        }

        applyFortuneVisibility();

        $(document).on('new_post', function(e, post) {
            if (localStorage.hideFortunes === 'true') {
                applyFortuneVisibility();
            }
        });
    });
}