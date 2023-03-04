/* Submit the form*/
$("#create_shipment_btn").on('click', function(e) {
    if ($('#transactionID').val() == '') {
        e.preventDefault();
        $('#transactionID').after('<span class="text-danger" id="transactionIDSpan">This Field is Required.</span>')
    }else{
        $('#transactionID').remove($('#transactionIDSpan'));
        var form_data = $('form').serializeArray();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            url: '{{ route('shipment.store') }}',
            type: 'POST',
            dataType: 'json',
            data: form_data,
            success: function(response) {
                if (response.success) {
                    $('#form-errors').hide();
                    $('#reset-btn').click();
                    swal("Success!", JSON.parse(JSON.stringify(response.success)), "success");
                    /* $('#smartwizard').smartWizard("reset");*/

                } else {
                    /*$('.loader').hide();
                    $('#smartwizard').smartWizard("reset");*/
                    swal("Something went wrong!", JSON.parse(JSON.stringify(response.error)), "error");
                    /* console.log("response " + JSON.parse(JSON.stringify(response))); */
                }
            },
            /* beforeSend: function() {
                $('.loader').show();
            },
            complete: function() {
                $('.loader').hide();
            },*/
            error: function(response) {
                /* console.log(response); */
                $('.loader').hide();

                $('#smartwizard').smartWizard("reset");

                if (response.responseJSON.message) {
                    $('#form-errors').show();
                    swal("Check the data again!", response.responseJSON.message,
                        "error");
                    $('#form-errors').html("<span class='alert alert-danger'>" +
                        response.responseJSON.message + "</span>");
                }
                if (response.responseJSON.errors.shipToZipCode) {
                    $("#msg_ship_to_zip_code").html(response.responseJSON
                        .errors
                        .shipToZipCode);
                } else {
                    $("#msg_ship_to_zip_code").html("");
                }
                if (response.responseJSON.errors.shipToState) {
                    $("#msg_ship_to_state").html(response.responseJSON
                        .errors
                        .shipToState);
                } else {
                    $("#msg_ship_to_state").html("");
                }
                if (response.responseJSON.errors.shipToProvince) {
                    $("#msg_ship_to_province").html(response.responseJSON
                        .errors
                        .shipToProvince);
                } else {
                    $("#msg_ship_to_province").html("");
                }
                if (response.responseJSON.errors.declaredValueForCarriage) {
                    $("#msg_declared_value_for_carriage").html(response.responseJSON
                        .errors
                        .declaredValueForCarriage);
                } else {
                    $("#msg_declared_value_for_carriage").html("");
                }
                if(response.responseJSON.errors.shipToAttentionName) {
                    $("#msg_ship_to_attention_name").html(response.responseJSON
                        .errors.shipToAttentionName);
                } else {
                    $("#msg_ship_to_attention_name").html("");
                }
                if (response.responseJSON.errors.receiversVATNo) {
                    $("#msg_receivers_vat_no").html(response.responseJSON.errors
                        .receiversVATNo);
                } else {
                    $("#msg_receivers_vat_no").html("");
                }
                if (response.responseJSON.errors.shippersVATNo) {
                    $("#msg_shippers_vat_no").html(response.responseJSON.errors
                        .shippersVATNo);
                } else {
                    $("#msg_shippers_vat_no").html("");
                }
                if (response.responseJSON.errors.shipFromEmail) {
                    $("#msg_ship_from_email").html(response.responseJSON.errors
                        .shipFromEmail);
                } else {
                    $("#msg_ship_from_email").html("");
                }
                if (response.responseJSON.errors.packageWeight) {
                    $("#msg_package_weight").html(response.responseJSON.errors
                        .packageWeight);
                } else {
                    $("#msg_package_weight").html("");
                }
                if (response.responseJSON.errors.shipperAccountNumber) {
                    $("#msg_shiper_account_number").html(response.responseJSON.errors
                        .shipperAccountNumber);
                } else {
                    $("#msg_shiper_account_number").html("");
                }
                if (response.responseJSON.errors.receiversAccountNumber) {
                    $("#msg_receivers_account_number").html(response.responseJSON.errors
                        .receiversAccountNumber);
                } else {
                    $("#msg_receivers_account_number").html("");
                }
                if (response.responseJSON.errors.shipToPostalCode) {
                    $("#msg_ship_to_postal_code").html(response.responseJSON.errors
                        .shipToPostalCode);
                } else {
                    $("#msg_ship_to_postal_code").html("");
                }
                if (response.responseJSON.errors.shipFromPostalCode) {
                    $("#msg_ship_from_postal_code").html(response.responseJSON.errors
                        .shipFromPostalCode);
                } else {
                    $("#msg_ship_from_postal_code").html("");
                }
                if (response.responseJSON.errors.packageLength) {
                    $("#msg_package_length").html(response.responseJSON.errors
                        .packageLength);
                } else {
                    $("#msg_package_length").html("");
                }
                if (response.responseJSON.errors.packageWidth) {
                    $("#msg_package_width").html(response.responseJSON.errors
                        .packageWidth);
                } else {
                    $("#msg_package_width").html("");
                }
                if (response.responseJSON.errors.packageHeight) {
                    $("#msg_package_height").html(response.responseJSON.errors
                        .packageHeight);
                } else {
                    $("#msg_package_height").html();
                }
                if (response.responseJSON.errors.shipFromName) {
                    $("#msg_ship_from_name").html(response.responseJSON.errors
                        .shipFromName);
                } else {
                    $("#msg_ship_from_name").html("");
                }
                if (response.responseJSON.errors.shipFromCountryOrTerritory) {
                    $("#msg_ship_from_country_territory").html(response.responseJSON
                        .errors.shipFromCountryOrTerritory);
                } else {
                    $("#msg_ship_from_country_territory").html();
                }
                if (response.responseJSON.errors.shipFromPhoneNumber) {
                    $("#msg_ship_from_phone").html(response.responseJSON.errors
                        .shipFromPhoneNumber);
                } else {
                    $("#msg_ship_from_phone").html("");
                }
                if (response.responseJSON.errors.shipFromAddressLineOne) {
                    $("#msg_ship_from_address_line_one").html(response.responseJSON
                        .errors
                        .shipFromAddressLineOne);
                } else {
                    $("#msg_ship_from_address_line_one").html("");
                }
                if (response.responseJSON.errors.shipFromAddressLineTwo) {
                    $("#msg_ship_from_address_line_two").html(response.responseJSON
                        .errors
                        .shipFromAddressLineTwo);
                } else {
                    $("#msg_ship_from_address_line_two").html("");
                }
                if (response.responseJSON.errors.shipFromCity) {
                    $("#msg_ship_from_city").html(response.responseJSON.errors
                        .shipFromCity);
                } else {
                    $("#msg_ship_from_city").html("");
                }
                if (response.responseJSON.errors.shipToName) {
                    $("#msg_ship_to_name").html(response.responseJSON.errors
                        .shipToName);
                } else {
                    $("#msg_ship_to_name").html("");
                }
                /* if (response.responseJSON.errors.serviceLevel) {
                /*     $("#msg_service_level").html(response.responseJSON.errors.serviceLevel);
                /* } else {
                /*     $("#msg_service_level").html("");
                /* }*/
                if (response.responseJSON.errors.shipToCountryOrTerritory) {
                    $("#msg_ship_to_country_territory").html(response.responseJSON
                        .errors.shipToCountryOrTerritory);
                } else {
                    $("#msg_ship_to_country_territory").html("");
                }
                if (response.responseJSON.errors.shipToPhoneNumber) {
                    $("#msg_ship_to_phone").html(response.responseJSON.errors
                        .shipToPhoneNumber);
                } else {
                    $("#msg_ship_to_phone").html("");
                }
                if (response.responseJSON.errors.shipToAddressLineOne) {
                    $("#msg_ship_to_address_line_one").html(response.responseJSON.errors
                        .shipToAddressLineOne);
                } else {
                    $("#msg_ship_to_address_line_one").html("");
                }
                if (response.responseJSON.errors.shipToAddressLineTwo) {
                    $("#msg_ship_to_address_line_two").html(response.responseJSON.errors
                        .shipToAddressLineTwo);
                } else {
                    $("#msg_ship_to_address_line_two").html("");
                }
                if (response.responseJSON.errors.shipToCity) {
                    $("#msg_ship_to_city").html(response.responseJSON.errors
                    .shipToCity);
                } else {
                    $("#msg_ship_to_city").html();
                }
            }
        });
    }
});


if (((currentStepIndex == 0 && stepDirection === 'forward'))) {
    let validStepOne = validateStepOne();
    /* console.log(validStepOne); */
    if (!validStepOne) {
        return false;
    }
}
if (((currentStepIndex == 1 && stepDirection === 'forward'))) {
    let validStepTwo = validateStepTwo();
    /* console.log(validStepTwo); */
    if (!validStepTwo) {
        return false;
    }
}

if (((currentStepIndex == 2 && stepDirection === 'forward'))) {
    let validStepThree = validateStepThree();
    /* console.log(validStepThree); */
    if (!validStepThree) {
        return false;
    }
}
 /*Show the loader*/
$('#smartwizard').smartWizard("loader", "show");
return true;
