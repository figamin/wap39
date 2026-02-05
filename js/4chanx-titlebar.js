function hideTopBar() {
    if(document.getElementById("header-bar") != null) {
        document.getElementsByClassName("boardlist")[0].style.display = "none";
        document.getElementsByClassName("board_image")[0].style["margin-top"] = "10px";
    }
}
setTimeout(hideTopBar, 100);