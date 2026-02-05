function emoteDetails() {
    //document.getElementById("body").after(emoji_container);
    //document.getElementById("body2").after(emoji_container2);
    let emovars = document.getElementsByClassName("emoclass");
    let emovar = document.getElementById("emo");
    for(let i = 0; i < emovars.length; i++) {
    emovars[i].addEventListener("toggle", function() {
     if(emovars[i].hasAttribute("open")){emovars[i].style.height = "210px";}
     else{emovars[i].style.height = "20px";}
    })
    }
    //let emovar2 = document.getElementById("emo2");
    //   emovar2.addEventListener("toggle", function() {
    //     if(emovar2.hasAttribute("open")){emovar2.style.height = "150px"}
    //     else{emovar2.style.height = "20px";}
    //    })
}
function emoteDetails2() {
    //document.getElementById("body").after(emoji_container);
    //document.getElementById("body2").after(emoji_container2);

    // For Firefox and Chrome compatibility
    let emovar = document.getElementById("emo");
let emovars = document.getElementsByClassName("emoclass");
for(let i = 0; i < emovars.length; i++) {
    // Chrome needs both toggle and click events to be reliable
    emovar.addEventListener("toggle", function() {
        updateHeight(emovars[i]);
    });

    // Add click listener to the summary element for Chrome
    const summary1 = emovars[i].querySelector('summary');
    if (summary1) {
        summary1.addEventListener("click", function() {
            // Small delay to allow the open state to update
            setTimeout(() => updateHeight(emovars[i]), 10);
        });
    }
    updateHeight(emovars[i]);
}
    //updateHeight(emovar2);
// Helper function to update height based on open state
    function updateHeight(element) {
        if (element.hasAttribute("open")) {
            element.style.height = "210px";
        } else {
            element.style.height = "20px";
        }
    }
}
setTimeout(emoteDetails, 100);
setTimeout(emoteDetails2, 100);
    $(".emote").click(function() {
        var shortcode = ':' + this.src.replace(".gif","").replace(/^.*[\\\/]/, '') + ':';
        $('#body').val($('#body').val() + shortcode);
    });

