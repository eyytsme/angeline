document.getElementById('file-upload').addEventListener('change', function(event) {
    var files = event.target.files;

    for (var i = 0; i < files.length; i++) {
        var file = files[i];
        var reader = new FileReader();

        reader.onload = function(event) {
            var img = document.createElement('img');
            img.src = event.target.result;

            var div = document.createElement('div');
            div.className = 'gallery-item';
            div.appendChild(img);

            document.getElementById('gallery').appendChild(div);
        };

        reader.readAsDataURL(file);
    }
});
