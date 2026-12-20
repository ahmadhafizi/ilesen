(function () {
    var MAX_SIZE = 5 * 1024 * 1024;
    var MAX_DIMENSION = 2000;
    var SHRINK_FROM = 1.5 * 1024 * 1024;
    var TYPES = { jpg: 'image/jpeg', jpeg: 'image/jpeg', png: 'image/png', pdf: 'application/pdf' };
    var canTransfer = (function () {
        try {
            return !!new DataTransfer().files;
        } catch (e) {
            return false;
        }
    })();

    function typeOf(file) {
        var types = Object.keys(TYPES).map(function (key) { return TYPES[key]; });
        if (types.indexOf(file.type) !== -1) {
            return file.type;
        }
        var ext = (file.name.split('.').pop() || '').toLowerCase();
        return TYPES[ext] || null;
    }

    function formatSize(bytes) {
        return bytes >= 1024 * 1024 ? (bytes / 1024 / 1024).toFixed(1) + ' MB' : Math.max(1, Math.round(bytes / 1024)) + ' KB';
    }

    function shrink(file) {
        return new Promise(function (resolve) {
            if (file.type.indexOf('image/') !== 0) {
                return resolve(file);
            }
            var url = URL.createObjectURL(file);
            var img = new Image();
            img.onload = function () {
                var scale = Math.min(1, MAX_DIMENSION / Math.max(img.naturalWidth, img.naturalHeight));
                if (scale === 1 && file.size <= SHRINK_FROM) {
                    URL.revokeObjectURL(url);
                    return resolve(file);
                }
                var canvas = document.createElement('canvas');
                canvas.width = Math.round(img.naturalWidth * scale);
                canvas.height = Math.round(img.naturalHeight * scale);
                var ctx = canvas.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                canvas.toBlob(function (blob) {
                    URL.revokeObjectURL(url);
                    if (!blob) {
                        return resolve(file);
                    }
                    resolve(new File([blob], file.name.replace(/\.[^.]+$/, '') + '.jpg', { type: 'image/jpeg' }));
                }, 'image/jpeg', 0.85);
            };
            img.onerror = function () {
                URL.revokeObjectURL(url);
                resolve(file);
            };
            img.src = url;
        });
    }

    function prepare(file) {
        if (!typeOf(file)) {
            return Promise.reject(file.name + ': hanya JPG, PNG atau PDF dibenarkan.');
        }
        return shrink(file).then(function (ready) {
            if (ready.size > MAX_SIZE) {
                throw file.name + ': saiz melebihi 5MB.';
            }
            return ready;
        });
    }

    function warn(messages) {
        Swal.fire({ icon: 'warning', html: messages.join('<br>') });
    }

    function init(box) {
        var input = box.querySelector('.doc-upload-input');
        var picker = box.querySelector('.doc-upload-picker');
        var camera = box.querySelector('.doc-upload-camera');
        var zone = box.querySelector('.doc-upload-zone');
        var list = box.querySelector('.doc-upload-list');
        var max = parseInt(box.dataset.max, 10) || 1;
        var files = [];

        if (!canTransfer) {
            picker.name = input.name;
            input.remove();
            box.querySelector('.doc-upload-take').remove();
            box.hasFiles = function () { return picker.files.length > 0; };
            return;
        }
        box.hasFiles = function () { return files.length > 0; };

        function sync() {
            var transfer = new DataTransfer();
            files.forEach(function (file) { transfer.items.add(file); });
            input.files = transfer.files;
            box.classList.toggle('has-files', files.length > 0);
            box.classList.toggle('is-full', files.length >= max);
            render();
        }

        function render() {
            list.innerHTML = '';
            files.forEach(function (file, index) {
                var item = document.createElement('div');
                item.className = 'doc-upload-item';

                var thumb;
                if (file.type === 'application/pdf') {
                    thumb = document.createElement('div');
                    thumb.innerHTML = '<i class="fa-solid fa-file-pdf"></i>';
                } else {
                    thumb = document.createElement('img');
                    thumb.src = URL.createObjectURL(file);
                    thumb.alt = '';
                }
                thumb.className = 'doc-upload-thumb';

                var meta = document.createElement('div');
                meta.className = 'doc-upload-meta';
                var name = document.createElement('div');
                name.className = 'doc-upload-name';
                name.textContent = (max > 1 ? (index + 1) + '. ' : '') + file.name;
                var size = document.createElement('div');
                size.className = 'doc-upload-size';
                size.textContent = formatSize(file.size);
                meta.appendChild(name);
                meta.appendChild(size);

                var remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'btn btn-outline-danger btn-sm';
                remove.innerHTML = max > 1 ? '<i class="fa-solid fa-trash"></i>' : '<i class="fa-solid fa-rotate"></i> Tukar';
                remove.setAttribute('aria-label', 'Buang ' + file.name);
                remove.addEventListener('click', function () {
                    files.splice(index, 1);
                    sync();
                });

                item.appendChild(thumb);
                item.appendChild(meta);
                item.appendChild(remove);
                list.appendChild(item);
            });
        }

        function add(selected) {
            var errors = [];
            var queue = Array.prototype.slice.call(selected);
            if (max === 1) {
                queue = queue.slice(0, 1);
            }
            return queue.reduce(function (chain, file) {
                return chain.then(function () {
                    if (max > 1 && files.length >= max) {
                        errors.push(file.name + ': maksimum ' + max + ' fail sahaja.');
                        return;
                    }
                    return prepare(file).then(function (ready) {
                        if (max === 1) {
                            files = [ready];
                        } else {
                            files.push(ready);
                        }
                    }, function (message) {
                        errors.push(message);
                    });
                });
            }, Promise.resolve()).then(function () {
                sync();
                if (errors.length) {
                    warn(errors);
                }
            });
        }

        box.querySelector('.doc-upload-pick').addEventListener('click', function () { picker.click(); });
        box.querySelector('.doc-upload-take').addEventListener('click', function () { camera.click(); });
        [picker, camera].forEach(function (source) {
            source.addEventListener('change', function () {
                add(source.files).then(function () { source.value = ''; });
            });
        });

        ['dragenter', 'dragover'].forEach(function (type) {
            zone.addEventListener(type, function (e) {
                e.preventDefault();
                zone.classList.add('is-dragover');
            });
        });
        ['dragleave', 'drop'].forEach(function (type) {
            zone.addEventListener(type, function (e) {
                e.preventDefault();
                zone.classList.remove('is-dragover');
            });
        });
        zone.addEventListener('drop', function (e) {
            add(e.dataTransfer.files);
        });
    }

    document.querySelectorAll('.doc-upload').forEach(init);

    document.addEventListener('submit', function (e) {
        var boxes = e.target.querySelectorAll('.doc-upload[data-required="1"]');
        for (var i = 0; i < boxes.length; i++) {
            if (!boxes[i].hasFiles()) {
                e.preventDefault();
                warn([boxes[i].dataset.requiredMessage]);
                return;
            }
        }
    }, true);

    window.DocUpload = { prepare: prepare };
})();
