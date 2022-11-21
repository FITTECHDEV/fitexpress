$('#paymentMethod').on('change', function(){
    let val = $(this).val();

    if (val == "M-Pesa") {
        $('#payment_method_col').removeClass('col-md-12').addClass('col-md-6');
        $('#mpesa_col').removeClass('d-none');
    }else{
        $('#payment_method_col').addClass('col-md-12').removeClass('col-md-6');
        $('#mpesa_col').addClass('d-none');
    }

});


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
    $(this).html('<i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Processing ').prop('disabled', true);
    /* get data*/
    let data = {
        'phone': $('#phoneNo').val(),
        'amount': $('#amount').val(),
    };
    /* process payment ajax*/
    $.ajax({
        url: '/process-payment',
        method: 'POST',
        dataType: 'json',
        data: data,
        success: function (response) {
            console.log(response);
            if (response?.errorMessage) {
                /** $('#payment_form').hide();*/
                alert(response.errorMessage);
                $('#close_mpesa_modal').show(250);
                $('#process_payment').html('<i class="fa fa-refresh"></i> Retry').prop('disabled', false);
            } else {
                if (response?.CheckoutRequestID) {

                    $('#payment_form_status').html('<span class="text-info p-2">' + response.CustomerMessage + '</span>');

                    let results = null;
                    let confirm = setInterval(() => {

                        results = confirmPayment(response.CheckoutRequestID);

                        if (results?.errorMessage) {
                            $('#warn')?.remove();
                            $('#payment_form_status').append('<span id="warn"></span>');
                            $('#warn').html('<br><span class="text-warning p-2">' + results?.errorMessage + '</span>');
                        }

                        if (results?.ResultCode) {
                            if (results?.ResultDesc.indexOf('cancelled') >= 0) {
                                $('#payment_form_status').append('<br><span class="text-danger p-2">' + results?.ResultDesc + ' <i class="fa fa-times"></i></span>');
                                $('#close_mpesa_modal').show(250);
                                $('#process_payment').html('<i class="fa fa-refresh"></i> Retry').prop('disabled', false);
                            }else{
                                $('#process_payment').hide(500); /** hide the submit btn */
                                $('#close_mpesa_modal').show(250); /** show close button */
                                $('#payment_form').hide(); /** hide form */
                                $('#payment_form_status').html('<div class="alert alert-success">PAYMENT SUCCESS <i class="fa fa-check-circle"></i></div>');

                                /** update the transaction id */
                                $('#transactionID').val(results.CheckoutRequestID);
                            }
                            stop(confirm);
                           /* $('#process_payment').html('<i class="fa fa-money"></i> Process Payment').prop('disabled', false);*/
                        }

                        /** handle success */
                        /* $('#process_payment').hide(500); /** hide the submit btn *
                        $('#close_mpesa_modal').show(250); /** show close button *
                        $('#payment_form').hide(); /** hide form *
                        $('#payment_form_status').html('<div class="alert alert-success">PAYMENT SUCCESS <i class="fa fa-check-circle"></i></div>');
                        */
                        console.log(results);

                    }, 2000);
                }
            }
            /* if (response.status == true) {
                 $('#process_payment').hide(500);
                 $('#close_mpesa_modal').show(250);
                  Show success message
                 $('#payment_form').hide();
                 $('#payment_form_status').html('<div class="alert alert-success">PAYMENT SUCCESS <i class="fa fa-check-circle"></i></div>');
                 /*update the transaction id with mpesa code
             }*/
        },
        error: function (error) {
            console.log(error);
        }
    });
    $('#payment_form').show();
    /* ndicate response*/
    /* payed true ? disable the pay button*/
    /* acativate the close button*/
});

function stop(param) {
    return clearTimeout(param);
}

function confirmPayment(CheckoutRequestID) {
    let res = null;
    $.ajax({
        url: '/process-payment-query/' + CheckoutRequestID,
        method: 'GET',
        dataType: 'json',
        data: {},
        async: false,
        success: function (response) {
            res = response;
        },
        error: function (error) {
            console.log(error);
        }
    });

    return res;
}

