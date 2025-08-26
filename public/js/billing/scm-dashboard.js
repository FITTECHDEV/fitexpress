$(document).ready(function () {
    // Initialize calculations when modal is shown
    $("#addChargesModal").on("shown.bs.modal", function () {
        console.log("SCM Dashboard: Initializing calculation logic");

        // Calculate Amount (Quantity * Rate)
        function calculateAmount() {
            const quantity = parseFloat($("#quantity").val()) || 0;
            const rate = parseFloat($("#rate").val()) || 0;
            const amount = quantity * rate;
            $("#amount").val(amount.toFixed(2));
            console.log(
                "calculateAmount: quantity=",
                quantity,
                "rate=",
                rate,
                "amount=",
                amount.toFixed(2)
            );
            calculateAmountInBaseCurrency();
        }

        // Calculate Amount in Base Currency (Amount * Exchange Rate for KES)
        function calculateAmountInBaseCurrency() {
            const amount = parseFloat($("#amount").val()) || 0;
            const exchangeRate = parseFloat($("#exchangeRate").val()) || 1;
            const currencyCode =
                $("#rateCurrency").find("option:selected").data("code") ||
                "N/A";
            const amountInBaseCurrency = amount * exchangeRate; // Multiply to convert to KES
            $("#amountInBaseCurrency").val(amountInBaseCurrency.toFixed(2));
            console.log("calculateAmountInBaseCurrency:", {
                amount: amount.toFixed(2),
                exchangeRate: exchangeRate.toFixed(5),
                currencyCode: currencyCode,
                amountInBaseCurrency: amountInBaseCurrency.toFixed(2),
            });
        }

        // Trigger calculations on quantity or rate change
        $("#quantity, #rate").on("input", function () {
            console.log(
                "Input changed: field=",
                $(this).attr("id"),
                "value=",
                $(this).val()
            );
            calculateAmount();
        });

        // Update amountInBaseCurrency when exchange rate changes
        $("#exchangeRate").on("change input", function () {
            console.log("Exchange rate changed: exchangeRate=", $(this).val());
            calculateAmountInBaseCurrency();
        });

        // Update amountInBaseCurrency when currency changes
        $("#rateCurrency").on("change", function () {
            const currencyCode =
                $(this).find("option:selected").data("code") || "N/A";
            console.log("Currency changed: currencyCode=", currencyCode);
            // Wait for inline script to update #exchangeRate via AJAX
            setTimeout(function () {
                console.log(
                    "After currency change delay: exchangeRate=",
                    $("#exchangeRate").val()
                );
                calculateAmountInBaseCurrency();
            }, 1000); // Delay to allow AJAX completion
        });

        // Trigger initial calculation
        console.log("Initial calculation triggered");
        calculateAmount();
    });

    // Reset calculated fields on modal close
    $("#addChargesModal").on("hidden.bs.modal", function () {
        console.log("SCM Dashboard: Resetting calculated fields");
        $("#amount").val("0.00");
        $("#amountInBaseCurrency").val("0.00");
    });


});

// js/billing/scm-dashboard.js
// (function($) {
//     // Validation function for charge data
//     function validateChargeData(formData) {
//         if (!formData.FitShipmentID) {
//             return { isValid: false, message: 'Shipment ID cannot be blank.' };
//         }
//         if (!formData.PartyCode && !formData.isSecondary) { // Allow null PartyCode for secondary charges
//             return { isValid: false, message: 'Bill To Party Code cannot be blank.' };
//         }
//         if (!formData.RevenueOrCost || !['Revenue', 'Cost'].includes(formData.RevenueOrCost)) {
//             return { isValid: false, message: 'Charge Type must be Revenue or Cost.' };
//         }
//         if (!formData.ChargeCode) {
//             return { isValid: false, message: 'Charge Code cannot be blank.' };
//         }
//         if (formData.Quantity <= 0 || isNaN(formData.Quantity)) {
//             return { isValid: false, message: 'Quantity must be a positive number.' };
//         }
//         if (formData.Rate <= 0 || isNaN(formData.Rate)) {
//             return { isValid: false, message: 'Rate must be a positive number.' };
//         }
//         if (formData.AmtInChgCurr <= 0 || isNaN(formData.AmtInChgCurr)) {
//             return { isValid: false, message: 'Amount in Charge Currency must be a positive number.' };
//         }
//         if (formData.AmtInBaseCurr <= 0 || isNaN(formData.AmtInBaseCurr)) {
//             return { isValid: false, message: 'Amount in Base Currency must be a positive number.' };
//         }
//         if (formData.ExChangeRate <= 0 || isNaN(formData.ExChangeRate)) {
//             return { isValid: false, message: 'Exchange Rate must be a positive number.' };
//         }
//         if (!formData.ChgCurr) {
//             return { isValid: false, message: 'Charge Currency cannot be blank.' };
//         }
//         if (!formData.BasedOnCode) {
//             return { isValid: false, message: 'Charge Based On cannot be blank.' };
//         }
//         if (formData.ChargeRemark && formData.ChargeRemark.length > 1000) {
//             return { isValid: false, message: 'Remark cannot exceed 1000 characters.' };
//         }
//         if (!formData.UserID) {
//             return { isValid: false, message: 'User ID cannot be blank. Please ensure you are logged in.' };
//         }
//         if (formData.Action === 'Edit' && !formData.ChargeID) {
//             return { isValid: false, message: 'Charge ID cannot be blank for edit action.' };
//         }

//         return { isValid: true, message: '' };
//     }

//     // Expose functions to global scope if needed
//     window.SCMDashboard = {
//         validateChargeData: validateChargeData
//     };
// })(jQuery);

