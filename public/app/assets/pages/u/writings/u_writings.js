let offset = {{ $beritas->count() }};

document.getElementById('load-more').addEventListener('click', function () {
    fetch(`/berita/load?offset=${offset}`)
        .then(response => response.json())
        .then(data => {
            if (data.count > 0) {
                document.getElementById('berita-container').insertAdjacentHTML('beforeend', data.html);
                offset += data.count;
            } else {
                document.getElementById('load-more').innerText = "Tidak ada lagi berita";
                document.getElementById('load-more').disabled = true;
            }
        });
});