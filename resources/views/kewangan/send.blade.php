<style>
    .btn-copy {
        border: 0;
        padding: 0;
        background: none;
        color: inherit;
        text-align: left;
        cursor: copy;
    }
    .btn-copy:hover {
        text-decoration: underline;
    }
</style>
<script>
    function copyText(text) {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(text);
        }
        var active = document.querySelector('.swal2-popup') || document.body;
        var input = $('<textarea>').val(text).css({ position: 'fixed', opacity: 0 }).appendTo(active).select();
        var copied = document.execCommand('copy');
        input.remove();
        return copied ? Promise.resolve() : Promise.reject();
    }

    function toast(icon, title) {
        Swal.fire({ toast: true, position: 'top-end', icon: icon, title: title, timer: 1500, showConfirmButton: false });
    }

    function refreshPayments() {
        window.location.reload();
    }

    function askPayment(options, url) {
        return Swal.fire($.extend({
            icon: 'question',
            showCancelButton: true,
            cancelButtonText: 'Tutup',
            showLoaderOnConfirm: true,
            allowOutsideClick: function () { return !Swal.isLoading(); },
            preConfirm: function () {
                return $.ajax({
                    url: url,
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
        }, options)).then(function (answer) {
            return answer.isConfirmed ? answer.value : null;
        });
    }

    $(document).on('click', '.btn-copy', function () {
        copyText($(this).text().trim()).then(function () {
            toast('success', 'Disalin');
        }, function () {
            toast('error', 'Tidak dapat disalin');
        });
    });

    $(document).on('click', '.btn-send-mps', function () {
        var payment = $(this).parent();
        askPayment({
            title: 'Hantar ke MPS?',
            text: payment.data('ref') + ' (RM ' + payment.data('amount') + ')',
            confirmButtonText: 'Hantar',
        }, $(this).data('url')).then(function (result) {
            if (!result) return;
            Swal.fire({
                icon: result.success ? 'success' : 'error',
                title: result.success ? 'Berjaya Dihantar' : 'Tidak Berjaya Dihantar',
                text: result.message,
                footer: result.mock ? 'Ujian local sahaja, tiada data dihantar ke MPS.' : '',
            }).then(function () {
                if (result.success) refreshPayments();
            });
        });
    });

    $(document).on('click', '.btn-manual', function () {
        var payment = $(this).parent();
        var step = $(this).data('step');
        var name = payment.data('ref') + ' (RM ' + payment.data('amount') + ')';
        var options = {
            jana: { title: 'Rekod Manual?', text: 'iLesen akan menjana no resit untuk ' + name + '. Gunakan no resit ini semasa memasukkan bayaran ke dalam sistem MPS.', confirmButtonText: 'Jana No Resit' },
            sahkan: { title: 'Sahkan Rekod Manual?', text: 'Pastikan ' + name + ' sudah dimasukkan ke dalam sistem MPS dengan no resit ' + payment.data('receipt') + '.', confirmButtonText: 'Sahkan' },
            batal: { icon: 'warning', title: 'Batal Rekod Manual?', text: 'Pastikan ' + name + ' belum dimasukkan ke dalam sistem MPS. No resit ' + payment.data('receipt') + ' akan kekal untuk bayaran ini.', confirmButtonText: 'Batalkan' },
        }[step];

        askPayment(options, $(this).data('url')).then(function (result) {
            if (!result) return;
            if (!result.success) {
                Swal.fire({ icon: 'error', title: 'Tidak Berjaya', text: result.message });
                return;
            }
            if (step !== 'jana') {
                Swal.fire({ icon: 'success', title: step === 'sahkan' ? 'Rekod Manual Disahkan' : 'Rekod Manual Dibatalkan' }).then(refreshPayments);
                return;
            }
            Swal.fire({
                icon: 'success',
                title: result.receipt,
                text: 'Masukkan bayaran ke dalam sistem MPS dengan no resit ini, kemudian klik Sahkan Manual.',
                confirmButtonText: 'Salin No Resit',
                showCancelButton: true,
                cancelButtonText: 'Tutup',
                preConfirm: function () {
                    return copyText(result.receipt).then(function () { return true; }, function () {
                        Swal.showValidationMessage('Tidak dapat disalin');
                        return false;
                    });
                },
            }).then(refreshPayments);
        });
    });
</script>
