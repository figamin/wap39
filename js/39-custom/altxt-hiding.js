function hideTopBar() {
    if(document.getElementById("header-bar") != null) {
        document.getElementsByClassName("boardlist")[0].style.display = "none";
        document.getElementsByClassName("board_image")[0].style["margin-top"] = "10px"; 
	document.getElementById("ti-top").style.display = "none";
    }
}
function copySearch() {
    if(document.getElementById("header-bar") != null) {
    if(document.getElementById("searchBox") != null) {
        //$("#searchBox").appendTo("#header-bar");
	$("#searchBox").insertAfter("#board-list");
    }
    if(document.getElementById("optionsButton") != null) {
        //$("#searchBox").appendTo("#header-bar");
        $("#optionsButton").insertAfter("#searchBox");
    }
    }
}
//function hideCatalogButton() {
//    if(!board_name) {
//        document.getElementById("thread-catalog").style.display = "none";
//    }
//}
//hideTopBar();
//hideCatalogButton();
setTimeout(hideTopBar, 100);
setTimeout(copySearch, 100);
//setTimeout(hideCatalogButton, 100);
