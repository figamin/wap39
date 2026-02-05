function toggleEmoteBox() {
        var emoteBox = document.getElementById("emotebox");
        var toggleBtn = document.getElementById("toggleEmotes");
        
        if (emoteBox.style.display === "none") {
            emoteBox.style.display = "block";
            toggleBtn.textContent = "Hide Emotes";
        } else {
            emoteBox.style.display = "none";
            toggleBtn.textContent = "Show Emotes";
        }
    }
    
    $(".emote").click(function() {
        var shortcode = ':' + this.src.replace(".gif","").replace(/^.*[\\\/]/, '') + ':';
        $('#body').val($('#body').val() + shortcode);
    });