/* new-post-notif.js */

if (active_page === "thread" || active_page === "index") {
    $(document).on('ready', function(){

        var audioUrl = 'https://39chan.moe/themes/mikudayo.mp3';
        var notifSound = new Audio(audioUrl);

        if (window.Options && Options.get_tab('general')) {
            var isChecked = '';
            if (localStorage.newPostSound === 'true') {
                isChecked = 'checked';
            }

            Options.extend_tab("general", 
            "<fieldset><legend>Sound</legend>"
            + "<label id='newPostSoundOption'>"
            + "<input type='checkbox' " + isChecked + " /> " + _('Play sound on new post')
            + "</label>"
            + "</fieldset>");
        }

        $(document).on('change', '#newPostSoundOption input', function(){
            localStorage.newPostSound = $(this).is(':checked');
        });

        if (!localStorage.newPostSound) {
            localStorage.newPostSound = 'false';
        }

        $(document).on('new_post', function(e, post) {
            if (localStorage.newPostSound === 'true') {
                if (active_page === "thread") {
                    var playPromise = notifSound.play();
                    
                    if (playPromise !== undefined) {
                        playPromise.catch(function(error) {
                            console.log('Audio playback blocked by browser policy until user interaction.');
                        });
                    }
                }
            }
        });

    });
}