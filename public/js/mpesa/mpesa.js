$('#open_mpesa_model').on('click', function () {
    /** get the total amount to be paid*/
    let total_amount = $('.totalAmntroundTblDisp').text();
    /*Update the payment amount*/
    $('#amount').val(total_amount);
    $('#amount_disp').val(total_amount);
});

$('#process_payment').on('click', function (e) {
    e.preventDefault();
    /* disable close button*/
    $('#close_mpesa_modal').hide(1000);
    /* update and disable process payment button*/
    $(this).html('processing...').prop('disabled', true);
    /* process payment ajax*/
    $.ajax({
        url: '/process-payment',
        method: 'POST',
        dataType: 'json',
        data: $('').serializeArray(),
        success: function (response) {
            if (response.status) {

                $('#process_payment').hide(500);
                $('#close_mpesa_modal').show(250);

                /* Show success message */
                $('#payment_form').hide();
                $('#payment_form_status').html('<div class="alert alert-success">PAYMENT SUCCESS <i class="fa fa-check-circle"></i></div>');
                /*update the transaction id with mpesa code*/
            }
        },
        error: function (error) {
            console.log(error);
        }
    });
    /* ndicate response*/
    /* payed true ? disable the pay button*/
    /* acativate the close button*/
});
