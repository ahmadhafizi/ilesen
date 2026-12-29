<script>
    $(document).on('click', '.btn-send-mps', function () {
        var button = $(this);
        Swal.fire({
            icon: 'question',
            title: 'Hantar ke MPS?',
            text: button.data('ref') + ' (RM ' + button.data('amount') + ')',
            showCancelButton: true,
            confirmButtonText: 'Hantar',
            cancelButtonText: 'Batal',
            showLoaderOnConfirm: true,
            allowOutsideClick: function () { return !Swal.isLoading(); },
            preConfirm: function () {
                return $.ajax({
                    url: button.data('url'),
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                }).then(function (result) {
                    return result;
                }, function (xhr) {
                    var message = 'Tiada jawapan daripada sistem. Muat semula halaman dan semak status sebelum mencuba lagi.';
                    if (xhr.status === 401 || xhr.status === 419) {
                        message = 'Sesi tamat. Sila log masuk semula.';
                    }
                    return $.Deferred().resolve({ success: false, message: message });
                });
            },
        }).then(function (answer) {
            if (!answer.isConfirmed) {
                return;
            }
            var result = answer.value;
            Swal.fire({
                icon: result.success ? 'success' : 'error',
                title: result.success ? 'Berjaya Dihantar' : 'Tidak Berjaya Dihantar',
                text: result.message,
                footer: result.mock ? 'Ujian local sahaja, tiada data dihantar ke MPS.' : '',
            }).then(function () {
                if (result.success) {
                    window.location.reload();
                }
            });
        });
    });
</script>
