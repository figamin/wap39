function catalog() {
    var board = $("input[name='board']").first().val();
    var catalog_url = '/' + board + '/catalog.html';

    var subtitle = document.querySelector('.subtitle');
    if (subtitle) {
        var container = document.createElement('div');
        container.style.marginTop = '0.2em'; // Small space
        container.innerHTML = '[<a href="' + catalog_url + '">Catalog</a>]';
        subtitle.appendChild(container);
    }

    var pages = document.querySelector('.pages');
    var bottom = document.querySelector('.boardlist.bottom');
    if (!pages && bottom) {
        var wrapper = document.createElement('span');
        wrapper.innerHTML = '[<a href="' + catalog_url + '">Catalog</a>]';
        wrapper.style.paddingLeft = '5px';
        document.body.insertBefore(wrapper, bottom);
    }
}

if (active_page === 'thread' || active_page === 'index') {
    $(document).ready(catalog);
}
